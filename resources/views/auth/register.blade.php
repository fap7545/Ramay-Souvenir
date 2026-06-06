<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — ramay.souvenir</title>
    <meta name="description" content="Buat akun ramay.souvenir untuk mulai berbelanja tas anak dan souvenir kustom.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        body { display:flex; min-height:100vh; background:#F7F8FA; }
        .auth-page { display:flex; width:100%; min-height:100vh; }

        .auth-left {
            width:440px;
            flex-shrink:0;
            background:linear-gradient(160deg,#2D0F7A 0%,#5D3FD3 55%,#8B6BFF 100%);
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:flex-start;
            padding:64px 52px;
            position:relative;
            overflow:hidden;
        }
        .auth-left::before { content:''; position:absolute; bottom:-120px; right:-80px; width:360px; height:360px; border-radius:50%; background:rgba(255,255,255,0.04); }
        .auth-logo-box { display:flex; align-items:center; gap:12px; margin-bottom:52px; position:relative; z-index:1; }
        .auth-logo-mark { width:40px; height:40px; background:rgba(255,255,255,0.15); border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:800; color:#fff; border:1px solid rgba(255,255,255,0.2); }
        .auth-logo-text { font-size:18px; font-weight:800; color:#fff; letter-spacing:-0.5px; }
        .auth-logo-text span { opacity:0.55; font-weight:400; }
        .auth-headline { color:#fff; font-size:36px; font-weight:800; letter-spacing:-1px; line-height:1.15; margin-bottom:16px; position:relative; z-index:1; }
        .auth-headline span { color:rgba(255,255,255,0.55); display:block; font-weight:300; font-size:26px; }
        .auth-tagline { color:rgba(255,255,255,0.65); font-size:14px; line-height:1.7; max-width:300px; position:relative; z-index:1; }

        .auth-right { flex:1; display:flex; align-items:flex-start; justify-content:center; padding:40px 24px; background:#fff; overflow-y:auto; }
        .auth-form-box { width:100%; max-width:380px; padding:20px 0; }

        .auth-tabs { display:flex; background:#F7F8FA; border:1px solid #E5E7EB; border-radius:8px; padding:4px; gap:4px; margin-bottom:24px; }
        .auth-tab { flex:1; padding:9px; text-align:center; border-radius:6px; font-size:14px; font-weight:600; cursor:pointer; transition:all 0.18s; text-decoration:none; color:#6B7280; }
        .auth-tab.active { background:#6C47FF; color:#fff; box-shadow:0 2px 8px rgba(108,71,255,0.2); }
        .auth-tab:not(.active):hover { background:rgba(108,71,255,0.06); color:#6C47FF; }

        .auth-title { font-size:22px; font-weight:800; color:#0D0D0D; margin-bottom:4px; letter-spacing:-0.3px; }
        .auth-subtitle { font-size:14px; color:#6B7280; margin-bottom:24px; }

        .a-form-group { margin-bottom:14px; }
        .a-form-group label { display:block; font-size:12px; font-weight:600; color:#4B5563; margin-bottom:6px; letter-spacing:0.3px; }
        .a-form-input { width:100%; padding:10px 14px; border:1.5px solid #E5E7EB; border-radius:8px; font-size:14px; font-family:'Inter',sans-serif; color:#0D0D0D; outline:none; transition:all 0.18s; background:#fff; }
        .a-form-input:focus { border-color:#6C47FF; box-shadow:0 0 0 3px rgba(108,71,255,0.08); }

        .auth-btn { width:100%; padding:13px; border:none; border-radius:8px; background:#6C47FF; color:#fff; font-size:15px; font-weight:700; font-family:'Inter',sans-serif; cursor:pointer; transition:all 0.18s; margin-top:8px; box-shadow:0 4px 14px rgba(108,71,255,0.25); }
        .auth-btn:hover { background:#5D3FD3; transform:translateY(-1px); }

        .auth-alert { padding:11px 14px; border-radius:7px; margin-bottom:16px; font-size:13px; font-weight:500; display:flex; align-items:center; gap:8px; }
        .auth-alert.error { background:#FEF2F2; color:#991B1B; border:1px solid #FECACA; }

        .auth-footer { text-align:center; font-size:13px; color:#9CA3AF; margin-top:16px; }
        .auth-footer a { color:#6C47FF; font-weight:600; }

        @media(max-width:700px){ .auth-left { display:none; } }
    </style>
</head>
<body>
<div class="auth-page" id="auth-register-page">

    <!-- LEFT PANEL -->
    <div class="auth-left">
        <div class="auth-logo-box">
            <div class="auth-logo-mark">R</div>
            <div class="auth-logo-text">ramay<span>.souvenir</span></div>
        </div>
        <div class="auth-headline">
            Bergabung<br>Sekarang<br><span>&amp; Mulai Belanja</span>
        </div>
        <p class="auth-tagline">Daftar gratis dan dapatkan pengalaman belanja souvenir custom terbaik.</p>
    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="auth-right">
        <div class="auth-form-box">

            <h1 class="auth-title">Buat Akun Baru</h1>
            <p class="auth-subtitle">Daftar sebagai customer untuk mulai berbelanja.</p>

            <div class="auth-tabs">
                <a href="{{ route('login') }}" class="auth-tab" id="tab-login">Masuk</a>
                <a href="{{ route('register') }}" class="auth-tab active" id="tab-register">Daftar</a>
            </div>

            @if(session('error'))
                <div class="auth-alert error">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="auth-alert error">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" id="register-form">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="a-form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="a-form-input"
                               value="{{ old('name') }}" placeholder="Nama kamu" required autofocus>
                    </div>
                    <div class="a-form-group">
                        <label for="phone">No. WhatsApp</label>
                        <input type="text" name="phone" id="phone" class="a-form-input"
                               value="{{ old('phone') }}" placeholder="08xx-xxxx">
                    </div>
                </div>

                <div class="a-form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="a-form-input"
                           value="{{ old('email') }}" placeholder="nama@email.com" required>
                </div>

                <div class="a-form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="a-form-input"
                           placeholder="Min. 6 karakter" required>
                </div>

                <div class="a-form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="a-form-input"
                           placeholder="Ulangi password" required>
                </div>

                <div style="background:#F7F4FF;border:1px solid #DDD6FE;border-radius:8px;padding:12px 14px;font-size:12px;color:#4F2FC8;margin:12px 0;">
                    <strong>Peran Akun: Customer</strong><br>
                    <span style="opacity:0.75;">Akses katalog, keranjang, checkout, tracking, dan chat admin.</span>
                </div>

                <button type="submit" class="auth-btn" id="register-btn">
                    Buat Akun Sekarang
                </button>
            </form>

            <p class="auth-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
