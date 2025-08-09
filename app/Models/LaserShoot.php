<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaserShoot extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'nama_pasien',
        'no_rm',
        'nama_bc',
        'nama_dokter',
        'jenis_laser',
        'bagian',
        'shoot_awal',
        'shoot_akhir',
        'shoot_terpakai',
        'keterangan',
        'penjelasan',
    ];
}
