<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $categoryId = $request->get('category_id');

        $products = Product::with('category')
            ->when($search, fn($q) => $q->search($search))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->orderBy('nama_barang')
            ->paginate(15);

        $categories = Category::orderBy('nama')->get();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama')->get();
        $units = Unit::orderBy('nama')->get();
        return view('products.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama_barang', 'category_id', 'harga_beli', 'harga_jual', 'stok', 'satuan']);
        $data['kode_barang'] = 'BRG-' . strtoupper(Str::random(6));

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('nama')->get();
        $units = Unit::orderBy('nama')->get();
        return view('products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama_barang', 'category_id', 'harga_beli', 'harga_jual', 'stok', 'satuan']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $search = $request->get('q', '');
        $categoryId = $request->get('category_id');

        $products = Product::with('category')
            ->when($search, fn($q) => $q->search($search))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->where('stok', '>', 0)
            ->limit(20)
            ->get();

        return response()->json($products);
    }
}
