<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Konser extends Model
{
    protected $fillable = [
        'promotor_id',
        'nama',
        'kota',
        'harga',
        'sisa',
        'tanggal',
        'deskripsi',
        'poster',
    ];

    public function getPosterUrlAttribute(): string
    {
        if ($this->poster && Storage::disk('public')->exists($this->poster)) {
            return asset('storage/' . $this->poster);
        }

        return asset('images/poster-placeholder.svg');
    }

    public function promotor(): BelongsTo
    {
        return $this->belongsTo(Promotor::class);
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }
}
