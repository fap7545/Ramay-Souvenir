@extends('layouts.app')
@section('title','Kelola Produk — ramay.souvenir')
@section('content')

<!-- ADMIN HEADER -->
<div class="admin-header-bar" id="products-admin-header">
    <div>
        <h1>Kelola Produk</h1>
        <p>Tambah, edit, dan kelola katalog produk toko.</p>
    </div>
    <div class="admin-header-actions">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);">← Dashboard</a>
    </div>
</div>

<div class="products-page-grid" id="products-page">

    <!-- ADD PRODUCT FORM -->
    <div class="add-product-card" id="add-product-card">
        <div class="add-product-head">
            <h3>Tambah Produk Baru</h3>
        </div>
        <div class="add-product-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="add-product-form">
                @csrf

                <!-- Nama Produk -->
                <div class="form-group">
                    <label for="name">Nama Produk *</label>
                    <input type="text" name="name" id="name" class="input-full" required placeholder="cth. Tas Ransel Anak Custom">
                </div>

                <!-- Kategori -->
                <div class="form-group">
                    <label for="category">Kategori *</label>
                    <select name="category" id="category" class="input-full">
                        <option value="Tas Anak">Tas Anak</option>
                        <option value="Tas Custom Souvenir">Tas Custom Souvenir</option>
                    </select>
                </div>

                <!-- Harga -->
                <div class="form-group">
                    <label for="price">Harga (Rp) *</label>
                    <input type="number" name="price" id="price" class="input-full" required min="0" placeholder="cth. 75000">
                </div>

                <!-- Min Order -->
                <div class="form-group">
                    <label for="min_order">Min. Order (pcs)</label>
                    <input type="number" name="min_order" id="min_order" class="input-full" min="1" value="1" placeholder="1">
                </div>

                <!-- Stok -->
                <div class="form-group">
                    <label for="stock">Stok Awal</label>
                    <input type="number" name="stock" id="stock" class="input-full" min="0" value="0">
                </div>

                <!-- Tipe Stock -->
                <div class="form-group">
                    <label>Tipe Stok *</label>
                    <div style="display:flex;gap:0;border:1.5px solid var(--border);border-radius:var(--r-sm);overflow:hidden;">
                        <label style="flex:1;display:flex;align-items:center;gap:6px;padding:9px 14px;cursor:pointer;font-size:13px;font-weight:600;transition:var(--ease);"
                               id="label-readystock">
                            <input type="radio" name="stock_type" value="ready" id="stock-ready" style="accent-color:var(--p500);" checked>
                            <span>Ready Stock</span>
                        </label>
                        <label style="flex:1;display:flex;align-items:center;gap:6px;padding:9px 14px;cursor:pointer;font-size:13px;font-weight:600;border-left:1px solid var(--border);transition:var(--ease);"
                               id="label-preorder">
                            <input type="radio" name="stock_type" value="preorder" id="stock-pre" style="accent-color:var(--p500);">
                            <span>Pre-Order</span>
                        </label>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="form-group">
                    <label for="description">Deskripsi Produk</label>
                    <textarea name="description" id="description" class="input-full" rows="3"
                              placeholder="Deskripsikan produk secara singkat…"></textarea>
                </div>

                <!-- Foto Utama -->
                <div class="form-group">
                    <label for="product_image">Foto Produk Utama</label>
                    <input type="file" name="image" id="product_image" class="input-full" accept="image/*">
                    <small style="color:var(--n400);font-size:11px;margin-top:4px;display:block;">Format: .jpg, .png, .webp (max 2MB)</small>
                </div>

                <!-- Warna Kustom -->
                <div class="form-group">
                    <label>Pilihan Warna (pisahkan koma)</label>
                    <input type="text" name="colors" id="colors_input" class="input-full"
                           placeholder="cth. Merah, Biru, Hijau Mint, Ungu">
                    <small style="color:var(--n400);font-size:11px;margin-top:4px;display:block;">Kosongkan jika memakai color picker default.</small>
                </div>

                <!-- Variasi -->
                <div class="form-group">
                    <label>Variasi / Ukuran (pisahkan koma)</label>
                    <input type="text" name="variations" id="variations_input" class="input-full"
                           placeholder="cth. S, M, L, XL atau Tas Ransel, Tas Selempang">
                    <small style="color:var(--n400);font-size:11px;margin-top:4px;display:block;">Kosongkan jika tidak ada variasi.</small>
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="margin-top:8px;border-radius:var(--r-sm);padding:13px;" id="add-product-btn">
                    Simpan Produk
                </button>
            </form>
        </div>
    </div>

    <!-- PRODUCT LIST -->
    <div class="products-list-card" id="products-list-card">
        <div style="padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;">
            <h2 style="font-size:15px;font-weight:700;color:var(--n900);">Daftar Produk ({{ $products->count() }})</h2>
        </div>

        @if($products->count() > 0)
        <div style="overflow-x:auto;">
            <table class="shopee-table" id="products-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Min</th>
                        <th>Stok</th>
                        <th>Tipe</th>
                        <th>Warna & Variasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr id="product-row-{{ $product->id }}">
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:48px;height:48px;border-radius:var(--r-sm);background:var(--p50);
                                     display:flex;align-items:center;justify-content:center;font-size:22px;overflow:hidden;flex-shrink:0;">
                                    @if($product->image_url && file_exists(public_path('uploads/' . $product->image_url)))
                                        <img src="{{ asset('uploads/' . $product->image_url) }}" alt="{{ $product->name }}"
                                             style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        @if($product->category==='Tas Custom Souvenir')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                                        @endif
                                    @endif
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:13px;color:var(--n900);">{{ $product->name }}</div>
                                    <div style="font-size:11px;color:var(--n400);">#{{ $product->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="font-size:12px;background:var(--p100);color:var(--p700);padding:3px 8px;border-radius:var(--r-full);font-weight:600;white-space:nowrap;">
                                {{ $product->category }}
                            </span>
                        </td>
                        <td>
                            <strong style="color:var(--p600);">Rp {{ number_format($product->price,0,',','.') }}</strong>
                        </td>
                        <td style="text-align:center;">
                            <span style="font-size:13px;font-weight:600;">{{ $product->min_order }}</span>
                        </td>
                        <td style="text-align:center;">
                            <span style="font-weight:700;color:{{ $product->stock > 0 ? 'var(--success)' : 'var(--danger)' }};">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            @if($product->isPreorder())
                                <span class="badge" style="background:#FEF3C7;color:#92400E;">Pre-Order</span>
                            @else
                                <span class="badge" style="background:var(--success-bg);color:#065F46;">Ready</span>
                            @endif
                        </td>
                        <td style="max-width:160px;">
                            @if($product->colors && is_array($product->colors) && count($product->colors) > 0)
                                <div style="font-size:11px;color:var(--n500);margin-bottom:4px;"><span style="color:var(--n400);font-weight:600;">Warna:</span> {{ implode(', ', array_slice($product->colors, 0, 3)) }}{{ count($product->colors)>3?'…':'' }}</div>
                            @endif
                            @if($product->variations && is_array($product->variations) && count($product->variations) > 0)
                                <div style="font-size:11px;color:var(--n500);"><span style="color:var(--n400);font-weight:600;">Variasi:</span> {{ implode(', ', array_slice($product->variations, 0, 3)) }}{{ count($product->variations)>3?'…':'' }}</div>
                            @endif
                            @if(!$product->colors && !$product->variations)
                                <span style="color:var(--n300);font-size:12px;">—</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;align-items:center;">
                                {{-- Tombol Edit --}}
                                <button type="button"
                                    class="btn btn-secondary btn-sm"
                                    style="border-radius:var(--r-sm);"
                                    id="edit-btn-{{ $product->id }}"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-category="{{ $product->category }}"
                                    data-price="{{ $product->price }}"
                                    data-stock="{{ $product->stock }}"
                                    data-min-order="{{ $product->min_order }}"
                                    data-stock-type="{{ $product->stock_type }}"
                                    data-description="{{ $product->description ?? '' }}"
                                    data-colors="{{ is_array($product->colors) ? implode(', ', $product->colors) : '' }}"
                                    data-variations="{{ is_array($product->variations) ? implode(', ', $product->variations) : '' }}"
                                    onclick="openEditModal(this)">
                                    Edit
                                </button>
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('admin.products.destroy',$product->id) }}" method="POST"
                                      id="delete-form-{{ $product->id }}"
                                      onsubmit="return confirm('Hapus produk \'{{ addslashes($product->name) }}\'?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="border-radius:var(--r-sm);">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div style="padding:80px;text-align:center;">
            <div style="color:var(--n400);margin-bottom:16px;opacity:0.25;display:flex;justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2z"/><polyline points="3 8 12 13 21 8"/></svg>
            </div>
            <p style="color:var(--n400);">Belum ada produk. Tambahkan produk pertama!</p>
        </div>
        @endif
    </div>
