@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('header-search')
<form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-3">
    <input type="hidden" name="period" value="{{ $period }}">
    <input type="date" name="date" value="{{ $date }}" class="bg-slate-50 border-transparent rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary px-4 py-2" onchange="this.form.submit()"/>
</form>
@endsection

@section('content')
<div class="flex-1 overflow-y-auto scrollbar-hide">
    <div class="p-4 md:p-8 space-y-8 max-w-7xl mx-auto w-full">
        <!-- Page Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    <p class="text-on-surface-variant font-label text-[10px] font-bold tracking-[0.15em] uppercase">Performance Insight</p>
                </div>
                <h2 class="text-2xl md:text-3xl font-headline font-extrabold text-on-surface tracking-tight">Laporan Penjualan</h2>
                <p class="text-slate-500 text-sm mt-1">Periode: <span class="text-on-surface font-semibold underline decoration-primary/30 underline-offset-4">{{ $periodLabel }}</span></p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <div class="bg-white p-1.5 rounded-2xl shadow-sm border border-slate-100 flex gap-1">
                    <a href="{{ route('reports.index', ['period' => 'daily', 'date' => $date]) }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ $period === 'daily' ? 'bg-primary text-on-primary shadow-md shadow-primary/20' : 'text-slate-500 hover:text-primary hover:bg-primary/5' }}">Harian</a>
                    <a href="{{ route('reports.index', ['period' => 'weekly', 'date' => $date]) }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ $period === 'weekly' ? 'bg-primary text-on-primary shadow-md shadow-primary/20' : 'text-slate-500 hover:text-primary hover:bg-primary/5' }}">Mingguan</a>
                    <a href="{{ route('reports.index', ['period' => 'monthly', 'date' => $date]) }}" class="px-4 py-2 text-xs font-bold rounded-xl transition-all {{ $period === 'monthly' ? 'bg-primary text-on-primary shadow-md shadow-primary/20' : 'text-slate-500 hover:text-primary hover:bg-primary/5' }}">Bulanan</a>
                </div>
                <a href="{{ route('reports.exportPdf', ['period' => $period, 'date' => $date]) }}" class="flex items-center gap-2 bg-primary text-on-primary px-5 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-primary/25 hover:-translate-y-0.5 transition-all">
                    <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">download</span> Ekspor PDF
                </a>
                <a href="{{ route('reports.exportExcel', ['period' => $period, 'date' => $date]) }}" class="flex items-center gap-2 bg-emerald-600 text-white px-5 py-2.5 rounded-2xl text-sm font-bold shadow-lg shadow-emerald-600/25 hover:-translate-y-0.5 transition-all">
                    <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">table_view</span> Ekspor Excel
                </a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-primary/5 hover:border-primary/10 transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Total Pendapatan</p>
                <p class="text-xl md:text-2xl font-headline font-extrabold text-on-surface">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined">receipt_long</span>
                    </div>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Jumlah Transaksi</p>
                <p class="text-xl md:text-2xl font-headline font-extrabold text-on-surface">{{ number_format($jumlahTransaksi) }}</p>
            </div>
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-tertiary/10 text-tertiary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined">account_balance_wallet</span>
                    </div>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Total Hutang</p>
                <p class="text-xl md:text-2xl font-headline font-extrabold text-tertiary">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
            </div>
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative overflow-hidden">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">star</span>
                    </div>
                    <span class="bg-primary/10 text-primary px-2 py-1 rounded-lg text-[10px] font-extrabold uppercase border border-primary/20">TOP</span>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Produk Terlaris</p>
                @if($produkTerlaris->isNotEmpty())
                <p class="text-base font-headline font-extrabold text-on-surface truncate">{{ $produkTerlaris->first()->nama_barang }}</p>
                <p class="text-[10px] text-slate-500 font-bold mt-1">{{ $produkTerlaris->first()->total_qty }} unit terjual</p>
                @else
                <p class="text-base font-headline font-extrabold text-slate-400">-</p>
                @endif
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-lg font-headline font-extrabold text-on-surface">Tren Penjualan</h3>
                        <p class="text-xs text-slate-400 mt-1">Pendapatan per hari</p>
                    </div>
                </div>
                @if($dailyData->isNotEmpty())
                @php $maxRevenue = $dailyData->max('revenue') ?: 1; @endphp
                <div class="flex items-end justify-between h-48 gap-1 md:gap-2 px-2">
                    @foreach($dailyData as $day)
                    <div class="flex-1 bg-primary/10 rounded-t-xl hover:bg-primary transition-all cursor-pointer group relative"
                         style="height: {{ max(5, ($day->revenue / $maxRevenue) * 100) }}%"
                         title="{{ \Carbon\Carbon::parse($day->tgl)->format('d M') }}: Rp {{ number_format($day->revenue, 0, ',', '.') }}">
                        <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[9px] font-bold px-2 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap shadow-xl z-10">
                            Rp {{ number_format($day->revenue/1000, 0, ',', '.') }}K
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="flex justify-between mt-4 px-2 text-[10px] font-bold text-slate-400 tracking-wider">
                    <span>{{ $startDate->format('d M') }}</span>
                    <span>{{ $endDate->format('d M') }}</span>
                </div>
                @else
                <div class="flex items-center justify-center h-48 text-slate-300">
                    <p class="text-sm font-bold">Belum ada data</p>
                </div>
                @endif
            </div>

            <!-- Top Products -->
            <div class="bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-100">
                <h3 class="text-lg font-headline font-extrabold text-on-surface mb-6">Produk Terlaris</h3>
                @if($produkTerlaris->isNotEmpty())
                <div class="space-y-4">
                    @foreach($produkTerlaris as $i => $product)
                    <div class="flex items-center gap-3">
                        <span class="w-7 h-7 rounded-lg {{ $i === 0 ? 'bg-primary text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs font-extrabold">{{ $i + 1 }}</span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">{{ $product->nama_barang }}</p>
                            <p class="text-[10px] text-slate-400">{{ $product->total_qty }} unit</p>
                        </div>
                        <p class="text-xs font-extrabold text-on-surface">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-slate-400 text-center py-8">Belum ada data</p>
                @endif
            </div>
        </div>

        <!-- Transaction Table -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                <div>
                    <h3 class="font-headline font-extrabold text-on-surface text-lg">Daftar Transaksi</h3>
                    <p class="text-xs text-slate-400">Riwayat transaksi periode ini</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100">Tanggal</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100">Invoice</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100 hidden md:table-cell">Pelanggan</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100">Total</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100 text-center">Status</th>
                            <th class="px-6 py-4 border-b border-slate-100"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($recentTransactions as $trx)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-5">
                                <p class="text-sm font-bold">{{ $trx->tanggal->format('d M Y') }}</p>
                                <p class="text-[10px] text-slate-400">{{ $trx->tanggal->format('H:i') }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-mono text-primary font-bold">{{ $trx->kode_transaksi }}</span>
                            </td>
                            <td class="px-6 py-5 hidden md:table-cell">
                                <p class="text-sm font-bold text-slate-700">{{ $trx->nama_pelanggan ?? 'Umum' }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <p class="text-sm font-extrabold">Rp {{ number_format($trx->total, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex justify-center">
                                    @if($trx->metode_pembayaran === 'tunai')
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tunai
                                    </span>
                                    @elseif($trx->status_hutang === 'lunas')
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Lunas
                                    </span>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Hutang
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <a href="{{ route('receipt.show', $trx) }}" class="w-8 h-8 inline-flex items-center justify-center rounded-lg hover:bg-white hover:shadow-sm text-slate-400 hover:text-primary transition-all">
                                    <span class="material-symbols-outlined text-xl">visibility</span>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                                <span class="material-symbols-outlined text-4xl mb-2 block">receipt_long</span>
                                Belum ada transaksi pada periode ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="h-8"></div>
    </div>
</div>
@endsection
