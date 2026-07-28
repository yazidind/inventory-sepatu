<?php

namespace App\Http\Controllers;

use App\Services\CetakLaporanService;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(CetakLaporanService $service): View
    {
        return view('reports.index', [
            'summary' => $service->inventorySummary(),
            'lowStock' => $service->lowStock(),
            'movements' => $service->latestMovements(),
        ]);
    }

    public function exportCsv(CetakLaporanService $service): StreamedResponse
    {
        $filename = 'laporan-inventory-sepatu-' . date('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($service) {
            $file = fopen('php://output', 'w');

            // BOM for UTF-8 Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Summary Section
            $summary = $service->inventorySummary();
            fputcsv($file, ['RINGKASAN LAPORAN INVENTORY SEPATU']);
            fputcsv($file, ['Tanggal Cetak', date('d/m/Y H:i:s')]);
            fputcsv($file, ['Total SKU', $summary['total_sku']]);
            fputcsv($file, ['Total Stok Unit', $summary['total_stock']]);
            fputcsv($file, ['Nilai Inventory Rp', $summary['inventory_value']]);
            fputcsv($file, ['Low Stock Warning Count', $summary['low_stock_count']]);
            fputcsv($file, []);

            // Shoes Inventory Section
            fputcsv($file, ['DAFTAR INVENTORY SEPATU AKTIF']);
            fputcsv($file, ['SKU', 'Nama Sepatu', 'Brand', 'Kategori', 'Ukuran', 'Warna', 'Harga Modal', 'Harga Jual', 'Stok Available', 'Lokasi Rak']);

            $shoes = \App\Models\Shoe::query()->orderBy('name')->get();
            foreach ($shoes as $shoe) {
                fputcsv($file, [
                    $shoe->sku,
                    $shoe->name,
                    $shoe->brand,
                    $shoe->category,
                    $shoe->size,
                    $shoe->color,
                    $shoe->purchase_price,
                    $shoe->selling_price,
                    $shoe->stock,
                    $shoe->location,
                ]);
            }

            fputcsv($file, []);

            // Stock Movements Log Section
            fputcsv($file, ['RIWAYAT MUTASI STOK']);
            fputcsv($file, ['Waktu Tanggal', 'SKU', 'Nama Sepatu', 'Tipe Mutasi', 'Jumlah Pasang', 'Referensi', 'Catatan']);

            $movements = $service->latestMovements(500);
            foreach ($movements as $m) {
                fputcsv($file, [
                    $m->created_at ? $m->created_at->format('d/m/Y H:i') : '-',
                    $m->shoe->sku ?? '-',
                    $m->shoe->name ?? '-',
                    strtoupper($m->type),
                    $m->quantity,
                    $m->reference ?? '-',
                    $m->notes ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
