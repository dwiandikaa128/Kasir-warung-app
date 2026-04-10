@extends('layouts.app')
@section('title', 'Edit Barang')

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-8 bg-surface">
    <div class="max-w-2xl mx-auto">
        <a href="{{ route('products.index') }}" class="text-sm text-primary font-bold flex items-center gap-1 mb-6 hover:underline">
            <span class="material-symbols-outlined text-lg">arrow_back</span> Kembali
        </a>
        <h2 class="font-headline text-2xl font-extrabold tracking-tight mb-8">Edit Barang</h2>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-8">
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl text-red-600 text-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Kode Barang</label>
                    <input type="text" value="{{ $product->kode_barang }}" disabled class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-2xl text-sm text-slate-500"/>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Barang *</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang) }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"/>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Kategori *</label>
                        <select name="category_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary">
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Satuan *</label>
                        <select name="satuan" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary">
                            <option value="">Pilih Satuan</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit->nama }}" {{ old('satuan', $product->satuan) == $unit->nama ? 'selected' : '' }}>{{ $unit->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Harga Beli *</label>
                        <input type="number" name="harga_beli" value="{{ old('harga_beli', $product->harga_beli) }}" required min="0" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary"/>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Harga Jual *</label>
                        <input type="number" name="harga_jual" value="{{ old('harga_jual', $product->harga_jual) }}" required min="0" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary"/>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Stok *</label>
                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" required min="0" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary"/>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Gambar (Opsional)</label>
                    @if($product->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $product->gambar) }}" class="w-20 h-20 rounded-xl object-cover border border-slate-200" alt="">
                    </div>
                    @endif
                    <input type="file" name="gambar" accept="image/*" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-primary/10 file:text-primary file:font-bold file:text-xs"/>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 rounded-2xl signature-gradient text-white font-bold text-sm shadow-lg shadow-primary/25 hover:-translate-y-0.5 transition-all">Update Barang</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
