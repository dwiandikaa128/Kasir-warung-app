<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 11px; line-height: 1.4; color: #000; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; margin: 3px 0; }
        .item-name { font-weight: bold; margin-bottom: 2px; }
        .total-row { font-size: 14px; font-weight: bold; margin: 5px 0; }
        .footer { margin-top: 15px; font-size: 9px; }
        h1 { font-size: 16px; margin-bottom: 3px; }
    </style>
</head>
<body>
    <div class="center">
        <h1>{{ $settings['nama_toko'] }}</h1>
        @if($settings['alamat_toko'])<p>{{ $settings['alamat_toko'] }}</p>@endif
        @if($settings['telepon_toko'])<p>Telp: {{ $settings['telepon_toko'] }}</p>@endif
    </div>

    <div class="divider"></div>

    <div class="row"><span>No. Transaksi</span><span class="bold">{{ $transaction->kode_transaksi }}</span></div>
    <div class="row"><span>Tanggal</span><span>{{ $transaction->tanggal->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span>Kasir</span><span>{{ $transaction->user->name ?? '-' }}</span></div>
    @if($transaction->nama_pelanggan)
    <div class="row"><span>Pelanggan</span><span>{{ $transaction->nama_pelanggan }}</span></div>
    @endif

    <div class="divider"></div>

    @foreach($transaction->items as $item)
    <div>
        <div class="item-name">{{ $item->nama_barang }}</div>
        <div class="row">
            <span>{{ $item->jumlah }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
    @endforeach

    <div class="divider"></div>

    <div class="row total-row">
        <span>TOTAL</span>
        <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
    </div>

    <div class="divider"></div>

    <div class="row">
        <span>Bayar ({{ $transaction->metode_pembayaran === 'tunai' ? 'Tunai' : 'Hutang' }})</span>
        <span class="bold">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</span>
    </div>
    @if($transaction->metode_pembayaran === 'tunai')
    <div class="row">
        <span>Kembali</span>
        <span class="bold">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</span>
    </div>
    @else
    <div class="row">
        <span>Sisa Hutang</span>
        <span class="bold">Rp {{ number_format($transaction->sisa_hutang, 0, ',', '.') }}</span>
    </div>
    @endif

    <div class="divider"></div>

    <div class="center footer">
        <p class="bold">TERIMA KASIH</p>
        <p style="margin-top: 5px;">Barang yang sudah dibeli tidak dapat<br>ditukar/dikembalikan.</p>
    </div>
</body>
</html>
