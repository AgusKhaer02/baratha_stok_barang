<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahkan ini

class Barang extends Model
{
    use HasFactory, SoftDeletes; // Gunakan trait SoftDeletes

    protected $table = 'barang';

    protected $fillable = [
        'nama',
        'kode',
        'stok',
        'lokasi_rak',
    ];

    // Kolom tanggal untuk soft deletes
    protected $dates = ['deleted_at'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'barang_id');
    }
}
