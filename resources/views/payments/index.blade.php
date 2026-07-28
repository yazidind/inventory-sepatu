@extends('layouts.app')

@section('title', 'Payment Gateway & Verifikasi Cek VA Bank')

@section('content')
    <!-- Payment Gateway Hero Header -->
    <div style="background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%); color: white; padding: 28px 24px; border-radius: 16px; margin-bottom: 28px; box-shadow: 0 12px 36px rgba(4, 120, 87, 0.25); position: relative; overflow: hidden;">
        <div style="position: absolute; right: -40px; top: -40px; width: 220px; height: 220px; background: rgba(255,255,255,0.08); border-radius: 50%; pointer-events: none;"></div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; position: relative; z-index: 1;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span style="background: #059669; color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; letter-spacing: 0.5px;">PAYMENT GATEWAY ENGINE</span>
                    <span style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.25); color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">✓ Bank VA &amp; DOKU Synchronized</span>
                </div>
                <h1 style="margin: 0 0 6px; color: white; font-size: 26px; font-weight: 800;">Pemrosesan &amp; Verifikasi VA Bank</h1>
                <p style="margin: 0; opacity: 0.9; font-size: 14px; max-width: 680px; line-height: 1.5;">
                    Verifikasi nomor Virtual Account untuk otomatis memperbarui status pesanan menjadi **Paid**, menggenerasi nomor resi **API Kiriminaja**, dan mencatat riwayat transaksi di **Lanjut CRM**.
                </p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="{{ route('ecommerce.index') }}" class="primary" style="background: #ffffff; color: #064e3b; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    🛒 Kembalike E-Commerce
                </a>
            </div>
        </div>

        <!-- Metric Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-top: 20px; position: relative; z-index: 1;">
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 12px 16px; border-radius: 10px;">
                <span style="font-size: 11px; opacity: 0.8; text-transform: uppercase; font-weight: 700;">💳 Total Tagihan VA Issued</span>
                <strong style="display: block; font-size: 20px; margin-top: 2px;">{{ $payments->total() }} Transaksi</strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 12px 16px; border-radius: 10px;">
                <span style="font-size: 11px; opacity: 0.8; text-transform: uppercase; font-weight: 700;">✓ Terverifikasi Lunas</span>
                <strong style="display: block; font-size: 20px; margin-top: 2px; color: #a7f3d0;">
                    {{ $payments->where('status', 'paid')->count() }} Lunas
                </strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 12px 16px; border-radius: 10px;">
                <span style="font-size: 11px; opacity: 0.8; text-transform: uppercase; font-weight: 700;">⏳ Menunggu Pembayaran</span>
                <strong style="display: block; font-size: 20px; margin-top: 2px; color: #fde68a;">
                    {{ $payments->where('status', 'pending')->count() }} Pending
                </strong>
            </div>
        </div>
    </div>

    <!-- Section Grid: Checker Form & Flow Diagram -->
    <section class="panel-grid" style="margin-bottom: 28px;">
        <!-- Left: Quick Verifier Form -->
        <article class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                <span style="background: #dcfce7; color: #15803d; padding: 8px; border-radius: 10px; display: inline-flex;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </span>
                <div>
                    <h2 style="margin: 0; font-size: 17px; color: var(--text-main);">Form Cek &amp; Verifikasi VA Bank</h2>
                    <p class="muted" style="margin: 2px 0 0; font-size: 12px;">Masukkan nomor VA untuk mensimulasikan pembayaran lunas</p>
                </div>
            </div>

            <form class="stack" method="post" action="{{ route('payments.check') }}">
                @csrf
                <label>Nomor Virtual Account / Kode QRIS
                    <input name="virtual_account" id="input_va_check" placeholder="Contoh: 800000000101 atau 936000000102" value="{{ old('virtual_account') }}" required style="border-radius: 8px; font-family: monospace; font-size: 14px; font-weight: 700;">
                </label>
                
                <button class="primary" type="submit" style="background: #059669; border-radius: 8px; font-weight: 700; font-size: 14px; padding: 11px; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);">
                    ✓ Verifikasi &amp; Lunaskan Pembayaran
                </button>
            </form>

            <div style="margin-top: 20px; padding: 14px; background: var(--table-header-bg); border: 1px solid var(--border-color); border-radius: 10px;">
                <h4 style="margin: 0 0 8px; font-size: 13px; color: var(--text-main);">ℹ️ Kode Prefix Bank Virtual Account &amp; QRIS:</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 12px; color: var(--text-muted);">
                    <div style="background: var(--bg-card); padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-color);">
                        <strong>BCA:</strong> <code>8000...</code>
                    </div>
                    <div style="background: var(--bg-card); padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-color);">
                        <strong>Mandiri:</strong> <code>88012...</code>
                    </div>
                    <div style="background: var(--bg-card); padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-color);">
                        <strong>BNI:</strong> <code>8241...</code>
                    </div>
                    <div style="background: var(--bg-card); padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-color);">
                        <strong>BRI:</strong> <code>8888...</code>
                    </div>
                    <div style="background: var(--bg-card); padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-color); grid-column: 1 / -1;">
                        <strong>QRIS Standard:</strong> <code>93600...</code>
                    </div>
                </div>
            </div>
        </article>

        <!-- Right: Flow Diagram Workflow -->
        <article class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                <span style="background: #dbeafe; color: #1d4ed8; padding: 8px; border-radius: 10px; display: inline-flex;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </span>
                <div>
                    <h2 style="margin: 0; font-size: 17px; color: var(--text-main);">Alur Otomatisasi Sistem (System Pipeline)</h2>
                    <p class="muted" style="margin: 2px 0 0; font-size: 12px;">Proses terintegrasi setelah pembayaran diverifikasi</p>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
                <div style="padding: 12px; background: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 8px; color: #1e3a8a;">
                    <strong>1. Pemesanan E-Commerce:</strong> Pelanggan checkout sepatu dan sistem memotong stok inventori real-time.
                </div>
                <div style="padding: 12px; background: #fef3c7; border-left: 4px solid #d97706; border-radius: 8px; color: #92400e;">
                    <strong>2. DOKU / QRIS / VA Issued:</strong> Payment Gateway menerbitkan nomor Virtual Account / link pembayaran DOKU.
                </div>
                <div style="padding: 12px; background: #dcfce7; border-left: 4px solid #10b981; border-radius: 8px; color: #065f46;">
                    <strong>3. Cek VA Bank (Proses Saat Ini):</strong> Memperbarui status pembayaran menjadi <code>PAID</code>.
                </div>
                <div style="padding: 12px; background: #e0f2fe; border-left: 4px solid #0284c7; border-radius: 8px; color: #075985;">
                    <strong>4. API Kiriminaja Auto-Dispatch:</strong> Sistem otomatis mencetak resi pengiriman ekspedisi.
                </div>
                <div style="padding: 12px; background: #faf5ff; border-left: 4px solid #9333ea; border-radius: 8px; color: #581c87;">
                    <strong>5. Lanjut CRM:</strong> Riwayat belanja pelanggan tercatat otomatis di modul CRM.
                </div>
            </div>
        </article>
    </section>

    <!-- Payment History Table -->
    <section class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <div class="panel-head" style="margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="margin: 0; font-size: 19px; color: var(--text-main);">📋 Histori Pembayaran Payment Gateway</h2>
                <p class="muted" style="margin: 4px 0 0; font-size: 13px;">Seluruh Virtual Account dan transaksi yang diterbitkan oleh Payment Gateway</p>
            </div>
            <div style="display: flex; gap: 8px; align-items: center; background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 6px 12px; border-radius: 8px; width: 300px; max-width: 100%;">
                <span style="color: var(--text-muted);">🔍</span>
                <input type="text" id="payment-search-input" onkeyup="filterPaymentTable()" placeholder="Cari VA, Bank, atau Pelanggan..." style="border: none; outline: none; background: transparent; padding: 0; min-height: auto; font-size: 13px; color: var(--text-main);">
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table id="payments-table" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr style="background: var(--table-header-bg);">
                        <th style="border-top-left-radius: 8px; padding: 12px;">Virtual Account / Ref</th>
                        <th style="padding: 12px;">Bank / Channel</th>
                        <th style="padding: 12px;">Order &amp; Pelanggan</th>
                        <th style="padding: 12px;">Jumlah Tagihan</th>
                        <th style="padding: 12px;">Status VA</th>
                        <th style="padding: 12px;">Batas Waktu (Expires)</th>
                        <th style="border-top-right-radius: 8px; padding: 12px;">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr style="transition: background 0.15s ease;">
                            <td style="padding: 12px;">
                                <strong style="font-family: monospace; font-size: 14px; color: var(--text-main);">{{ $payment->virtual_account }}</strong>
                                @if ($payment->payment_url)
                                    <div style="margin-top: 4px; display: flex; gap: 6px; flex-wrap: wrap;">
                                        <button type="button" onclick="openDokuCheckout('{{ $payment->payment_url }}')" style="font-size: 11px; background: #4f46e5; color: white; border: none; padding: 4px 8px; border-radius: 6px; cursor: pointer; font-weight: 700;">
                                            💳 DOKU Modal
                                        </button>
                                        <a href="{{ $payment->payment_url }}" target="_blank" style="font-size: 11px; background: #e0e7ff; color: #4338ca; padding: 4px 8px; border-radius: 6px; text-decoration: none; font-weight: 700;">
                                            🔗 Open Link
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                @if ($payment->bank === 'QRIS')
                                    <span class="badge" style="background: #fef3c7; color: #d97706; font-weight: 800;">
                                        📱 QRIS
                                    </span>
                                @else
                                    <span class="badge" style="background: #eff6ff; color: #1d4ed8; font-weight: 700;">
                                        {{ $payment->bank ?? 'BCA' }} VA
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                <strong style="color: var(--text-main);">Order #{{ $payment->order_id }}</strong>
                                <div style="font-size: 12px; color: var(--text-muted);">
                                    {{ $payment->order->customer->name ?? 'Pelanggan' }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                <strong style="color: #2563eb; font-size: 15px;">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>
                            </td>
                            <td style="padding: 12px;">
                                @if ($payment->status === 'paid')
                                    <span class="badge" style="background: #dcfce7; color: #15803d; font-weight: 800;">✓ PAID (Lunas)</span>
                                @else
                                    <span class="badge" style="background: #fef3c7; color: #b45309; font-weight: 800;">⏳ PENDING</span>
                                @endif
                            </td>
                            <td style="padding: 12px; font-size: 12.5px; color: var(--text-muted);">
                                {{ optional($payment->expires_at)->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td style="padding: 12px;">
                                @if ($payment->status === 'pending')
                                    <form method="post" action="{{ route('payments.check') }}" style="margin: 0;">
                                        @csrf
                                        <input type="hidden" name="virtual_account" value="{{ $payment->virtual_account }}">
                                        <button type="submit" style="background: #059669; color: white; border: none; font-size: 12px; padding: 6px 12px; border-radius: 8px; cursor: pointer; font-weight: 700; box-shadow: 0 2px 6px rgba(5, 150, 105, 0.3);">
                                            ⚡ Verifikasi Pembayaran Ini
                                        </button>
                                    </form>
                                @else
                                    <span style="font-size: 12px; color: #16a34a; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                        ✓ Lunas Terverifikasi
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 36px; color: var(--text-muted);">
                                Belum ada data pembayaran Virtual Account / QRIS.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $payments->links() }}
        </div>
    </section>

    <!-- Inline Filter Script -->
    <script>
        function filterPaymentTable() {
            const query = document.getElementById('payment-search-input').value.toLowerCase();
            const rows = document.querySelectorAll('#payments-table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }
    </script>
@endsection
