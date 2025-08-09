<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@bening.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Dokter
        $dokter = [
            [
                'name' => 'Dr. Sarah Wijaya',
                'email' => 'sarah.wijaya@bening.com',
                'password' => Hash::make('password123'),
                'role' => 'dokter',
                'spesialisasi' => 'Dermatologi',
                'no_sip' => 'SIP.001.2020',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Sudirman No. 123, Jakarta Pusat',
            ],
            [
                'name' => 'Dr. Ahmad Rahman',
                'email' => 'ahmad.rahman@bening.com',
                'password' => Hash::make('password123'),
                'role' => 'dokter',
                'spesialisasi' => 'Kedokteran Estetika',
                'no_sip' => 'SIP.002.2019',
                'no_telepon' => '081234567891',
                'alamat' => 'Jl. Thamrin No. 45, Jakarta Pusat',
            ],
            [
                'name' => 'Dr. Maria Sari',
                'email' => 'maria.sari@bening.com',
                'password' => Hash::make('password123'),
                'role' => 'dokter',
                'spesialisasi' => 'Dermatologi',
                'no_sip' => 'SIP.003.2021',
                'no_telepon' => '081234567892',
                'alamat' => 'Jl. Gatot Subroto No. 67, Jakarta Selatan',
            ],
        ];

        // Beautician
        $beautician = [
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@bening.com',
                'password' => Hash::make('password123'),
                'role' => 'beautician',
                'jabatan' => 'Senior Beautician',
                'no_id' => 'BC.001.2020',
                'no_telepon' => '081234567893',
                'alamat' => 'Jl. Kebayoran Lama No. 12, Jakarta Selatan',
                'tanggal_bergabung' => '2020-03-15',
            ],
            [
                'name' => 'Dewi Sartika',
                'email' => 'dewi.sartika@bening.com',
                'password' => Hash::make('password123'),
                'role' => 'beautician',
                'jabatan' => 'Beautician',
                'no_id' => 'BC.002.2021',
                'no_telepon' => '081234567894',
                'alamat' => 'Jl. Senayan No. 34, Jakarta Pusat',
                'tanggal_bergabung' => '2021-06-20',
            ],
            [
                'name' => 'Rina Marlina',
                'email' => 'rina.marlina@bening.com',
                'password' => Hash::make('password123'),
                'role' => 'beautician',
                'jabatan' => 'Junior Beautician',
                'no_id' => 'BC.003.2022',
                'no_telepon' => '081234567895',
                'alamat' => 'Jl. Kuningan No. 56, Jakarta Selatan',
                'tanggal_bergabung' => '2022-01-10',
            ],
        ];

        // Pasien
        $pasien = [
            [
                'name' => 'Anisa Putri',
                'email' => 'anisa.putri@pasien.com',
                'password' => Hash::make('password123'),
                'role' => 'pasien',
                'no_rm' => 'RM.001.2024',
                'no_telepon' => '081234567896',
                'alamat' => 'Jl. Menteng No. 78, Jakarta Pusat',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@pasien.com',
                'password' => Hash::make('password123'),
                'role' => 'pasien',
                'no_rm' => 'RM.002.2024',
                'no_telepon' => '081234567897',
                'alamat' => 'Jl. Kebayoran Baru No. 90, Jakarta Selatan',
            ],
            [
                'name' => 'Citra Dewi',
                'email' => 'citra.dewi@pasien.com',
                'password' => Hash::make('password123'),
                'role' => 'pasien',
                'no_rm' => 'RM.003.2024',
                'no_telepon' => '081234567898',
                'alamat' => 'Jl. Senopati No. 23, Jakarta Selatan',
            ],
            [
                'name' => 'Doni Kurniawan',
                'email' => 'doni.kurniawan@pasien.com',
                'password' => Hash::make('password123'),
                'role' => 'pasien',
                'no_rm' => 'RM.004.2024',
                'no_telepon' => '081234567899',
                'alamat' => 'Jl. Blok M No. 45, Jakarta Selatan',
            ],
            [
                'name' => 'Eka Sari',
                'email' => 'eka.sari@pasien.com',
                'password' => Hash::make('password123'),
                'role' => 'pasien',
                'no_rm' => 'RM.005.2024',
                'no_telepon' => '081234567800',
                'alamat' => 'Jl. Pondok Indah No. 67, Jakarta Selatan',
            ],
        ];

        // Insert data
        foreach ($dokter as $data) {
            User::create($data);
        }

        foreach ($beautician as $data) {
            User::create($data);
        }

        foreach ($pasien as $data) {
            User::create($data);
        }
    }
} 