</div>

<!-- ====================================================
     MODAL EDIT PRODUK
     ==================================================== -->
<div id="edit-modal-overlay"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:1000;
            align-items:center;justify-content:center;padding:16px;">
    <div style="background:var(--white);border-radius:var(--r-xl);width:100%;max-width:580px;
                max-height:90vh;overflow-y:auto;box-shadow:var(--shadow-lg);">

        <!-- Modal Header -->
        <div style="background:linear-gradient(120deg,var(--p700),var(--p500));padding:18px 24px;
                    border-radius:var(--r-xl) var(--r-xl) 0 0;display:flex;align-items:center;justify-content:space-between;">
            <div>
                <h3 style="color:#fff;font-weight:800;font-size:16px;">Edit Produk</h3>
                <p id="edit-modal-subtitle" style="color:rgba(255,255,255,0.7);font-size:12px;margin-top:2px;"></p>
            </div>
            <button onclick="closeEditModal()" style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);
                    color:#fff;border-radius:50%;width:32px;height:32px;cursor:pointer;font-size:16px;
                    display:flex;align-items:center;justify-content:center;">✕</button>
        </div>

        <!-- Modal Body: Edit Form -->
        <form id="edit-product-form" method="POST" enctype="multipart/form-data" style="padding:24px;">
            @csrf
            <input type="hidden" name="_method" value="POST">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div class="form-group" style="grid-column:1/-1;">
                    <label for="edit-name">Nama Produk *</label>
                    <input type="text" name="name" id="edit-name" class="input-full" required>
                </div>

                <div class="form-group">
                    <label for="edit-category">Kategori *</label>
                    <select name="category" id="edit-category" class="input-full">
                        <option value="Tas Anak">Tas Anak</option>
                        <option value="Tas Custom Souvenir">Tas Custom Souvenir</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="edit-price">Harga (Rp) *</label>
                    <input type="number" name="price" id="edit-price" class="input-full" required min="0">
                </div>

                <div class="form-group">
                    <label for="edit-stock">Stok</label>
                    <input type="number" name="stock" id="edit-stock" class="input-full" min="0">
                </div>

                <div class="form-group">
                    <label for="edit-min-order">Min. Order (pcs)</label>
                    <input type="number" name="min_order" id="edit-min-order" class="input-full" min="1">
                </div>
            </div>

            <div class="form-group">
                <label>Tipe Stok *</label>
                <div style="display:flex;gap:0;border:1.5px solid var(--border);border-radius:var(--r-sm);overflow:hidden;">
                    <label style="flex:1;display:flex;align-items:center;gap:6px;padding:9px 14px;cursor:pointer;font-size:13px;font-weight:600;">
                        <input type="radio" name="stock_type" id="edit-stock-ready" value="ready" style="accent-color:var(--p500);">
                        <span>Ready Stock</span>
                    </label>
                    <label style="flex:1;display:flex;align-items:center;gap:6px;padding:9px 14px;cursor:pointer;font-size:13px;font-weight:600;border-left:1px solid var(--border);">
                        <input type="radio" name="stock_type" id="edit-stock-pre" value="preorder" style="accent-color:var(--p500);">
                        <span>Pre-Order</span>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="edit-description">Deskripsi Produk</label>
                <textarea name="description" id="edit-description" class="input-full" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label for="edit-image">Ganti Foto Produk (opsional)</label>
                <input type="file" name="image" id="edit-image" class="input-full" accept="image/*">
                <small style="color:var(--n400);font-size:11px;margin-top:4px;display:block;">Biarkan kosong jika tidak ingin mengganti foto.</small>
            </div>

            <div class="form-group">
                <label for="edit-colors">Pilihan Warna (pisahkan koma)</label>
                <input type="text" name="colors" id="edit-colors" class="input-full"
                       placeholder="cth. Merah, Biru, Hijau Mint">
            </div>

            <div class="form-group">
                <label for="edit-variations">Variasi / Ukuran (pisahkan koma)</label>
                <input type="text" name="variations" id="edit-variations" class="input-full"
                       placeholder="cth. S, M, L, XL">
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary" style="flex:1;border-radius:var(--r-sm);" id="edit-save-btn">
                    Simpan Perubahan
                </button>
                <button type="button" onclick="closeEditModal()" class="btn btn-ghost" style="border-radius:var(--r-sm);">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function openEditModal(button) {
    const id = button.getAttribute('data-id');
    const name = button.getAttribute('data-name');
    const category = button.getAttribute('data-category');
    const price = button.getAttribute('data-price');
    const stock = button.getAttribute('data-stock');
    const minOrder = button.getAttribute('data-min-order');
    const stockType = button.getAttribute('data-stock-type');
    const description = button.getAttribute('data-description');
    const colors = button.getAttribute('data-colors');
    const variations = button.getAttribute('data-variations');

    // Set form action ke route update
    document.getElementById('edit-product-form').action = '/admin/products/' + id + '/update';

    // Isi semua field
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-price').value = price;
    document.getElementById('edit-stock').value = stock;
    document.getElementById('edit-min-order').value = minOrder;
    document.getElementById('edit-description').value = description;
    document.getElementById('edit-colors').value = colors;
    document.getElementById('edit-variations').value = variations;
    document.getElementById('edit-modal-subtitle').textContent = 'ID #' + id + ' · ' + name;

    // Pilih kategori
    document.getElementById('edit-category').value = category;

    // Pilih stock type
    if (stockType === 'preorder') {
        document.getElementById('edit-stock-pre').checked = true;
    } else {
        document.getElementById('edit-stock-ready').checked = true;
    }

    // Reset file input
    document.getElementById('edit-image').value = '';

    // Tampilkan modal
    const overlay = document.getElementById('edit-modal-overlay');
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('edit-modal-overlay').style.display = 'none';
    document.body.style.overflow = '';
}

// Tutup modal jika klik di luar
document.getElementById('edit-modal-overlay').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});

// Tutup modal dengan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeEditModal();
});
</script>
@endsection

