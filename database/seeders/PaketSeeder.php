<?php

namespace Database\Seeders;

use App\Models\Paket;
use Illuminate\Database\Seeder;

class PaketSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'REGISTRASI', 'nama' => 'Biaya Registrasi Awal', 'tipe' => 'registrasi', 'deskripsi' => 'Dibayar sekali saat mendaftar', 'frekuensi' => 'sekali', 'harga' => 150000, 'is_unggulan' => false, 'urutan' => 0],
            ['kode' => 'PAKET1', 'nama' => 'Paket 1', 'tipe' => 'bulanan', 'deskripsi' => '1 kali latihan per minggu', 'frekuensi' => '1x / minggu', 'harga' => 150000, 'is_unggulan' => false, 'urutan' => 1],
            ['kode' => 'PAKET2', 'nama' => 'Paket 2', 'tipe' => 'bulanan', 'deskripsi' => '2 kali latihan per minggu', 'frekuensi' => '2x / minggu', 'harga' => 250000, 'is_unggulan' => true, 'urutan' => 2],
        ];

        foreach ($data as $row) {
            Paket::updateOrCreate(['kode' => $row['kode']], $row + ['is_active' => true]);
        }
    }
}
