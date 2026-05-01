<x-app-layout>

<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

@php
    // Langsung ambil nama dari session yang dibuat saat login. 
    // Jika kosong, gunakan 'Operator'
    $displayName = session('user_label', 'Operator');
    
    // Ambil huruf pertama untuk logo/avatar bundar di pojok
    $initial = strtoupper(substr($displayName, 0, 1));
@endphp

<style>
/* ═══════════════════════════════════════
   VARIABEL TEMA
═══════════════════════════════════════ */
:root {
    --bg: #080f0d; --bg2: #0d1a16; --surface: #111f1a;
    --surface2: #172820; --surface3: #1d3028;
    --border: #1f3a30; --border2: #254539;
    --text: #e2f0eb; --text-dim: #6aaa8e; --text-muted: #2d5443;
    --shadow: rgba(0,0,0,0.5);
    --nav-bg: #0d1a16;

    --green: #22c55e; --green-dim: #15803d; --green-glow: rgba(34,197,94,0.15);
    --teal: #2dd4bf; --amber: #f59e0b; --red: #ef4444; --blue: #38bdf8;
    --radius: 14px; --radius-sm: 8px;
    --font-display: 'Syne', sans-serif;
    --font-body: 'Outfit', sans-serif;
    --transition: all 0.25s cubic-bezier(0.4,0,0.2,1);
}

[data-theme="dark"] {
    --bg: #080f0d; --bg2: #0d1a16; --surface: #111f1a;
    --surface2: #172820; --surface3: #1d3028;
    --border: #1f3a30; --border2: #254539;
    --text: #e2f0eb; --text-dim: #6aaa8e; --text-muted: #2d5443;
    --shadow: rgba(0,0,0,0.5);
    --nav-bg: #0d1a16;
}

[data-theme="light"] {
    --bg: #f0faf5; --bg2: #e6f5ee; --surface: #ffffff;
    --surface2: #f0faf5; --surface3: #e0f2ea;
    --border: #c8e6d5; --border2: #b0d9c2;
    --text: #0d2b1e; --text-dim: #3a7a58; --text-muted: #8fbfa8;
    --shadow: rgba(0,0,0,0.08);
    --nav-bg: #ffffff;
}

/* ═══════════════════════════════════════
   RESET & BASE
═══════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body, html {
    background: var(--bg) !important;
    color: var(--text);
    font-family: var(--font-body);
    min-height: 100vh;
    transition: background 0.3s, color 0.3s;
    max-width: 100vw;
    overflow-x: hidden;
}

/* ═══════════════════════════════════════
   LAYOUT UTAMA
═══════════════════════════════════════ */
.app-wrap { 
    display: flex; 
    min-height: 100vh; 
    width: 100%;
    max-width: 100vw;
    overflow-x: hidden;
    background: var(--bg);
    color: var(--text);
    position: relative;
    z-index: 50; 
}

/* ═══════════════════════════════════════
   SIDEBAR
═══════════════════════════════════════ */
.sidebar {
    width: 250px; 
    height: 100vh; 
    height: 100dvh; /* PERBAIKAN: Menyesuaikan layar HP secara akurat */
    background: var(--nav-bg);
    border-right: 1px solid var(--border);
    display: flex; flex-direction: column;
    position: fixed; top: 0; left: 0; bottom: 0;
    z-index: 400; 
    transition: var(--transition);
    overflow: hidden; /* PERBAIKAN: Sidebar utama tidak boleh di-scroll agar footer menempel */
}

.sidebar-logo {
    display: flex; align-items: center; gap: 12px;
    padding: 24px 20px 20px;
    border-bottom: 1px solid var(--border);
}
.logo-icon {
    width: 42px; height: 42px;
    background: linear-gradient(135deg, var(--green), var(--teal));
    border-radius: 12px; display: flex; align-items: center;
    justify-content: center; font-size: 20px;
    box-shadow: 0 4px 14px var(--green-glow);
    flex-shrink: 0;
}
.logo-text { font-family: var(--font-display); font-size: 20px; font-weight: 800; }
.logo-sub { font-size: 10px; color: var(--text-dim); letter-spacing: 2px; text-transform: uppercase; margin-top: 1px; }

.nav-wrap { 
    padding: 16px 12px; 
    flex: 1 1 auto; /* PERBAIKAN: Membiarkan area menu memanjang */
    overflow-y: auto; /* PERBAIKAN: HANYA menu yang bisa di-scroll */
}
.nav-label {
    font-size: 10px; color: var(--text-muted); letter-spacing: 2px;
    text-transform: uppercase; padding: 8px 10px 6px;
    font-family: var(--font-display); font-weight: 700;
}
.nav-item {
    display: flex; align-items: center; gap: 12px;
    padding: 11px 12px; border-radius: var(--radius-sm);
    cursor: pointer; font-size: 14px; color: var(--text-dim);
    transition: var(--transition); margin-bottom: 2px;
    font-weight: 500; position: relative;
    border: 1px solid transparent;
}
.nav-item:hover { background: var(--surface2); color: var(--text); }
.nav-item.active {
    background: var(--green-glow); color: var(--green);
    border-color: rgba(34,197,94,0.2);
}
.nav-item.active::before {
    content: ''; position: absolute; left: 0; top: 8px; bottom: 8px;
    width: 3px; background: var(--green); border-radius: 0 3px 3px 0;
}
.nav-icon { font-size: 17px; width: 22px; text-align: center; flex-shrink: 0; }

.sidebar-footer { 
    padding: 16px; 
    border-top: 1px solid var(--border); 
    background: var(--nav-bg); /* PERBAIKAN: Background solid agar tidak tembus pandang */
}
.controls-row { display: flex; gap: 8px; margin-bottom: 10px; }
.ctrl-btn {
    flex: 1; padding: 8px 6px; background: var(--surface2);
    border: 1px solid var(--border); border-radius: var(--radius-sm);
    color: var(--text-dim); font-size: 12px; cursor: pointer;
    transition: var(--transition); text-align: center; font-weight: 600;
    font-family: var(--font-body);
}
.ctrl-btn:hover { border-color: var(--green); color: var(--green); }
.ctrl-btn.active { background: var(--green-glow); color: var(--green); border-color: rgba(34,197,94,0.3); }

.user-card {
    display: flex; align-items: center; gap: 10px;
    padding: 12px; background: var(--surface2);
    border-radius: var(--radius-sm); border: 1px solid var(--border);
    margin-top: 10px;
}
.user-avatar {
    width: 34px; height: 34px; min-width: 34px;
    background: linear-gradient(135deg, var(--green-dim), var(--green));
    border-radius: 8px; display: flex; align-items: center;
    justify-content: center; font-weight: 700; color: #fff; font-size: 14px;
}
.user-name { font-size: 13px; font-weight: 600; }
.user-role { font-size: 11px; color: var(--text-dim); }
.logout-btn {
    background: none; border: none; color: var(--text-muted);
    cursor: pointer; font-size: 16px; margin-left: auto; padding: 4px;
    transition: var(--transition); flex-shrink: 0;
}
.logout-btn:hover { color: var(--red); transform: scale(1.1); }

