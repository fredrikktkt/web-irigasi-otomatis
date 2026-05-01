<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — AquaFlow</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌿</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green: #22c55e;
            --teal: #2dd4bf;
            --green-glow: rgba(34,197,94,0.15);
            --bg: #060e0b;
            --surface: #0d1a15;
            --surface2: #132018;
            --border: #1a3328;
            --text: #e2f0eb;
            --text-dim: #5a9a7a;
            --text-muted: #243d30;
            --red: #ef4444;
        }

        html, body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'Outfit', sans-serif;
        }

        /* ── BACKGROUND ANIMASI ── */
        .bg-wrap {
            position: fixed; inset: 0; z-index: 0; overflow: hidden;
        }

        /* Grid pattern */
        .bg-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(34,197,94,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,197,94,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Glow bulat bergerak */
        .bg-orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); animation: orbFloat 8s ease-in-out infinite;
        }
        .bg-orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(34,197,94,0.12), transparent 70%);
            top: -100px; left: -100px; animation-delay: 0s;
        }
        .bg-orb-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(45,212,191,0.08), transparent 70%);
            bottom: -80px; right: -80px; animation-delay: 3s;
        }
        .bg-orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(34,197,94,0.06), transparent 70%);
            top: 50%; right: 20%; animation-delay: 5s;
        }

        @keyframes orbFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }

        /* Partikel kecil */
        .particles {
            position: absolute; inset: 0; overflow: hidden;
        }
        .particle {
            position: absolute; width: 2px; height: 2px;
            background: var(--green); border-radius: 50%;
            animation: particleRise linear infinite;
            opacity: 0;
        }
        @keyframes particleRise {
            0%   { opacity: 0; transform: translateY(0) scale(0); }
            10%  { opacity: 0.6; }
            90%  { opacity: 0.2; }
            100% { opacity: 0; transform: translateY(-100vh) scale(1.5); }
        }

        /* ── LAYOUT ── */
        .page {
            position: relative; z-index: 1;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── PANEL KIRI (ilustrasi) ── */
        .left-panel {
            display: flex; flex-direction: column;
            justify-content: center; padding: 60px;
            position: relative; overflow: hidden;
        }

        .left-panel::after {
            content: '';
            position: absolute; top: 0; right: 0; bottom: 0; width: 1px;
            background: linear-gradient(to bottom, transparent, var(--border), transparent);
        }

        .brand {
            display: flex; align-items: center; gap: 14px;
            margin-bottom: 60px;
        }
        .brand-icon {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            border-radius: 14px; display: flex; align-items: center;
            justify-content: center; font-size: 26px;
            box-shadow: 0 8px 24px rgba(34,197,94,0.3);
        }
        .brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 28px; font-weight: 800;
        }
        .brand-tag {
            font-size: 11px; color: var(--text-dim);
            letter-spacing: 2px; text-transform: uppercase; margin-top: 2px;
        }

        .left-headline {
            font-family: 'Syne', sans-serif;
            font-size: 42px; font-weight: 800;
            line-height: 1.2; margin-bottom: 20px;
        }
        .left-headline .accent {
            background: linear-gradient(135deg, var(--green), var(--teal));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .left-desc {
            font-size: 16px; color: var(--text-dim);
            line-height: 1.7; margin-bottom: 48px; max-width: 400px;
        }

        /* Fitur list */
        .features { display: flex; flex-direction: column; gap: 16px; }
        .feature-item {
            display: flex; align-items: center; gap: 14px;
            padding: 14px 18px;
            background: rgba(34,197,94,0.04);
            border: 1px solid rgba(34,197,94,0.1);
            border-radius: 12px;
            animation: fadeInUp 0.6s ease both;
        }
        .feature-item:nth-child(1) { animation-delay: 0.1s; }
        .feature-item:nth-child(2) { animation-delay: 0.2s; }
        .feature-item:nth-child(3) { animation-delay: 0.3s; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .feature-icon {
            width: 38px; height: 38px; border-radius: 9px;
            background: var(--green-glow); display: flex;
            align-items: center; justify-content: center; font-size: 18px;
            flex-shrink: 0;
        }
        .feature-text { font-size: 14px; font-weight: 500; }
        .feature-sub { font-size: 12px; color: var(--text-dim); margin-top: 2px; }

        /* ── PANEL KANAN (form) ── */
        .right-panel {
            display: flex; align-items: center; justify-content: center;
            padding: 40px;
        }

        .form-card {
            width: 100%; max-width: 420px;
            animation: cardIn 0.5s cubic-bezier(0.4,0,0.2,1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .form-title {
            font-family: 'Syne', sans-serif;
            font-size: 30px; font-weight: 800; margin-bottom: 6px;
        }
        .form-sub {
            font-size: 14px; color: var(--text-dim); margin-bottom: 36px;
        }

        /* Error session */
        .error-box {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 10px; padding: 12px 16px;
            font-size: 13px; color: var(--red);
            margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 10px;
        }

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block; font-size: 11px; color: var(--text-dim);
            text-transform: uppercase; letter-spacing: 1.5px;
            margin-bottom: 8px; font-weight: 600;
        }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); font-size: 16px;
            color: var(--text-muted); pointer-events: none;
            transition: color 0.2s;
        }
        .form-input {
            width: 100%; padding: 13px 14px 13px 44px;
            background: var(--surface2); border: 1px solid var(--border);
            border-radius: 10px; color: var(--text); font-size: 15px;
            font-family: 'Outfit', sans-serif; outline: none;
            transition: all 0.2s;
        }
        .form-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(34,197,94,0.1);
            background: var(--surface);
        }
        .form-input:focus + .input-icon,
        .input-wrap:focus-within .input-icon { color: var(--green); }
        .form-input::placeholder { color: var(--text-muted); }

        /* Toggle password */
        .toggle-pass {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%); cursor: pointer;
            color: var(--text-muted); font-size: 16px;
            transition: color 0.2s; background: none; border: none;
            padding: 4px;
        }
        .toggle-pass:hover { color: var(--text-dim); }

        /* Remember & Forgot */
        .form-extras {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .remember-wrap {
            display: flex; align-items: center; gap: 8px; cursor: pointer;
        }
        .remember-check {
            width: 16px; height: 16px; accent-color: var(--green);
            cursor: pointer;
        }
        .remember-label { font-size: 13px; color: var(--text-dim); cursor: pointer; }
        .forgot-link {
            font-size: 13px; color: var(--green); text-decoration: none;
            transition: opacity 0.2s;
        }
        .forgot-link:hover { opacity: 0.7; }

        /* Tombol submit */
        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            border: none; border-radius: 10px; color: #fff;
            font-size: 15px; font-weight: 700; cursor: pointer;
            font-family: 'Outfit', sans-serif;
            transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 20px rgba(34,197,94,0.3);
            position: relative; overflow: hidden;
        }
        .btn-submit::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
            opacity: 0; transition: opacity 0.2s;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(34,197,94,0.4); }
        .btn-submit:hover::before { opacity: 1; }
        .btn-submit:active { transform: translateY(0); }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 24px 0; color: var(--text-muted); font-size: 12px;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* Tombol Sign Up */
        .btn-signup {
            width: 100%; padding: 13px;
            background: transparent;
            border: 1px solid var(--border); border-radius: 10px;
            color: var(--text); font-size: 15px; font-weight: 600;
            cursor: pointer; font-family: 'Outfit', sans-serif;
            transition: all 0.2s; text-decoration: none;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-signup:hover {
            border-color: var(--green); color: var(--green);
            background: var(--green-glow);
        }

        /* Status ESP32 kecil di bawah */
        .status-bar {
            display: flex; align-items: center; justify-content: center;
            gap: 8px; margin-top: 32px;
            font-size: 12px; color: var(--text-muted);
        }
        .status-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 6px var(--green);
            animation: blink 2s infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .page { grid-template-columns: 1fr; }
            .left-panel { display: none; }
            .right-panel { padding: 24px; min-height: 100vh; }
            .form-card { max-width: 100%; }

            /* Mobile: tampilkan logo kecil di atas form */
            .mobile-brand {
                display: flex; align-items: center; gap: 10px;
                margin-bottom: 32px;
            }
            .mobile-brand-icon {
                width: 38px; height: 38px;
                background: linear-gradient(135deg, var(--green), var(--teal));
                border-radius: 10px; display: flex; align-items: center;
                justify-content: center; font-size: 18px;
            }
            .mobile-brand-name {
                font-family: 'Syne', sans-serif; font-size: 20px; font-weight: 800;
            }
        }
        @media (min-width: 769px) {
            .mobile-brand { display: none; }
        }
    </style>
