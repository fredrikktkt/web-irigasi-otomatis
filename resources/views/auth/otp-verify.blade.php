<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi OTP — AquaFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* sama dengan style login sebelumnya */
        *, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
        :root {
            --green:#22c55e; --teal:#2dd4bf; --green-glow:rgba(34,197,94,0.15);
            --bg:#060e0b; --surface:#0d1a15; --surface2:#132018;
            --border:#1a3328; --text:#e2f0eb; --text-dim:#5a9a7a;
            --text-muted:#243d30; --red:#ef4444;
        }
        html,body { min-height:100vh; background:var(--bg); color:var(--text); font-family:'Outfit',sans-serif; }
        .bg-wrap { position:fixed; inset:0; z-index:0; overflow:hidden; }
        .bg-grid { position:absolute; inset:0; background-image:linear-gradient(rgba(34,197,94,0.03) 1px,transparent 1px),linear-gradient(90deg,rgba(34,197,94,0.03) 1px,transparent 1px); background-size:40px 40px; }
        .bg-orb { position:absolute; border-radius:50%; filter:blur(90px); }
        .bg-orb-1 { width:500px; height:500px; background:radial-gradient(circle,rgba(34,197,94,0.08),transparent 70%); top:-150px; left:50%; transform:translateX(-50%); }
        .page { position:relative; z-index:1; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:40px 20px; }
        .form-wrap { width:100%; max-width:420px; animation:cardIn 0.5s ease both; }
        @keyframes cardIn { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
        .brand { display:flex; align-items:center; justify-content:center; gap:12px; margin-bottom:28px; text-decoration:none; }
        .brand-icon { width:42px; height:42px; background:linear-gradient(135deg,var(--green),var(--teal)); border-radius:11px; display:flex; align-items:center; justify-content:center; font-size:20px; box-shadow:0 6px 20px rgba(34,197,94,0.3); }
        .brand-name { font-family:'Syne',sans-serif; font-size:22px; font-weight:800; color:var(--text); }
        .form-card { background:rgba(13,26,21,0.85); backdrop-filter:blur(20px); border:1px solid var(--border); border-radius:20px; padding:36px; box-shadow:0 24px 60px rgba(0,0,0,0.4); }
        .card-icon { width:72px; height:72px; margin:0 auto 20px; background:linear-gradient(135deg,rgba(34,197,94,0.15),rgba(45,212,191,0.1)); border:1px solid rgba(34,197,94,0.2); border-radius:20px; display:flex; align-items:center; justify-content:center; font-size:32px; animation:iconPulse 3s ease-in-out infinite; }
        @keyframes iconPulse { 0%,100%{box-shadow:0 0 0 0 rgba(34,197,94,0.2)} 50%{box-shadow:0 0 0 12px rgba(34,197,94,0)} }
        .card-title { font-family:'Syne',sans-serif; font-size:24px; font-weight:800; text-align:center; margin-bottom:8px; }
        .card-desc { font-size:14px; color:var(--text-dim); text-align:center; line-height:1.6; margin-bottom:28px; }
        .email-badge { display:inline-flex; align-items:center; gap:6px; padding:6px 14px; background:var(--green-glow); border:1px solid rgba(34,197,94,0.2); border-radius:20px; font-size:13px; color:var(--green); font-weight:600; margin:0 auto 24px; display:flex; justify-content:center; }
        .error-box { background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.25); border-radius:10px; padding:12px 16px; font-size:13px; color:var(--red); margin-bottom:20px; }
        .success-box { background:rgba(34,197,94,0.08); border:1px solid rgba(34,197,94,0.25); border-radius:10px; padding:12px 16px; font-size:13px; color:var(--green); margin-bottom:20px; }

        /* OTP INPUT BOXES */
        .otp-wrap { display:flex; gap:10px; justify-content:center; margin-bottom:24px; }
        .otp-input {
            width:52px; height:60px; text-align:center;
            font-size:24px; font-weight:800; font-family:'Syne',sans-serif;
            background:var(--surface2); border:2px solid var(--border);
            border-radius:12px; color:var(--text); outline:none;
            transition:all 0.2s; caret-color:var(--green);
        }
        .otp-input:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(34,197,94,0.15); background:var(--surface); }
        .otp-input.filled { border-color:rgba(34,197,94,0.4); background:rgba(34,197,94,0.05); }
        .otp-input.error { border-color:var(--red); }

        /* Timer */
        .timer-wrap { text-align:center; margin-bottom:20px; }
        .timer { font-size:13px; color:var(--text-dim); }
        .timer strong { color:var(--green); font-family:monospace; font-size:16px; }
        .timer.expired { color:var(--red); }
        .timer.expired strong { color:var(--red); }

        .btn-submit { width:100%; padding:14px; background:linear-gradient(135deg,var(--green),var(--teal)); border:none; border-radius:10px; color:#fff; font-size:15px; font-weight:700; cursor:pointer; font-family:'Outfit',sans-serif; transition:all 0.2s; box-shadow:0 4px 20px rgba(34,197,94,0.3); }
        .btn-submit:hover { transform:translateY(-1px); }
        .btn-submit:disabled { opacity:0.4; cursor:not-allowed; transform:none; }
        .divider { display:flex; align-items:center; gap:12px; margin:16px 0; color:var(--text-muted); font-size:12px; }
        .divider::before,.divider::after { content:''; flex:1; height:1px; background:var(--border); }
        .btn-resend { width:100%; padding:12px; background:transparent; border:1px solid var(--border); border-radius:10px; color:var(--text-dim); font-size:14px; font-weight:600; cursor:pointer; font-family:'Outfit',sans-serif; transition:all 0.2s; }
        .btn-resend:hover:not(:disabled) { border-color:var(--green); color:var(--green); }
        .btn-resend:disabled { opacity:0.4; cursor:not-allowed; }
        .link-kecil { text-align:center; margin-top:16px; font-size:13px; color:var(--text-muted); }
        .link-kecil a { color:var(--green); text-decoration:none; }
        .status-bar { display:flex; align-items:center; justify-content:center; gap:8px; margin-top:24px; font-size:12px; color:var(--text-muted); }
        .status-dot { width:7px; height:7px; border-radius:50%; background:var(--green); box-shadow:0 0 6px var(--green); animation:blink 2s infinite; }
        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }
    </style>
