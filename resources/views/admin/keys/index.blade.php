<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
   <title>Manajemen Key - AquaFlow</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🔑</text></svg>">
    <style>
        /* ═══════════════════════════════════════
           BASE STYLES
        ═══════════════════════════════════════ */
        body {
            background-color: #080f0d; color: #e2f0eb;
            font-family: 'Outfit', sans-serif; margin: 0; padding: 20px;
        }
        .container { max-width: 900px; margin: 0 auto; }
        
        .header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 30px; border-bottom: 1px solid #1f3a30; padding-bottom: 15px; 
            flex-wrap: wrap; gap: 15px;
        }
        .title { font-size: 20px; font-weight: bold; color: #2dd4bf; }
        .header-actions { display: flex; gap: 10px; }
        
        .btn { 
            padding: 10px 16px; border-radius: 8px; text-decoration: none; 
            font-size: 13px; font-weight: bold; cursor: pointer; transition: 0.3s; border: none;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .btn-dash { background: #172820; color: #6aaa8e; border: 1px solid #1f3a30; }
        .btn-dash:hover { color: #2dd4bf; border-color: #2dd4bf; }
        .btn-logout { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }
        .btn-logout:hover { background: #ef4444; color: #fff; }

        .card { background: #111f1a; border: 1px solid #1f3a30; border-radius: 12px; padding: 24px; margin-bottom: 24px; }
        .alert-success { background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 15px; border-radius: 8px; border: 1px solid rgba(34, 197, 94, 0.3); margin-bottom: 20px; font-weight: bold; font-size: 14px;}
        
        /* ═══════════════════════════════════════
           FORM
        ═══════════════════════════════════════ */
        .form-group { display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; }
        .input-wrapper { flex: 1; min-width: 200px; width: 100%; }
        .input-label { display: block; margin-bottom: 8px; font-size: 12px; color: #6aaa8e; text-transform: uppercase; font-weight: bold; letter-spacing: 1px;}
        .input-text { width: 100%; box-sizing: border-box; padding: 14px 15px; background: #0d1a16; border: 1px solid #1f3a30; border-radius: 8px; color: #e2f0eb; font-size: 14px; outline: none; transition: 0.3s; }
        .input-text:focus { border-color: #22c55e; box-shadow: 0 0 0 2px rgba(34,197,94,0.2); }
        .btn-submit { background: linear-gradient(135deg, #22c55e, #2dd4bf); color: #fff; padding: 14px 24px; white-space: nowrap; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(34,197,94,0.3); }
        
        /* ═══════════════════════════════════════
           TABLE (DESKTOP)
        ═══════════════════════════════════════ */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #1f3a30; font-size: 14px; }
        th { color: #6aaa8e; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .key-badge { background: #0d1a16; border: 1px dashed #22c55e; padding: 6px 12px; border-radius: 6px; color: #22c55e; font-family: monospace; font-weight: bold; letter-spacing: 1px; font-size: 14px;}
        .btn-delete { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); padding: 8px 12px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s; font-size: 12px; }
        .btn-delete:hover { background: #ef4444; color: #fff; }

        /* ═══════════════════════════════════════
           RESPONSIVE MOBILE (HP)
        ═══════════════════════════════════════ */
        @media (max-width: 768px) {
            body { padding: 15px; }
            .card { padding: 15px; }
            .btn-submit { width: 100%; }
            .header { flex-direction: column; align-items: flex-start; }
            .header-actions { width: 100%; }
            .header-actions a, .header-actions form, .header-actions button { flex: 1; width: 100%; text-align: center; }

            /* Mengubah Tabel Menjadi Bentuk Kartu (Card) di HP */
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; } /* Sembunyikan header tabel */
            
            tr { 
                border: 1px solid #1f3a30; border-radius: 12px; 
                margin-bottom: 15px; background: #0d1a16; padding: 10px; 
            }
            td { 
                border: none; border-bottom: 1px dashed #1f3a30; 
                position: relative; padding: 12px 10px; 
                display: flex; flex-direction: column; gap: 8px;
            }
            td:last-child { border-bottom: none; align-items: stretch; }
            
            /* Menambahkan label di atas setiap data pada HP */
            td::before { 
                content: attr(data-label); 
                font-size: 11px; color: #6aaa8e; text-transform: uppercase; 
                font-weight: bold; letter-spacing: 1px;
            }
            .btn-delete { width: 100%; padding: 12px; font-size: 14px; } /* Tombol cabut jadi besar di HP */
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div class="title">🛡️ ADMIN PORTAL</div>
        <div class="header-actions">
            <a href="/dashboard" class="btn btn-dash">⬅ Dashboard IoT</a>
            <form action="{{ route('admin.secret.logout') }}" method="POST" style="margin:0; flex:1;">
                @csrf
                <button type="submit" class="btn btn-logout" style="width:100%;">Tutup Portal</button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="alert-success">✅ {{ session('success') }}</div>
@endif

@if(session('new_key'))
    <div class="alert-success" style="background: rgba(234, 179, 8, 0.1); color: #facc15; border-color: #ca8a04;">
        ⚠️ <strong>SIMPAN KODE INI SEKARANG!</strong><br>
        Ini adalah satu-satunya waktu kode akses ini ditampilkan. Jika halaman ini dimuat ulang, Anda tidak akan bisa melihatnya lagi.<br><br>
        <div style="background: #000; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 18px; letter-spacing: 2px; color: #2dd4bf; word-break: break-all;">
            {{ session('new_key') }}
        </div>
    </div>
@endif
    <div class="card">
        <h3 style="margin-top:0; color:#e2f0eb; font-size:18px;">➕ Generate Access Key Baru</h3>
        <p style="color:#6aaa8e; font-size:13px; margin-bottom:20px;">Berikan nama label (misal: "Teknisi Sektor 2" atau "Super Admin").</p>
        
        <form action="{{ route('admin.keys.store') }}" method="POST" class="form-group">
            @csrf
            <div class="input-wrapper">
                <label class="input-label">Label Pemilik Key</label>
                <input type="text" name="label" class="input-text" placeholder="Masukkan nama..." required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-submit">Generate Key</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-top:0; color:#e2f0eb; font-size:18px;">🔑 Daftar Access Key Aktif</h3>
        
        <table>
            <thead>
                <tr>
                    <th>Label / Pemilik</th>
                    <th>Kode Rahasia (Access Key)</th>
                    <th>Tanggal Dibuat</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keys as $key)
                <tr>
                    <td data-label="Label / Pemilik" style="font-weight:bold; color:#fff;">{{ $key->label }}</td>
                    
                    <td data-label="Kode Rahasia">
    <span class="key-badge" style="color: #6aaa8e; border-color: #1f3a30;">•••••••••••••••• (Tersembunyi)</span>
</td>
                    
                    <td data-label="Tanggal Dibuat" style="color:#6aaa8e; font-size:13px;">
                        {{ $key->created_at->format('d M Y - H:i') }}
                    </td>
                    
                    <td data-label="Aksi" style="text-align:right;">
                        <form action="{{ route('admin.keys.destroy', $key->id) }}" method="POST" style="margin:0;" 
                              onsubmit="return confirm('Peringatan: Mencabut key \'{{ $key->label }}\' akan membuat penggunanya langsung ter-logout. Lanjutkan?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Cabut Akses</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($keys->isEmpty())
                <tr>
                    <td colspan="4" style="text-align:center; color:#6aaa8e; padding:30px;">Belum ada key yang digenerate.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

</body>
</html>