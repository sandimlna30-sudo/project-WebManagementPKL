<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            // Cek apakah kolom foto_pulang sudah ada
            if (!Schema::hasColumn('absensi', 'foto_pulang')) {
                $table->string('foto_pulang', 255)->nullable()->after('foto_selfie');
            }
            
            // Cek apakah kolom catatan sudah ada
            if (!Schema::hasColumn('absensi', 'catatan')) {
                $table->text('catatan')->nullable()->after('status_validasi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            if (Schema::hasColumn('absensi', 'foto_pulang')) {
                $table->dropColumn('foto_pulang');
            }
            
            if (Schema::hasColumn('absensi', 'catatan')) {
                $table->dropColumn('catatan');
            }
        });
    }
};