/* ═══════════════════════════════════════
   TOPBAR MOBILE
═══════════════════════════════════════ */
.topbar-mobile {
    display: none;
    position: fixed; top: 0; left: 0; right: 0; height: 60px;
    background: var(--nav-bg); border-bottom: 1px solid var(--border);
    z-index: 300;
    padding: 0 10px; align-items: center; justify-content: space-between;
}
.topbar-logo {
    display: flex; align-items: center; gap: 8px;
    flex: 1; min-width: 0; /* supaya bisa shrink */
}
.topbar-logo-icon {
    width: 30px; height: 30px; min-width: 30px;
    background: linear-gradient(135deg, var(--green), var(--teal));
    border-radius: 8px; display: flex; align-items: center;
    justify-content: center; font-size: 14px;
}
.topbar-logo-name {
    font-family: var(--font-display); font-size: 15px; font-weight: 800;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.topbar-actions {
    display: flex; gap: 6px; align-items: center;
    flex-shrink: 0; margin-left: 8px;
}
.topbar-btn {
    width: 32px; height: 32px; background: var(--surface2);
    border: 1px solid var(--border); border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 13px; transition: var(--transition);
    text-decoration: none; flex-shrink: 0;
}
.topbar-btn:hover { border-color: var(--green); }

/* Tombol logout — lebih jelas dan geser ke kanan */
.topbar-logout {
    width: 32px; height: 32px;
    background: rgba(239,68,68,0.08);
    border: 1px solid rgba(239,68,68,0.25);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 14px; transition: var(--transition);
    flex-shrink: 0; margin-left: 2px;
}
.topbar-logout:hover { background: rgba(239,68,68,0.18); border-color: var(--red); }


.topbar-hamburger {
    width: 32px; height: 32px; background: var(--surface2);
    border: 1px solid var(--border); border-radius: 8px;
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; gap: 4px; cursor: pointer;
    transition: var(--transition); flex-shrink: 0;
}
.topbar-hamburger span {
    width: 16px; height: 2px; background: var(--text-dim);
    border-radius: 2px; transition: var(--transition);
}
.topbar-hamburger:hover { border-color: var(--green); }
.topbar-hamburger:hover span { background: var(--green); }

/* ═══════════════════════════════════════
   OVERLAY (KACA HITAM HP)
═══════════════════════════════════════ */
.sidebar-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.6); 
    z-index: 350; 
}
.sidebar-overlay.show { display: block; }

/* ═══════════════════════════════════════
   MAIN CONTENT & KOMPONEN LAINNYA
═══════════════════════════════════════ */
.main {
    margin-left: 250px; flex: 1; padding: 28px;
    min-height: 100vh; transition: margin 0.3s;
}

.page-header { margin-bottom: 24px; }
.page-title { font-family: var(--font-display); font-size: 24px; font-weight: 800; }
.page-sub { font-size: 13px; color: var(--text-dim); margin-top: 4px; }

/* ═══════════════════════════════════════
   ALERT & TOAST
═══════════════════════════════════════ */
.alert-container { margin-bottom: 20px; display: flex; flex-direction: column; gap: 10px; }
.alert {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 14px 16px; border-radius: var(--radius);
    font-size: 14px; animation: slideDown 0.4s cubic-bezier(0.4,0,0.2,1);
    border: 1px solid; position: relative;
}
.alert::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; border-radius: var(--radius) 0 0 var(--radius); }
@keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
.alert-rain { background: rgba(56,189,248,0.07); border-color: rgba(56,189,248,0.3); }
.alert-rain::before { background: var(--blue); }
.alert-kering { background: rgba(245,158,11,0.07); border-color: rgba(245,158,11,0.3); }
.alert-kering::before { background: var(--amber); }

.alert-icon { font-size: 22px; flex-shrink: 0; }
.alert-body { flex: 1; }
.alert-title { font-weight: 700; font-size: 14px; margin-bottom: 3px; }
.alert-desc { font-size: 13px; color: var(--text-dim); line-height: 1.5; }
.alert-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; margin-top: 8px; border: 1px solid; }
.badge-blue-soft { background: rgba(56,189,248,0.12); color: var(--blue); border-color: rgba(56,189,248,0.3); }
.badge-amber-soft { background: rgba(245,158,11,0.12); color: var(--amber); border-color: rgba(245,158,11,0.3); }
.alert-close { background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 16px; padding: 2px 4px; transition: var(--transition); flex-shrink: 0; }
.alert-close:hover { color: var(--text); }

.toast-wrap { position: fixed; top: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; pointer-events: none; }
.toast { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 13px 18px; display: flex; align-items: center; gap: 12px; font-size: 13px; font-weight: 500; min-width: 240px; box-shadow: 0 8px 24px var(--shadow); animation: toastIn 0.3s cubic-bezier(0.4,0,0.2,1); pointer-events: all; }
@keyframes toastIn { from { opacity: 0; transform: translateX(24px); } to { opacity: 1; transform: translateX(0); } }
.toast-success { border-left: 3px solid var(--green); }
.toast-error   { border-left: 3px solid var(--red); }
.toast-info    { border-left: 3px solid var(--blue); }

/* ═══════════════════════════════════════
   STAT CARDS & COMPONENTS
═══════════════════════════════════════ */
.stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; margin-bottom: 22px; }
.stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); padding: 18px 20px; position: relative; overflow: hidden; transition: var(--transition); }
.stat-card:hover { border-color: var(--border2); transform: translateY(-2px); box-shadow: 0 8px 24px var(--shadow); }
.stat-top-bar { position: absolute; top: 0; left: 0; right: 0; height: 3px; }
.stat-label { font-size: 11px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 12px; font-weight: 600; }
.stat-value { font-family: var(--font-display); font-size: 34px; font-weight: 800; line-height: 1; }
.stat-unit { font-size: 14px; color: var(--text-dim); margin-left: 3px; }
.stat-sub { font-size: 12px; color: var(--text-dim); margin-top: 8px; }
.stat-icon { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); font-size: 32px; opacity: 0.07; }

.card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; margin-bottom: 20px; transition: background 0.3s, border-color 0.3s; }
.card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; font-family: var(--font-display); font-size: 14px; font-weight: 700; }
.card-header-left { display: flex; align-items: center; gap: 8px; }
.card-body { padding: 20px; }

.content-grid { display: grid; grid-template-columns: 1fr 310px; gap: 20px; }
.settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; } /* PERBAIKAN: Menggantikan inline style */

.sensor-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: center; }
.sensor-big { text-align: center; padding: 16px 0; }
.sensor-number { font-family: var(--font-display); font-size: 80px; font-weight: 800; line-height: 1; background: linear-gradient(135deg, var(--green), var(--teal)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
.sensor-unit { font-size: 16px; color: var(--text-dim); margin-top: 4px; }
.sensor-status { display: inline-block; margin-top: 14px; padding: 7px 20px; border-radius: 20px; font-size: 13px; font-weight: 600; border: 1px solid; transition: var(--transition); }
.moisture-bar-wrap { margin: 16px 0; }
.moisture-bar-label { display: flex; justify-content: space-between; font-size: 12px; color: var(--text-dim); margin-bottom: 6px; }
.moisture-bar-bg { height: 10px; background: var(--surface3); border-radius: 5px; overflow: hidden; }
.moisture-bar-fill { height: 100%; border-radius: 5px; transition: width 0.6s cubic-bezier(0.4,0,0.2,1); background: linear-gradient(90deg, var(--blue) 0%, var(--green) 40%, var(--amber) 75%, var(--red) 100%); }
.info-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 12px; background: var(--surface2); border-radius: var(--radius-sm); border: 1px solid var(--border); margin-bottom: 8px; font-size: 13px; }
.info-val { font-weight: 700; font-family: monospace; font-size: 13px; text-align:right;}

.mode-toggle { display: flex; background: var(--bg2); border-radius: var(--radius-sm); padding: 3px; border: 1px solid var(--border); margin-bottom: 14px; }
.mode-btn { flex: 1; padding: 9px 8px; text-align: center; border-radius: 6px; cursor: pointer; font-size: 13px; color: var(--text-dim); transition: var(--transition); font-weight: 600; font-family: var(--font-body); }
.mode-btn.active { background: var(--surface); color: var(--green); box-shadow: 0 2px 8px var(--shadow); }
.pump-btn { width: 100%; padding: 14px; border-radius: var(--radius-sm); border: none; cursor: pointer; font-size: 15px; font-weight: 700; margin-bottom: 10px; transition: var(--transition); font-family: var(--font-body); display: flex; align-items: center; justify-content: center; gap: 8px; }
.pump-btn-nyala { background: var(--green-glow); color: var(--green); border: 2px solid rgba(34,197,94,0.3); box-shadow: 0 0 20px rgba(34,197,94,0.1); }
.pump-btn-nyala:hover:not(:disabled) { background: rgba(34,197,94,0.2); transform: translateY(-1px); }
.pump-btn-mati { background: rgba(239,68,68,0.08); color: var(--red); border: 2px solid rgba(239,68,68,0.2); }
.pump-btn-mati:hover:not(:disabled) { background: rgba(239,68,68,0.15); transform: translateY(-1px); }
.pump-btn:disabled { opacity: 0.35; cursor: not-allowed; transform: none !important; }
.dot { width: 9px; height: 9px; border-radius: 50%; display: inline-block; flex-shrink: 0; }
.dot-green { background: var(--green); box-shadow: 0 0 8px var(--green); animation: blink 2s infinite; }
.dot-red { background: var(--red); }
@keyframes blink { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(0.85)} }

