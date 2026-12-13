<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PelatihSeeder::class,
            ProgramSeeder::class,
            PaketSeeder::class,
            JadwalSeeder::class,
            PengaturanPembayaranSeeder::class,
        ]);
    }
}
