<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrasi', function (Blueprint $table) {
            $table->id('id_administrasi');
            $table->string('nama_pembayar', 100);
            $table->string('jenis_administrasi', 100);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->decimal('total_biaya', 15, 2);
            $table->enum('status_pembayaran', ['belum', 'sebagian', 'lunas'])->default('belum');
            $table->foreignId('created_by')->constrained('pengguna', 'id_pengguna');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrasi');
    }
};