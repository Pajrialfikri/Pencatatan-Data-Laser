<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\JenisLaser;

class LaserShootService
{
    public static function getKeterangan($jenisLaser, $bagian, $shootTerpakai)
    {
        // Ambil standar dari database
        $standard = DB::table('laser_standards')
            ->where('jenis_laser', $jenisLaser)
            ->where('bagian', $bagian)
            ->first();

        if (!$standard) {
            return 'STANDAR'; // Default jika tidak ada standar
        }

        $minShoot = $standard->min_shoot;
        $maxShoot = $standard->max_shoot;

        // Tentukan keterangan berdasarkan shoot terpakai
        if ($shootTerpakai < $minShoot) {
            return 'KURANG';
        } elseif ($shootTerpakai >= $minShoot && $shootTerpakai <= $maxShoot) {
            return 'STANDAR';
        } else {
            return 'LEBIH';
        }
    }

    public static function getBagianOptions($jenisLaser)
    {
        $options = DB::table('laser_standards')
            ->where('jenis_laser', $jenisLaser)
            ->pluck('bagian', 'bagian')
            ->toArray();
            
        // If no options found, return empty array
        return $options ?: [];
    }

    public static function getJenisLaserOptions()
    {
        // Prioritas: ambil dari tabel jenis_laser dulu, jika kosong baru ambil dari laser_standards
        $jenisLaserFromDb = JenisLaser::pluck('nama_jenis', 'nama_jenis')->toArray();
        
        if (!empty($jenisLaserFromDb)) {
            return $jenisLaserFromDb;
        }
        
        // Fallback ke laser_standards jika jenis_laser kosong
        return DB::table('laser_standards')
            ->distinct()
            ->pluck('jenis_laser', 'jenis_laser')
            ->toArray();
    }

    public static function getStandardInfo($jenisLaser, $bagian)
    {
        return DB::table('laser_standards')
            ->where('jenis_laser', $jenisLaser)
            ->where('bagian', $bagian)
            ->first();
    }
} 