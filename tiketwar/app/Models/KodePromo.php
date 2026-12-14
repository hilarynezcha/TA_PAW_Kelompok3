<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KodePromo extends Model
{
    protected $fillable = [
        'kode',
        'tipe_diskon',
        'nilai_diskon',
        'kuota',
        'terpakai',
        'berlaku_mulai',
        'berlaku_sampai',
        'is_active',
    ];

    protected $casts = [
        'nilai_diskon' => 'integer',
        'kuota' => 'integer',
        'terpakai' => 'integer',
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
        'is_active' => 'boolean',
    ];

    public function setKodeAttribute(string $value): void
    {
        $this->attributes['kode'] = strtoupper(trim($value));
    }

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terpakai);
    }

    public function cekAlasanTidakValid(): ?string
    {
        if (!$this->is_active) {
            return 'Kode promo sedang tidak aktif.';
        }

        $hariIni = today();

        if ($this->berlaku_mulai && $hariIni->lt($this->berlaku_mulai)) {
            return 'Kode promo belum memasuki masa berlaku.';
        }

        if ($this->berlaku_sampai && $hariIni->gt($this->berlaku_sampai)) {
            return 'Kode promo sudah kedaluwarsa.';
        }

        if ($this->terpakai >= $this->kuota) {
            return 'Kuota kode promo sudah habis.';
        }

        return null;
    }

    public function isValidUntukDigunakan(): bool
    {
        return $this->cekAlasanTidakValid() === null;
    }

    public function hitungPotongan(int $subtotal): int
    {
        if ($this->tipe_diskon === 'persen') {
            return intdiv($subtotal * $this->nilai_diskon, 100);
        }

        return $this->nilai_diskon;
    }
}