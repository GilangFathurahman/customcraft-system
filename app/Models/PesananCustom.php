<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesananCustom extends Model
{
    use HasFactory;

    protected $table = 'pesanan_custom';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'kode_pesanan',
        'id_user',
        'id_produk',
        'nama_project',
        'deskripsi_custom',
        'file_desain',
        'total_biaya',
        'status_pesanan',
        'deadline_target',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function produk()
    {
        return $this->belongsTo(ProdukAcuan::class, 'id_produk', 'id_produk');
    }

    public function jadwalProduksi()
    {
        return $this->hasMany(JadwalProduksi::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }
}