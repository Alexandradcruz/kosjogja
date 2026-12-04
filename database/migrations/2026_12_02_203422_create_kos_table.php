<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kos', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('slug')->unique();
            $table->string('area', 100);
            $table->string('alamat');
            $table->string('jenis')->default('Campur'); // Putri, Putra, Campur
            $table->string('kontak_pemilik', 30);
            $table->string('foto')->nullable();
            $table->json('fasilitas_umum')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('diterbitkan')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kos');
    }
};
