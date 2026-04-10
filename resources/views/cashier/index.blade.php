@extends('layouts.app')
@section('title', 'Kasir')

@section('header-search')
<form method="GET" action="{{ route('cashier.index') }}" class="relative w-full max-w-lg group">
    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xl">search</span>
    <input name="search" value="{{ $search ?? '' }}" class="w-full bg-slate-100/50 border-none rounded-2xl py-2.5 pl-12 pr-6 text-sm font-medium focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all outline-none" placeholder="Cari produk..." type="text"/>
</form>
@endsection

@section('content')
<div class="flex-1 flex overflow-hidden">
    <!-- Left: Product Grid -->
    <section id="left-section" class="flex-1 p-4 md:p-8 overflow-y-auto bg-slate-50/30 scrollbar-hide">
        <div class="flex flex-col md:flex-row justify-between items-start mb-8 gap-4">
            <div>
                <h2 class="font-headline font-extrabold text-2xl md:text-3xl text-slate-900 tracking-tight">Katalog Produk</h2>
                <p class="font-body text-sm text-slate-500 mt-1">Pilih produk untuk ditambahkan ke keranjang.</p>
            </div>
            <div class="flex gap-2 p-1.5 bg-white shadow-soft rounded-2xl border border-slate-100 overflow-x-auto w-full md:w-auto lg:max-w-xl [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]">
                <a href="{{ route('cashier.index') }}" class="px-4 py-2 {{ !$categoryId ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-slate-50' }} rounded-xl text-xs font-bold transition-all whitespace-nowrap">Semua</a>
                @foreach($categories as $cat)
                <a href="{{ route('cashier.index', ['category_id' => $cat->id]) }}" class="px-4 py-2 {{ $categoryId == $cat->id ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-slate-600 hover:bg-slate-50' }} rounded-xl text-xs font-bold transition-all whitespace-nowrap">{{ $cat->nama }}</a>
                @endforeach
            </div>
        </div>

        @if($products->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-slate-400">
            <span class="material-symbols-outlined text-6xl mb-4">inventory_2</span>
            <p class="text-lg font-bold">Tidak ada produk ditemukan</p>
            <p class="text-sm">Coba ubah filter atau kata pencarian</p>
        </div>
        @else
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
            @foreach($products as $product)
            <form method="POST" action="{{ route('cashier.cart.add') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="w-full group relative flex flex-col bg-white rounded-2xl overflow-hidden shadow-soft border border-white hover:border-primary/20 hover:shadow-premium transition-all duration-300 text-left">
                    <div class="aspect-[3/4] w-full overflow-hidden relative bg-slate-100">
                        @if($product->gambar)
                        <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_barang }}"/>
                        @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <span class="material-symbols-outlined text-5xl">image</span>
                        </div>
                        @endif
                        <div class="absolute top-3 left-3 px-2.5 py-1 bg-white/90 backdrop-blur-md rounded-lg text-[10px] font-bold text-primary border border-primary/10 shadow-sm uppercase tracking-wider">{{ $product->category->nama ?? '-' }}</div>
                    </div>
                    <div class="p-4 md:p-5 flex flex-col flex-1">
                        <h3 class="font-headline text-[13px] md:text-[15px] font-bold text-slate-900 leading-snug line-clamp-2">{{ $product->nama_barang }}</h3>
                        <div class="mt-auto pt-4 flex justify-between items-end">
                            <div class="flex flex-col">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Harga</span>
                                <span class="text-primary font-extrabold text-base md:text-lg">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</span>
                            </div>
                            <span class="px-2 py-1 bg-slate-50 rounded-lg text-[10px] font-bold text-slate-500 border border-slate-100">Stok: {{ $product->stok }}</span>
                        </div>
                    </div>
                </button>
            </form>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $products->appends(request()->query())->links() }}
        </div>
        @endif
    </section>

    <!-- Right: Cart Sidebar -->
    <aside id="right-section" class="hidden lg:flex w-[380px] xl:w-[480px] bg-white border-l border-slate-200/50 flex-col shadow-[-10px_0_30px_rgba(0,0,0,0.02)]">
        <div class="p-6 border-b border-slate-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-headline font-extrabold text-xl text-slate-900 tracking-tight">Keranjang</h2>
                @if(count($cart) > 0)
                <form method="POST" action="{{ route('cashier.cart.clear') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-error/80 hover:text-error text-[13px] font-bold flex items-center gap-1 px-3 py-1.5 rounded-lg hover:bg-error/5 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">delete_sweep</span>
                        Kosongkan
                    </button>
                </form>
                @endif
            </div>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4 scrollbar-hide">
            @forelse($cart as $key => $item)
            <div class="flex gap-4 group p-3 rounded-xl hover:bg-slate-50 transition-colors">
                <div class="flex-1 flex flex-col justify-center">
                    <h4 class="text-[14px] font-bold text-slate-900 line-clamp-1 mb-1">{{ $item['nama'] }}</h4>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center bg-slate-50 rounded-lg p-0.5 border border-slate-100">
                            <form method="POST" action="{{ route('cashier.cart.update') }}" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="product_id" value="{{ $key }}">
                                <input type="hidden" name="jumlah" value="{{ max(1, $item['jumlah'] - 1) }}">
                                <button type="submit" class="w-8 h-8 rounded-md flex items-center justify-center text-slate-500 hover:bg-white hover:text-primary hover:shadow-sm transition-all text-lg font-bold">-</button>
                            </form>
                            <span class="text-sm font-extrabold w-8 text-center text-slate-900">{{ $item['jumlah'] }}</span>
                            <form method="POST" action="{{ route('cashier.cart.update') }}" class="inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="product_id" value="{{ $key }}">
                                <input type="hidden" name="jumlah" value="{{ $item['jumlah'] + 1 }}">
                                <button type="submit" class="w-8 h-8 rounded-md flex items-center justify-center text-slate-500 hover:bg-white hover:text-primary hover:shadow-sm transition-all text-lg font-bold">+</button>
                            </form>
                        </div>
                        <p class="text-[12px] text-slate-400 font-medium">x Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="text-right flex flex-col justify-center items-end gap-1">
                    <p class="text-[15px] font-extrabold text-slate-900">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                    <form method="POST" action="{{ route('cashier.cart.remove') }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="product_id" value="{{ $key }}">
                        <button type="submit" class="text-red-400 hover:text-red-600 transition-colors">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="flex flex-col items-center justify-center py-16 text-slate-300">
                <span class="material-symbols-outlined text-5xl mb-3">shopping_cart</span>
                <p class="text-sm font-bold text-slate-400">Keranjang kosong</p>
                <p class="text-xs text-slate-400 mt-1">Pilih produk untuk memulai</p>
            </div>
            @endforelse
        </div>

        <!-- Footer: Summary & Actions -->
        @if(count($cart) > 0)
        <div class="p-6 bg-slate-50/80 border-t border-slate-100">
            <div class="space-y-2 mb-6">
                <div class="flex justify-between text-sm font-medium">
                    <span class="text-slate-500">Subtotal ({{ collect($cart)->sum('jumlah') }} item)</span>
                    <span class="text-slate-900 font-bold">Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
                </div>
            </div>
            <div class="bg-primary/5 rounded-2xl p-5 mb-6 border border-primary/10">
                <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-primary/70 mb-1">Total Pembayaran</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-lg font-headline font-bold text-primary">Rp</span>
                    <p class="text-3xl font-headline font-extrabold text-slate-900 tracking-tight">{{ number_format($cartTotal, 0, ',', '.') }}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="document.getElementById('hutangModal').classList.remove('hidden')" class="flex flex-col items-center justify-center gap-2 bg-white border border-slate-200 py-4 rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all group shadow-sm">
                    <span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">pending_actions</span>
                    <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Simpan Hutang</span>
                </button>
                <button type="button" onclick="document.getElementById('bayarModal').classList.remove('hidden')" class="flex flex-col items-center justify-center gap-2 bg-primary py-4 rounded-2xl text-white shadow-lg shadow-primary/30 hover:scale-[1.02] active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[26px]" style="font-variation-settings: 'FILL' 1;">payments</span>
                    <span class="text-[11px] font-bold uppercase tracking-wider">Bayar Tunai</span>
                </button>
            </div>
        </div>
        @endif
    </aside>
