@extends('layouts.app')
@section('title',$product->name.' — ramay.souvenir')
@section('content')

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="{{ route('catalog') }}">Beranda</a>
    <span style="color:var(--n300);">/</span>
    <a href="{{ route('catalog',['category'=>$product->category]) }}">{{ $product->category }}</a>
    <span style="color:var(--n300);">/</span>
    <span style="color:var(--n500);">{{ Str::limit($product->name, 40) }}</span>
</div>

<!-- PRODUCT DETAIL CARD -->
<div class="detail-card" id="product-detail">
    <form action="{{ route('cart.add',$product->id) }}" method="POST" enctype="multipart/form-data" id="add-to-cart-form">
        @csrf
        <div class="detail-layout">

            <!-- IMAGE COLUMN -->
            <div class="detail-img-col">
                <div class="detail-main-img" id="product-main-img">
                    @if($product->image_url && file_exists(public_path('uploads/' . $product->image_url)))
                        <img src="{{ asset('uploads/' . $product->image_url) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <span style="font-size:120px;">
                            @if($product->category==='Tas Custom Souvenir')
                                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p200);"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                            @elseif($product->id==6)
                                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p200);"><path d="M17 8h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2"/><path d="M3 6h14v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V6z"/><path d="M6 2v4"/><path d="M10 2v4"/><path d="M14 2v4"/></svg>
                            @elseif($product->id==7)
                                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p200);"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p200);"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                            @endif
                        </span>
                    @endif
                </div>
                <!-- Thumbnails -->
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:8px;">
                    @for($i=0;$i<4;$i++)
                    <div style="aspect-ratio:1;border-radius:var(--r-sm);border:1.5px solid {{ $i===0 ? 'var(--p400)' : 'var(--border)' }};
                         background:var(--white);display:flex;align-items:center;justify-content:center;cursor:pointer;overflow:hidden;transition:var(--ease);">
                        @if($product->image_url && file_exists(public_path('uploads/' . $product->image_url)))
                            <img src="{{ asset('uploads/' . $product->image_url) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <span style="font-size:22px;">
                                @if($product->category==='Tas Custom Souvenir')
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                                @elseif($product->id==6)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M17 8h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2"/><path d="M3 6h14v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V6z"/><path d="M6 2v4"/><path d="M10 2v4"/><path d="M14 2v4"/></svg>
                                @elseif($product->id==7)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                                @endif
                            </span>
                        @endif
                    </div>
                    @endfor
                </div>
            </div>

            <!-- INFO COLUMN -->
            <div class="detail-info-col">
                <div class="detail-brand">{{ $product->category }}</div>
                <h1 class="detail-name">{{ $product->name }}</h1>

                <div class="detail-meta-row">
                    <span class="detail-rating" style="display:inline-flex;align-items:center;gap:4px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" style="color:#FBBF24;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        4.9
                    </span>
                    <div class="detail-separator"></div>
                    <span class="detail-sold">50+ Terjual</span>
                    <div class="detail-separator"></div>
                    <span style="display:inline-flex;align-items:center;gap:5px;
                        background:{{ $product->stockBgColor() }};color:{{ $product->stockTextColor() }};
                        padding:4px 12px;border-radius:var(--r-full);font-size:12px;font-weight:700;">
                        @if($product->isPreorder())
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:2px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Pre-Order
                        @elseif($product->stock > 0)
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:2px;"><polyline points="20 6 9 17 4 12"/></svg>Ready ({{ $product->stock }} pcs)
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right:2px;"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Habis
                        @endif
                    </span>
                </div>

                <div class="detail-price-box">
                    <div class="detail-price">Rp {{ number_format($product->price,0,',','.') }}</div>
                    <div class="detail-price-note">
                        @if($product->isPreorder())
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:4px;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>Produk <strong>Pre-Order</strong> — dibuat setelah pesanan dikonfirmasi. Est. 7–14 hari kerja.
                        @elseif($product->min_order > 1)
                            Harga per pcs · Min. order {{ $product->min_order }} pcs
                        @else
                            Harga sudah termasuk kustomisasi nama
                        @endif
                    </div>
                </div>

                <p class="detail-desc">{{ $product->description }}</p>

                <!-- DIVIDER -->
                <div style="border-top:1px solid var(--border-subtle);padding-top:20px;">
                    <div class="customizer-title">Kustomisasi Pesanan</div>

                    {{-- Nama Sablon --}}
                    @if($product->category==='Tas Custom Souvenir' || $product->category==='Tas Anak')
                    <div class="form-group">
                        <label for="custom_name">Nama / Tulisan Sablon</label>
                        <input type="text" name="custom_name" id="custom_name" class="input-full"
                               placeholder="cth. Farhan 5th Birthday">
                    </div>
                    @endif

                    {{-- Pilih Warna --}}
                    @if($product->colors && is_array($product->colors) && count($product->colors) > 0)
                    <div class="form-group">
                        <label>Pilih Warna Tas</label>
                        <div class="variation-group">
                            @foreach($product->colors as $i => $color)
                            <label class="variation-option">
                                <input type="radio" name="bag_color" value="{{ $color }}" {{ $i===0 ? 'checked' : '' }}>
                                <span class="variation-pill">{{ $color }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @elseif($product->category==='Tas Custom Souvenir' || $product->category==='Tas Anak')
                    <div class="form-group">
                        <label>Pilih Warna Dasar Tas</label>
                        <div class="color-picker-group">
                            @php
                                $colors = [
                                    ['value'=>'Ungu Lavender','hex'=>'#A78BFA'],
                                    ['value'=>'Ungu Tua','hex'=>'#6C47FF'],
                                    ['value'=>'Biru Pastel','hex'=>'#93C5FD'],
                                    ['value'=>'Merah Muda','hex'=>'#F9A8D4'],
                                    ['value'=>'Hijau Mint','hex'=>'#6EE7B7'],
                                    ['value'=>'Kuning Cerah','hex'=>'#FDE68A'],
                                ];
                            @endphp
                            @foreach($colors as $i => $c)
                            <label class="color-option">
                                <input type="radio" name="bag_color" value="{{ $c['value'] }}" {{ $i===0 ? 'checked' : '' }}>
                                <span class="color-checkmark" style="background:{{ $c['hex'] }};" title="{{ $c['value'] }}"></span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Variasi/Ukuran --}}
                    @if($product->variations && is_array($product->variations) && count($product->variations) > 0)
                    <div class="form-group">
                        <label>Pilih Variasi / Ukuran</label>
                        <div class="variation-group">
                            @foreach($product->variations as $i => $variation)
                            <label class="variation-option">
                                <input type="radio" name="variation" value="{{ $variation }}" {{ $i===0 ? 'checked' : '' }}>
                                <span class="variation-pill">{{ $variation }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Referensi Desain --}}
                    @if($product->category==='Tas Custom Souvenir' || $product->category==='Tas Anak')
                    <div class="form-group">
                        <label for="design_reference">Referensi Desain (opsional)</label>
                        <input type="file" name="design_reference" id="design_reference" class="input-full" accept="image/*">
                        <small style="color:var(--n400);font-size:11px;margin-top:4px;display:block;">Upload gambar referensi karakter (.jpg, .png)</small>
                    </div>
                    @endif

                    {{-- Catatan --}}
                    <div class="form-group">
                        <label for="notes">Catatan untuk Pembuat</label>
                        <textarea name="notes" id="notes" class="input-full" rows="3"
                                  placeholder="Instruksi tambahan, ukuran khusus, detail warna, dll…"></textarea>
                    </div>

                    <!-- QTY & ACTION BUTTONS -->
                    <div class="form-group">
                        <label>Jumlah Pesanan</label>
                        <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                            <div class="qty-row">
                                <button type="button" class="qty-btn" onclick="changeQty(-1, {{ $product->min_order }})">−</button>
                                <input type="number" name="quantity" id="qty-input" class="qty-input"
                                       value="{{ max($product->min_order, 1) }}" min="{{ $product->min_order }}">
                                <button type="button" class="qty-btn" onclick="changeQty(1, {{ $product->min_order }})">+</button>
                            </div>
                            <span style="font-size:13px;color:var(--n400);">Min. {{ $product->min_order }} pcs</span>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:24px;">
                        <button type="submit" name="action" value="add_to_cart" class="btn-addcart" id="btn-add-cart">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg>
                            Tambah ke Keranjang
                        </button>
                        <button type="submit" name="action" value="buy_now" class="btn-buynow" id="btn-buy-now">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M11.354 6.354a.5.5 0 0 0-.708-.708L8 8.293 6.854 7.146a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"/><path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7H4.415zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/></svg>
                            Beli Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- REKOMENDASI APRIORI -->
