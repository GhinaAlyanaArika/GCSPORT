<?php

namespace App\Models;

use App\Helpers\Gcs;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'no_pembayaran', 'pendaftar_id', 'invoice_id', 'jenis', 'metode', 'jumlah', 'status',
        'bukti', 'nama_file_bukti', 'tanggal_bayar', 'catatan', 'dikonfirmasi_oleh', 'dikonfirmasi_at',
    ];

    protected function casts(): array
    {
        return [
            'jumlah'          => 'integer',
            'tanggal_bayar'   => 'date',
            'dikonfirmasi_at' => 'datetime',
        ];
    }

    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(Pendaftar::class, 'pendaftar_id')->withTrashed();
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function pengonfirmasi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return Gcs::fotoUrl($this->bukti);
    }
}
