<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama_supplier', 120);
            $table->string('nama_kontak', 100)->nullable();
            $table->string('telepon', 25);
            $table->string('email', 120)->nullable();
            $table->string('nama_toko', 120)->nullable();
            $table->text('alamat_toko');
            $table->string('kota', 80);
            $table->enum('jenis_pasokan', ['segar', 'kering']);
            $table->string('bahan_utama', 200);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['jenis_pasokan', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
