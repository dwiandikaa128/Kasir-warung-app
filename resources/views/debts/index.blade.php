@extends('layouts.app')
@section('title', 'Daftar Hutang')

@section('header-search')
<form method="GET" action="{{ route('debts.index') }}" class="relative w-full max-w-lg group">
    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant/60 text-xl">search</span>
    <input name="search" value="{{ $search ?? '' }}" class="w-full bg-surface-container-low/50 border-none ring-1 ring-outline-variant/20 focus:ring-2 focus:ring-primary focus:bg-white rounded-2xl pl-12 pr-6 py-2.5 text-sm transition-all duration-300 placeholder:text-on-surface-variant/40" placeholder="Cari nama pelanggan atau nomor invoice..." type="text"/>
</form>
@endsection

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-10 space-y-8 bg-surface">
    <!-- Header Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8">
        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-soft border border-slate-100/50 hover:shadow-card transition-shadow duration-300">
            <p class="font-label text-[11px] font-bold uppercase tracking-[0.15em] text-on-surface-variant/60 mb-3">Total Piutang</p>
            <h2 class="font-headline text-2xl md:text-3xl font-extrabold text-on-surface">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</h2>
            <p class="text-[11px] text-on-surface-variant/60 mt-2 font-medium">Hutang yang belum lunas</p>
        </div>
        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-soft border border-slate-100/50 hover:shadow-card transition-shadow duration-300">
            <p class="font-label text-[11px] font-bold uppercase tracking-[0.15em] text-on-surface-variant/60 mb-3">Belum Lunas</p>
            <h2 class="font-headline text-2xl md:text-3xl font-extrabold text-tertiary">{{ $jatuhTempoCount }} Transaksi</h2>
            <p class="text-[11px] text-tertiary/70 mt-2 font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">notification_important</span>
                Butuh tindak lanjut
            </p>
        </div>
        <div class="bg-white p-6 md:p-8 rounded-3xl shadow-soft border border-slate-100/50 hover:shadow-card transition-shadow duration-300">
            <p class="font-label text-[11px] font-bold uppercase tracking-[0.15em] text-on-surface-variant/60 mb-3">Pelunasan Hari Ini</p>
            <h2 class="font-headline text-2xl md:text-3xl font-extrabold text-primary">Rp {{ number_format($pelunasanHariIni, 0, ',', '.') }}</h2>
            <p class="text-[11px] text-on-surface-variant/60 mt-2 font-medium">{{ $pelunasanHariIniCount }} pembayaran hari ini</p>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-3xl shadow-soft border border-slate-100/50 overflow-hidden flex flex-col">
        <div class="px-6 md:px-10 py-6 md:py-8 flex flex-col md:flex-row justify-between items-start md:items-center border-b border-slate-100 gap-4">
            <div>
                <h2 class="font-headline text-xl md:text-2xl font-extrabold text-on-surface">Daftar Hutang</h2>
                <p class="font-body text-sm text-on-surface-variant/70 mt-1">Pantau dan kelola piutang pelanggan.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('debts.index', ['status' => 'belum_lunas']) }}" class="bg-surface-container-low text-on-surface px-4 py-2.5 rounded-2xl text-xs font-bold flex items-center gap-2 hover:bg-surface-container-high transition-all border border-outline-variant/10 {{ ($status ?? '') === 'belum_lunas' ? 'ring-2 ring-primary' : '' }}">
                    <span class="material-symbols-outlined text-lg">filter_list</span> Belum Lunas
                </a>
                <a href="{{ route('debts.index') }}" class="bg-surface-container-low text-on-surface px-4 py-2.5 rounded-2xl text-xs font-bold flex items-center gap-2 hover:bg-surface-container-high transition-all border border-outline-variant/10">Semua</a>
            </div>
        </div>

        @if($debts->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-3">receipt_long</span>
            <p class="font-bold">Tidak ada data hutang</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/30 border-b border-slate-100/50">
                        <th class="px-6 md:px-10 py-5 text-left font-label text-[11px] uppercase tracking-widest text-on-surface-variant/60 font-bold">Pelanggan</th>
                        <th class="px-6 md:px-10 py-5 text-left font-label text-[11px] uppercase tracking-widest text-on-surface-variant/60 font-bold hidden md:table-cell">Tanggal</th>
                        <th class="px-6 md:px-10 py-5 text-left font-label text-[11px] uppercase tracking-widest text-on-surface-variant/60 font-bold">Sisa Hutang</th>
                        <th class="px-6 md:px-10 py-5 text-left font-label text-[11px] uppercase tracking-widest text-on-surface-variant/60 font-bold">Status</th>
                        <th class="px-6 md:px-10 py-5 text-right font-label text-[11px] uppercase tracking-widest text-on-surface-variant/60 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100/60">
                    @foreach($debts as $debt)
                    <tr class="group hover:bg-slate-50/50 transition-all duration-200 table-row-hover">
                        <td class="px-6 md:px-10 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 font-bold flex-shrink-0">
                                    <span class="material-symbols-outlined">person</span>
                                </div>
                                <div>
                                    <span class="font-body text-sm font-bold text-on-surface">{{ $debt->nama_pelanggan ?? 'Umum' }}</span>
                                    <p class="text-[10px] text-slate-400 font-medium">{{ $debt->kode_transaksi }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 md:px-10 py-5 font-body text-sm text-on-surface-variant/80 hidden md:table-cell">{{ $debt->tanggal->format('d M Y') }}</td>
                        <td class="px-6 md:px-10 py-5 font-headline text-base font-extrabold text-on-surface">Rp {{ number_format($debt->sisa_hutang, 0, ',', '.') }}</td>
                        <td class="px-6 md:px-10 py-5">
                            @if($debt->status_hutang === 'lunas')
                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[10px] font-extrabold uppercase tracking-widest bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200">Lunas</span>
                            @else
                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-[10px] font-extrabold uppercase tracking-widest bg-orange-100 text-orange-700 ring-1 ring-orange-200">Belum Lunas</span>
                            @endif
                        </td>
                        <td class="px-6 md:px-10 py-5 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('debts.show', $debt) }}" class="text-on-surface-variant hover:text-primary px-3 py-2 rounded-xl text-xs font-bold transition-all">Detail</a>
                                @if($debt->status_hutang === 'belum_lunas')
                                <button onclick="openPayModal({{ $debt->id }}, {{ $debt->sisa_hutang }}, '{{ $debt->nama_pelanggan }}')" class="bg-primary text-white px-4 py-2 rounded-xl text-xs font-bold shadow-md hover:bg-primary/90 transition-all">Bayar</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 md:px-10 py-5 bg-surface-container-low/40 border-t border-slate-100 flex justify-between items-center">
            <p class="text-[11px] font-bold text-on-surface-variant/60 uppercase tracking-widest">
                {{ $debts->total() }} transaksi hutang
            </p>
            {{ $debts->links() }}
        </div>
        @endif
    </div>
</section>

<!-- Payment Modal -->
<div id="payDebtModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl">
        <h3 class="font-headline text-xl font-extrabold mb-6">Bayar Hutang</h3>
        <p class="text-sm text-slate-500 mb-4">Pelanggan: <span id="payDebtName" class="font-bold text-slate-900"></span></p>
        <form id="payDebtForm" method="POST">
            @csrf
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Sisa Hutang</label>
                    <p id="payDebtSisa" class="text-2xl font-headline font-extrabold text-orange-600"></p>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Jumlah Bayar</label>
                    <input type="number" name="jumlah_bayar" id="payDebtAmount" required min="1" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-lg font-bold focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="0"/>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="2" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Catatan pembayaran..."></textarea>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="document.getElementById('payDebtModal').classList.add('hidden')" class="py-3.5 rounded-2xl bg-slate-100 text-slate-700 font-bold text-sm">Batal</button>
                <button type="submit" class="py-3.5 rounded-2xl signature-gradient text-white font-bold text-sm shadow-lg shadow-primary/25">Bayar Sekarang</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openPayModal(id, sisa, nama) {
    document.getElementById('payDebtForm').action = '/debts/' + id + '/pay';
    document.getElementById('payDebtName').textContent = nama;
    document.getElementById('payDebtSisa').textContent = 'Rp ' + parseInt(sisa).toLocaleString('id-ID');
    document.getElementById('payDebtAmount').max = sisa;
    document.getElementById('payDebtModal').classList.remove('hidden');
}
</script>
@endpush
