<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'slug' => 'silat', 'nama' => 'Silat', 'asal' => 'Indonesia', 'usia' => '6–15 tahun',
                'deskripsi_singkat' => 'Pencak Silat untuk anak usia 6–15 tahun',
                'deskripsi' => "Pencak Silat adalah seni bela diri tradisional Indonesia. Anak belajar kuda-kuda, gerakan dasar, dan etika berlatih secara bertahap.\n"
                    . "Di Golden Combat Sports, latihan Silat menggabungkan teknik pencak silat tradisional dan metode latihan modern untuk membangun karakter positif anak sejak dini.",
                'manfaat' => "Melatih kedisiplinan dan sopan santun\nMeningkatkan kemampuan motorik dan koordinasi\nMembangun percaya diri dan keberanian\nAktivitas fisik yang positif dan menyenangkan",
                'foto' => 'images/program-silat.jpg', 'status' => 'aktif', 'urutan' => 1,
            ],
            [
                'slug' => 'muay-thai', 'nama' => 'Muay Thai', 'asal' => 'Thailand', 'usia' => '6–15 tahun',
                'deskripsi_singkat' => 'Seni bela diri asal Thailand',
                'deskripsi' => "Muay Thai adalah seni bela diri asal Thailand yang memakai pukulan, tendangan, siku, dan lutut. Melatih kelincahan, kekuatan, dan daya tahan tubuh.\n"
                    . "Program Muay Thai di Golden Combat Sports akan segera dibuka.",
                'manfaat' => "Melatih kekuatan dan daya tahan\nMeningkatkan kelincahan dan refleks\nMembangun fokus dan mental tangguh",
                'foto' => 'images/program-muay-thai.jpg', 'status' => 'segera_hadir', 'urutan' => 2,
            ],
            [
                'slug' => 'karate', 'nama' => 'Karate', 'asal' => 'Jepang', 'usia' => '6–15 tahun',
                'deskripsi_singkat' => 'Seni bela diri asal Jepang',
                'deskripsi' => "Karate adalah seni bela diri asal Jepang yang menekankan pukulan, tangkisan, tendangan, dan gerakan jurus (kata) dengan disiplin tinggi.\n"
                    . "Program Karate di Golden Combat Sports akan segera dibuka.",
                'manfaat' => "Melatih disiplin dan etika\nMeningkatkan konsentrasi\nMelatih teknik dasar yang terstruktur",
                'foto' => 'images/program-karate.jpg', 'status' => 'segera_hadir', 'urutan' => 3,
            ],
            [
                'slug' => 'taekwondo', 'nama' => 'Taekwondo', 'asal' => 'Korea', 'usia' => '6–15 tahun',
                'deskripsi_singkat' => 'Seni bela diri asal Korea',
                'deskripsi' => "Taekwondo adalah seni bela diri asal Korea yang terkenal dengan beragam teknik tendangan. Melatih kelenturan, keseimbangan, dan ketepatan gerak.\n"
                    . "Program Taekwondo di Golden Combat Sports akan segera dibuka.",
                'manfaat' => "Melatih kelenturan dan keseimbangan\nMeningkatkan kekuatan kaki dan koordinasi\nMembangun sportivitas",
                'foto' => 'images/program-taekwondo.jpg', 'status' => 'segera_hadir', 'urutan' => 4,
            ],
        ];

        foreach ($data as $row) {
            Program::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
