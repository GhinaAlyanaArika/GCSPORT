<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanPembayaran extends Model
{
    protected $table = 'pengaturan_pembayaran';

    protected $fillable = [
        'nama_bank', 'no_rekening', 'atas_nama', 'transfer_aktif', 'tunai_aktif',
        'instruksi_tunai', 'lokasi_tunai', 'whatsapp_admin',
    ];

    protected function casts(): array
    {
        return ['transfer_aktif' => 'boolean', 'tunai_aktif' => 'boolean'];
    }

    public static function saatIni(): self
    {
        return static::first() ?? static::create([
            'nama_bank'       => 'BCA',
            'no_rekening'     => '1234567890',
            'atas_nama'       => 'Isaac Abdika Deviraldy',
            'tunai_aktif'     => true,
            'transfer_aktif'  => true,
            'instruksi_tunai' => 'Datang langsung ke lokasi latihan dan serahkan pembayaran kepada admin pada jam latihan.',
            'lokasi_tunai'    => 'Jl. Bintaro Raya No.16, RT.2/RW.10, Jakarta Selatan',
            'whatsapp_admin'  => '6281807851183',
        ]);
    }
}
