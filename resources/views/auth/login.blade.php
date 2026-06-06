<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — ramay.souvenir</title>
    <meta name="description" content="Masuk ke akun ramay.souvenir untuk berbelanja tas anak dan souvenir kustom.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <style>
        body { display:flex; min-height:100vh; background:#F7F8FA; }
        .auth-page { display:flex; width:100%; min-height:100vh; }

        .auth-left {
            width:440px;
            flex-shrink:0;
            background:linear-gradient(160deg, var(--p900,#2D0F7A) 0%, var(--p600,#5D3FD3) 55%, var(--p400,#8B6BFF) 100%);
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:flex-start;
            padding:64px 52px;
            position:relative;
            overflow:hidden;
        }
        .auth-left::before {
            content:'';
            position:absolute;
            bottom:-120px;
            right:-80px;
            width:360px;
            height:360px;
            border-radius:50%;
            background:rgba(255,255,255,0.04);
        }
        .auth-left::after {
            content:'';
            position:absolute;
            top:-80px;
            right:80px;
            width:200px;
            height:200px;
            border-radius:50%;
            background:rgba(255,255,255,0.05);
        }

        .auth-logo-box {
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:52px;
            position:relative;
            z-index:1;
        }
        .auth-logo-mark {
            width:40px;
            height:40px;
            background:rgba(255,255,255,0.15);
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            font-weight:800;
            color:#fff;
            border:1px solid rgba(255,255,255,0.2);
        }
        .auth-logo-text {
            font-size:18px;
            font-weight:800;
            color:#fff;
            letter-spacing:-0.5px;
        }
        .auth-logo-text span { opacity:0.55; font-weight:400; }

        .auth-headline {
            color:#fff;
            font-size:38px;
            font-weight:800;
            letter-spacing:-1px;
            line-height:1.15;
            margin-bottom:16px;
            position:relative;
            z-index:1;
        }
        .auth-headline span { color:rgba(255,255,255,0.55); display:block; font-weight:300; font-size:28px; }
        .auth-tagline { color:rgba(255,255,255,0.65); font-size:14px; line-height:1.7; max-width:300px; margin-bottom:40px; position:relative; z-index:1; }

        .auth-features { display:flex; flex-direction:column; gap:12px; position:relative; z-index:1; }
        .auth-feat-item {
            display:flex;
            align-items:center;
            gap:12px;
            color:rgba(255,255,255,0.85);
            font-size:14px;
        }
        .auth-feat-icon {
            width:32px;
            height:32px;
            border-radius:8px;
            background:rgba(255,255,255,0.10);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:14px;
            flex-shrink:0;
            border:1px solid rgba(255,255,255,0.12);
        }

        .auth-right {
            flex:1;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px 24px;
            background:#fff;
            overflow-y:auto;
        }
        .auth-form-box { width:100%; max-width:380px; }

        .auth-tabs {
            display:flex;
            background:#F7F8FA;
            border:1px solid #E5E7EB;
            border-radius:8px;
            padding:4px;
            gap:4px;
            margin-bottom:28px;
        }
        .auth-tab {
            flex:1;
            padding:9px;
            text-align:center;
            border-radius:6px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:all 0.18s;
            text-decoration:none;
            color:#6B7280;
        }
        .auth-tab.active { background:#6C47FF; color:#fff; box-shadow:0 2px 8px rgba(108,71,255,0.2); }
        .auth-tab:not(.active):hover { background:rgba(108,71,255,0.06); color:#6C47FF; }

        .auth-title { font-size:24px; font-weight:800; color:#0D0D0D; margin-bottom:4px; letter-spacing:-0.3px; }
        .auth-subtitle { font-size:14px; color:#6B7280; margin-bottom:28px; }

        .a-form-group { margin-bottom:16px; }
        .a-form-group label { display:block; font-size:12px; font-weight:600; color:#4B5563; margin-bottom:6px; letter-spacing:0.3px; }
        .a-form-input {
            width:100%;
            padding:11px 14px;
            border:1.5px solid #E5E7EB;
            border-radius:8px;
            font-size:14px;
            font-family:'Inter',sans-serif;
            color:#0D0D0D;
            outline:none;
            transition:all 0.18s;
            background:#fff;
        }
        .a-form-input:focus { border-color:#6C47FF; box-shadow:0 0 0 3px rgba(108,71,255,0.08); }

        .auth-btn {
            width:100%;
            padding:13px;
            border:none;
            border-radius:8px;
            background:#6C47FF;
            color:#fff;
            font-size:15px;
            font-weight:700;
            font-family:'Inter',sans-serif;
            cursor:pointer;
            transition:all 0.18s;
            margin-top:8px;
            box-shadow:0 4px 14px rgba(108,71,255,0.25);
        }
        .auth-btn:hover { background:#5D3FD3; transform:translateY(-1px); box-shadow:0 6px 20px rgba(108,71,255,0.30); }

        .auth-alert {
            padding:11px 14px;
            border-radius:7px;
            margin-bottom:18px;
            font-size:13px;
            font-weight:500;
            display:flex;
            align-items:center;
            gap:8px;
        }
        .auth-alert.error { background:#FEF2F2; color:#991B1B; border:1px solid #FECACA; }
        .auth-alert.success { background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; }

        .auth-footer { text-align:center; font-size:13px; color:#9CA3AF; margin-top:20px; }
        .auth-footer a { color:#6C47FF; font-weight:600; }

        .auth-admin-note {
            background:#F7F4FF;
            border:1px solid #DDD6FE;
            border-radius:8px;
            padding:12px 16px;
            font-size:12px;
            color:#4F2FC8;
            margin-top:16px;
        }

        @media(max-width:700px){ .auth-left { display:none; } }
    </style>
</head>
<body>
<div class="auth-page" id="auth-page">

    <!-- LEFT PANEL -->
    <div class="auth-left" id="auth-left-panel">
        <div class="auth-logo-box">
            <div class="auth-logo-mark">R</div>
            <div class="auth-logo-text">ramay<span>.souvenir</span></div>
        </div>

        <div class="auth-headline">
            Belanja<br>Tas &amp; Souvenir<br><span>Custom Terbaik</span>
        </div>
        <p class="auth-tagline">
            Platform kustomisasi tas anak dan souvenir premium untuk momen spesialmu.
        </p>

        <div class="auth-features">
            <div class="auth-feat-item">
                <div class="auth-feat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 14.7255 3.09032 17.1962 4.85857 19C5.04771 19.1916 5.28292 19.3144 5.54101 19.3404L5.58043 19.3435C5.83445 19.3517 6.07925 19.4624 6.25732 19.6481L7.5 20.9438C7.89053 21.3508 8.42358 21.5721 8.97864 21.5721H12Z"/><circle cx="7.5" cy="10.5" r="1" fill="currentColor"/><circle cx="11.5" cy="7.5" r="1" fill="currentColor"/><circle cx="16.5" cy="9.5" r="1" fill="currentColor"/><circle cx="15.5" cy="14.5" r="1" fill="currentColor"/></svg>
                </div>
                <span>Kustomisasi nama, warna &amp; karakter</span>
            </div>
            <div class="auth-feat-item">
                <div class="auth-feat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><polygon points="12 22.08 12 12 3 6.92 3 17.08 12 22.08"/><polygon points="12 22.08 12 12 21 6.92 21 17.08 12 22.08"/><polygon points="12 12 3 6.92 12 1.84 21 6.92 12 12"/></svg>
                </div>
                <span>Tracking produksi 4 tahap real-time</span>
            </div>
            <div class="auth-feat-item">
                <div class="auth-feat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <span>Live chat langsung dengan admin toko</span>
            </div>
            <div class="auth-feat-item">
                <div class="auth-feat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                </div>
                <span>Pengiriman ke seluruh Indonesia</span>
            </div>
        </div>
    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="auth-right" id="auth-right-panel">
        <div class="auth-form-box">

            <h1 class="auth-title">Selamat Datang!</h1>
            <p class="auth-subtitle">Masuk ke akun Anda untuk melanjutkan.</p>

            <div class="auth-tabs">
                <a href="{{ route('login') }}" class="auth-tab active" id="tab-login">Masuk</a>
                <a href="{{ route('register') }}" class="auth-tab" id="tab-register">Daftar</a>
            </div>

            @if(session('error'))
                <div class="auth-alert error">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="auth-alert success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><polyline points="20 6 9 17 4 12"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="auth-alert error">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="login-form">
                @csrf
                <div class="a-form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="a-form-input"
                           value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="a-form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="a-form-input"
                           placeholder="••••••••" required>
                </div>
                <div style="display:flex;align-items:center;margin-bottom:20px;">
                    <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:#6B7280;cursor:pointer;">
                        <input type="checkbox" name="remember" style="accent-color:#6C47FF;width:14px;height:14px;">
                        Ingat saya
                    </label>
                </div>
                <button type="submit" class="auth-btn" id="login-btn">Masuk ke Akun</button>
            </form>

            <p class="auth-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>

            <div class="auth-admin-note">
                <strong>Penjual / Admin?</strong><br>
                Gunakan email dan password akun penjual yang sudah didaftarkan sistem.<br>
                <small style="color:#7C3AED;opacity:0.7;">Akun penjual tidak dapat didaftarkan sendiri.</small>
            </div>
        </div>
    </div>
</div>
</body>
</html>
