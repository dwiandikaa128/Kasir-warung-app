@extends('layouts.app')
@section('title', 'Daftar Barang')

@section('header-search')
<form method="GET" action="{{ route('products.index') }}" class="relative w-full max-w-lg group">
    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">search</span>
    <input name="search" value="{{ $search ?? '' }}" class="w-full bg-slate-50 border-transparent rounded-xl py-2.5 pl-12 pr-6 text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Cari barang..." type="text"/>
</form>
@endsection

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-8 bg-surface space-y-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="font-headline text-2xl md:text-3xl font-extrabold tracking-tight">Manajemen Barang</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola inventaris produk toko Anda.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('units.index') }}" class="px-5 py-2.5 rounded-2xl bg-white border border-slate-200 text-sm font-bold flex items-center gap-2 hover:bg-slate-50 transition-all shadow-sm">
                <span class="material-symbols-outlined text-lg">scale</span> Satuan
            </a>
            <a href="{{ route('categories.index') }}" class="px-5 py-2.5 rounded-2xl bg-white border border-slate-200 text-sm font-bold flex items-center gap-2 hover:bg-slate-50 transition-all shadow-sm">
                <span class="material-symbols-outlined text-lg">category</span> Kategori
            </a>
            <a href="{{ route('products.create') }}" class="px-5 py-2.5 rounded-2xl signature-gradient text-white text-sm font-bold flex items-center gap-2 shadow-lg shadow-primary/25 hover:-translate-y-0.5 transition-all">
                <span class="material-symbols-outlined text-lg">add</span> Tambah Barang
            </a>
        </div>
    </div>

    <!-- Filter by Category -->
    <div class="flex gap-2 overflow-x-auto pb-2">
        <a href="{{ route('products.index', ['search' => $search]) }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ !$categoryId ? 'bg-primary text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Semua</a>
        @foreach($categories as $cat)
        <a href="{{ route('products.index', ['category_id' => $cat->id, 'search' => $search]) }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition-all {{ $categoryId == $cat->id ? 'bg-primary text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">{{ $cat->nama }}</a>
        @endforeach
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-slate-500">Barang</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-slate-500 hidden md:table-cell">Kode</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold uppercase tracking-widest text-slate-500 hidden md:table-cell">Kategori</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-slate-500">Harga Jual</th>
                        <th class="px-6 py-4 text-center text-[10px] font-bold uppercase tracking-widest text-slate-500">Stok</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($products as $product)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if($product->gambar)
                                    <img src="{{ asset('storage/' . $product->gambar) }}" class="w-full h-full object-cover" alt="">
                                    @else
                                    <span class="material-symbols-outlined text-slate-300">image</span>
                                    @endif
                                </div>
                                <span class="text-sm font-bold">{{ $product->nama_barang }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500 font-mono hidden md:table-cell">{{ $product->kode_barang }}</td>
                        <td class="px-6 py-4 hidden md:table-cell">
                            <span class="px-2.5 py-1 rounded-lg bg-primary/5 text-primary text-[10px] font-bold">{{ $product->category->nama ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm font-extrabold">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $product->stok <= 5 ? 'bg-red-50 text-red-600' : 'bg-slate-50 text-slate-600' }}">{{ $product->stok }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('products.edit', $product) }}" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-primary/5 text-slate-400 hover:text-primary transition-all">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus barang ini?')">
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
                        <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                            <span class="material-symbols-outlined text-4xl mb-2 block">inventory_2</span>
                            Belum ada barang
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $products->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</section>
@endsection
