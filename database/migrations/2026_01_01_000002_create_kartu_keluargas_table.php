<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kartu_keluargas', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor_urut')->nullable();
            $table->string('nama_kepala_keluarga');
            $table->enum('status_kk_biduk', ['ada', 'belum'])->default('belum');
            $table->string('nomor_kk_biduk')->nullable();
            $table->string('nomor_kontak')->nullable();
            $table->text('alamat')->nullable();
            $table->enum('status_keaktifan', ['aktif', 'tidak_aktif', 'pindah'])->default('aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('status_keaktifan');
            $table->index('status_kk_biduk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kartu_keluargas');
    }
};
