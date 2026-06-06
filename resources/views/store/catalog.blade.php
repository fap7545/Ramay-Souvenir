@extends('layouts.app')
@section('title','ramay.souvenir — Official Brand Store')
@section('content')

<!-- 1. HERO BANNER REDESIGN -->
<div class="banner-hero" id="hero-banner">
    <div class="banner-content">
        <span class="banner-tag">✦ Premium Handmade Craftsmanship</span>
        <h1 class="banner-title">Tas Anak &amp; Souvenir<br><span class="banner-title-highlight">Custom Berkualitas Tinggi</span></h1>
        <p class="banner-subtitle">
            Hadirkan kebahagiaan di momen spesial buah hati Anda. Customisasi penuh nama, warna, dan karakter favorit dengan jaminan kualitas jahitan berkelas butik.
        </p>
        <div class="banner-actions">
            <a href="#product-section" class="btn-hero-primary">Jelajahi Koleksi</a>
            <a href="https://wa.me/6281392340437" target="_blank" class="btn-hero-secondary">Diskusi Custom (WA)</a>
        </div>
    </div>
    <div class="banner-hero-image-wrap">
        <img src="{{ asset('uploads/hero-child.png') }}" alt="Anak menggendong tas custom" class="banner-hero-img">
    </div>
</div>

<!-- 2. BRAND VALUES SECTION (Value Proposition) -->
<div class="brand-values-section" id="values-section">
    <h2 class="brand-section-title">Kenapa Memilih ramay.souvenir?</h2>
    <p class="brand-section-subtitle">Komitmen kami untuk memberikan kualitas terbaik di setiap detail jahitan tas Anda.</p>
    
    <div class="values-grid">
        <!-- Value 1 -->
        <div class="value-card">
            <div class="value-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 14.7255 3.09032 17.1962 4.85857 19C5.04771 19.1916 5.28292 19.3144 5.54101 19.3404L5.58043 19.3435C5.83445 19.3517 6.07925 19.4624 6.25732 19.6481L7.5 20.9438C7.89053 21.3508 8.42358 21.5721 8.97864 21.5721H12Z"/><circle cx="7.5" cy="10.5" r="1" fill="currentColor"/><circle cx="11.5" cy="7.5" r="1" fill="currentColor"/><circle cx="16.5" cy="9.5" r="1" fill="currentColor"/><circle cx="15.5" cy="14.5" r="1" fill="currentColor"/></svg>
            </div>
            <h3 class="value-title">Customisasi Penuh</h3>
            <p class="value-desc">Admin, warna tas, pilihan variasi ukuran, hingga sablon nama bisa disesuaikan dengan keinginan Anda.</p>
        </div>
        <!-- Value 2 -->
        <div class="value-card">
            <div class="value-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/><path d="M8 12H16"/><path d="M12 12V16"/><path d="M4 11H20"/></svg>
            </div>
            <h3 class="value-title">Bahan Premium Awet</h3>
            <p class="value-desc">Menggunakan bahan Kain Polyester / D600 dan Print Mitasi. Tahan cipratan air, tebal, dan ramah anak.</p>
        </div>
        <!-- Value 3 -->
        <div class="value-card">
            <div class="value-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="9.8" y1="8.2" x2="20" y2="17"/><line x1="9.8" y1="15.8" x2="20" y2="7"/></svg>
            </div>
            <h3 class="value-title">Jahitan Kuat &amp; Rapi</h3>
            <p class="value-desc">Proses pengerjaan ditangani oleh penjahit profesional lokal dengan teknik jahitan ganda (double-stitch).</p>
        </div>
    </div>
</div>

