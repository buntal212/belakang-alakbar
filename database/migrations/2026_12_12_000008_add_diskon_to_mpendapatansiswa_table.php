<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mpendapatansiswa', function (Blueprint $table) {
            $table->unsignedBigInteger('diskon')->nullable()->after('jenispendapatan');
            $table->index('diskon');
        });

        DB::table('mpendapatansiswa as pendapatan')
            ->join('msiswa as siswa', 'siswa.nis', '=', 'pendapatan.nis')
            ->join('jenis_diskon as diskon', function ($join) {
                $join->on('diskon.id', '=', 'siswa.diskon')
                    ->on('diskon.jenispendapatan', '=', 'pendapatan.jenispendapatan');
            })
            ->whereNotNull('siswa.diskon')
            ->update(['pendapatan.diskon' => DB::raw('diskon.id')]);
    }

    public function down(): void
    {
        Schema::table('mpendapatansiswa', function (Blueprint $table) {
            $table->dropIndex(['diskon']);
            $table->dropColumn('diskon');
        });
    }
};
