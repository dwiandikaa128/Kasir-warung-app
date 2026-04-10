@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
<section class="flex-1 overflow-y-auto p-4 md:p-8 bg-surface">
    <div class="max-w-2xl mx-auto">
        <h2 class="font-headline text-2xl md:text-3xl font-extrabold tracking-tight mb-2">Pengaturan Toko</h2>
        <p class="text-sm text-slate-500 mb-8">Konfigurasi informasi toko dan struk pembayaran.</p>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-8">
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl text-red-600 text-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Toko *</label>
                    <input type="text" name="nama_toko" value="{{ $settings['nama_toko'] }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"/>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Alamat Toko</label>
                    <textarea name="alamat_toko" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">{{ $settings['alamat_toko'] }}</textarea>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Nomor Telepon</label>
                    <input type="text" name="telepon_toko" value="{{ $settings['telepon_toko'] }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="08xxxxxxxxxx"/>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Ukuran Struk *</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 p-4 border rounded-2xl cursor-pointer transition-all {{ $settings['ukuran_struk'] === '58mm' ? 'border-primary bg-primary/5' : 'border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="ukuran_struk" value="58mm" {{ $settings['ukuran_struk'] === '58mm' ? 'checked' : '' }} class="text-primary focus:ring-primary/20">
                            <div>
                                <p class="text-sm font-bold">58mm</p>
                                <p class="text-[10px] text-slate-400">Printer thermal kecil</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-4 border rounded-2xl cursor-pointer transition-all {{ $settings['ukuran_struk'] === '80mm' ? 'border-primary bg-primary/5' : 'border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="ukuran_struk" value="80mm" {{ $settings['ukuran_struk'] === '80mm' ? 'checked' : '' }} class="text-primary focus:ring-primary/20">
                            <div>
                                <p class="text-sm font-bold">80mm</p>
                                <p class="text-[10px] text-slate-400">Printer thermal standar</p>
                            </div>
                        </label>
                    </div>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full py-3.5 rounded-2xl signature-gradient text-white font-bold text-sm shadow-lg shadow-primary/25 hover:-translate-y-0.5 transition-all">Simpan Pengaturan</button>
                </div>
            </form>
        </div>

        <!-- Account Section -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-8 mt-6">
            <h3 class="font-headline text-lg font-extrabold mb-4">Informasi Akun</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center py-2">
                    <span class="text-sm text-slate-500">Nama</span>
                    <span class="text-sm font-bold">{{ Auth::user()->name }}</span>
                </div>
                <div class="flex justify-between items-center py-2">
                    <span class="text-sm text-slate-500">Email</span>
                    <span class="text-sm font-bold">{{ Auth::user()->email }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <button type="submit" class="w-full py-3 rounded-2xl bg-red-50 text-red-600 font-bold text-sm border border-red-100 hover:bg-red-100 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-lg">logout</span> Keluar dari Akun
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
