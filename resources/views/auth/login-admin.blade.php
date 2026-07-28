@extends('layouts.auth')

@section('title', 'Login Admin Staff (Internal Inventory)')

@section('content')
    <section class="login-shell">
        <aside class="login-hero" style="background: linear-gradient(145deg, #064e3b 0%, #0f766e 55%, #115e59 100%);">
            <div class="login-hero-inner">
                <div class="login-brand">
                    <span class="login-brand-icon" style="background: rgba(255,255,255,0.18); border-color: rgba(255,255,255,0.3);" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 14.5C4 11.5 6.2 9 9 9h1.2c.8 0 1.5-.3 2.1-.8l1.2-1.1c.8-.7 1.8-1.1 2.9-1.1H20a2 2 0 0 1 2 2v1.2c0 1-.4 2-1.1 2.7l-1.4 1.4c-.6.6-1 1.4-1 2.3V18a3 3 0 0 1-3 3h-1.5c-1.2 0-2.3-.5-3.1-1.3l-.9-.9a2 2 0 0 0-1.4-.6H8.5A4.5 4.5 0 0 1 4 13.5v-1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8 18v2M12 18v2M16 18v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <p class="login-brand-eyebrow" style="color: #99f6e4; font-weight: 800;">PORTAL INTERNAL STAFF / ADMIN</p>
                        <p class="login-brand-name" style="font-family: 'Outfit', sans-serif; font-size: 20px; font-weight: 800; color: white;">{{ config('app.name') }}</p>
                    </div>
                </div>

                <div>
                    <h1 class="login-hero-title" style="font-size: 30px; font-weight: 800; color: white; margin-bottom: 12px; font-family: 'Outfit', sans-serif;">Kelola Inventory &amp; CRM Sepatu</h1>
                    <p class="login-hero-text" style="color: #ccfbf1; font-size: 14.5px; line-height: 1.6;">
                        Portal otentikasi khusus **Staff Internal &amp; Administrator**. Kelola pencatatan stok sepatu, mutasi produk, pengiriman Kiriminaja, dan pengiriman pesan WhatsApp CRM.
                    </p>
                </div>

                <ul class="login-features">
                    <li>
                        <span class="login-feature-dot" style="background: #2dd4bf; box-shadow: 0 0 0 4px rgba(45, 212, 191, 0.25);"></span>
                        <span><strong>Pencatatan Inventory:</strong> Mutasi stok masuk, keluar, dan penyesuaian otomatis.</span>
                    </li>
                    <li>
                        <span class="login-feature-dot" style="background: #2dd4bf; box-shadow: 0 0 0 4px rgba(45, 212, 191, 0.25);"></span>
                        <span><strong>Warning Stok Minimum:</strong> Deteksi otomatis barang yang hampir habis.</span>
                    </li>
                    <li>
                        <span class="login-feature-dot" style="background: #2dd4bf; box-shadow: 0 0 0 4px rgba(45, 212, 191, 0.25);"></span>
                        <span><strong>Resi Kiriminaja &amp; Lanjut CRM:</strong> Kelola pengiriman dan kirim chat WhatsApp ke customer.</span>
                    </li>
                </ul>
            </div>
        </aside>

        <div class="login-card">
            <!-- Portal Switcher Tab -->
            <div style="display: flex; background: #e2e8f0; padding: 4px; border-radius: 12px; gap: 4px; margin-bottom: 8px;">
                <a href="{{ route('login.customer') }}" style="flex: 1; text-align: center; padding: 10px 12px; border-radius: 8px; font-weight: 600; font-size: 13px; text-decoration: none; color: #64748b; display: flex; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s;">
                    🛍️ Portal User / Customer
                </a>
                <a href="{{ route('login.admin') }}" style="flex: 1; text-align: center; padding: 10px 12px; border-radius: 8px; font-weight: 800; font-size: 13px; text-decoration: none; background: #ffffff; color: #0f766e; box-shadow: 0 2px 6px rgba(15, 118, 110, 0.15); display: flex; align-items: center; justify-content: center; gap: 6px;">
                    🏢 Portal Admin Staff
                </a>
            </div>

            <div class="login-card-header">
                <span class="badge" style="background: #ccfbf1; color: #0f766e; font-weight: 800; font-size: 11px; padding: 4px 10px; border-radius: 6px;">
                    SECTION INTERNAL STAFF (ADMIN)
                </span>
                <h2 style="margin: 10px 0 6px; font-size: 24px; font-family: 'Outfit', sans-serif; color: #0f172a;">Masuk Akun Admin Staff</h2>
                <p class="muted" style="font-size: 13.5px; margin: 0;">Gunakan akun Google Administrator atau akses instan demo untuk masuk ke Dashboard Internal.</p>
            </div>

            <div class="oauth-section-grid">
                <a class="login-oauth-btn" style="border: 2px solid #0f766e; color: #0f766e; background: #ffffff; font-size: 14px;" href="{{ route('oauth.redirect', ['target' => 'internal']) }}">
                    <span class="login-oauth-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M23.5 12.3c0-.8-.1-1.5-.2-2.2H12v4.2h6.5c-.3 1.4-1.2 2.6-2.5 3.4v2.8h4c2.4-2.2 3.8-5.4 3.8-9.2Z" fill="#4285F4"/>
                            <path d="M12 24c3.2 0 5.9-1.1 7.9-2.9l-4-2.8c-1.1.7-2.5 1.2-3.9 1.2-3 0-5.5-2-6.4-4.7H1.5v2.9C3.4 21.1 7.4 24 12 24Z" fill="#34A853"/>
                            <path d="M5.6 14.8c-.3-.7-.4-1.5-.4-2.3s.1-1.6.4-2.3V7.3H1.5C.5 9.4 0 11.6 0 14s.5 4.6 1.5 6.7l4.1-3.2Z" fill="#FBBC05"/>
                            <path d="M12 4.8c1.7 0 3.3.6 4.5 1.8l3.4-3.4C17.9 1.1 15.2 0 12 0 7.4 0 3.4 2.9 1.5 7.3l4.1 3.2C6.5 7.8 9 5.8 12 5.8Z" fill="#EA4335"/>
                        </svg>
                    </span>
                    <span>Masuk dengan Google (Akun Admin)</span>
                </a>
            </div>

            <div style="position: relative; text-align: center; margin: 4px 0;">
                <hr style="border: 0; border-top: 1px dashed #cbd5e1; margin: 0;">
                <span style="position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: #ffffff; padding: 0 12px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase;">
                    Atau Akses Uji Coba
                </span>
            </div>

            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 16px; border-radius: 12px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                    <strong style="font-size: 13.5px; color: #166534;">⚡ Demo Access Instan (Admin Staff)</strong>
                    <span style="background: #dcfce7; color: #15803d; font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: 800;">1-CLICK</span>
                </div>
                <p style="font-size: 12px; color: #16a34a; margin: 0 0 12px; line-height: 1.4;">Masuk tanpa akun Google untuk langsung mengelola inventori, mutasi stok, dan Lanjut CRM.</p>
                
                <form method="POST" action="{{ route('oauth.demo') }}">
                    @csrf
                    <input type="hidden" name="section" value="internal">
                    <button type="submit" style="width: 100%; background: #0f766e; color: white; border: none; padding: 11px; border-radius: 8px; font-weight: 700; font-size: 13.5px; cursor: pointer; box-shadow: 0 4px 12px rgba(15, 118, 110, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;">
                        🏢 Masuk Instan (Admin Staff Demo)
                    </button>
                </form>
            </div>

            <p class="login-footnote muted" style="font-size: 11.5px; color: #94a3b8;">
                Link Login Admin: <code style="background: #f1f5f9; padding: 2px 6px; border-radius: 4px; color: #0f766e;">http://localhost:8000/login/admin</code>
            </p>
        </div>
    </section>
@endsection
