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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('email');
            
            // Fields for Pasien
            $table->string('no_rm')->nullable()->after('role');
            $table->string('alamat')->nullable()->after('no_rm');
            $table->string('no_telepon')->nullable()->after('alamat');
            
            // Fields for Dokter
            $table->string('spesialisasi')->nullable()->after('no_telepon');
            $table->string('no_sip')->nullable()->after('spesialisasi');
            
            // Fields for Beautician
            $table->string('jabatan')->nullable()->after('no_sip');
            $table->string('no_id')->nullable()->after('jabatan');
            $table->date('tanggal_bergabung')->nullable()->after('no_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'no_rm',
                'alamat', 
                'no_telepon',
                'spesialisasi',
                'no_sip',
                'jabatan',
                'no_id',
                'tanggal_bergabung'
            ]);
        });
    }
};
