<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <style>
        :root {
            --bg: #07111f; --bg-2: #0f172a; --card: rgba(255,255,255,0.92); --text: #0f172a; --muted: #475569; --accent: #2563eb; --accent-2: #14b8a6; --border: rgba(148,163,184,0.24); --shadow: 0 20px 50px rgba(15,23,42,0.16);
        }
        body.dark { --bg: #030712; --bg-2: #111827; --card: rgba(15,23,42,0.82); --text: #f8fafc; --muted: #cbd5e1; --accent: #38bdf8; --accent-2: #2dd4bf; --border: rgba(148,163,184,0.24); --shadow: 0 22px 50px rgba(2,6,23,0.45); }
        body { font-family: Inter, Arial, sans-serif; margin: 0; min-height: 100vh; background: radial-gradient(circle at top left, rgba(37,99,235,0.2), transparent 35%), linear-gradient(135deg, var(--bg), var(--bg-2)); color: var(--text); transition: all .25s ease; }
        .container { max-width: 1380px; margin: 24px auto; padding: 20px; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 24px; box-shadow: var(--shadow); backdrop-filter: blur(16px); margin-bottom: 20px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 16px; flex-wrap: wrap; }
        .brand-block { display:flex; align-items:center; gap:14px; min-width:0; }
        .brand-block .logo { width: 58px; height: 58px; border-radius: 18px; padding: 8px; background: linear-gradient(135deg, rgba(37,99,235,0.18), rgba(20,184,166,0.16)); object-fit: contain; box-shadow: 0 10px 24px rgba(15,23,42,0.12); flex-shrink: 0; }
        .brand-block h1 { margin:0; font-size: clamp(1.2rem, 2vw, 1.55rem); }
        .brand-block p { margin:6px 0 0; color: var(--muted); font-size: .95rem; }
        .btn { display: inline-flex; align-items:center; justify-content:center; padding: 10px 14px; border-radius: 999px; text-decoration: none; color: white; background: linear-gradient(135deg, var(--accent), var(--accent-2)); border: none; cursor: pointer; box-shadow: 0 10px 20px rgba(37,99,235,0.16); }
        .btn-danger { background: linear-gradient(135deg, #f97316, #ef4444); }
        .btn-secondary { background: rgba(255,255,255,0.72); color: var(--text); border: 1px solid var(--border); box-shadow: none; }
        body.dark .btn-secondary { background: rgba(15,23,42,0.62); }
        .alert { padding: 12px 14px; border-radius: 12px; margin-bottom: 12px; }
        .alert-success { background: rgba(34,197,94,0.16); color: #166534; }
        .alert-error { background: rgba(248,113,113,0.18); color: #991b1b; }
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: 700; }
        input, select, textarea { width: 100%; padding: 10px 12px; border-radius: 12px; border: 1px solid var(--border); box-sizing: border-box; background: rgba(255,255,255,0.72); color: var(--text); }
        body.dark input, body.dark select, body.dark textarea { background: rgba(15,23,42,0.56); }
        .full { grid-column: 1 / -1; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 12px; border-bottom: 1px solid var(--border); text-align: left; }
        th { background: rgba(37,99,235,0.08); color: var(--muted); font-weight: 700; }
        tbody tr:hover { background: rgba(37,99,235,0.05); }
        .actions a { margin-right: 8px; }
        .nav-links { display:flex; gap:8px; flex-wrap:wrap; align-items:center; justify-content:flex-end; }
        .nav-shell { position: sticky; top: 12px; z-index: 20; margin: 8px 0 18px; padding: 10px 12px; border-radius: 16px; background: rgba(255,255,255,0.66); border: 1px solid var(--border); backdrop-filter: blur(14px); box-shadow: 0 10px 24px rgba(15,23,42,0.08); }
        body.dark .nav-shell { background: rgba(15,23,42,0.68); }
        .nav-chip { gap: 8px; }
        .nav-chip .icon { font-size: 1rem; }
        .nav-links form { margin: 0; }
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
                <div class="nav-links">
                    <a class="btn btn-secondary nav-chip" href="{{ route('inventory.index') }}">📦 Inventory</a>
                    <button class="btn btn-secondary nav-chip" type="button" onclick="document.body.classList.toggle('dark');">🌗 gelap/terang</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-secondary nav-chip" type="submit">🚪 Logout</button>
                    </form>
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

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <h3>{{ isset($item) ? 'Edit Data Alat' : 'Tambah Data Alat' }}</h3>
            <form method="POST" action="{{ isset($item) ? route('inventory.update', $item->id) : route('inventory.store') }}">
                @csrf
                @if (isset($item))
                    @method('PUT')
                @endif

                <div>
                    <label>Nama Alat</label>
                    <input name="nama_alat" value="{{ old('nama_alat', $item->nama_alat ?? '') }}" required>
                </div>
                <div>
                    <label>Merk</label>
                    <input name="merk" value="{{ old('merk', $item->merk ?? '') }}" required>
                </div>
                <div>
                    <label>Tipe</label>
                    <input name="tipe" value="{{ old('tipe', $item->tipe ?? '') }}">
                </div>
                <div>
                    <label>Serial Number</label>
                    <input name="SN" value="{{ old('SN', $item->SN ?? '') }}" required>
                </div>
                <div>
                    <label>Kategori</label>
                    <select name="kategori_id">
                        <option value="">-- Pilih --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('kategori_id', $item->kategori_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Lokasi</label>
                    <select name="lokasi_id">
                        <option value="">-- Pilih --</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" {{ old('lokasi_id', $item->lokasi_id ?? '') == $location->id ? 'selected' : '' }}>{{ $location->nama_ruangan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Supplier</label>
                    <select name="supplier_id">
                        <option value="">-- Pilih --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $item->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>{{ $supplier->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Tahun Pembelian</label>
                    <input type="number" name="tahun_pembelian" value="{{ old('tahun_pembelian', $item->tahun_pembelian ?? '') }}">
                </div>
                <div>
                    <label>Harga</label>
                    <input type="number" name="harga" value="{{ old('harga', $item->harga ?? '') }}">
                </div>
                <div>
                    <label>Kondisi</label>
                    <select name="kondisi">
                        @foreach (['Baik','Rusak Ringan','Rusak Berat','Tidak Berfungsi'] as $condition)
                            <option value="{{ $condition }}" {{ old('kondisi', $item->kondisi ?? '') == $condition ? 'selected' : '' }}>{{ $condition }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Status</label>
                    <select name="status">
                        @foreach (['Tersedia','Dipinjam','Maintenance','Hilang'] as $status)
                            <option value="{{ $status }}" {{ old('status', $item->status ?? '') == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="full">
                    <button class="btn" type="submit">{{ isset($item) ? 'Simpan Perubahan' : 'Tambah Data' }}</button>
                    @if (isset($item))
                        <a class="btn btn-secondary" href="{{ route('inventory.index') }}" style="margin-left:8px;">Batal</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top:0;">Daftar Alat</h2>
            <form method="GET" action="{{ route('inventory.index') }}" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-bottom:12px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, SN, merk, tipe..." style="max-width:320px;">
                <button class="btn" type="submit">Cari</button>
                @if (request('search'))
                    <a class="btn btn-secondary" href="{{ route('inventory.index') }}">Reset</a>
                @endif
            </form>
            <table>
                <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Merk</th>
                        <th>SN</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Supplier</th>
                        <th>Harga</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->nama_alat ?? $item->name }}</td>
                            <td>{{ $item->merk ?? '-' }}</td>
                            <td>{{ $item->SN ?? $item->sku }}</td>
                            <td>{{ $item->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->nama_ruangan ?? '-' }}</td>
                            <td>{{ $item->nama_supplier ?? '-' }}</td>
                            <td>Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $item->kondisi }}</td>
                            <td>{{ $item->status }}</td>
                            <td class="actions">
                                <a class="btn btn-secondary" href="{{ route('inventory.edit', $item->id) }}">✏️ Edit</a>
                                <a class="btn btn-secondary" href="{{ route('workflow.maintenance') }}?alat_id={{ $item->id }}">🛠️ Maintenance</a>
                                <form method="POST" action="{{ route('inventory.destroy', $item->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit" onclick="return confirm('Hapus data ini?')">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">Belum ada data alat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
