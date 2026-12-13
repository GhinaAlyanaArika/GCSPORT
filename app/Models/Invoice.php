<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $table = 'invoice';

    protected $fillable = [
        'no_invoice', 'pendaftar_id', 'items', 'subtotal', 'diskon', 'total',
        'status', 'diterbitkan_at', 'lunas_at',
    ];

    protected function casts(): array
    {
        return [
            'items'          => 'array',
            'subtotal'       => 'integer',
            'diskon'         => 'integer',
            'total'          => 'integer',
            'diterbitkan_at' => 'datetime',
            'lunas_at'       => 'datetime',
        ];
    }

    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(Pendaftar::class, 'pendaftar_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'invoice_id');
    }
}
