<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <style>
        :root { --bg:#f8f9fa; --card:#ffffff; --text:#0a192f; --muted:#4a5568; --accent:#0056b3; --accent2:#d97706; --border:#d9e2ec; }
        body.dark { --bg:#0d1117; --card:#161b22; --text:#ffffff; --muted:#8b949e; --accent:#00c4cc; --accent2:#39ff14; --border:#30363d; }
        body { margin:0; font-family:Inter,Arial,sans-serif; background:var(--bg); color:var(--text); transition:all .25s ease; }
        .container { max-width:1200px; margin:24px auto; padding:20px; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:20px; margin-bottom:18px; }
        .topbar { display:flex; justify-content:space-between; gap:12px; align-items:center; flex-wrap:wrap; }
        .btn { display:inline-block; padding:10px 14px; border-radius:10px; text-decoration:none; background:var(--accent); color:#fff; border:none; cursor:pointer; }
        .btn-secondary { background:transparent; color:var(--text); border:1px solid var(--border); }
        .grid { display:grid; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:12px; }
        label { display:block; margin-bottom:6px; font-weight:600; }
        input, select { width:100%; padding:10px; border-radius:10px; border:1px solid var(--border); background:transparent; color:var(--text); box-sizing:border-box; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { padding:10px; border-bottom:1px solid var(--border); text-align:left; }
        th { color:var(--muted); }
        .header-wrap { position:relative; padding-top:40px; }
        .logo { position:absolute; top:10px; right:10px; width:54px; height:54px; object-fit:contain; }
        .logo.left { left:10px; right:auto; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card header-wrap">
            <img src="{{ asset('bmp.svg') }}" class="logo" alt="logo">
            <img src="{{ asset('bmp.svg') }}" class="logo left" alt="logo">
            <div class="topbar">
                <div>
                    <h1 style="margin:0;">Electro-Medical Inventory</h1>
                    <p style="margin:6px 0 0; color:var(--muted);">Alvio Wahyu Styawan</p>
                </div>
                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                    <a class="btn btn-secondary" href="{{ route('inventory.index') }}">Inventory</a>
                    <a class="btn btn-secondary" href="{{ route('master.categories') }}">Kategori</a>
                    <a class="btn btn-secondary" href="{{ route('workflow.transfers') }}">Transfer</a>
                    <button class="btn btn-secondary" type="button" onclick="document.body.classList.toggle('dark');">Toggle Tema</button>
                </div>
            </div>

            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                <div class="grid">
                    <div><label>Nama</label><input name="nama" required></div>
                    <div><label>Email</label><input name="email" type="email" required></div>
                    <div><label>Password</label><input name="password" type="password" required></div>
                    <div><label>Role</label><select name="role"><option>Admin</option><option>Staff</option><option>Dokter</option><option>Perawat</option></select></div>
                    <div><label>Departemen</label><input name="departemen"></div>
                    <div><label>No. Telepon</label><input name="no_telp"></div>
                </div>
                <div style="margin-top:12px;"><button class="btn" type="submit">Tambah User</button></div>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Daftar User</h2>
            <table>
                <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Departemen</th><th>No. Telp</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->nama }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>{{ $user->departemen }}</td>
                            <td>{{ $user->no_telp }}</td>
                            <td>
                                <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-secondary" type="submit" onclick="return confirm('Hapus user ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
