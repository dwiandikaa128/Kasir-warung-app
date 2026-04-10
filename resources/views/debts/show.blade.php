@extends('layouts.app')
@section('title', 'Detail Hutang')

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-10 space-y-8 bg-surface">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('debts.index') }}" class="text-sm text-primary font-bold flex items-center gap-1 mb-4 hover:underline">
                <span class="material-symbols-outlined text-lg">arrow_back</span> Kembali
            </a>
            <h2 class="font-headline text-2xl md:text-3xl font-extrabold tracking-tight">Detail Hutang</h2>
            <p class="text-on-surface-variant mt-1 text-sm">{{ $transaction->kode_transaksi }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Transaction Info -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-primary rounded-l-2xl"></div>
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-[10px] text-on-surface-variant font-black tracking-[0.15em] uppercase">Info Pelanggan</span>
                        @if($transaction->status_hutang === 'lunas')
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-black border border-emerald-100">LUNAS</span>
                        @else
                        <span class="px-3 py-1 rounded-full bg-orange-50 text-orange-700 text-[10px] font-black border border-orange-100">BELUM LUNAS</span>
                        @endif
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Nama</span>
                            <span class="text-sm font-bold">{{ $transaction->nama_pelanggan ?? 'Umum' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Kontak</span>
                            <span class="text-sm font-bold">{{ $transaction->kontak_pelanggan ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Tanggal Transaksi</span>
                            <span class="text-sm font-bold">{{ $transaction->tanggal->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-on-surface-variant">Kasir</span>
                            <span class="text-sm font-bold">{{ $transaction->user->name ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Financial Summary -->
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <h3 class="font-headline text-base font-extrabold mb-5">Ringkasan Keuangan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-on-surface-variant">Total Belanja</span>
                            <span class="font-bold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-on-surface-variant">Sudah Dibayar</span>
                            <span class="font-bold text-emerald-600">Rp {{ number_format($transaction->bayar, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-slate-100 pt-3 flex justify-between text-base">
                            <span class="font-bold text-on-surface">Sisa Hutang</span>
                            <span class="font-extrabold text-orange-600">Rp {{ number_format($transaction->sisa_hutang, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                @if($transaction->status_hutang === 'belum_lunas')
                <div class="bg-primary text-white p-6 rounded-2xl shadow-xl signature-gradient">
                    <h3 class="font-headline text-lg font-bold mb-4">Bayar Hutang</h3>
                    <form method="POST" action="{{ route('debts.pay', $transaction) }}">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-white/80 mb-2">Jumlah Bayar</label>
                                <input type="number" name="jumlah_bayar" required min="1" max="{{ $transaction->sisa_hutang }}" step="100" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-2xl text-white placeholder-white/50 text-lg font-bold focus:ring-2 focus:ring-white/30 focus:border-white/40" placeholder="0"/>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-white/80 mb-2">Keterangan</label>
                                <input type="text" name="keterangan" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-2xl text-white placeholder-white/50 text-sm focus:ring-2 focus:ring-white/30" placeholder="Catatan opsional..."/>
                            </div>
                            <button type="submit" class="w-full bg-white text-primary py-3.5 rounded-2xl font-extrabold text-sm hover:shadow-2xl transition-all">Proses Pembayaran</button>
                        </div>
                    </form>
                </div>
                @endif
            </div>

            <!-- Items & Payment History -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <h3 class="font-headline text-base font-extrabold mb-5">Daftar Barang</h3>
                    <div class="space-y-4">
                        @foreach($transaction->items as $item)
                        <div class="flex justify-between items-center py-2">
                            <div>
                                <p class="text-sm font-bold">{{ $item->nama_barang }}</p>
                                <p class="text-xs text-slate-400">{{ $item->jumlah }} x Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                            </div>
                            <p class="text-sm font-extrabold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>

                @if($transaction->debtPayments->isNotEmpty())
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <h3 class="font-headline text-base font-extrabold mb-5">Riwayat Pembayaran</h3>
                    <div class="space-y-3">
                        @foreach($transaction->debtPayments as $payment)
                        <div class="flex justify-between items-center py-3 border-b border-slate-50 last:border-0">
                            <div>
                                <p class="text-sm font-bold text-emerald-600">+ Rp {{ number_format($payment->jumlah_bayar, 0, ',', '.') }}</p>
                                <p class="text-xs text-slate-400">{{ $payment->tanggal->format('d M Y, H:i') }}</p>
                                @if($payment->keterangan)
                                <p class="text-xs text-slate-500 mt-1 italic">{{ $payment->keterangan }}</p>
                                @endif
                            </div>
                            <span class="material-symbols-outlined text-emerald-400">check_circle</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="flex gap-3">
                    <a href="{{ route('receipt.show', $transaction) }}" class="flex-1 py-3 rounded-2xl bg-white border border-slate-200 text-center text-sm font-bold hover:bg-slate-50 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">receipt</span> Lihat Struk
                    </a>
                    <a href="{{ route('receipt.pdf', $transaction) }}" class="flex-1 py-3 rounded-2xl bg-slate-900 text-white text-center text-sm font-bold hover:bg-slate-800 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-lg">download</span> Unduh PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
