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
        Schema::table('laser_standards', function (Blueprint $table) {
            $table->string('jenis_laser')->after('id');
            $table->string('bagian')->nullable()->after('jenis_laser');
            $table->integer('min_shoot')->nullable()->after('bagian');
            $table->integer('max_shoot')->nullable()->after('min_shoot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laser_standards', function (Blueprint $table) {
            $table->dropColumn(['jenis_laser', 'bagian', 'min_shoot', 'max_shoot']);
        });
    }
}; 