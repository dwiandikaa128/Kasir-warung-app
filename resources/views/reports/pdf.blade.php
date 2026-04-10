<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        h1 { font-size: 20px; margin-bottom: 5px; }
        h2 { font-size: 14px; margin: 20px 0 10px; border-bottom: 2px solid #0057cd; padding-bottom: 5px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 1px solid #ddd; padding-bottom: 15px; }
        .summary { display: flex; gap: 10px; margin-bottom: 20px; }
        .summary-card { flex: 1; border: 1px solid #ddd; border-radius: 8px; padding: 12px; }
        .summary-card .label { font-size: 10px; color: #666; text-transform: uppercase; letter-spacing: 1px; }
        .summary-card .value { font-size: 18px; font-weight: bold; margin-top: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 8px 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f5f5f5; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #666; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $nama_toko ?? 'Precision Merchant' }}</h1>
        <p>{{ $alamat_toko ?? '' }}</p>
        <p style="margin-top: 10px; font-weight: bold;">LAPORAN PENJUALAN - {{ strtoupper($periodLabel) }}</p>
    </div>

    <div class="summary">
        <div class="summary-card">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Jumlah Transaksi</div>
            <div class="value">{{ $jumlahTransaksi }}</div>
        </div>
        <div class="summary-card">
            <div class="label">Total Hutang</div>
            <div class="value">Rp {{ number_format($totalHutang, 0, ',', '.') }}</div>
        </div>
    </div>

    @if($produkTerlaris->isNotEmpty())
    <h2>Produk Terlaris</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Produk</th>
                <th class="text-right">Qty Terjual</th>
                <th class="text-right">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produkTerlaris as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->nama_barang }}</td>
                <td class="text-right">{{ $p->total_qty }}</td>
                <td class="text-right">Rp {{ number_format($p->total_revenue, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if($recentTransactions->isNotEmpty())
    <h2>Daftar Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Invoice</th>
                <th>Pelanggan</th>
                <th>Metode</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentTransactions as $trx)
            <tr>
                <td>{{ $trx->tanggal->format('d/m/Y H:i') }}</td>
                <td>{{ $trx->kode_transaksi }}</td>
                <td>{{ $trx->nama_pelanggan ?? 'Umum' }}</td>
                <td>{{ ucfirst($trx->metode_pembayaran) }}</td>
                <td class="text-right">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} | {{ $nama_toko ?? 'Precision Merchant' }} POS System</p>
    </div>
</body>
</html>
