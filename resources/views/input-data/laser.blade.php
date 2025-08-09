@extends('layouts.app-with-sidebar')

@section('title', 'Data Laser - BENING\'S Laser Management')
@section('page-title', 'Data Laser')
@section('page-description', 'Manage laser data and information')

@section('header-actions')
<!-- Add Button -->
<a href="{{ route('laser.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg flex items-center space-x-2">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
  </svg>
  <span>Tambah Data Laser</span>
</a>
@endsection

@section('content')
@php($laserShoots = $laserShoots ?? collect())

<!-- Tab Navigasi Jenis Laser -->
<div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg p-6 border border-white/20 mb-6">
  <nav class="flex flex-wrap gap-2">
    @php($jenisLaserList = \App\Services\LaserShootService::getJenisLaserOptions())
    @foreach($jenisLaserList as $jenis)
      <a href="{{ route('laporan.jenis', $jenis) }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl border border-gray-200 transition-colors">{{ $jenis }}</a>
    @endforeach
  </nav>
</div>

<!-- Data Table -->
<div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-gray-50/80">
        <tr>
          <th class="px-6 py-4 font-medium text-gray-700">NO</th>
          <th class="px-6 py-4 font-medium text-gray-700">TANGGAL</th>
          <th class="px-6 py-4 font-medium text-gray-700">NAMA PASIEN</th>
          <th class="px-6 py-4 font-medium text-gray-700">NO RM</th>
          <th class="px-6 py-4 font-medium text-gray-700">NAMA BC/NURSE</th>
          <th class="px-6 py-4 font-medium text-gray-700">NAMA DOKTER</th>
          <th class="px-6 py-4 font-medium text-gray-700">JENIS LASER</th>
          <th class="px-6 py-4 font-medium text-gray-700">BAGIAN</th>
          <th class="px-6 py-4 font-medium text-gray-700">SHOOT AWAL</th>
          <th class="px-6 py-4 font-medium text-gray-700">SHOOT AKHIR</th>
          <th class="px-6 py-4 font-medium text-gray-700">SHOOT TERPAKAI</th>
          <th class="px-6 py-4 font-medium text-gray-700">KETERANGAN</th>
          <th class="px-6 py-4 font-medium text-gray-700">PENJELASAN</th>
          <th class="px-6 py-4 font-medium text-gray-700">ACTIONS</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200/50">
        @php($__laserCollection = isset($laserShoots) ? $laserShoots : collect())
        @forelse($__laserCollection as $index => $shoot)
          <tr class="hover:bg-gray-50/50 transition-colors">
            <td class="px-6 py-4 text-gray-900">{{ $index + 1 }}</td>
            <td class="px-6 py-4 text-gray-900">{{ \Carbon\Carbon::parse($shoot->tanggal)->format('d/m/Y') }}</td>
            <td class="px-6 py-4 text-gray-900">{{ $shoot->nama_pasien }}</td>
            <td class="px-6 py-4 text-gray-900">{{ $shoot->no_rm }}</td>
            <td class="px-6 py-4 text-gray-900">{{ $shoot->nama_bc }}</td>
            <td class="px-6 py-4 text-gray-900">{{ $shoot->nama_dokter }}</td>
            <td class="px-6 py-4">
              <span class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">{{ $shoot->jenis_laser ?? '-' }}</span>
            </td>
            <td class="px-6 py-4 text-gray-900">{{ $shoot->bagian }}</td>
            <td class="px-6 py-4 text-gray-900 text-center">{{ $shoot->shoot_awal ?? '-' }}</td>
            <td class="px-6 py-4 text-gray-900 text-center">{{ $shoot->shoot_akhir ?? '-' }}</td>
            <td class="px-6 py-4 text-gray-900 text-center font-semibold">{{ $shoot->shoot_terpakai }}</td>
            <td class="px-6 py-4 text-gray-900">{{ $shoot->keterangan ?? '-' }}</td>
            <td class="px-6 py-4 text-gray-900">{{ $shoot->penjelasan ?? '-' }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center space-x-2">
                <a href="{{ route('laser.edit', $shoot->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                </a>
                <form action="{{ route('laser.destroy', $shoot->id) }}" method="POST" class="inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="14" class="px-6 py-8 text-center text-gray-500">
              <div class="flex flex-col items-center">
                <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-lg font-medium">Tidak ada data</p>
                <p class="text-sm">Belum ada data laser yang dimasukkan</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection