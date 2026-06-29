<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';  // Pastikan nama tabel benar (tanpa 's')
    protected $primaryKey = 'id_laporan';
    
    protected $fillable = [
        'id_siswa',
        'id_pembimbing',
        'tgl_laporan',
        'periode_laporan',
        'ringkasan_kegiatan',
        'nilai_kinerja',
        'catatan_pembimbing',
        'status_laporan',
    ];
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
    
    public function pembimbing()
    {
        return $this->belongsTo(Pembimbing::class, 'id_pembimbing', 'id_pembimbing');
    }
}