<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'nama_toko' => 'Precision Merchant',
            'alamat_toko' => 'Jl. Contoh No. 1, Jakarta',
            'telepon_toko' => '08123456789',
            'ukuran_struk' => '58mm',
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
