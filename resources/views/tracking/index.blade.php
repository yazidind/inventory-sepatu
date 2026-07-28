@extends('layouts.app')

@section('title', 'Tracking dan Order (API Kiriminaja)')

@section('content')
    <div style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
            <span style="background: rgba(255,255,255,0.25); padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">SECTION INTERNAL &amp; LOGISTICS</span>
            <span style="background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700;">API Kiriminaja Integrated</span>
        </div>
        <h2 style="margin: 0 0 4px; color: white; font-size: 20px;">Pengiriman &amp; Resi API Kiriminaja</h2>
        <p style="margin: 0; opacity: 0.9; font-size: 13px;">
            Proses ekspedisi pengiriman barang dengan **API Kiriminaja** dan penerusan otomatis data transaksi ke **Lanjut CRM**.
        </p>
    </div>

    <section class="panel-grid">
        <article class="panel">
            <h2>Dispatch Order ke API Kiriminaja</h2>
            <form class="stack" method="post" action="{{ route('tracking.store') }}">
                @csrf
                <label>Pilih Pesanan
                    <select name="order_id" required>
                        <option value="">-- Pilih Pesanan Terdaftar --</option>
                        @foreach ($orders as $order)
                            <option value="{{ $order->id }}">
                                Order #{{ $order->id }} - {{ $order->customer->name }} ({{ $order->shoe->name }}) - {{ strtoupper($order->status) }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>Status Pengiriman Ekspedisi
                    <select name="status" required>
                        <option value="shipped">Shipped (Sedang Dikirim Kiriminaja)</option>
                        <option value="delivered">Delivered (Sampai di Tujuan)</option>
                        <option value="paid">Paid (Lunas)</option>
                        <option value="cancelled">Cancelled (Dibatalkan)</option>
                    </select>
                </label>
                <label>Kode Tracking Kiriminaja (Opsional - Dibuat otomatis jika kosong)
                    <input name="tracking_code" placeholder="Contoh: KRA0000000101">
                </label>
                <button class="primary" type="submit" style="background: #0284c7;">Dispatch ke API Kiriminaja &amp; Sync ke Lanjut CRM</button>
            </form>
        </article>

        <article class="panel">
            <h2>Hubungan Integrasi System Architecture</h2>
            <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13px; color: #334155;">
                <div style="padding: 12px; background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px;">
                    <h4 style="margin: 0 0 4px; color: #0369a1;">🚚 API Kiriminaja Sync</h4>
                    <p style="margin: 0; line-height: 1.5; color: #475467;">
                        Mengirim data barang, penerima, dan alamat ke webhook API Kiriminaja untuk menerbitkan resi asli kurir.
                    </p>
                </div>
                <div style="padding: 12px; background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px;">
                    <h4 style="margin: 0 0 4px; color: #7e22ce;">📊 Lanjut CRM Connection</h4>
                    <p style="margin: 0; line-height: 1.5; color: #475467;">
                        Setelah resi diterbitkan, data langsung diteruskan ke node <strong>Lanjut CRM</strong> untuk pencatatan loyalitas pelanggan.
                    </p>
                    <a href="{{ route('crm.index') }}" style="display: inline-block; margin-top: 8px; color: #7e22ce; font-weight: 700; text-decoration: none;">
                        → Lihat Dashboard Lanjut CRM
                    </a>
                </div>
            </div>
        </article>
    </section>

    <section class="panel">
        <h2>Daftar Pesanan &amp; Status Tracking</h2>
        <table>
            <thead>
                <tr>
                    <th>ID Order</th>
                    <th>Pelanggan</th>
                    <th>Produk Sepatu</th>
                    <th>Status</th>
                    <th>Nomor Resi Kiriminaja</th>
                    <th>Tujuan Pengiriman</th>
                    <th>Status CRM</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>#{{ $order->id }}</strong></td>
                        <td>
                            <strong>{{ $order->customer->name }}</strong>
                            <div style="font-size: 12px; color: #64748b;">{{ $order->customer->email }}</div>
                        </td>
                        <td>{{ $order->shoe->name }} (Qty: {{ $order->quantity }})</td>
                        <td>
                            @if ($order->status === 'shipped')
                                <span class="badge" style="background: #e0f2fe; color: #0369a1;">SHIPPED</span>
                            @elseif ($order->status === 'delivered')
                                <span class="badge" style="background: #dcfce7; color: #15803d;">DELIVERED</span>
                            @elseif ($order->status === 'paid')
                                <span class="badge" style="background: #ecfdf5; color: #047857;">PAID</span>
                            @else
                                <span class="badge" style="background: #fef3c7; color: #b45309;">{{ strtoupper($order->status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($order->tracking_code)
                                <span style="font-family: monospace; font-weight: 700; color: #0284c7; background: #f0f9ff; padding: 4px 8px; border-radius: 4px;">
                                    {{ $order->tracking_code }}
                                </span>
                            @else
                                <span class="muted">Belum ada resi</span>
                            @endif
                        </td>
                        <td style="font-size: 13px; color: #475467; max-width: 250px;">
                            {{ $order->shipping_address ?? $order->customer->address ?? '-' }}
                        </td>
                        <td>
                            @if ($order->tracking_code)
                                <span class="badge" style="background: #f3e8ff; color: #6b21a8;">Synced to CRM</span>
                            @else
                                <span class="muted">Waiting</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align: center; padding: 24px; color: #64748b;">Belum ada pesanan untuk ditracking.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top: 16px;">
            {{ $orders->links() }}
        </div>
    </section>
@endsection
