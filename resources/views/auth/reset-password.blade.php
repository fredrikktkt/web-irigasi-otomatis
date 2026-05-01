<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset Password — AquaFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --green: #22c55e; --teal: #2dd4bf;
            --green-glow: rgba(34,197,94,0.15);
            --bg: #060e0b; --surface: #0d1a15; --surface2: #132018;
            --border: #1a3328; --text: #e2f0eb;
            --text-dim: #5a9a7a; --text-muted: #243d30; --red: #ef4444;
        }

        html, body { min-height: 100vh; background: var(--bg); color: var(--text); font-family: 'Outfit', sans-serif; }

        .bg-wrap { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(34,197,94,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,197,94,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .bg-orb {
            position: absolute; border-radius: 50%; filter: blur(90px);
            animation: orbFloat 10s ease-in-out infinite;
        }
        .bg-orb-1 {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(34,197,94,0.08), transparent 70%);
            top: -150px; left: 50%; transform: translateX(-50%);
        }
        .bg-orb-2 {
            width: 280px; height: 280px;
            background: radial-gradient(circle, rgba(45,212,191,0.06), transparent 70%);
            bottom: -50px; right: -50px; animation-delay: 5s;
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

        .page {
            position: relative; z-index: 1; min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 40px 20px;
        }

        .form-wrap {
            width: 100%; max-width: 440px;
            animation: cardIn 0.5s cubic-bezier(0.4,0,0.2,1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand {
            display: flex; align-items: center; justify-content: center;
            gap: 12px; margin-bottom: 32px; text-decoration: none;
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

        .form-card {
            background: rgba(13,26,21,0.85); backdrop-filter: blur(20px);
            border: 1px solid var(--border); border-radius: 20px; padding: 36px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.4);
        }

        .card-icon {
            width: 72px; height: 72px; margin: 0 auto 20px;
            background: linear-gradient(135deg, rgba(34,197,94,0.15), rgba(45,212,191,0.1));
            border: 1px solid rgba(34,197,94,0.2); border-radius: 20px;
            display: flex; align-items: center; justify-content: center; font-size: 32px;
            animation: iconPulse 3s ease-in-out infinite;
        }
        @keyframes iconPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.2); }
            50% { box-shadow: 0 0 0 12px rgba(34,197,94,0); }
        }

        .card-title {
            font-family: 'Syne', sans-serif; font-size: 24px; font-weight: 800;
            text-align: center; margin-bottom: 8px;
        }
        .card-desc { font-size: 14px; color: var(--text-dim); text-align: center; line-height: 1.6; margin-bottom: 28px; }

        .error-box {
            background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.25);
            border-radius: 10px; padding: 12px 16px; font-size: 13px; color: var(--red);
            margin-bottom: 20px; display: flex; align-items: flex-start; gap: 10px;
        }

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block; font-size: 11px; color: var(--text-dim);
            text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px; font-weight: 600;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            font-size: 16px; color: var(--text-muted); pointer-events: none; transition: color 0.2s;
        }
        .form-input {
            width: 100%; padding: 13px 14px 13px 46px;
            background: var(--surface2); border: 1px solid var(--border);
            border-radius: 10px; color: var(--text); font-size: 15px;
            font-family: 'Outfit', sans-serif; outline: none; transition: all 0.2s;
        }
        .form-input:focus {
            border-color: var(--green); box-shadow: 0 0 0 3px rgba(34,197,94,0.1);
            background: var(--surface);
        }
        .input-wrap:focus-within .input-icon { color: var(--green); }
        .form-input::placeholder { color: var(--text-muted); }
        .field-error { font-size: 12px; color: var(--red); margin-top: 5px; }
        .form-input.is-error { border-color: var(--red); }

        .toggle-pass {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            cursor: pointer; color: var(--text-muted); font-size: 15px;
            transition: color 0.2s; background: none; border: none; padding: 4px;
        }
        .toggle-pass:hover { color: var(--text-dim); }

        /* Password strength */
        .pass-strength { margin-top: 8px; }
        .pass-strength-bar { height: 4px; background: var(--border); border-radius: 2px; overflow: hidden; }
        .pass-strength-fill { height: 100%; width: 0%; border-radius: 2px; transition: width 0.3s, background 0.3s; }
        .pass-strength-text { font-size: 11px; color: var(--text-muted); margin-top: 4px; }

        /* Syarat password */
        .pass-rules { margin-top: 10px; display: flex; flex-direction: column; gap: 5px; }
        .rule-item {
            display: flex; align-items: center; gap: 8px;
            font-size: 12px; color: var(--text-muted); transition: color 0.2s;
        }
        .rule-item.ok { color: var(--green); }
        .rule-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--text-muted); flex-shrink: 0; transition: background 0.2s;
        }
        .rule-item.ok .rule-dot { background: var(--green); }

        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            border: none; border-radius: 10px; color: #fff;
            font-size: 15px; font-weight: 700; cursor: pointer;
            font-family: 'Outfit', sans-serif; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 20px rgba(34,197,94,0.3); margin-top: 8px;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(34,197,94,0.4); }
        .btn-submit:active { transform: translateY(0); }

        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 20px 0; color: var(--text-muted); font-size: 12px;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .btn-back {
            width: 100%; padding: 13px; background: transparent;
            border: 1px solid var(--border); border-radius: 10px;
            color: var(--text-dim); font-size: 14px; font-weight: 600;
            cursor: pointer; font-family: 'Outfit', sans-serif;
            transition: all 0.2s; text-decoration: none;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-back:hover { border-color: var(--border); color: var(--text); background: var(--surface2); }

        .status-bar {
            display: flex; align-items: center; justify-content: center;
            gap: 8px; margin-top: 24px; font-size: 12px; color: var(--text-muted);
        }
        .status-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--green); box-shadow: 0 0 6px var(--green);
            animation: blink 2s infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        @media (max-width: 480px) {
            .form-card { padding: 24px; }
        }
    </style>
