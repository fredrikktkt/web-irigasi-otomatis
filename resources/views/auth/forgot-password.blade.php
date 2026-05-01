<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password — AquaFlow</title>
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
            --amber: #f59e0b;
        }

        html, body {
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: 'Outfit', sans-serif;
        }

        /* ── BACKGROUND ── */
        .bg-wrap { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(34,197,94,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,197,94,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .bg-orb {
            position: absolute; border-radius: 50%;
            filter: blur(90px); animation: orbFloat 10s ease-in-out infinite;
        }
        .bg-orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(34,197,94,0.08), transparent 70%);
            top: -150px; left: 50%; transform: translateX(-50%);
        }
        .bg-orb-2 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(45,212,191,0.06), transparent 70%);
            bottom: -60px; right: -60px; animation-delay: 5s;
        }
        @keyframes orbFloat {
            0%,100% { transform: translateX(-50%) scale(1); }
            50% { transform: translateX(-50%) scale(1.08); }
        }

        .particles { position: absolute; inset: 0; overflow: hidden; }
        .particle {
            position: absolute; background: var(--green); border-radius: 50%; opacity: 0;
            animation: particleRise linear infinite;
        }
        @keyframes particleRise {
            0%   { opacity: 0; transform: translateY(0); }
            10%  { opacity: 0.4; }
            90%  { opacity: 0.1; }
            100% { opacity: 0; transform: translateY(-100vh); }
        }

        /* ── LAYOUT ── */
        .page {
            position: relative; z-index: 1;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 40px 20px;
        }

        .form-wrap {
            width: 100%; max-width: 440px;
            animation: cardIn 0.5s cubic-bezier(0.4,0,0.2,1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── BRAND ── */
        .brand {
            display: flex; align-items: center; justify-content: center;
            gap: 12px; margin-bottom: 32px;
            text-decoration: none;
        }
        .brand-icon {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            border-radius: 12px; display: flex; align-items: center;
            justify-content: center; font-size: 20px;
            box-shadow: 0 6px 20px rgba(34,197,94,0.3);
        }
        .brand-name { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 800; color: var(--text); }
        .brand-tag { font-size: 10px; color: var(--text-dim); letter-spacing: 2px; text-transform: uppercase; margin-top: 1px; }

        /* ── CARD ── */
        .form-card {
            background: rgba(13,26,21,0.85);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 20px; padding: 36px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.4);
        }

        /* Icon besar di tengah */
        .card-icon {
            width: 72px; height: 72px; margin: 0 auto 20px;
            background: linear-gradient(135deg, rgba(34,197,94,0.15), rgba(45,212,191,0.1));
            border: 1px solid rgba(34,197,94,0.2);
            border-radius: 20px; display: flex; align-items: center;
            justify-content: center; font-size: 32px;
            animation: iconPulse 3s ease-in-out infinite;
        }
        @keyframes iconPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.2); }
            50% { box-shadow: 0 0 0 12px rgba(34,197,94,0); }
        }

        .card-title {
            font-family: 'Syne', sans-serif;
            font-size: 24px; font-weight: 800;
            text-align: center; margin-bottom: 10px;
        }
        .card-desc {
            font-size: 14px; color: var(--text-dim);
            text-align: center; line-height: 1.6; margin-bottom: 28px;
        }

        /* Status sukses */
        .success-box {
            background: rgba(34,197,94,0.08);
            border: 1px solid rgba(34,197,94,0.25);
            border-radius: 12px; padding: 16px 18px;
            margin-bottom: 24px;
            display: flex; align-items: flex-start; gap: 12px;
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
        .success-icon { font-size: 22px; flex-shrink: 0; margin-top: 1px; }
        .success-title { font-size: 14px; font-weight: 700; color: var(--green); margin-bottom: 4px; }
        .success-desc { font-size: 13px; color: var(--text-dim); line-height: 1.5; }

        /* Error box */
        .error-box {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 10px; padding: 12px 16px;
            font-size: 13px; color: var(--red);
            margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 10px;
        }

        /* Form */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block; font-size: 11px; color: var(--text-dim);
            text-transform: uppercase; letter-spacing: 1.5px;
            margin-bottom: 8px; font-weight: 600;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); font-size: 16px;
            color: var(--text-muted); pointer-events: none; transition: color 0.2s;
        }
        .form-input {
            width: 100%; padding: 13px 14px 13px 46px;
            background: var(--surface2); border: 1px solid var(--border);
            border-radius: 10px; color: var(--text); font-size: 15px;
            font-family: 'Outfit', sans-serif; outline: none; transition: all 0.2s;
        }
        .form-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(34,197,94,0.1);
            background: var(--surface);
        }
        .input-wrap:focus-within .input-icon { color: var(--green); }
        .form-input::placeholder { color: var(--text-muted); }

        /* Info box */
        .info-box {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 12px 14px; background: rgba(245,158,11,0.06);
            border: 1px solid rgba(245,158,11,0.2);
            border-radius: 10px; margin-bottom: 20px;
            font-size: 13px; color: var(--text-dim); line-height: 1.5;
        }
        .info-box-icon { font-size: 16px; flex-shrink: 0; margin-top: 1px; }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            border: none; border-radius: 10px; color: #fff;
            font-size: 15px; font-weight: 700; cursor: pointer;
            font-family: 'Outfit', sans-serif; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 20px rgba(34,197,94,0.3);
            position: relative; overflow: hidden;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(34,197,94,0.4); }
        .btn-submit:active { transform: translateY(0); }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        /* Loading spinner di dalam tombol */
        .spinner {
            width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4);
            border-top-color: #fff; border-radius: 50%;
            animation: spin 0.7s linear infinite; display: none;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 20px 0; color: var(--text-muted); font-size: 12px;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* Tombol balik */
        .btn-back {
            width: 100%; padding: 13px;
            background: transparent; border: 1px solid var(--border);
            border-radius: 10px; color: var(--text-dim); font-size: 14px;
            font-weight: 600; cursor: pointer; font-family: 'Outfit', sans-serif;
            transition: all 0.2s; text-decoration: none;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-back:hover { border-color: var(--border); color: var(--text); background: var(--surface2); }

        /* Status bar */
        .status-bar {
            display: flex; align-items: center; justify-content: center;
            gap: 8px; margin-top: 24px;
            font-size: 12px; color: var(--text-muted);
        }
        .status-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--green); box-shadow: 0 0 6px var(--green);
            animation: blink 2s infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        /* Link kecil */
        .link-kecil {
            text-align: center; margin-top: 16px;
            font-size: 13px; color: var(--text-muted);
        }
        .link-kecil a { color: var(--green); text-decoration: none; transition: opacity 0.2s; }
        .link-kecil a:hover { opacity: 0.7; }

        @media (max-width: 480px) {
            .form-card { padding: 24px; }
        }
    </style>
