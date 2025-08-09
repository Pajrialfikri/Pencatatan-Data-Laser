<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaserShoot;
use App\Services\LaserShootService;

class LaserShootController extends Controller
{
    public function index()
    {
        $laserShoots = LaserShoot::latest()->paginate(10);
        return view('laser_shoots.index', compact('laserShoots'));
    }

    public function create()
    {
        $jenisLaserOptions = LaserShootService::getJenisLaserOptions();
        $pasien = \App\Models\User::where('role', 'pasien')->get();
        $dokter = \App\Models\User::where('role', 'dokter')->get();
        $beautician = \App\Models\User::where('role', 'beautician')->get();
        
        return view('laser_shoots.create', compact('jenisLaserOptions', 'pasien', 'dokter', 'beautician'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama_pasien' => 'required|string',
            'no_rm' => 'required|string',
            'nama_bc' => 'required|string',
            'nama_dokter' => 'required|string',
            'jenis_laser' => 'required|string',
            'bagian' => 'required|string',
            'shoot_awal' => 'nullable|integer',
            'shoot_akhir' => 'nullable|integer',
            'shoot_terpakai' => 'nullable|integer',
            'keterangan' => 'nullable|string',
            'penjelasan' => 'nullable|string',
        ]);

        // Hitung keterangan otomatis
        $keterangan = LaserShootService::getKeterangan(
            $request->jenis_laser,
            $request->bagian,
            $request->shoot_terpakai
        );

        // Buat data dengan keterangan otomatis
        $data = $request->all();
        $data['keterangan'] = $keterangan;

        LaserShoot::create($data);

        return redirect()->route('input-data.index')->with('success', 'Data laser berhasil disimpan');
    }

    public function edit($id)
    {
        $laserShoot = LaserShoot::findOrFail($id);
        $jenisLaserOptions = LaserShootService::getJenisLaserOptions();
        $bagianOptions = LaserShootService::getBagianOptions($laserShoot->jenis_laser);
        $pasien = \App\Models\User::where('role', 'pasien')->get();
        $dokter = \App\Models\User::where('role', 'dokter')->get();
        $beautician = \App\Models\User::where('role', 'beautician')->get();
        
        return view('laser_shoots.edit', compact('laserShoot', 'jenisLaserOptions', 'bagianOptions', 'pasien', 'dokter', 'beautician'));
    }

    public function update(Request $request, $id)
    {
        $laserShoot = LaserShoot::findOrFail($id);
        
        $request->validate([
            'tanggal' => 'required|date',
            'nama_pasien' => 'required|string',
            'no_rm' => 'required|string',
            'nama_bc' => 'required|string',
            'nama_dokter' => 'required|string',
            'jenis_laser' => 'required|string',
            'bagian' => 'required|string',
            'shoot_awal' => 'nullable|integer',
            'shoot_akhir' => 'nullable|integer',
            'shoot_terpakai' => 'nullable|integer',
            'keterangan' => 'nullable|string',
            'penjelasan' => 'nullable|string',
        ]);

        // Hitung keterangan otomatis
        $keterangan = LaserShootService::getKeterangan(
            $request->jenis_laser,
            $request->bagian,
            $request->shoot_terpakai
        );

        // Update data dengan keterangan otomatis
        $data = $request->all();
        $data['keterangan'] = $keterangan;

        $laserShoot->update($data);

        return redirect()->route('input-data.index')->with('success', 'Data laser berhasil diperbarui');
    }

    public function destroy($id)
    {
        $laserShoot = LaserShoot::findOrFail($id);
        $laserShoot->delete();

        return redirect()->route('input-data.index')->with('success', 'Data laser berhasil dihapus');
    }

    // API endpoint untuk mendapatkan bagian berdasarkan jenis laser
    public function getBagianByJenisLaser(Request $request)
    {
        $jenisLaser = $request->jenis_laser;
        
        // Add debugging
        \Log::info('API call received', ['jenis_laser' => $jenisLaser]);
        
        $bagianOptions = LaserShootService::getBagianOptions($jenisLaser);
        
        \Log::info('Bagian options returned', ['options' => $bagianOptions]);
        
        return response()->json($bagianOptions);
    }

    // API endpoint untuk mendapatkan info standar
    public function getStandardInfo(Request $request)
    {
        $jenisLaser = $request->jenis_laser;
        $bagian = $request->bagian;
        
        // Add debugging
        \Log::info('Standard info API call received', ['jenis_laser' => $jenisLaser, 'bagian' => $bagian]);
        
        $standard = LaserShootService::getStandardInfo($jenisLaser, $bagian);
        
        \Log::info('Standard info returned', ['standard' => $standard]);
        
        return response()->json(['standard' => $standard]);
    }
}
