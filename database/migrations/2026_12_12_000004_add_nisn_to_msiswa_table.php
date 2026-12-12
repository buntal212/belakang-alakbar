<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('msiswa', function (Blueprint $table) {
            $table->string('nisn', 30)->nullable()->unique()->after('nis');
        });
    }

    public function down(): void
    {
        Schema::table('msiswa', function (Blueprint $table) {
            $table->dropUnique(['nisn']);
            $table->dropColumn('nisn');
        });
    }
};
