<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kartu_keluarga_id')
                ->nullable()
                ->constrained('kartu_keluargas')
                ->nullOnDelete();
            $table->string('nama');
            $table->string('hubungan_keluarga')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('kategori_usia', ['dewasa', 'anak', 'lansia'])->nullable();
            $table->enum('status_baptis', ['katolik', 'belum_baptis', 'non_katolik'])->default('katolik');
            $table->boolean('sudah_krisma')->default(false);
            $table->enum('status_pernikahan', ['katolik', 'non_katolik', 'belum_menikah', 'janda_duda'])->nullable();
            $table->enum('status_umat', ['aktif', 'tidak_aktif', 'meninggal', 'pindah', 'pindah_agama'])->default('aktif');
            $table->boolean('is_domisili_luar_kota')->default(false);
            $table->string('keterangan_luar_kota')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('status_umat');
            $table->index('is_domisili_luar_kota');
            $table->index('jenis_kelamin');
            $table->index('kategori_usia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umats');
    }
};
