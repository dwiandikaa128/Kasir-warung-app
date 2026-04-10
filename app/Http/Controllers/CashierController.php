<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CashierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $categoryId = $request->get('category_id');

        $products = Product::with('category')
            ->when($search, fn($q) => $q->search($search))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->where('stok', '>', 0)
            ->orderBy('nama_barang')
            ->paginate(24);

        $categories = Category::orderBy('nama')->get();
        $cart = Session::get('cart', []);
        $cartTotal = collect($cart)->sum('subtotal');

        return view('cashier.index', compact('products', 'categories', 'cart', 'cartTotal', 'search', 'categoryId'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $jumlah = $request->input('jumlah', 1);
        $cart = Session::get('cart', []);

        $key = (string) $product->id;

        if (isset($cart[$key])) {
            $newQty = $cart[$key]['jumlah'] + $jumlah;
            if ($newQty > $product->stok) {
                return back()->with('error', "Stok {$product->nama_barang} tidak mencukupi. Tersisa: {$product->stok}");
            }
            $cart[$key]['jumlah'] = $newQty;
            $cart[$key]['subtotal'] = $product->harga_jual * $newQty;
        } else {
            if ($jumlah > $product->stok) {
                return back()->with('error', "Stok {$product->nama_barang} tidak mencukupi. Tersisa: {$product->stok}");
            }
            $cart[$key] = [
                'product_id' => $product->id,
                'nama' => $product->nama_barang,
                'harga' => $product->harga_jual,
                'jumlah' => $jumlah,
                'subtotal' => $product->harga_jual * $jumlah,
                'gambar' => $product->gambar,
                'stok' => $product->stok,
            ];
        }

        Session::put('cart', $cart);
        return back()->with('success', "{$product->nama_barang} ditambahkan ke keranjang.");
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart = Session::get('cart', []);
        $key = (string) $request->product_id;

        if (isset($cart[$key])) {
            $product = Product::find($request->product_id);
            if ($request->jumlah > $product->stok) {
                return back()->with('error', "Stok tidak mencukupi. Tersisa: {$product->stok}");
            }
            $cart[$key]['jumlah'] = $request->jumlah;
            $cart[$key]['subtotal'] = $cart[$key]['harga'] * $request->jumlah;
            Session::put('cart', $cart);
        }

        return back();
    }

    public function removeFromCart(Request $request)
    {
        $cart = Session::get('cart', []);
        $key = (string) $request->product_id;
        unset($cart[$key]);
        Session::put('cart', $cart);
        return back();
    }

    public function clearCart()
    {
        Session::forget('cart');
        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public function checkout(Request $request)
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang belanja kosong.');
        }

        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,hutang',
            'bayar' => 'required_if:metode_pembayaran,tunai|nullable|numeric|min:0',
            'nama_pelanggan' => 'required_if:metode_pembayaran,hutang|nullable|string|max:255',
            'kontak_pelanggan' => 'nullable|string|max:50',
        ]);

        $total = collect($cart)->sum('subtotal');
        $bayar = $request->input('bayar', 0);
        $metode = $request->metode_pembayaran;

        if ($metode === 'tunai' && $bayar < $total) {
            return back()->with('error', 'Jumlah pembayaran kurang dari total belanja.');
        }

        try {
            DB::beginTransaction();

            // Validate stock availability
            foreach ($cart as $item) {
                $product = Product::find($item['product_id']);
                if (!$product || $product->stok < $item['jumlah']) {
                    DB::rollBack();
                    return back()->with('error', "Stok {$item['nama']} tidak mencukupi.");
                }
            }

            $kembalian = $metode === 'tunai' ? max(0, $bayar - $total) : 0;
            $sisaHutang = $metode === 'hutang' ? ($total - $bayar) : 0;

            $transaction = Transaction::create([
                'kode_transaksi' => Transaction::generateKode(),
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'metode_pembayaran' => $metode,
                'nama_pelanggan' => $request->nama_pelanggan,
                'kontak_pelanggan' => $request->kontak_pelanggan,
                'status_hutang' => $metode === 'hutang' ? ($sisaHutang <= 0 ? 'lunas' : 'belum_lunas') : null,
                'sisa_hutang' => $sisaHutang,
                'tanggal' => now(),
                'user_id' => auth()->id(),
            ]);

            foreach ($cart as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'nama_barang' => $item['nama'],
                    'harga' => $item['harga'],
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Reduce stock
                Product::where('id', $item['product_id'])->decrement('stok', $item['jumlah']);
            }

            DB::commit();
            Session::forget('cart');

            return redirect()->route('receipt.show', $transaction->id)->with('success', 'Transaksi berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
