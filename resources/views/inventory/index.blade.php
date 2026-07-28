@extends('layouts.app')

@section('title', 'Pencatatan & Kelola Stok Inventori Sepatu')

@section('content')
    <!-- Top Action Banner -->
    <div style="background: linear-gradient(135deg, #0f766e 0%, #115e59 50%, #134e4a 100%); color: white; padding: 24px; border-radius: 16px; margin-bottom: 24px; box-shadow: 0 12px 32px rgba(15, 118, 110, 0.2); position: relative; overflow: hidden;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; position: relative; z-index: 1;">
            <div>
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <span style="background: rgba(255,255,255,0.2); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800;">INVENTORY MANAGEMENT</span>
                    <span style="background: #ccfbf1; color: #0f766e; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700;">⚡ Real-time Sync</span>
                </div>
                <h1 style="margin: 0 0 4px; color: white; font-size: 24px; font-weight: 800;">Pencatatan Stok Sepatu</h1>
                <p style="margin: 0; opacity: 0.9; font-size: 13.5px; max-width: 620px;">
                    Tambah produk sepatu baru secara praktis dengan template preset otomatis, penomoran SKU otomatis, dan pembaruan stok otomatis.
                </p>
            </div>
            <div>
                <button type="button" onclick="toggleAddShoePanel()" style="background: #ffffff; color: #0f766e; border: none; padding: 12px 20px; border-radius: 10px; font-weight: 800; font-size: 14px; cursor: pointer; box-shadow: 0 4px 14px rgba(0,0,0,0.15); display: inline-flex; align-items: center; gap: 8px;">
                    <span>✨</span> <span id="add-shoe-btn-text">Tambah Sepatu Baru</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Preset Bar (Click to Fill Instantly) -->
    <div id="quick-preset-bar" style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 14px 18px; border-radius: 14px; margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px; flex-wrap: wrap;">
            <span style="font-size: 13px; font-weight: 700; color: var(--text-main);">⚡ Template Cepat (1-Klik Auto Isi Form):</span>
            <span style="font-size: 11px; color: var(--text-muted);">Pilih contoh produk di bawah untuk pengisian form instan</span>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button type="button" onclick="applyPreset('Nike Air Jordan 1', 'Nike', 'Sneakers', '42', 'Merah-Hitam', 1200000, 1850000, 10, 'Rak A1')" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                👟 Nike Air Jordan 1 (Size 42)
            </button>
            <button type="button" onclick="applyPreset('Adidas Ultraboost 22', 'Adidas', 'Running', '41', 'Hitam', 1100000, 1650000, 15, 'Rak A2')" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                👟 Adidas Ultraboost (Size 41)
            </button>
            <button type="button" onclick="applyPreset('Vans Old Skool Classic', 'Vans', 'Casual', '40', 'Hitam-Putih', 500000, 799000, 20, 'Rak B1')" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                👟 Vans Old Skool (Size 40)
            </button>
            <button type="button" onclick="applyPreset('Specs Lightspeed 3 Futsal', 'Specs', 'Futsal', '42', 'Kuning Stabilo', 350000, 520000, 12, 'Rak C1')" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">
                ⚽ Specs Futsal (Size 42)
            </button>
        </div>
    </div>

    <!-- Form Add Shoe Panel (Simpler & Intuitive) -->
    <section class="panel" id="add-shoe-panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03); margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
            <div>
                <h2 style="margin: 0; font-size: 18px; color: var(--text-main);">➕ Form Input Sepatu Baru</h2>
                <p class="muted" style="margin: 2px 0 0; font-size: 12.5px;">Isi informasi dasar sepatu. Kode SKU dan lokasi rak akan di-generate otomatis jika dikosongkan.</p>
            </div>
            <span style="background: #ccfbf1; color: #0f766e; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 6px;">
                ⚡ Fast Input Mode
            </span>
        </div>

        <form method="post" action="{{ route('inventory.store') }}" id="shoe-form">
            @csrf
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <!-- Group 1: Informasi Produk -->
                <div style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 16px; border-radius: 12px; display: flex; flex-direction: column; gap: 12px;">
                    <div style="font-weight: 800; font-size: 13px; color: #0f766e; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">
                        1. Informasi Utama Sepatu
                    </div>
                    
                    <label>Nama Sepatu <span style="color: #ef4444;">*</span>
                        <input name="name" id="input_name" value="{{ old('name') }}" placeholder="Contoh: Air Jordan 1 High" required style="border-radius: 8px;">
                    </label>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <label>Brand / Merek
                            <input name="brand" id="input_brand" value="{{ old('brand') }}" placeholder="Nike / Adidas / Vans" style="border-radius: 8px;">
                        </label>

                        <label>Kategori
                            <select name="category" id="input_category" style="border-radius: 8px;">
                                <option value="Sneakers">Sneakers</option>
                                <option value="Running">Running</option>
                                <option value="Casual">Casual</option>
                                <option value="Futsal">Futsal / Bola</option>
                                <option value="Formal">Formal / Pantofel</option>
                                <option value="Boots">Boots</option>
                            </select>
                        </label>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <label>Ukuran (Size) <span style="color: #ef4444;">*</span>
                            <select name="size" id="input_size" required style="border-radius: 8px; font-weight: 700;">
                                @for ($s = 36; $s <= 45; $s++)
                                    <option value="{{ $s }}" @selected(old('size', 42) == $s)>Size {{ $s }}</option>
                                @endfor
                            </select>
                        </label>

                        <label>Warna (Color)
                            <input name="color" id="input_color" value="{{ old('color') }}" placeholder="Merah / Hitam / Putih" style="border-radius: 8px;">
                        </label>
                    </div>
                </div>

                <!-- Group 2: Harga & Stok -->
                <div style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 16px; border-radius: 12px; display: flex; flex-direction: column; gap: 12px;">
                    <div style="font-weight: 800; font-size: 13px; color: #2563eb; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">
                        2. Harga &amp; Jumlah Stok
                    </div>

                    <label>Harga Jual ke Customer (Rp) <span style="color: #ef4444;">*</span>
                        <input type="number" name="selling_price" id="input_selling_price" min="0" step="1000" value="{{ old('selling_price', 0) }}" onkeyup="autoCalculatePurchasePrice()" required style="border-radius: 8px; font-size: 15px; font-weight: 700; color: #2563eb;">
                    </label>

                    <label>Harga Modal / Beli (Rp) <span style="color: #ef4444;">*</span>
                        <input type="number" name="purchase_price" id="input_purchase_price" min="0" step="1000" value="{{ old('purchase_price', 0) }}" required style="border-radius: 8px;">
                    </label>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <label>Stok Awal (Pasang) <span style="color: #ef4444;">*</span>
                            <input type="number" name="stock" id="input_stock" min="0" value="{{ old('stock', 10) }}" required style="border-radius: 8px; font-weight: 700;">
                        </label>

                        <label>Minimum Warning Stok
                            <input type="number" name="minimum_stock" id="input_minimum_stock" min="0" value="{{ old('minimum_stock', 5) }}" style="border-radius: 8px;">
                        </label>
                    </div>
                </div>

                <!-- Group 3: Opsional Advanced & Foto -->
                <div style="background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 16px; border-radius: 12px; display: flex; flex-direction: column; gap: 12px;">
                    <div style="font-weight: 800; font-size: 13px; color: #d97706; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">
                        3. Kode SKU, Lokasi &amp; Foto Sepatu
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <label>Kode SKU (Kosongkan = Auto)
                            <input name="sku" id="input_sku" value="{{ old('sku') }}" placeholder="Auto Generate SKU" style="border-radius: 8px; font-family: monospace;">
                        </label>

                        <label>Lokasi Rak / Gudang
                            <input name="location" id="input_location" value="{{ old('location', 'Rak Utama A1') }}" placeholder="Rak A1 / B2" style="border-radius: 8px;">
                        </label>
                    </div>

                    <div class="image-upload-field" style="margin-top: 4px;">
                        <span class="image-upload-label" style="font-weight: 600;">Foto Produk Sepatu</span>
                        <div class="image-upload-box" style="padding: 10px;">
                            <input type="file" id="shoe-image-input" accept="image/jpeg,image/jpg,image/png,image/webp,image/gif">
                            <input type="hidden" name="image_data" id="shoe-image-data" value="{{ old('image_data') }}">
                            
                            <div class="image-upload-preview" id="shoe-image-preview" style="min-height: 90px; height: 90px;">
                                @if (old('image_data'))
                                    <img src="{{ old('image_data') }}" alt="Pratinjau sepatu">
                                @else
                                    <div class="image-upload-placeholder" style="padding: 8px;">
                                        <span style="font-size: 12px;">Pilih Gambar Produk</span>
                                    </div>
                                @endif
                            </div>

                            <div class="image-upload-actions" style="margin-top: 6px;">
                                <button type="button" class="image-upload-btn" id="shoe-image-choose" style="font-size: 12px; padding: 4px 10px; min-height: 32px;">Browse Gambar</button>
                                <button type="button" class="image-upload-clear" id="shoe-image-clear" hidden style="font-size: 12px; padding: 4px 10px; min-height: 32px;">Hapus</button>
                            </div>
                            <p class="image-upload-error" id="shoe-image-error" hidden></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Action Bar -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; align-items: center; border-top: 1px dashed var(--border-color); padding-top: 16px;">
                <button type="button" onclick="toggleAddShoePanel()" style="background: var(--table-header-bg); border: 1px solid var(--border-color); color: var(--text-main); padding: 10px 18px; border-radius: 8px; font-weight: 700; cursor: pointer;">
                    Batal
                </button>
                <button class="primary" type="submit" style="background: #0f766e; border-radius: 8px; font-size: 14px; font-weight: 700; padding: 10px 24px; box-shadow: 0 4px 12px rgba(15, 118, 110, 0.25);">
                    💾 Simpan Sepatu Ke Inventori
                </button>
            </div>
        </form>
    </section>

    <!-- Table Inventory Shoes Section -->
    <section class="panel" style="border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="margin: 0; font-size: 19px; color: var(--text-main);">📋 Daftar Stok Sepatu Aktif</h2>
                <p class="muted" style="margin: 4px 0 0; font-size: 12.5px;">Gunakan pencarian untuk menyaring data atau mutasi untuk menambah/mengurangi stok.</p>
            </div>
            
            <div style="display: flex; gap: 8px; align-items: center; background: var(--table-header-bg); border: 1px solid var(--border-color); padding: 8px 14px; border-radius: 10px; width: 340px; max-width: 100%;">
                <span style="color: var(--text-muted);">🔍</span>
                <input type="text" id="inventory-search-input" onkeyup="filterInventoryTable()" placeholder="Cari SKU, Nama, Brand, Lokasi..." style="border: none; outline: none; background: transparent; padding: 0; min-height: auto; font-size: 13.5px; color: var(--text-main);">
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table id="inventory-table" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr style="background: var(--table-header-bg);">
                        <th style="border-top-left-radius: 8px; padding: 12px;">Foto</th>
                        <th style="padding: 12px;">SKU</th>
                        <th style="padding: 12px;">Nama &amp; Brand</th>
                        <th style="padding: 12px;">Ukuran</th>
                        <th style="padding: 12px;">Harga Jual</th>
                        <th style="padding: 12px;">Stok Available</th>
                        <th style="padding: 12px;">Lokasi Rak</th>
                        <th style="border-top-right-radius: 8px; padding: 12px;">Kelola Mutasi Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($shoes as $shoe)
                        <tr style="transition: background 0.15s ease;">
                            <td style="padding: 10px;">
                                @if ($shoe->image_data)
                                    <img class="shoe-thumb" src="{{ $shoe->image_data }}" alt="Foto {{ $shoe->name }}" style="width: 52px; height: 52px; border-radius: 8px; object-fit: cover;">
                                @else
                                    <span class="shoe-thumb-placeholder" style="width: 52px; height: 52px; border-radius: 8px;" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 14.5C4 11.5 6.2 9 9 9h1.2c.8 0 1.5-.3 2.1-.8l1.2-1.1c.8-.7 1.8-1.1 2.9-1.1H20a2 2 0 0 1 2 2v1.2c0 1-.4 2-1.1 2.7l-1.4 1.4c-.6.6-1 1.4-1 2.3V18a3 3 0 0 1-3 3h-1.5c-1.2 0-2.3-.5-3.1-1.3l-.9-.9a2 2 0 0 0-1.4-.6H8.5A4.5 4.5 0 0 1 4 13.5v-1Z"/></svg>
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 10px; font-family: monospace; font-weight: 700; font-size: 13px;">{{ $shoe->sku }}</td>
                            <td style="padding: 10px;">
                                <strong style="color: var(--text-main); font-size: 14px;">{{ $shoe->brand }} {{ $shoe->name }}</strong>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $shoe->category ?? 'Sepatu' }} {{ $shoe->color ? '• ' . $shoe->color : '' }}</div>
                            </td>
                            <td style="padding: 10px; font-weight: 700;">Size {{ $shoe->size }}</td>
                            <td style="padding: 10px; color: #2563eb; font-weight: 800;">Rp {{ number_format($shoe->selling_price, 0, ',', '.') }}</td>
                            <td style="padding: 10px;">
                                <span class="badge {{ $shoe->isLowStock() ? 'danger' : '' }}" style="font-size: 12px; padding: 4px 10px;">
                                    {{ $shoe->stock }} pasang
                                </span>
                            </td>
                            <td style="padding: 10px; font-size: 12.5px; color: var(--text-muted);">{{ $shoe->location ?? '-' }}</td>
                            <td style="padding: 10px;">
                                <div class="row-actions">
                                    <form class="inline-form" method="post" action="{{ route('inventory.movement', $shoe) }}" style="display: flex; gap: 4px;">
                                        @csrf
                                        <select name="type" style="font-size: 11px; padding: 4px;">
                                            <option value="in">+ Masuk</option>
                                            <option value="out">- Keluar</option>
                                            <option value="adjustment">Koreksi</option>
                                        </select>
                                        <input type="number" name="quantity" min="1" value="1" required style="width: 50px; font-size: 12px; padding: 4px;">
                                        <button type="submit" style="font-size: 11px; padding: 4px 8px; background: #0f766e; color: white;">Simpan</button>
                                    </form>
                                    <form method="post" action="{{ route('inventory.destroy', $shoe) }}" onsubmit="return confirm('Hapus data sepatu ini?');" style="margin-top: 4px;">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="danger-btn" style="font-size: 11px; padding: 3px 8px;">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align: center; padding: 32px; color: var(--text-muted);">Belum ada data sepatu di inventori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $shoes->links() }}
        </div>
    </section>

    <!-- Helper JavaScript for Auto Preset & Auto Calculation -->
    <script>
        function toggleAddShoePanel() {
            const panel = document.getElementById('add-shoe-panel');
            const btnText = document.getElementById('add-shoe-btn-text');
            if (panel.style.display === 'none') {
                panel.style.display = 'block';
                btnText.textContent = 'Tutup Form Input';
                panel.scrollIntoView({ behavior: 'smooth' });
            } else {
                panel.style.display = 'none';
                btnText.textContent = 'Tambah Sepatu Baru';
            }
        }

        function applyPreset(name, brand, category, size, color, purchasePrice, sellingPrice, stock, location) {
            document.getElementById('add-shoe-panel').style.display = 'block';
            document.getElementById('input_name').value = name;
            document.getElementById('input_brand').value = brand;
            document.getElementById('input_category').value = category;
            document.getElementById('input_size').value = size;
            document.getElementById('input_color').value = color;
            document.getElementById('input_purchase_price').value = purchasePrice;
            document.getElementById('input_selling_price').value = sellingPrice;
            document.getElementById('input_stock').value = stock;
            document.getElementById('input_location').value = location;
            
            document.getElementById('add-shoe-panel').scrollIntoView({ behavior: 'smooth' });
        }

        function autoCalculatePurchasePrice() {
            const selling = parseFloat(document.getElementById('input_selling_price').value) || 0;
            const purchaseEl = document.getElementById('input_purchase_price');
            if (selling > 0 && (parseFloat(purchaseEl.value) === 0 || !purchaseEl.value)) {
                // Default modal price estimated at 70% of selling price
                purchaseEl.value = Math.round(selling * 0.7);
            }
        }

        (function () {
            const maxBytes = 512 * 1024;
            const fileInput = document.getElementById('shoe-image-input');
            const dataInput = document.getElementById('shoe-image-data');
            const preview = document.getElementById('shoe-image-preview');
            const chooseBtn = document.getElementById('shoe-image-choose');
            const clearBtn = document.getElementById('shoe-image-clear');
            const errorEl = document.getElementById('shoe-image-error');

            function showError(message) {
                errorEl.textContent = message;
                errorEl.hidden = !message;
            }

            function setPreview(src) {
                preview.innerHTML = `<img src="${src}" alt="Pratinjau sepatu" style="height: 100%; object-fit: cover;">`;
                clearBtn.hidden = false;
            }

            function clearPreview() {
                dataInput.value = '';
                fileInput.value = '';
                preview.innerHTML = `<div class="image-upload-placeholder" style="padding: 8px;"><span style="font-size: 12px;">Pilih Gambar Produk</span></div>`;
                clearBtn.hidden = true;
                showError('');
            }

            chooseBtn.addEventListener('click', function () {
                fileInput.click();
            });

            clearBtn.addEventListener('click', clearPreview);

            fileInput.addEventListener('change', function () {
                const file = fileInput.files[0];
                if (!file) return;

                showError('');

                if (!file.type.startsWith('image/')) {
                    showError('File harus berupa gambar.');
                    fileInput.value = '';
                    return;
                }

                if (file.size > maxBytes) {
                    showError('Ukuran gambar maksimal 500 KB.');
                    fileInput.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function (event) {
                    dataInput.value = event.target.result;
                    setPreview(event.target.result);
                };
                reader.onerror = function () {
                    showError('Gagal membaca file gambar.');
                    fileInput.value = '';
                };
                reader.readAsDataURL(file);
            });

            if (dataInput.value) {
                clearBtn.hidden = false;
            }
        })();

        function filterInventoryTable() {
            const query = document.getElementById('inventory-search-input').value.toLowerCase();
            const rows = document.querySelectorAll('#inventory-table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }
    </script>
@endsection
