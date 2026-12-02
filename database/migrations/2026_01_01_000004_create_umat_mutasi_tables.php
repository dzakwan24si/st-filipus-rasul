<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umat_meninggals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umat_id')
                ->nullable()
                ->constrained('umats')
                ->nullOnDelete();
            $table->string('nama_umat');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('tempat_meninggal')->nullable();
            $table->date('tanggal_meninggal')->nullable();
            $table->string('tempat_pemakaman')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('umat_pindahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umat_id')
                ->nullable()
                ->constrained('umats')
                ->nullOnDelete();
            $table->string('nama_umat');
            $table->string('alamat_pindah')->nullable();
            $table->string('nomor_kontak')->nullable();
            $table->date('tanggal_pindah')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('umat_pindah_agamas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umat_id')
                ->nullable()
                ->constrained('umats')
                ->nullOnDelete();
            $table->string('nama_umat');
            $table->string('alamat_atau_kontak')->nullable();
            $table->string('agama_baru')->nullable();
            $table->date('tanggal_pencatatan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umat_pindah_agamas');
        Schema::dropIfExists('umat_pindahs');
        Schema::dropIfExists('umat_meninggals');
    }
};
