<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
    <style>
        :root {
            --bg: #f8f9fa; --card: #ffffff; --text: #0a192f; --muted: #4a5568; --accent: #0056b3; --accent2: #d97706; --border: #d9e2ec;
        }
        body.dark { --bg: #0d1117; --card: #161b22; --text: #ffffff; --muted: #8b949e; --accent: #00c4cc; --accent2: #39ff14; --border: #30363d; }
        body { font-family: Inter, Arial, sans-serif; margin: 0; background: var(--bg); color: var(--text); transition: all .25s ease; }
        .container { max-width: 1300px; margin: 24px auto; padding: 20px; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 10px 14px; border-radius: 10px; text-decoration: none; color: white; background: var(--accent); border: none; cursor: pointer; }
        .btn-danger { background: var(--accent2); }
        .btn-secondary { background: transparent; color: var(--text); border: 1px solid var(--border); }
        .alert { padding: 10px 12px; border-radius: 8px; margin-bottom: 12px; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); box-sizing: border-box; background: transparent; color: var(--text); }
        .full { grid-column: 1 / -1; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 10px; border-bottom: 1px solid var(--border); text-align: left; }
        th { background: rgba(0,0,0,.03); }
        .actions a { margin-right: 8px; }
        .nav-links { display:flex; gap:8px; flex-wrap:wrap; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="topbar">
                <div>
                    <h1 style="margin:0;">Biomedical Inventory</h1>
                    <p style="margin:6px 0 0; color: var(--muted);">Clinical asset management with accessible dark/light workflow.</p>
                </div>
                <div class="nav-links">
                    <a class="btn btn-secondary" href="{{ route('master.categories') }}">Kategori</a>
                    <a class="btn btn-secondary" href="{{ route('master.locations') }}">Lokasi</a>
                    <a class="btn btn-secondary" href="{{ route('master.suppliers') }}">Supplier</a>
                    <button class="btn btn-secondary" type="button" onclick="document.body.classList.toggle('dark');">Toggle Tema</button>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Logout</button>
                    </form>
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
                            <td>{{ $item->nama_alat }}</td>
                            <td>{{ $item->merk }}</td>
                            <td>{{ $item->SN }}</td>
                            <td>{{ $item->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->nama_ruangan ?? '-' }}</td>
                            <td>{{ $item->nama_supplier ?? '-' }}</td>
                            <td>Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $item->kondisi }}</td>
                            <td>{{ $item->status }}</td>
                            <td class="actions">
                                <a class="btn btn-secondary" href="{{ route('inventory.edit', $item->id) }}">Edit</a>
                                <form method="POST" action="{{ route('inventory.destroy', $item->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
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
