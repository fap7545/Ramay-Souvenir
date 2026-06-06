<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ramay.souvenir')</title>
    <meta name="description" content="Toko tas anak dan souvenir kustom premium untuk ulang tahun, aqiqah, pernikahan, dan korporasi.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<header class="site-header" id="main-header">
    <div class="header-top" style="justify-content:space-between;height:70px;">
        <!-- LOGO -->
        <a href="{{ route('catalog') }}" class="site-logo" id="brand-logo">
            <div class="site-logo-mark" style="width:38px;height:38px;background:var(--p500);border-radius:var(--r-md);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;font-weight:800;">R</div>
            <div>
                ramay<span style="color:var(--p500);font-weight:700;">.souvenir</span>
                <small style="color:var(--n500);font-weight:600;font-size:9px;letter-spacing:0.5px;text-transform:uppercase;display:block;margin-top:-2px;">Official Store</small>
            </div>
        </a>

        <!-- CENTER NAVIGATION (Official Store Style) -->
        <nav class="header-center-nav" style="display:flex;align-items:center;gap:28px;">
            <a href="{{ route('catalog') }}" class="nav-link-item" style="font-weight:600;font-size:13.5px;color:var(--n700);transition:var(--ease);">Beranda</a>
            <a href="{{ route('catalog') }}#product-section" class="nav-link-item" style="font-weight:600;font-size:13.5px;color:var(--n700);transition:var(--ease);">Katalog Produk</a>
            <a href="{{ route('catalog') }}#about-section" class="nav-link-item" style="font-weight:600;font-size:13.5px;color:var(--n700);transition:var(--ease);">Tentang Kami</a>
            <a href="{{ route('catalog') }}#contact-section" class="nav-link-item" style="font-weight:600;font-size:13.5px;color:var(--n700);transition:var(--ease);">Hubungi Kami</a>
        </nav>

        <!-- HEADER ACTIONS -->
        <div class="header-actions" style="display:flex;align-items:center;gap:16px;">
            <!-- KERANJANG -->
            <a href="{{ route('cart') }}" class="header-icon-btn" id="nav-cart" style="flex-direction:row;gap:8px;padding:8px 12px;border-radius:var(--r-md);font-size:16px;align-items:center;">
                <div style="position:relative;display:flex;align-items:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                    </svg>
                    @if(session()->has('cart') && count(session('cart')) > 0)
                        <span class="cart-badge" style="top:-8px;right:-10px;line-height:12px;height:14px;min-width:14px;font-size:8px;">{{ count(session('cart')) }}</span>
                    @endif
                </div>
                <span style="font-size:12px;font-weight:600;">Keranjang</span>
            </a>

            <!-- USER MENU -->
            @auth
                <div class="user-dropdown" id="user-dropdown">
                    <div class="user-dropdown-trigger" style="border-radius:var(--r-md);padding:8px 12px;">
                        <div class="user-avatar" style="width:20px;height:20px;font-size:10px;">{{ substr(Auth::user()->name, 0, 1) }}</div>
                        <span style="font-size:12px;">{{ Str::limit(Auth::user()->name, 10) }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" viewBox="0 0 16 16" style="opacity:0.5;">
                            <path d="M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
                        </svg>
                    </div>
                    <div class="user-dropdown-menu">
                        <div class="dropdown-header">
                            <div class="dropdown-name">{{ Auth::user()->name }}</div>
                            <div class="dropdown-role">
                                {{ Auth::user()->isAdmin() ? 'Penjual' : 'Customer' }}
                            </div>
                        </div>

                        @if(!Auth::user()->isAdmin())
                            <a href="{{ route('customer.chats') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M2.678 11.894a1 1 0 0 1 .287.801 10.97 10.97 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8.06 8.06 0 0 0 8 14c3.996 0 7-2.807 7-6 0-3.192-3.004-6-7-6S1 4.808 1 8c0 1.468.617 2.83 1.678 3.894zm-.493 3.905a21.682 21.682 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a9.68 9.68 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105z"/></svg>
                                Pesanan &amp; Chat Saya
                            </a>
                        @endif

                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M4 11H2v3h2v-3zm5-4H7v7h2V7zm5-5v12h-2V2h2zm-2-1a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1h-2zM6 7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7zm-5 4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1v-3z"/></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('admin.chats') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M2.678 11.894a1 1 0 0 1 .287.801 10.97 10.97 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8.06 8.06 0 0 0 8 14c3.996 0 7-2.807 7-6 0-3.192-3.004-6-7-6S1 4.808 1 8c0 1.468.617 2.83 1.678 3.894zm-.493 3.905a21.682 21.682 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a9.68 9.68 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9.06 9.06 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105z"/></svg>
                                Konsol Chat
                            </a>
                            <a href="{{ route('admin.products') }}" class="dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5zM3.14 5l1.25 5h8.22l1.25-5H3.14zM5 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0zm9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0z"/></svg>
                                Kelola Produk
                            </a>
                        @endif

                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item danger" style="width:100%;background:none;border:none;cursor:pointer;text-align:left;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/><path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm" id="nav-login" style="border-radius:var(--r-md);">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm" id="nav-register" style="border-radius:var(--r-md);">
                    Daftar
                </a>
            @endauth
        </div>
    </div>

    <!-- SUB NAV FOR ADMIN ONLY -->
    @auth
        @if(Auth::user()->isAdmin())
            <div class="header-subnav">
                <nav class="subnav-inner" id="subnav">
                    <a href="{{ route('admin.dashboard') }}" class="subnav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard Admin</a>
                    <a href="{{ route('admin.chats') }}" class="subnav-link {{ request()->routeIs('admin.chats') ? 'active' : '' }}">Konsol Chat</a>
                    <a href="{{ route('admin.products') }}" class="subnav-link {{ request()->routeIs('admin.products') ? 'active' : '' }}">Kelola Produk</a>
                </nav>
            </div>
        @endif
    @endauth
</header>

<div class="container" id="main-container">

    <div class="toast-container" id="toast-container"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.showToast = function(message, type = 'success') {
                const container = document.getElementById('toast-container');
                if (!container) return;

                const toast = document.createElement('div');
                toast.className = `toast-notification ${type}`;

                let iconSvg = '';
                if (type === 'success') {
                    iconSvg = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
                } else if (type === 'error') {
                    iconSvg = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
                } else {
                    iconSvg = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`;
                }

                toast.innerHTML = `
                    <div class="toast-icon ${type}">${iconSvg}</div>
                    <div class="toast-content">${message}</div>
                    <button class="toast-close" onclick="this.parentElement.classList.remove('show'); setTimeout(() => this.parentElement.remove(), 300);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                `;

                container.appendChild(toast);

                // Trigger animation
                setTimeout(() => toast.classList.add('show'), 100);

                // Auto close after 4 seconds
                setTimeout(() => {
                    if (toast && toast.parentElement) {
                        toast.classList.remove('show');
                        setTimeout(() => toast.remove(), 300);
                    }
                }, 4000);
            };

            @if(session('success'))
                showToast("{{ session('success') }}", 'success');
            @endif
            @if(session('error'))
                showToast("{{ session('error') }}", 'error');
            @endif
        });
    </script>

    @yield('content')