</head>
<body>
<div class="bg-wrap">
    <div class="bg-grid"></div>
    <div class="bg-orb bg-orb-1"></div>
</div>

<div class="page">
    <div class="form-wrap">
        <a href="{{ route('login') }}" class="brand">
            <div class="brand-icon">🌿</div>
            <div class="brand-name">AquaFlow</div>
        </a>

        <div class="form-card">
            <div class="card-icon">📱</div>
            <div class="card-title">Verifikasi OTP</div>
            <div class="card-desc">Masukkan kode 6 digit yang dikirim ke:</div>
            <div class="email-badge">✉️ {{ $email }}</div>

            @if ($errors->any())
                <div class="error-box">
                    ⚠️ @foreach($errors->all() as $e) {{ $e }} @endforeach
                </div>
            @endif

            @if(session('success'))
                <div class="success-box">✅ {{ session('success') }}</div>
            @endif

            <!-- FORM OTP -->
            <form method="POST" action="{{ route('password.otp.verify') }}" id="otpForm">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="otp" id="otpHidden">

                <!-- 6 kotak OTP -->
                <div class="otp-wrap">
                    @for($i = 1; $i <= 6; $i++)
                        <input type="text" class="otp-input" maxlength="1"
                               inputmode="numeric" pattern="[0-9]"
                               id="otp{{ $i }}" autocomplete="off">
                    @endfor
                </div>

                <!-- Timer countdown -->
                <div class="timer-wrap">
                    <div class="timer" id="timerText">
                        Kode berlaku selama <strong id="timerCount">15:00</strong>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn" disabled>
                    Verifikasi Kode OTP →
                </button>
            </form>

            <div class="divider">belum dapat kode?</div>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit" class="btn-resend" id="resendBtn">
                    🔄 Kirim Ulang Kode
                </button>
            </form>

            <div class="link-kecil">
                <a href="{{ route('password.request') }}">← Ganti email</a>
            </div>
        </div>

        <div class="status-bar">
            <div class="status-dot"></div>
            AquaFlow v2.0 · Sistem Irigasi Otomatis
        </div>
    </div>
</div>

<script>
    // ── OTP INPUT LOGIC ──
    const inputs = document.querySelectorAll('.otp-input');
    const hiddenInput = document.getElementById('otpHidden');
    const submitBtn = document.getElementById('submitBtn');

    inputs.forEach((input, i) => {
        input.addEventListener('input', (e) => {
            // Hanya angka
            input.value = input.value.replace(/[^0-9]/g, '');
            if (input.value) {
                input.classList.add('filled');
                // Pindah ke kotak berikutnya
                if (i < inputs.length - 1) inputs[i + 1].focus();
            } else {
                input.classList.remove('filled');
            }
            updateOtp();
        });

        input.addEventListener('keydown', (e) => {
            // Backspace — pindah ke kotak sebelumnya
            if (e.key === 'Backspace' && !input.value && i > 0) {
                inputs[i - 1].focus();
                inputs[i - 1].value = '';
                inputs[i - 1].classList.remove('filled');
                updateOtp();
            }
            // Paste
            if (e.key === 'v' && (e.ctrlKey || e.metaKey)) return;
        });

        // Handle paste langsung
        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            pasted.split('').forEach((char, j) => {
                if (inputs[j]) {
                    inputs[j].value = char;
                    inputs[j].classList.add('filled');
                }
            });
            if (inputs[pasted.length - 1]) inputs[pasted.length - 1].focus();
            updateOtp();
        });
    });

    function updateOtp() {
        const otp = Array.from(inputs).map(i => i.value).join('');
        hiddenInput.value = otp;
        submitBtn.disabled = otp.length !== 6;
    }

    // ── TIMER COUNTDOWN 15 MENIT ──
    let totalDetik = 15 * 60;
    const timerEl  = document.getElementById('timerCount');
    const timerText = document.getElementById('timerText');

    const timer = setInterval(() => {
        totalDetik--;
        const menit = Math.floor(totalDetik / 60).toString().padStart(2, '0');
        const detik = (totalDetik % 60).toString().padStart(2, '0');
        timerEl.textContent = `${menit}:${detik}`;

        if (totalDetik <= 0) {
            clearInterval(timer);
            timerText.className = 'timer expired';
            timerText.innerHTML = '⚠️ Kode sudah <strong>kadaluarsa</strong>. Minta kode baru.';
            submitBtn.disabled = true;
            inputs.forEach(i => { i.disabled = true; i.classList.add('error'); });
        } else if (totalDetik <= 60) {
            timerText.className = 'timer expired';
        }
    }, 1000);

    // Focus ke kotak pertama
    inputs[0].focus();
</script>
</body>
</html>