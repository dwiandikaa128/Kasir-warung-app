<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('nama');

        $products = [
            ['nama_barang' => 'Minyak Goreng Bimoli 2L', 'category' => 'Sembako', 'harga_beli' => 28000, 'harga_jual' => 34500, 'stok' => 24, 'satuan' => 'btl'],
            ['nama_barang' => 'Beras Premium 5kg', 'category' => 'Sembako', 'harga_beli' => 62000, 'harga_jual' => 72500, 'stok' => 15, 'satuan' => 'sak'],
            ['nama_barang' => 'Gula Pasir 1kg', 'category' => 'Sembako', 'harga_beli' => 12000, 'harga_jual' => 14500, 'stok' => 50, 'satuan' => 'kg'],
            ['nama_barang' => 'Tepung Terigu Segitiga 1kg', 'category' => 'Sembako', 'harga_beli' => 9000, 'harga_jual' => 12000, 'stok' => 30, 'satuan' => 'kg'],
            ['nama_barang' => 'Telur Ayam 1kg', 'category' => 'Sembako', 'harga_beli' => 24000, 'harga_jual' => 28000, 'stok' => 20, 'satuan' => 'kg'],
            ['nama_barang' => 'Susu UHT Full Cream 1L', 'category' => 'Minuman', 'harga_beli' => 14500, 'harga_jual' => 18200, 'stok' => 12, 'satuan' => 'btl'],
            ['nama_barang' => 'Aqua 600ml', 'category' => 'Minuman', 'harga_beli' => 2500, 'harga_jual' => 4000, 'stok' => 100, 'satuan' => 'btl'],
            ['nama_barang' => 'Teh Kotak 250ml', 'category' => 'Minuman', 'harga_beli' => 2000, 'harga_jual' => 3500, 'stok' => 60, 'satuan' => 'pcs'],
            ['nama_barang' => 'Kopi Kapal Api Sachet', 'category' => 'Minuman', 'harga_beli' => 1000, 'harga_jual' => 2000, 'stok' => 80, 'satuan' => 'pcs'],
            ['nama_barang' => 'Keripik Tempe 250g', 'category' => 'Snack', 'harga_beli' => 8000, 'harga_jual' => 12000, 'stok' => 45, 'satuan' => 'pcs'],
            ['nama_barang' => 'Chitato 68g', 'category' => 'Snack', 'harga_beli' => 7500, 'harga_jual' => 10000, 'stok' => 35, 'satuan' => 'pcs'],
            ['nama_barang' => 'Indomie Goreng', 'category' => 'Sembako', 'harga_beli' => 2800, 'harga_jual' => 3500, 'stok' => 120, 'satuan' => 'pcs'],
            ['nama_barang' => 'Sabun Cuci Piring 800ml', 'category' => 'Kebutuhan Rumah', 'harga_beli' => 11000, 'harga_jual' => 15700, 'stok' => 30, 'satuan' => 'btl'],
            ['nama_barang' => 'Deterjen Rinso 900g', 'category' => 'Kebutuhan Rumah', 'harga_beli' => 16000, 'harga_jual' => 22000, 'stok' => 25, 'satuan' => 'pcs'],
            ['nama_barang' => 'Sapu Ijuk', 'category' => 'Kebutuhan Rumah', 'harga_beli' => 12000, 'harga_jual' => 18000, 'stok' => 10, 'satuan' => 'pcs'],
            ['nama_barang' => 'Garam Dapur 250g', 'category' => 'Bumbu Dapur', 'harga_beli' => 2000, 'harga_jual' => 3500, 'stok' => 40, 'satuan' => 'pcs'],
            ['nama_barang' => 'Kecap Manis ABC 600ml', 'category' => 'Bumbu Dapur', 'harga_beli' => 14000, 'harga_jual' => 19000, 'stok' => 20, 'satuan' => 'btl'],
            ['nama_barang' => 'Saus Sambal ABC 335ml', 'category' => 'Bumbu Dapur', 'harga_beli' => 8000, 'harga_jual' => 12500, 'stok' => 18, 'satuan' => 'btl'],
            ['nama_barang' => 'Nugget Ayam 500g', 'category' => 'Frozen Food', 'harga_beli' => 28000, 'harga_jual' => 35000, 'stok' => 15, 'satuan' => 'pcs'],
            ['nama_barang' => 'Sosis So Nice 5pcs', 'category' => 'Frozen Food', 'harga_beli' => 6000, 'harga_jual' => 9000, 'stok' => 25, 'satuan' => 'pcs'],
        ];

        $counter = 1;
        foreach ($products as $product) {
            $categoryId = $categories[$product['category']]->id ?? 1;
            Product::create([
                'kode_barang' => 'BRG-' . str_pad($counter++, 4, '0', STR_PAD_LEFT),
                'nama_barang' => $product['nama_barang'],
                'category_id' => $categoryId,
                'harga_beli' => $product['harga_beli'],
                'harga_jual' => $product['harga_jual'],
                'stok' => $product['stok'],
                'satuan' => $product['satuan'],
            ]);
        }
    }
}
