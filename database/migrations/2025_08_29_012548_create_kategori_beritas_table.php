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
        // Buat tabel kategori_beritas
        Schema::create('kategori_beritas', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // kolom nama kategori
            $table->timestamps();
        });

        // Tambahkan kolom kategori_id ke tabel beritas
        Schema::table('beritas', function (Blueprint $table) {
            $table->unsignedBigInteger('kategori_id')->nullable()->after('id');
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori_beritas')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus relasi kategori_id di beritas
        Schema::table('beritas', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });

        // Hapus tabel kategori_beritas
        Schema::dropIfExists('kategori_beritas');
    }
};