.weather-item { display: flex; align-items: center; justify-content: space-between; padding: 11px 14px; background: var(--surface2); border-radius: var(--radius-sm); border: 1px solid var(--border); margin-bottom: 8px; font-size: 13px; transition: var(--transition); }
.weather-item.rain { border-color: rgba(56,189,248,0.4); background: rgba(56,189,248,0.05); }
.weather-left { display: flex; align-items: center; gap: 12px; }
.weather-time { font-family: monospace; font-size: 12px; color: var(--text-dim); width: 42px; flex-shrink: 0; }

.riwayat-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.riwayat-table th { text-align: left; padding: 11px 14px; color: var(--text-muted); font-size: 11px; text-transform: uppercase; letter-spacing: 1.2px; border-bottom: 1px solid var(--border); font-family: var(--font-display); font-weight: 700; white-space: nowrap; }
.riwayat-table td { padding: 12px 14px; border-bottom: 1px solid var(--border); vertical-align: middle; white-space: nowrap; }
.riwayat-table tr:last-child td { border-bottom: none; }
.riwayat-table tbody tr:hover td { background: var(--surface2); }
.badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; border: 1px solid; }
.badge-green { background: rgba(34,197,94,0.1); color: var(--green); border-color: rgba(34,197,94,0.3); }
.badge-amber { background: rgba(245,158,11,0.1); color: var(--amber); border-color: rgba(245,158,11,0.3); }
.badge-blue  { background: rgba(56,189,248,0.1); color: var(--blue);  border-color: rgba(56,189,248,0.3); }

.form-group { margin-bottom: 16px; }
.form-label { display: block; font-size: 11px; color: var(--text-dim); text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 7px; font-weight: 600; }
.form-input { width: 100%; padding: 11px 14px; background: var(--bg2); border: 1px solid var(--border); border-radius: var(--radius-sm); color: var(--text); font-size: 14px; outline: none; font-family: var(--font-body); transition: var(--transition); }
.form-input:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(34,197,94,0.1); }
.btn-primary { padding: 11px 24px; background: linear-gradient(135deg, var(--green), var(--teal)); border: none; border-radius: var(--radius-sm); color: #fff; font-size: 14px; font-weight: 700; cursor: pointer; font-family: var(--font-body); transition: var(--transition); }
.btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(34,197,94,0.3); }

/* ═══════════════════════════════════════
   RESPONSIVE MOBILE (HP & TABLET)
═══════════════════════════════════════ */
@media (max-width: 1024px) {
    .stats-grid { grid-template-columns: repeat(2,1fr); }
    .content-grid { grid-template-columns: 1fr; }
}

