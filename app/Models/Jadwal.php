<?php

namespace App\Models;

use App\Helpers\Gcs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    protected $fillable = [
        'hari', 'hari_ke', 'jam_mulai', 'jam_selesai', 'label',
        'kelompok_usia', 'lokasi', 'is_active', 'urutan',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'hari_ke' => 'integer'];
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(Pendaftar::class, 'jadwal_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }

    public function getRentangAttribute(): string
    {
        return Gcs::jam($this->jam_mulai) . ' – ' . Gcs::jam($this->jam_selesai) . ' WIB';
    }
}
