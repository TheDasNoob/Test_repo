<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f7f9fc; color: #1f2937; }
        .container { max-width: 1100px; margin: 40px auto; padding: 24px; }
        .card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        h1 { margin-top: 0; }
        .summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .summary div { background: #eff6ff; padding: 16px; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { padding: 12px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f3f4f6; }
        .badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .ready { background: #dcfce7; color: #166534; }
        .low { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Inventory Dashboard</h1>
            <p>Berikut adalah data inventaris yang terhubung ke database.</p>

            <div class="summary">
                <div>
                    <strong>Total Item</strong>
                    <div>{{ $items->count() }}</div>
                </div>
                <div>
                    <strong>Stok Tersedia</strong>
                    <div>{{ $items->sum('quantity') }}</div>
                </div>
                <div>
                    <strong>Nilai Total</strong>
                    <div>Rp {{ number_format($items->sum(fn($item) => $item->quantity * $item->price), 0, ',', '.') }}</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>SKU</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->sku }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ strtolower($item->status) === 'low stock' ? 'low' : 'ready' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum ada data inventaris.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
