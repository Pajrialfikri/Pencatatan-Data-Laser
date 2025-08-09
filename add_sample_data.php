<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\LaserShoot;

$data = [
    [
        'tanggal' => '2024-01-15',
        'nama_pasien' => 'Sarah Johnson',
        'no_rm' => 'RM001',
        'nama_bc' => 'Beautician A',
        'nama_dokter' => 'Dr. Smith',
        'jenis_laser' => 'IPL',
        'bagian' => 'Wajah',
        'shoot_terpakai' => 150,
        'keterangan' => 'IPL Treatment',
        'penjelasan' => 'Perawatan untuk menghilangkan flek hitam'
    ],
    [
        'tanggal' => '2024-01-16',
        'nama_pasien' => 'Michael Chen',
        'no_rm' => 'RM002',
        'nama_bc' => 'Beautician B',
        'nama_dokter' => 'Dr. Johnson',
        'jenis_laser' => 'HIFU',
        'bagian' => 'Betis',
        'shoot_terpakai' => 200,
        'keterangan' => 'Hair Removal',
        'penjelasan' => 'Penghilangan bulu kaki'
    ],
    [
        'tanggal' => '2024-01-17',
        'nama_pasien' => 'Emily Davis',
        'no_rm' => 'RM003',
        'nama_bc' => 'Beautician C',
        'nama_dokter' => 'Dr. Williams',
        'jenis_laser' => 'PICO',
        'bagian' => 'Tangan',
        'shoot_terpakai' => 120,
        'keterangan' => 'Skin Rejuvenation',
        'penjelasan' => 'Peremajaan kulit tangan'
    ],
    [
        'tanggal' => '2024-01-18',
        'nama_pasien' => 'David Wilson',
        'no_rm' => 'RM004',
        'nama_bc' => 'Beautician A',
        'nama_dokter' => 'Dr. Brown',
        'jenis_laser' => 'CO2',
        'bagian' => 'Leher',
        'shoot_terpakai' => 180,
        'keterangan' => 'Anti-aging',
        'penjelasan' => 'Perawatan anti penuaan'
    ],
    [
        'tanggal' => '2024-01-19',
        'nama_pasien' => 'Lisa Anderson',
        'no_rm' => 'RM005',
        'nama_bc' => 'Beautician B',
        'nama_dokter' => 'Dr. Davis',
        'jenis_laser' => 'IPL',
        'bagian' => 'Wajah',
        'shoot_terpakai' => 160,
        'keterangan' => 'Acne Treatment',
        'penjelasan' => 'Perawatan jerawat'
    ]
];

foreach ($data as $item) {
    LaserShoot::create($item);
    echo "Data berhasil ditambahkan: " . $item['nama_pasien'] . "\n";
}

echo "Selesai menambahkan " . count($data) . " data sample!\n"; 