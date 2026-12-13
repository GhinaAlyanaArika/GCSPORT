<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice', 30)->unique();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->cascadeOnDelete();
            $table->json('items');
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('diskon')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->string('status', 20)->default('Belum Dibayar'); // Belum Dibayar | Lunas
            $table->timestamp('diterbitkan_at')->nullable();
            $table->timestamp('lunas_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice');
    }
};
