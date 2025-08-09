<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisLaser;

class JenisLaserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisLasers = [
            'IPL',
            'PROYELLOW', 
            'PICOSURE',
            'PICOFRONT',
            'PICOGENESIS',
            'CO2',
            'DIODE ACNE-GLOWING',
            'DIODE LAMA',
            'HIFU',
            'NDYAG',
            'DUAL YELLOW'
        ];

        foreach ($jenisLasers as $jenis) {
            JenisLaser::firstOrCreate(['nama_jenis' => $jenis]);
        }
    }
}
