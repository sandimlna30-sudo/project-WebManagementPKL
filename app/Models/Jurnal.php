<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    protected $table = 'jurnal';  // Pastikan nama tabel benar
    protected $primaryKey = 'id_jurnal';
    
    protected $fillable = [
        'id_siswa',
        'tanggal',
        'kegiatan',
        'hasil_kegiatan',
        'status_verifikasi',
        'catatan_pembimbing',
    ];
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}