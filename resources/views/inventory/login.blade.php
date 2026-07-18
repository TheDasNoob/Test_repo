<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Inventory</title>
    <style>
        body { font-family: Inter, Arial, sans-serif; margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px; background: radial-gradient(circle at top left, rgba(37,99,235,0.24), transparent 35%), linear-gradient(135deg, #07111f, #0f172a); color: #f8fafc; }
        .card { background: rgba(255,255,255,0.95); color: #0f172a; padding: 32px; border-radius: 24px; width: 100%; max-width: 440px; box-shadow: 0 25px 60px rgba(2,6,23,0.35); border: 1px solid rgba(255,255,255,0.3); }
        .brand { display:flex; align-items:center; gap:12px; margin-bottom:16px; }
        .brand img { width:54px; height:54px; border-radius:16px; padding:6px; background: linear-gradient(135deg, rgba(37,99,235,0.18), rgba(20,184,166,0.16)); }
        h1 { margin: 0; font-size: 1.45rem; }
        .subtitle { margin: 4px 0 0; color: #475569; font-size: .95rem; }
        .alert { padding: 10px 12px; border-radius: 12px; margin-bottom: 12px; background: #fee2e2; color: #991b1b; }
        label { display: block; margin-bottom: 6px; font-weight: 700; }
        input { width: 100%; padding: 10px 12px; margin-bottom: 14px; border: 1px solid #d1d5db; border-radius: 12px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; border: none; border-radius: 999px; background: linear-gradient(135deg, #2563eb, #14b8a6); color: white; cursor: pointer; box-shadow: 0 10px 20px rgba(37,99,235,0.18); }
        .hint { font-size: 13px; color: #64748b; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="brand">
            <img src="{{ asset('bmp.svg') }}" alt="logo">
            <div>
                <h1>Electro-Medical Inventory</h1>
                <p class="subtitle">Alvio Wahyu Styawan</p>
            </div>
        </div>
        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        @if (session('success'))
            <div class="alert" style="background:#dcfce7;color:#166534;">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label for="id">ID</label>
            <input id="id" name="id" value="{{ old('id') }}" placeholder="admin" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="admin123" required>

            <button type="submit">Masuk</button>
        </form>

        <div class="hint">Default login: ID = admin, Password = admin123</div>
    </div>
</body>
</html>
