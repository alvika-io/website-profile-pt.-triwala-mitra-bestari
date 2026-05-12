<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengalaman_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengalaman_id')->constrained('pengalaman')->onDelete('cascade');
            $table->string('gambar'); // gambar tambahan di detail
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengalaman_images');
    }
};
