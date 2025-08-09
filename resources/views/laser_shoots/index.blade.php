@extends('layouts.app')

@section('title', 'Data Laser Shoots')

@section('content')
<div class="flex h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
  <!-- Sidebar -->
  <div class="w-72 bg-white/80 backdrop-blur-xl border-r border-white/20 shadow-2xl sidebar-transition">
    <div class="p-8">
      <!-- Logo/Brand -->
      <div class="mb-8">
        <div class="flex items-center space-x-3">
          <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
          </div>
          <div>
            <h2 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">BENING'S</h2>
            <p class="text-xs text-gray-500">Laser Management System</p>
          </div>
        </div>
      </div>
      
      <!-- Menu Navigation -->
      <nav class="space-y-2">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 text-gray-700 hover:text-blue-600 p-3 rounded-xl hover:bg-blue-50/80 transition-all duration-200 group">
          <div class="w-10 h-10 bg-blue-100 group-hover:bg-blue-200 rounded-lg flex items-center justify-center transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
            </svg>
          </div>
          <span class="font-medium">Dashboard</span>
        </a>
        
        <a href="#" class="flex items-center space-x-4 text-gray-700 hover:text-green-600 p-3 rounded-xl hover:bg-green-50/80 transition-all duration-200 group">
          <div class="w-10 h-10 bg-green-100 group-hover:bg-green-200 rounded-lg flex items-center justify-center transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
          </div>
          <span class="font-medium">Export to XLSX</span>
        </a>

        <a href="{{ route('input-data.laser') }}" class="flex items-center space-x-4 text-gray-700 hover:text-purple-600 p-3 rounded-xl hover:bg-purple-50/80 transition-all duration-200 group bg-purple-50/80 text-purple-600">
          <div class="w-10 h-10 bg-purple-100 group-hover:bg-purple-200 rounded-lg flex items-center justify-center transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
          </div>
          <span class="font-medium">Input Data</span>
        </a>

        <!-- Laporan Per Jenis Laser -->
        <div class="pt-6 border-t border-gray-200/50">
          <h3 class="text-sm font-semibold text-gray-500 mb-4 uppercase tracking-wider">LAPORAN PER JENIS</h3>
          <div class="space-y-2">
            <a href="{{ route('laporan.jenis', 'IPL') }}" class="flex items-center space-x-3 text-blue-600 p-2 rounded-lg bg-blue-50/60 text-sm transition-all duration-200">
              <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
              <span>IPL</span>
            </a>
            <a href="{{ route('laporan.jenis', 'PICOSURE') }}" class="flex items-center space-x-3 text-gray-600 hover:text-green-600 p-2 rounded-lg hover:bg-green-50/60 text-sm transition-all duration-200">
              <div class="w-2 h-2 bg-green-500 rounded-full"></div>
              <span>PICOSURE</span>
            </a>
            <a href="{{ route('laporan.jenis', 'CO2') }}" class="flex items-center space-x-3 text-gray-600 hover:text-red-600 p-2 rounded-lg hover:bg-red-50/60 text-sm transition-all duration-200">
              <div class="w-2 h-2 bg-red-500 rounded-full"></div>
              <span>CO2</span>
            </a>
            <a href="{{ route('laporan.jenis', 'HIFU') }}" class="flex items-center space-x-3 text-gray-600 hover:text-yellow-600 p-2 rounded-lg hover:bg-yellow-50/60 text-sm transition-all duration-200">
              <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
              <span>HIFU</span>
            </a>
            <a href="{{ route('laporan.jenis', 'NDYAG') }}" class="flex items-center space-x-3 text-gray-600 hover:text-purple-600 p-2 rounded-lg hover:bg-purple-50/60 text-sm transition-all duration-200">
              <div class="w-2 h-2 bg-purple-500 rounded-full"></div>
              <span>NDYAG</span>
            </a>
          </div>
        </div>
      </nav>
    </div>
  </div>
  

  <!-- Main Content -->
  <div class="flex-1 flex flex-col overflow-hidden">
    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-xl border-b border-white/20 shadow-sm">
      <div class="flex justify-between items-center px-8 py-6">
        <div class="flex items-center space-x-6">
          <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Data Laser Shoots</h1>
          <div class="h-6 w-px bg-gray-300"></div>
          <p class="text-gray-500">Kelola semua data laser shoots</p>
        </div>
        
        <div class="flex items-center space-x-6">
          <!-- Search -->
          <div class="relative">
            <input type="text" placeholder="Search laser shoots..." class="pl-12 pr-4 py-3 w-80 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white/50 backdrop-blur-sm">
            <svg class="absolute left-4 top-3.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
          
          <!-- Add Button -->
          <a href="{{ route('laser.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span>Tambah Data</span>
          </a>
          
          <!-- Notifications -->
          <button class="relative p-2 text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM10.5 3.75a6 6 0 00-6 6v3.75l-.75.75h13.5l-.75-.75V9.75a6 6 0 00-6-6z"></path>
            </svg>
            <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
          </button>
          
          <!-- User Menu -->
          <div class="flex items-center space-x-3">
            <div class="text-right">
              <p class="text-sm font-medium text-gray-900">Admin User</p>
              <p class="text-xs text-gray-500">Administrator</p>
            </div>
            <button class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-medium">
              A
            </button>
          </div>
        </div>
      </div>
    </header>

    <!-- Content Area -->
    <main class="flex-1 p-8 overflow-y-auto">
      <!-- Welcome Section -->
      <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Data <span class="text-blue-600">Laser Shoots</span> 🎯</h2>
        <p class="text-gray-600">Kelola semua data laser shoots - Total {{ $laserShoots->count() }} data</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600">Total Data</p>
              <p class="text-2xl font-bold text-gray-900">{{ $laserShoots->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600">Total Shoot</p>
              <p class="text-2xl font-bold text-gray-900">{{ $laserShoots->sum('shoot_terpakai') }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600">Bulan Ini</p>
              <p class="text-2xl font-bold text-gray-900">{{ $laserShoots->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600">Rata-rata Shoot</p>
              <p class="text-2xl font-bold text-gray-900">{{ $laserShoots->count() > 0 ? round($laserShoots->avg('shoot_terpakai'), 1) : 0 }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
            </div>
          </div>
        </div>
      </div>

      @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl">
          <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <span class="text-green-800 font-medium">{{ session('success') }}</span>
          </div>
        </div>
      @endif

      <!-- Data Table -->
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
        <div class="p-6 border-b border-gray-200/50">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Laser Shoots</h3>
            <div class="flex items-center space-x-4">
              <a href="{{ route('laser.create') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Tambah Data</span>
              </a>
            </div>
          </div>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left">
            <thead class="bg-gray-50/80">
              <tr>
                <th class="px-6 py-4 font-medium text-gray-700">Tanggal</th>
                <th class="px-6 py-4 font-medium text-gray-700">Nama Pasien</th>
                <th class="px-6 py-4 font-medium text-gray-700">No RM</th>
                <th class="px-6 py-4 font-medium text-gray-700">Nama BC</th>
                <th class="px-6 py-4 font-medium text-gray-700">Dokter</th>
                <th class="px-6 py-4 font-medium text-gray-700">Jenis Laser</th>
                <th class="px-6 py-4 font-medium text-gray-700">Bagian</th>
                <th class="px-6 py-4 font-medium text-gray-700">Shoot Terpakai</th>
                <th class="px-6 py-4 font-medium text-gray-700">Keterangan</th>
                <th class="px-6 py-4 font-medium text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200/50">
              @forelse($laserShoots as $laserShoot)
              <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4 text-gray-900">{{ \Carbon\Carbon::parse($laserShoot->tanggal)->format('d/m/Y') }}</td>
                <td class="px-6 py-4 text-gray-900 font-medium">{{ $laserShoot->nama_pasien }}</td>
                <td class="px-6 py-4 text-gray-900">{{ $laserShoot->no_rm }}</td>
                <td class="px-6 py-4 text-gray-900">{{ $laserShoot->nama_bc }}</td>
                <td class="px-6 py-4 text-gray-900">{{ $laserShoot->nama_dokter }}</td>
                <td class="px-6 py-4">
                  <span class="px-3 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">{{ $laserShoot->jenis_laser }}</span>
                </td>
                <td class="px-6 py-4 text-gray-900">{{ $laserShoot->bagian }}</td>
                <td class="px-6 py-4">
                  <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">{{ $laserShoot->shoot_terpakai }}</span>
                </td>
                <td class="px-6 py-4">
                  @if($laserShoot->keterangan === 'STANDAR')
                    <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">{{ $laserShoot->keterangan }}</span>
                  @elseif($laserShoot->keterangan === 'KURANG')
                    <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">{{ $laserShoot->keterangan }}</span>
                  @elseif($laserShoot->keterangan === 'LEBIH')
                    <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">{{ $laserShoot->keterangan }}</span>
                  @else
                    <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">{{ $laserShoot->keterangan }}</span>
                  @endif
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-2">
                    <a href="{{ route('laser.edit', $laserShoot->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                      </svg>
                    </a>
                    <form action="{{ route('laser.destroy', $laserShoot->id) }}" method="POST" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" onclick="return confirm('Yakin ingin menghapus data ini?')">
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
                <td colspan="10" class="px-6 py-8 text-center text-gray-500">
                  <div class="flex flex-col items-center space-y-2">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <p class="text-lg font-medium">Tidak ada data</p>
                    <p class="text-sm">Belum ada data laser shoots yang tersimpan</p>
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Alpine.js for dropdown functionality -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection
