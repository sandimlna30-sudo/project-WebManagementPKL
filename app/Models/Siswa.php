<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';  // Tanpa huruf 's'
    protected $primaryKey = 'id_siswa';
    
    protected $fillable = [
        'id_pengguna',
        'nisn',
        'asal_sekolah',
        'jurusan',
        'kelas',
        'status_pkl',
    ];
    
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}