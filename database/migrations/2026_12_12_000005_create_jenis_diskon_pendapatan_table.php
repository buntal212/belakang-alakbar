<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_diskon_pendapatan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jenis_diskon_id');
            $table->unsignedBigInteger('jenis_pendapatan_id');
            $table->timestamps();

            $table->unique(['jenis_diskon_id', 'jenis_pendapatan_id'], 'jdp_diskon_pendapatan_unik');
            $table->index('jenis_diskon_id', 'jdp_diskon_idx');
            $table->index('jenis_pendapatan_id', 'jdp_pendapatan_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_diskon_pendapatan');
    }
};