</div>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-logo">
                    ramay<span>.souvenir</span>
                </div>
                <p class="footer-logo-desc">
                    Produsen tas anak dan souvenir custom berkualitas tinggi dengan jahitan terbaik untuk momen berharga Anda.
                </p>
            </div>
            <div class="footer-col">
                <h5>Navigasi</h5>
                <div class="footer-links">
                    <a href="{{ route('catalog') }}">Beranda</a>
                    <a href="{{ route('catalog') }}#product-section">Katalog</a>
                    <a href="{{ route('catalog') }}#about-section">Tentang Kami</a>
                    <a href="{{ route('catalog') }}#contact-section">Hubungi Kami</a>
                </div>
            </div>
            <div class="footer-col">
                <h5>Kategori</h5>
                <div class="footer-links">
                    <a href="{{ route('catalog', ['category' => 'Tas Anak']) }}">Tas Anak</a>
                    <a href="{{ route('catalog', ['category' => 'Tas Custom Souvenir']) }}">Souvenir Custom</a>
                </div>
            </div>
            <div class="footer-col">
                <h5>Hubungi Kami</h5>
                <div class="footer-links">
                    <a href="https://wa.me/6281392340437" target="_blank" style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        WhatsApp Direct
                    </a>
                    <a href="mailto:ramaysouvenir@gmail.com" style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        ramaysouvenir@gmail.com
                    </a>
                    <a href="https://instagram.com/ramay.souvenir" target="_blank" style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        Instagram (@ramay.souvenir)
                    </a>
                    <a href="https://tiktok.com/@ramay.souvenir" target="_blank" style="display:inline-flex;align-items:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                        TikTok (@ramay.souvenir)
                    </a>
                    <span style="font-size:12px; color:var(--n400); display:inline-flex; align-items:flex-start; gap:6px; margin-top:8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; margin-top:2px;"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>Ds. Sidorekso Kec. Kaliwungu, Kab. Kudus, Jawa Tengah</span>
                    </span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} ramay.souvenir. All rights reserved.</p>
            <p>Premium Crafts &amp; Quality Souvenirs</p>
        </div>
    </div>
</footer>

@yield('scripts')
</body>
</html>
