<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \App\Models\LaserShoot;
use Carbon\Carbon;

class LaserShootSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'tanggal' => '2024-01-15',
                'nama_pasien' => 'Anisa Putri',
                'no_rm' => 'RM.001.2024',
                'nama_bc' => 'Siti Nurhaliza',
                'nama_dokter' => 'Dr. Sarah Wijaya',
                'jenis_laser' => 'IPL',
                'bagian' => 'Wajah',
                'shoot_awal' => 1000,
                'shoot_akhir' => 850,
                'shoot_terpakai' => 150,
                'keterangan' => 'Perawatan IPL',
                'penjelasan' => 'Perawatan untuk menghilangkan flek hitam dan pigmentasi pada wajah'
            ],
            [
                'tanggal' => '2024-01-16',
                'nama_pasien' => 'Budi Santoso',
                'no_rm' => 'RM.002.2024',
                'nama_bc' => 'Dewi Sartika',
                'nama_dokter' => 'Dr. Ahmad Rahman',
                'jenis_laser' => 'HIFU',
                'bagian' => 'Betis',
                'shoot_awal' => 800,
                'shoot_akhir' => 600,
                'shoot_terpakai' => 200,
                'keterangan' => 'Penghilangan Bulu',
                'penjelasan' => 'Penghilangan bulu kaki dengan teknologi HIFU'
            ],
            [
                'tanggal' => '2024-01-17',
                'nama_pasien' => 'Citra Dewi',
                'no_rm' => 'RM.003.2024',
                'nama_bc' => 'Rina Marlina',
                'nama_dokter' => 'Dr. Maria Sari',
                'jenis_laser' => 'PICO',
                'bagian' => 'Tangan',
                'shoot_awal' => 1200,
                'shoot_akhir' => 1080,
                'shoot_terpakai' => 120,
                'keterangan' => 'Peremajaan Kulit',
                'penjelasan' => 'Peremajaan kulit tangan dengan laser PICO'
            ],
            [
                'tanggal' => '2024-01-18',
                'nama_pasien' => 'Doni Kurniawan',
                'no_rm' => 'RM.004.2024',
                'nama_bc' => 'Siti Nurhaliza',
                'nama_dokter' => 'Dr. Sarah Wijaya',
                'jenis_laser' => 'CO2',
                'bagian' => 'Leher',
                'shoot_awal' => 900,
                'shoot_akhir' => 720,
                'shoot_terpakai' => 180,
                'keterangan' => 'Anti-aging',
                'penjelasan' => 'Perawatan anti penuaan pada area leher'
            ],
            [
                'tanggal' => '2024-01-19',
                'nama_pasien' => 'Eka Sari',
                'no_rm' => 'RM.005.2024',
                'nama_bc' => 'Dewi Sartika',
                'nama_dokter' => 'Dr. Ahmad Rahman',
                'jenis_laser' => 'IPL',
                'bagian' => 'Wajah',
                'shoot_awal' => 1000,
                'shoot_akhir' => 840,
                'shoot_terpakai' => 160,
                'keterangan' => 'Perawatan Jerawat',
                'penjelasan' => 'Perawatan jerawat dan bekas jerawat'
            ],
            [
                'tanggal' => '2024-01-20',
                'nama_pasien' => 'Anisa Putri',
                'no_rm' => 'RM.001.2024',
                'nama_bc' => 'Rina Marlina',
                'nama_dokter' => 'Dr. Maria Sari',
                'jenis_laser' => 'HIFU',
                'bagian' => 'Betis',
                'shoot_awal' => 800,
                'shoot_akhir' => 580,
                'shoot_terpakai' => 220,
                'keterangan' => 'Penghilangan Bulu Laser',
                'penjelasan' => 'Penghilangan bulu dengan teknologi laser HIFU'
            ],
            [
                'tanggal' => '2024-01-21',
                'nama_pasien' => 'Budi Santoso',
                'no_rm' => 'RM.002.2024',
                'nama_bc' => 'Siti Nurhaliza',
                'nama_dokter' => 'Dr. Sarah Wijaya',
                'jenis_laser' => 'PICO',
                'bagian' => 'Tangan',
                'shoot_awal' => 1200,
                'shoot_akhir' => 1060,
                'shoot_terpakai' => 140,
                'keterangan' => 'Pengencangan Kulit',
                'penjelasan' => 'Pengencangan kulit tangan'
            ],
            [
                'tanggal' => '2024-01-22',
                'nama_pasien' => 'Citra Dewi',
                'no_rm' => 'RM.003.2024',
                'nama_bc' => 'Dewi Sartika',
                'nama_dokter' => 'Dr. Ahmad Rahman',
                'jenis_laser' => 'CO2',
                'bagian' => 'Leher',
                'shoot_awal' => 900,
                'shoot_akhir' => 730,
                'shoot_terpakai' => 170,
                'keterangan' => 'Pengurangan Kerutan',
                'penjelasan' => 'Pengurangan kerutan pada area leher'
            ],
            [
                'tanggal' => '2024-01-23',
                'nama_pasien' => 'Doni Kurniawan',
                'no_rm' => 'RM.004.2024',
                'nama_bc' => 'Rina Marlina',
                'nama_dokter' => 'Dr. Maria Sari',
                'jenis_laser' => 'IPL',
                'bagian' => 'Wajah',
                'shoot_awal' => 1000,
                'shoot_akhir' => 810,
                'shoot_terpakai' => 190,
                'keterangan' => 'Perawatan Pigmentasi',
                'penjelasan' => 'Perawatan pigmentasi dan flek hitam'
            ],
            [
                'tanggal' => '2024-01-24',
                'nama_pasien' => 'Eka Sari',
                'no_rm' => 'RM.005.2024',
                'nama_bc' => 'Siti Nurhaliza',
                'nama_dokter' => 'Dr. Sarah Wijaya',
                'jenis_laser' => 'HIFU',
                'bagian' => 'Betis',
                'shoot_awal' => 800,
                'shoot_akhir' => 590,
                'shoot_terpakai' => 210,
                'keterangan' => 'Perawatan Pembuluh Darah',
                'penjelasan' => 'Perawatan pembuluh darah yang menonjol'
            ],
            [
                'tanggal' => '2024-01-25',
                'nama_pasien' => 'Anisa Putri',
                'no_rm' => 'RM.001.2024',
                'nama_bc' => 'Dewi Sartika',
                'nama_dokter' => 'Dr. Ahmad Rahman',
                'jenis_laser' => 'PICO',
                'bagian' => 'Wajah',
                'shoot_awal' => 1200,
                'shoot_akhir' => 1050,
                'shoot_terpakai' => 150,
                'keterangan' => 'Peremajaan Kulit Wajah',
                'penjelasan' => 'Peremajaan kulit wajah dengan laser PICO'
            ],
            [
                'tanggal' => '2024-01-26',
                'nama_pasien' => 'Budi Santoso',
                'no_rm' => 'RM.002.2024',
                'nama_bc' => 'Rina Marlina',
                'nama_dokter' => 'Dr. Maria Sari',
                'jenis_laser' => 'CO2',
                'bagian' => 'Tangan',
                'shoot_awal' => 900,
                'shoot_akhir' => 750,
                'shoot_terpakai' => 150,
                'keterangan' => 'Perawatan Bekas Luka',
                'penjelasan' => 'Perawatan bekas luka pada tangan'
            ],
        ];

        foreach ($data as $item) {
            LaserShoot::create($item);
        }
    }
} 