/* ==========================================
   PERBAIKAN FINAL MOBILE 360px
========================================== */
@media (max-width: 768px) {
    .alert-container { display: none !important; } 
    .sidebar-footer .controls-row { display: none !important; }

    /* Mengunci Sidebar agar Profil Admin menempel di bawah */
    .sidebar { 
        transform: translateX(-100%); 
        box-shadow: 4px 0 24px rgba(0,0,0,0.3); 
        height: 100dvh !important; 
        overflow: hidden !important; 
        padding-bottom: 0 !important;
    }
    .sidebar.open { transform: translateX(0); }
    
    /* Area Menu (Tengah) bebas di-scroll independen */
    .nav-wrap {
        overflow-y: auto !important;
        flex: 1 1 auto !important;
    }
    .nav-wrap::-webkit-scrollbar { width: 4px; }
    .nav-wrap::-webkit-scrollbar-thumb { background: #1f3a30; border-radius: 10px; }

    .topbar-mobile { display: flex; }
    
    /* 1. KUNCI LEBAR LAYAR (Bypass bug 100vw) */
    .main { 
        margin-left: 0 !important; 
        padding: 15px; 
        padding-top: 76px; 
        width: 100% !important; 
        max-width: 100%; 
        overflow-x: hidden; 
        box-sizing: border-box;
    }
    
    .toast-wrap { top: 68px; right: 12px; left: 12px; }
    .toast { min-width: unset; }
    
    /* 2. OBAT ANTI-MELUBER (Fix Grid Blow-out) */
    .content-grid,
    .settings-grid,
    .sensor-grid { 
        display: grid !important;
        /* Kode ajaib 'minmax(0, 1fr)' memaksa grid patuh pada lebar layar HP */
        grid-template-columns: minmax(0, 1fr) !important; 
        gap: 15px !important;
        width: 100% !important;
        min-width: 0 !important;
    }

    /* 3. BATASI MAKSIMAL KOTAK */
    .card {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
    }

    .sensor-number { font-size: 64px; }

    /* Mencegah teks bertumpuk di layar sempit */
    .info-row { 
        flex-wrap: wrap; 
        gap: 5px; 
    }
}

@media (max-width: 480px) {
    .stats-grid { gap: 10px; }
    .stat-card { padding: 14px; }
    .stat-value { font-size: 26px; }
    .page-title { font-size: 20px; }
}
</style>

<div class="app-wrap">

    <div class="toast-wrap" id="toastWrap"></div>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <div class="topbar-mobile">
        <div class="topbar-logo">
            <div class="topbar-hamburger" onclick="toggleSidebar()">
                <span></span><span></span><span></span>
            </div>
            <div style="width:10px"></div>
            <div class="topbar-logo-icon">🌿</div>
            <div class="topbar-logo-name">AquaFlow</div>
        </div>
        <div class="topbar-actions">
            <div class="topbar-btn" onclick="toggleTheme()" id="mobileThemeBtn" title="Ganti Tema">🌙</div>
            <div class="topbar-btn" onclick="toggleLang()" id="mobileLangBtn" title="Ganti Bahasa">🇮🇩</div>
            <form method="POST" action="{{ route('key.logout') }}" style="margin:0">
    @csrf
    <button type="submit" class="topbar-logout" title="Logout">⏏</button>
</form>
        </div>
    </div>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">🌿</div>
            <div>
                <div class="logo-text">AquaFlow</div>
                <div class="logo-sub">Irrigation OS</div>
            </div>
        </div>

        <div class="nav-wrap">
            <div class="nav-label" data-i18n="monitor">Monitor</div>
            <div class="nav-item active" onclick="showTab('overview')">
                <span class="nav-icon">⬡</span><span data-i18n="overview">Overview</span>
            </div>
            <div class="nav-item" onclick="showTab('riwayat')">
                <span class="nav-icon">◈</span><span data-i18n="history">Riwayat</span>
            </div>
            <div class="nav-label" style="margin-top:12px" data-i18n="control">Kontrol</div>
            <div class="nav-item" onclick="showTab('cuaca')">
                <span class="nav-icon">◎</span><span data-i18n="weather">Cuaca</span>
            </div>
            <div class="nav-item" onclick="showTab('pengaturan')">
                <span class="nav-icon">⊞</span><span data-i18n="settings">Pengaturan</span>
            </div>
        </div>

        <div class="sidebar-footer">
            <div class="controls-row">
                <div class="ctrl-btn active" id="btnDark"  onclick="setTheme('dark')">🌙 Dark</div>
                <div class="ctrl-btn"        id="btnLight" onclick="setTheme('light')">☀️ Light</div>
            </div>
            <div class="controls-row">
                <div class="ctrl-btn active" id="btnID" onclick="setLang('id')">🇮🇩 ID</div>
                <div class="ctrl-btn"        id="btnEN" onclick="setLang('en')">🇬🇧 EN</div>
            </div>
            <div class="user-card">
                <div class="user-avatar">{{ $initial }}</div>
                <div>
                    <div class="user-name">{{ $displayName }}</div>
                    <div class="user-role" data-i18n="admin">Admin</div>
                </div>
                <form method="POST" action="{{ route('key.logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="logout-btn" title="Logout">⏏</button>
                </form>
            </div>
        </div>
    </div>

    <div class="main">

        <div id="tab-overview">
            <div class="page-header">
                <div class="page-title" data-i18n="dashboard_title">Dashboard Irigasi</div>
                <div class="page-sub" data-i18n="dashboard_sub">Kebun Utama · Data langsung dari ESP32</div>
            </div>

            <div class="alert-container" id="alertContainer"></div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-top-bar" style="background:linear-gradient(90deg,var(--green),var(--teal))"></div>
                    <div class="stat-label" data-i18n="soil_moisture">Kelembaban Tanah</div>
                    <div><span class="stat-value" id="cardMoisture">--</span><span class="stat-unit">%</span></div>
                    <div class="stat-sub">Sensor: <span id="cardSensor">--</span></div>
                    <div class="stat-icon">💧</div>
                </div>
                <div class="stat-card">
                    <div class="stat-top-bar" style="background:linear-gradient(90deg,var(--amber),#fbbf24)"></div>
                    <div class="stat-label" data-i18n="pump_status">Status Pompa</div>
                    <div class="stat-value" id="cardPompa" style="font-size:20px;margin-top:8px">--</div>
                    <div class="stat-sub"><span data-i18n="mode">Mode</span>: <span id="cardMode">--</span></div>
                    <div class="stat-icon">⚙️</div>
                </div>
                <div class="stat-card">
                    <div class="stat-top-bar" style="background:linear-gradient(90deg,var(--blue),#7dd3fc)"></div>
                    <div class="stat-label" data-i18n="total_watering">Total Penyiraman</div>
                    <div><span class="stat-value" id="cardTotal">--</span><span class="stat-unit">x</span></div>
                    <div class="stat-sub" data-i18n="from_database">Dari database</div>
                    <div class="stat-icon">🚿</div>
                </div>
                <div class="stat-card">
                    <div class="stat-top-bar" style="background:linear-gradient(90deg,var(--teal),var(--green))"></div>
                    <div class="stat-label" data-i18n="soil_condition">Kondisi Tanah</div>
                    <div class="stat-value" id="cardKondisi" style="font-size:20px;margin-top:8px">--</div>
                    <div class="stat-sub" id="cardKondisiSub">--</div>
                    <div class="stat-icon">🌱</div>
                </div>
            </div>

            <div class="content-grid">
                <div>
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-left">🌱 <span data-i18n="sensor_detail">Detail Sensor</span></div>
                            <span style="font-size:11px;color:var(--text-dim);font-family:monospace">GPIO 34</span>
                        </div>
                        <div class="card-body">
                            <div class="sensor-grid">
                                <div class="sensor-big">
                                    <div class="sensor-number" id="bigMoisture">--</div>
                                    <div class="sensor-unit">% <span data-i18n="moisture">Kelembaban</span></div>
                                    <div class="sensor-status" id="statusTanah">--</div>
                                    <div style="font-size:12px;color:var(--text-dim);margin-top:10px">
                                        <span data-i18n="updated">Update</span>: <span id="lastUpdate">--</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="moisture-bar-wrap">
                                        <div class="moisture-bar-label">
                                            <span data-i18n="dry">Kering</span>
                                            <span data-i18n="wet">Basah</span>
                                        </div>
                                        <div class="moisture-bar-bg">
                                            <div class="moisture-bar-fill" id="moistureBar" style="width:0%"></div>
                                        </div>
                                    </div>
                                    <div class="info-row"><span data-i18n="adc_value">Nilai ADC</span><span class="info-val" id="detailAdc">--</span></div>
                                   <div class="info-row"><span data-i18n="dry_threshold">Batas Kering</span><span class="info-val" style="color:var(--amber)" id="batasKeringInfo">2800</span></div>
<div class="info-row"><span data-i18n="wet_threshold">Batas Basah</span><span class="info-val" style="color:var(--blue)" id="batasBasahInfo">1500</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">📊 <span data-i18n="recent_history">Riwayat Terbaru</span></div>
                        <div class="card-body" style="padding:0;overflow-x:auto">
                            <table class="riwayat-table">
                                <thead>
                                    <tr>
                                        <th data-i18n="time">Waktu</th>
                                        <th data-i18n="sensor_val">Sensor</th>
                                        <th data-i18n="moisture">Kelembaban</th>
                                        <th data-i18n="condition">Kondisi</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelRiwayat">
                                    <tr><td colspan="4" style="text-align:center;padding:20px;color:var(--text-dim)" data-i18n="loading">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-left">⚙️ <span data-i18n="pump_control">Kontrol Pompa</span></div>
                            <span class="dot dot-green" id="dotPompa"></span>
                        </div>
                        <div class="card-body">
                            <div class="mode-toggle">
                                <div class="mode-btn active" id="btnModeAuto" onclick="setMode('auto')">🤖 <span data-i18n="automatic">Otomatis</span></div>
                                <div class="mode-btn" id="btnModeManual" onclick="setMode('manual')">✋ <span data-i18n="manual">Manual</span></div>
                            </div>
                            <button class="pump-btn pump-btn-nyala" id="btnNyala" onclick="kontrolPompa(true)" disabled>💧 <span data-i18n="pump_on">Nyalakan Pompa</span></button>
                            <button class="pump-btn pump-btn-mati"  id="btnMati"  onclick="kontrolPompa(false)" disabled>⏹ <span data-i18n="pump_off">Matikan Pompa</span></button>
                            <div class="info-row" style="margin-top:14px"><span data-i18n="relay_status">Status Relay</span><span class="info-val" id="statusRelay">--</span></div>
                            <div class="info-row"><span data-i18n="active_mode">Mode Aktif</span><span class="info-val" id="modeAktif">--</span></div>
                            <div class="info-row"><span data-i18n="rain_pause">Jeda Hujan</span><span class="info-val" id="statusHujan" style="color:var(--blue)">--</span></div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            🌤️ <span data-i18n="weather_forecast">Prakiraan Cuaca</span>
                            <span style="font-size:10px;color:var(--text-dim);font-family:monospace">BMKG</span>
                        </div>
                        <div class="card-body" id="cuacaMini">
                            <div style="text-align:center;color:var(--text-dim);font-size:13px;padding:10px" data-i18n="loading_weather">Memuat cuaca...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="tab-riwayat" style="display:none">
            <div class="page-header">
                <div class="page-title" data-i18n="full_history">Riwayat Lengkap</div>
                <div class="page-sub" data-i18n="history_sub">Semua log data sensor dari ESP32</div>
            </div>
            <div class="card">
                <div class="card-body" style="padding:0;overflow-x:auto">
                    <table class="riwayat-table">
                        <thead>
                            <tr>
                                <th data-i18n="time">Waktu</th>
                                <th data-i18n="device">Device</th>
                                <th data-i18n="sensor_val">Sensor</th>
                                <th data-i18n="moisture">Kelembaban</th>
                                <th data-i18n="condition">Kondisi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelLengkap">
                            <tr><td colspan="5" style="text-align:center;padding:24px;color:var(--text-dim)" data-i18n="loading">Memuat...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

       <div id="tab-cuaca" style="display:none">
            <div class="page-header">
                <div class="page-title" data-i18n="weather_title">Prakiraan Cuaca</div>
                <div class="page-sub">Tomorrow.io · Global Micro-Weather</div>
            </div>
            <div class="card">
                <div class="card-header">📍 Lokasi Kebun</div>
                <div class="card-body">
                    <div class="info-row" style="margin-bottom:16px">
                        <span>Lokasi</span>
                        <span style="font-size:13px;color:var(--green);font-weight:600">
                            Tonsaru, Tondano Selatan
                        </span>
                    </div>
                    <div class="info-row" style="margin-bottom:16px">
                        <span>Sumber Data</span>
                        <span style="font-size:13px;color:var(--teal);font-weight:600">
                            🌎 Tomorrow.io (Global)
                        </span>
                    </div>
                    <div class="info-row" style="margin-bottom:20px">
                        <span>Titik Koordinat</span>
                        <span style="font-family:monospace;font-size:13px;color:var(--text-dim)">
                            1.265579, 124.888192

                        </span>
                    </div>
                    <button class="btn-primary" onclick="muatCuacaLengkap()">
                        Muat Detail 24 Jam
                    </button>
                </div>
            </div>
            <div class="card">
                <div class="card-header">📅 Prakiraan 24 Jam Kedepan</div>
                <div class="card-body" id="cuacaLengkap">
                    <div style="text-align:center;color:var(--text-dim)">
                        Klik tombol di atas untuk mulai memuat data
                    </div>
                </div>
            </div>
        </div>
            
        <div id="tab-pengaturan" style="display:none">
            <div class="page-header">
                <div class="page-title" data-i18n="settings_title">Pengaturan</div>
                <div class="page-sub" data-i18n="settings_sub">Konfigurasi sistem irigasi</div>
            </div>
            <div class="settings-grid">
                <div class="card">
                    <div class="card-header">🎛️ <span data-i18n="sensor_threshold">Threshold Sensor</span></div>
                    <div class="card-body">
                       <div class="form-group">
    <label class="form-label" data-i18n="dry_threshold">Batas Kering</label>
    <input class="form-input" id="setBatasKering" value="2800">
</div>
<div class="form-group">
    <label class="form-label" data-i18n="wet_threshold">Batas Basah</label>
    <input class="form-input" id="setBatasBasah" value="1500">
</div>
<div class="form-group">
    <label class="form-label" data-i18n="rain_threshold">Probabilitas Hujan (%)</label>
    <input class="form-input" id="setBatasHujan" value="60">
</div>
<button class="btn-primary" onclick="simpanPengaturan()" data-i18n="save_settings">
    Simpan Pengaturan
</button>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">🔗 <span data-i18n="esp32_connection">Koneksi ESP32</span></div>
                    <div class="card-body">
                        <div class="info-row">
                            <span data-i18n="connection">Koneksi</span>
                            <span class="info-val" style="color:var(--green)">● <span data-i18n="connected">TERHUBUNG</span></span>
                        </div>
                        <div class="info-row">
                            <span data-i18n="device_id">Device ID</span>
                            <span class="info-val">ESP32-KEBUN-01</span>
                        </div>
                        <div class="info-row">
                            <span data-i18n="last_ping">Last Ping</span>
                            <span class="info-val" id="lastPing" style="font-size:11px">--</span>
                        </div>
                        <div class="info-row">
                            <span data-i18n="refresh_interval">Interval Refresh</span>
                            <span class="info-val" style="color:var(--teal)">3s</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    
    // Tambahkan variabel global di atas
let batasKering = 2500;
let batasBasah  = 1500;
let batasHujan  = 60;
    
/* ══ TERJEMAHAN ══ */
const i18n = {
    id: {
        monitor:'Monitor', overview:'Overview', history:'Riwayat', control:'Kontrol',
        weather:'Cuaca', settings:'Pengaturan', admin:'Admin',
        dashboard_title:'Dashboard Irigasi', dashboard_sub:'Kebun Utama · Data langsung dari ESP32',
        soil_moisture:'Kelembaban Tanah', sensor:'Sensor', pump_status:'Status Pompa',
        mode:'Mode', total_watering:'Total Penyiraman', from_database:'Dari database',
        soil_condition:'Kondisi Tanah', sensor_detail:'Detail Sensor', moisture:'Kelembaban',
        updated:'Update', wet:'Basah', dry:'Kering', adc_value:'Nilai ADC',
        dry_threshold:'Batas Kering', wet_threshold:'Batas Basah', recent_history:'Riwayat Terbaru',
        time:'Waktu', sensor_val:'Sensor', condition:'Kondisi', loading:'Memuat...',
        pump_control:'Kontrol Pompa', automatic:'Otomatis', manual:'Manual',
        pump_on:'Nyalakan Pompa', pump_off:'Matikan Pompa', relay_status:'Status Relay',
        active_mode:'Mode Aktif', rain_pause:'Jeda Hujan', weather_forecast:'Prakiraan Cuaca',
        loading_weather:'Memuat cuaca...', full_history:'Riwayat Lengkap',
        history_sub:'Semua log data sensor dari ESP32', device:'Device',
        weather_title:'Prakiraan Cuaca', free_no_key:'Gratis · Tanpa API Key',
        garden_location:'Lokasi Kebun', load_weather:'Muat Cuaca',
        forecast_24h:'Prakiraan 24 Jam', click_load:'Klik Muat Cuaca untuk mulai',
        settings_title:'Pengaturan', settings_sub:'Konfigurasi sistem irigasi',
        sensor_threshold:'Threshold Sensor', rain_threshold:'Probabilitas Hujan (%)',
        save_settings:'Simpan Pengaturan', esp32_connection:'Koneksi ESP32',
        connection:'Koneksi', connected:'TERHUBUNG', device_id:'Device ID',
        last_ping:'Last Ping', refresh_interval:'Interval Refresh',
        normal:'NORMAL', wet_cond:'BASAH', dry_cond:'KERING', very_dry:'SANGAT KERING',
        on:'NYALA', off:'MATI',
        rain_alert_title:'⚠️ Peringatan Hujan',
        rain_alert_desc:'Diprakirakan hujan dalam beberapa jam. Penyiraman otomatis dijeda.',
        rain_alert_badge:'⚡ Auto-pause aktif',
        dry_alert_title:'🔥 Tanah Sangat Kering!',
        dry_alert_desc:'Nilai sensor melebihi batas kering. Pompa dinyalakan otomatis.',
        dry_alert_badge:'💧 Pompa menyala',
        toast_pump_on:'💧 Pompa dinyalakan!', toast_pump_off:'⏹ Pompa dimatikan!',
        toast_mode_auto:'🤖 Mode otomatis aktif', toast_mode_manual:'✋ Mode manual aktif',
        toast_error:'❌ Gagal mengirim perintah',
        toast_dark:'🌙 Dark mode aktif', toast_light:'☀️ Light mode aktif',
        toast_lang_id:'🇮🇩 Bahasa Indonesia', toast_lang_en:'🇬🇧 English language',
    },
    en: {
        monitor:'Monitor', overview:'Overview', history:'History', control:'Control',
        weather:'Weather', settings:'Settings', admin:'Admin',
        dashboard_title:'Irrigation Dashboard', dashboard_sub:'Main Garden · Live data from ESP32',
        soil_moisture:'Soil Moisture', sensor:'Sensor', pump_status:'Pump Status',
        mode:'Mode', total_watering:'Total Watering', from_database:'From database',
        soil_condition:'Soil Condition', sensor_detail:'Sensor Detail', moisture:'Moisture',
        updated:'Updated', wet:'Wet', dry:'Dry', adc_value:'ADC Value',
        dry_threshold:'Dry Threshold', wet_threshold:'Wet Threshold', recent_history:'Recent History',
        time:'Time', sensor_val:'Sensor', condition:'Condition', loading:'Loading...',
        pump_control:'Pump Control', automatic:'Automatic', manual:'Manual',
        pump_on:'Turn On Pump', pump_off:'Turn Off Pump', relay_status:'Relay Status',
        active_mode:'Active Mode', rain_pause:'Rain Pause', weather_forecast:'Weather Forecast',
        loading_weather:'Loading weather...', full_history:'Full History',
        history_sub:'All sensor data logs from ESP32', device:'Device',
        weather_title:'Weather Forecast', free_no_key:'Free · No API Key needed',
        garden_location:'Garden Location', load_weather:'Load Weather',
        forecast_24h:'24-Hour Forecast', click_load:'Click Load Weather to start',
        settings_title:'Settings', settings_sub:'Irrigation system configuration',
        sensor_threshold:'Sensor Threshold', rain_threshold:'Rain Probability (%)',
        save_settings:'Save Settings', esp32_connection:'ESP32 Connection',
        connection:'Connection', connected:'CONNECTED', device_id:'Device ID',
        last_ping:'Last Ping', refresh_interval:'Refresh Interval',
        normal:'NORMAL', wet_cond:'WET', dry_cond:'DRY', very_dry:'VERY DRY',
        on:'ON', off:'OFF',
        rain_alert_title:'⚠️ Rain Warning',
        rain_alert_desc:'Rain is forecasted in the next few hours. Auto-irrigation will be paused.',
        rain_alert_badge:'⚡ Auto-pause active',
        dry_alert_title:'🔥 Soil Very Dry!',
        dry_alert_desc:'Sensor value exceeded dry threshold. Pump turned on automatically.',
        dry_alert_badge:'💧 Pump running',
        toast_pump_on:'💧 Pump turned on!', toast_pump_off:'⏹ Pump turned off!',
        toast_mode_auto:'🤖 Automatic mode active', toast_mode_manual:'✋ Manual mode active',
        toast_error:'❌ Failed to send command',
        toast_dark:'🌙 Dark mode active', toast_light:'☀️ Light mode active',
        toast_lang_id:'🇮🇩 Bahasa Indonesia', toast_lang_en:'🇬🇧 English language',
    }
};

/* ══ STATE ══ */
let currentLang  = localStorage.getItem('lang')  || 'id';
let currentTheme = localStorage.getItem('theme') || 'dark';
let currentMode  = 'auto';
let currentAlertState = { rain: null, dry: null };
let lastAlerts = { rain: false, dry: false };

/* ══ INIT ══ */
document.addEventListener('DOMContentLoaded', () => {
    applyTheme(currentTheme);
    applyLang(currentLang);
    muatDataSensor();
    muatCuaca();
    muatPengaturan(); // ← tambahkan ini
    setInterval(muatDataSensor, 3000);
});

/* ══ SIDEBAR MOBILE ══ */
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('show');
}

