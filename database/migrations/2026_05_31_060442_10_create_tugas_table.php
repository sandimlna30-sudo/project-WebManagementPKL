<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id('id_tugas');
            $table->foreignId('id_siswa')->constrained('siswa', 'id_siswa')->onDelete('cascade');
            $table->foreignId('id_pembimbing')->constrained('pembimbing', 'id_pembimbing')->onDelete('cascade');
            $table->string('judul_tugas', 200);
            $table->text('deskripsi')->nullable();
            $table->date('tgl_diberikan');
            $table->date('deadline');
            $table->enum('status_tugas', ['pending', 'proses', 'selesai'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};