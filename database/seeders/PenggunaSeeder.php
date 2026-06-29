<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengguna')->insert([
            [
                'nama' => 'Admin Koordinator',
                'email' => 'koordinator@aktara.com',
                'username' => 'koordinator',
                'password' => Hash::make('12345678'),
                'role' => 'koordinator',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Pembimbing Industri',
                'email' => 'pembimbing@aktara.com',
                'username' => 'pembimbing',
                'password' => Hash::make('12345678'),
                'role' => 'pembimbing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Guru Pembimbing',
                'email' => 'guru@sekolah.com',
                'username' => 'guru',
                'password' => Hash::make('12345678'),
                'role' => 'guru',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Budi Santoso',
                'email' => 'siswa@example.com',
                'username' => 'siswa',
                'password' => Hash::make('12345678'),
                'role' => 'siswa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}