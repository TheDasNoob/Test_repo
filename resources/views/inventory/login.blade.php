<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Inventory</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fb; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: white; padding: 32px; border-radius: 16px; width: 100%; max-width: 420px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; }
        .alert { padding: 10px; border-radius: 8px; margin-bottom: 12px; background: #fee2e2; color: #991b1b; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-bottom: 14px; border: 1px solid #d1d5db; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; border: none; border-radius: 8px; background: #2563eb; color: white; cursor: pointer; }
        .hint { font-size: 13px; color: #6b7280; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Electro-Medical Inventory</h1>
        <p style="margin-top:-8px; color:#6b7280;">Alvio Wahyu Styawan</p>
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
