<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('hari', 20);                     // Sabtu | Kamis
            $table->unsignedTinyInteger('hari_ke');         // 0=Minggu ... 6=Sabtu (untuk kalender)
            $table->string('jam_mulai', 5);                 // 07:30
            $table->string('jam_selesai', 5);               // 09:30
            $table->string('label', 120);
            $table->string('kelompok_usia', 60)->nullable();
            $table->string('lokasi', 150)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
