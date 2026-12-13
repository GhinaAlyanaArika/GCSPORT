<?php

namespace Database\Seeders;

use App\Models\Pelatih;
use Illuminate\Database\Seeder;

class PelatihSeeder extends Seeder
{
    public function run(): void
    {
        Pelatih::updateOrCreate(
            ['slug' => 'isaac-abdika-deviraldy'],
            [
                'nama'      => 'Isaac Abdika Deviraldy',
                'julukan'   => 'Coach Isaac',
                'jabatan'   => 'Pelatih dan Owner Golden Combat Sport',
                'perguruan' => 'Pencak Silat Merpati Putih',
                'ringkasan' => 'Berasal dari perguruan Pencak Silat Merpati Putih, kini menjadi pelatih sekaligus owner Golden Combat Sport.',
                'profil'    => "Isaac Abdika Deviraldy, atau Coach Isaac, berasal dari perguruan Pencak Silat Merpati Putih. Saat ini ia menjadi pelatih sekaligus owner Golden Combat Sport.\n"
                    . "Coach Isaac aktif di Pencak Silat sejak kelas 7 SMP dan mulai melatih pada tahun 2019, awalnya sebagai asisten pelatih. Hingga kini ia membina siswa di empat sekolah: SDN Bintaro 12, SDN Petukangan Selatan 02, SMPN 110 Jakarta, dan SMPN 29 Jakarta.",
                'perjalanan' => "Kelas 7 SMP|Mulai aktif di Pencak Silat\n"
                    . "2019|Mulai melatih, awalnya sebagai asisten pelatih\n"
                    . "2020|Juara 3 Paku Bumi Open 2020 (tingkat internasional)\n"
                    . "Kini|Pelatih sekaligus owner Golden Combat Sport",
                'pencapaian'     => 'Juara 3 Pertandingan Pencak Silat Tingkat Internasional Paku Bumi Open 2020',
                'sekolah_binaan' => "SDN Bintaro 12\nSDN Petukangan Selatan 02\nSMPN 110 Jakarta\nSMPN 29 Jakarta",
                'foto'      => 'images/coach-isaac.jpg',
                'foto_2'    => 'images/coach-isaac-2.jpg',
                'is_active' => true,
                'urutan'    => 1,
            ]
        );
    }
}
