<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode_tiket', 30)->unique();
            $table->string('judul', 150);
            $table->string('kategori', 50);
            $table->string('lokasi_kejadian', 150);
            $table->text('isi_laporan');
            $table->string('foto_bukti', 255)->nullable();
            $table->string('status', 20)->default('diajukan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
