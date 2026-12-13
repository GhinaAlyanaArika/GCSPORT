<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();           // REGISTRASI | PAKET1 | PAKET2
            $table->string('nama', 80);
            $table->string('tipe', 20)->default('bulanan'); // registrasi | bulanan
            $table->string('deskripsi')->nullable();
            $table->string('frekuensi', 40)->nullable();    // 1x / minggu
            $table->unsignedInteger('harga')->default(0);
            $table->boolean('is_unggulan')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
