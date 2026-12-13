<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $table = 'paket';

    protected $fillable = [
        'kode', 'nama', 'tipe', 'deskripsi', 'frekuensi', 'harga',
        'is_unggulan', 'is_active', 'urutan',
    ];

    protected function casts(): array
    {
        return [
            'harga'       => 'integer',
            'is_unggulan' => 'boolean',
            'is_active'   => 'boolean',
        ];
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(Pendaftar::class, 'paket_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBulanan($query)
    {
        return $query->where('tipe', 'bulanan')->orderBy('urutan');
    }
}
