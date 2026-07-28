@extends('layouts.app')

@section('title', 'Lanjut CRM (Customer Relationship Management)')

@section('content')
<div class="stack">
    <!-- Header Banner -->
    <div style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); color: white; padding: 24px; border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.3);">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 8px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 700;">Diagram Node: Lanjut CRM</span>
                <span style="background: #22c55e; color: black; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 700;">Connected via Kiriminaja API &amp; WhatsApp Gateway</span>
            </div>
            <span style="background: rgba(37, 211, 102, 0.2); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.4); padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 700;">
                💬 WA Auto-Notification Active
            </span>
        </div>
        <h2 style="margin: 0 0 8px; font-size: 24px; color: white;">Lanjut CRM &amp; Integration WhatsApp Admin</h2>
        <p style="margin: 0; opacity: 0.9; max-width: 750px; font-size: 14px; line-height: 1.5;">
            Data pesanan dari <strong>Tracking dan Order (API Kiriminaja)</strong> secara otomatis disinkronkan ke modul <strong>Lanjut CRM</strong>. Ketika pembayaran selesai, sistem otomatis membuat pesan konfirmasi dan Admin dapat langsung mengirimkan chat WhatsApp ke pembeli.
        </p>
    </div>

    <!-- Metrics Cards -->
    <div class="stats" style="grid-template-columns: repeat(4, 1fr); gap: 16px;">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px;">
            <span style="color: #64748b; font-size: 13px; font-weight: 600;">Total Pelanggan Terdaftar</span>
            <strong style="font-size: 28px; color: #1e1b4b; margin-top: 6px; display: block;">{{ $metrics['total_customers'] }}</strong>
        </div>
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px;">
            <span style="color: #64748b; font-size: 13px; font-weight: 600;">Pesanan Dikirim (Kiriminaja API)</span>
            <strong style="font-size: 28px; color: #0284c7; margin-top: 6px; display: block;">{{ $metrics['shipped_orders'] }}</strong>
        </div>
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px;">
            <span style="color: #64748b; font-size: 13px; font-weight: 600;">Pesanan Lunas (Cek VA Bank)</span>
            <strong style="font-size: 28px; color: #16a34a; margin-top: 6px; display: block;">{{ $metrics['paid_orders'] }}</strong>
        </div>
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px;">
            <span style="color: #64748b; font-size: 13px; font-weight: 600;">Notifikasi WA Admin Terkirim</span>
            <strong style="font-size: 28px; color: #15803d; margin-top: 6px; display: block;">{{ $metrics['wa_sent_count'] }}</strong>
        </div>
    </div>

    @if (session('status'))
        <div style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 8px; font-weight: 600; font-size: 14px;">
            ✓ {{ session('status') }}
        </div>
    @endif

    <!-- Synced CRM Orders Table -->
    <div class="panel">
        <div class="panel-head" style="border-bottom: 1px solid #edf2f7; padding-bottom: 16px; margin-bottom: 16px;">
            <div>
                <h3 style="margin: 0; font-size: 18px;">Data Pesanan &amp; Pelanggan Ter-sync ke CRM</h3>
                <p class="muted" style="margin: 4px 0 0; font-size: 13px;">Daftar transaksi yang diteruskan dari Kiriminaja ke Lanjut CRM beserta aksi WhatsApp Admin</p>
            </div>
            <span class="badge" style="background: #e0e7ff; color: #3730a3;">Real-time Sync Active</span>
        </div>

        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>CRM Sync ID</th>
                    <th>Pelanggan</th>
                    <th>Sepatu / Produk</th>
                    <th>Total Transaksi</th>
                    <th>Nomor Resi Kiriminaja</th>
                    <th>Status CRM</th>
                    <th>Aksi WhatsApp Admin</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($syncedOrders as $order)
                    @php
                        $phoneRaw = preg_replace('/[^0-9]/', '', $order->customer->phone ?? '628123456789');
                        if (str_starts_with($phoneRaw, '0')) {
                            $phoneRaw = '62' . substr($phoneRaw, 1);
                        }
                        $waMsg = "Halo " . ($order->customer->name ?? 'Pelanggan') . ", ini Admin dari Toko Sepatu. Pembayaran pesanan #" . $order->id . " (" . ($order->shoe->name ?? 'Sepatu') . ") sebesar Rp " . number_format($order->total_price, 0, ',', '.') . " telah berhasil diverifikasi!\n\nNomor Resi Kiriminaja: " . ($order->tracking_code ?? '-') . "\n\nTerima kasih telah berbelanja. Ada yang bisa kami bantu?";
                        $waUrl = "https://wa.me/{$phoneRaw}?text=" . rawurlencode($waMsg);
                    @endphp
                    <tr>
                        <td>
                            <span style="font-family: monospace; font-weight: 700; color: #4338ca;">CRM-{{ sprintf('%06d', $order->id) }}</span>
                            <div style="font-size: 11px; color: #64748b;">{{ $order->updated_at->format('d M Y, H:i') }}</div>
                        </td>
                        <td>
                            <strong>{{ $order->customer->name }}</strong>
                            <div style="font-size: 12px; color: #16a34a; font-weight: 600;">📱 {{ $order->customer->phone ?? '-' }}</div>
                            <div style="font-size: 11px; color: #64748b;">{{ $order->customer->email }}</div>
                        </td>
                        <td>
                            {{ $order->shoe->name }}
                            <div style="font-size: 12px; color: #64748b;">Qty: {{ $order->quantity }} pasang</div>
                        </td>
                        <td>
                            <strong style="color: #2563eb;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            <span style="font-family: monospace; background: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-weight: 600; color: #0284c7;">
                                {{ $order->tracking_code }}
                            </span>
                        </td>
                        <td>
                            <span class="badge" style="background: #dcfce7; color: #15803d;">
                                Synced &amp; Active
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 6px; align-items: flex-start;">
                                <a href="{{ $waUrl }}" target="_blank" style="background: #25d366; color: white; text-decoration: none; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(37, 211, 102, 0.3);">
                                    💬 Direct Chat WA Admin
                                </a>
                                <form method="POST" action="{{ route('crm.send-wa', $order) }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="background: #0284c7; color: white; border: none; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; cursor: pointer;">
                                        ⚡ Generate/Resend Log WA
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: #64748b;">
                            Belum ada data pesanan yang disinkronkan ke CRM. Lakukan checkout di E-commerce atau pemrosesan resi di API Kiriminaja.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            {{ $syncedOrders->links() }}
        </div>
    </div>

    <!-- WhatsApp Communication History Panel -->
    <div class="panel" style="margin-top: 24px;">
        <div class="panel-head" style="border-bottom: 1px solid #edf2f7; padding-bottom: 16px; margin-bottom: 16px;">
            <div>
                <h3 style="margin: 0; font-size: 18px; display: flex; align-items: center; gap: 8px;">
                    <span style="color: #25d366;">💬</span> Riwayat Chat &amp; Notifikasi WhatsApp Admin
                </h3>
                <p class="muted" style="margin: 4px 0 0; font-size: 13px;">Daftar pesan WhatsApp yang dibuat secara otomatis oleh sistem saat pembayaran selesai atau dipicu oleh Admin</p>
            </div>
            <span class="badge" style="background: #dcfce7; color: #166534;">Channel: WhatsApp</span>
        </div>

        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Nomor WhatsApp Customer</th>
                    <th>Subjek Notifikasi</th>
                    <th>Isi Pesan Chat Admin</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($waMessages as $msg)
                    <tr>
                        <td style="font-size: 12px; color: #64748b; white-space: nowrap;">
                            {{ $msg->created_at ? $msg->created_at->format('d M Y, H:i:s') : '-' }}
                        </td>
                        <td>
                            <strong style="color: #16a34a; font-family: monospace;">📱 {{ $msg->recipient ?? '-' }}</strong>
                        </td>
                        <td style="font-weight: 600; color: #1e1b4b;">
                            {{ $msg->subject }}
                        </td>
                        <td style="font-size: 13px; color: #334155; max-width: 400px; line-height: 1.4;">
                            {{ $msg->message }}
                        </td>
                        <td>
                            <span class="badge" style="background: #dcfce7; color: #15803d; font-weight: 700;">
                                ✓ {{ ucfirst($msg->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 24px; color: #64748b;">
                            Belum ada riwayat chat WhatsApp terkirim. Lakukan pembayaran pada pesanan e-commerce untuk melihat notifikasi otomatis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
