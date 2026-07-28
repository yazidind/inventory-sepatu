@extends('layouts.app')

@section('title', 'Registrasi Pelanggan Baru - E-Commerce Customer')

@section('content')
    <div style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: white; padding: 24px; border-radius: 16px; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(37, 99, 235, 0.2);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div>
                <span style="background: rgba(255,255,255,0.2); color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">SECTION CUSTOMER</span>
                <h1 style="margin: 6px 0 0; color: white; font-size: 24px;">👤 Registrasi Profil Pelanggan Baru</h1>
                <p style="margin: 4px 0 0; opacity: 0.9; font-size: 13.5px;">Daftarkan identitas pembeli untuk mempermudah proses checkout pesanan e-commerce.</p>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('ecommerce.index') }}" style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.3); color: white; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px;">
                    👟 Kembali ke Katalog
                </a>
                <a href="{{ route('ecommerce.checkout') }}" style="background: white; color: #1e3a8a; text-decoration: none; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 13px;">
                    🛒 Ke Pemesanan
                </a>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px;">
        <!-- Left: Form Registrasi -->
        <article class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 16px;">
                <span style="background: #dbeafe; color: #1d4ed8; padding: 8px; border-radius: 10px; display: inline-flex;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                </span>
                <div>
                    <h2 style="margin: 0; font-size: 18px; color: var(--text-main);">Formulir Pendaftaran</h2>
                    <p class="muted" style="margin: 2px 0 0; font-size: 12px;">Isi data diri dengan lengkap dan benar</p>
                </div>
            </div>

            <form class="stack" method="post" action="{{ route('customers.store') }}">
                @csrf
                <label>Nama Lengkap Pelanggan
                    <input name="name" value="{{ old('name') }}" placeholder="Contoh: Ahmad Yazid" required style="border-radius: 8px;">
                </label>
                <label>Email Pelanggan
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="yazid@example.com" required style="border-radius: 8px;">
                </label>
                <label>Nomor HP / WhatsApp
                    <input name="phone" value="{{ old('phone') }}" placeholder="081234567890" style="border-radius: 8px;">
                </label>
                <label>Alamat Lengkap Pengiriman
                    <textarea name="address" rows="4" placeholder="Jl. Merdeka No. 45, Jakarta Selatan" style="border-radius: 8px;">{{ old('address') }}</textarea>
                </label>
                <button class="primary" type="submit" style="background: #0f766e; border-radius: 8px; font-weight: 700; font-size: 14px; padding: 12px; margin-top: 6px;">
                    ✓ Simpan Data Pelanggan Baru
                </button>
            </form>
        </article>

        <!-- Right: Daftar Pelanggan Terdaftar -->
        <article class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
            <h2 style="margin-top: 0; font-size: 18px; color: var(--text-main);">📋 Daftar Pelanggan Aktif</h2>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead>
                        <tr style="background: var(--table-header-bg);">
                            <th style="padding: 10px;">Pelanggan</th>
                            <th style="padding: 10px;">Kontak</th>
                            <th style="padding: 10px;">Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $c)
                            <tr>
                                <td style="padding: 10px; font-weight: 700; color: var(--text-main);">
                                    👤 {{ $c->name }}
                                </td>
                                <td style="padding: 10px;">
                                    <div style="font-size: 12px; font-weight: 600;">{{ $c->email }}</div>
                                    <div style="font-size: 11px; color: var(--text-muted);">{{ $c->phone ?? '-' }}</div>
                                </td>
                                <td style="padding: 10px; font-size: 12px; color: var(--text-muted);">
                                    {{ Str::limit($c->address ?? 'Belum diisi', 35) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 24px; color: var(--text-muted);">
                                    Belum ada data pelanggan terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $customers->links() }}
            </div>
        </article>
    </div>
@endsection
