<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->string('no_pembayaran', 30)->unique();
            $table->foreignId('pendaftar_id')->constrained('pendaftar')->cascadeOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoice')->nullOnDelete();
            $table->string('jenis', 80)->default('Registrasi + Iuran Bulan Pertama');
            $table->string('metode', 20);                    // transfer | tunai
            $table->unsignedInteger('jumlah')->default(0);
            $table->string('status', 25)->default('Menunggu Konfirmasi'); // Menunggu Konfirmasi | Terkonfirmasi | Ditolak
            $table->string('bukti')->nullable();
            $table->string('nama_file_bukti')->nullable();
            $table->date('tanggal_bayar')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('dikonfirmasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dikonfirmasi_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