</head>
<body>

<!-- BACKGROUND -->
<div class="bg-wrap">
    <div class="bg-grid"></div>
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
    <div class="particles" id="particles"></div>
</div>

<div class="page">

    <!-- ── PANEL KIRI ── -->
    <div class="left-panel">
        <div class="brand">
            <div class="brand-icon">🌿</div>
            <div>
                <div class="brand-name">AquaFlow</div>
                <div class="brand-tag">Irrigation OS</div>
            </div>
        </div>

        <div class="left-headline">
            Irigasi Cerdas<br>
            untuk <span class="accent">Kebun</span><br>
            <span class="accent">Produktif</span>
        </div>

        <p class="left-desc">
            Pantau kelembaban tanah, kendalikan pompa, dan prediksi cuaca — 
            semua dari genggaman tanganmu.
        </p>

        <div class="features">
            <div class="feature-item">
                <div class="feature-icon">💧</div>
                <div>
                    <div class="feature-text">Monitor Real-time</div>
                    <div class="feature-sub">Data sensor langsung dari ESP32 tiap 2 detik</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">🌧️</div>
                <div>
                    <div class="feature-text">Prediksi Cuaca BMKG</div>
                    <div class="feature-sub">Data cuaca resmi Indonesia, pompa otomatis jeda saat hujan</div>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⚙️</div>
                <div>
                    <div class="feature-text">Kontrol Otomatis & Manual</div>
                    <div class="feature-sub">Atur pompa dari mana saja lewat HP atau laptop</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── PANEL KANAN (FORM) ── -->
    <div class="right-panel">
        <div class="form-card">

            <!-- Logo mobile -->
            <div class="mobile-brand">
                <div class="mobile-brand-icon">🌿</div>
                <div class="mobile-brand-name">AquaFlow</div>
            </div>

            <div class="form-title">Selamat Datang</div>
            <div class="form-sub">Masuk ke dashboard irigasi kamu</div>

            <!-- Error message -->
            @if ($errors->any())
                <div class="error-box">
                    ⚠️
                    <div>
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <input
                            class="form-input"
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@kebun.com"
                            required autofocus
                        >
                        <span class="input-icon">✉️</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            class="form-input"
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            required
                        >
                        <span class="input-icon">🔒</span>
                        <button type="button" class="toggle-pass" onclick="togglePassword()" id="toggleBtn">👁️</button>
                    </div>
                </div>

                <div class="form-extras">
                    <label class="remember-wrap">
                        <input type="checkbox" name="remember" class="remember-check">
                        <span class="remember-label">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">
                    Masuk ke Dashboard →
                </button>
            </form>

            <!-- DIVIDER -->
            <div class="divider">atau</div>

            <!-- TOMBOL SIGN UP -->
            <a href="{{ route('register') }}" class="btn-signup">
                ✨ Buat Akun Baru
            </a>

            <!-- STATUS -->
            <div class="status-bar">
                <div class="status-dot"></div>
                System online · AquaFlow v2.0
            </div>

        </div>
    </div>
</div>

<script>
    // Toggle show/hide password
    function togglePassword() {
        const input = document.getElementById('password');
        const btn   = document.getElementById('toggleBtn');
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = '🙈';
        } else {
            input.type = 'password';
            btn.textContent = '👁️';
        }
    }

    // Bikin partikel naik
    function buatPartikel() {
        const wrap = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.left = Math.random() * 100 + '%';
            p.style.bottom = '-10px';
            p.style.animationDuration = (Math.random() * 10 + 8) + 's';
            p.style.animationDelay    = (Math.random() * 10) + 's';
            p.style.width  = (Math.random() * 2 + 1) + 'px';
            p.style.height = p.style.width;
            p.style.opacity = Math.random() * 0.5;
            wrap.appendChild(p);
        }
    }
    buatPartikel();
</script>

</body>
</html>