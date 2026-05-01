<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{background:#f0faf5;font-family:'Segoe UI',Arial,sans-serif;padding:24px 16px;color:#0d2b1e}
.wrap{max-width:560px;margin:0 auto}
.header{background:linear-gradient(135deg,#22c55e,#2dd4bf);border-radius:18px 18px 0 0;padding:36px 32px;text-align:center}
.logo-wrap{display:inline-flex;align-items:center;gap:12px;margin-bottom:8px}
.logo-icon{width:52px;height:52px;background:rgba(255,255,255,0.25);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;font-size:28px;border:2px solid rgba(255,255,255,0.4)}
.logo-name{font-size:26px;font-weight:800;color:#fff;font-family:Georgia,serif}
.logo-sub{font-size:10px;color:rgba(255,255,255,0.8);letter-spacing:3px;text-transform:uppercase;margin-top:3px}
.header-title{font-size:14px;color:rgba(255,255,255,0.9);margin-top:16px}
.body{background:#fff;padding:36px 32px;border-left:1px solid #c8e6d5;border-right:1px solid #c8e6d5}
.greeting{font-size:18px;font-weight:700;margin-bottom:12px}
.desc{font-size:15px;color:#4a7060;line-height:1.7;margin-bottom:28px}
.section-label{font-size:11px;color:#6aaa8e;text-transform:uppercase;letter-spacing:2px;font-weight:700;margin-bottom:12px}
.otp-box{background:linear-gradient(135deg,#f0faf5,#e6f5ee);border:2px dashed #22c55e;border-radius:14px;padding:24px 20px;text-align:center;margin-bottom:28px}
.otp-label-small{font-size:12px;color:#6aaa8e;margin-bottom:12px;font-weight:600}
.otp-number {
    font-size:32px;
    font-weight:800;
    color:#0d2b1e;
    font-family:'Courier New',monospace;
    letter-spacing:6px;
    text-align:center;
    margin-bottom:12px;
    padding:14px 20px;
    background:#fff;
    border:2px solid #22c55e;
    border-radius:14px;
    display:block;
    white-space:nowrap;
    box-shadow:0 4px 14px rgba(34,197,94,0.15);
}
.otp-expire{font-size:12px;color:#6aaa8e}
.otp-expire-badge{display:inline-block;padding:4px 10px;background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.3);border-radius:20px;font-size:11px;color:#22c55e;font-weight:600}
.or-divider{display:flex;align-items:center;gap:14px;margin:24px 0;color:#8fbfa8;font-size:13px;font-weight:600}
.or-divider::before,.or-divider::after{content:'';flex:1;height:1px;background:#e0f2ea}
.btn-wrap{text-align:center;margin-bottom:28px}
.btn{display:inline-block;padding:15px 36px;background:linear-gradient(135deg,#22c55e,#2dd4bf);color:#fff!important;text-decoration:none!important;border-radius:12px;font-size:15px;font-weight:700;box-shadow:0 4px 20px rgba(34,197,94,0.35)}
.btn-desc{font-size:12px;color:#8fbfa8;margin-top:10px;line-height:1.5}
.btn-url{font-size:11px;color:#8fbfa8;word-break:break-all;margin-top:8px;background:#f0faf5;padding:10px 14px;border-radius:8px;border:1px solid #e0f2ea;font-family:monospace;text-align:left}
.warning-box{background:#fffbeb;border:1px solid #fcd34d;border-left:4px solid #f59e0b;border-radius:10px;padding:14px 16px;margin-bottom:20px;font-size:13px;color:#92400e;line-height:1.6}
.warning-title{font-weight:700;margin-bottom:4px;font-size:14px}
.security-box{background:#f0faf5;border:1px solid #c8e6d5;border-radius:10px;padding:16px 18px;margin-bottom:20px}
.security-title{font-size:12px;font-weight:700;color:#3a7a58;margin-bottom:10px;text-transform:uppercase;letter-spacing:1px}
.security-item{font-size:13px;color:#4a7060;margin-bottom:6px;padding-left:20px;position:relative;line-height:1.5}
.security-item::before{content:'✓';position:absolute;left:0;color:#22c55e;font-weight:700}
.not-me{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:14px 16px;font-size:13px;color:#991b1b;line-height:1.6}
.not-me-title{font-weight:700;margin-bottom:4px}
.footer{background:#0d2b1e;border-radius:0 0 18px 18px;padding:28px 32px;text-align:center}
.footer-logo{display:inline-flex;align-items:center;gap:8px;margin-bottom:14px}
.footer-logo-icon{width:30px;height:30px;background:linear-gradient(135deg,#22c55e,#2dd4bf);border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px}
.footer-logo-name{font-size:16px;font-weight:800;color:#e2f0eb;font-family:Georgia,serif}
.footer-text{font-size:12px;color:#5a9a7a;line-height:1.7;margin-bottom:10px}
.footer-divider{height:1px;background:#1a3328;margin:14px 0}
.footer-copy{font-size:11px;color:#2d5443}
</style>
</head>
<body>
<div class="wrap">
    <div class="header">
        <div class="logo-wrap">
            <div class="logo-icon">🌿</div>
            <div>
                <div class="logo-name">AquaFlow</div>
                <div class="logo-sub">Irrigation OS</div>
            </div>
        </div>
        <div class="header-title">🔐 Permintaan Reset Password</div>
    </div>
    <div class="body">
        <div class="greeting">Halo! 👋</div>
        <p class="desc">Kami menerima permintaan untuk mereset password akun <strong>AquaFlow</strong> kamu. Gunakan salah satu cara di bawah ini — kode OTP atau klik tombol link langsung.</p>

        <div class="section-label">🔢 Cara 1 — Masukkan Kode OTP</div>
        <div class="otp-box">
            <div class="otp-label-small">Kode verifikasi kamu adalah:</div>
           <div class="otp-number">{{ $otp }}</div>
            <div class="otp-expire">
                <span class="otp-expire-badge">⏱️ Berlaku 15 menit</span>
                &nbsp;·&nbsp; Jangan bagikan ke siapapun
            </div>
        </div>

        <div class="or-divider">atau</div>

        <div class="section-label">🔗 Cara 2 — Klik Tombol di Bawah</div>
        <div class="btn-wrap">
            <a href="{{ url('/reset-password/link/'.$token) }}" class="btn">🔐 Buat Password Baru Sekarang →</a>
            <div class="btn-desc">Link hanya bisa digunakan <strong>1 kali</strong> · Berlaku <strong>15 menit</strong></div>
            <div class="btn-url">{{ url('/reset-password/link/'.$token) }}</div>
        </div>

        <div class="warning-box">
            <div class="warning-title">⚠️ Perhatian!</div>
            Jangan berikan kode OTP atau klik link ini kepada siapapun. Kami tidak pernah meminta kode OTP kamu.
        </div>

        <div class="security-box">
            <div class="security-title">🛡️ Informasi Keamanan</div>
            <div class="security-item">Kode OTP & Link kadaluarsa dalam 15 menit</div>
            <div class="security-item">Link hanya bisa digunakan 1 kali saja</div>
            <div class="security-item">Kode OTP maksimal 5 kali percobaan</div>
            <div class="security-item">Semua token dihapus otomatis setelah password berhasil diubah</div>
        </div>

        <div class="not-me">
            <div class="not-me-title">🤔 Bukan kamu yang minta?</div>
            Abaikan email ini, password kamu tidak akan berubah.
        </div>
    </div>
    <div class="footer">
        <div class="footer-logo">
            <div class="footer-logo-icon">🌿</div>
            <div class="footer-logo-name">AquaFlow</div>
        </div>
        <div class="footer-text">Email ini dikirim secara otomatis oleh sistem AquaFlow.<br>Mohon jangan membalas email ini.</div>
        <div class="footer-divider"></div>
        <div class="footer-copy">© {{ date('Y') }} AquaFlow Irrigation OS · Semua hak dilindungi</div>
    </div>
</div>
</body>
</html>
