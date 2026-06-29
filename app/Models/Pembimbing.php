<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembimbing extends Model
{
    protected $table = 'pembimbing';  // Tanpa huruf 's'
    protected $primaryKey = 'id_pembimbing';
    
    protected $fillable = [
        'id_pengguna',
        'jabatan',
        'divisi',
        'perusahaan',
    ];
    
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}