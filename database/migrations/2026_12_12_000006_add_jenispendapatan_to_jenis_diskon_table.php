<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jenis_diskon', function (Blueprint $table) {
            $table->unsignedBigInteger('jenispendapatan')->nullable()->after('persentase_diskon');
            $table->index('jenispendapatan', 'jenis_diskon_pendapatan_idx');
        });

        if (!Schema::hasTable('jenis_diskon_pendapatan')) {
            return;
        }

        $pemetaan = DB::table('jenis_diskon_pendapatan')
            ->select('jenis_diskon_id', DB::raw('MIN(jenis_pendapatan_id) as jenis_pendapatan_id'))
            ->groupBy('jenis_diskon_id')
            ->get();

        foreach ($pemetaan as $item) {
            DB::table('jenis_diskon')
                ->where('id', $item->jenis_diskon_id)
                ->update(['jenispendapatan' => $item->jenis_pendapatan_id]);
        }
    }

    public function down(): void
    {
        Schema::table('jenis_diskon', function (Blueprint $table) {
            $table->dropIndex('jenis_diskon_pendapatan_idx');
            $table->dropColumn('jenispendapatan');
        });
    }
};
