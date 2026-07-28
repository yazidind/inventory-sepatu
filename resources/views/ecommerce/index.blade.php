@extends('layouts.app')

@section('title', 'Katalog & Etalase Sepatu E-Commerce')

@section('content')
    <!-- E-Commerce Hero Header -->
    <div style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #3b82f6 100%); color: white; padding: 28px 24px; border-radius: 16px; margin-bottom: 28px; box-shadow: 0 12px 36px rgba(30, 58, 138, 0.25); position: relative; overflow: hidden;">
        <div style="position: absolute; right: -40px; top: -40px; width: 220px; height: 220px; background: rgba(255,255,255,0.08); border-radius: 50%; pointer-events: none;"></div>
        
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; position: relative; z-index: 1;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
                    <span style="background: #2563eb; color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; letter-spacing: 0.5px;">SECTION CUSTOMER</span>
                    <span style="background: rgba(255,255,255,0.18); border: 1px solid rgba(255,255,255,0.25); color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">⚡ Real-time Stock Sync</span>
                </div>
                <h1 style="margin: 0 0 6px; color: white; font-size: 26px; font-weight: 800;">Etalase Store &amp; Katalog Sepatu</h1>
                <p style="margin: 0; opacity: 0.9; font-size: 14px; max-width: 680px; line-height: 1.5;">
                    Jelajahi koleksi sepatu terbaik, masukkan ke keranjang belanja, dan lakukan checkout menggunakan metode pembayaran DOKU / QRIS / VA Bank.
                </p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <button type="button" onclick="toggleCartDrawer()" style="background: #2563eb; color: white; border: 1px solid rgba(255,255,255,0.4); padding: 10px 18px; border-radius: 10px; font-weight: 800; font-size: 13px; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);">
                    🛒 Keranjang Belanja (<span id="cart-badge-count">0</span>)
                </button>
                <a href="{{ route('ecommerce.checkout') }}" class="primary" style="background: #ffffff; color: #1e3a8a; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 13px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    🚀 Form Checkout Pesanan
                </a>
                <a href="{{ route('ecommerce.orders') }}" class="primary" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); color: white; text-decoration: none; padding: 10px 16px; border-radius: 10px; font-weight: 600; font-size: 13px;">
                    📋 Riwayat Pesanan
                </a>
            </div>
        </div>

        <!-- Metric Badges -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-top: 20px; position: relative; z-index: 1;">
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 12px 16px; border-radius: 10px;">
                <span style="font-size: 11px; opacity: 0.8; text-transform: uppercase; font-weight: 700;">👟 Total Koleksi Sepatu</span>
                <strong style="display: block; font-size: 20px; margin-top: 2px;">{{ $shoes->count() }} Produk</strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 12px 16px; border-radius: 10px;">
                <span style="font-size: 11px; opacity: 0.8; text-transform: uppercase; font-weight: 700;">👥 Pelanggan Terdaftar</span>
                <strong style="display: block; font-size: 20px; margin-top: 2px;">{{ $customersCount }} Member</strong>
            </div>
            <div style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); padding: 12px 16px; border-radius: 10px;">
                <span style="font-size: 11px; opacity: 0.8; text-transform: uppercase; font-weight: 700;">💳 Payment Options</span>
                <strong style="display: block; font-size: 15px; margin-top: 4px; color: #60a5fa;">✓ DOKU, QRIS &amp; VA Bank</strong>
            </div>
        </div>
    </div>

    <!-- Interactive Filter Badges Bar -->
    <div style="margin-bottom: 20px; display: flex; flex-direction: column; gap: 10px;">
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
            <span style="font-size: 12px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">Filter Brand:</span>
            <button type="button" onclick="filterCatalogByBrand('all')" class="brand-filter-btn active" style="background: #2563eb; color: white; border: none; padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;">Semua Brand</button>
            <button type="button" onclick="filterCatalogByBrand('Nike')" class="brand-filter-btn" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;">👟 Nike</button>
            <button type="button" onclick="filterCatalogByBrand('Adidas')" class="brand-filter-btn" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;">👟 Adidas</button>
            <button type="button" onclick="filterCatalogByBrand('Vans')" class="brand-filter-btn" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;">👟 Vans</button>
            <button type="button" onclick="filterCatalogByBrand('Specs')" class="brand-filter-btn" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 4px 12px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer;">⚽ Specs</button>
        </div>
    </div>

    <!-- Product Showcase Grid -->
    <section class="panel" style="margin-bottom: 28px; border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <div class="panel-head" style="margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="margin: 0; font-size: 20px; color: var(--text-main);">🔥 Katalog Sepatu Siap Order</h2>
                <p class="muted" style="margin: 4px 0 0; font-size: 13px;">Klik produk untuk pratinjau detail atau pilih sepatu untuk checkout langsung.</p>
            </div>
            <div style="display: flex; gap: 8px; align-items: center; background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 8px 14px; border-radius: 10px; width: 340px; max-width: 100%;">
                <span style="color: var(--text-muted);">🔍</span>
                <input type="text" id="catalog-search-input" onkeyup="filterCatalogProducts()" placeholder="Cari nama sepatu, brand, kategori..." style="border: none; outline: none; background: transparent; padding: 0; min-height: auto; font-size: 13.5px; color: var(--text-main);">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 18px;">
            @forelse ($shoes as $shoe)
                <div class="shoe-catalog-card" data-brand="{{ strtolower($shoe->brand ?? '') }}" data-size="{{ $shoe->size }}" style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; transition: transform 0.2s ease, box-shadow 0.2s ease;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='none'; this.style.boxShadow='none';">
                    <div style="height: 160px; background: #f8fafc; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; cursor: pointer;" onclick="showQuickViewModal({{ $shoe->id }}, '{{ addslashes($shoe->name) }}', '{{ addslashes($shoe->brand ?? 'Brand') }}', '{{ addslashes($shoe->category ?? 'Sepatu') }}', '{{ $shoe->size }}', {{ $shoe->selling_price }}, {{ $shoe->stock }}, '{{ addslashes($shoe->image_data ?? '') }}')">
                        @if ($shoe->image_data)
                            <img src="{{ $shoe->image_data }}" alt="{{ $shoe->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div style="text-align: center; color: #94a3b8;">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 14.5C4 11.5 6.2 9 9 9h1.2c.8 0 1.5-.3 2.1-.8l1.2-1.1c.8-.7 1.8-1.1 2.9-1.1H20a2 2 0 0 1 2 2v1.2c0 1-.4 2-1.1 2.7l-1.4 1.4c-.6.6-1 1.4-1 2.3V18a3 3 0 0 1-3 3h-1.5c-1.2 0-2.3-.5-3.1-1.3l-.9-.9a2 2 0 0 0-1.4-.6H8.5A4.5 4.5 0 0 1 4 13.5v-1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <div style="font-size: 11px; margin-top: 4px; font-weight: 600;">No Image</div>
                            </div>
                        @endif
                        <span style="position: absolute; top: 10px; right: 10px; background: rgba(15, 23, 42, 0.75); color: white; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">
                            Size {{ $shoe->size }}
                        </span>
                        <span style="position: absolute; bottom: 8px; left: 8px; background: rgba(37, 99, 235, 0.85); color: white; padding: 2px 8px; border-radius: 4px; font-size: 10px; font-weight: 700;">
                            🔍 Quick View
                        </span>
                    </div>

                    <div style="padding: 16px; display: flex; flex-direction: column; flex: 1; justify-content: space-between;">
                        <div>
                            <div style="display: flex; gap: 6px; margin-bottom: 6px;">
                                <span style="background: var(--table-header-bg); color: var(--text-muted); padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 700; text-transform: uppercase; border: 1px solid var(--border-color);">
                                    {{ $shoe->brand ?? 'Brand' }}
                                </span>
                                <span style="background: var(--table-header-bg); color: var(--text-muted); padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 700; text-transform: uppercase; border: 1px solid var(--border-color);">
                                    {{ $shoe->category ?? 'Sepatu' }}
                                </span>
                            </div>
                            <h3 style="margin: 0 0 6px; font-size: 15px; color: var(--text-main); font-weight: 700;">{{ $shoe->name }}</h3>
                            <div style="font-size: 18px; font-weight: 800; color: #2563eb; margin-bottom: 8px;">
                                Rp {{ number_format($shoe->selling_price, 0, ',', '.') }}
                            </div>
                        </div>

                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; margin-bottom: 12px; padding-top: 8px; border-top: 1px dashed var(--border-color);">
                                <span style="color: var(--text-muted);">Status Stok:</span>
                                <span class="badge {{ $shoe->isLowStock() ? 'danger' : '' }}" style="font-size: 11px;">
                                    {{ $shoe->stock }} pasang tersedia
                                </span>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px;">
                                <button type="button" onclick="addToCart({{ $shoe->id }}, '{{ addslashes($shoe->name) }}', {{ $shoe->selling_price }}, '{{ addslashes($shoe->image_data ?? '') }}')" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 8px; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer;">
                                    🛒 + Cart
                                </button>
                                <a href="{{ route('ecommerce.checkout', ['shoe_id' => $shoe->id]) }}" style="background: #2563eb; color: white; border: none; padding: 8px; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer; text-align: center; text-decoration: none;">
                                    ⚡ Order
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-muted); background: var(--table-header-bg); border-radius: 12px;">
                    Belum ada produk sepatu yang aktif di inventori.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Slide-Out Shopping Cart Drawer -->
    <aside id="shopping-cart-drawer" style="position: fixed; top: 0; right: 0; width: 360px; max-width: 90vw; height: 100vh; background: var(--bg-card); color: var(--text-main); z-index: 10001; box-shadow: -8px 0 32px rgba(0,0,0,0.25); display: flex; flex-direction: column; transform: translateX(100%); transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-left: 1px solid var(--border-color);">
        <div style="padding: 20px; background: var(--table-header-bg); border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 20px;">🛒</span>
                <h3 style="margin: 0; font-size: 16px; font-weight: 800;">Keranjang Belanja</h3>
            </div>
            <button type="button" onclick="toggleCartDrawer()" style="background: none; border: none; font-size: 24px; color: var(--text-muted); cursor: pointer;">&times;</button>
        </div>

        <div id="cart-drawer-items" style="flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 12px;">
            <!-- Cart items populated by JS -->
        </div>

        <div style="padding: 16px 20px; border-top: 1px solid var(--border-color); background: var(--table-header-bg);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span style="font-size: 13px; font-weight: 700; color: var(--text-muted);">Total Belanja:</span>
                <strong id="cart-drawer-total" style="font-size: 18px; color: #2563eb;">Rp 0</strong>
            </div>
            <a href="{{ route('ecommerce.checkout') }}" style="display: block; width: 100%; background: #2563eb; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 800; font-size: 14px; cursor: pointer; text-align: center; text-decoration: none; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
                🚀 Ke Form Checkout
            </a>
        </div>
    </aside>

    <!-- Product Quick View Modal -->
    <div id="quick-view-modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(4px); z-index: 10002; align-items: center; justify-content: center;">
        <div style="background: var(--bg-card); color: var(--text-main); border-radius: 20px; max-width: 480px; width: 92%; padding: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); position: relative; border: 1px solid var(--border-color);">
            <button type="button" onclick="closeQuickViewModal()" style="position: absolute; right: 16px; top: 16px; background: var(--table-header-bg); border: none; font-size: 20px; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; color: var(--text-muted);">&times;</button>
            
            <div style="height: 200px; background: #f8fafc; border-radius: 12px; overflow: hidden; margin-bottom: 16px; display: flex; align-items: center; justify-content: center;" id="qv-image-container">
                <img id="qv-image" src="" alt="" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div style="display: flex; gap: 6px; margin-bottom: 8px;">
                <span id="qv-brand" style="background: var(--table-header-bg); color: var(--text-muted); padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 800; text-transform: uppercase; border: 1px solid var(--border-color);"></span>
                <span id="qv-category" style="background: var(--table-header-bg); color: var(--text-muted); padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 800; text-transform: uppercase; border: 1px solid var(--border-color);"></span>
            </div>

            <h3 id="qv-name" style="margin: 0 0 6px; font-size: 18px; color: var(--text-main);"></h3>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <div id="qv-price" style="font-size: 22px; font-weight: 800; color: #2563eb;"></div>
                <span id="qv-size" style="background: #2563eb; color: white; padding: 4px 10px; border-radius: 6px; font-weight: 800; font-size: 12px;"></span>
            </div>

            <div style="font-size: 12.5px; color: var(--text-muted); margin-bottom: 18px; background: var(--table-header-bg); padding: 10px; border-radius: 8px; border: 1px solid var(--border-color);">
                ✓ Real-time Stock Sync: <strong id="qv-stock" style="color: var(--text-main);"></strong> pasang tersedia.
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <button type="button" id="qv-add-cart-btn" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer;">
                    🛒 + Tambah Cart
                </button>
                <a id="qv-buy-now-link" href="#" style="background: #2563eb; color: white; border: none; padding: 10px; border-radius: 10px; font-weight: 800; cursor: pointer; text-align: center; text-decoration: none;">
                    ⚡ Order Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- JavaScript Manager -->
    <script>
        let shoppingCart = JSON.parse(localStorage.getItem('user_cart') || '[]');

        function updateCartBadge() {
            const count = shoppingCart.reduce((sum, item) => sum + item.qty, 0);
            const badge = document.getElementById('cart-badge-count');
            if (badge) badge.textContent = count;
        }

        function toggleCartDrawer() {
            const drawer = document.getElementById('shopping-cart-drawer');
            if (drawer) {
                const isOpen = drawer.style.transform === 'translateX(0px)';
                drawer.style.transform = isOpen ? 'translateX(100%)' : 'translateX(0)';
                if (!isOpen) renderCartDrawerItems();
            }
        }

        function addToCart(id, name, price, image) {
            const existing = shoppingCart.find(i => i.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                shoppingCart.push({ id, name, price, image, qty: 1 });
            }
            localStorage.setItem('user_cart', JSON.stringify(shoppingCart));
            updateCartBadge();
            alert('✓ ' + name + ' berhasil ditambahkan ke keranjang belanja.');
        }

        function renderCartDrawerItems() {
            const container = document.getElementById('cart-drawer-items');
            const totalEl = document.getElementById('cart-drawer-total');
            if (!container) return;

            if (shoppingCart.length === 0) {
                container.innerHTML = `<div style="text-align: center; padding: 40px 10px; color: var(--text-muted); font-size: 13px;">Keranjang belanja Anda masih kosong.</div>`;
                if (totalEl) totalEl.textContent = 'Rp 0';
                return;
            }

            let totalSum = 0;
            let html = '';
            shoppingCart.forEach((item, index) => {
                const itemTotal = item.price * item.qty;
                totalSum += itemTotal;
                html += `
                    <div style="background: var(--table-header-bg); border: 1px solid var(--border-color); border-radius: 10px; padding: 10px; display: flex; gap: 10px; align-items: center;">
                        <div style="width: 48px; height: 48px; background: #fff; border-radius: 6px; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                            ${item.image ? `<img src="${item.image}" style="width:100%;height:100%;object-fit:cover;">` : '👟'}
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; font-size: 13px; color: var(--text-main);">${item.name}</div>
                            <div style="font-size: 12px; color: #2563eb; font-weight: 700;">Rp ${item.price.toLocaleString('id-ID')}</div>
                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 4px;">
                                <button type="button" onclick="updateCartQty(${index}, -1)" style="background: var(--bg-card); border: 1px solid var(--border-color); width: 22px; height: 22px; border-radius: 4px; cursor: pointer; font-weight: 700;">-</button>
                                <span style="font-size: 12px; font-weight: 700;">${item.qty}</span>
                                <button type="button" onclick="updateCartQty(${index}, 1)" style="background: var(--bg-card); border: 1px solid var(--border-color); width: 22px; height: 22px; border-radius: 4px; cursor: pointer; font-weight: 700;">+</button>
                            </div>
                        </div>
                        <button type="button" onclick="removeCartItem(${index})" style="background: none; border: none; color: #ef4444; font-size: 16px; cursor: pointer;">&times;</button>
                    </div>
                `;
            });

            container.innerHTML = html;
            if (totalEl) totalEl.textContent = 'Rp ' + totalSum.toLocaleString('id-ID');
        }

        function updateCartQty(index, change) {
            if (shoppingCart[index]) {
                shoppingCart[index].qty += change;
                if (shoppingCart[index].qty <= 0) {
                    shoppingCart.splice(index, 1);
                }
                localStorage.setItem('user_cart', JSON.stringify(shoppingCart));
                updateCartBadge();
                renderCartDrawerItems();
            }
        }

        function removeCartItem(index) {
            shoppingCart.splice(index, 1);
            localStorage.setItem('user_cart', JSON.stringify(shoppingCart));
            updateCartBadge();
            renderCartDrawerItems();
        }

        function showQuickViewModal(id, name, brand, category, size, price, stock, image) {
            document.getElementById('qv-name').textContent = name;
            document.getElementById('qv-brand').textContent = brand;
            document.getElementById('qv-category').textContent = category;
            document.getElementById('qv-size').textContent = 'Size ' + size;
            document.getElementById('qv-price').textContent = 'Rp ' + price.toLocaleString('id-ID');
            document.getElementById('qv-stock').textContent = stock;
            
            const imgEl = document.getElementById('qv-image');
            if (image) {
                imgEl.src = image;
                imgEl.style.display = 'block';
            } else {
                imgEl.style.display = 'none';
            }

            document.getElementById('qv-add-cart-btn').onclick = function() {
                addToCart(id, name, price, image);
                closeQuickViewModal();
            };

            const buyNowLink = document.getElementById('qv-buy-now-link');
            if (buyNowLink) {
                buyNowLink.href = '{{ route("ecommerce.checkout") }}?shoe_id=' + id;
            }

            document.getElementById('quick-view-modal-overlay').style.display = 'flex';
        }

        function closeQuickViewModal() {
            document.getElementById('quick-view-modal-overlay').style.display = 'none';
        }

        function filterCatalogByBrand(brand) {
            document.querySelectorAll('.brand-filter-btn').forEach(btn => {
                btn.classList.remove('active');
                btn.style.background = 'var(--table-header-bg)';
                btn.style.color = 'var(--text-main)';
            });
            event.target.style.background = '#2563eb';
            event.target.style.color = 'white';

            const cards = document.querySelectorAll('.shoe-catalog-card');
            cards.forEach(card => {
                const b = card.getAttribute('data-brand') || '';
                if (brand === 'all' || b.includes(brand.toLowerCase())) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function filterCatalogProducts() {
            const query = document.getElementById('catalog-search-input').value.toLowerCase();
            const cards = document.querySelectorAll('.shoe-catalog-card');
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                card.style.display = text.includes(query) ? 'flex' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', updateCartBadge);
    </script>
@endsection
