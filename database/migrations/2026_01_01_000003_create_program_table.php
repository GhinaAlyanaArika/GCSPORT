<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('nama', 60);
            $table->string('asal', 60)->nullable();
            $table->string('usia', 40)->nullable();
            $table->string('deskripsi_singkat', 200)->nullable();
            $table->longText('deskripsi')->nullable();
            $table->text('manfaat')->nullable();            // satu baris per manfaat
            $table->string('foto')->nullable();
            $table->string('status', 20)->default('segera_hadir'); // aktif | segera_hadir
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program');
    }
};