@if($recommendations->count() > 0)
<div class="rec-section" id="recommendation-section">
    <div class="rec-header">
        <div class="rec-title" style="display:inline-flex;align-items:center;gap:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            Sering Dibeli Bersama
            <span class="rec-badge">Apriori Algorithm</span>
        </div>
        <a href="{{ route('catalog') }}" style="font-size:13px;color:var(--p500);font-weight:600;">Lihat Semua →</a>
    </div>
    <div class="rec-grid">
        @foreach($recommendations as $rec)
            <a href="{{ route('product.show',$rec->id) }}" class="product-card" id="rec-card-{{ $rec->id }}">
                <div class="product-img-wrap" style="overflow:hidden;">
                    <span class="product-badge" style="background:var(--p500);color:#fff;">Rekomendasi</span>
                    @if($rec->image_url && file_exists(public_path('uploads/' . $rec->image_url)))
                        <img src="{{ asset('uploads/' . $rec->image_url) }}" alt="{{ $rec->name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        @if($rec->category==='Tas Custom Souvenir')
                            <span style="display:flex;height:100%;align-items:center;justify-content:center;color:var(--p200);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                            </span>
                        @elseif($rec->id==6)
                            <span style="display:flex;height:100%;align-items:center;justify-content:center;color:var(--p200);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2"/><path d="M3 6h14v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V6z"/><path d="M6 2v4"/><path d="M10 2v4"/><path d="M14 2v4"/></svg>
                            </span>
                        @elseif($rec->id==7)
                            <span style="display:flex;height:100%;align-items:center;justify-content:center;color:var(--p200);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            </span>
                        @else
                            <span style="display:flex;height:100%;align-items:center;justify-content:center;color:var(--p200);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                            </span>
                        @endif
                    @endif
                </div>
                <div class="product-card-body">
                    <div class="product-name">{{ $rec->name }}</div>
                    <div class="product-price">Rp {{ number_format($rec->price,0,',','.') }}</div>
                    <div class="product-sold" style="display:inline-flex;align-items:center;gap:4px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="color:#FBBF24;"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        4.9 · Sering dibeli bersama
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</div>
@endif

@endsection

@section('scripts')
<script>
function changeQty(delta, minOrder){
    const input = document.getElementById('qty-input');
    const val = parseInt(input.value) + delta;
    input.value = Math.max(minOrder || 1, val);
}
</script>
@endsection
