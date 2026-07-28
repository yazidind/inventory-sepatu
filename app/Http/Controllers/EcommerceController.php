<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Shoe;
use App\Services\PaymentGatewayService;
use App\Services\PencatatanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class EcommerceController extends Controller
{
    public function index(): View
    {
        return view('ecommerce.index', [
            'shoes' => Shoe::query()->where('status', 'active')->orderBy('name')->get(),
            'customersCount' => Customer::count(),
        ]);
    }

    public function checkoutView(Request $request): View
    {
        $selectedShoeId = $request->query('shoe_id');

        return view('ecommerce.checkout', [
            'shoes' => Shoe::query()->where('status', 'active')->orderBy('name')->get(),
            'selectedShoeId' => $selectedShoeId,
        ]);
    }

    public function ordersView(): View
    {
        return view('ecommerce.orders', [
            'orders' => Order::query()->with(['customer', 'shoe', 'payments'])->latest()->paginate(15),
        ]);
    }

    public function store(Request $request, PencatatanService $pencatatan, PaymentGatewayService $gateway): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:50'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'shoe_id' => ['required', 'exists:shoes,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'shipping_courier' => ['required', 'string', 'in:JNE_REG,JNT_EZ,SICEPAT_BEST,POS_KILAT'],
            'bank' => ['nullable', 'string', 'in:BCA,MANDIRI,BNI,BRI,QRIS'],
        ]);

        $bankChosen = $data['bank'] ?? 'BCA';

        $shoe = Shoe::findOrFail($data['shoe_id']);

        if ($shoe->stock < $data['quantity']) {
            return back()->withInput()->withErrors([
                'quantity' => 'Stok tidak cukup untuk pesanan ini.',
            ]);
        }

        // Automatic Customer creation or update
        $customer = Customer::where('email', $data['customer_email'])->first();
        if ($customer) {
            $customer->update([
                'name' => $data['customer_name'],
                'phone' => $data['customer_phone'],
                'address' => $data['shipping_address'],
            ]);
        } else {
            $customer = Customer::create([
                'name' => $data['customer_name'],
                'email' => $data['customer_email'],
                'phone' => $data['customer_phone'],
                'address' => $data['shipping_address'],
            ]);
        }

        // Calculate Shipping Rate based on courier selection & quantity
        $shippingRates = [
            'JNE_REG' => ['name' => 'JNE Regular (2-3 hari)', 'rate' => 15000],
            'JNT_EZ' => ['name' => 'J&T Express (1-2 hari)', 'rate' => 18000],
            'SICEPAT_BEST' => ['name' => 'SiCepat BEST (1 hari)', 'rate' => 22000],
            'POS_KILAT' => ['name' => 'POS Kilat Khusus (2-4 hari)', 'rate' => 12000],
        ];

        $courierInfo = $shippingRates[$data['shipping_courier']] ?? ['name' => 'JNE Regular (2-3 hari)', 'rate' => 15000];
        $totalShippingCost = $courierInfo['rate'] * $data['quantity'];
        $productSubtotal = $shoe->selling_price * $data['quantity'];
        $grandTotal = $productSubtotal + $totalShippingCost;

        $order = Order::create([
            'customer_id' => $customer->id,
            'shoe_id' => $shoe->id,
            'quantity' => $data['quantity'],
            'unit_price' => $shoe->selling_price,
            'total_price' => $grandTotal,
            'shipping_courier' => $courierInfo['name'],
            'shipping_cost' => $totalShippingCost,
            'status' => 'pending',
            'payment_method' => $bankChosen === 'QRIS' ? 'qris' : 'virtual_account',
            'shipping_address' => $data['shipping_address'],
        ]);

        $pencatatan->recordMovement($shoe, 'out', $order->quantity, [
            'reference' => "Order #{$order->id}",
            'notes' => "Pesanan E-commerce Kiriminaja ({$customer->name})",
        ]);

        try {
            $payment = $gateway->createVirtualAccountForOrder($order, $bankChosen);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'doku' => 'Gagal membuat tagihan DOKU: ' . $e->getMessage(),
            ]);
        }

        $statusMsg = "Pesanan #{$order->id} berhasil dibuat. Total: Rp " . number_format($grandTotal, 0, ',', '.') . " (Produk: Rp " . number_format($productSubtotal, 0, ',', '.') . " + Ongkir {$courierInfo['name']}: Rp " . number_format($totalShippingCost, 0, ',', '.') . "). Bank/Payment: {$payment->bank} | Kode VA/Ref: {$payment->virtual_account}";
        if ($payment->payment_url) {
            $statusMsg .= " | DOKU Checkout URL: {$payment->payment_url}";
        }

        return redirect()->route('ecommerce.checkout')->with([
            'status' => $statusMsg,
            'payment_url' => $payment->payment_url,
            'virtual_account' => $payment->virtual_account,
            'bank' => $payment->bank,
            'amount' => number_format($grandTotal, 0, ',', '.'),
        ]);
    }
}
