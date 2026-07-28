@extends('layouts.app')

@section('title', 'Form Pemesanan & Checkout DOKU')

@section('content')
    <div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%); color: white; padding: 24px; border-radius: 16px; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(37, 99, 235, 0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <span style="background: rgba(255,255,255,0.2); color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">SECTION CUSTOMER</span>
                <h1 style="margin: 6px 0 0; color: white; font-size: 24px;">🛒 Form Pemesanan &amp; Checkout DOKU</h1>
                <p style="margin: 4px 0 0; opacity: 0.9; font-size: 13.5px;">Input data pengiriman, pilih produk &amp; kurir pengiriman, dan bayar via DOKU / QRIS / VA Bank.</p>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('ecommerce.index') }}" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); color: white; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px;">
                    👟 Kembali ke Katalog
                </a>
                <a href="{{ route('ecommerce.orders') }}" style="background: white; color: #1e3a8a; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px;">
                    📋 Riwayat Pesanan
                </a>
            </div>
        </div>
    </div>

    <!-- Payment Prompt Side-by-Side Cards (CARD 1 Left, CARD 2 Right - No Overlapping) -->
    @if (session('payment_url') || session('virtual_account'))
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; align-items: start; margin-bottom: 28px;">
            
            <!-- LEFT CARD: CARD 1 - DOKU Sandbox Payment Prompt -->
            <div style="background: #eff6ff; border: 2px solid #2563eb; padding: 20px; border-radius: 16px; box-shadow: 0 8px 24px rgba(37, 99, 235, 0.15);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span style="background: #2563eb; color: white; padding: 4px 10px; border-radius: 6px; font-weight: 800; font-size: 12px;">CARD 1: DOKU PAYMENT</span>
                    <span style="font-size: 12px; color: #1e40af; font-weight: 700;">Status: Pending Payment</span>
                </div>

                <h3 style="margin: 0 0 6px; color: #1e40af; font-size: 18px; font-weight: 800;">🎉 Tagihan DOKU Sandbox Terbit</h3>
                <p style="margin: 0 0 14px; font-size: 13px; color: #1e3a8a;">
                    Nomor tagihan pesanan telah dibuat. Pop-up checkout DOKU Sandbox terbuka di layar untuk memilih metode pembayaran (VA Bank / QRIS).
                </p>

                <div style="background: white; border: 1px solid #bfdbfe; padding: 12px; border-radius: 10px; margin-bottom: 14px; font-size: 13px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                        <span style="color: #64748b;">Ref Token / VA:</span>
                        <strong style="font-family: monospace; font-size: 14px; color: #0f172a;">{{ session('virtual_account') }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: #64748b;">Total Tagihan:</span>
                        <strong style="color: #2563eb; font-size: 15px;">Rp {{ session('amount') }}</strong>
                    </div>
                </div>

                <button type="button" onclick="openDokuCheckout('{{ session('payment_url') }}')" style="width: 100%; background: #2563eb; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 800; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
                    💳 Buka Ulang Pop-Up DOKU Sandbox
                </button>
            </div>

            <!-- RIGHT CARD: CARD 2 - Side-by-Side Card Simulasi Bayar Lunas (Sebelah Kanan, No Overlap) -->
            <div style="background: #f0fdf4; border: 2px solid #16a34a; padding: 20px; border-radius: 16px; box-shadow: 0 8px 24px rgba(22, 163, 74, 0.15);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <span style="background: #16a34a; color: white; padding: 4px 10px; border-radius: 6px; font-weight: 800; font-size: 12px;">CARD 2: VERIFIKASI BAYAR LUNAS</span>
                    <span style="font-size: 12px; color: #15803d; font-weight: 700;">⚡ Real-time Verifier</span>
                </div>

                <h3 style="margin: 0 0 6px; color: #166534; font-size: 18px; font-weight: 800;">⚡ Konfirmasi Pembayaran Lunas</h3>
                <p style="margin: 0 0 14px; font-size: 13px; color: #15803d;">
                    Setelah memilih metode pembayaran &amp; mendapatkan kode VA di DOKU, klik tombol di bawah untuk menyimulasikan bayar lunas. Pop-up DOKU akan otomatis ditutup dalam beberapa detik.
                </p>

                <form method="post" action="{{ route('payments.check') }}" style="margin-bottom: 10px;" onsubmit="handlePaidVerification(event)">
                    @csrf
                    <input type="hidden" name="virtual_account" value="{{ session('virtual_account') }}">
                    <button type="submit" style="width: 100%; background: #16a34a; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 800; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);">
                        ✓ Verifikasi Bayar Lunas (Auto-Close DOKU)
                    </button>
                </form>

                <a href="{{ route('ecommerce.orders') }}" style="display: block; text-align: center; background: rgba(22, 163, 74, 0.1); color: #166534; text-decoration: none; padding: 10px; border-radius: 8px; font-weight: 700; font-size: 12.5px;">
                    📋 Cek Status di Riwayat Pesanan &rarr;
                </a>
            </div>
        </div>
    @endif

    <div style="max-width: 840px; margin: 0 auto;">
        <article class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03); background: var(--bg-card);">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                <span style="background: #dcfce7; color: #15803d; padding: 10px; border-radius: 12px; display: inline-flex;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </span>
                <div>
                    <h2 style="margin: 0; font-size: 19px; color: var(--text-main);">1. Detail Pengiriman &amp; Pemesanan Sepatu</h2>
                    <p class="muted" style="margin: 2px 0 0; font-size: 12.5px;">Isi data diri pembeli dan alamat tujuan untuk pengiriman via Kiriminaja</p>
                </div>
            </div>

            <form class="stack" method="post" action="{{ route('ecommerce.store') }}" id="ecommerce-order-form">
                @csrf

                <!-- Section Identitas Pembeli -->
                <div style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 16px; border-radius: 12px; margin-bottom: 16px;">
                    <div style="font-weight: 800; font-size: 14px; color: var(--text-main); margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                        <span>👤</span> Data Identitas Pembeli &amp; Kontak WhatsApp
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; margin-bottom: 12px;">
                        <label>Nama Lengkap Pembeli
                            <input name="customer_name" value="{{ old('customer_name') }}" placeholder="Contoh: Ahmad Yazid" required style="border-radius: 8px;">
                        </label>
                        <label>Email Pembeli
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="yazid@example.com" required style="border-radius: 8px;">
                        </label>
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label>Nomor WhatsApp Pembeli (Untuk Konfirmasi WA Chat)
                            <input name="customer_phone" value="{{ old('customer_phone') }}" placeholder="081234567890" required style="border-radius: 8px; font-weight: 700;">
                        </label>
                    </div>

                    <div>
                        <label>Alamat Lengkap Tujuan Pengiriman
                            <textarea name="shipping_address" rows="3" placeholder="Jl. Merdeka No. 45, RT 02/RW 05, Kecamatan Kebayoran Baru, Jakarta Selatan, 12110" required style="border-radius: 8px;">{{ old('shipping_address') }}</textarea>
                        </label>
                    </div>
                </div>

                <!-- Section Produk & Jumlah -->
                <div style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 16px; border-radius: 12px; margin-bottom: 16px;">
                    <div style="font-weight: 800; font-size: 14px; color: var(--text-main); margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                        <span>👟</span> Pilih Sepatu &amp; Layanan Ekspedisi Pengiriman
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label>Pilih Produk Sepatu
                            <select name="shoe_id" id="order_shoe_select" onchange="calculateOrderTotal()" required style="border-radius: 8px; font-weight: 600; padding: 10px;">
                                <option value="" data-price="0">-- Pilih Produk Sepatu --</option>
                                @foreach ($shoes as $shoe)
                                    <option value="{{ $shoe->id }}" data-price="{{ $shoe->selling_price }}" @selected(old('shoe_id', $selectedShoeId) == $shoe->id)>
                                        👟 {{ $shoe->name }} | Size {{ $shoe->size }} (Stok: {{ $shoe->stock }}) - Rp {{ number_format($shoe->selling_price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px;">
                        <label>Jumlah Pasang
                            <input type="number" name="quantity" id="order_quantity_input" min="1" value="{{ old('quantity', 1) }}" onchange="calculateOrderTotal()" onkeyup="calculateOrderTotal()" required style="border-radius: 8px; padding: 10px;">
                        </label>
                        
                        <label>Pilih Layanan Kurir (Kiriminaja Rates)
                            <select name="shipping_courier" id="order_courier_select" onchange="calculateOrderTotal()" required style="border-radius: 8px; font-weight: 600; padding: 10px; background: var(--bg-card);">
                                <option value="JNE_REG" data-rate="15000" @selected(old('shipping_courier') == 'JNE_REG')>🚚 JNE Regular (2-3 hari) - Rp 15.000 / pasang</option>
                                <option value="JNT_EZ" data-rate="18000" @selected(old('shipping_courier') == 'JNT_EZ')>⚡ J&amp;T Express (1-2 hari) - Rp 18.000 / pasang</option>
                                <option value="SICEPAT_BEST" data-rate="22000" @selected(old('shipping_courier') == 'SICEPAT_BEST')>🚀 SiCepat BEST (1 hari) - Rp 22.000 / pasang</option>
                                <option value="POS_KILAT" data-rate="12000" @selected(old('shipping_courier') == 'POS_KILAT')>📦 POS Kilat Khusus (2-4 hari) - Rp 12.000 / pasang</option>
                            </select>
                        </label>
                    </div>
                </div>

                <!-- Rincian Breakdown Harga & Automatic Price Calculator Display -->
                <div style="background: var(--bg-card); border: 2px solid #2563eb; padding: 18px; border-radius: 14px; margin-bottom: 18px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);">
                    <h4 style="margin: 0 0 10px; font-size: 15px; color: var(--text-main); font-weight: 800;">📊 Rincian Kalkulasi Total Tagihan</h4>
                    
                    <div style="display: flex; justify-content: space-between; font-size: 13.5px; color: var(--text-muted); margin-bottom: 6px;">
                        <span>Subtotal Harga Sepatu:</span>
                        <strong id="calc_product_subtotal" style="color: var(--text-main);">Rp 0</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 13.5px; color: var(--text-muted); margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px dashed var(--border-color);">
                        <span>Ongkos Kirim Ekspedisi:</span>
                        <strong id="calc_shipping_total" style="color: var(--text-main);">Rp 0</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 14px; font-weight: 800; color: var(--text-main);">GRAND TOTAL TAGIHAN:</span>
                        <strong id="calc_grand_total" style="font-size: 24px; color: #2563eb; font-weight: 800;">Rp 0</strong>
                    </div>
                </div>

                <button class="primary" type="submit" style="background: #2563eb; border-radius: 10px; font-size: 15px; font-weight: 800; padding: 14px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);">
                    🚀 Proses Pesanan &amp; Buka DOKU Sandbox
                </button>
            </form>
        </article>
    </div>

    <!-- Price Calculation & Native DOKU Pop-Up Script -->
    <script>
        function calculateOrderTotal() {
            const shoeSelect = document.getElementById('order_shoe_select');
            const qtyInput = document.getElementById('order_quantity_input');
            const courierSelect = document.getElementById('order_courier_select');

            const subtotalEl = document.getElementById('calc_product_subtotal');
            const shippingEl = document.getElementById('calc_shipping_total');
            const grandTotalEl = document.getElementById('calc_grand_total');

            if (!shoeSelect || !qtyInput || !courierSelect) return;

            const selectedShoe = shoeSelect.options[shoeSelect.selectedIndex];
            const priceUnit = parseFloat(selectedShoe ? selectedShoe.getAttribute('data-price') : 0) || 0;
            const qty = parseInt(qtyInput.value) || 0;

            const selectedCourier = courierSelect.options[courierSelect.selectedIndex];
            const rateUnit = parseFloat(selectedCourier ? selectedCourier.getAttribute('data-rate') : 15000) || 15000;

            const productSubtotal = priceUnit * qty;
            const totalShipping = rateUnit * qty;
            const grandTotal = productSubtotal + totalShipping;

            if (subtotalEl) subtotalEl.textContent = 'Rp ' + productSubtotal.toLocaleString('id-ID');
            if (shippingEl) shippingEl.textContent = 'Rp ' + totalShipping.toLocaleString('id-ID');
            if (grandTotalEl) grandTotalEl.textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }

        function handlePaidVerification(e) {
            const va = "{{ session('virtual_account') }}";
            const bank = "{{ session('bank') ?? 'DOKU Sandbox VA' }}";
            const amount = "{{ session('amount') }}";

            // Wait 2.5 seconds (gives user time to see DOKU VA), then auto-close DOKU and pop up payment success modal!
            setTimeout(function() {
                if (typeof closeDokuModalIfOpen === 'function') {
                    closeDokuModalIfOpen();
                }
                if (typeof showPaymentSuccessModal === 'function') {
                    showPaymentSuccessModal(va, bank, amount);
                }
            }, 2500);
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculateOrderTotal();

            @if (session('payment_url'))
                setTimeout(function() {
                    openDokuCheckout("{{ session('payment_url') }}");
                }, 300);
            @endif

            @if (session('status') && str_contains(session('status'), 'berhasil diverifikasi'))
                showPaymentSuccessModal("{{ session('virtual_account') }}", "{{ session('bank') }}", "{{ session('amount') }}");
            @endif
        });
    </script>
@endsection
