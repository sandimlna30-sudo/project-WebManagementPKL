<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            // Tambah kolom foto_pulang jika belum ada
            if (!Schema::hasColumn('absensi', 'foto_pulang')) {
                $table->string('foto_pulang', 255)->nullable()->after('foto_selfie');
            }
            
            // Ubah nama kolom foto_selfie menjadi foto_masuk (opsional)
            // $table->renameColumn('foto_selfie', 'foto_masuk');
            
            // Tambah catatan
            if (!Schema::hasColumn('absensi', 'catatan')) {
                $table->text('catatan')->nullable()->after('status_validasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['foto_pulang', 'catatan']);
        });
    }
};