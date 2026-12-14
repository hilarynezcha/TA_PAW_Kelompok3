<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->foreignId('kode_promo_id')
                ->nullable()
                ->after('status')
                ->constrained('kode_promos')
                ->nullOnDelete();
            $table->integer('potongan_harga')->default(0)->after('kode_promo_id');
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kode_promo_id');
            $table->dropColumn('potongan_harga');
        });
    }
};