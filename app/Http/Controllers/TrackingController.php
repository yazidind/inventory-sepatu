<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\TrackingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class TrackingController extends Controller
{
    public function index(): View
    {
        return view('tracking.index', [
            'orders' => Order::query()->with(['customer', 'shoe'])->latest()->paginate(15),
        ]);
    }

    public function store(Request $request, TrackingService $tracking): RedirectResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'status' => ['required', 'in:pending,paid,shipped,delivered,cancelled'],
            'tracking_code' => ['nullable', 'string', 'max:120'],
        ]);

        $order = Order::findOrFail($data['order_id']);

        if (empty($data['tracking_code'])) {
            $tracking->dispatchToKiriminaja($order);
        } else {
            $tracking->updateOrderStatus($order, $data['status']);
            if ($data['tracking_code'] !== $order->tracking_code) {
                $order->update(['tracking_code' => $data['tracking_code']]);
            }
        }

        return back()->with('status', 'Status pelacakan pesanan telah diperbarui.');
    }
}
