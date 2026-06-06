@extends('layouts.app')
@section('title','Pesanan & Chat Saya — ramay.souvenir')
@section('content')

<div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
    <h1 style="font-size:22px;font-weight:800;color:var(--n900);">Pesanan &amp; Chat Saya</h1>
    <span style="background:var(--p100);color:var(--p700);font-size:12px;font-weight:700;padding:3px 10px;border-radius:var(--r-full);">{{ $orders->count() }} Transaksi</span>
</div>

@if($orders->count() > 0)
<div style="display:grid;grid-template-columns:1fr;gap:16px;" id="customer-orders-list">
    @foreach($orders as $order)
    <div class="cart-item-card" style="padding:20px;border-radius:var(--r-lg);" id="order-card-{{ $order->id }}">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;padding-bottom:12px;border-bottom:1px solid var(--border-subtle);margin-bottom:14px;">
            <div>
                <span style="font-size:11px;color:var(--n400);font-weight:600;">TANGGAL TRANSAKSI</span>
                <div style="font-size:13px;color:var(--n700);font-weight:700;margin-top:2px;">{{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
            <div>
                <span style="font-size:11px;color:var(--n400);font-weight:600;">NOMOR PESANAN</span>
                <div style="font-size:13px;color:var(--p600);font-weight:800;margin-top:2px;">#{{ $order->id }}</div>
            </div>
            <div>
                <span style="font-size:11px;color:var(--n400);font-weight:600;">STATUS PESANAN</span>
                <div style="margin-top:2px;">
                    @php $statusCls = strtolower(str_replace(' ','',$order->status)); @endphp
                    <span class="status-pill {{ $statusCls }}" style="font-size:11px;padding:3px 10px;">
                        @if($order->status==='Menunggu Verifikasi') Verifikasi
                        @elseif($order->status==='Menunggu Pembayaran') Tagihan
                        @elseif($order->status==='Menunggu Konfirmasi Pembayaran') Konfirmasi
                        @elseif($order->status==='Dikemas') Dikemas
                        @elseif($order->status==='Diproses Penjahit') Penjahit
                        @elseif($order->status==='Diproses Finishing') Finishing
                        @else Dikirim @endif
                    </span>
                </div>
            </div>
            @if($order->resi_number)
            <div>
                <span style="font-size:11px;color:var(--n400);font-weight:600;">NOMOR RESI</span>
                <div style="font-size:13px;color:var(--success);font-weight:700;margin-top:2px;display:inline-flex;align-items:center;gap:4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    {{ $order->resi_number }}
                </div>
            </div>
            @endif
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;">
            <div style="flex:1;min-width:240px;">
                @foreach($order->orderItems as $item)
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;">
                    <div style="width:36px;height:36px;background:var(--p50);border-radius:var(--r-sm);display:flex;align-items:center;justify-content:center;border:1px solid var(--border);">
                        @if($item->product->category==='Tas Custom Souvenir')
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                        @endif
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:13px;color:var(--n900);">{{ $item->product->name }}</div>
                        <div style="font-size:11px;color:var(--n500);">{{ $item->quantity }} pcs · Rp {{ number_format($item->price,0,',','.') }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            <div style="text-align:right;flex-shrink:0;">
                <div style="font-size:12px;color:var(--n400);font-weight:600;">TOTAL BELANJA</div>
                <div style="font-size:18px;font-weight:800;color:var(--p600);margin-top:2px;">Rp {{ number_format($order->total_price,0,',','.') }}</div>
            </div>

            <div style="flex-shrink:0;margin-left:auto;">
                <a href="{{ route('tracking', $order->id) }}" class="btn btn-primary" style="padding:10px 20px;border-radius:var(--r-sm);font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Pelacakan &amp; Chat Admin
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div style="background:var(--surface);border-radius:var(--r-xl);padding:80px 40px;text-align:center;border:1px solid var(--border);" id="empty-orders">
    <div style="margin-bottom:20px;opacity:0.3;color:var(--n500);display:flex;justify-content:center;">
        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
    </div>
    <h2 style="color:var(--n700);margin-bottom:8px;font-size:20px;font-weight:700;">Belum Ada Transaksi</h2>
    <p style="color:var(--n400);font-size:14px;margin-bottom:28px;max-width:320px;margin-left:auto;margin-right:auto;">Anda belum memiliki pesanan aktif saat ini. Yuk jelajahi koleksi kami!</p>
    <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg" style="border-radius:var(--r-full);">Mulai Belanja →</a>
</div>
@endif

@endsection
