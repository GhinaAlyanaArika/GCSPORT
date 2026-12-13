<?php

namespace Database\Seeders;

use App\Models\PengaturanPembayaran;
use Illuminate\Database\Seeder;

class PengaturanPembayaranSeeder extends Seeder
{
    public function run(): void
    {
        PengaturanPembayaran::saatIni();
    }
}
