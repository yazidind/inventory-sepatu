@extends('layouts.app')

@section('title', 'Riwayat Pesanan & Status Pembayaran DOKU')

@section('content')
    <div style="background: linear-gradient(135deg, #0f172a 0%, #0f766e 100%); color: white; padding: 24px; border-radius: 16px; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(15, 118, 110, 0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <span style="background: rgba(255,255,255,0.2); color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">SECTION CUSTOMER</span>
                <h1 style="margin: 6px 0 0; color: white; font-size: 24px;">📋 Riwayat Pesanan &amp; Status Pembayaran DOKU</h1>
                <p style="margin: 4px 0 0; opacity: 0.9; font-size: 13.5px;">Status pembayaran tersinkronisasi otomatis. Gunakan tombol WA Chat untuk konfirmasi konfirmasi lunas langsung ke admin.</p>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('ecommerce.checkout') }}" style="background: white; color: #0f766e; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px;">
                    🛒 Buat Pesanan Baru
                </a>
                <a href="{{ route('payments.index') }}" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); color: white; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px;">
                    💳 Cek Status VA Bank
                </a>
            </div>
        </div>
    </div>

    <!-- Order History Section -->
    <section class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr style="background: var(--table-header-bg);">
                        <th style="border-top-left-radius: 8px; padding: 12px;">ID Order</th>
                        <th style="padding: 12px;">Pembeli &amp; No. WA</th>
                        <th style="padding: 12px;">Produk Sepatu</th>
                        <th style="padding: 12px;">Ekspedisi Kurir</th>
                        <th style="padding: 12px;">Total Tagihan</th>
                        <th style="padding: 12px;">Metode Pembayaran</th>
                        <th style="padding: 12px;">Status Order &amp; Live Timer</th>
                        <th style="padding: 12px;">Resi Kiriminaja</th>
                        <th style="border-top-right-radius: 8px; padding: 12px;">Aksi &amp; Konfirmasi WA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php 
                            $pay = $order->payments->first() ?? $order->payment;
                            $waPhone = preg_replace('/[^0-9]/', '', $order->customer->phone ?? '628123456789');
                            if (str_starts_with($waPhone, '0')) {
                                $waPhone = '62' . substr($waPhone, 1);
                            }
                            $waText = rawurlencode("Halo Admin, saya *" . ($order->customer->name ?? 'Pembeli') . "* ingin mengonfirmasi pesanan *#{$order->id}*.\n- Sepatu: " . ($order->shoe->name ?? 'Sepatu') . " (Size " . ($order->shoe->size ?? '-') . ")\n- Total: Rp " . number_format($order->total_price, 0, ',', '.') . "\n- Payment: " . ($pay->bank ?? 'DOKU') . " (Ref: " . ($pay->virtual_account ?? '-') . ")\n- Status: " . strtoupper($order->status) . "\nMohon diproses. Terima kasih!");
                            $waUrl = "https://wa.me/{$waPhone}?text={$waText}";
                        @endphp
                        <tr style="transition: background 0.15s ease;">
                            <td style="padding: 12px; font-weight: 700; color: var(--text-main);">#{{ $order->id }}</td>
                            <td style="padding: 12px;">
                                <strong style="color: var(--text-main);">{{ $order->customer->name }}</strong>
                                <div style="font-size: 11.5px; color: #16a34a; font-weight: 700;">📱 {{ $order->customer->phone ?? '-' }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $order->customer->email }}</div>
                            </td>
                            <td style="padding: 12px; color: var(--text-main); font-weight: 600;">
                                {{ $order->shoe->name }} <span style="font-size: 12px; color: var(--text-muted);">(Size {{ $order->shoe->size }})</span>
                                <div style="font-size: 11.5px; color: var(--text-muted);">{{ $order->quantity }} pasang</div>
                            </td>
                            <td style="padding: 12px;">
                                <div style="font-size: 12px; font-weight: 700; color: var(--text-main);">
                                    🚚 {{ $order->shipping_courier ?? 'JNE Regular' }}
                                </div>
                                <div style="font-size: 11px; color: var(--text-muted);">
                                    Ongkir: Rp {{ number_format($order->shipping_cost ?? 15000, 0, ',', '.') }}
                                </div>
                            </td>
                            <td style="padding: 12px;">
                                <strong style="color: #2563eb; font-size: 15px;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                            </td>
                            <td style="padding: 12px;">
                                @if ($pay)
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        @if ($pay->bank === 'QRIS')
                                            <span class="badge" style="background: #fef3c7; color: #d97706; font-weight: 800; align-self: flex-start;">
                                                📱 QRIS Standard
                                            </span>
                                        @else
                                            <span class="badge" style="background: #eff6ff; color: #1d4ed8; font-weight: 700; align-self: flex-start;">
                                                {{ $pay->bank ?? 'DOKU' }} VA
                                            </span>
                                        @endif
                                        <span style="font-family: monospace; font-size: 13px; font-weight: 700; color: var(--text-main);">
                                            {{ $pay->virtual_account }}
                                        </span>
                                    </div>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                @if ($order->status === 'paid')
                                    <span class="badge" style="background: #dcfce7; color: #15803d; font-weight: 700;">✓ Paid (Lunas)</span>
                                @elseif ($order->status === 'shipped')
                                    <span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 700;">🚚 Shipped</span>
                                @else
                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                        <span class="badge" style="background: #fef3c7; color: #b45309; font-weight: 700; align-self: flex-start;">⏳ Pending Payment</span>
                                        @if ($pay && $pay->expires_at)
                                            <span style="font-size: 11px; font-weight: 700; color: #d97706;" class="live-expiry-timer" data-expires="{{ $pay->expires_at->toIso8601String() }}">
                                                ⏱️ Calculating...
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                @if ($order->tracking_code)
                                    <span style="font-family: monospace; font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 4px 8px; border-radius: 6px; font-size: 12px;">
                                        {{ $order->tracking_code }}
                                    </span>
                                @else
                                    <span class="muted" style="font-size: 12px;">Menunggu Verifikasi</span>
                                @endif
                            </td>
                            <td style="padding: 12px;">
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <!-- Direct WhatsApp Chat Confirmation Button -->
                                    <a href="{{ $waUrl }}" target="_blank" style="background: #25d366; color: white; text-decoration: none; padding: 6px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 800; text-align: center; box-shadow: 0 2px 6px rgba(37, 211, 102, 0.3); display: flex; align-items: center; justify-content: center; gap: 4px;">
                                        💬 Chat Konfirmasi WA
                                    </a>

                                    @if ($pay && $pay->status === 'pending')
                                        @if ($pay->bank === 'QRIS')
                                            <button type="button" onclick="showQrisModal('{{ $pay->virtual_account }}', '{{ number_format($order->total_price, 0, ',', '.') }}')" style="background: #d97706; color: white; border: none; padding: 6px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 6px rgba(217, 119, 6, 0.3);">
                                                📱 Scan QRIS Barcode
                                            </button>
                                        @endif
                                        @if ($pay->payment_url)
                                            <button type="button" onclick="openDokuCheckout('{{ $pay->payment_url }}')" style="background: #4f46e5; color: white; border: none; padding: 6px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 6px rgba(79, 70, 229, 0.3);">
                                                💳 Bayar via DOKU Modal
                                            </button>
                                        @endif
                                        <form method="post" action="{{ route('payments.check') }}" style="margin: 0;">
                                            @csrf
                                            <input type="hidden" name="virtual_account" value="{{ $pay->virtual_account }}">
                                            <button type="submit" style="background: #16a34a; color: white; border: none; font-size: 11px; padding: 5px 8px; border-radius: 6px; cursor: pointer; font-weight: 700; width: 100%;">
                                                ⚡ Simulasi Bayar VA/QRIS
                                            </button>
                                        </form>
                                    @else
                                        <span style="font-size: 12px; color: #16a34a; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                            ✓ Lunas Terverifikasi
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 36px; color: var(--text-muted);">
                                Belum ada riwayat pesanan e-commerce.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $orders->links() }}
        </div>
    </section>

    <!-- Modal Pop-Up QRIS Standard -->
    <div id="qris-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(4px); z-index: 10000; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 20px; max-width: 400px; width: 90%; padding: 24px; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.3); position: relative;">
            <button type="button" onclick="closeQrisModal()" style="position: absolute; right: 16px; top: 16px; background: #f1f5f9; border: none; font-size: 20px; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; color: #64748b;">&times;</button>
            
            <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 12px;">
                <span style="background: #d97706; color: white; padding: 4px 10px; border-radius: 6px; font-weight: 800; font-size: 13px;">QRIS STANDARD</span>
                <span style="font-size: 12px; color: #64748b; font-weight: 600;">DOKU Gateway</span>
            </div>

            <h3 style="margin: 0 0 4px; color: #0f172a; font-size: 18px;">Pembayaran QRIS Instant</h3>
            <p style="font-size: 12px; color: #64748b; margin: 0 0 16px;">Scan QR code di bawah menggunakan aplikasi GoPay, OVO, DANA, ShopeePay, BCA, atau Livin.</p>

            <div style="background: #f8fafc; border: 2px dashed #cbd5e1; padding: 16px; border-radius: 16px; display: inline-block; margin-bottom: 16px;">
                <svg width="180" height="180" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: block; margin: 0 auto;">
                    <rect width="100" height="100" fill="white" rx="8"/>
                    <rect x="10" y="10" width="24" height="24" fill="#0f172a" rx="4"/>
                    <rect x="14" y="14" width="16" height="16" fill="white" rx="2"/>
                    <rect x="18" y="18" width="8" height="8" fill="#0f172a" rx="1"/>

                    <rect x="66" y="10" width="24" height="24" fill="#0f172a" rx="4"/>
                    <rect x="70" y="14" width="16" height="16" fill="white" rx="2"/>
                    <rect x="74" y="18" width="8" height="8" fill="#0f172a" rx="1"/>

                    <rect x="10" y="66" width="24" height="24" fill="#0f172a" rx="4"/>
                    <rect x="14" y="70" width="16" height="16" fill="white" rx="2"/>
                    <rect x="18" y="74" width="8" height="8" fill="#0f172a" rx="1"/>

                    <rect x="40" y="10" width="6" height="6" fill="#0f172a"/>
                    <rect x="52" y="10" width="6" height="6" fill="#0f172a"/>
                    <rect x="40" y="22" width="18" height="6" fill="#0f172a"/>
                    <rect x="40" y="34" width="6" height="18" fill="#0f172a"/>
                    <rect x="52" y="40" width="12" height="6" fill="#0f172a"/>
                    <rect x="10" y="40" width="12" height="6" fill="#0f172a"/>
                    <rect x="28" y="40" width="6" height="18" fill="#0f172a"/>

                    <rect x="66" y="40" width="12" height="12" fill="#0f172a"/>
                    <rect x="80" y="54" width="10" height="10" fill="#0f172a"/>
                    <rect x="40" y="66" width="12" height="12" fill="#0f172a"/>
                    <rect x="56" y="66" width="10" height="24" fill="#0f172a"/>
                    <rect x="70" y="74" width="20" height="10" fill="#0f172a"/>

                    <rect x="40" y="40" width="20" height="20" fill="#d97706" rx="4"/>
                    <text x="50" y="54" font-size="7" font-weight="bold" fill="white" text-anchor="middle">QRIS</text>
                </svg>
            </div>

            <div style="background: #fffbeb; border: 1px solid #fef3c7; border-radius: 10px; padding: 10px; margin-bottom: 16px;">
                <div style="font-size: 11px; color: #92400e; font-weight: 700;">TOTAL TAGIHAN PAYABLE:</div>
                <div id="qris-modal-amount" style="font-size: 20px; font-weight: 800; color: #d97706;">Rp 0</div>
                <div style="font-size: 11px; color: #b45309; margin-top: 2px;">Ref No: <span id="qris-modal-ref" style="font-family: monospace; font-weight: 700;"></span></div>
            </div>

            <form method="post" action="{{ route('payments.check') }}">
                @csrf
                <input type="hidden" name="virtual_account" id="qris-sim-va" value="">
                <button type="submit" style="width: 100%; background: #16a34a; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 700; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);">
                    ⚡ Simulasi Pembayaran QRIS Berhasil
                </button>
            </form>
        </div>
    </div>

    <script>
        function showQrisModal(refCode, totalAmount) {
            document.getElementById('qris-modal-ref').textContent = refCode;
            document.getElementById('qris-modal-amount').textContent = 'Rp ' + totalAmount;
            document.getElementById('qris-sim-va').value = refCode;
            document.getElementById('qris-modal-overlay').style.display = 'flex';
        }

        function closeQrisModal() {
            document.getElementById('qris-modal-overlay').style.display = 'none';
        }

        function startLiveTimers() {
            const timerElements = document.querySelectorAll('.live-expiry-timer');
            if (timerElements.length === 0) return;

            setInterval(() => {
                const now = new Date().getTime();
                timerElements.forEach(el => {
                    const expiresAttr = el.getAttribute('data-expires');
                    if (!expiresAttr) return;

                    const expiryTime = new Date(expiresAttr).getTime();
                    const distance = expiryTime - now;

                    if (distance < 0) {
                        el.textContent = '⚠️ Waktu Tagihan Expired';
                        el.style.color = '#ef4444';
                    } else {
                        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                        el.textContent = `⏱️ Sisa Waktu: ${minutes}m ${seconds}s`;
                    }
                });
            }, 1000);
        }

        document.addEventListener('DOMContentLoaded', startLiveTimers);
    </script>
@endsection
