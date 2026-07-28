<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use App\Services\PencatatanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(): View
    {
        return view('inventory.index', [
            'shoes' => Shoe::query()->latest()->paginate(15),
        ]);
    }

    public function store(Request $request, PencatatanService $service): RedirectResponse
    {
        try {
            $service->createShoe($this->validatedShoe($request));

            return back()->with('status', 'Data sepatu berhasil dicatat.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'store' => 'Gagal menyimpan data sepatu. Periksa kembali isi form dan koneksi database.',
            ]);
        }
    }

    public function movement(Request $request, Shoe $shoe, PencatatanService $service): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out,adjustment'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'created_by' => ['nullable', 'string', 'max:120'],
        ]);

        try {
            $service->recordMovement($shoe, $data['type'], (int) $data['quantity'], $data);

            return back()->with('status', 'Mutasi stok berhasil dicatat.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'movement' => 'Gagal mencatat mutasi stok. Pastikan stok tidak menjadi negatif.',
            ]);
        }
    }

    public function destroy(Shoe $shoe, PencatatanService $service): RedirectResponse
    {
        try {
            $service->deleteShoe($shoe);

            return back()->with('status', 'Data sepatu berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'delete' => 'Gagal menghapus data sepatu. Coba muat ulang halaman lalu ulangi.',
            ]);
        }
    }

    private function validatedShoe(Request $request): array
    {
        if (!$request->filled('sku')) {
            $prefix = strtoupper(substr($request->input('brand') ?: $request->input('name') ?: 'SHOE', 0, 3));
            $request->merge([
                'sku' => 'SKU-' . preg_replace('/[^A-Z0-9]/', '', $prefix) . '-' . rand(1000, 9999),
            ]);
        }

        if (!$request->filled('minimum_stock')) {
            $request->merge(['minimum_stock' => 5]);
        }

        if (!$request->filled('location')) {
            $request->merge(['location' => 'Rak Utama A1']);
        }

        if (!$request->filled('status')) {
            $request->merge(['status' => 'active']);
        }

        return $request->validate([
            'sku' => ['required', 'string', 'max:80', 'unique:shoes,sku'],
            'name' => ['required', 'string', 'max:160'],
            'brand' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'size' => ['required', 'string', 'max:20'],
            'color' => ['nullable', 'string', 'max:80'],
            'image_data' => ['nullable', 'string', 'max:1500000', 'regex:/^data:image\/(jpeg|jpg|png|webp|gif);base64,/'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'location' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:active,inactive'],
        ]);
    }
}

