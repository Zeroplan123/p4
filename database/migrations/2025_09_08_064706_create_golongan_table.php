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
        Schema::create('tbgolongan', function (Blueprint $table) {
            $table->id('Golongan_id');
            $table->string('Golongan_nama');
            $table->integer('Gaji_pokok');
            $table->integer('Tunjangan_keluarga');
            $table->integer('Tunjangan_transport');
            $table->integer('Tunjangan_makan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbgolongan');
    }
};
