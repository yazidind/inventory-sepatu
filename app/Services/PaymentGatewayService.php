<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    /**
     * Generate DOKU HMACSHA256 Signature for Jokul Checkout API
     *
     * Component Signature:
     * Client-Id:{Client-Id}
     * Request-Id:{Request-Id}
     * Request-Timestamp:{Request-Timestamp}
     * Request-Target:{Request-Target}
     * Digest:{Digest}
     */
    public function generateDokuSignature(
        string $clientId,
        string $requestId,
        string $requestTimestamp,
        string $targetPath,
        string $jsonBody,
        string $secretKey
    ): string {
        $digest = base64_encode(hash('sha256', $jsonBody, true));

        $componentSignature = "Client-Id:{$clientId}\n" .
            "Request-Id:{$requestId}\n" .
            "Request-Timestamp:{$requestTimestamp}\n" .
            "Request-Target:{$targetPath}\n" .
            "Digest:{$digest}";

        $rawSignature = hash_hmac('sha256', $componentSignature, $secretKey, true);

        return 'HMACSHA256=' . base64_encode($rawSignature);
    }

    /**
     * Create Virtual Account & DOKU Jokul Checkout URL for Order
     */
    public function createVirtualAccountForOrder(Order $order, string $bank = 'BCA'): Payment
    {
        $bankPrefix = match (strtoupper($bank)) {
            'MANDIRI' => '88012',
            'BNI' => '8241',
            'BRI' => '8888',
            'QRIS' => '93600',
            default => '8000', // BCA
        };

        $virtualAccount = sprintf('%s%08d', $bankPrefix, $order->id);
        $paymentUrl = null;

        $clientId = config('services.doku.client_id');
        $secretKey = config('services.doku.secret_key');

        if ($clientId && $secretKey && $clientId !== 'your_doku_client_id_here') {
            $endpoint = config('services.doku.endpoint', 'https://api-sandbox.doku.com');
            $targetPath = '/checkout/v1/payment';
            $requestId = (string) Str::uuid();
            $requestTimestamp = gmdate('Y-m-d\TH:i:s\Z');

            $lineItems = [
                [
                    'id' => (string) ($order->shoe_id ?? $order->id),
                    'name' => substr($order->shoe->name ?? 'Sepatu', 0, 250),
                    'quantity' => (int) $order->quantity,
                    'price' => (int) $order->unit_price,
                ],
            ];

            if (($order->shipping_cost ?? 0) > 0) {
                $lineItems[] = [
                    'id' => 'SHIP-' . $order->id,
                    'name' => 'Ongkos Kirim (' . ($order->shipping_courier ?? 'Kurir') . ')',
                    'quantity' => 1,
                    'price' => (int) $order->shipping_cost,
                ];
            }

            $orderData = [
                'order' => [
                    'amount' => (int) $order->total_price,
                    'invoice_number' => 'INV-' . time() . '-' . $order->id,
                    'currency' => 'IDR',
                    'callback_url' => config('app.url') . '/ecommerce/orders',
                    'auto_redirect' => true,
                    'line_items' => $lineItems,
                ],
                'payment' => [
                    'payment_due_date' => 60,
                ],
                'customer' => [
                    'id' => "CUST-{$order->customer_id}",
                    'name' => $order->customer->name ?? 'Customer',
                    'email' => $order->customer->email ?? 'customer@example.com',
                    'phone' => (function() use ($order) {
                        $p = preg_replace('/[^0-9]/', '', $order->customer->phone ?? '628123456789');
                        return str_starts_with($p, '0') ? ('62' . substr($p, 1)) : $p;
                    })(),
                ],
            ];

            $jsonBody = json_encode($orderData, JSON_UNESCAPED_SLASHES);
            $signature = $this->generateDokuSignature(
                $clientId,
                $requestId,
                $requestTimestamp,
                $targetPath,
                $jsonBody,
                $secretKey
            );

            try {
                $response = Http::withHeaders([
                    'Client-Id' => $clientId,
                    'Request-Id' => $requestId,
                    'Request-Timestamp' => $requestTimestamp,
                    'Signature' => $signature,
                    'Content-Type' => 'application/json',
                ])->withBody($jsonBody, 'application/json')
                  ->post("{$endpoint}{$targetPath}");

                if ($response->successful()) {
                    $responseData = $response->json();
                    if (isset($responseData['response']['payment']['url'])) {
                        $paymentUrl = $responseData['response']['payment']['url'];
                    }
                    if (isset($responseData['response']['payment']['token_id'])) {
                        $virtualAccount = $responseData['response']['payment']['token_id'];
                    }
                } else {
                    \Illuminate\Support\Facades\Log::error('DOKU API Error (' . $response->status() . '): ' . $response->body());
                    $errData = $response->json();
                    $errMessage = is_array($errData) ? json_encode($errData) : $response->body();
                    throw new \RuntimeException("Gagal menghubungi DOKU API: " . $errMessage);
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('DOKU API Exception: ' . $e->getMessage());
                if (!$paymentUrl) {
                    throw $e;
                }
            }
        }

        return Payment::create([
            'order_id' => $order->id,
            'bank' => strtoupper($bank),
            'virtual_account' => $virtualAccount,
            'payment_url' => $paymentUrl,
            'amount' => $order->total_price,
            'status' => 'pending',
            'expires_at' => now()->addDay(),
        ]);
    }

    public function checkVirtualAccount(string $virtualAccount): array
    {
        $payment = Payment::query()
            ->where('virtual_account', $virtualAccount)
            ->with(['order.customer', 'order.shoe'])
            ->first();

        if (! $payment) {
            return [
                'success' => false,
                'status' => 'not_found',
                'virtual_account' => $virtualAccount,
                'message' => 'Nomor Virtual Account tidak ditemukan.',
            ];
        }

        $wasPending = $payment->status === 'pending';

        if ($wasPending) {
            $payment->update(['status' => 'paid']);
            $payment->order->update(['status' => 'paid']);

            // Auto-trigger Tracking dan Order (API Kiriminaja) -> Lanjut CRM
            app(TrackingService::class)->dispatchToKiriminaja($payment->order);
        }

        return [
            'success' => true,
            'status' => $payment->status,
            'bank' => $payment->bank,
            'virtual_account' => $payment->virtual_account,
            'amount' => $payment->amount,
            'order_id' => $payment->order_id,
            'customer_name' => $payment->order->customer->name ?? 'Pelanggan',
            'tracking_code' => $payment->order->tracking_code,
            'message' => $wasPending
                ? 'Pembayaran berhasil diverifikasi! Pesanan diteruskan ke Kiriminaja dan Lanjut CRM.'
                : 'Virtual Account ini telah terbayar sebelumnya.',
        ];
    }
}
