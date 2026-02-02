<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahkan ini

class Transaksi extends Model
{
    use HasFactory, SoftDeletes; // Gunakan trait SoftDeletes

    protected $fillable = [
        'barang_id',
        'tanggal',
        'tipe_transaksi',
        'id_user',
        'jumlah',
    ];

    protected $dates = ['deleted_at'];

    public function barang()
    {
        // Tetap bisa terhubung meski barangnya sudah di-softdelete (optional)
        return $this->belongsTo(Barang::class, 'barang_id')->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