</div>

<!-- Mobile Cart FAB -->
<div id="mobile-fab-container">
@if(count($cart) > 0)
<div class="lg:hidden fixed bottom-6 right-6 z-50">
    <button onclick="document.getElementById('mobileCartModal').classList.remove('hidden')" class="w-16 h-16 bg-primary rounded-2xl shadow-xl shadow-primary/30 flex items-center justify-center text-white relative">
        <span class="material-symbols-outlined text-2xl">shopping_cart</span>
        <span class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ collect($cart)->sum('jumlah') }}</span>
    </button>
</div>
@endif
</div>

<!-- Bayar Tunai Modal -->
<div id="bayarModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 lg:p-0">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 md:p-8 shadow-2xl">
        <h3 class="font-headline text-xl font-extrabold mb-6">Pembayaran Tunai</h3>
        <form method="POST" action="{{ route('cashier.checkout') }}">
            @csrf
            <input type="hidden" name="metode_pembayaran" value="tunai">
            <div class="mb-6">
                <div class="bg-primary/5 rounded-2xl p-5 mb-6 border border-primary/10">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-primary/70 mb-1">Total</p>
                    <p class="text-3xl font-headline font-extrabold text-slate-900">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
                </div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Jumlah Bayar</label>
                <input type="number" name="bayar" required min="{{ $cartTotal }}" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-lg font-bold focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="0" oninput="hitungKembalian(this, {{ $cartTotal }})"/>
                <p id="kembalianDisplay" class="mt-3 text-sm font-bold text-emerald-600 hidden">
                    <span class="material-symbols-outlined text-sm align-middle">arrow_back</span> Kembalian: <span id="kembalianValue">Rp 0</span>
                </p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="document.getElementById('bayarModal').classList.add('hidden')" class="py-3.5 rounded-2xl bg-slate-100 text-slate-700 font-bold text-sm hover:bg-slate-200 transition-all">Batal</button>
                <button type="submit" class="py-3.5 rounded-2xl signature-gradient text-white font-bold text-sm shadow-lg shadow-primary/25 hover:-translate-y-0.5 transition-all">Proses Bayar</button>
            </div>
        </form>
    </div>
