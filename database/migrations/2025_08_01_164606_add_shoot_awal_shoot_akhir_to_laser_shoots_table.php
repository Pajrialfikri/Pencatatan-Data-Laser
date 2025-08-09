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
            $table->integer('shoot_awal')->nullable()->after('bagian');
            $table->integer('shoot_akhir')->nullable()->after('shoot_awal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laser_shoots', function (Blueprint $table) {
            $table->dropColumn(['shoot_awal', 'shoot_akhir']);
        });
    }
};
