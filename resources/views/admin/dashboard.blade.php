@extends('layouts.app')
@section('title','Dashboard Admin — ramay.souvenir')
@section('content')

<!-- ADMIN HEADER -->
<div class="admin-header-bar" id="admin-header">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Kelola pesanan, pantau produksi, dan kirim ke pelanggan.</p>
    </div>
    <div class="admin-header-actions">
        <a href="{{ route('admin.chats') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);border-radius:var(--r-sm);display:inline-flex;align-items:center;gap:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Chat
        </a>
        <a href="{{ route('admin.products') }}" class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);border-radius:var(--r-sm);display:inline-flex;align-items:center;gap:6px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2z"/><polyline points="3 8 12 13 21 8"/></svg>
            Produk
        </a>
    </div>
</div>

<!-- STATS -->
<div class="stats-grid" id="admin-stats">
    <div class="stat-card">
        <div class="stat-icon purple" style="display:flex;align-items:center;justify-content:center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
        </div>
        <div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-label">Total Pesanan</div>
        </div>
    </div>
    <div class="stat-card" style="border-left:3px solid var(--warning);">
        <div class="stat-icon gold" style="display:flex;align-items:center;justify-content:center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div>
            <div class="stat-value" style="font-size:18px;">Rp {{ number_format($totalRevenue,0,',','.') }}</div>
            <div class="stat-label">Total Pendapatan</div>
        </div>
    </div>
    <div class="stat-card" style="border-left:3px solid var(--success);">
        <div class="stat-icon green" style="display:flex;align-items:center;justify-content:center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
        </div>
        <div>
            <div class="stat-value">{{ $shippedOrders }}</div>
            <div class="stat-label">Pesanan Terkirim</div>
        </div>
    </div>
    <div class="stat-card" style="border-left:3px solid #3B82F6;">
        <div class="stat-icon blue" style="display:flex;align-items:center;justify-content:center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <div class="stat-value">{{ $pendingOrders }}</div>
            <div class="stat-label">Dalam Proses</div>
        </div>
    </div>
</div>

