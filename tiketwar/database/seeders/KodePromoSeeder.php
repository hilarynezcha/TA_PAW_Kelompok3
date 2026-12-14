<?php

namespace Database\Seeders;

use App\Models\KodePromo;
use Illuminate\Database\Seeder;

class KodePromoSeeder extends Seeder
{
    public function run(): void
    {
        KodePromo::create([
            'kode' => 'HEMAT50K',
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 50000,
            'kuota' => 10,
            'terpakai' => 0,
            'berlaku_mulai' => today()->subDays(1),
            'berlaku_sampai' => today()->addDays(30),
            'is_active' => true,
        ]);

        KodePromo::create([
            'kode' => 'EARLYBIRD10',
            'tipe_diskon' => 'persen',
            'nilai_diskon' => 10,
            'kuota' => 20,
            'terpakai' => 0,
            'berlaku_mulai' => today()->subDays(1),
            'berlaku_sampai' => today()->addDays(30),
            'is_active' => true,
        ]);

        KodePromo::create([
            'kode' => 'PROMOLAMA',
            'tipe_diskon' => 'nominal',
            'nilai_diskon' => 25000,
            'kuota' => 5,
            'terpakai' => 0,
            'berlaku_mulai' => today()->subDays(14),
            'berlaku_sampai' => today()->subDays(1),
            'is_active' => true,
        ]);

        KodePromo::create([
            'kode' => 'KUOTAHABIS',
            'tipe_diskon' => 'persen',
            'nilai_diskon' => 15,
            'kuota' => 2,
            'terpakai' => 2,
            'berlaku_mulai' => today()->subDays(1),
            'berlaku_sampai' => today()->addDays(30),
            'is_active' => true,
        ]);
    }
}