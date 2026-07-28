@extends('layouts.app')

@section('title', 'Dashboard Overview & Internal System Analytics')

@section('content')
    <!-- Dashboard Hero Header -->
    <div style="background: linear-gradient(135deg, #0f766e 0%, #0d9488 50%, #14b8a6 100%); color: white; padding: 28px 24px; border-radius: 16px; margin-bottom: 28px; box-shadow: 0 12px 36px rgba(15, 118, 110, 0.2); position: relative; overflow: hidden;">
        <div style="position: absolute; right: -40px; top: -40px; width: 220px; height: 220px; background: rgba(255,255,255,0.08); border-radius: 50%; pointer-events: none;"></div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; position: relative; z-index: 1;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span style="background: rgba(255,255,255,0.25); color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; letter-spacing: 0.5px;">ADMIN ANALYTICS</span>
                    <span style="background: #ccfbf1; color: #0f766e; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">⚡ Live Database Feed</span>
                </div>
                <h1 style="margin: 0 0 6px; color: white; font-size: 26px; font-weight: 800;">Internal Staff Executive Dashboard</h1>
                <p style="margin: 0; opacity: 0.9; font-size: 14px; max-width: 680px; line-height: 1.5;">
                    Ringkasan performa inventori sepatu, kesehatan stok gudang, mutasi stok barang, notifikasi stok minimum, dan statistik operasional toko.
                </p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('inventory.index') }}" class="primary" style="background: #ffffff; color: #0f766e; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    📦 Input / Kelola Sepatu
                </a>
                <a href="{{ route('reports.index') }}" class="primary" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); color: white; text-decoration: none; padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px;">
                    📑 Export &amp; Cetak Laporan
                </a>
            </div>
        </div>

        <!-- Metric Badges -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-top: 20px; position: relative; z-index: 1;">
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 14px 18px; border-radius: 12px;">
                <span style="font-size: 11px; opacity: 0.85; text-transform: uppercase; font-weight: 700;">👟 Total SKU Sepatu</span>
                <strong style="display: block; font-size: 24px; margin-top: 4px;">{{ $summary['total_sku'] }} SKU</strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 14px 18px; border-radius: 12px;">
                <span style="font-size: 11px; opacity: 0.85; text-transform: uppercase; font-weight: 700;">📦 Total Unit Stok Gudang</span>
                <strong style="display: block; font-size: 24px; margin-top: 4px;">{{ number_format($summary['total_stock'], 0, ',', '.') }} Pasang</strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 14px 18px; border-radius: 12px;">
                <span style="font-size: 11px; opacity: 0.85; text-transform: uppercase; font-weight: 700;">💰 Total Nilai Aset Inventory</span>
                <strong style="display: block; font-size: 20px; margin-top: 6px; color: #a7f3d0;">
                    Rp {{ number_format($summary['inventory_value'], 0, ',', '.') }}
                </strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 14px 18px; border-radius: 12px;">
                <span style="font-size: 11px; opacity: 0.85; text-transform: uppercase; font-weight: 700;">⚠️ Peringatan Stok Minimum</span>
                <strong style="display: block; font-size: 24px; margin-top: 4px; color: #fecaca;">
                    {{ $summary['low_stock_count'] }} Sepatu
                </strong>
            </div>
        </div>
    </div>

    <!-- Visual Analytics & Stock Progress Bars -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 28px;">
        <div class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h3 style="margin: 0; font-size: 16px; color: var(--text-main);">📊 Indikator Kesehatan Stok Gudang</h3>
                <span class="badge" style="background: #dcfce7; color: #15803d; font-weight: 700;">Good</span>
            </div>
            <p class="muted" style="margin: 0 0 16px; font-size: 12.5px;">Persentase SKU yang berada di atas batas stok minimum aman (>= 5 pasang).</p>

            @php
                $safeSkuCount = max(0, $summary['total_sku'] - $summary['low_stock_count']);
                $healthPercent = $summary['total_sku'] > 0 ? round(($safeSkuCount / $summary['total_sku']) * 100) : 100;
            @endphp

            <div style="background: var(--table-header-bg); height: 16px; border-radius: 10px; overflow: hidden; margin-bottom: 10px; border: 1px solid var(--border-color);">
                <div style="width: {{ $healthPercent }}%; height: 100%; background: linear-gradient(90deg, #10b981 0%, #059669 100%); border-radius: 10px; transition: width 0.5s ease;"></div>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 12px; color: var(--text-muted); font-weight: 700;">
                <span>Stok Aman: {{ $safeSkuCount }} SKU ({{ $healthPercent }}%)</span>
                <span>Stok Kritis: {{ $summary['low_stock_count'] }} SKU</span>
            </div>
        </div>

        <div class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin: 0;">
            <h3 style="margin: 0 0 4px; font-size: 16px; color: var(--text-main);">⚡ Shortcut Navigasi Cepat Staff</h3>
            <p class="muted" style="margin: 0 0 16px; font-size: 12.5px;">Akses langsung ke modul internal operasional gudang dan pengiriman.</p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <a href="{{ route('inventory.index') }}" style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 10px; border-radius: 10px; text-decoration: none; color: var(--text-main); font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 18px;">📦</span> Inventori
                </a>
                <a href="{{ route('tracking.index') }}" style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 10px; border-radius: 10px; text-decoration: none; color: var(--text-main); font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 18px;">🚚</span> Kiriminaja
                </a>
                <a href="{{ route('crm.index') }}" style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 10px; border-radius: 10px; text-decoration: none; color: var(--text-main); font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 18px;">◯</span> Lanjut CRM
                </a>
                <a href="{{ route('communications.index') }}" style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 10px; border-radius: 10px; text-decoration: none; color: var(--text-main); font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 8px;">
                    <span style="font-size: 18px;">🔔</span> Notifikasi
                </a>
            </div>
        </div>
    </div>

    <!-- Panels Grid: Low Stock Warnings & Latest Movements -->
    <section class="panel-grid">
        <article class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <div class="panel-head" style="margin-bottom: 16px;">
                <div>
                    <h2 style="margin: 0; font-size: 17px; color: var(--text-main);">⚠️ Stok Perlu Perhatian (Minimum Stock)</h2>
                    <p class="muted" style="margin: 2px 0 0; font-size: 12px;">Produk dengan jumlah stok di bawah batas aman</p>
                </div>
                <a href="{{ route('communications.index') }}" class="primary" style="font-size: 12px; padding: 6px 12px; background: #ef4444; text-decoration: none; border-radius: 8px; font-weight: 700;">
                    Kirim Notif Warning
                </a>
            </div>
            @include('partials.low-stock-table', ['items' => $lowStock])
        </article>

        <article class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <div class="panel-head" style="margin-bottom: 16px;">
                <div>
                    <h2 style="margin: 0; font-size: 17px; color: var(--text-main);">📋 Mutasi Stok Terbaru</h2>
                    <p class="muted" style="margin: 2px 0 0; font-size: 12px;">Catatan riwayat barang masuk, keluar, dan koreksi</p>
                </div>
                <a href="{{ route('reports.index') }}" class="primary" style="font-size: 12px; padding: 6px 12px; background: #0f766e; text-decoration: none; border-radius: 8px; font-weight: 700;">
                    Laporan Lengkap
                </a>
            </div>
            @include('partials.movements-table', ['movements' => $movements])
        </article>
    </section>
@endsection
