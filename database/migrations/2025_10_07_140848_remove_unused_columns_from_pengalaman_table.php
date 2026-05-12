<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengalaman', function (Blueprint $table) {
            $table->dropColumn(['judul', 'sub_judul', 'cover', 'banner', 'kategori_pengalaman']);
        });
    }

    public function down(): void
    {
        Schema::table('pengalaman', function (Blueprint $table) {
            $table->string('judul')->nullable();
            $table->string('sub_judul')->nullable();
            $table->string('cover')->nullable();
            $table->string('banner')->nullable();
            $table->string('kategori_pengalaman')->nullable();
        });
    }
};
