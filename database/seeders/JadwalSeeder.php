<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $lokasi = 'Jl. Bintaro Raya No.16, Jakarta Selatan';

        $data = [
            ['hari' => 'Kamis', 'hari_ke' => 4, 'jam_mulai' => '16:00', 'jam_selesai' => '18:00', 'label' => 'Latihan Silat Sore', 'kelompok_usia' => 'Anak 6–15 tahun', 'lokasi' => $lokasi, 'urutan' => 1],
            ['hari' => 'Sabtu', 'hari_ke' => 6, 'jam_mulai' => '07:30', 'jam_selesai' => '09:30', 'label' => 'Latihan Silat Pagi', 'kelompok_usia' => 'Anak 6–15 tahun', 'lokasi' => $lokasi, 'urutan' => 2],
        ];

        foreach ($data as $row) {
            Jadwal::updateOrCreate(
                ['hari' => $row['hari'], 'jam_mulai' => $row['jam_mulai']],
                $row + ['is_active' => true]
            );
        }
    }
}
