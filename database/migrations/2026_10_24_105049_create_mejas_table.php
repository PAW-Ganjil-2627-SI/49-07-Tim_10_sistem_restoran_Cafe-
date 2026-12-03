<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_meja', 10)->unique();
            $table->unsignedInteger('kapasitas');
            $table->enum('zonasi', ['Indoor', 'VIP']);
            $table->enum('status', ['Tersedia', 'Terisi', 'Reservasi'])->default('Tersedia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};