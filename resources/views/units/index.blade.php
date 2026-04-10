@extends('layouts.app')
@section('title', 'Satuan Barang')

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-8 bg-surface space-y-6">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <a href="{{ route('products.index') }}" class="text-sm text-primary font-bold flex items-center gap-1 mb-4 hover:underline">
                    <span class="material-symbols-outlined text-lg">arrow_back</span> Kembali ke Barang
                </a>
                <h2 class="font-headline text-2xl font-extrabold tracking-tight">Manajemen Satuan</h2>
            </div>
            <a href="{{ route('units.create') }}" class="px-5 py-2.5 rounded-2xl signature-gradient text-white text-sm font-bold flex items-center gap-2 shadow-lg shadow-primary/25">
                <span class="material-symbols-outlined text-lg">add</span> Tambah
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-slate-500">#</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-slate-500">Nama Satuan</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($units as $i => $unit)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4 text-sm text-slate-400">{{ $units->firstItem() + $i }}</td>
                        <td class="px-6 py-4 text-sm font-bold">{{ $unit->nama }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('units.edit', $unit) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-primary/5 text-slate-400 hover:text-primary transition-all">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                                <form method="POST" action="{{ route('units.destroy', $unit) }}" onsubmit="return confirm('Hapus satuan ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-500 transition-all">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-16 text-center text-slate-400">
                            <span class="material-symbols-outlined text-4xl mb-2 block">scale</span>
                            Belum ada satuan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            @if($units->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $units->links() }}</div>
            @endif
        </div>
    </div>
</section>
@endsection