<!-- 3. PRODUCT CATALOG SECTION -->
<div id="product-section" style="scroll-margin-top:90px; margin-top:60px;">
    <h2 class="brand-section-title">Katalog Koleksi Kami</h2>
    <p class="brand-section-subtitle">Pilih produk dasar di bawah ini untuk memulai kustomisasi pesanan Anda.</p>

    <!-- Categories Tabs Selector -->
    <div class="catalog-categories-tabs" style="display:flex;justify-content:center;gap:12px;margin-bottom:30px;flex-wrap:wrap;">
        <a href="{{ route('catalog') }}#product-section" class="sort-btn {{ !request('category') ? 'active' : '' }}" style="padding:10px 24px;border-radius:var(--r-full);font-size:13.5px;font-weight:600;line-height:1.2;">Semua Produk</a>
        <a href="{{ route('catalog', ['category' => 'Tas Anak']) }}#product-section" class="sort-btn {{ request('category') === 'Tas Anak' ? 'active' : '' }}" style="padding:10px 24px;border-radius:var(--r-full);font-size:13.5px;font-weight:600;line-height:1.2;">Tas Anak</a>
        <a href="{{ route('catalog', ['category' => 'Tas Custom Souvenir']) }}#product-section" class="sort-btn {{ request('category') === 'Tas Custom Souvenir' ? 'active' : '' }}" style="padding:10px 24px;border-radius:var(--r-full);font-size:13.5px;font-weight:600;line-height:1.2;">Souvenir Custom</a>
    </div>

    <!-- Filter & Sort Inline Bar -->
    <form action="{{ route('catalog') }}#product-section" method="GET" id="filter-form">
        <input type="hidden" name="category" value="{{ request('category') }}">
        <div class="filter-row" style="background:var(--surface); border-radius:var(--r-lg); border:1px solid var(--border); padding:16px 20px; display:flex; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
            <span class="filter-row-label">Urutan Tampilan:</span>
            <a href="{{ route('catalog',['category'=>request('category'),'q'=>request('q'),'sort'=>'latest']) }}#product-section"
               class="sort-btn {{ request('sort','latest')==='latest' ? 'active' : '' }}">Terbaru</a>
            <a href="{{ route('catalog',['category'=>request('category'),'q'=>request('q'),'sort'=>'price_asc']) }}#product-section"
               class="sort-btn {{ request('sort')==='price_asc' ? 'active' : '' }}">Harga Terendah</a>
            <a href="{{ route('catalog',['category'=>request('category'),'q'=>request('q'),'sort'=>'price_desc']) }}#product-section"
               class="sort-btn {{ request('sort')==='price_desc' ? 'active' : '' }}">Harga Tertinggi</a>

            <div style="margin-left:auto;" class="search-bar-inline">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari koleksi kami..." id="inline-search" autocomplete="off">
                <button type="submit" style="display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </button>
            </div>
        </div>
    </form>

    @if($products->count() > 0)
        <div class="product-grid" id="product-list">
            @foreach($products as $product)
                <a href="{{ route('product.show',$product->id) }}" class="product-card" id="product-card-{{ $product->id }}">
                    <div class="product-img-wrap" style="overflow:hidden; aspect-ratio:1; background:var(--p50); display:flex; align-items:center; justify-content:center;">
                        {{-- Stock Badge --}}
                        @if($product->isPreorder())
                            <span class="product-badge" style="background:var(--p500);color:#fff;">Pre-Order</span>
                        @elseif($product->stock <= 0)
                            <span class="product-badge" style="background:var(--danger);color:#fff;">Habis</span>
                        @else
                            <span class="product-badge" style="background:var(--success);color:#fff;">Ready</span>
                        @endif
                        
                        @if($product->image_url && file_exists(public_path('uploads/' . $product->image_url)))
                            <img src="{{ asset('uploads/' . $product->image_url) }}" alt="{{ $product->name }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s ease;">
                        @else
                            @if($product->category==='Tas Custom Souvenir')
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><polyline points="22 7 12 2.5 2 7 2 17 12 21.5 22 17 22 7"/><polyline points="2 7 12 11.5 22 7"/><line x1="12" y1="21.5" x2="12" y2="11.5"/></svg>
                            @elseif($product->id==6)
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
                            @elseif($product->id==7)
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--p300);"><path d="M4 20V10C4 7.79086 5.79086 6 8 6H16C18.2091 6 20 7.79086 20 10V20C20 21.1046 19.1046 22 18 22H6C4.89543 22 4 21.1046 4 20Z"/><path d="M9 6V4C9 2.89543 9.89543 2 11 2H13C14.1046 2 15 2.89543 15 4V6"/></svg>
                            @endif
                        @endif
                    </div>
                    <div class="product-card-body" style="padding:16px;">
                        <div class="product-name" style="font-weight:600;font-size:14px;color:var(--n900);line-height:1.4;margin-bottom:8px;">{{ $product->name }}</div>
                        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:auto;">
                            <span class="product-price" style="font-size:15px;font-weight:800;color:var(--p600);">Rp {{ number_format($product->price,0,',','.') }}</span>
                            <span style="font-size:10px;font-weight:700;padding:2px 8px;border-radius:var(--r-full);
                                background:{{ $product->stockBgColor() }};color:{{ $product->stockTextColor() }};">
                                {{ $product->stockLabel() }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div style="background:var(--surface);border-radius:var(--r-xl);padding:80px 40px;text-align:center;border:1px solid var(--border);" id="no-products">
            <div style="margin-bottom:16px;opacity:0.4;display:flex;justify-content:center;color:var(--n500);">
                <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <h3 style="color:var(--n700);margin-bottom:8px;font-size:18px;">Koleksi Tidak Ditemukan</h3>
            <p style="color:var(--n400);font-size:14px;margin-bottom:24px;">Silakan cari dengan kata kunci lain atau bersihkan filter.</p>
            <a href="{{ route('catalog') }}#product-section" class="btn btn-primary" style="border-radius:var(--r-md);">Lihat Semua Produk</a>
        </div>
    @endif
</div>

<!-- 4. CARA PEMESANAN (Workflow) -->
<div class="workflow-section" id="workflow-section">
    <h2 class="brand-section-title">Langkah Pemesanan Kustom</h2>
    <p class="brand-section-subtitle">Bagaimana kami mewujudkan tas impian buah hati Anda langkah demi langkah.</p>
    
    <div class="workflow-grid">
        <!-- Step 1 -->
        <div class="workflow-card">
            <div class="workflow-num">1</div>
            <div class="workflow-icon" style="display:flex;align-items:center;justify-content:center;height:40px;color:var(--p500);margin-bottom:12px;margin-top:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </div>
            <h4 class="workflow-title">Pilih Produk Dasar</h4>
            <p class="workflow-desc">Pilih tas sekolah ready stock atau kategori souvenir custom preorder.</p>
        </div>
        <!-- Step 2 -->
        <div class="workflow-card">
            <div class="workflow-num">2</div>
            <div class="workflow-icon" style="display:flex;align-items:center;justify-content:center;height:40px;color:var(--p500);margin-bottom:12px;margin-top:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
            </div>
            <h4 class="workflow-title">Isi Detail Kustom</h4>
            <p class="workflow-desc">Masukkan nama anak, warna kain, variasi, dan file contoh desain jika ada.</p>
        </div>
        <!-- Step 3 -->
        <div class="workflow-card">
            <div class="workflow-num">3</div>
            <div class="workflow-icon" style="display:flex;align-items:center;justify-content:center;height:40px;color:var(--p500);margin-bottom:12px;margin-top:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="9.8" y1="8.2" x2="20" y2="17"/><line x1="9.8" y1="15.8" x2="20" y2="7"/></svg>
            </div>
            <h4 class="workflow-title">Proses Produksi</h4>
            <p class="workflow-desc">Tim penjahit kami mulai mengerjakan pesanan Anda. Anda bisa memantau via pelacakan status.</p>
        </div>
        <!-- Step 4 -->
        <div class="workflow-card">
            <div class="workflow-num">4</div>
            <div class="workflow-icon" style="display:flex;align-items:center;justify-content:center;height:40px;color:var(--p500);margin-bottom:12px;margin-top:6px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><polygon points="12 22.08 12 12 3 6.92 3 17.08 12 22.08"/><polygon points="12 22.08 12 12 21 6.92 21 17.08 12 22.08"/><polygon points="12 12 3 6.92 12 1.84 21 6.92 12 12"/></svg>
            </div>
            <h4 class="workflow-title">Pengiriman &amp; Selesai</h4>
            <p class="workflow-desc">Produk selesai difinishing, dipacking premium, dan langsung dikirim ke alamat Anda.</p>
        </div>
    </div>
</div>

<!-- 5. TENTANG KAMI SECTION (Storytelling) -->
<div class="brand-story-section" id="about-section" style="scroll-margin-top:90px;">
    <div class="story-layout">
        <div class="story-content">
            <span class="story-tag">✦ Our Craftsmanship Story</span>
            <h2 class="story-title">Dibuat Dengan Cinta di Kudus</h2>
            <p class="story-text">
                ramay.souvenir didirikan dari kecintaan kami terhadap produk lokal berkualitas tinggi untuk anak-anak. Kami mengerti bahwa setiap tas yang dibawa anak ke sekolah membawa keceriaan dan harapan baru. 
            </p>
            <p class="story-text">
                Oleh karena itu, kami menolak metode produksi massal yang mengorbankan kerapian. Setiap produk di ramay.souvenir dijahit manual secara personal, melewati proses quality control ketat, dan menggunakan material terbaik demi kenyamanan serta daya tahan jangka panjang.
            </p>
            
            <div class="story-stats">
                <div class="stat-item">
                    <h4>100%</h4>
                    <p>Produk Lokal</p>
                </div>
                <div class="stat-item">
                    <h4>50JT+</h4>
                    <p>Tas Terkirim</p>
                </div>
                <div class="stat-item">
                    <h4>Kudus</h4>
                    <p>Workshop Pusat</p>
                </div>
            </div>
        </div>
        <div class="story-image-wrap" style="background:#ffffff;padding:12px;">
            <img src="{{ asset('uploads/hero-child.png') }}" alt="Tentang ramay.souvenir" style="width:100%;height:100%;object-fit:contain;">
        </div>
    </div>
</div>

<!-- 6. FAQ SECTION (Accordion) -->
<div class="faq-section" id="faq-section">
    <h2 class="brand-section-title">Pertanyaan Sering Diajukan</h2>
    <p class="brand-section-subtitle">Temukan jawaban cepat seputar pemesanan kustom di ramay.souvenir.</p>
    
    <div class="faq-list">
        <!-- FAQ 1 -->
        <div class="faq-item">
            <button class="faq-question">
                <span>Apakah ada minimal pemesanan?</span>
                <span class="faq-icon-indicator" style="display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Untuk produk kategori **Tas Anak (Ready Stock)**, Anda dapat membeli mulai dari **1 pcs**. Untuk kategori **Tas Custom Souvenir (Pre-Order)**, minimal pemesanan rata-rata adalah **20 pcs** karena harus melalui proses pembuatan pola custom dan sablon.
                </div>
            </div>
        </div>
        
        <!-- FAQ 2 -->
        <div class="faq-item">
            <button class="faq-question">
                <span>Berapa lama pengerjaan produk Pre-Order?</span>
                <span class="faq-icon-indicator" style="display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Waktu produksi berkisar antara **7 hingga 14 hari kerja**, tergantung jumlah pesanan dan antrean di workshop kami. Kami selalu memberikan update status pelacakan secara transparan yang bisa Anda cek di menu pelacakan pesanan.
                </div>
            </div>
        </div>

        <!-- FAQ 3 -->
        <div class="faq-item">
            <button class="faq-question">
                <span>Bagaimana cara memasukkan nama atau gambar kustom saya?</span>
                <span class="faq-icon-indicator" style="display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Pada halaman detail produk, Anda akan menemukan form customisasi. Anda dapat mengetikkan nama anak, memilih warna tas, memilih variasi ukuran, menulis catatan detail, dan mengunggah gambar referensi desain langsung sebelum mengeklik tombol *Tambah Keranjang*.
                </div>
            </div>
        </div>

        <!-- FAQ 4 -->
        <div class="faq-item">
            <button class="faq-question">
                <span>Apakah saya bisa berkonsultasi mengenai desain terlebih dahulu?</span>
                <span class="faq-icon-indicator" style="display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </span>
            </button>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    Tentu saja! Kami sangat menyarankan konsultasi desain untuk pemesanan souvenir skala besar. Anda dapat mengeklik tombol WhatsApp di bagian bawah halaman ini untuk langsung terhubung dengan tim customer service kami.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 7. CONTACT SECTION (Hubungi Kami) -->
<div class="contact-section" id="contact-section" style="scroll-margin-top:90px;">
    <h2 class="brand-section-title">Hubungi Customer Service Kami</h2>
    <p class="brand-section-subtitle">Kami siap membantu menjawab kebutuhan souvenir dan tas custom Anda.</p>
    
    <div class="contact-grid">
        <!-- Info Column -->
        <div class="contact-info">
            <div class="contact-item">
                <div class="contact-item-icon" style="color:var(--p500);display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div class="contact-item-text">
                    <h5>Lokasi Workshop &amp; Toko</h5>
                    <p>Ds. Sidorekso Rt 05 Rw 03 Kec. Kaliwungu, Kabupaten Kudus, Jawa Tengah</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-item-icon" style="color:var(--p500);display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="contact-item-text">
                    <h5>Jam Operasional</h5>
                    <p>Senin – Sabtu: 08.00 - 17.00 WIB<br>Minggu: Libur (Pemesanan tetap diterima online)</p>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-item-icon" style="color:var(--p500);display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                </div>
                <div class="contact-item-text">
                    <h5>WhatsApp Direct</h5>
                    <p>0813-9234-0437 (Fast Response konsultasi desain &amp; harga grosir)</p>
                </div>
            </div>
            
            <a href="https://wa.me/6281392340437" target="_blank" class="btn btn-primary" style="display:flex;align-items:center;justify-content:center;gap:8px;border-radius:var(--r-md); padding:14px; margin-top:10px; width:100%; text-align:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                Hubungi WhatsApp CS Kami
            </a>
        </div>
        
        <!-- Map Column -->
        <div class="contact-map-placeholder" style="display:flex;flex-direction:column;">
            <div class="map-icon" style="color:var(--p500);margin-bottom:12px;display:flex;align-items:center;justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
            </div>
            <h4 style="font-weight:700; color:var(--n800); margin-bottom:4px;">Peta Lokasi Workshop</h4>
            <p style="font-size:12px; color:var(--n500); line-height:1.6; margin-bottom:14px;">Kec. Kaliwungu, Kabupaten Kudus, Jawa Tengah</p>
            <div style="background:var(--border-subtle); border-radius:var(--r-md); width:100%; height:220px; overflow:hidden; border:1px solid var(--border);">
                <iframe src="https://maps.google.com/maps?q=-6.770219377137299,110.77297252121701&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <a href="https://www.google.com/maps/search/?api=1&query=-6.770219377137299,110.77297252121701" target="_blank" style="margin-top:10px;text-align:center;font-size:12px;padding:8px 12px;border-radius:var(--r-sm);display:inline-flex;align-items:center;justify-content:center;gap:6px;background:var(--surface);color:var(--p600);border:1px solid var(--p200);font-weight:600;text-decoration:none;transition:var(--ease);">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Buka di Google Maps
            </a>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
// FAQ Accordion Toggle Logic
document.querySelectorAll('.faq-question').forEach(button => {
    button.addEventListener('click', () => {
        const item = button.parentElement;
        const isActive = item.classList.contains('active');
        
        // Close all first
        document.querySelectorAll('.faq-item').forEach(el => {
            el.classList.remove('active');
            el.querySelector('.faq-answer').style.maxHeight = null;
        });
        
        // If not active, expand it
        if (!isActive) {
            item.classList.add('active');
            const answer = item.querySelector('.faq-answer');
            answer.style.maxHeight = answer.scrollHeight + 'px';
        }
    });
});
</script>
@endsection
