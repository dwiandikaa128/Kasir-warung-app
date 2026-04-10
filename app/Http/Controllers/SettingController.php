<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'nama_toko' => Setting::get('nama_toko', 'Precision Merchant'),
            'alamat_toko' => Setting::get('alamat_toko', ''),
            'telepon_toko' => Setting::get('telepon_toko', ''),
            'ukuran_struk' => Setting::get('ukuran_struk', '58mm'),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat_toko' => 'nullable|string|max:500',
            'telepon_toko' => 'nullable|string|max:50',
            'ukuran_struk' => 'required|in:58mm,80mm',
        ]);

        Setting::set('nama_toko', $request->nama_toko);
        Setting::set('alamat_toko', $request->alamat_toko);
        Setting::set('telepon_toko', $request->telepon_toko);
        Setting::set('ukuran_struk', $request->ukuran_struk);

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
