<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class DokuWebhookController extends Controller
{
    public function handle(Request $request, PaymentGatewayService $gateway): JsonResponse
    {
        try {
            $payload = $request->all();

            $vaNumber = $payload['virtual_account_info']['virtual_account_number']
                ?? $payload['order']['invoice_number']
                ?? $request->input('virtual_account');

            if (!$vaNumber) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => 'Virtual account number or invoice number missing from payload',
                ], 400);
            }

            // Extract numeric invoice ID if format INV-{id}
            if (str_starts_with((string)$vaNumber, 'INV-')) {
                $orderId = (int) str_replace('INV-', '', $vaNumber);
                $payment = Payment::query()->where('order_id', $orderId)->first();
            } else {
                $payment = Payment::query()->where('virtual_account', (string)$vaNumber)->first();
            }

            if (!$payment) {
                return response()->json([
                    'status' => 'ERROR',
                    'message' => "Payment with reference {$vaNumber} not found",
                ], 404);
            }

            $result = $gateway->checkVirtualAccount($payment->virtual_account);

            return response()->json([
                'status' => 'SUCCESS',
                'message' => 'DOKU Webhook notification processed and order updated to PAID.',
                'virtual_account' => $payment->virtual_account,
                'order_id' => $payment->order_id,
                'result' => $result,
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'status' => 'ERROR',
                'message' => 'Internal server error processing webhook: ' . $e->getMessage(),
            ], 500);
        }
    }
}
