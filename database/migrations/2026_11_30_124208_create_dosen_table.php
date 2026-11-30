<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dosen');
            $table->string('nidn', 50);
            $table->string('jabatan_fungsional');
            $table->string('kepakaran_riset');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};