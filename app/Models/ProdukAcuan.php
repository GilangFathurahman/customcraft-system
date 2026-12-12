<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProdukAcuan extends Model
{
    use HasFactory;

    protected $table = 'produk_acuan';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'estimasi_hari',
        'harga_dasar',
        'foto',
    ];
}