/* ══ TEMA ══ */
function setTheme(t) {
    currentTheme = t;
    localStorage.setItem('theme', t);
    applyTheme(t);
    showToast(i18n[currentLang][t === 'dark' ? 'toast_dark' : 'toast_light'], 'info');
}
function applyTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
    document.getElementById('btnDark')?.classList.toggle('active', t === 'dark');
    document.getElementById('btnLight')?.classList.toggle('active', t === 'light');
    const mb = document.getElementById('mobileThemeBtn');
    if (mb) mb.textContent = t === 'dark' ? '🌙' : '☀️';
}
function toggleTheme() { setTheme(currentTheme === 'dark' ? 'light' : 'dark'); }

/* ══ BAHASA ══ */
function setLang(l) {
    currentLang = l;
    localStorage.setItem('lang', l);
    applyLang(l);
    showToast(i18n[l][l === 'id' ? 'toast_lang_id' : 'toast_lang_en'], 'info');
}
function applyLang(l) {
    document.getElementById('btnID')?.classList.toggle('active', l === 'id');
    document.getElementById('btnEN')?.classList.toggle('active', l === 'en');
    const mb = document.getElementById('mobileLangBtn');
    if (mb) mb.textContent = l === 'id' ? '🇮🇩' : '🇬🇧';
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (i18n[l][key]) el.textContent = i18n[l][key];
    });
}
function toggleLang() { setLang(currentLang === 'id' ? 'en' : 'id'); }

