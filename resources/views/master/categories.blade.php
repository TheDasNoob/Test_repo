<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Kategori</title>
    <style>
        :root { --bg: #07111f; --bg-2: #0f172a; --card: rgba(255,255,255,0.92); --text: #0f172a; --muted: #475569; --accent: #2563eb; --accent-2: #14b8a6; --border: rgba(148,163,184,0.24); --shadow: 0 20px 50px rgba(15,23,42,0.16); }
        body.dark { --bg: #030712; --bg-2: #111827; --card: rgba(15,23,42,0.82); --text: #f8fafc; --muted: #cbd5e1; --accent: #38bdf8; --accent-2: #2dd4bf; --border: rgba(148,163,184,0.24); --shadow: 0 22px 50px rgba(2,6,23,0.45); }
        body { margin:0; font-family: Inter, Arial, sans-serif; min-height:100vh; background: radial-gradient(circle at top left, rgba(37,99,235,0.2), transparent 35%), linear-gradient(135deg, var(--bg), var(--bg-2)); color: var(--text); transition: all .25s ease; }
        .container { max-width: 1200px; margin: 24px auto; padding: 20px; }
        .card { background: var(--card); border:1px solid var(--border); border-radius: 24px; padding: 24px; box-shadow: var(--shadow); backdrop-filter: blur(16px); margin-bottom: 18px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-bottom:16px; }
        .brand-block { display:flex; align-items:center; gap:14px; min-width:0; }
        .brand-block .logo { width:58px; height:58px; border-radius:18px; padding:8px; background: linear-gradient(135deg, rgba(37,99,235,0.18), rgba(20,184,166,0.16)); object-fit:contain; box-shadow:0 10px 24px rgba(15,23,42,0.12); flex-shrink:0; }
        .brand-block h1 { margin:0; font-size: clamp(1.2rem, 2vw, 1.55rem); }
        .brand-block p { margin:6px 0 0; color: var(--muted); font-size:.95rem; }
        .btn { display:inline-flex; align-items:center; justify-content:center; padding:10px 14px; border-radius:999px; text-decoration:none; color:#fff; border:1px solid var(--border); background: linear-gradient(135deg, var(--accent), var(--accent-2)); box-shadow:0 10px 20px rgba(37,99,235,0.16); }
        .btn-secondary { background: rgba(255,255,255,0.72); color: var(--text); box-shadow:none; }
        body.dark .btn-secondary { background: rgba(15,23,42,0.62); }
        .switch { display:inline-flex; align-items:center; gap:8px; flex-wrap:wrap; }
        .switch button { border:none; cursor:pointer; padding:8px 12px; border-radius:999px; background: linear-gradient(135deg, var(--accent), var(--accent-2)); color:#fff; }
        .grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:12px; }
        label { display:block; margin-bottom:6px; font-weight:600; }
        input, textarea { width:100%; padding:10px 12px; border-radius:12px; border:1px solid var(--border); background: rgba(255,255,255,0.72); color: var(--text); box-sizing:border-box; }
        body.dark input, body.dark textarea { background: rgba(15,23,42,0.56); }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { padding:10px; border-bottom:1px solid var(--border); text-align:left; }
        th { color: var(--muted); background: rgba(37,99,235,0.08); }
        tbody tr:hover { background: rgba(37,99,235,0.05); }
        .actions a, .actions form { display:inline-block; }
        .nav-links { display:flex; gap:8px; flex-wrap:wrap; align-items:center; justify-content:flex-end; }
        .nav-shell { position: sticky; top: 12px; z-index: 20; margin: 8px 0 18px; padding: 10px 12px; border-radius: 16px; background: rgba(255,255,255,0.66); border: 1px solid var(--border); backdrop-filter: blur(14px); box-shadow: 0 10px 24px rgba(15,23,42,0.08); }
        body.dark .nav-shell { background: rgba(15,23,42,0.68); }
        .nav-chip { gap: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="topbar">
                <div class="brand-block">
                    <img src="{{ asset('bmp.svg') }}" class="logo" alt="logo">
                    <div>
                        <h1>Electro-Medical Inventory</h1>
                        <p>Alvio Wahyu Styawan</p>
                    </div>
                </div>
                <div class="switch">
                    <a class="btn btn-secondary nav-chip" href="{{ route('inventory.index') }}">📦 Inventory</a>
                    <button class="btn btn-secondary nav-chip" type="button" onclick="document.body.classList.toggle('dark');">🌗 gelap/terang</button>
                </div>
            </div>

            <div class="nav-shell">
                <div class="nav-links">
                    <a class="btn btn-secondary nav-chip" href="{{ route('master.categories') }}">🗂️ Kategori</a>
                    <a class="btn btn-secondary nav-chip" href="{{ route('master.locations') }}">📍 Lokasi</a>
                    <a class="btn btn-secondary nav-chip" href="{{ route('master.suppliers') }}">🏢 Supplier</a>
                    <a class="btn btn-secondary nav-chip" href="{{ route('workflow.transfers') }}">🔄 Transfer</a>
                    <a class="btn btn-secondary nav-chip" href="{{ route('workflow.maintenance') }}">🛠️ Maintenance</a>
                    <a class="btn btn-secondary nav-chip" href="{{ route('users.index') }}">👤 User</a>
                </div>
            </div>

            <form method="POST" action="{{ route('master.categories.store') }}">
                @csrf
                <div class="grid">
                    <div>
                        <label>Nama Kategori</label>
                        <input name="nama_kategori" required>
                    </div>
                    <div>
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" rows="3"></textarea>
                    </div>
                </div>
                <div style="margin-top:12px;"><button class="btn" type="submit">Tambah Kategori</button></div>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Daftar Kategori</h2>
            <table>
                <thead><tr><th>ID</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->nama_kategori }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td class="actions">
                                <form method="POST" action="{{ route('master.categories.destroy', $item->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-secondary" type="submit" onclick="return confirm('Hapus?')">Hapus</button>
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
