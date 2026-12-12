<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalProduksi extends Model
{
    use HasFactory;

    protected $table = 'jadwal_produksi';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'id_pesanan',
        'id_tahap',
        'penanggung_jawab',
        'tgl_mulai',
        'tgl_target_selesai',
        'tgl_aktual_selesai',
        'status_pengerjaan',
        'catatan_kendala',
        'foto_progres', // <-- Sudah ditambahkan
    ];

    public function pesanan()
    {
        return $this->belongsTo(PesananCustom::class, 'id_pesanan', 'id_pesanan');
    }

    public function tahap()
    {
        return $this->belongsTo(TahapanProduksi::class, 'id_tahap', 'id_tahap');
    }
}