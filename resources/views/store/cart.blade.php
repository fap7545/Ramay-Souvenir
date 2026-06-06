@extends('layouts.app')
@section('title','Keranjang Belanja — ramay.souvenir')
@section('content')

<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
    <h1 style="font-size:20px;font-weight:800;color:var(--n900);">Keranjang Belanja</h1>
    <span style="background:var(--p100);color:var(--p700);font-size:12px;font-weight:700;padding:3px 10px;border-radius:var(--r-full);">{{ count($cart) }} item</span>
</div>

@if(count($cart) > 0)
<div class="cart-layout" id="cart-container">

    <!-- CART ITEMS -->
    <div class="cart-main" id="cart-items-list">

        <div class="cart-header-bar">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5z"/></svg>
            <span style="font-weight:700;color:var(--n800);">ramay.souvenir</span>
            <span style="margin-left:auto;color:var(--n400);">{{ count($cart) }} produk dipilih</span>
        </div>

        @foreach($cart as $productId => $item)
        <div class="cart-item-card" id="cart-item-{{ $productId }}">
            <div class="cart-item-row">
                <div class="cart-item-img">
                    @if(!empty($item['image_url']) && file_exists(public_path('uploads/' . $item['image_url'])))
                        <img src="{{ asset('uploads/' . $item['image_url']) }}" alt="{{ $item['name'] }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <span style="color:var(--p300);display:flex;align-items:center;justify-content:center;height:100%;">
                            @if(isset($item['category']) && $item['category']==='Tas Custom Souvenir')
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                            @endif
                        </span>
                    @endif
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-name">{{ $item['name'] }}</div>
                    @if(!empty($item['custom_name']) || !empty($item['bag_color']) || !empty($item['variation']) || !empty($item['notes']))
                    <div class="cart-item-custom">
                        @if(!empty($item['custom_name'])) <span style="color:var(--n400);font-weight:600;">Sablon:</span> <strong>{{ $item['custom_name'] }}</strong><br>@endif
                        @if(!empty($item['bag_color'])) <span style="color:var(--n400);font-weight:600;">Warna:</span> {{ $item['bag_color'] }}<br>@endif
                        @if(!empty($item['variation'])) <span style="color:var(--n400);font-weight:600;">Variasi:</span> <strong>{{ $item['variation'] }}</strong><br>@endif
                        @if(!empty($item['notes'])) <span style="color:var(--n400);font-weight:600;">Catatan:</span> "{{ Str::limit($item['notes'],60) }}"@endif
                    </div>
                    @endif
                    <div class="cart-item-actions">
                        <span style="font-size:12px;color:var(--n500);">Jml: <strong>{{ $item['quantity'] }}</strong></span>
                        <form action="{{ route('cart.remove',$productId) }}" method="POST" style="display:inline;" id="remove-form-{{ $productId }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="cart-remove-btn">Hapus</button>
                        </form>
                    </div>
                </div>
                <div style="flex-shrink:0;text-align:right;min-width:110px;">
                    <div class="cart-item-price">Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</div>
                    <div style="font-size:11px;color:var(--n400);margin-top:3px;">Rp {{ number_format($item['price'],0,',','.') }} / pcs</div>
                </div>
            </div>
        </div>
        @endforeach

        <!-- Recommendations -->
        @if($recommendations->count() > 0)
        <div class="rec-section" style="margin-top:16px;" id="cart-recommendations">
            <div class="rec-header">
                <div class="rec-title">
                    Sering Dibeli Bersama
                    <span class="rec-badge">Apriori</span>
                </div>
            </div>
            <div class="rec-grid">
                @foreach($recommendations as $rec)
                <a href="{{ route('product.show',$rec->id) }}" class="product-card" id="rec-cart-{{ $rec->id }}">
                    <div class="product-img-wrap" style="overflow:hidden;">
                        @if($rec->image_url && file_exists(public_path('uploads/' . $rec->image_url)))
                            <img src="{{ asset('uploads/' . $rec->image_url) }}" alt="{{ $rec->name }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            @if($rec->category==='Tas Custom Souvenir')
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                            @elseif($rec->id==6)
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                            @endif
                        @endif
                    </div>
                    <div class="product-card-body">
                        <div class="product-name">{{ $rec->name }}</div>
                        <div class="product-price">Rp {{ number_format($rec->price,0,',','.') }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <!-- ORDER SUMMARY + CHECKOUT -->
    <div class="cart-side" id="cart-summary">
        <div class="order-summary-card">
            <div class="order-summary-header">
                <h3>Ringkasan Pesanan</h3>
            </div>
            <div class="order-summary-body">
                @foreach($cart as $item)
                <div class="summary-row">
                    <span style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;">{{ $item['name'] }}</span>
                    <span style="font-weight:600;color:var(--n700);">Rp {{ number_format($item['price']*$item['quantity'],0,',','.') }}</span>
                </div>
                @endforeach

                <div class="summary-row" style="margin-top:10px;border-top:1px solid var(--border-subtle);padding-top:10px;">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format(collect($cart)->sum(fn($i)=>$i['price']*$i['quantity']),0,',','.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Ongkos Kirim</span>
                    <span style="color:var(--success);font-weight:700;">Gratis</span>
                </div>
                <div class="summary-total">
                    <span>Total</span>
                    <span>Rp {{ number_format(collect($cart)->sum(fn($i)=>$i['price']*$i['quantity']),0,',','.') }}</span>
                </div>

                <!-- CHECKOUT FORM -->
                <form action="{{ route('checkout') }}" method="POST" enctype="multipart/form-data" style="margin-top:20px;" id="checkout-form">
                    @csrf
                    <div class="checkout-form-group">
                        <label for="customer_name">Nama Penerima</label>
                        <input type="text" name="customer_name" id="customer_name" class="input-full" required placeholder="Nama lengkap">
                    </div>
                    <div class="checkout-form-group">
                        <label for="phone">Nomor WhatsApp</label>
                        <input type="text" name="phone" id="phone" class="input-full" placeholder="08xx-xxxx-xxxx">
                    </div>
                    <div class="checkout-form-group">
                        <label for="address">Alamat Pengiriman</label>
                        <textarea name="address" id="address" class="input-full" rows="3" placeholder="Jalan, RT/RW, Kelurahan, Kota…"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full btn-lg" style="margin-top:8px;border-radius:var(--r-sm);" id="checkout-btn">
                        Buat Pesanan
                    </button>
                    <p style="font-size:11px;color:var(--n400);text-align:center;margin-top:8px;">Admin akan menghubungi untuk konfirmasi pesanan.</p>
                </form>
            </div>
        </div>

        <!-- KEAMANAN -->
        <div style="background:var(--surface);border-radius:var(--r-md);padding:16px;margin-top:12px;border:1px solid var(--border);">
            <div style="font-size:12px;color:var(--n500);display:flex;flex-direction:column;gap:8px;">
                <div style="display:flex;align-items:center;gap:8px;color:var(--n700);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--success);"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>Produk Dijamin Berkualitas</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;color:var(--n700);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--success);"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Transaksi Aman &amp; Terpercaya</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;color:var(--n700);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--success);"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <span>Konsultasi Gratis via Chat</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;color:var(--n700);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--success);"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    <span>Pengiriman ke Seluruh Indonesia</span>
                </div>
            </div>
        </div>
    </div>
</div>

@else
<div style="background:var(--surface);border-radius:var(--r-xl);padding:80px 40px;text-align:center;border:1px solid var(--border);" id="empty-cart">
    <div style="color:var(--n400);margin-bottom:20px;opacity:0.3;display:flex;justify-content:center;">
        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
    </div>
    <h2 style="color:var(--n700);margin-bottom:8px;font-size:20px;font-weight:700;">Keranjangmu Kosong</h2>
    <p style="color:var(--n400);font-size:14px;margin-bottom:28px;max-width:320px;margin-left:auto;margin-right:auto;">Yuk pilih produk favoritmu dan tambahkan ke keranjang.</p>
    <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg" style="border-radius:var(--r-full);">Mulai Belanja</a>
</div>
@endif

@endsection
