<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaserShoot;
use App\Models\User;

class InputDataController extends Controller
{
    public function index()
    {
        $laserShoots = LaserShoot::latest()->get();
        return view('input-data.index', compact('laserShoots'));
    }

    public function laser()
    {
        // Ambil data untuk dropdown
        $pasien = User::where('role', 'pasien')->get();
        $dokter = User::where('role', 'dokter')->get();
        $beautician = User::where('role', 'beautician')->get();
        
        return view('input-data.laser', compact('pasien', 'dokter', 'beautician'));
    }

    public function pasien()
    {
        // Ambil semua data pasien
        $pasien = User::where('role', 'pasien')->latest()->get();
        return view('input-data.pasien', compact('pasien'));
    }

    public function dokter()
    {
        // Ambil semua data dokter
        $dokter = User::where('role', 'dokter')->latest()->get();
        return view('input-data.dokter', compact('dokter'));
    }

    public function beautician()
    {
        // Ambil semua data beautician
        $beautician = User::where('role', 'beautician')->latest()->get();
        return view('input-data.beautician', compact('beautician'));
    }

    public function laporanPerJenis($jenisLaser)
    {
        // Ambil data laser shoot sesuai jenis laser
        $laserShoots = LaserShoot::where('jenis_laser', strtoupper($jenisLaser))->latest()->get();

        // Kirim data ke view, plus info jenis laser untuk tab aktif
        return view('input-data.laporan-per-jenis', [
            'laserShoots' => $laserShoots,
            'jenisLaser' => strtoupper($jenisLaser),
        ]);
    }

    public function storePasien(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_lengkap' => 'required|string|max:255',
            'nik_ktp' => 'required|string|max:16',
            'no_rm' => 'required|string|max:50',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
        ]);

        // Generate unique email from NIK
        $baseEmail = $request->nik_ktp . '@pasien.com';
        $email = $baseEmail;
        $counter = 1;
        
        while (User::where('email', $email)->exists()) {
            $email = $request->nik_ktp . $counter . '@pasien.com';
            $counter++;
        }

        // Create user with role 'pasien'
        User::create([
            'name' => $request->nama_lengkap,
            'email' => $email,
            'password' => bcrypt('password123'), // Default password
            'role' => 'pasien',
            'no_rm' => $request->no_rm,
            'alamat' => $request->alamat,
            'no_telepon' => $request->no_telepon,
        ]);

        return redirect()->route('input-data.pasien')->with('success', 'Data pasien berhasil disimpan');
    }

    public function storeDokter(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_lengkap' => 'required|string|max:255',
            'spesialisasi' => 'required|string',
            'no_sip' => 'required|string|max:50',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'nullable|string',
        ]);

        // Generate unique email
        $baseEmail = $request->email ?? $request->no_sip . '@dokter.com';
        $email = $baseEmail;
        $counter = 1;
        
        while (User::where('email', $email)->exists()) {
            $email = str_replace('@', $counter . '@', $baseEmail);
            $counter++;
        }

        // Create user with role 'dokter'
        User::create([
            'name' => $request->nama_lengkap,
            'email' => $email,
            'password' => bcrypt('password123'), // Default password
            'role' => 'dokter',
            'spesialisasi' => $request->spesialisasi,
            'no_sip' => $request->no_sip,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('input-data.dokter')->with('success', 'Data dokter berhasil disimpan');
    }

    public function storeBeautician(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|string',
            'no_id' => 'required|string|max:50',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'alamat' => 'nullable|string',
            'tanggal_bergabung' => 'nullable|date',
        ]);

        // Generate unique email
        $baseEmail = $request->email ?? $request->no_id . '@beautician.com';
        $email = $baseEmail;
        $counter = 1;
        
        while (User::where('email', $email)->exists()) {
            $email = str_replace('@', $counter . '@', $baseEmail);
            $counter++;
        }

        // Create user with role 'beautician'
        User::create([
            'name' => $request->nama_lengkap,
            'email' => $email,
            'password' => bcrypt('password123'), // Default password
            'role' => 'beautician',
            'jabatan' => $request->jabatan,
            'no_id' => $request->no_id,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'tanggal_bergabung' => $request->tanggal_bergabung,
        ]);

        return redirect()->route('input-data.beautician')->with('success', 'Data beautician berhasil disimpan');
    }
}