</div>

<!-- Hutang Modal -->
<div id="hutangModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 lg:p-0">
    <div class="bg-white rounded-3xl w-full max-w-md p-6 md:p-8 shadow-2xl">
        <h3 class="font-headline text-xl font-extrabold mb-6">Simpan Sebagai Hutang</h3>
        <form method="POST" action="{{ route('cashier.checkout') }}">
            @csrf
            <input type="hidden" name="metode_pembayaran" value="hutang">
            <div class="space-y-4 mb-6">
                <div class="bg-orange-50 rounded-2xl p-5 border border-orange-100">
                    <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-orange-600/70 mb-1">Total Hutang</p>
                    <p class="text-3xl font-headline font-extrabold text-slate-900">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Pelanggan *</label>
                    <input type="text" name="nama_pelanggan" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="Masukkan nama pelanggan"/>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">Nomor Kontak (Opsional)</label>
                    <input type="text" name="kontak_pelanggan" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="08xxxxxxxxxx"/>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-2">DP / Bayar Sebagian (Opsional)</label>
                    <input type="number" name="bayar" value="0" min="0" max="{{ $cartTotal }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all" placeholder="0"/>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <button type="button" onclick="document.getElementById('hutangModal').classList.add('hidden')" class="py-3.5 rounded-2xl bg-slate-100 text-slate-700 font-bold text-sm hover:bg-slate-200 transition-all">Batal</button>
                <button type="submit" class="py-3.5 rounded-2xl bg-orange-500 text-white font-bold text-sm shadow-lg shadow-orange-500/25 hover:-translate-y-0.5 transition-all">Simpan Hutang</button>
            </div>
        </form>
    </div>
