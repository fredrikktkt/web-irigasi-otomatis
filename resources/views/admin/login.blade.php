<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classified Access</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🌿</text></svg>">
    <style>
        body { background-color: #050908; color: #2dd4bf; font-family: monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: #0a1411; border: 1px solid #1f3a30; padding: 40px; border-radius: 12px; width: 100%; max-width: 350px; box-shadow: 0 10px 30px rgba(0,0,0,0.8); }
        .title { text-align: center; font-size: 20px; margin-bottom: 30px; letter-spacing: 2px; color: #e2f0eb; }
        .input-group { margin-bottom: 20px; }
        label { display: block; font-size: 12px; margin-bottom: 5px; color: #6aaa8e; text-transform: uppercase; }
        input { width: 100%; box-sizing: border-box; padding: 12px; background: #050908; border: 1px solid #1f3a30; border-radius: 6px; color: #e2f0eb; font-family: monospace; outline: none; transition: 0.3s; }
        input:focus { border-color: #22c55e; box-shadow: 0 0 10px rgba(34,197,94,0.2); }
        button { width: 100%; padding: 14px; background: #15803d; border: 1px solid #22c55e; color: #fff; font-weight: bold; font-family: monospace; font-size: 14px; border-radius: 6px; cursor: pointer; transition: 0.3s; text-transform: uppercase; letter-spacing: 2px; }
        button:hover { background: #22c55e; box-shadow: 0 0 15px rgba(34,197,94,0.4); }
        .error { background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px; font-size: 12px; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 6px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="title">/// ADMIN_PORTAL ///</div>
    
    @if(session('error'))
        <div class="error">⚠️ {{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.secret.process') }}" method="POST">
        @csrf
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required autocomplete="off" autofocus>
        </div>
        <div class="input-group">
            <label>Master Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">AUTHORIZE</button>
    </form>
</div>

</body>
</html>