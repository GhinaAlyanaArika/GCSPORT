<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelatih', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('slug', 120)->unique();
            $table->string('julukan', 60)->nullable();      // Coach Isaac
            $table->string('jabatan', 150)->nullable();     // Pelatih dan Owner Golden Combat Sport
            $table->string('perguruan', 100)->nullable();   // Pencak Silat Merpati Putih
            $table->text('ringkasan')->nullable();
            $table->longText('profil')->nullable();
            $table->text('perjalanan')->nullable();         // satu baris: "label|keterangan"
            $table->text('pencapaian')->nullable();         // satu baris per pencapaian
            $table->text('sekolah_binaan')->nullable();     // satu baris per sekolah
            $table->string('foto')->nullable();
            $table->string('foto_2')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatih');
    }
};
