@extends('layouts.app')
@section('title', 'Struk Pembayaran')

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-10 bg-surface">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <nav class="flex gap-2 text-[10px] font-bold text-on-surface-variant mb-2 uppercase tracking-[0.2em]">
                    <span>Transaksi</span>
                    <span class="opacity-30">/</span>
                    <span class="text-primary">Preview Struk</span>
                </nav>
                <h2 class="font-headline text-2xl md:text-3xl font-extrabold tracking-tight">Konfirmasi Pembayaran</h2>
                <p class="text-on-surface-variant mt-1.5 max-w-lg text-sm">Periksa detail transaksi sebelum mencetak struk.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('cashier.index') }}" class="px-6 py-3 rounded-xl bg-surface-container-high text-on-surface font-bold hover:bg-surface-container-highest transition-all text-sm">
                    Kembali
                </a>
                <button onclick="window.print()" class="px-6 py-3 rounded-xl signature-gradient text-white font-bold flex items-center gap-2 shadow-lg shadow-primary/25 hover:-translate-y-0.5 transition-all text-sm">
                    <span class="material-symbols-outlined text-lg">print</span> Cetak Struk
                </button>
                <a href="{{ route('receipt.pdf', $transaction) }}" class="px-6 py-3 rounded-xl bg-slate-900 text-white font-bold flex items-center gap-2 shadow-lg hover:-translate-y-0.5 transition-all text-sm">
                    <span class="material-symbols-outlined text-lg">download</span> PDF
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Meta Info -->
            <div class="lg:col-span-5 space-y-6">
                <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-primary"></div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-[10px] text-on-surface-variant font-black tracking-[0.15em] uppercase">Detail Status</span>
                        @if($transaction->metode_pembayaran === 'tunai')
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-black border border-emerald-100">BERHASIL</span>
                        @else
                        <span class="px-3 py-1 rounded-full bg-orange-50 text-orange-700 text-[10px] font-black border border-orange-100">HUTANG</span>
                        @endif
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Metode Bayar</span>
                            <span class="text-sm font-bold flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-lg">
                                <span class="material-symbols-outlined text-base text-primary">payments</span>
                                {{ $transaction->metode_pembayaran === 'tunai' ? 'Tunai' : 'Hutang' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Kasir</span>
                            <span class="text-sm font-bold">{{ $transaction->user->name ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Waktu</span>
                            <span class="text-sm font-bold text-right text-on-surface-variant">{{ $transaction->tanggal->format('d M Y, H:i') }}</span>
                        </div>
                        @if($transaction->nama_pelanggan)
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Pelanggan</span>
                            <span class="text-sm font-bold">{{ $transaction->nama_pelanggan }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                @if($transaction->metode_pembayaran === 'hutang')
                <div class="p-6 rounded-2xl bg-white border border-slate-100 shadow-sm">
                    <h3 class="font-headline text-base font-extrabold mb-4">Info Hutang</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-on-surface-variant">Total</span>
                            <span class="font-bold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-on-surface-variant">Dibayar</span>
                            <span class="font-bold text-emerald-600">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm pt-2 border-t border-slate-100">
                            <span class="font-bold">Sisa Hutang</span>
                            <span class="font-extrabold text-orange-600">Rp {{ number_format($transaction->sisa_hutang, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right: Receipt -->
            <div class="lg:col-span-7">
                <div class="bg-white p-8 md:p-12 shadow-lg border border-slate-100 rounded-2xl font-mono text-[13px] text-slate-900 leading-relaxed max-w-md mx-auto" id="printArea">
                    <!-- Receipt Header -->
                    <div class="text-center mb-8">
                        <h4 class="font-headline text-xl font-black uppercase tracking-tighter text-on-surface mb-2" style="font-family: Manrope, sans-serif;">{{ $settings['nama_toko'] }}</h4>
                        @if($settings['alamat_toko'])
                        <p class="text-[10px] text-slate-500 leading-tight max-w-[200px] mx-auto">{{ $settings['alamat_toko'] }}</p>
                        @endif
                        @if($settings['telepon_toko'])
                        <p class="text-[10px] text-slate-500">Telp: {{ $settings['telepon_toko'] }}</p>
                        @endif
                    </div>

                    <div class="border-b-2 border-dashed border-slate-200 my-5"></div>

                    <div class="space-y-1.5 mb-6">
                        <div class="flex justify-between items-baseline">
                            <span class="text-[11px] text-slate-500 uppercase">No. Transaksi</span>
                            <span class="font-bold text-slate-900">{{ $transaction->kode_transaksi }}</span>
                        </div>
                        <div class="flex justify-between items-baseline">
                            <span class="text-[11px] text-slate-500 uppercase">Tanggal</span>
                            <span class="font-medium">{{ $transaction->tanggal->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-baseline">
                            <span class="text-[11px] text-slate-500 uppercase">Kasir</span>
                            <span class="font-medium">{{ $transaction->user->name ?? '-' }}</span>
                        </div>
                        @if($transaction->nama_pelanggan)
                        <div class="flex justify-between items-baseline">
                            <span class="text-[11px] text-slate-500 uppercase">Pelanggan</span>
                            <span class="font-medium">{{ $transaction->nama_pelanggan }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="border-b-2 border-dashed border-slate-200 my-5"></div>

                    <div class="space-y-4 mb-6">
                        @foreach($transaction->items as $item)
                        <div class="flex flex-col">
                            <span class="font-bold text-slate-900">{{ $item->nama_barang }}</span>
                            <div class="flex justify-between text-xs mt-1 text-slate-600">
                                <span>{{ $item->jumlah }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                <span class="font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-b-2 border-dashed border-slate-200 my-5"></div>

                    <div class="space-y-2">
                        <div class="flex justify-between font-black text-lg pt-2 text-slate-900">
                            <span>TOTAL</span>
                            <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="border-b-2 border-dashed border-slate-200 my-5"></div>

                    <div class="space-y-1.5 mb-8">
                        <div class="flex justify-between text-slate-600">
                            <span>Bayar ({{ $transaction->metode_pembayaran === 'tunai' ? 'Tunai' : 'Hutang' }})</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</span>
                        </div>
                        @if($transaction->metode_pembayaran === 'tunai')
                        <div class="flex justify-between text-slate-600">
                            <span>Kembali</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</span>
                        </div>
                        @else
                        <div class="flex justify-between text-orange-600">
                            <span>Sisa Hutang</span>
                            <span class="font-bold">Rp {{ number_format($transaction->sisa_hutang, 0, ',', '.') }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="text-center mt-10">
                        <p class="font-black text-xs tracking-widest text-slate-900">TERIMA KASIH</p>
                        <p class="text-[9px] mt-2 text-slate-500 leading-normal max-w-[240px] mx-auto italic">Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan kecuali ada perjanjian khusus.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
@media print {
    body * { visibility: hidden; }
    #printArea, #printArea * { visibility: visible; }
    #printArea { position: absolute; left: 0; top: 0; width: 80mm; padding: 5mm; font-size: 11px; }
}
</style>
@endpush
@endsection
