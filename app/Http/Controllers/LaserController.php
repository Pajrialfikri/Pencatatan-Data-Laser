<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LaserController extends Controller
{
    public function index()
    {
        return view('laser.index');
    }

    public function create()
    {
        return view('laser.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_laser' => 'required|string',
            'bagian' => 'required|string',
            'shoot_awal' => 'required|integer',
            'shoot_akhir' => 'required|integer',
        ]);

        // Simpan logika ke database nanti di sini

        return redirect()->route('laser.index')->with('success', 'Data berhasil disimpan');
    }
}
