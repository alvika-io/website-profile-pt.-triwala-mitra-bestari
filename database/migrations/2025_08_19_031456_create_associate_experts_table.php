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
        Schema::create('associate_experts', function (Blueprint $table) {
            $table->id();
            $table->string('nama');         // Nama expert
            $table->string('keahlian');     // Keahlian
            $table->text('pengalaman');     // Pengalaman
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('associate_experts');
    }
};