/* ══ TAB ══ */
const tabNames = ['overview','riwayat','cuaca','pengaturan'];
function showTab(nama) {
    tabNames.forEach(t => {
        const el = document.getElementById('tab-'+t);
        if (el) el.style.display = t === nama ? 'block' : 'none';
    });
    document.querySelectorAll('.sidebar .nav-item').forEach((el, i) => {
        el.classList.toggle('active', tabNames[i] === nama);
    });
    closeSidebar();
    if (nama === 'riwayat') muatRiwayatLengkap();
    if (nama === 'cuaca') muatCuacaLengkap();
}

/* ══ TOAST ══ */
function showToast(msg, type = 'success') {
    const wrap = document.getElementById('toastWrap');
    const el = document.createElement('div');
    el.className = `toast toast-${type}`;
    el.textContent = msg;
    wrap.appendChild(el);
    setTimeout(() => {
        el.style.transition = 'opacity 0.3s, transform 0.3s';
        el.style.opacity = '0'; el.style.transform = 'translateX(20px)';
        setTimeout(() => el.remove(), 300);
    }, 3000);
}

/* ══ ALERT ══ */
function updateAlerts(sensorVal, rainPause) {
    const t = i18n[currentLang];
    const c = document.getElementById('alertContainer');
    const isDry = sensorVal > batasKering;
    
    // Deteksi ukuran layar (Mobile jika <= 768px)
    const isMobile = window.innerWidth <= 768; 

    if (currentAlertState.rain === rainPause && currentAlertState.dry === isDry) return;

    currentAlertState.rain = rainPause;
    currentAlertState.dry = isDry;

    let html = '';
    if (rainPause) {
        if (!lastAlerts.rain) { 
            if (isMobile) showToast('🌧️ ' + t.rain_alert_title, 'info'); 
            lastAlerts.rain = true; 
        }
        html += `<div class="alert alert-rain">
            <span class="alert-icon">🌧️</span>
            <div class="alert-body">
                <div class="alert-title" style="color:var(--blue)">${t.rain_alert_title}</div>
                <div class="alert-desc">${t.rain_alert_desc}</div>
                <span class="alert-badge badge-blue-soft">${t.rain_alert_badge}</span>
            </div>
            <button class="alert-close" onclick="this.closest('.alert').remove()">✕</button>
        </div>`;
    } else { lastAlerts.rain = false; }

    if (isDry) {
        if (!lastAlerts.dry) { 
            if (isMobile) showToast('🔥 ' + t.dry_alert_title, 'info'); 
            lastAlerts.dry = true; 
        }
        html += `<div class="alert alert-kering">
            <span class="alert-icon">🔥</span>
            <div class="alert-body">
                <div class="alert-title" style="color:var(--amber)">${t.dry_alert_title}</div>
                <div class="alert-desc">${t.dry_alert_desc}</div>
                <span class="alert-badge badge-amber-soft">${t.dry_alert_badge}</span>
            </div>
            <button class="alert-close" onclick="this.closest('.alert').remove()">✕</button>
        </div>`;
    } else { lastAlerts.dry = false; }
    
    c.innerHTML = html;
}

function waktuRelatif(waktuStr) {
    if (!waktuStr || waktuStr === '--') return '--';

    const sekarang = new Date();
    // ISO format langsung diparse oleh browser dengan benar (UTC aware)
    const waktuData = new Date(waktuStr);

    // Cek apakah parsing berhasil
    if (isNaN(waktuData.getTime())) return '--';

    const selisihDetik = Math.floor((sekarang - waktuData) / 1000);

    if (selisihDetik < 0)    return currentLang === 'id' ? 'Baru saja' : 'Just now';
    if (selisihDetik < 5)    return currentLang === 'id' ? 'Baru saja' : 'Just now';
    if (selisihDetik < 60)   return currentLang === 'id'
        ? `${selisihDetik} detik lalu`
        : `${selisihDetik} seconds ago`;
    if (selisihDetik < 3600) {
        const m = Math.floor(selisihDetik / 60);
        return currentLang === 'id' ? `${m} menit lalu` : `${m} minutes ago`;
    }
    if (selisihDetik < 86400) {
        const h = Math.floor(selisihDetik / 3600);
        return currentLang === 'id' ? `${h} jam lalu` : `${h} hours ago`;
    }
    return currentLang === 'id' ? 'Kemarin' : 'Yesterday';
}



