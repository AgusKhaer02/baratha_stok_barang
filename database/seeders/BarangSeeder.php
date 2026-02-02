<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        // Barang dengan stok normal
        Barang::create([
            'kode'       => 'BRG-001',
            'nama'       => 'Monitor LED 24 Inch',
            'stok'       => 25,
            'lokasi_rak' => 'A-1',
        ]);

        // Barang dengan stok menipis (untuk tes fitur nomor 5)
        Barang::create([
            'kode'       => 'BRG-002',
            'nama'       => 'Mouse Wireless',
            'stok'       => 5, // < 10, akan berwarna merah di dashboard
            'lokasi_rak' => 'B-3',
        ]);

        Barang::create([
            'kode'       => 'BRG-003',
            'nama'       => 'Keyboard Mekanik',
            'stok'       => 8, // < 10, akan berwarna merah
            'lokasi_rak' => 'B-3',
        ]);
    }
}
