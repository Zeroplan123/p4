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
        Schema::create('tbgaji', function (Blueprint $table) {
            $table->id("gaji_id");
            $table->integer('pegawai_id');
            $table->integer('jumlah_gaji');
            $table->integer('jumlah_lembur');
            $table->integer('potongan');
            $table->integer('gaji_diterima');
            $table->date('tanggal_gaji');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbgaji');
    }
};
