@extends('layouts.app')

@section('title', 'Cetak & Export Laporan Inventory')

@section('content')
    <section class="toolbar" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 style="margin: 0; font-size: 20px; color: var(--text-main);">📑 Laporan Stok &amp; Mutasi Inventory</h2>
            <p class="muted" style="margin: 2px 0 0; font-size: 13px;">Cetak fisik dokumen atau unduh berkas laporan dalam format CSV/Excel.</p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('reports.export') }}" class="primary" style="background: #16a34a; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25); display: inline-flex; align-items: center; gap: 6px;">
                <span>📊</span> Export CSV / Excel
            </a>
            <button class="primary" onclick="window.print()" style="background: #0f766e; border-radius: 10px; font-size: 13px; font-weight: 700; padding: 10px 18px; box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25); display: inline-flex; align-items: center; gap: 6px;">
                <span>🖨️</span> Cetak Dokumen (Print/PDF)
            </button>
        </div>
    </section>

    <section class="stats print-stats" style="margin-bottom: 24px;">
        <div><span>Total SKU Sepatu</span><strong>{{ $summary['total_sku'] }} SKU</strong></div>
        <div><span>Total Unit Stok</span><strong>{{ number_format($summary['total_stock'], 0, ',', '.') }} Pasang</strong></div>
        <div><span>Nilai Total Inventory</span><strong style="color: #2563eb;">Rp {{ number_format($summary['inventory_value'], 0, ',', '.') }}</strong></div>
        <div><span>Peringatan Stok Minimum</span><strong style="color: #ef4444;">{{ $summary['low_stock_count'] }} Sepatu</strong></div>
    </section>

    <section class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <h2 style="margin-top: 0;">⚠️ Daftar Stok Minimum</h2>
        @include('partials.low-stock-table', ['items' => $lowStock])
    </section>

    <section class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <h2 style="margin-top: 0;">📋 Riwayat Mutasi Stok Terbaru</h2>
        @include('partials.movements-table', ['movements' => $movements])
    </section>
@endsection
