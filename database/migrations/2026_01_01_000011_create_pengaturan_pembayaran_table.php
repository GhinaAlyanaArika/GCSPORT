<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bank', 60)->nullable();
            $table->string('no_rekening', 40)->nullable();
            $table->string('atas_nama', 100)->nullable();
            $table->boolean('transfer_aktif')->default(true);
            $table->boolean('tunai_aktif')->default(true);
            $table->text('instruksi_tunai')->nullable();
            $table->string('lokasi_tunai', 200)->nullable();
            $table->string('whatsapp_admin', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_pembayaran');
    }
};
