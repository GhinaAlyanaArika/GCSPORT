<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftar', function (Blueprint $table) {
            $table->id();
            $table->string('no_registrasi', 30)->unique();  // GCS-2026-000001
            $table->string('token', 40)->unique();          // untuk link pembayaran/invoice publik
            $table->string('tipe', 20)->default('reguler'); // reguler | free_trial

            // 01 Data anak
            $table->string('nama_lengkap', 120);
            $table->string('jenis_kelamin', 12);
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('jalan', 200);
            $table->string('nomor_rumah', 30);
            $table->string('rt', 5);
            $table->string('rw', 5);
            $table->string('kelurahan', 100);
            $table->string('kecamatan', 100);
            $table->string('kota', 100);
            $table->string('provinsi', 100);
            $table->string('kode_pos', 5);
            $table->text('riwayat_kesehatan')->nullable();

            // 02 Data orang tua / wali
            $table->string('nama_ortu', 120);
            $table->string('whatsapp', 20);
            $table->string('instagram', 60)->nullable();

            // 03 Program & paket (relasi)
            $table->foreignId('program_id')->nullable()->constrained('program')->nullOnDelete();
            $table->foreignId('paket_id')->nullable()->constrained('paket')->nullOnDelete();
            $table->foreignId('jadwal_id')->nullable()->constrained('jadwal')->nullOnDelete();

            // Status & catatan
            $table->string('status', 30)->default('Menunggu Review');
            $table->text('catatan_admin')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index('whatsapp');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftar');
    }
};
