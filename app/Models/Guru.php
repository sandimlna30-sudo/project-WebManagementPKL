<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';  // Perbaiki: tanpa huruf 's'
    protected $primaryKey = 'id_guru';
    
    protected $fillable = [
        'id_pengguna',
        'nip',
        'sekolah',
        'bidang_studi',
    ];
    
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}