</head>
<body>

<div class="bg-wrap">
    <div class="bg-grid"></div>
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="particles" id="particles"></div>
</div>

<div class="page">
    <div class="form-wrap">

        <a href="{{ route('login') }}" class="brand">
            <div class="brand-icon">🌿</div>
            <div>
                <div class="brand-name">AquaFlow</div>
                <div class="brand-tag">Irrigation OS</div>
            </div>
        </a>

        <div class="form-card">
            <div class="card-icon">🔐</div>
            <div class="card-title">Buat Password Baru</div>
            <div class="card-desc">Masukkan password baru kamu di bawah ini.</div>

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

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- Email (readonly) -->
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <input
                            class="form-input"
                            type="email" name="email"
                            value="{{ old('email', $email) }}"
                            readonly style="opacity:0.6;cursor:not-allowed"
                        >
                        <span class="input-icon">✉️</span>
                    </div>
                </div>

                <!-- Password baru -->
                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <div class="input-wrap">
                        <input
                            class="form-input @error('password') is-error @enderror"
                            type="password" id="password" name="password"
                            placeholder="Min. 8 karakter"
                            required oninput="cekPassword(this.value)"
                        >
                        <span class="input-icon">🔒</span>
                        <button type="button" class="toggle-pass" onclick="togglePass('password','btn1')" id="btn1">👁️</button>
                    </div>

                    <!-- Strength bar -->
                    <div class="pass-strength">
                        <div class="pass-strength-bar">
                            <div class="pass-strength-fill" id="strengthFill"></div>
                        </div>
                        <div class="pass-strength-text" id="strengthText"></div>
                    </div>

                    <!-- Syarat password -->
                    <div class="pass-rules">
                        <div class="rule-item" id="rule-len">
                            <div class="rule-dot"></div> Minimal 8 karakter
                        </div>
                        <div class="rule-item" id="rule-upper">
                            <div class="rule-dot"></div> Mengandung huruf kapital
                        </div>
                        <div class="rule-item" id="rule-num">
                            <div class="rule-dot"></div> Mengandung angka
                        </div>
                    </div>

                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi password -->
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-wrap">
                        <input
                            class="form-input"
                            type="password" id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password baru"
                            required oninput="cekKonfirmasi(this.value)"
                        >
                        <span class="input-icon">🔐</span>
                        <button type="button" class="toggle-pass" onclick="togglePass('password_confirmation','btn2')" id="btn2">👁️</button>
                    </div>
                    <div class="field-error" id="konfirmasiError" style="display:none">
                        ⚠️ Password tidak cocok
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    ✅ Simpan Password Baru
                </button>
            </form>

            <div class="divider">ingat password?</div>

            <a href="{{ route('login') }}" class="btn-back">
                ← Kembali ke Login
            </a>
        </div>

        <div class="status-bar">
            <div class="status-dot"></div>
            AquaFlow v2.0 · Sistem Irigasi Otomatis
        </div>

    </div>
</div>

<script>
    function togglePass(inputId, btnId) {
        const input = document.getElementById(inputId);
        const btn   = document.getElementById(btnId);
        input.type  = input.type === 'password' ? 'text' : 'password';
        btn.textContent = input.type === 'password' ? '👁️' : '🙈';
    }

    function cekPassword(pass) {
        const fill = document.getElementById('strengthFill');
        const text = document.getElementById('strengthText');

        // Update rules
        document.getElementById('rule-len').classList.toggle('ok', pass.length >= 8);
        document.getElementById('rule-upper').classList.toggle('ok', /[A-Z]/.test(pass));
        document.getElementById('rule-num').classList.toggle('ok', /[0-9]/.test(pass));

        // Strength score
        let score = 0;
        if (pass.length >= 8)  score++;
        if (pass.length >= 12) score++;
        if (/[A-Z]/.test(pass)) score++;
        if (/[0-9]/.test(pass)) score++;
        if (/[^A-Za-z0-9]/.test(pass)) score++;

        const levels = [
            { pct: '0%',   color: 'transparent', label: '' },
            { pct: '25%',  color: '#ef4444', label: '🔴 Terlalu lemah' },
            { pct: '50%',  color: '#f59e0b', label: '🟡 Cukup' },
            { pct: '75%',  color: '#22c55e', label: '🟢 Kuat' },
            { pct: '100%', color: '#2dd4bf', label: '💪 Sangat kuat!' },
        ];

        const lvl = levels[Math.min(score, 4)];
        fill.style.width      = lvl.pct;
        fill.style.background = lvl.color;
        text.textContent      = lvl.label;
        text.style.color      = lvl.color;

        // Cek konfirmasi juga
        const konfirmasi = document.getElementById('password_confirmation').value;
        if (konfirmasi) cekKonfirmasi(konfirmasi);
    }

    function cekKonfirmasi(val) {
        const pass  = document.getElementById('password').value;
        const error = document.getElementById('konfirmasiError');
        error.style.display = (val && val !== pass) ? 'block' : 'none';
    }

    // Partikel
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