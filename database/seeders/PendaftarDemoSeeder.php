<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Paket;
use App\Models\Pendaftar;
use App\Models\Program;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk mencoba dashboard & tabel admin.
 * Jalankan: php artisan db:seed --class=PendaftarDemoSeeder
 */
class PendaftarDemoSeeder extends Seeder
{
    public function run(): void
    {
        $program = Program::where('slug', 'silat')->first();
        $paket   = Paket::bulanan()->get();
        $jadwal  = Jadwal::aktif()->get();

        Pendaftar::factory()->count(25)->create()->each(function (Pendaftar $p) use ($program, $paket, $jadwal) {
            $p->update([
                'program_id' => $program?->id,
                'paket_id'   => $p->tipe === 'reguler' ? $paket->random()->id : null,
                'jadwal_id'  => $jadwal->isNotEmpty() ? $jadwal->random()->id : null,
            ]);
        });
    }
}
