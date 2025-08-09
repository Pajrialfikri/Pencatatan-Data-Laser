<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaserStandardSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // IPL
            ['jenis_laser' => 'IPL', 'bagian' => 'BETIS KANAN & KIRI', 'min_shoot' => 200, 'max_shoot' => 400],
            ['jenis_laser' => 'IPL', 'bagian' => 'KETIAK KANAN & KIRI', 'min_shoot' => 100, 'max_shoot' => 200],
            ['jenis_laser' => 'IPL', 'bagian' => 'TANGAN', 'min_shoot' => 150, 'max_shoot' => 300],
            ['jenis_laser' => 'IPL', 'bagian' => 'BIKINI LINE', 'min_shoot' => 70, 'max_shoot' => 200],
            ['jenis_laser' => 'IPL', 'bagian' => 'WAJAH', 'min_shoot' => 200, 'max_shoot' => 400],
            ['jenis_laser' => 'IPL', 'bagian' => 'KUMIS', 'min_shoot' => 50, 'max_shoot' => 200],
            ['jenis_laser' => 'IPL', 'bagian' => 'JANGGUT', 'min_shoot' => 50, 'max_shoot' => 200],
            ['jenis_laser' => 'IPL', 'bagian' => 'ACNE COMBO', 'min_shoot' => 50, 'max_shoot' => 100],
            ['jenis_laser' => 'IPL', 'bagian' => 'KOREAN TONING', 'min_shoot' => 150, 'max_shoot' => 300],
            
            // PROYELLOW
            ['jenis_laser' => 'PROYELLOW', 'bagian' => 'DEFAULT', 'min_shoot' => 5000, 'max_shoot' => 70000],
            
            // PICOSURE
            ['jenis_laser' => 'PICOSURE', 'bagian' => 'COMPLETE', 'min_shoot' => 1500, 'max_shoot' => 3000],
            ['jenis_laser' => 'PICOSURE', 'bagian' => 'TATTO', 'min_shoot' => 1500, 'max_shoot' => 3000],
            
            // PICOFRONT
            ['jenis_laser' => 'PICOFRONT', 'bagian' => 'COMPLETE', 'min_shoot' => 2000, 'max_shoot' => 4000],
            ['jenis_laser' => 'PICOFRONT', 'bagian' => 'TATTO', 'min_shoot' => 2000, 'max_shoot' => 4000],
            
            // PICOGENESIS
            ['jenis_laser' => 'PICOGENESIS', 'bagian' => 'COMPLETE', 'min_shoot' => 2000, 'max_shoot' => 4000],
            ['jenis_laser' => 'PICOGENESIS', 'bagian' => 'TATTO', 'min_shoot' => 2000, 'max_shoot' => 4000],
            
            // CO2
            ['jenis_laser' => 'CO2', 'bagian' => 'ACNE SCAR/FRACTIONAL SCAR', 'min_shoot' => 50, 'max_shoot' => 150],
            ['jenis_laser' => 'CO2', 'bagian' => 'STRECHMARK', 'min_shoot' => 50, 'max_shoot' => 150],
            
            // SIOSE ACNE-GLOWING
            ['jenis_laser' => 'SIOSE ACNE-GLOWING', 'bagian' => 'ACNE', 'min_shoot' => 500, 'max_shoot' => 750],
            ['jenis_laser' => 'SIOSE ACNE-GLOWING', 'bagian' => 'GLOWING', 'min_shoot' => 500, 'max_shoot' => 750],
            
            // DIODE LAMA
            ['jenis_laser' => 'DIODE LAMA', 'bagian' => 'ACNE', 'min_shoot' => 500, 'max_shoot' => 750],
            ['jenis_laser' => 'DIODE LAMA', 'bagian' => 'GLOWING', 'min_shoot' => 500, 'max_shoot' => 750],
            
            // HIFU
            ['jenis_laser' => 'HIFU', 'bagian' => 'CHEEK', 'min_shoot' => 80, 'max_shoot' => 120],
            ['jenis_laser' => 'HIFU', 'bagian' => 'DOUBLE CHIN', 'min_shoot' => 40, 'max_shoot' => 50],
            ['jenis_laser' => 'HIFU', 'bagian' => 'UPPER FACE', 'min_shoot' => 20, 'max_shoot' => 30],
            ['jenis_laser' => 'HIFU', 'bagian' => 'BAWAH MATA', 'min_shoot' => 30, 'max_shoot' => 40],
            
            // NDYAG
            ['jenis_laser' => 'NDYAG', 'bagian' => 'SKIN REJUVE + WHITENING', 'min_shoot' => 1000, 'max_shoot' => 3000],
            ['jenis_laser' => 'NDYAG', 'bagian' => 'FLEK/HYPERPIGMENTATION', 'min_shoot' => 1000, 'max_shoot' => 3000],
            ['jenis_laser' => 'NDYAG', 'bagian' => 'BIBIR', 'min_shoot' => 500, 'max_shoot' => 1000],
            ['jenis_laser' => 'NDYAG', 'bagian' => 'TATTO/TANDA LAHIR', 'min_shoot' => 1000, 'max_shoot' => 3000],
            
            // DUAL YELLOW
            ['jenis_laser' => 'DUAL YELLOW', 'bagian' => 'STEP 1', 'min_shoot' => 550, 'max_shoot' => 550],
            ['jenis_laser' => 'DUAL YELLOW', 'bagian' => 'STEP 2', 'min_shoot' => 550, 'max_shoot' => 550],
        ];

        foreach ($data as $item) {
            DB::table('laser_standards')->insert($item);
        }
    }
} 