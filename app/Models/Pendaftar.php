<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pendaftar extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pendaftar';

    protected $fillable = [
        'no_registrasi', 'token', 'tipe',
        'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'jalan', 'nomor_rumah', 'rt', 'rw', 'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
        'riwayat_kesehatan', 'nama_ortu', 'whatsapp', 'instagram',
        'program_id', 'paket_id', 'jadwal_id', 'status', 'catatan_admin',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    public function invoice(): HasMany
    {
        return $this->hasMany(Invoice::class, 'pendaftar_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'pendaftar_id');
    }

    public function logAktivitas(): HasMany
    {
        return $this->hasMany(LogAktivitas::class, 'pendaftar_id');
    }

    public function scopeCari($query, ?string $kata)
    {
        if (! $kata) {
            return $query;
        }

        return $query->where(function ($q) use ($kata) {
            $q->where('nama_lengkap', 'like', "%{$kata}%")
                ->orWhere('no_registrasi', 'like', "%{$kata}%")
                ->orWhere('whatsapp', 'like', "%{$kata}%")
                ->orWhere('nama_ortu', 'like', "%{$kata}%");
        });
    }

    public function getIsTrialAttribute(): bool
    {
        return $this->tipe === 'free_trial';
    }

    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->age : 0;
    }

    public function getAlamatLengkapAttribute(): string
    {
        return "{$this->jalan} No. {$this->nomor_rumah}, RT {$this->rt}/RW {$this->rw}, "
            . "{$this->kelurahan}, {$this->kecamatan}, {$this->kota}, {$this->provinsi} {$this->kode_pos}";
    }

    public function getTotalTagihanAttribute(): int
    {
        return (int) $this->invoice->sum('total');
    }
}
