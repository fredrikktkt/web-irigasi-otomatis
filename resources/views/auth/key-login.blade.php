<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Terbatas - AquaFlow</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌿</text></svg>">
    <style>
        body {
            background-color: #080f0d; color: #e2f0eb;
            font-family: 'Outfit', sans-serif;
            display: flex; justify-content: center; align-items: center;
            height: 100vh; margin: 0;
        }
        .login-box {
            background: #111f1a; padding: 40px; border-radius: 14px;
            border: 1px solid #1f3a30; box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            width: 100%; max-width: 380px; text-align: center;
        }
        .icon {
            font-size: 40px; margin-bottom: 10px;
        }
        .title {
            font-size: 22px; font-weight: 700; margin-bottom: 5px; color: #2dd4bf;
        }
        .subtitle {
            font-size: 13px; color: #6aaa8e; margin-bottom: 30px;
        }
        .input-key {
            width: 100%; padding: 14px; background: #0d1a16;
            border: 1px solid #1f3a30; border-radius: 8px;
            color: #22c55e; font-size: 16px; font-family: monospace;
            text-align: center; letter-spacing: 2px; box-sizing: border-box;
            outline: none; transition: 0.3s; margin-bottom: 20px;
        }
        .input-key:focus {
            border-color: #22c55e; box-shadow: 0 0 10px rgba(34,197,94,0.2);
        }
        .btn-submit {
            width: 100%; padding: 14px; background: linear-gradient(135deg, #22c55e, #2dd4bf);
            border: none; border-radius: 8px; color: #fff;
            font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px); box-shadow: 0 5px 15px rgba(34,197,94,0.3);
        }
        .error-msg {
            color: #ef4444; font-size: 13px; margin-bottom: 15px;
            background: rgba(239,68,68,0.1); padding: 10px; border-radius: 6px;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="icon">🌿</div>
        <div class="title">AquaFlow System</div>
        <div class="subtitle">Sistem Irigasi Cerdas Terenkripsi</div>

        @if($errors->any())
            <div class="error-msg">
                ⚠️ {{ $errors->first('key_code') }}
            </div>
        @endif

        <form action="{{ route('key.process') }}" method="POST">
            @csrf
            <input type="text" name="access_key" class="input-key" placeholder="AQUA-XXXX-XXXX" required autocomplete="off" autofocus>
            <button type="submit" class="btn-submit">Buka Akses Kontrol</button>
        </form>
    </div>

</body>
</html>