<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tagihan_siswa')) {
            Schema::create('tagihan_siswa', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_tagihan', 40)->nullable()->unique();
                $table->string('nis', 30);
                $table->date('tanggal_tagihan');
                $table->string('periode', 7);
                $table->date('jatuh_tempo')->nullable();
                $table->decimal('total_tagihan', 15, 2)->default(0);
                $table->char('flag', 1)->default('0');
                $table->timestamps();

                $table->index('nis');
                $table->index('periode');
                $table->unique(['nis', 'periode', 'flag'], 'tagihan_siswa_nis_periode_flag_unik');
            });
        }

        if (!Schema::hasTable('tagihan_siswa_rinci')) {
            Schema::create('tagihan_siswa_rinci', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tagihan_siswa_id');
                $table->unsignedBigInteger('jenispendapatan');
                $table->decimal('tarif', 15, 2)->default(0);
                $table->decimal('persentase_diskon', 5, 2)->default(0);
                $table->decimal('nilai_diskon', 15, 2)->default(0);
                $table->decimal('nilai_tagihan', 15, 2)->default(0);
                $table->timestamps();

                $table->foreign('tagihan_siswa_id')->references('id')->on('tagihan_siswa')->cascadeOnDelete();
                $table->index('jenispendapatan');
                $table->unique(['tagihan_siswa_id', 'jenispendapatan'], 'tagihan_siswa_rinci_pendapatan_unik');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan_siswa_rinci');
        Schema::dropIfExists('tagihan_siswa');
    }
};
