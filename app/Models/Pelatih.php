<?php

namespace App\Models;

use App\Helpers\Gcs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pelatih extends Model
{
    protected $table = 'pelatih';

    protected $fillable = [
        'nama', 'slug', 'julukan', 'jabatan', 'perguruan', 'ringkasan', 'profil',
        'perjalanan', 'pencapaian', 'sekolah_binaan', 'foto', 'foto_2', 'is_active', 'urutan',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::saving(function (Pelatih $pelatih) {
            if (empty($pelatih->slug)) {
                $pelatih->slug = Str::slug($pelatih->nama);
            }
        });
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return Gcs::fotoUrl($this->foto);
    }

    public function getFoto2UrlAttribute(): ?string
    {
        return Gcs::fotoUrl($this->foto_2);
    }

    public function getParagrafAttribute(): array
    {
        return Gcs::baris($this->profil);
    }

    public function getDaftarPencapaianAttribute(): array
    {
        return Gcs::baris($this->pencapaian);
    }

    public function getDaftarSekolahAttribute(): array
    {
        return Gcs::baris($this->sekolah_binaan);
    }

    /** @return array<int, array{label:string, teks:string}> */
    public function getDaftarPerjalananAttribute(): array
    {
        return array_map(function ($baris) {
            $bagian = array_pad(explode('|', $baris, 2), 2, '');

            return ['label' => trim($bagian[0]), 'teks' => trim($bagian[1])];
        }, Gcs::baris($this->perjalanan));
    }
}
