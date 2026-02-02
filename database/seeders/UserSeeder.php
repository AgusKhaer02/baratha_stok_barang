<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin (Akses Penuh)
        User::create([
            'name'      => 'Administrator Utama',
            'username'  => 'admin', // Sesuai permintaan login
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
        ]);

        // 2. Akun Operator (Hanya Master Barang & Transaksi)
        User::create([
            'name'      => 'Staff Gudang',
            'username'  => 'operator',
            'password'  => Hash::make('staff123'),
            'role'      => 'operator',
        ]);
    }
}
