@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-8 bg-surface">
    <div class="max-w-lg mx-auto">
        <a href="{{ route('categories.index') }}" class="text-sm text-primary font-bold flex items-center gap-1 mb-6 hover:underline">
            <span class="material-symbols-outlined text-lg">arrow_back</span> Kembali
        </a>
        <h2 class="font-headline text-2xl font-extrabold tracking-tight mb-8">Edit Kategori</h2>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-8">
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl text-red-600 text-sm">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
            @endif
            <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Kategori *</label>
                    <input type="text" name="nama" value="{{ old('nama', $category->nama) }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"/>
                </div>
                <button type="submit" class="w-full py-3.5 rounded-2xl signature-gradient text-white font-bold text-sm shadow-lg shadow-primary/25">Update Kategori</button>
            </form>
        </div>
    </div>
</section>
@endsection
