<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parkirs', function (Blueprint $table) {
            $table->id();
            $table->string('plat_nomor');
            $table->enum('jenis_kendaraan', ['motor', 'mobil']);
            $table->dateTime('jam_masuk');
            $table->dateTime('jam_keluar')->nullable();
            $table->integer('tarif_per_jam');
            $table->integer('total_bayar')->nullable();
            $table->enum('status', ['masuk', 'keluar'])->default('masuk');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parkirs');
    }
};
