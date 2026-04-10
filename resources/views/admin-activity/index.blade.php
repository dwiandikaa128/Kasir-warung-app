@extends('layouts.app')
@section('title', 'Aktivitas Admin')

@section('header-search')
<form method="GET" action="{{ route('admin-activity.index') }}" class="flex items-center gap-3" id="filter-form">
    <input type="date" name="start_date" value="{{ $startDate }}" class="bg-slate-50 border-transparent rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary px-4 py-2" onchange="this.form.submit()"/>
    <span class="text-slate-400 text-xs font-bold">s/d</span>
    <input type="date" name="end_date" value="{{ $endDate }}" class="bg-slate-50 border-transparent rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary px-4 py-2" onchange="this.form.submit()"/>
    <select name="admin_id" class="bg-slate-50 border-transparent rounded-xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary px-4 py-2 hidden md:block" onchange="this.form.submit()">
        <option value="">Semua Admin</option>
        @foreach($admins as $admin)
        <option value="{{ $admin->id }}" {{ $adminId == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
        @endforeach
    </select>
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
                    <p class="text-on-surface-variant font-label text-[10px] font-bold tracking-[0.15em] uppercase">Admin Activity Tracker</p>
                </div>
                <h2 class="text-2xl md:text-3xl font-headline font-extrabold text-on-surface tracking-tight">Aktivitas Penjualan Admin</h2>
                <p class="text-slate-500 text-sm mt-1">
                    Periode:
                    <span class="text-on-surface font-semibold underline decoration-primary/30 underline-offset-4">
                        {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} — {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                    </span>
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <!-- Mobile filter -->
                <select name="admin_id" form="filter-form" class="md:hidden bg-slate-50 border border-slate-200 rounded-xl text-sm px-3 py-2" onchange="document.getElementById('filter-form').submit()">
                    <option value="">Semua Admin</option>
                    @foreach($admins as $admin)
                    <option value="{{ $admin->id }}" {{ $adminId == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Today Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-primary/5 hover:border-primary/10 transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined">today</span>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 px-2 py-1 rounded-lg text-[10px] font-extrabold uppercase border border-emerald-100">HARI INI</span>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Transaksi Hari Ini</p>
                <p class="text-xl md:text-2xl font-headline font-extrabold text-on-surface">{{ number_format($todayStats->jumlah_transaksi ?? 0) }}</p>
            </div>
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined">payments</span>
                    </div>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Penjualan Hari Ini</p>
                <p class="text-xl md:text-2xl font-headline font-extrabold text-on-surface">Rp {{ number_format($todayStats->total_penjualan ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-tertiary/10 text-tertiary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined">groups</span>
                    </div>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Admin Aktif Hari Ini</p>
                <p class="text-xl md:text-2xl font-headline font-extrabold text-on-surface">{{ number_format($todayStats->admin_aktif ?? 0) }}</p>
            </div>
            <div class="group bg-white p-5 md:p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 relative overflow-hidden">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-10 h-10 bg-primary/10 text-primary rounded-2xl flex items-center justify-center">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">emoji_events</span>
                    </div>
                    <span class="bg-amber-50 text-amber-600 px-2 py-1 rounded-lg text-[10px] font-extrabold uppercase border border-amber-100">TOP</span>
                </div>
                <p class="text-slate-400 font-label text-[10px] uppercase tracking-widest font-bold mb-1">Top Admin Hari Ini</p>
                @if($topAdminToday && $topAdminToday->user)
                <p class="text-base font-headline font-extrabold text-on-surface truncate">{{ $topAdminToday->user->name }}</p>
                <p class="text-[10px] text-slate-500 font-bold mt-1">{{ $topAdminToday->jumlah_transaksi }} trx • Rp {{ number_format($topAdminToday->total_penjualan, 0, ',', '.') }}</p>
                @else
                <p class="text-base font-headline font-extrabold text-slate-400">-</p>
                @endif
            </div>
        </div>

        <!-- Admin Summary Cards -->
        @if($adminSummary->isNotEmpty())
        <div>
            <div class="flex items-center gap-3 mb-5">
                <h3 class="text-lg font-headline font-extrabold text-on-surface">Ringkasan per Admin</h3>
                <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-[10px] font-extrabold">{{ $adminSummary->count() }} admin</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($adminSummary as $summary)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 hover:shadow-xl hover:shadow-primary/5 hover:border-primary/10 transition-all duration-300">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-primary to-primary-container text-white flex items-center justify-center font-bold text-sm shadow-md shadow-primary/20">
                            {{ strtoupper(substr($summary->user->name ?? '?', 0, 2)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-headline font-extrabold text-on-surface truncate">{{ $summary->user->name ?? 'Unknown' }}</p>
                            <p class="text-[10px] text-slate-400 font-bold">{{ $summary->user->email ?? '' }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-slate-50 rounded-2xl p-3">
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Transaksi</p>
                            <p class="text-lg font-headline font-extrabold text-on-surface mt-0.5">{{ number_format($summary->jumlah_transaksi) }}</p>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-3">
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Total Penjualan</p>
                            <p class="text-lg font-headline font-extrabold text-on-surface mt-0.5">Rp {{ number_format($summary->total_penjualan, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-emerald-50 rounded-2xl p-3">
                            <p class="text-[9px] text-emerald-600 font-bold uppercase tracking-wider">Tunai</p>
                            <p class="text-sm font-bold text-emerald-700 mt-0.5">Rp {{ number_format($summary->total_tunai, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-amber-50 rounded-2xl p-3">
                            <p class="text-[9px] text-amber-600 font-bold uppercase tracking-wider">Hutang</p>
                            <p class="text-sm font-bold text-amber-700 mt-0.5">Rp {{ number_format($summary->total_hutang, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Grand Total Bar -->
        <div class="bg-gradient-to-r from-primary to-primary-container p-6 rounded-3xl shadow-lg shadow-primary/15">
            <div class="flex flex-wrap items-center justify-between gap-6 text-white">
                <div>
                    <p class="text-white/60 text-[10px] font-bold uppercase tracking-widest">Total Seluruh Periode</p>
                    <p class="text-2xl md:text-3xl font-headline font-extrabold mt-1">Rp {{ number_format($grandTotal['total_penjualan'], 0, ',', '.') }}</p>
                </div>
                <div class="flex flex-wrap gap-6">
                    <div class="text-center">
                        <p class="text-white/60 text-[10px] font-bold uppercase tracking-wider">Transaksi</p>
                        <p class="text-xl font-headline font-extrabold mt-1">{{ number_format($grandTotal['jumlah_transaksi']) }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-white/60 text-[10px] font-bold uppercase tracking-wider">Tunai</p>
                        <p class="text-xl font-headline font-extrabold mt-1">Rp {{ number_format($grandTotal['total_tunai'], 0, ',', '.') }}</p>
                    </div>
                    <div class="text-center">
                        <p class="text-white/60 text-[10px] font-bold uppercase tracking-wider">Hutang</p>
                        <p class="text-xl font-headline font-extrabold mt-1">Rp {{ number_format($grandTotal['total_hutang'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daily Activity Table -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex flex-col md:flex-row justify-between md:items-center gap-3">
                <div>
                    <h3 class="font-headline font-extrabold text-on-surface text-lg">Detail Aktivitas Harian</h3>
                    <p class="text-xs text-slate-400">Rincian penjualan per admin per hari</p>
                </div>
                <span class="bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full text-[10px] font-bold">{{ $dailyActivities->count() }} data</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100">Tanggal</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100">Admin</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100 text-center">Transaksi</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100">Total Penjualan</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100 hidden md:table-cell">Tunai</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 border-b border-slate-100 hidden md:table-cell">Hutang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($dailyActivities as $activity)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="px-6 py-5">
                                <p class="text-sm font-bold">{{ $activity->tanggal_label }}</p>
                                <p class="text-[10px] text-slate-400">{{ \Carbon\Carbon::parse($activity->tanggal_aktivitas)->translatedFormat('l') }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-xs font-extrabold">
                                        {{ strtoupper(substr($activity->user->name ?? '?', 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold">{{ $activity->user->name ?? 'Unknown' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-primary/10 text-primary text-sm font-extrabold">{{ $activity->jumlah_transaksi }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <p class="text-sm font-extrabold text-on-surface">Rp {{ number_format($activity->total_penjualan, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-5 hidden md:table-cell">
                                <p class="text-sm font-bold text-emerald-600">Rp {{ number_format($activity->total_tunai, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-5 hidden md:table-cell">
                                <p class="text-sm font-bold text-amber-600">Rp {{ number_format($activity->total_hutang, 0, ',', '.') }}</p>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                                <span class="material-symbols-outlined text-4xl mb-2 block">person_off</span>
                                <p class="font-bold">Belum ada aktivitas pada periode ini</p>
                                <p class="text-xs mt-1">Coba ubah filter tanggal untuk melihat data</p>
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
