@extends('layouts.auth')

@section('title', 'Pilih Portal Login')

@section('content')
    <section class="login-shell">
        <aside class="login-hero" style="background: linear-gradient(145deg, #0f172a 0%, #1e293b 50%, #0f766e 100%);">
            <div class="login-hero-inner">
                <div class="login-brand">
                    <span class="login-brand-icon" style="background: rgba(255,255,255,0.15); border-color: rgba(255,255,255,0.25);" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 14.5C4 11.5 6.2 9 9 9h1.2c.8 0 1.5-.3 2.1-.8l1.2-1.1c.8-.7 1.8-1.1 2.9-1.1H20a2 2 0 0 1 2 2v1.2c0 1-.4 2-1.1 2.7l-1.4 1.4c-.6.6-1 1.4-1 2.3V18a3 3 0 0 1-3 3h-1.5c-1.2 0-2.3-.5-3.1-1.3l-.9-.9a2 2 0 0 0-1.4-.6H8.5A4.5 4.5 0 0 1 4 13.5v-1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8 18v2M12 18v2M16 18v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <p class="login-brand-eyebrow" style="color: #cbd5e1; font-weight: 800;">SISTEM TERPADU INVENTORY &amp; E-COMMERCE</p>
                        <p class="login-brand-name" style="font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 800; color: white;">{{ config('app.name') }}</p>
                    </div>
                </div>

                <div>
                    <h1 class="login-hero-title" style="font-size: 30px; font-weight: 800; color: white; margin-bottom: 12px; font-family: 'Outfit', sans-serif;">Pilih Portal Akses</h1>
                    <p class="login-hero-text" style="color: #cbd5e1; font-size: 14.5px; line-height: 1.6;">
                        Sistem otentikasi terpisah untuk **Portal Customer (E-Commerce)** dan **Portal Admin (Inventory &amp; Operasional Gudang)**.
                    </p>
                </div>

                <ul class="login-features">
                    <li>
                        <span class="login-feature-dot" style="background: #38bdf8;"></span>
                        <span><strong>Portal Customer:</strong> Belanja E-Commerce, Pembayaran VA/QRIS, dan Resi Kiriminaja.</span>
                    </li>
                    <li>
                        <span class="login-feature-dot" style="background: #2dd4bf;"></span>
                        <span><strong>Portal Admin Staff:</strong> Pencatatan Inventori Sepatu, Cetak Laporan CSV, dan Chat WA CRM.</span>
                    </li>
                </ul>
            </div>
        </aside>

        <div class="login-card">
            <div class="login-card-header">
                <span class="badge" style="background: #e2e8f0; color: #334155; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px;">
                    PORTAL SELECTOR
                </span>
                <h2 style="margin: 10px 0 6px; font-size: 24px; font-family: 'Outfit', sans-serif; color: #0f172a;">Silakan Pilih Portal Login</h2>
                <p class="muted" style="font-size: 13.5px; margin: 0;">Pilih halaman login sesuai peran Anda sebagai Pembeli atau Staff Admin.</p>
            </div>

            <div style="display: grid; gap: 14px;">
                <a href="{{ route('login.customer') }}" style="display: block; background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border: 2px solid #2563eb; padding: 16px; border-radius: 14px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 16px; font-weight: 800; color: #1d4ed8; font-family: 'Outfit', sans-serif;">🛍️ Portal Login Customer</span>
                        <span style="background: #2563eb; color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">MASUK →</span>
                    </div>
                    <p style="font-size: 12.5px; color: #1e40af; margin: 6px 0 0;">Khusus Pembeli &amp; Pelanggan E-Commerce Sepatu.</p>
                </a>

                <a href="{{ route('login.admin') }}" style="display: block; background: linear-gradient(135deg, #f0fdf4 0%, #ccfbf1 100%); border: 2px solid #0f766e; padding: 16px; border-radius: 14px; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s;">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 16px; font-weight: 800; color: #0f766e; font-family: 'Outfit', sans-serif;">🏢 Portal Login Admin Staff</span>
                        <span style="background: #0f766e; color: white; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">MASUK →</span>
                    </div>
                    <p style="font-size: 12.5px; color: #115e59; margin: 6px 0 0;">Khusus Staff Internal, Pengelola Stok &amp; Administrator System.</p>
                </a>
            </div>

            <p class="login-footnote muted" style="font-size: 11.5px; color: #94a3b8; margin-top: 12px;">
                Link Customer: <code style="background: #f1f5f9; padding: 2px 4px; border-radius: 4px; color: #2563eb;">/login/customer</code> | Link Admin: <code style="background: #f1f5f9; padding: 2px 4px; border-radius: 4px; color: #0f766e;">/login/admin</code>
            </p>
        </div>
    </section>
@endsection
