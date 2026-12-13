<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $fillable = ['user_id', 'pendaftar_id', 'aksi', 'deskripsi'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(Pendaftar::class, 'pendaftar_id')->withTrashed();
    }

    /** Catat aktivitas admin/karyawan. */
    public static function catat(string $aksi, string $deskripsi, ?int $pendaftarId = null): self
    {
        return static::create([
            'user_id'      => auth()->id(),
            'pendaftar_id' => $pendaftarId,
            'aksi'         => $aksi,
            'deskripsi'    => $deskripsi,
        ]);
    }
}
