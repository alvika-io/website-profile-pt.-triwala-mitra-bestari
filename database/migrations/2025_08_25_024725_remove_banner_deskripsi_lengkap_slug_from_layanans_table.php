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
        Schema::table('layanans', function (Blueprint $table) {
            $table->dropColumn(['slug', 'banner', 'deskripsi_lengkap']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('layanans', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable();
            $table->string('banner')->nullable();
            $table->longText('deskripsi_lengkap')->nullable();
        });
    }
};
