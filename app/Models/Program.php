<?php

namespace App\Models;

use App\Helpers\Gcs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $table = 'program';

    protected $fillable = [
        'slug', 'nama', 'asal', 'usia', 'deskripsi_singkat', 'deskripsi',
        'manfaat', 'foto', 'status', 'urutan',
    ];

    protected static function booted(): void
    {
        static::saving(function (Program $program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->nama);
            }
        });
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(Pendaftar::class, 'program_id');
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopeUrut($query)
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return Gcs::fotoUrl($this->foto);
    }

    public function getDaftarManfaatAttribute(): array
    {
        return Gcs::baris($this->manfaat);
    }

    public function getParagrafAttribute(): array
    {
        return Gcs::baris($this->deskripsi);
    }
}
