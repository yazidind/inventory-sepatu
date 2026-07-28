<?php

namespace App\Http\Controllers;

use App\Services\PaymentGatewayService;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('payments.index', [
            'payments' => Payment::query()->with(['order.customer', 'order.shoe'])->latest()->paginate(20),
        ]);
    }

    public function checkVirtualAccount(Request $request, PaymentGatewayService $gateway): RedirectResponse
    {
        $data = $request->validate([
            'virtual_account' => ['required', 'string', 'max:80'],
        ]);

        $result = $gateway->checkVirtualAccount($data['virtual_account']);

        if ($result['status'] === 'not_found') {
            return back()->withErrors(['virtual_account' => 'Kode VA tidak terdaftar.']);
        }

        return back()->with('status', "Status VA {$result['virtual_account']}: {$result['status']}.");
    }
}
