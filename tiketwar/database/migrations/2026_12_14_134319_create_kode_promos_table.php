<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode_promos', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->enum('tipe_diskon', ['persen', 'nominal']);
            $table->integer('nilai_diskon');
            $table->integer('kuota');
            $table->integer('terpakai')->default(0);
            $table->date('berlaku_mulai')->nullable();
            $table->date('berlaku_sampai')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_promos');
    }
};