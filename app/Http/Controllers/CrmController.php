<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\NotificationMessage;
use App\Models\Order;
use App\Services\CrmService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CrmController extends Controller
{
    public function index(): View
    {
        $syncedOrders = Order::query()
            ->whereNotNull('tracking_code')
            ->with(['customer', 'shoe'])
            ->latest()
            ->paginate(15);

        $customerMetrics = [
            'total_customers' => Customer::count(),
            'shipped_orders' => Order::where('status', 'shipped')->count(),
            'paid_orders' => Order::where('status', 'paid')->count(),
            'wa_sent_count' => NotificationMessage::where('channel', 'whatsapp')->count(),
        ];

        $waMessages = NotificationMessage::query()
            ->where('channel', 'whatsapp')
            ->latest()
            ->take(10)
            ->get();

        return view('crm.index', [
            'syncedOrders' => $syncedOrders,
            'metrics' => $customerMetrics,
            'waMessages' => $waMessages,
        ]);
    }

    public function sendWa(Order $order, CrmService $crmService): RedirectResponse
    {
        $crmService->sendWhatsAppConfirmation($order);

        return back()->with('status', "Pesan WhatsApp konfirmasi untuk Order #{$order->id} ({$order->customer->name}) berhasil dibuat dan dikirim.");
    }
}
