<?php

namespace Database\Factories;

use App\Helpers\Gcs;
use App\Models\Pendaftar;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Data dummy pendaftar (Pertemuan 4: Seeder & Factory).
 */
class PendaftarFactory extends Factory
{
    protected $model = Pendaftar::class;

    public function definition(): array
    {
        $tipe = fake()->randomElement(['reguler', 'reguler', 'reguler', 'free_trial']);

        return [
            'no_registrasi'     => 'GCS-' . date('Y') . '-' . fake()->unique()->numerify('9#####'),
            'token'             => Str::random(32),
            'tipe'              => $tipe,
            'nama_lengkap'      => fake()->name(),
            'jenis_kelamin'     => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'tempat_lahir'      => 'Jakarta',
            'tanggal_lahir'     => fake()->dateTimeBetween('-15 years', '-6 years')->format('Y-m-d'),
            'jalan'             => 'Jl. ' . fake()->streetName(),
            'nomor_rumah'       => (string) fake()->numberBetween(1, 99),
            'rt'                => '00' . fake()->numberBetween(1, 9),
            'rw'                => '00' . fake()->numberBetween(1, 9),
            'kelurahan'         => 'Bintaro',
            'kecamatan'         => 'Pesanggrahan',
            'kota'              => 'Jakarta Selatan',
            'provinsi'          => 'DKI Jakarta',
            'kode_pos'          => '12330',
            'riwayat_kesehatan' => fake()->randomElement([null, 'Tidak ada', 'Alergi debu']),
            'nama_ortu'         => fake()->name(),
            'whatsapp'          => '08' . fake()->numerify('##########'),
            'instagram'         => null,
            'status'            => fake()->randomElement(Gcs::STATUS_PENDAFTAR),
        ];
    }
}
