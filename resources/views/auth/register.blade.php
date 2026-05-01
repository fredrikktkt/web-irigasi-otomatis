<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar — AquaFlow</title>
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

        /* ── BACKGROUND ── */
        .bg-wrap { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
        .bg-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(45,212,191,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(45,212,191,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .bg-orb {
            position: absolute; border-radius: 50%;
            filter: blur(80px); animation: orbFloat 8s ease-in-out infinite;
        }
        .bg-orb-1 {
            width: 450px; height: 450px;
            background: radial-gradient(circle, rgba(45,212,191,0.1), transparent 70%);
            top: -80px; right: -80px; animation-delay: 0s;
        }
        .bg-orb-2 {
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(34,197,94,0.08), transparent 70%);
            bottom: -60px; left: -60px; animation-delay: 4s;
        }
        @keyframes orbFloat {
            0%,100% { transform: translate(0,0) scale(1); }
            50% { transform: translate(20px,-20px) scale(1.05); }
        }

        .particles { position: absolute; inset: 0; overflow: hidden; }
        .particle {
            position: absolute; background: var(--teal); border-radius: 50%; opacity: 0;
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
            width: 100%; max-width: 480px;
            animation: cardIn 0.5s cubic-bezier(0.4,0,0.2,1) both;
        }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── HEADER ── */
        .form-header { text-align: center; margin-bottom: 36px; }
        .brand {
            display: inline-flex; align-items: center; gap: 12px;
            margin-bottom: 28px;
        }
        .brand-icon {
            width: 46px; height: 46px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            border-radius: 12px; display: flex; align-items: center;
            justify-content: center; font-size: 22px;
            box-shadow: 0 6px 20px rgba(34,197,94,0.3);
        }
        .brand-name { font-family: 'Syne', sans-serif; font-size: 24px; font-weight: 800; }
        .brand-tag { font-size: 10px; color: var(--text-dim); letter-spacing: 2px; text-transform: uppercase; }

        .form-title {
            font-family: 'Syne', sans-serif;
            font-size: 28px; font-weight: 800; margin-bottom: 6px;
        }
        .form-sub { font-size: 14px; color: var(--text-dim); }

        /* ── CARD FORM ── */
        .form-card {
            background: rgba(13,26,21,0.8);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 20px; padding: 32px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.4);
        }

        /* Error */
        .error-box {
            background: rgba(239,68,68,0.08);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 10px; padding: 12px 16px;
            font-size: 13px; color: var(--red);
            margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 10px;
        }

        /* Progress steps */
        .steps {
            display: flex; align-items: center; gap: 0;
            margin-bottom: 28px;
        }
        .step {
            flex: 1; text-align: center; position: relative;
        }
        .step-circle {
            width: 32px; height: 32px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; margin: 0 auto 6px;
            border: 2px solid var(--border); color: var(--text-muted);
            transition: all 0.3s; background: var(--surface2);
        }
        .step.active .step-circle {
            border-color: var(--green); color: var(--green);
            background: var(--green-glow);
            box-shadow: 0 0 12px rgba(34,197,94,0.2);
        }
        .step.done .step-circle {
            border-color: var(--green); background: var(--green); color: #fff;
        }
        .step-label { font-size: 11px; color: var(--text-muted); }
        .step.active .step-label { color: var(--green); }
        .step.done .step-label { color: var(--text-dim); }
        .step-line {
            flex: 0.5; height: 2px; background: var(--border);
            margin-top: -20px; transition: background 0.3s;
        }
        .step-line.done { background: var(--green); }

        /* Form fields */
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block; font-size: 11px; color: var(--text-dim);
            text-transform: uppercase; letter-spacing: 1.5px;
            margin-bottom: 7px; font-weight: 600;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%); font-size: 15px;
            color: var(--text-muted); pointer-events: none; transition: color 0.2s;
        }
        .form-input {
            width: 100%; padding: 12px 14px 12px 44px;
            background: var(--surface2); border: 1px solid var(--border);
            border-radius: 10px; color: var(--text); font-size: 14px;
            font-family: 'Outfit', sans-serif; outline: none; transition: all 0.2s;
        }
        .form-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(34,197,94,0.1);
            background: var(--surface);
        }
        .form-input:focus ~ .input-icon,
        .input-wrap:focus-within .input-icon { color: var(--green); }
        .form-input::placeholder { color: var(--text-muted); }

        /* Error field */
        .field-error { font-size: 12px; color: var(--red); margin-top: 5px; }
        .form-input.is-error { border-color: var(--red); }

        /* Password strength */
        .pass-strength { margin-top: 8px; }
        .pass-strength-bar {
            height: 4px; background: var(--border); border-radius: 2px; overflow: hidden;
        }
        .pass-strength-fill {
            height: 100%; width: 0%; border-radius: 2px;
            transition: width 0.3s, background 0.3s;
        }
        .pass-strength-text { font-size: 11px; color: var(--text-muted); margin-top: 4px; }

        /* Toggle password */
        .toggle-pass {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%); cursor: pointer;
            color: var(--text-muted); font-size: 15px;
            transition: color 0.2s; background: none; border: none; padding: 4px;
        }
        .toggle-pass:hover { color: var(--text-dim); }

        /* 2 kolom */
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        /* Terms */
        .terms-wrap {
            display: flex; align-items: flex-start; gap: 10px;
            margin-bottom: 20px; margin-top: 4px;
        }
        .terms-check { width: 16px; height: 16px; accent-color: var(--green); margin-top: 2px; flex-shrink: 0; }
        .terms-text { font-size: 13px; color: var(--text-dim); line-height: 1.5; }
        .terms-text a { color: var(--green); text-decoration: none; }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--green), var(--teal));
            border: none; border-radius: 10px; color: #fff;
            font-size: 15px; font-weight: 700; cursor: pointer;
            font-family: 'Outfit', sans-serif; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 20px rgba(34,197,94,0.3);
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(34,197,94,0.4); }
        .btn-submit:active { transform: translateY(0); }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 20px 0; color: var(--text-muted); font-size: 12px;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: var(--border);
        }

        /* Tombol login */
        .btn-login {
            width: 100%; padding: 13px;
            background: transparent; border: 1px solid var(--border);
            border-radius: 10px; color: var(--text); font-size: 14px; font-weight: 600;
            cursor: pointer; font-family: 'Outfit', sans-serif;
            transition: all 0.2s; text-decoration: none;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover { border-color: var(--green); color: var(--green); background: var(--green-glow); }

        /* Status bar */
        .status-bar {
            display: flex; align-items: center; justify-content: center;
            gap: 8px; margin-top: 24px;
            font-size: 12px; color: var(--text-muted);
        }
        .status-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--teal); box-shadow: 0 0 6px var(--teal);
            animation: blink 2s infinite;
        }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        @media (max-width: 480px) {
            .form-card { padding: 24px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .form-title { font-size: 24px; }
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

        <!-- HEADER -->
        <div class="form-header">
            <div class="brand">
                <div class="brand-icon">🌿</div>
                <div>
                    <div class="brand-name">AquaFlow</div>
                    <div class="brand-tag">Irrigation OS</div>
                </div>
            </div>
            <div class="form-title">Buat Akun Baru</div>
            <div class="form-sub">Bergabung dan mulai kelola irigasi otomatis kamu</div>
        </div>

        <!-- FORM CARD -->
        <div class="form-card">

            <!-- PROGRESS STEPS -->
            <div class="steps">
                <div class="step active" id="step1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Akun</div>
                </div>
                <div class="step-line" id="line1"></div>
                <div class="step active" id="step2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Password</div>
                </div>
                <div class="step-line" id="line2"></div>
                <div class="step" id="step3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Selesai</div>
                </div>
            </div>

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

            <!-- FORM REGISTER -->
            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                <!-- Nama -->
                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <div class="input-wrap">
                        <input
                            class="form-input @error('name') is-error @enderror"
                            type="text" id="name" name="name"
                            value="{{ old('name') }}"
                            placeholder="Nama kamu"
                            required autofocus
                        >
                        <span class="input-icon">👤</span>
                    </div>
                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <input
                            class="form-input @error('email') is-error @enderror"
                            type="email" id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="email@kebun.com"
                            required
                        >
                        <span class="input-icon">✉️</span>
                    </div>
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input
                            class="form-input @error('password') is-error @enderror"
                            type="password" id="password" name="password"
                            placeholder="Min. 8 karakter"
                            required oninput="cekKekuatanPassword(this.value)"
                        >
                        <span class="input-icon">🔒</span>
                        <button type="button" class="toggle-pass" onclick="togglePass('password','btn1')" id="btn1">👁️</button>
                    </div>
                    <!-- Password strength indicator -->
                    <div class="pass-strength">
                        <div class="pass-strength-bar">
                            <div class="pass-strength-fill" id="strengthFill"></div>
                        </div>
                        <div class="pass-strength-text" id="strengthText"></div>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <div class="input-wrap">
                        <input
                            class="form-input"
                            type="password" id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                        >
                        <span class="input-icon">🔐</span>
                        <button type="button" class="toggle-pass" onclick="togglePass('password_confirmation','btn2')" id="btn2">👁️</button>
                    </div>
                </div>

                <button type="submit" class="btn-submit" onclick="step3()">
                    ✨ Buat Akun Sekarang
                </button>
            </form>

            <div class="divider">sudah punya akun?</div>

            <!-- TOMBOL LOGIN -->
            <a href="{{ route('login') }}" class="btn-login">
                → Masuk ke Dashboard
            </a>

        </div>

        <div class="status-bar">
            <div class="status-dot"></div>
            AquaFlow v2.0 · Sistem Irigasi Otomatis
        </div>

    </div>
</div>

<script>
    // Toggle password
    function togglePass(inputId, btnId) {
        const input = document.getElementById(inputId);
        const btn   = document.getElementById(btnId);
        if (input.type === 'password') {
            input.type = 'text'; btn.textContent = '🙈';
        } else {
            input.type = 'password'; btn.textContent = '👁️';
        }
    }

    // Cek kekuatan password
    function cekKekuatanPassword(pass) {
        const fill = document.getElementById('strengthFill');
        const text = document.getElementById('strengthText');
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
        fill.style.width = lvl.pct;
        fill.style.background = lvl.color;
        text.textContent = lvl.label;
        text.style.color = lvl.color;
    }

    // Update step indicator saat submit
    function step3() {
        document.getElementById('step1').classList.add('done');
        document.getElementById('step2').classList.add('done');
        document.getElementById('step3').classList.add('active');
        document.getElementById('line1').classList.add('done');
        document.getElementById('line2').classList.add('done');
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