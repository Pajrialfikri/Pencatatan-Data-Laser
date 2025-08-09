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
        Schema::table('laser_shoots', function (Blueprint $table) {
            $table->string('jenis_laser')->nullable()->after('nama_dokter');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laser_shoots', function (Blueprint $table) {
            $table->dropColumn('jenis_laser');
        });
    }
};
