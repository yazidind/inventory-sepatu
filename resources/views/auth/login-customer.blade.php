@extends('layouts.auth')

@section('title', 'Login User Customer (E-Commerce)')

@section('content')
    <section class="login-shell">
        <aside class="login-hero" style="background: linear-gradient(145deg, #1e3a8a 0%, #2563eb 55%, #1d4ed8 100%);">
            <div class="login-hero-inner">
                <div class="login-brand">
                    <span class="login-brand-icon" style="background: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.3);" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4H6z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <line x1="3" y1="6" x2="21" y2="6" stroke="currentColor" stroke-width="2"/>
                            <path d="M16 10a4 4 0 0 1-8 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <p class="login-brand-eyebrow" style="color: #93c5fd; font-weight: 800;">PORTAL USER / CUSTOMER</p>
                        <p class="login-brand-name" style="font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 800; color: white;">{{ config('app.name') }}</p>
                    </div>
                </div>

                <div>
                    <h1 class="login-hero-title" style="font-size: 30px; font-weight: 800; color: white; margin-bottom: 12px; font-family: 'Outfit', sans-serif;">Belanja Sepatu Impian Anda</h1>
                    <p class="login-hero-text" style="color: #dbeafe; font-size: 14.5px; line-height: 1.6;">
                        Masuk ke portal pelanggan untuk menjelajahi stok sepatu terbaru, memilih courier pengiriman Kiriminaja, dan melakukan pembayaran instan dengan DOKU &amp; QRIS.
                    </p>
                </div>

                <ul class="login-features">
                    <li>
                        <span class="login-feature-dot" style="background: #60a5fa; box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.25);"></span>
                        <span><strong>Katalog Sepatu Real-time:</strong> Stok dan harga diperbarui secara otomatis.</span>
                    </li>
                    <li>
                        <span class="login-feature-dot" style="background: #60a5fa; box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.25);"></span>
                        <span><strong>Pembayaran Lengkap:</strong> Support Virtual Account Bank, DOKU Checkout &amp; QRIS Instant.</span>
                    </li>
                    <li>
                        <span class="login-feature-dot" style="background: #60a5fa; box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.25);"></span>
                        <span><strong>Integrasi Chat WA Admin:</strong> Dapatkan notifikasi dan konfirmasi pesanan langsung via WhatsApp.</span>
                    </li>
                </ul>
            </div>
        </aside>

        <div class="login-card">
            <!-- Portal Switcher Tab -->
            <div style="display: flex; background: #e2e8f0; padding: 4px; border-radius: 12px; gap: 4px; margin-bottom: 8px;">
                <a href="{{ route('login.customer') }}" style="flex: 1; text-align: center; padding: 10px 12px; border-radius: 8px; font-weight: 800; font-size: 13px; text-decoration: none; background: #ffffff; color: #1d4ed8; box-shadow: 0 2px 6px rgba(29, 78, 216, 0.15); display: flex; align-items: center; justify-content: center; gap: 6px;">
                    🛍️ Login Customer (Section Customer)
                </a>
                <a href="{{ route('login.admin') }}" style="flex: 1; text-align: center; padding: 10px 12px; border-radius: 8px; font-weight: 600; font-size: 13px; text-decoration: none; color: #64748b; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s;">
                    🏢 Login Admin Staff (Section Internal)
                </a>
            </div>

            <div class="login-card-header">
                <span class="badge" style="background: #dbeafe; color: #1d4ed8; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px;">
                    SECTION CUSTOMER (PEMBELI)
                </span>
                <h2 style="margin: 10px 0 6px; font-size: 24px; font-family: 'Outfit', sans-serif; color: #0f172a;">Masuk ke Akun Customer</h2>
                <p class="muted" style="font-size: 13.5px; margin: 0;">Pilih metode otentikasi Google OAuth atau akses instan demo untuk melanjutkan ke E-Commerce Store.</p>
            </div>

            <div class="oauth-section-grid">
                <a class="login-oauth-btn" style="border: 2px solid #2563eb; color: #1d4ed8; background: #ffffff; font-size: 14px;" href="{{ route('oauth.redirect', ['target' => 'customer']) }}">
                    <span class="login-oauth-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M23.5 12.3c0-.8-.1-1.5-.2-2.2H12v4.2h6.5c-.3 1.4-1.2 2.6-2.5 3.4v2.8h4c2.4-2.2 3.8-5.4 3.8-9.2Z" fill="#4285F4"/>
                            <path d="M12 24c3.2 0 5.9-1.1 7.9-2.9l-4-2.8c-1.1.7-2.5 1.2-3.9 1.2-3 0-5.5-2-6.4-4.7H1.5v2.9C3.4 21.1 7.4 24 12 24Z" fill="#34A853"/>
                            <path d="M5.6 14.8c-.3-.7-.4-1.5-.4-2.3s.1-1.6.4-2.3V7.3H1.5C.5 9.4 0 11.6 0 14s.5 4.6 1.5 6.7l4.1-3.2Z" fill="#FBBC05"/>
                            <path d="M12 4.8c1.7 0 3.3.6 4.5 1.8l3.4-3.4C17.9 1.1 15.2 0 12 0 7.4 0 3.4 2.9 1.5 7.3l4.1 3.2C6.5 7.8 9 5.8 12 5.8Z" fill="#EA4335"/>
                        </svg>
                    </span>
                    <span>Masuk dengan Google OAuth (Customer)</span>
                </a>
            </div>

            <div style="position: relative; text-align: center; margin: 4px 0;">
                <hr style="border: 0; border-top: 1px dashed #cbd5e1; margin: 0;">
                <span style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: #ffffff; padding: 0 12px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">
                    Atau Akses Uji Coba
                </span>
            </div>

            <div style="background: #eff6ff; border: 1px solid #bfdbfe; padding: 16px; border-radius: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                    <strong style="font-size: 13.5px; color: #1e40af;">⚡ Demo Access Instan (Customer)</strong>
                    <span style="background: #dbeafe; color: #1d4ed8; font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: 800;">1-CLICK</span>
                </div>
                <p style="font-size: 12px; color: #3b82f6; margin: 0 0 12px; line-height: 1.4;">Masuk tanpa akun Google untuk langsung mencoba fitur katalog, checkout pesanan, dan pembayaran.</p>
                
                <form method="POST" action="{{ route('oauth.demo') }}">
                    @csrf
                    <input type="hidden" name="section" value="customer">
                    <button type="submit" style="width: 100%; background: #2563eb; color: white; border: none; padding: 11px; border-radius: 8px; font-weight: 700; font-size: 13.5px; cursor: pointer; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;">
                        🛍️ Masuk Instan (Customer Demo User)
                    </button>
                </form>
            </div>

            <p class="login-footnote muted" style="font-size: 11.5px; color: #94a3b8;">
                Link Login Customer: <code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; color: #2563eb;">http://localhost:8000/login/customer</code>
            </p>
        </div>
    </section>
@endsection
