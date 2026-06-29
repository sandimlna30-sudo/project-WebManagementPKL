<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna'; // <-- GANTI: pakai tabel pengguna
    protected $primaryKey = 'id_pengguna'; // <-- GANTI primary key

    protected $fillable = [
        'nama',   // <-- GANTI: name jadi nama
        'email',
        'password',
        'username',
        'no_telp',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}