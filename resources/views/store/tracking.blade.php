@extends('layouts.app')
@section('title','Tracking Pesanan #'.$order->id.' — ramay.souvenir')
@section('content')

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="{{ route('catalog') }}">Beranda</a>
    <span style="color:var(--n300);">/</span>
    <span style="color:var(--n500);">Pesanan #{{ $order->id }}</span>
</div>

@php
    $stages  = ['Menunggu Verifikasi', 'Menunggu Pembayaran', 'Menunggu Konfirmasi Pembayaran', 'Dikemas', 'Diproses Penjahit', 'Diproses Finishing', 'Dikirim'];
    $curIdx  = array_search($order->status, $stages);
    $pct     = $curIdx > 0 ? ($curIdx / (count($stages)-1)) * 100 : 0;
@endphp

<!-- TRACKING HEADER -->
<div class="tracking-card" id="tracking-main-card">
    <div class="tracking-card-header">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1>Pesanan #{{ $order->id }}</h1>
                <p>Atas nama: <strong style="color:rgba(255,255,255,0.9);">{{ $order->customer_name }}</strong>
                   &nbsp;·&nbsp; {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            @if($order->status === 'Dikirim' && $order->resi_number)
            <div style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.25);color:#fff;padding:10px 18px;border-radius:var(--r-sm);font-weight:700;font-size:13px;display:inline-flex;align-items:center;gap:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                Resi: {{ $order->resi_number }}
            </div>
            @endif
        </div>
    </div>

    <!-- FSM PIPELINE -->
    <div class="tracking-card-body">
        <div class="tracking-pipeline" id="fsm-pipeline">
            <div class="tracking-progress-fill" style="width:calc({{ $pct }}% - 20px);"></div>

            @foreach($stages as $idx => $stage)
            @php
                $cls = ($order->status === $stage) ? 'active' : (($idx < $curIdx) ? 'completed' : '');
            @endphp
            <div class="tracking-step {{ $cls }}" id="step-{{ $idx }}">
                <div class="step-node" style="display:flex;align-items:center;justify-content:center;">
                    @if($idx < $curIdx)
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    @elseif($stage==='Menunggu Verifikasi')
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                    @elseif($stage==='Menunggu Pembayaran')
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    @elseif($stage==='Menunggu Konfirmasi Pembayaran')
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                    @elseif($stage==='Dikemas')
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    @elseif($stage==='Diproses Penjahit')
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="9.8" y1="8.2" x2="21" y2="12.5"></line><line x1="9.8" y1="15.8" x2="21" y2="11.5"></line><line x1="12" y1="12" x2="21" y2="12"></line></svg>
                    @elseif($stage==='Diproses Finishing')
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                    @endif
                </div>
                <div class="step-label">
                    @if($stage==='Menunggu Verifikasi') Verifikasi
                    @elseif($stage==='Menunggu Pembayaran') Tagihan
                    @elseif($stage==='Menunggu Konfirmasi Pembayaran') Konfirmasi
                    @elseif($stage==='Dikemas') Dikemas
                    @elseif($stage==='Diproses Penjahit') Penjahit
                    @elseif($stage==='Diproses Finishing') Finishing
                    @else Dikirim @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- STATUS DESCRIPTION -->
        <div style="background:var(--p50);border:1px solid var(--p200);border-radius:var(--r-md);padding:14px 20px;margin-bottom:24px;">
            <div style="font-weight:700;color:var(--p700);margin-bottom:4px;font-size:14px;">
                @if($order->status==='Menunggu Verifikasi')
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        Menunggu Verifikasi Pesanan
                    </span>
                @elseif($order->status==='Menunggu Pembayaran')
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        Menunggu Pembayaran dari Anda
                    </span>
                @elseif($order->status==='Menunggu Konfirmasi Pembayaran')
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
                        Menunggu Konfirmasi Pembayaran
                    </span>
                @elseif($order->status==='Dikemas')
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        Pesanan Sedang Dikemas
                    </span>
                @elseif($order->status==='Diproses Penjahit')
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"></circle><circle cx="6" cy="18" r="3"></circle><line x1="9.8" y1="8.2" x2="21" y2="12.5"></line><line x1="9.8" y1="15.8" x2="21" y2="11.5"></line><line x1="12" y1="12" x2="21" y2="12"></line></svg>
                        Sedang di Penjahit
                    </span>
                @elseif($order->status==='Diproses Finishing')
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        Quality Control (Finishing)
                    </span>
                @else
                    <span style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        Pesanan Telah Dikirim!
                    </span>
                @endif
            </div>
            <div style="font-size:13px;color:var(--n600);">
                @if($order->status==='Menunggu Verifikasi') Admin kami sedang meninjau detail desain kustom Anda dan menghitung berat/ongkos kirim cargo terbaik.
                @elseif($order->status==='Menunggu Pembayaran') Pesanan telah terverifikasi oleh admin. Silakan lakukan pembayaran tagihan.
                @elseif($order->status==='Menunggu Konfirmasi Pembayaran') Bukti transfer pembayaran awal Anda sedang diverifikasi oleh admin.
                @elseif($order->status==='Dikemas') Admin sedang mempersiapkan bahan dan memverifikasi detail kustomisasi.
                @elseif($order->status==='Diproses Penjahit') Tas Anda sedang dijahit oleh tim penjahit kami.
                @elseif($order->status==='Diproses Finishing') Pengecekan akhir dan pengepakan sebelum dikirim.
                @else Pesanan dalam perjalanan. Resi: <strong>{{ $order->resi_number }}</strong> @endif
            </div>
        </div>

        <!-- PAYMENT CARD PANEL (Opsi B) -->
        @if($order->status === 'Menunggu Verifikasi')
            <div style="background:#FFFDF5;border:1px solid #FDE047;border-radius:var(--r-md);padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
                <div style="color:#CABF45;flex-shrink:0;display:flex;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <div>
                    <h5 style="font-weight:700;color:#854D0E;margin-bottom:2px;font-size:13.5px;">Pesanan Menunggu Verifikasi Tagihan</h5>
                    <p style="font-size:12.5px;color:#713F12;margin:0;">Desain dan kuantitas pesanan Anda sedang ditinjau. Kami akan menghitung biaya pengiriman cargo paling ekonomis untuk Anda segera.</p>
                </div>
            </div>
        @elseif($order->status === 'Menunggu Pembayaran')
            <div style="background:var(--surface);border:1.5px solid var(--p200);border-radius:var(--r-md);padding:20px;margin-bottom:24px;box-shadow:var(--shadow-sm);">
                <h3 style="font-size:15px;font-weight:800;color:var(--n900);margin-bottom:14px;display:flex;align-items:center;gap:8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    Selesaikan Pembayaran Pesanan
                </h3>
                
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-bottom:16px;">
                    <!-- Bank Info -->
                    <div style="background:var(--n50);padding:14px;border-radius:var(--r-sm);border:1px solid var(--border);display:flex;flex-direction:column;gap:2px;">
                        <div style="font-size:10px;font-weight:700;color:var(--n400);text-transform:uppercase;letter-spacing:0.8px;">Transfer Bank Manual</div>
                        <div style="font-weight:800;color:var(--p700);font-size:15px;margin-top:4px;">Bank BRI</div>
                        <div style="display:flex;align-items:center;gap:8px;margin:2px 0;">
                            <span style="font-size:14px;font-weight:700;color:var(--n800);letter-spacing:0.5px;">592501053936534</span>
                            <button type="button" onclick="copyToClipboard('592501053936534', this)" style="background:none;border:none;color:var(--p500);cursor:pointer;padding:2px;display:flex;align-items:center;transition:var(--ease);" title="Salin nomor rekening">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="copy-icon"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                <span style="font-size:10px;font-weight:700;margin-left:3px;display:none;color:var(--success);" class="copied-text">Tersalin!</span>
                            </button>
                        </div>
                        <div style="font-size:11px;color:var(--n500);">a.n. Muhamad Ragil Saputr</div>
                    </div>
                    
                    <!-- Invoice Details -->
                    <div style="display:flex;flex-direction:column;justify-content:center;gap:4px;">
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--n600);">
                            <span>Subtotal Belanja:</span>
                            <strong style="color:var(--n800);">Rp {{ number_format($order->total_price - $order->shipping_cost, 0, ',', '.') }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--n600);">
                            <span>Ongkos Kirim Cargo:</span>
                            <strong style="color:var(--n800);">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:14px;color:var(--n900);font-weight:800;border-top:1px solid var(--border);padding-top:4px;">
                            <span>Total Tagihan:</span>
                            <span style="color:var(--p600);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Upload Form -->
                <form action="{{ route('chat.payment', $order->id) }}" method="POST" enctype="multipart/form-data" style="border-top:1px solid var(--border);padding-top:14px;margin:0;">
                    @csrf
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:14px;">
                        <div>
                            <label style="display:block;font-size:11px;font-weight:700;color:var(--n600);margin-bottom:4px;">Pilih Jenis Pembayaran</label>
                            <select name="payment_type" style="width:100%;padding:9px;border-radius:var(--r-sm);border:1.5px solid var(--border);background:#fff;font-family:var(--font);font-size:12.5px;" required>
                                <option value="dp">Bayar Uang Muka (DP 50% - Rp {{ number_format($order->total_price / 2, 0, ',', '.') }})</option>
                                <option value="full" selected>Bayar Lunas (100% - Rp {{ number_format($order->total_price, 0, ',', '.') }})</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-size:11px;font-weight:700;color:var(--n600);margin-bottom:4px;">Unggah Bukti Transfer</label>
                            <input type="file" name="bukti_transfer" accept="image/*" style="font-size:12.5px;padding-top:5px;width:100%;" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:10px 14px;border-radius:var(--r-sm);font-weight:700;font-size:13px;">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>
        @elseif($order->status === 'Menunggu Konfirmasi Pembayaran')
            <div style="background:#EEF2FF;border:1px solid #C7D2FE;border-radius:var(--r-md);padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
                <div style="color:var(--p500);flex-shrink:0;display:flex;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div>
                    <h5 style="font-weight:700;color:#3730A3;margin-bottom:2px;font-size:13.5px;">Menunggu Konfirmasi Bukti Pembayaran</h5>
                    <p style="font-size:12.5px;color:#312E81;margin:0;">Bukti transfer Anda telah dikirim dan sedang diverifikasi oleh admin. Kami akan segera memulai proses pengerjaan tas setelah bukti pembayaran valid.</p>
                </div>
            </div>
        @elseif($order->status === 'Diproses Finishing' && $order->payment_status === 'dp_paid')
            <div style="background:var(--surface);border:1.5px solid var(--p200);border-radius:var(--r-md);padding:20px;margin-bottom:24px;box-shadow:var(--shadow-sm);">
                <h3 style="font-size:15px;font-weight:800;color:var(--n900);margin-bottom:14px;display:flex;align-items:center;gap:8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    Pelunasan Pembayaran Pesanan (Sisa 50%)
                </h3>
                
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;margin-bottom:16px;">
                    <!-- Bank Info -->
                    <div style="background:var(--n50);padding:14px;border-radius:var(--r-sm);border:1px solid var(--border);display:flex;flex-direction:column;gap:2px;">
                        <div style="font-size:10px;font-weight:700;color:var(--n400);text-transform:uppercase;letter-spacing:0.8px;">Transfer Bank Manual</div>
                        <div style="font-weight:800;color:var(--p700);font-size:15px;margin-top:4px;">Bank BRI</div>
                        <div style="display:flex;align-items:center;gap:8px;margin:2px 0;">
                            <span style="font-size:14px;font-weight:700;color:var(--n800);letter-spacing:0.5px;">592501053936534</span>
                            <button type="button" onclick="copyToClipboard('592501053936534', this)" style="background:none;border:none;color:var(--p500);cursor:pointer;padding:2px;display:flex;align-items:center;transition:var(--ease);" title="Salin nomor rekening">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="copy-icon"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                <span style="font-size:10px;font-weight:700;margin-left:3px;display:none;color:var(--success);" class="copied-text">Tersalin!</span>
                            </button>
                        </div>
                        <div style="font-size:11px;color:var(--n500);">a.n. Muhamad Ragil Saputr</div>
                    </div>
                    
                    <!-- Invoice Details -->
                    <div style="display:flex;flex-direction:column;justify-content:center;gap:4px;">
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--n600);">
                            <span>Total Invoice:</span>
                            <strong style="color:var(--n800);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:12.5px;color:var(--n600);">
                            <span>Sudah Dibayar (DP 50%):</span>
                            <strong style="color:var(--success);">Rp {{ number_format($order->total_price / 2, 0, ',', '.') }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:14px;color:var(--n900);font-weight:800;border-top:1px solid var(--border);padding-top:4px;">
                            <span>Sisa Tagihan Pelunasan:</span>
                            <span style="color:var(--danger);">Rp {{ number_format($order->total_price / 2, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Pelunasan Form -->
                <form action="{{ route('chat.payment', $order->id) }}" method="POST" enctype="multipart/form-data" style="border-top:1px solid var(--border);padding-top:14px;margin:0;">
                    @csrf
                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:11px;font-weight:700;color:var(--n600);margin-bottom:4px;">Unggah Bukti Transfer Pelunasan</label>
                        <input type="file" name="bukti_transfer" accept="image/*" style="font-size:12.5px;padding-top:5px;width:100%;" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;padding:10px 14px;border-radius:var(--r-sm);font-weight:700;font-size:13px;">
                        Kirim Bukti Pelunasan
                    </button>
                </form>
            </div>
        @elseif($order->status === 'Diproses Finishing' && $order->payment_status === 'pending_lunas')
            <div style="background:#EEF2FF;border:1px solid #C7D2FE;border-radius:var(--r-md);padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
                <div style="color:var(--p500);flex-shrink:0;display:flex;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div>
                    <h5 style="font-weight:700;color:#3730A3;margin-bottom:2px;font-size:13.5px;">Menunggu Konfirmasi Pelunasan</h5>
                    <p style="font-size:12.5px;color:#312E81;margin:0;">Bukti transfer pelunasan Anda (50% sisa) telah diunggah dan sedang diperiksa oleh admin. Pesanan Anda akan segera dikirim setelah pelunasan dikonfirmasi.</p>
                </div>
            </div>
        @endif

        <!-- DETAIL ITEMS + CHAT -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:16px;" id="tracking-content-grid">

            <!-- DETAIL ITEMS -->
            <div style="background:var(--n50);border-radius:var(--r-md);padding:20px;border:1px solid var(--border);">
                <div style="font-weight:700;font-size:14px;color:var(--n900);margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid var(--border);">
                    Rincian Produk
                </div>
                @foreach($order->orderItems as $item)
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border-subtle);font-size:13px;">
                    <div>
                        <div style="font-weight:600;">{{ $item->product->name }}</div>
                        <div style="color:var(--n400);font-size:12px;">× {{ $item->quantity }}</div>
                    </div>
                    <strong style="color:var(--p600);">Rp {{ number_format($item->price*$item->quantity,0,',','.') }}</strong>
                </div>
                @endforeach

                @if($order->custom_name || $order->bag_color || $order->variation || $order->notes || $order->design_reference)
                <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border);">
                    <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:var(--n400);margin-bottom:8px;">Kustomisasi</div>
                    <table style="width:100%;font-size:13px;border-collapse:collapse;">
                        @if($order->custom_name)<tr><td style="color:var(--n400);padding:3px 0;width:80px;font-size:12px;">Sablon</td><td><strong>{{ $order->custom_name }}</strong></td></tr>@endif
                        @if($order->bag_color)<tr><td style="color:var(--n400);padding:3px 0;font-size:12px;">Warna</td><td>{{ $order->bag_color }}</td></tr>@endif
                        @if($order->variation)<tr><td style="color:var(--n400);padding:3px 0;font-size:12px;">Variasi</td><td><strong>{{ $order->variation }}</strong></td></tr>@endif
                        @if($order->design_reference)<tr><td style="color:var(--n400);padding:3px 0;font-size:12px;">Desain</td><td><a href="{{ asset($order->design_reference) }}" target="_blank" style="color:var(--p500);font-weight:600;">Lihat File ↗</a></td></tr>@endif
                        @if($order->notes)<tr><td style="color:var(--n400);padding:3px 0;font-size:12px;vertical-align:top;">Catatan</td><td style="font-style:italic;color:var(--n600);">"{{ $order->notes }}"</td></tr>@endif
                    </table>
                </div>
                @endif

                <div style="display:flex;justify-content:space-between;margin-top:16px;padding-top:14px;border-top:1.5px solid var(--border);font-weight:800;font-size:16px;color:var(--p600);">
                    <span>Total Bayar</span>
                    <span>Rp {{ number_format($order->total_price,0,',','.') }}</span>
                </div>
            </div>

            <!-- LIVE CHAT PANEL -->
            <div class="chat-container" id="customer-chat-panel">
                <div class="chat-topbar">
                    <div class="chat-topbar-avatar" style="display:flex;align-items:center;justify-content:center;color:var(--white);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </div>
                    <div>
                        <div class="chat-topbar-name">Chat dengan Admin</div>
                        <div class="chat-topbar-sub">ramay.souvenir · Respons cepat</div>
                    </div>
                    <span class="chat-topbar-badge">{{ $order->status }}</span>
                </div>

                <div class="chat-messages" id="chat-messages-box">
                    @forelse($order->messages as $msg)
                        @if($msg->sender === 'customer')
                            <div class="chat-msg-wrap right">
                                <div>
                                    <div class="chat-bubble-right">
                                        <div class="chat-sender-name">Anda</div>
                                        {{ $msg->message }}
                                        <span class="chat-time">{{ $msg->created_at->format('H:i') }}</span>
                                    </div>
                                </div>
                                <div class="chat-avatar-sm">{{ substr($order->customer_name,0,1) }}</div>
                            </div>
                        @elseif($msg->sender === 'admin')
                            <div class="chat-msg-wrap">
                                <div class="chat-avatar-sm">R</div>
                                <div class="chat-bubble-left">
                                    <div class="chat-sender-name">Admin Ramay</div>
                                    {{ $msg->message }}
                                    <span class="chat-time">{{ $msg->created_at->format('H:i') }}</span>
                                </div>
                            </div>
                        @else
                            <div style="display:flex;justify-content:center;">
                                <div class="chat-bubble-system" style="display:flex;align-items:center;gap:6px;justify-content:center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);flex-shrink:0;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                    <span>{{ $msg->message }}</span>
                                    <span class="chat-time" style="display:block;text-align:center;">{{ $msg->created_at->format('H:i') }}</span>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:var(--n400);gap:10px;">
                            <span style="color:var(--n400);opacity:0.25;display:flex;align-items:center;justify-content:center;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            </span>
                            <p style="font-size:13px;">Belum ada pesan. Mulai percakapan!</p>
                        </div>
                    @endforelse
                </div>

                <form action="{{ route('chat.send',$order->id) }}" method="POST" class="chat-inputbar" id="chat-send-form">
                    @csrf
                    <input type="text" name="message" placeholder="Tulis pesan ke admin…" required autocomplete="off" id="chat-input-field">
                    <button type="submit" class="chat-send-btn" id="chat-send-btn" style="display:flex;align-items:center;justify-content:center;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="transform: rotate(45deg); margin-right: 2px; margin-top: -2px;"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function(){
        const box = document.getElementById("chat-messages-box");
        if(box) box.scrollTop = box.scrollHeight;

        // Polling pesan chat setiap 3 detik agar realtime
        const orderId = "{{ $order->id }}";
        let messageCount = parseInt("{{ $order->messages->count() }}");

        setInterval(function() {
            fetch(`/tracking/${orderId}/messages`)
                .then(response => response.json())
                .then(messages => {
                    if (messages.length > messageCount) {
                        messageCount = messages.length;
                        
                        // Kosongkan dan render ulang pesan
                        box.innerHTML = '';
                        messages.forEach(msg => {
                            let msgHtml = '';
                            if (msg.sender === 'customer') {
                                msgHtml = `
                                    <div class="chat-msg-wrap right">
                                        <div>
                                            <div class="chat-bubble-right">
                                                <div class="chat-sender-name">Anda</div>
                                                ${escapeHtml(msg.message)}
                                                <span class="chat-time">${formatTime(msg.created_at)}</span>
                                            </div>
                                        </div>
                                        <div class="chat-avatar-sm">${escapeHtml(msg.sender.substring(0, 1).toUpperCase())}</div>
                                    </div>
                                `;
                            } else if (msg.sender === 'admin') {
                                msgHtml = `
                                    <div class="chat-msg-wrap">
                                        <div class="chat-avatar-sm">R</div>
                                        <div class="chat-bubble-left">
                                            <div class="chat-sender-name">Admin Ramay</div>
                                            ${escapeHtml(msg.message)}
                                            <span class="chat-time">${formatTime(msg.created_at)}</span>
                                        </div>
                                    </div>
                                `;
                            } else {
                                msgHtml = `
                                    <div style="display:flex;justify-content:center;">
                                        <div class="chat-bubble-system" style="display:flex;align-items:center;gap:6px;justify-content:center;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p500);flex-shrink:0;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                            <span>${escapeHtml(msg.message)}</span>
                                            <span class="chat-time" style="display:block;text-align:center;">${formatTime(msg.created_at)}</span>
                                        </div>
                                    </div>
                                `;
                            }
                            box.insertAdjacentHTML('beforeend', msgHtml);
                        });
                        box.scrollTop = box.scrollHeight;
                    }
                })
                .catch(err => console.error('Error polling messages:', err));
        }, 3000);

        function formatTime(dateTimeStr) {
            const date = new Date(dateTimeStr);
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            return `${hours}:${minutes}`;
        }

        function escapeHtml(text) {
            if (!text) return '';
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }
        window.copyToClipboard = function(text, btnElement) {
            navigator.clipboard.writeText(text).then(() => {
                const copiedText = btnElement.querySelector('.copied-text');
                const copyIcon = btnElement.querySelector('.copy-icon');
                if (copiedText && copyIcon) {
                    copyIcon.style.display = 'none';
                    copiedText.style.display = 'inline';
                    setTimeout(() => {
                        copiedText.style.display = 'none';
                        copyIcon.style.display = 'inline';
                    }, 2000);
                }
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        };
    });
</script>
@endsection
