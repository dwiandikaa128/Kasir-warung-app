<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function show(Transaction $transaction)
    {
        $transaction->load('items', 'user');
        $settings = [
            'nama_toko' => Setting::get('nama_toko', 'Precision Merchant'),
            'alamat_toko' => Setting::get('alamat_toko', 'Jl. Contoh No. 1'),
            'telepon_toko' => Setting::get('telepon_toko', '08123456789'),
            'ukuran_struk' => Setting::get('ukuran_struk', '58mm'),
        ];

        return view('receipt.show', compact('transaction', 'settings'));
    }

    public function pdf(Transaction $transaction)
    {
        $transaction->load('items', 'user');
        $settings = [
            'nama_toko' => Setting::get('nama_toko', 'Precision Merchant'),
            'alamat_toko' => Setting::get('alamat_toko', 'Jl. Contoh No. 1'),
            'telepon_toko' => Setting::get('telepon_toko', '08123456789'),
            'ukuran_struk' => Setting::get('ukuran_struk', '58mm'),
        ];

        $paperSize = $settings['ukuran_struk'] === '80mm' ? [0, 0, 226.77, 800] : [0, 0, 164.41, 800];

        $pdf = Pdf::loadView('receipt.pdf', compact('transaction', 'settings'))
            ->setPaper($paperSize);

        return $pdf->download("struk-{$transaction->kode_transaksi}.pdf");
    }
}
