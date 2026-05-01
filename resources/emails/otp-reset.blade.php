<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Password — AquaFlow</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        background: #f0faf5;
        font-family: 'Segoe UI', Arial, sans-serif;
        margin: 0; padding: 24px 16px;
        color: #0d2b1e;
    }
    .wrap { max-width: 560px; margin: 0 auto; }

    /* ── HEADER ── */
    .header {
        background: linear-gradient(135deg, #22c55e 0%, #2dd4bf 100%);
        border-radius: 18px 18px 0 0;
        padding: 36px 32px 32px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .header::before {
        content: '';
        position: absolute; inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M0 0h40v40H0z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .logo-wrap {
        position: relative; z-index: 1;
        display: inline-flex; align-items: center;
        gap: 12px; margin-bottom: 8px;
    }
    .logo-icon {
        width: 52px; height: 52px;
        background: rgba(255,255,255,0.25);
        border-radius: 14px;
        display: inline-flex; align-items: center;
        justify-content: center;
        font-size: 28px;
        border: 2px solid rgba(255,255,255,0.4);
    }
    .logo-text { text-align: left; }
    .logo-name {
        font-size: 26px; font-weight: 800;
        color: #ffffff; letter-spacing: -0.5px;
        font-family: Georgia, serif;
        line-height: 1;
    }
    .logo-sub {
        font-size: 10px; color: rgba(255,255,255,0.8);
        letter-spacing: 3px; text-transform: uppercase;
        margin-top: 3px;
    }
    .header-title {
        position: relative; z-index: 1;
        font-size: 14px; color: rgba(255,255,255,0.9);
        margin-top: 16px; letter-spacing: 0.5px;
    }

    /* ── BODY ── */
    .body {
        background: #ffffff;
        padding: 36px 32px;
        border-left: 1px solid #c8e6d5;
        border-right: 1px solid #c8e6d5;
    }

    .greeting {
        font-size: 18px; font-weight: 700;
        color: #0d2b1e; margin-bottom: 12px;
    }
    .desc {
        font-size: 15px; color: #4a7060;
        line-height: 1.7; margin-bottom: 28px;
    }

    /* DIVIDER SECTION */
    .section-label {
        font-size: 11px; color: #6aaa8e;
        text-transform: uppercase; letter-spacing: 2px;
        font-weight: 700; margin-bottom: 12px;
        display: flex; align-items: center; gap: 8px;
    }
    .section-label::after {
        content: ''; flex: 1; height: 1px; background: #e0f2ea;
    }

    /* OTP BOX */
    .otp-box {
        background: linear-gradient(135deg, #f0faf5, #e6f5ee);
        border: 2px dashed #22c55e;
        border-radius: 14px;
        padding: 24px 20px;
        text-align: center;
        margin-bottom: 28px;
    }
    .otp-label-small {
        font-size: 12px; color: #6aaa8e;
        margin-bottom: 12px; font-weight: 600;
    }
    .otp-digits {
        display: inline-flex; gap: 8px;
        justify-content: center; margin-bottom: 12px;
    }
    .otp-digit {
        width: 46px; height: 54px;
        background: #ffffff;
        border: 2px solid #22c55e;
        border-radius: 10px;
        font-size: 26px; font-weight: 800;
        color: #0d2b1e;
        display: inline-flex; align-items: center; justify-content: center;
        font-family: 'Courier New', monospace;
        box-shadow: 0 2px 8px rgba(34,197,94,0.15);
    }
    .otp-expire {
        font-size: 12px; color: #6aaa8e;
        display: flex; align-items: center; justify-content: center; gap: 6px;
    }
    .otp-expire-badge {
        display: inline-block; padding: 4px 10px;
        background: rgba(34,197,94,0.1);
        border: 1px solid rgba(34,197,94,0.3);
        border-radius: 20px; font-size: 11px;
        color: #22c55e; font-weight: 600;
    }

    /* DIVIDER OR */
    .or-divider {
        display: flex; align-items: center; gap: 14px;
        margin: 24px 0; color: #8fbfa8; font-size: 13px; font-weight: 600;
    }
    .or-divider::before, .or-divider::after {
        content: ''; flex: 1; height: 1px; background: #e0f2ea;
    }

    /* LINK BUTTON */
    .btn-wrap { text-align: center; margin-bottom: 28px; }
    .btn {
        display: inline-block; padding: 15px 36px;
        background: linear-gradient(135deg, #22c55e, #2dd4bf);
        color: #ffffff !important;
        text-decoration: none !important;
        border-radius: 12px; font-size: 15px; font-weight: 700;
        box-shadow: 0 4px 20px rgba(34,197,94,0.35);
        letter-spacing: 0.3px;
    }
    .btn-desc {
        font-size: 12px; color: #8fbfa8;
        margin-top: 10px; line-height: 1.5;
    }
    .btn-url {
        font-size: 11px; color: #8fbfa8;
        word-break: break-all; margin-top: 8px;
        background: #f0faf5; padding: 10px 14px;
        border-radius: 8px; border: 1px solid #e0f2ea;
        font-family: monospace; text-align: left;
    }

    /* WARNING BOX */
    .warning-box {
        background: #fffbeb;
        border: 1px solid #fcd34d;
        border-left: 4px solid #f59e0b;
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 20px;
        font-size: 13px; color: #92400e; line-height: 1.6;
    }
    .warning-title { font-weight: 700; margin-bottom: 4px; font-size: 14px; }

    /* SECURITY INFO */
    .security-box {
        background: #f0faf5;
        border: 1px solid #c8e6d5;
        border-radius: 10px;
        padding: 16px 18px;
        margin-bottom: 20px;
    }
    .security-title {
        font-size: 12px; font-weight: 700; color: #3a7a58;
        margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px;
    }
    .security-item {
        font-size: 13px; color: #4a7060;
        margin-bottom: 6px; padding-left: 20px; position: relative;
        line-height: 1.5;
    }
    .security-item::before {
        content: '✓';
        position: absolute; left: 0;
        color: #22c55e; font-weight: 700;
    }

    /* TIDAK MINTA? */
    .not-me {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 13px; color: #991b1b; line-height: 1.6;
    }
    .not-me-title { font-weight: 700; margin-bottom: 4px; }

    /* ── FOOTER ── */
    .footer {
        background: #0d2b1e;
        border-radius: 0 0 18px 18px;
        padding: 28px 32px;
        text-align: center;
    }
    .footer-logo {
        display: inline-flex; align-items: center; gap: 8px;
        margin-bottom: 14px;
    }
    .footer-logo-icon {
        width: 30px; height: 30px;
        background: linear-gradient(135deg, #22c55e, #2dd4bf);
        border-radius: 8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 14px;
    }
    .footer-logo-name {
        font-size: 16px; font-weight: 800; color: #e2f0eb;
        font-family: Georgia, serif;
    }
    .footer-text {
        font-size: 12px; color: #5a9a7a; line-height: 1.7; margin-bottom: 10px;
    }
    .footer-divider {
        height: 1px; background: #1a3328; margin: 14px 0;
    }
    .footer-copy {
        font-size: 11px; color: #2d5443;
    }
    .footer-links { margin-top: 8px; }
    .footer-links a {
        color: #3a7a58 !important; text-decoration: none;
        font-size: 11px; margin: 0 8px;
    }

    /* RESPONSIVE */
    @media (max-width: 480px) {
        body { padding: 12px 8px; }
        .header { padding: 28px 20px; }
        .body { padding: 24px 20px; }
        .footer { padding: 20px; }
        .otp-digit { width: 38px; height: 46px; font-size: 22px; }
    }
</style>
</head>
<body>
<div class="wrap">

    <!-- ── HEADER ── -->
    <div class="header">
        <div class="logo-wrap">
            <div class="logo-icon">🌿</div>
            <div class="logo-text">
                <div class="logo-name">AquaFlow</div>
                <div class="logo-sub">Irrigation OS</div>
            </div>
        </div>
        <div class="header-title">🔐 Permintaan Reset Password</div>
    </div>

    <!-- ── BODY ── -->
    <div class="body">

        <div class="greeting">Halo! 👋</div>
        <p class="desc">
            Kami menerima permintaan untuk mereset password akun <strong>AquaFlow</strong> kamu.
            Gunakan salah satu cara di bawah ini — kode OTP atau klik tombol link langsung.
            Pilih yang paling mudah buat kamu!
        </p>

        <!-- ── CARA 1: OTP ── -->
        <div class="section-label">🔢 Cara 1 — Masukkan Kode OTP</div>
        <div class="otp-box">
            <div class="otp-label-small">Kode verifikasi kamu adalah:</div>
            <div class="otp-digits">
                @foreach(str_split($otp) as $digit)
                    <div class="otp-digit">{{ $digit }}</div>
                @endforeach
            </div>
            <div class="otp-expire">
                <span class="otp-expire-badge">⏱️ Berlaku 15 menit</span>
                &nbsp;·&nbsp;
                <span>Jangan bagikan ke siapapun</span>
            </div>
        </div>

        <div class="or-divider">atau</div>

        <!-- ── CARA 2: LINK ── -->
        <div class="section-label">🔗 Cara 2 — Klik Tombol di Bawah</div>
        <div class="btn-wrap">
            <a href="{{ url('/reset-password/link/'.$token) }}" class="btn">
                🔐 Buat Password Baru Sekarang →
            </a>
            <div class="btn-desc">
                Link ini hanya bisa digunakan <strong>1 kali</strong> dan berlaku selama <strong>15 menit</strong>
            </div>
            <div class="btn-url">
                {{ url('/reset-password/link/'.$token) }}
            </div>
        </div>

        <!-- ── WARNING ── -->
        <div class="warning-box">
            <div class="warning-title">⚠️ Perhatian!</div>
            Jangan berikan kode OTP atau klik link ini kepada siapapun, termasuk yang mengaku
            sebagai tim AquaFlow. Kami tidak pernah meminta kode OTP kamu.
        </div>

        <!-- ── KEAMANAN ── -->
        <div class="security-box">
            <div class="security-title">🛡️ Informasi Keamanan</div>
            <div class="security-item">Kode OTP & Link kadaluarsa dalam 15 menit</div>
            <div class="security-item">Link hanya bisa digunakan 1 kali saja</div>
            <div class="security-item">Kode OTP maksimal 5 kali percobaan</div>
            <div class="security-item">Semua token dihapus otomatis setelah password berhasil diubah</div>
            <div class="security-item">Maksimal 3 permintaan reset per jam per akun</div>
        </div>

        <!-- ── TIDAK MINTA? ── -->
        <div class="not-me">
            <div class="not-me-title">🤔 Bukan kamu yang minta?</div>
            Abaikan email ini, password kamu tidak akan berubah. Jika kamu merasa ada
            yang mencoba masuk ke akun kamu, segera hubungi admin sistem.
        </div>

    </div>

    <!-- ── FOOTER ── -->
    <div class="footer">
        <div class="footer-logo">
            <div class="footer-logo-icon">🌿</div>
            <div class="footer-logo-name">AquaFlow</div>
        </div>
        <div class="footer-text">
            Email ini dikirim secara otomatis oleh sistem AquaFlow.<br>
            Mohon jangan membalas email ini karena tidak akan terbaca.
        </div>
        <div class="footer-divider"></div>
        <div class="footer-copy">
            © {{ date('Y') }} AquaFlow Irrigation OS · Semua hak dilindungi
        </div>
        <div class="footer-links">
            <a href="#">Kebijakan Privasi</a>
            <a href="#">Hubungi Admin</a>
        </div>
    </div>

</div>
</body>
</html>