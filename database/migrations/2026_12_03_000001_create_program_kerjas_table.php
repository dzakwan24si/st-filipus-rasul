<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_kerjas', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun')->default(2026);
            $table->string('bidang', 100);
            $table->string('nama_program');
            $table->string('jadwal_pelaksanaan', 180)->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('penanggung_jawab', 150)->nullable();
            $table->string('sasaran_lokasi')->nullable();
            $table->unsignedBigInteger('estimasi_anggaran')->default(0);
            $table->enum('status', ['direncanakan', 'berjalan', 'selesai', 'ditunda'])->default('direncanakan');
            $table->text('keterangan')->nullable();
            $table->foreignId('dibuat_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['tahun', 'status']);
            $table->index('bidang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_kerjas');
    }
};