</head>
<body>

<!-- BACKGROUND -->
<div class="bg-wrap">
    <div class="bg-grid"></div>
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="particles" id="particles"></div>
</div>

<div class="page">
    <div class="form-wrap">

        <!-- BRAND -->
        <a href="{{ route('login') }}" class="brand">
            <div class="brand-icon">🌿</div>
            <div>
                <div class="brand-name">AquaFlow</div>
                <div class="brand-tag">Irrigation OS</div>
            </div>
        </a>

        <!-- CARD -->
        <div class="form-card">

            <!-- Icon -->
            <div class="card-icon">🔑</div>

            <div class="card-title">Lupa Password?</div>
            <div class="card-desc">
                Masukkan email kamu dan kami akan mengirimkan
                link untuk reset password ke inbox kamu.
            </div>

            <!-- Pesan sukses setelah kirim email -->
            @if (session('status'))
                <div class="success-box">
                    <span class="success-icon">✅</span>
                    <div>
                        <div class="success-title">Email Terkirim!</div>
                        <div class="success-desc">
                            Link reset password sudah dikirim ke email kamu.
                            Silakan cek inbox atau folder spam.
                        </div>
                    </div>
                </div>
            @endif

            <!-- Error -->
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

            <!-- Info -->
            <div class="info-box">
                <span class="info-box-icon">💡</span>
                <span>
                    Pastikan email yang kamu masukkan sama dengan
                    email yang digunakan saat mendaftar.
                </span>
            </div>

            <!-- FORM -->
            <form method="POST" action="{{ route('password.email') }}" id="resetForm">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-wrap">
                        <input
                            class="form-input"
                            type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="email@kebun.com"
                            required autofocus
                        >
                        <span class="input-icon">✉️</span>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn" onclick="handleSubmit()">
                    <div class="spinner" id="spinner"></div>
                    <span id="btnText">Kirim Link Reset Password →</span>
                </button>
            </form>

            <div class="divider">atau</div>

            <!-- TOMBOL BALIK -->
            <a href="{{ route('login') }}" class="btn-back">
                ← Kembali ke Login
            </a>

            <div class="link-kecil">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

        </div>

        <div class="status-bar">
            <div class="status-dot"></div>
            AquaFlow v2.0 · Sistem Irigasi Otomatis
        </div>

    </div>
</div>

<script>
    // Loading state saat submit
    function handleSubmit() {
        const btn     = document.getElementById('submitBtn');
        const spinner = document.getElementById('spinner');
        const text    = document.getElementById('btnText');

        // Validasi email dulu
        const email = document.getElementById('email').value;
        if (!email) return;

        // Tampilkan loading
        setTimeout(() => {
            spinner.style.display = 'block';
            text.textContent = 'Mengirim email...';
            btn.disabled = true;
        }, 100);
    }

    // Bikin partikel
    function buatPartikel() {
        const wrap = document.getElementById('particles');
        for (let i = 0; i < 15; i++) {
            const p = document.createElement('div');
            p.className = 'particle';
            p.style.left     = Math.random() * 100 + '%';
            p.style.bottom   = '-10px';
            p.style.width    = (Math.random() * 2 + 1) + 'px';
            p.style.height   = p.style.width;
            p.style.animationDuration = (Math.random() * 12 + 8) + 's';
            p.style.animationDelay   = (Math.random() * 10) + 's';
            wrap.appendChild(p);
        }
    }
    buatPartikel();
</script>

</body>
</html>