/* ══ DATA SENSOR ══ */
function muatDataSensor() {
    fetch('/api/dashboard/sensor').then(r => r.json()).then(data => {
        const t = i18n[currentLang];
        const val = data.sensor_value;

        batasKering = data.batas_kering || 2500;
batasBasah  = data.batas_basah  || 1500;
batasHujan  = data.batas_hujan  || 60;
let pct = 100 - ((val - batasBasah) / (batasKering - batasBasah) * 100);
pct = Math.max(0, Math.min(100, Math.round(pct)));

        document.getElementById('cardMoisture').textContent = pct;
        document.getElementById('cardSensor').textContent = val;
        document.getElementById('bigMoisture').textContent = pct;
        document.getElementById('detailAdc').textContent = val;
        document.getElementById('lastUpdate').textContent = waktuRelatif(data.waktu);
        document.getElementById('cardTotal').textContent = data.total_siram;
        document.getElementById('lastPing').textContent = waktuRelatif(data.waktu);
        document.getElementById('moistureBar').style.width = pct + '%';

     

let kondisi, warna, statusStyle;
if (val > batasKering) {
    kondisi = t.dry_cond; warna = 'var(--amber)';
    statusStyle = 'border-color:rgba(245,158,11,.4);color:var(--amber);background:rgba(245,158,11,.08)';
} else if (val < batasBasah) {
    kondisi = t.wet_cond; warna = 'var(--blue)';
    statusStyle = 'border-color:rgba(56,189,248,.4);color:var(--blue);background:rgba(56,189,248,.08)';
} else {
    kondisi = t.normal; warna = 'var(--green)';
    statusStyle = 'border-color:rgba(34,197,94,.4);color:var(--green);background:var(--green-glow)';
}
        
        document.getElementById('cardKondisi').textContent = kondisi;
        document.getElementById('cardKondisi').style.color = warna;
        const st = document.getElementById('statusTanah');
        st.textContent = '● ' + kondisi;
        st.setAttribute('style', statusStyle);

        const nyala = data.pump_on;
        document.getElementById('cardPompa').textContent = nyala ? t.on : t.off;
        document.getElementById('cardPompa').style.color = nyala ? 'var(--green)' : 'var(--red)';
        document.getElementById('statusRelay').textContent = nyala ? 'LOW (ON)' : 'HIGH (OFF)';
        document.getElementById('dotPompa').className = 'dot ' + (nyala ? 'dot-green' : 'dot-red');

        currentMode = data.mode;
        document.getElementById('cardMode').textContent = currentMode === 'auto' ? t.automatic : t.manual;
        document.getElementById('modeAktif').textContent = currentMode.toUpperCase();
        document.getElementById('btnModeAuto').classList.toggle('active', currentMode === 'auto');
        document.getElementById('btnModeManual').classList.toggle('active', currentMode === 'manual');
        document.getElementById('btnNyala').disabled = currentMode === 'auto';
        document.getElementById('btnMati').disabled  = currentMode === 'auto';
        document.getElementById('statusHujan').textContent = data.rain_pause ? t.on : '-';

        updateAlerts(val, data.rain_pause);

        let html = '';
        // MENJADI ini — pakai batasKering dan batasBasah dari server
(data.riwayat || []).forEach(r => {
    let bdg, lbl;
    if (r.sensor_value > batasKering)      { bdg='badge-amber'; lbl=t.dry_cond; }
    else if (r.sensor_value < batasBasah)  { bdg='badge-blue';  lbl=t.wet_cond; }
    else                                   { bdg='badge-green'; lbl=t.normal; }
            html += `<tr>
                <td style="font-family:monospace;font-size:12px">${r.waktu}</td>
                <td>${r.sensor_value}</td>
                <td>${r.moisture_percent}%</td>
                <td><span class="badge ${bdg}">${lbl}</span></td>
            </tr>`;
        });
        document.getElementById('tabelRiwayat').innerHTML = html ||
            `<tr><td colspan="4" style="text-align:center;padding:20px;color:var(--text-dim)">${t.loading}</td></tr>`;
    }).catch(() => {});
}

/* ══ RIWAYAT LENGKAP ══ */
function muatRiwayatLengkap() {
    const t = i18n[currentLang];
    fetch('/api/dashboard/sensor?limit=50').then(r => r.json()).then(data => {
        let html = '';
        (data.riwayat || []).forEach(r => {
            let bdg, lbl;
           if (r.sensor_value > batasKering)      { bdg='badge-amber'; lbl=t.dry_cond; }
else if (r.sensor_value < batasBasah)  { bdg='badge-blue';  lbl=t.wet_cond; }
            else                            { bdg='badge-green'; lbl=t.normal; }
            html += `<tr>
                <td style="font-family:monospace;font-size:12px">${r.waktu}</td>
                <td>${r.device_id}</td>
                <td>${r.sensor_value}</td>
                <td>${r.moisture_percent}%</td>
                <td><span class="badge ${bdg}">${lbl}</span></td>
            </tr>`;
        });
        document.getElementById('tabelLengkap').innerHTML = html ||
            `<tr><td colspan="5" style="text-align:center;padding:24px;color:var(--text-dim)">${t.loading}</td></tr>`;
    });
}

/* ══ POMPA ══ */
function setMode(mode) {
    const t = i18n[currentLang];
    fetch('/api/pump/toggle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ mode, device_id: 'ESP32-KEBUN-01', pump_on: false })
    }).then(() => {
        showToast(mode === 'auto' ? t.toast_mode_auto : t.toast_mode_manual, 'success');
        muatDataSensor();
    }).catch(() => showToast(i18n[currentLang].toast_error, 'error'));
}
function kontrolPompa(nyala) {
    const t = i18n[currentLang];
    fetch('/api/pump/toggle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: JSON.stringify({ pump_on: nyala, mode: 'manual', device_id: 'ESP32-KEBUN-01' })
    }).then(() => {
        showToast(nyala ? t.toast_pump_on : t.toast_pump_off, 'success');
        muatDataSensor();
    }).catch(() => showToast(t.toast_error, 'error'));
}

/* ══ CUACA TOMORROW.IO ══ */
let lastRainPause = null;

function getWeatherIcon(weatherCode) {
    const icons = {
        1000: '☀️', 1100: '🌤️', 1101: '⛅', 1001: '☁️',
        2000: '🌫️', 2100: '🌫️', 
        4000: '🌧️', 4001: '🌧️', 4200: '🌦️', 4201: '⛈️',
        5000: '❄️', 8000: '⛈️'
    };
    return icons[weatherCode] || '🌤️';
}

function getWeatherDesc(weatherCode) {
    const desc = {
        1000: {id: 'Cerah', en: 'Clear'},
        1100: {id: 'Cerah Berawan', en: 'Mostly Clear'},
        1101: {id: 'Sebagian Berawan', en: 'Partly Cloudy'},
        1001: {id: 'Berawan', en: 'Cloudy'},
        2000: {id: 'Kabut', en: 'Fog'},
        2100: {id: 'Kabut Tipis', en: 'Light Fog'},
        4000: {id: 'Gerimis', en: 'Drizzle'},
        4001: {id: 'Hujan', en: 'Rain'},
        4200: {id: 'Hujan Ringan', en: 'Light Rain'},
        4201: {id: 'Hujan Lebat', en: 'Heavy Rain'},
        8000: {id: 'Badai Petir', en: 'Thunderstorm'}
    };
    return desc[weatherCode] ? desc[weatherCode][currentLang] : (currentLang === 'id' ? 'Tak Diketahui' : 'Unknown');
}

function isHujan(weatherCode) {
    const kodeHujan = [4000, 4001, 4200, 4201, 8000];
    return kodeHujan.includes(weatherCode);
}

function muatCuaca() {
    fetch(`/api/cuaca`)
        .then(r => r.json())
        .then(data => {
            if(data.timelines && data.timelines.hourly) {
                renderCuacaMini(data.timelines.hourly);
            }
        }).catch(() => {});
}

function muatCuacaLengkap() {
    document.getElementById('cuacaLengkap').innerHTML =
        '<div style="text-align:center;color:var(--text-dim)">Memuat grafik 24 jam...</div>';
        
    fetch(`/api/cuaca`)
        .then(r => r.json())
        .then(data => {
            if (data.error) throw new Error("Dari Server: " + data.error);
            if (!data.timelines || !data.timelines.hourly) throw new Error("Struktur JSON salah!");

            const cuacaPerJam = data.timelines.hourly;
            renderCuacaMini(cuacaPerJam);
            renderCuacaLengkap(cuacaPerJam);
        }).catch((error) => {
            console.error("Detail Error JS:", error);
            document.getElementById('cuacaLengkap').innerHTML =
                '<div style="text-align:center;color:var(--red)">Gagal memproses data grafik 24 Jam.</div>';
        });
}

