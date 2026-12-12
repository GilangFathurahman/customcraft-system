<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahapanProduksi extends Model
{
    use HasFactory;

    protected $table = 'tahapan_produksi';
    protected $primaryKey = 'id_tahap';
    public $timestamps = false;

    protected $fillable = [
        'nama_tahap',
        'urutan',
    ];
}