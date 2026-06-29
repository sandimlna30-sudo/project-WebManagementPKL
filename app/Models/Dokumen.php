<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumen';  // ← HARUS tanpa huruf 's'
    protected $primaryKey = 'id_dokumen';
    
    protected $fillable = [
        'nama_dokumen',
        'jenis_dokumen',
        'file_path',
        'keterangan',
    ];
    
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}