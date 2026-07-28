<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;

class TrackingService
{
    public function updateOrderStatus(Order $order, string $status): Order
    {
        $order->update(['status' => $status]);

        return $order->refresh();
    }

    public function dispatchToKiriminaja(Order $order): Order
    {
        $trackingCode = $order->tracking_code ?? sprintf('KRA%010d', $order->id);

        $order->update([
            'tracking_code' => $trackingCode,
            'status' => 'shipped',
        ]);

        if ($apiKey = config('services.kiriminaja.api_key')) {
            Http::withToken($apiKey)
                ->post(config('services.kiriminaja.endpoint'), [
                    'order_id' => $order->id,
                    'tracking_code' => $trackingCode,
                    'recipient' => $order->customer->name,
                    'address' => $order->shipping_address,
                    'items' => [
                        [
                            'sku' => $order->shoe->sku,
                            'name' => $order->shoe->name,
                            'quantity' => $order->quantity,
                        ],
                    ],
                ]);
        }

        // Forward order & customer tracking data to Lanjut CRM
        app(CrmService::class)->syncToCrm($order);

        return $order->refresh();
    }
}
