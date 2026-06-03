<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('id_user')->constrained('users', 'id')->cascadeOnDelete();
            $table->enum('jenis_laporan', ['hilang', 'ditemukan']);
            $table->string('nama_barang');
            $table->string('kategori');
            $table->text('deskripsi');
            $table->date('tanggal_kejadian');
            $table->string('foto')->nullable();
            $table->string('kontak');
            $table->enum('status', ['pending', 'validasi', 'selesai'])->default('pending');
            $table->timestamp('tanggal_upload')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