<!-- ORDERS TABLE -->
<div class="admin-table-card" id="admin-orders-table-card">
    <div class="admin-table-head">
        <h2>Daftar Pesanan Masuk</h2>
        <span style="font-size:13px;color:var(--n400);">{{ $orders->count() }} pesanan</span>
    </div>

    @if($orders->count() > 0)
    <div style="overflow-x:auto;">
        <table class="shopee-table" id="orders-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Kustomisasi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="min-width:200px;text-align:center;">Aksi FSM</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr id="order-row-{{ $order->id }}">
                    <td>
                        <strong style="color:var(--p600);font-size:15px;">#{{ $order->id }}</strong>
                        <div style="font-size:11px;color:var(--n400);margin-top:2px;">{{ $order->created_at->format('d/m/y H:i') }}</div>
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--n900);">{{ $order->customer_name }}</div>
                        @if($order->phone)
                            <div style="font-size:11px;color:var(--n500);margin-top:2px;"><span style="color:var(--n400);font-weight:600;">Telp:</span> {{ $order->phone }}</div>
                        @endif
                        @if($order->address)
                            <div style="font-size:11px;color:var(--n500);margin-top:2px;max-width:200px;word-break:break-word;"><span style="color:var(--n400);font-weight:600;">Alamat:</span> {{ $order->address }}</div>
                        @endif
                    </td>
                    <td>
                        @foreach($order->orderItems as $item)
                        <div style="font-size:13px;color:var(--n600);">{{ $item->product->name }} <span style="color:var(--n400);">(×{{ $item->quantity }})</span></div>
                        @endforeach
                    </td>
                    <td style="max-width:180px;">
                        <div style="font-size:12px;line-height:1.7;color:var(--n800);">
                            @if($order->custom_name)<div><span style="color:var(--n400);">Sablon:</span> <strong>{{ $order->custom_name }}</strong></div>@endif
                            @if($order->bag_color)<div><span style="color:var(--n400);">Warna:</span> {{ $order->bag_color }}</div>@endif
                            @if($order->variation)<div><span style="color:var(--n400);">Variasi:</span> <strong>{{ $order->variation }}</strong></div>@endif
                            @if($order->design_reference)<div><a href="{{ asset($order->design_reference) }}" target="_blank" style="color:var(--p500);font-weight:600;font-size:11px;">Lihat Desain ↗</a></div>@endif
                            @if($order->notes)<div style="font-size:11px;color:var(--n400);font-style:italic;">"{{ Str::limit($order->notes,36) }}"</div>@endif
                            @if(!$order->custom_name && !$order->bag_color && !$order->variation && !$order->design_reference && !$order->notes)
                                <span style="color:var(--n300);font-size:12px;">—</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <strong style="color:var(--p600);">Rp {{ number_format($order->total_price,0,',','.') }}</strong>
                    </td>
                    <td>
                        @php $statusCls = strtolower(str_replace(' ','',$order->status)); @endphp
                        <span class="status-pill {{ $statusCls }}">
                            @if($order->status==='Menunggu Verifikasi') Verifikasi
                            @elseif($order->status==='Menunggu Pembayaran') Tagihan
                            @elseif($order->status==='Menunggu Konfirmasi Pembayaran') Konfirmasi
                            @elseif($order->status==='Dikemas') Dikemas
                            @elseif($order->status==='Diproses Penjahit') Penjahit
                            @elseif($order->status==='Diproses Finishing') Finishing
                            @else Dikirim @endif
                        </span>
                    </td>
                    <td>
                        @if($order->status === 'Menunggu Verifikasi')
                            <form action="{{ route('admin.order.verify', $order->id) }}" method="POST" style="display:flex;flex-direction:column;gap:6px;" id="verify-form-{{ $order->id }}">
                                @csrf
                                <div style="display:flex;flex-direction:column;gap:3px;align-items:flex-start;">
                                    <label style="font-size:10px;font-weight:700;color:var(--n500);">Ongkir Cargo:</label>
                                    <input type="number" name="shipping_cost" placeholder="Rp 0..." class="input-full" style="font-size:11px;padding:5px 8px;height:30px;" required min="0">
                                </div>
                                <button type="submit" class="btn btn-sm btn-primary" style="width:100%;justify-content:center;border-radius:var(--r-sm);font-size:11px;padding:5px 10px;">
                                    Kirim Tagihan
                                </button>
                            </form>
                        @elseif($order->status === 'Menunggu Pembayaran')
                            <div style="text-align:center;font-size:11px;color:var(--n500);font-style:italic;">
                                Menunggu Pembayaran
                            </div>
                        @elseif($order->status === 'Menunggu Konfirmasi Pembayaran')
                            <div style="display:flex;flex-direction:column;gap:6px;align-items:center;">
                                @if($order->bukti_transfer)
                                    <a href="{{ asset('uploads/' . $order->bukti_transfer) }}" target="_blank" style="display:inline-flex;align-items:center;gap:4px;font-size:11px;color:var(--p500);font-weight:700;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        Lihat Bukti ({{ strtoupper($order->payment_type ?? 'Lunas') }})
                                    </a>
                                @else
                                    <span style="font-size:10px;color:var(--danger);font-style:italic;">Bukti tdk ada</span>
                                @endif
                                <form action="{{ route('admin.order.confirmPayment', $order->id) }}" method="POST" style="width:100%;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" style="width:100%;justify-content:center;border-radius:var(--r-sm);font-size:11px;padding:5px 10px;background:var(--success);color:#fff;">
                                        Konfirmasi Bayar
                                    </button>
                                </form>
                            </div>
                        @elseif($order->status === 'Dikemas')
                            <form action="{{ route('admin.order.updateStatus', $order->id) }}" method="POST" style="width:100%;">
                                @csrf
                                <input type="hidden" name="status" value="Diproses Penjahit">
                                <button type="submit" class="btn btn-sm btn-secondary" style="width:100%;justify-content:center;border-radius:var(--r-sm);font-size:11px;padding:5px 10px;">
                                    Proses Penjahit
                                </button>
                            </form>
                        @elseif($order->status === 'Diproses Penjahit')
                            <form action="{{ route('admin.order.updateStatus', $order->id) }}" method="POST" style="width:100%;">
                                @csrf
                                <input type="hidden" name="status" value="Diproses Finishing">
                                <button type="submit" class="btn btn-sm btn-secondary" style="width:100%;justify-content:center;border-radius:var(--r-sm);font-size:11px;padding:5px 10px;">
                                    Proses Finishing
                                </button>
                            </form>
                        @elseif($order->status === 'Diproses Finishing')
                            @if($order->payment_status === 'pending_lunas')
                                <div style="display:flex;flex-direction:column;gap:6px;align-items:center;">
                                    @if($order->bukti_transfer_pelunasan)
                                        <a href="{{ asset('uploads/' . $order->bukti_transfer_pelunasan) }}" target="_blank" style="display:inline-flex;align-items:center;gap:4px;font-size:11px;color:var(--p500);font-weight:700;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                            Lihat Pelunasan
                                        </a>
                                    @else
                                        <span style="font-size:10px;color:var(--danger);font-style:italic;">Bukti tdk ada</span>
                                    @endif
                                    <form action="{{ route('admin.order.confirmPayment', $order->id) }}" method="POST" style="width:100%;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" style="width:100%;justify-content:center;border-radius:var(--r-sm);font-size:11px;padding:5px 10px;background:var(--success);color:#fff;">
                                            Konfirmasi Lunas
                                        </button>
                                    </form>
                                </div>
                            @elseif($order->payment_status === 'dp_paid')
                                <div style="text-align:center;font-size:11px;color:var(--warning);font-weight:600;display:flex;flex-direction:column;gap:3px;align-items:center;">
                                    <span style="padding:3px 6px;background:var(--warning-bg);border:1px solid var(--warning);border-radius:4px;">Menunggu Pelunasan</span>
                                </div>
                            @elseif($order->payment_status === 'lunas')
                                <form action="{{ route('admin.order.updateStatus', $order->id) }}" method="POST" style="display:flex;flex-direction:column;gap:6px;" id="fsm-form-{{ $order->id }}">
                                    @csrf
                                    <input type="hidden" name="status" value="Dikirim">
                                    <input type="text" name="resi_number" placeholder="Nomor Resi…" class="input-full" style="font-size:11px;padding:5px 8px;height:30px;" required id="resi-{{ $order->id }}">
                                    <button type="submit" class="btn btn-sm btn-primary" style="width:100%;justify-content:center;border-radius:var(--r-sm);font-size:11px;padding:5px 10px;">
                                        Kirim Pesanan
                                    </button>
                                </form>
                            @endif
                        @else
                            <div style="text-align:center;font-size:12px;color:var(--success);display:flex;flex-direction:column;align-items:center;justify-content:center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <div style="font-weight:700;margin-top:4px;">Selesai</div>
                                @if($order->resi_number)<div style="font-size:10px;color:var(--n400);">{{ $order->resi_number }}</div>@endif
                            </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="padding:80px;text-align:center;">
        <div style="color:var(--n400);margin-bottom:16px;opacity:0.25;display:flex;justify-content:center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
        </div>
        <p style="color:var(--n400);">Belum ada pesanan masuk.</p>
    </div>
    @endif
</div>

@endsection
