<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id_absensi';
    
    protected $fillable = [
        'id_siswa',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'foto_selfie',
        'foto_pulang',
        'status_absen',
        'status_validasi',
        'catatan',
    ];
    
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}