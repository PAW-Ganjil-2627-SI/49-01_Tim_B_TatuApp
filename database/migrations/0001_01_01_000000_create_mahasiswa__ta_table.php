<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa_ta', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->unique();
            $table->string('nama');
            $table->string('fakultas');
            $table->string('jurusan');
            $table->string('angkatan', 4);
            $table->unsignedSmallInteger('sks_lulus');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->string('judul_ta');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_ta');
    }
};