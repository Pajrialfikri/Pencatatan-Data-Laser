<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaserShootsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laser_shoots', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('nama_pasien');
            $table->string('no_rm');
            $table->string('nama_bc');
            $table->string('nama_dokter');
            $table->string('bagian'); // contoh: wajah, tangan, dll.
            $table->integer('shoot_terpakai');
            $table->string('keterangan')->nullable(); // bisa dikosongkan
            $table->text('penjelasan')->nullable();   // bisa dikosongkan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laser_shoots');
    }
}
