<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        // Cari id_pengguna untuk role siswa
        $penggunaSiswa = DB::table('pengguna')->where('role', 'siswa')->first();
        
        if ($penggunaSiswa) {
            DB::table('siswa')->insert([
                'id_pengguna' => $penggunaSiswa->id_pengguna,
                'nisn' => '1234567890',
                'asal_sekolah' => 'SMK Negeri 1 Tasikmalaya',
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'kelas' => '12 RPL 1',
                'status_pkl' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}