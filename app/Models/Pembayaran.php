<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false; // Karena hanya menggunakan tgl_bayar

    protected $fillable = [
        'id_pesanan',
        'kode_pembayaran',
        'jenis_bayar',
        'jumlah_bayar',
        'bukti_transfer',
        'status_verifikasi',
        'tgl_bayar',
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananCustom::class, 'id_pesanan', 'id_pesanan');
    }
}