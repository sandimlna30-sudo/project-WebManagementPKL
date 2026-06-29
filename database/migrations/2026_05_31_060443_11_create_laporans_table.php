<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->onDelete('cascade');
            $table->foreignId('id_pembimbing')->constrained('pembimbing', 'id_pembimbing')->onDelete('cascade');
            $table->date('tgl_laporan');
            $table->string('periode_laporan', 50);
            $table->text('ringkasan_kegiatan');
            $table->integer('nilai_kinerja')->nullable();
            $table->text('catatan_pembimbing')->nullable();
            $table->enum('status_laporan', ['draft', 'final'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};