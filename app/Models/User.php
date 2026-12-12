<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignable).
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'no_hp',
        'alamat',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi (JSON/Array).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke pesanan custom pelanggan.
     */
    public function pesananCustom()
    {
        return $this->hasMany(PesananCustom::class, 'id_user', 'id_user');
    }

    /**
     * Helper cek peran pengguna.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isProduksi(): bool
    {
        return $this->role === 'produksi';
    }

    public function isPelanggan(): bool
    {
        return $this->role === 'pelanggan';
    }

    /**
     * Type casting data bawaan Laravel.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}