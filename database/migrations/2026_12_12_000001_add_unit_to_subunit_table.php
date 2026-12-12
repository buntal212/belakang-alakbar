<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subunit', function (Blueprint $table) {
            $table->string('unit', 20)->after('namasubunit');
        });
    }

    public function down(): void
    {
        Schema::table('subunit', function (Blueprint $table) {
            $table->dropColumn('unit');
        });
    }
};
