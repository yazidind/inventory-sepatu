<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CrmService
{
    /**
     * Send order and customer data to CRM after Kiriminaja tracking is generated.
     */
    public function syncToCrm(Order $order): array
    {
        $order->loadMissing(['customer', 'shoe']);

        $crmPayload = [
            'crm_sync_id' => 'CRM-' . sprintf('%06d', $order->id),
            'customer' => [
                'id' => $order->customer->id,
                'name' => $order->customer->name,
                'email' => $order->customer->email,
                'phone' => $order->customer->phone,
                'address' => $order->customer->address,
            ],
            'order' => [
                'id' => $order->id,
                'item_name' => $order->shoe->name,
                'item_sku' => $order->shoe->sku,
                'quantity' => $order->quantity,
                'total_amount' => $order->total_price,
                'status' => $order->status,
                'tracking_code' => $order->tracking_code,
                'shipping_address' => $order->shipping_address,
            ],
            'courier_service' => 'API Kiriminaja',
            'synced_at' => now()->toIso8601String(),
            'notes' => 'Otomatis dikirim dari Tracking Kiriminaja ke Lanjut CRM',
        ];

        // If CRM API endpoint is configured, send webhook request
        if ($crmEndpoint = config('services.crm.endpoint')) {
            try {
                Http::timeout(5)->post($crmEndpoint, $crmPayload);
            } catch (\Throwable $e) {
                Log::warning('CRM Webhook endpoint failed: ' . $e->getMessage());
            }
        }

        // Create automatic WhatsApp notification log from Admin to Customer
        $this->sendWhatsAppConfirmation($order);

        return $crmPayload;
    }

    /**
     * Otomatis buat notifikasi/log WhatsApp dari Admin ke Customer setelah pembayaran selesai.
     */
    public function sendWhatsAppConfirmation(Order $order): \App\Models\NotificationMessage
    {
        $order->loadMissing(['customer', 'shoe']);

        $customerName = $order->customer->name ?? 'Pelanggan';
        $phone = $order->customer->phone ?? '-';
        $shoeName = $order->shoe->name ?? 'Sepatu';
        $totalFormatted = 'Rp ' . number_format($order->total_price, 0, ',', '.');
        $tracking = $order->tracking_code ?? '-';

        $messageText = "Halo {$customerName}, pembayaran pesanan #{$order->id} ({$shoeName}) sebesar {$totalFormatted} telah berhasil diverifikasi! Resi Kiriminaja: {$tracking}. Terima kasih telah berbelanja. Admin siap membantu jika ada pertanyaan.";

        return \App\Models\NotificationMessage::create([
            'channel' => 'whatsapp',
            'recipient' => $phone,
            'subject' => "Konfirmasi Pembayaran Order #{$order->id}",
            'message' => $messageText,
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }
}