</div>

<!-- Mobile Cart Modal -->
<div id="mobileCartModal" class="hidden lg:hidden fixed inset-0 bg-white z-50 flex flex-col">
    <div class="p-4 border-b border-slate-100 flex justify-between items-center">
        <h2 class="font-headline font-extrabold text-xl">Keranjang</h2>
        <button onclick="document.getElementById('mobileCartModal').classList.add('hidden')" class="w-10 h-10 flex items-center justify-center rounded-xl hover:bg-slate-100">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <div class="flex-1 overflow-y-auto p-4 space-y-3">
        @foreach($cart as $key => $item)
        <div class="flex gap-3 p-3 bg-slate-50 rounded-xl">
            <div class="flex-1">
                <h4 class="text-sm font-bold text-slate-900">{{ $item['nama'] }}</h4>
                <p class="text-xs text-slate-400 mt-1">{{ $item['jumlah'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
            </div>
            <p class="text-sm font-extrabold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
        </div>
        @endforeach
    </div>
    <div class="p-4 bg-slate-50 border-t border-slate-100">
        <div class="bg-primary/5 rounded-2xl p-4 mb-4 border border-primary/10">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-primary/70 mb-1">Total</p>
            <p class="text-2xl font-headline font-extrabold text-slate-900">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
        </div>
        <div class="grid grid-cols-2 gap-3">
            <button type="button" onclick="document.getElementById('mobileCartModal').classList.add('hidden');document.getElementById('hutangModal').classList.remove('hidden')" class="flex items-center justify-center gap-2 bg-white border border-slate-200 py-3 rounded-2xl text-xs font-bold">
                <span class="material-symbols-outlined text-lg">pending_actions</span> Hutang
            </button>
            <button type="button" onclick="document.getElementById('mobileCartModal').classList.add('hidden');document.getElementById('bayarModal').classList.remove('hidden')" class="flex items-center justify-center gap-2 bg-primary text-white py-3 rounded-2xl text-xs font-bold shadow-lg shadow-primary/30">
                <span class="material-symbols-outlined text-lg">payments</span> Bayar
            </button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function hitungKembalian(input, total) {
    const bayar = parseFloat(input.value) || 0;
    const kembalian = bayar - total;
    const display = document.getElementById('kembalianDisplay');
    const value = document.getElementById('kembalianValue');
    if (kembalian >= 0 && bayar > 0) {
        display.classList.remove('hidden');
        value.textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
    } else {
        display.classList.add('hidden');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    function getSearchForm() {
        return document.querySelector('form[action*="/cashier"]');
    }

    // 1. Search via AJAX
    let searchTimeout = null;
    const searchForm = getSearchForm();
    if (searchForm) {
        const searchInput = searchForm.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const url = new URL(searchForm.action);
                    url.searchParams.set('search', searchInput.value);
                    fetchPage(url.toString(), 'cashier-grid');
                }, 400); 
            });
        }
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const url = new URL(searchForm.action);
            url.searchParams.set('search', searchInput ? searchInput.value : '');
            fetchPage(url.toString(), 'cashier-grid');
        });
    }

    // 2. Klik Kategori / Pagination via AJAX
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a[href*="/cashier"]');
        if (link && !link.closest('#right-section')) {
            e.preventDefault();
            fetchPage(link.href, 'cashier-grid');
            
            // Sync search box value if search param is missing (when clicking back to category)
            const urlPattern = new URL(link.href);
            const searchParam = urlPattern.searchParams.get('search');
            if (searchForm) {
                const searchInput = searchForm.querySelector('input[name="search"]');
                if (searchInput && searchParam === null) {
                   // don't wipe search if we want it preserved, but usually URL defines truth.
                }
            }
        }
    });

    // 3. Tambah / Hapus dari Keranjang via AJAX
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form.action.includes('/cart/add') || form.action.includes('/cart/update') || form.action.includes('/cart/remove') || form.action.includes('/cart/clear')) {
            e.preventDefault();
            
            // Visual feedback (optional)
            if(form.action.includes('/cart/add')) {
                const btn = form.querySelector('button[type="submit"]');
                const originalHtml = btn.innerHTML;
                btn.innerHTML = `<div class="p-4 md:p-5 flex flex-col items-center justify-center h-full w-full bg-slate-50"><span class="material-symbols-outlined animate-spin text-primary">progress_activity</span></div>`;
                setTimeout(() => form.closest('.grid').classList.add('opacity-50', 'pointer-events-none'), 100);
            } else {
                document.getElementById('right-section').classList.add('opacity-50', 'pointer-events-none');
            }

            const formData = new FormData(form);
            fetch(form.action, {
                method: form.querySelector('input[name="_method"]')?.value || form.method,
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => {
                return fetch(window.location.href, {headers: {'X-Requested-With': 'XMLHttpRequest'}});
            })
            .then(res => res.text())
            .then(html => {
                updateContainers(html, 'cart-only');
            })
            .catch(err => {
                console.error(err);
                window.location.reload(); // fallback
            });
        }
    });

    function fetchPage(url, intent) {
        const leftSection = document.getElementById('left-section');
        if (leftSection) leftSection.classList.add('opacity-50', 'pointer-events-none');
        
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                updateContainers(html, intent);
                window.history.pushState({}, '', url);
            })
            .catch(err => {
                console.error(err);
                window.location.href = url; // fallback
            });
    }

    function updateContainers(html, intent) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');

        // Update Left Section elements
        const currentLeft = document.getElementById('left-section');
        const newLeft = doc.getElementById('left-section');
        if (currentLeft && newLeft) {
            currentLeft.innerHTML = newLeft.innerHTML;
            currentLeft.classList.remove('opacity-50', 'pointer-events-none');
        }

        // Update Cart Components
        const currentRight = document.getElementById('right-section');
        const newRight = doc.getElementById('right-section');
        if (currentRight && newRight) {
            currentRight.innerHTML = newRight.innerHTML;
            currentRight.classList.remove('opacity-50', 'pointer-events-none');
        }

        const currentFab = document.getElementById('mobile-fab-container');
        const newFab = doc.getElementById('mobile-fab-container');
        if (currentFab && newFab) {
            currentFab.innerHTML = newFab.innerHTML;
        }

        const currentCartModal = document.getElementById('mobileCartModal');
        const newCartModal = doc.getElementById('mobileCartModal');
        if (currentCartModal && newCartModal) {
            currentCartModal.innerHTML = newCartModal.innerHTML;
        }
        
        // Update Checkout Modals totals
        const modals = ['bayarModal', 'hutangModal'];
        modals.forEach(id => {
            const currentModal = document.getElementById(id);
            const newModal = doc.getElementById(id);
            if(currentModal && newModal) {
               // Get only the visual elements inside modal (avoiding overwriting user inputs if they typed)
               // Simple replacement since modal is regenerated with new total:
               currentModal.innerHTML = newModal.innerHTML;
            }
        });
        
        // Re-focus search if we updated grid
        if (intent === 'cashier-grid') {
            const searchInput = getSearchForm()?.querySelector('input[name="search"]');
            if (searchInput) searchInput.focus();
        }
    }
});
</script>
@endpush
