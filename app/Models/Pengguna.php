<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama',
        'email',
        'no_telp',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ========== RELASI ==========

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_pengguna', 'id_pengguna');
    }

    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_pengguna', 'id_pengguna');
    }

    public function pembimbing()
    {
        return $this->hasOne(Pembimbing::class, 'id_pengguna', 'id_pengguna');
    }
}