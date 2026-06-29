<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrasi extends Model
{
    protected $table = 'administrasi';  // ← HARUS tanpa huruf 's'
    protected $primaryKey = 'id_administrasi';
    
    protected $fillable = [
        'nama_pembayar',
        'jenis_administrasi',
        'tanggal',
        'keterangan',
        'total_biaya',
        'status_pembayaran',
    ];
    
    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'created_by', 'id_pengguna');
    }
}