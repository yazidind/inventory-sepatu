<?php

namespace App\Http\Controllers;

use App\Services\CetakLaporanService;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(CetakLaporanService $reports)
    {
        if (auth()->check() && auth()->user()->isCustomer()) {
            return redirect()->route('ecommerce.index');
        }

        return view('dashboard', [
            'summary' => $reports->inventorySummary(),
            'lowStock' => $reports->lowStock(),
            'movements' => $reports->latestMovements(10),
            'serviceRole' => env('SERVICE_ROLE', 'all'),
        ]);
    }
}
