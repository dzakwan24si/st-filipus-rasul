<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->longText('cover_image')->nullable()->change();
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->longText('image')->change();
        });

        Schema::table('kas_transactions', function (Blueprint $table) {
            $table->longText('bukti_transaksi')->nullable()->change();
        });

        Schema::table('church_leaders', function (Blueprint $table) {
            $table->longText('photo')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('cover_image')->nullable()->change();
        });

        Schema::table('gallery_items', function (Blueprint $table) {
            $table->string('image')->change();
        });

        Schema::table('kas_transactions', function (Blueprint $table) {
            $table->string('bukti_transaksi')->nullable()->change();
        });

        Schema::table('church_leaders', function (Blueprint $table) {
            $table->string('photo')->nullable()->change();
        });
    }
};
