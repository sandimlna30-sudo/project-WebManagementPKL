<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->string('nama_dokumen', 200);
            $table->string('jenis_dokumen', 50);
            $table->string('file_path', 255);
            $table->text('keterangan')->nullable();
            $table->foreignId('uploaded_by')->constrained('pengguna', 'id_pengguna');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};