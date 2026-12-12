<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subunit', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('namasubunit', 100);
            $table->char('flag', 1)->default('0');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updatefd_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subunit');
    }
};