function renderCuacaMini(cuacaPerJam) {
    const t = i18n[currentLang];
    const cuacaSaatIni = cuacaPerJam[0];
    const valsSaatIni  = cuacaSaatIni.values;
    
    const iconSaatIni  = getWeatherIcon(valsSaatIni.weatherCode);
    const descSaatIni  = getWeatherDesc(valsSaatIni.weatherCode);
    const hujanSaatIni = isHujan(valsSaatIni.weatherCode);

    let html = `
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px dashed var(--border)">
            <div style="font-size:48px;line-height:1">${iconSaatIni}</div>
            <div>
                <div style="font-size:11px;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;font-weight:700">
                    📍 ${currentLang === 'id' ? 'Cuaca Saat Ini' : 'Current Weather'}
                </div>
                <div style="font-size:16px;font-weight:700;color:var(--text)">${descSaatIni}</div>
                <div style="display:flex;align-items:center;gap:10px;margin-top:4px">
                    <span style="font-size:22px;font-family:var(--font-display);font-weight:800;color:var(--green)">${Math.round(valsSaatIni.temperature)}°C</span>
                    <span style="font-size:12px;color:var(--text-dim)">☔ ${Math.round(valsSaatIni.precipitationProbability)}% Peluang Hujan</span>
                </div>
            </div>
        </div>
        <div style="font-size:11px;color:var(--text-dim);text-transform:uppercase;margin-bottom:10px;letter-spacing:1px;font-weight:700">
            ⏱️ ${currentLang === 'id' ? 'Prakiraan 3 Jam Kedepan' : 'Next 3 Hours Forecast'}
        </div>
    `;

    const tiga_jam = cuacaPerJam.slice(1, 4);

    tiga_jam.forEach((c) => {
        const dateObj  = new Date(c.time);
        const jamLokal = dateObj.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const vals     = c.values;
        const icon     = getWeatherIcon(vals.weatherCode);
        const hujan    = isHujan(vals.weatherCode);
        const desc     = getWeatherDesc(vals.weatherCode);

        html += `<div class="weather-item ${hujan ? 'rain' : ''}" style="padding:8px 12px">
            <div class="weather-left">
                <span class="weather-time" style="font-weight:700;color:var(--text)">${jamLokal}</span>
                <span style="font-size:18px">${icon}</span>
                <div>
                    <div style="font-size:12px;font-weight:500">${desc}</div>
                    ${hujan ? `<div style="font-size:10px;color:var(--blue)">⚡ ${t.rain_pause}</div>` : ''}
                </div>
            </div>
            <div style="text-align:right">
                <div style="font-family:monospace;font-size:13px;font-weight:600">${Math.round(vals.temperature)}°C</div>
                <div style="font-size:10px;color:var(--text-dim)">☔ ${Math.round(vals.precipitationProbability)}%</div>
            </div>
        </div>`;
    });

    document.getElementById('cuacaMini').innerHTML = html;

    // CATATAN: rain_pause tidak lagi dikontrol dari sini.
    // Logika sepenuhnya dihandle oleh Laravel Scheduler (EvaluasiCuaca)
    // dan SensorController::terimaSensor() di sisi server.
    // Dashboard hanya MEMBACA status rain_pause dari API, tidak mengirimnya.
}

function renderCuacaLengkap(cuacaPerJam) {
    const data24Jam = cuacaPerJam.slice(0, 24);
    let html = ''; 
    let tanggalSebelumnya = '';

    data24Jam.forEach((c, index) => {
        const dateObj  = new Date(c.time);
        const jamLokal = dateObj.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const tglLokal = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        
        const vals     = c.values;
        const icon     = getWeatherIcon(vals.weatherCode);
        const hujan    = isHujan(vals.weatherCode);
        const desc     = getWeatherDesc(vals.weatherCode);

        // Safeguards Anti-Crash
        const wind = vals.windSpeed || 0;
        const vis = vals.visibility || 0;
        const rainInt = vals.precipitationIntensity || vals.rainIntensity || 0;
        const prob = vals.precipitationProbability || 0;
        const temp = vals.temperature || 0;

        if (tglLokal !== tanggalSebelumnya) {
            html += `<div style="padding:10px 14px; background:var(--bg2); margin:16px 0 8px 0; border-radius:var(--radius-sm); font-size:12px; font-weight:700; color:var(--text); letter-spacing:1px; border:1px solid var(--border)">
                📅 ${tglLokal}
            </div>`;
            tanggalSebelumnya = tglLokal;
        }

        const isSaatIni = index === 0; 
        html += `<div class="weather-item ${hujan ? 'rain' : ''}" style="${isSaatIni ? 'border: 2px solid var(--green); box-shadow: 0 0 10px var(--green-glow);' : ''}">
            <div class="weather-left">
                <span class="weather-time" style="width:45px; font-size:12px; font-weight:${isSaatIni ? '700' : 'normal'}; color:${isSaatIni ? 'var(--green)' : 'var(--text-dim)'}">
                    ${isSaatIni ? (currentLang === 'id' ? 'Skrg' : 'Now') : jamLokal}
                </span>
                <span style="font-size:20px">${icon}</span>
                <div>
                    <div style="font-size:13px; font-weight:500">${desc}</div>
                    <div style="font-size:11px; color:var(--text-dim)">💨 ${wind.toFixed(1)} km/h · 👁️ ${vis.toFixed(1)} km</div>
                </div>
            </div>
            <div style="text-align:right">
                <div style="font-family:monospace; font-size:13px; font-weight:600">${Math.round(temp)}°C</div>
                <div style="font-size:11px; color:var(--text-dim)">☔ Peluang: ${Math.round(prob)}%</div>
                ${hujan && rainInt > 0 ? `<div style="font-size:10px; color:var(--blue)">🌧️ ${rainInt.toFixed(1)}mm/h</div>` : ''}
            </div>
        </div>`;
    });
    document.getElementById('cuacaLengkap').innerHTML = html;
}

// Fungsi ini sekarang hanya untuk update tampilan saja.
// rain_pause tidak dikirim dari dashboard ke server —
// sepenuhnya dikelola oleh Laravel Scheduler (EvaluasiCuaca command).
function updateRainPause(status) {
    // Tidak ada lagi POST ke /api/pump/toggle dari sini.
    // rain_pause dikelola penuh oleh server (scheduler + terimaSensor).
}

/* ══ PENGATURAN ══ */
function muatPengaturan() {
    fetch('/api/settings')
        .then(r => r.json())
        .then(data => {
            document.getElementById('setBatasKering').value = data.batas_kering;
            document.getElementById('setBatasBasah').value  = data.batas_basah;
            document.getElementById('setBatasHujan').value  = data.batas_hujan;
            batasHujan = data.batas_hujan;

            // Update tampilan info di sensor card
            document.getElementById('batasKeringInfo').textContent = data.batas_kering;
            document.getElementById('batasBasahInfo').textContent  = data.batas_basah;
        });
}

function simpanPengaturan() {
    const batasKering = document.getElementById('setBatasKering').value;
    const batasBasah  = document.getElementById('setBatasBasah').value;
    const batasHujan  = document.getElementById('setBatasHujan').value;

    fetch('/api/settings', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            batas_kering: parseInt(batasKering),
            batas_basah:  parseInt(batasBasah),
            batas_hujan:  parseInt(batasHujan),
        })
    })
    .then(r => r.json())
    .then(data => {
        showToast('Pengaturan berhasil disimpan!', 'success');
        muatPengaturan(); // reload setting
        muatDataSensor(); // reload dashboard
    })
    .catch(() => showToast('Gagal menyimpan pengaturan!', 'error'));
}

</script>

</x-app-layout>