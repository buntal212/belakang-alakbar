<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('m_kelas', function (Blueprint $table) {
            $table->string('subunit', 20)->nullable()->after('unit');
            $table->index('subunit');
        });
    }

    public function down(): void
    {
        Schema::table('m_kelas', function (Blueprint $table) {
            $table->dropIndex(['subunit']);
            $table->dropColumn('subunit');
        });
    }
};
