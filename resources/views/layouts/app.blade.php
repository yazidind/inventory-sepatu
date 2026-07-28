<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* NavDrawer Backdrop Overlay & Panel */
        .nav-drawer-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .nav-drawer-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .nav-drawer-panel {
            position: fixed;
            top: 0;
            left: 0;
            width: 320px;
            max-width: 85vw;
            height: 100vh;
            background: var(--bg-card);
            color: var(--text-main);
            z-index: 9999;
            box-shadow: 8px 0 32px rgba(15, 23, 42, 0.25);
            display: flex;
            flex-direction: column;
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            border-right: 1px solid var(--border-color);
        }

        .nav-drawer-panel.show {
            transform: translateX(0);
        }

        .nav-drawer-header {
            padding: 20px;
            background: var(--table-header-bg);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-drawer-close-btn {
            background: none;
            border: none;
            font-size: 24px;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            line-height: 1;
        }

        .nav-drawer-close-btn:hover {
            background: var(--border-color);
            color: var(--text-main);
        }

        .nav-drawer-user-card {
            padding: 14px 20px;
            background: var(--table-header-bg);
            border-bottom: 1px solid var(--border-color);
        }

        .nav-drawer-body {
            padding: 16px 12px;
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-drawer-section-title {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            padding: 12px 12px 4px;
        }

        .nav-drawer-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 8px;
            color: var(--text-main);
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .nav-drawer-link:hover {
            background: var(--table-row-hover);
            color: var(--text-main);
        }

        .nav-drawer-link.active {
            background: #0f766e;
            color: #ffffff;
            font-weight: 700;
        }

        .nav-drawer-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border-color);
            background: var(--table-header-bg);
        }

        .nav-drawer-logout-btn {
            width: 100%;
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .nav-drawer-logout-btn:hover {
            background: #dc2626;
        }

        .hamburger-btn, .theme-toggle-btn {
            background: var(--bg-card);
            border: 1px solid var(--input-border);
            color: var(--text-main);
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 13.5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .hamburger-btn:hover, .theme-toggle-btn:hover {
            background: var(--table-row-hover);
            border-color: #94a3b8;
        }
    </style>
    <!-- Dark/Light Theme Script -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    <!-- DOKU Jokul Checkout JS Library (Pop-Up Modal Mode) -->
    <script src="{{ config('services.doku.environment') === 'production' ? 'https://jokul.doku.com/jokul-checkout-js/v1/jokul-checkout-1.0.0.js' : 'https://sandbox.doku.com/jokul-checkout-js/v1/jokul-checkout-1.0.0.js' }}"></script>
</head>
<body>
    <!-- NavDrawer Backdrop Overlay -->
    <div id="nav-drawer-backdrop" class="nav-drawer-backdrop" onclick="toggleNavDrawer()"></div>

    <!-- NavDrawer Slide-Out Panel -->
    <aside id="nav-drawer" class="nav-drawer-panel">
        <div class="nav-drawer-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="background: #0f766e; color: white; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                    👟
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 15px; color: var(--text-main); font-weight: 800;">{{ config('app.name') }}</h3>
                    <span style="font-size: 11px; color: var(--text-muted);">Navigasi Sistem Terpadu</span>
                </div>
            </div>
            <button type="button" onclick="toggleNavDrawer()" class="nav-drawer-close-btn">&times;</button>
        </div>

        @auth
            <div class="nav-drawer-user-card">
                <div style="font-weight: 700; color: var(--text-main); font-size: 13.5px;">👤 {{ auth()->user()->name }}</div>
                <div style="font-size: 11.5px; color: var(--text-muted); display: flex; align-items: center; justify-content: space-between; margin-top: 2px;">
                    <span>{{ auth()->user()->email }}</span>
                    <span class="badge" style="background: {{ auth()->user()->isAdmin() ? '#0f766e' : '#2563eb' }}; color: white; font-size: 10px;">
                        {{ auth()->user()->isAdmin() ? 'STAFF / ADMIN' : 'CUSTOMER' }}
                    </span>
                </div>
            </div>
        @endauth

        <div class="nav-drawer-body">
            @auth
                @if (auth()->user()->isAdmin())
                    <div class="nav-drawer-section-title" style="color: #0f766e;">🏢 SECTION INTERNAL STAFF</div>
                    <a href="{{ route('dashboard') }}" class="nav-drawer-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span class="nav-icon">📊</span> Dashboard Overview
                    </a>
                    <a href="{{ route('inventory.index') }}" class="nav-drawer-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                        <span class="nav-icon">📦</span> Halaman Inventori
                    </a>
                    <a href="{{ route('tracking.index') }}" class="nav-drawer-link {{ request()->routeIs('tracking.*') ? 'active' : '' }}">
                        <span class="nav-icon">🚚</span> API Kiriminaja
                    </a>
                    <a href="{{ route('crm.index') }}" class="nav-drawer-link {{ request()->routeIs('crm.*') ? 'active' : '' }}">
                        <span class="nav-icon">◯</span> Lanjut CRM
                    </a>
                    <a href="{{ route('reports.index') }}" class="nav-drawer-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <span class="nav-icon">📑</span> Cetak Laporan
                    </a>
                    <a href="{{ route('communications.index') }}" class="nav-drawer-link {{ request()->routeIs('communications.*') ? 'active' : '' }}">
                        <span class="nav-icon">🔔</span> Notif Komunikasi
                    </a>
                    <a href="{{ route('customers.index') }}" class="nav-drawer-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                        <span class="nav-icon">🗄️</span> Min.io Object Store
                    </a>
                @else
                    <div class="nav-drawer-section-title" style="color: #1d4ed8;">🛍️ SECTION CUSTOMER USER</div>
                    <a href="{{ route('ecommerce.index') }}" class="nav-drawer-link {{ request()->routeIs('ecommerce.index') ? 'active' : '' }}">
                        <span class="nav-icon">👟</span> Katalog &amp; Etalase Sepatu
                    </a>
                    <a href="{{ route('ecommerce.checkout') }}" class="nav-drawer-link {{ request()->routeIs('ecommerce.checkout') ? 'active' : '' }}">
                        <span class="nav-icon">🛒</span> Form Pemesanan &amp; Checkout
                    </a>
                    <a href="{{ route('ecommerce.orders') }}" class="nav-drawer-link {{ request()->routeIs('ecommerce.orders') ? 'active' : '' }}">
                        <span class="nav-icon">📋</span> Riwayat Pesanan &amp; DOKU Status
                    </a>
                    <a href="{{ route('payments.index') }}" class="nav-drawer-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                        <span class="nav-icon">💳</span> Payment Gateway (Cek VA)
                    </a>
                @endif
            @endauth

            <div class="nav-drawer-section-title">⚙️ SETTINGS &amp; THEME</div>
            <button type="button" class="nav-drawer-link" onclick="toggleTheme()" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                <span class="theme-toggle-btn-label">☀️ Mode Terang</span>
            </button>
        </div>

        @auth
            <div class="nav-drawer-footer">
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-drawer-logout-btn">
                        🚪 Keluar (Logout)
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    <header class="topbar">
        <div style="display: flex; align-items: center; gap: 16px;">
            @auth
                <button type="button" class="hamburger-btn" onclick="toggleNavDrawer()" aria-label="Buka Menu Navigasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                    <span>Menu</span>
                </button>
            @endauth

            <div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span class="badge" style="background: #0f766e; color: #ffffff; font-size: 11px;">System Architecture</span>
                    <p class="eyebrow">Inventory &amp; E-Commerce</p>
                </div>
                <h1 style="margin-top: 2px; font-size: 24px; color: var(--text-main);">@yield('title', 'Dashboard')</h1>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 12px;">
            <!-- Dark / Light Theme Toggle Button in Header -->
            <button type="button" class="theme-toggle-btn" onclick="toggleTheme()" title="Ubah Mode Gelap / Terang">
                <span class="theme-toggle-btn-label">☀️ Mode Terang</span>
            </button>

            @auth
                <div style="font-size: 12.5px; color: var(--text-main); background: var(--table-header-bg); padding: 6px 12px; border-radius: 8px; font-weight: 600; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 8px;">
                    <span>👤 {{ auth()->user()->name }}</span>
                    <span class="badge" style="background: {{ auth()->user()->isAdmin() ? '#0f766e' : '#2563eb' }}; color: white; font-size: 10px; font-weight: 800;">
                        {{ auth()->user()->isAdmin() ? 'STAFF' : 'CUSTOMER' }}
                    </span>
                </div>
                <form class="logout-form" method="post" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" style="background: #ef4444; color: white; border: 0; padding: 7px 12px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 700;">Keluar</button>
                </form>
            @endauth
        </div>
    </header>

    <main class="container">
        @if (session('status'))
            <div class="notice">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('content')
    </main>

    <script type="text/javascript">
        function toggleNavDrawer() {
            const drawer = document.getElementById('nav-drawer');
            const backdrop = document.getElementById('nav-drawer-backdrop');
            if (drawer && backdrop) {
                drawer.classList.toggle('show');
                backdrop.classList.toggle('show');
            }
        }

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeToggleButtons(newTheme);
        }

        function updateThemeToggleButtons(theme) {
            const isDark = theme === 'dark';
            const labelText = isDark ? '🌙 Mode Gelap' : '☀️ Mode Terang';
            document.querySelectorAll('.theme-toggle-btn-label').forEach(el => el.textContent = labelText);
        }

        // Initialize Theme Toggle Labels on DOM Load
        document.addEventListener('DOMContentLoaded', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            updateThemeToggleButtons(currentTheme);
        });

        // Close drawer on ESC key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const drawer = document.getElementById('nav-drawer');
                const backdrop = document.getElementById('nav-drawer-backdrop');
                if (drawer && drawer.classList.contains('show')) {
                    drawer.classList.remove('show');
                    backdrop.classList.remove('show');
                }
            }
        });

        function openDokuCheckout(paymentUrl) {
            if (!paymentUrl) return;

            const simPanel = document.getElementById('doku-sim-control-panel');
            if (simPanel) simPanel.style.display = 'block';

            if (typeof loadJokulCheckout === 'function') {
                try {
                    loadJokulCheckout(paymentUrl);
                    return;
                } catch (e) {
                    console.warn('DOKU SDK loadJokulCheckout error:', e);
                }
            }

            window.open(paymentUrl, '_blank');
        }

        function closeDokuModalIfOpen() {
            const dokuElements = document.querySelectorAll('iframe[src*="doku"], iframe[id*="jokul"], div[id*="jokul"], div[class*="jokul"], iframe[src*="staging"]');
            dokuElements.forEach(el => el.remove());
            const simPanel = document.getElementById('doku-sim-control-panel');
            if (simPanel) simPanel.style.display = 'none';
        }

        function showPaymentSuccessModal(vaCode, bankName, amount) {
            closeDokuModalIfOpen();
            const vaEl = document.getElementById('psm-va-code');
            const bankEl = document.getElementById('psm-bank-name');
            const amountEl = document.getElementById('psm-amount');
            if (vaEl) vaEl.textContent = vaCode || '-';
            if (bankEl) bankEl.textContent = bankName || 'DOKU Sandbox Payment';
            if (amountEl) amountEl.textContent = amount ? (amount.startsWith('Rp') ? amount : 'Rp ' + amount) : 'Lunas';
            
            const modal = document.getElementById('payment-success-modal-overlay');
            if (modal) modal.style.display = 'flex';
        }

        function closePaymentSuccessModal() {
            const modal = document.getElementById('payment-success-modal-overlay');
            if (modal) modal.style.display = 'none';
        }
    </script>

    <!-- Floating Top-Right PANEL KONTROL SIMULASI DOKU Widget (Exact Match to User Screenshot) -->
    <div id="doku-sim-control-panel" style="display: none; position: fixed; top: 20px; right: 20px; z-index: 99999999; width: 340px; background: #0f172a; border: 2px solid #f59e0b; border-radius: 16px; padding: 18px; box-shadow: 0 20px 40px rgba(0,0,0,0.6); color: white;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
            <div style="font-weight: 800; font-size: 13.5px; color: #f59e0b; display: flex; align-items: center; gap: 6px;">
                <span>🛠️</span> PANEL KONTROL SIMULASI DOKU
            </div>
            <button type="button" onclick="document.getElementById('doku-sim-control-panel').style.display='none'" style="background: transparent; border: none; color: #94a3b8; font-size: 18px; cursor: pointer;">&times;</button>
        </div>

        <p style="font-size: 12px; color: #cbd5e1; margin: 0 0 14px; line-height: 1.45;">
            Silakan pilih metode pembayaran (VA / E-Wallet) pada pop-up DOKU di bawah. Setelah mendapatkan kode bayar / VA, klik tombol di bawah untuk melunasi otomatis.
        </p>

        <form method="post" action="{{ route('payments.check') }}" onsubmit="if (typeof handlePaidVerification === 'function') handlePaidVerification(event)">
            @csrf
            <input type="hidden" name="virtual_account" id="doku-sim-va-input" value="{{ session('virtual_account') }}">
            <button type="submit" style="width: 100%; background: #10b981; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 800; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4); transition: transform 0.2s ease;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                Simulasikan Bayar Lunas
            </button>
        </form>
    </div>

    <!-- Global Pop-Up Pembayaran Lunas Terverifikasi -->
    <div id="payment-success-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(6px); z-index: 10005; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); color: var(--text-main); border-radius: 24px; max-width: 440px; width: 92%; padding: 28px; text-align: center; box-shadow: 0 25px 50px rgba(0,0,0,0.35); position: relative; border: 2px solid #10b981;">
            <button type="button" onclick="closePaymentSuccessModal()" style="position: absolute; right: 16px; top: 16px; background: var(--table-header-bg); border: none; font-size: 20px; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; color: var(--text-muted);">&times;</button>

            <div style="width: 72px; height: 72px; background: #dcfce7; color: #15803d; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 16px; box-shadow: 0 0 0 8px rgba(16, 185, 129, 0.2);">
                ✓
            </div>

            <span style="background: #dcfce7; color: #15803d; padding: 4px 12px; border-radius: 6px; font-weight: 800; font-size: 12px; letter-spacing: 0.5px;">STATUS: LUNAS TERVERIFIKASI</span>

            <h3 style="margin: 12px 0 6px; font-size: 22px; color: var(--text-main); font-weight: 800;">Pembayaran Berhasil!</h3>
            <p style="margin: 0 0 20px; font-size: 13.5px; color: var(--text-muted); line-height: 1.5;">
                Pop-up DOKU ditutup secara otomatis. Pesanan Anda telah diverifikasi lunas dan otomatis diteruskan ke kurir Kiriminaja &amp; Lanjut CRM.
            </p>

            <div style="background: var(--table-header-bg); border: 1px solid var(--border-color); border-radius: 12px; padding: 14px; margin-bottom: 20px; text-align: left; font-size: 13px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                    <span style="color: var(--text-muted);">Nomor Ref / VA:</span>
                    <strong id="psm-va-code" style="font-family: monospace; color: var(--text-main);"></strong>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                    <span style="color: var(--text-muted);">Metode Pembayaran:</span>
                    <strong id="psm-bank-name" style="color: #2563eb;"></strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--text-muted);">Total Tagihan Lunas:</span>
                    <strong id="psm-amount" style="color: #10b981; font-size: 15px;"></strong>
                </div>
            </div>

            <button type="button" onclick="closePaymentSuccessModal()" style="width: 100%; background: #10b981; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 800; font-size: 14px; cursor: pointer; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);">
                🚀 Selesai &amp; Tutup
            </button>
        </div>
    </div>
</body>
</html>
