@extends('layouts.app')

@section('title', 'Edit Data Laser')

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
            <a href="{{ route('laporan.jenis', 'IPL') }}" class="flex items-center space-x-3 text-gray-600 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50/60 text-sm transition-all duration-200">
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
          <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Edit Data Laser</h1>
          <div class="h-6 w-px bg-gray-300"></div>
          <p class="text-gray-500">Edit data laser shoot</p>
        </div>
        
        <div class="flex items-center space-x-6">
          <!-- Back Button -->
          <a href="{{ route('input-data.laser') }}" class="bg-gray-500 text-white px-6 py-3 rounded-xl hover:bg-gray-600 transition-all duration-200 shadow-lg flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span>Kembali</span>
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
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Edit <span class="text-blue-600">Data Laser</span> ✏️</h2>
        <p class="text-gray-600">Edit data laser shoot dengan informasi yang benar</p>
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

        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
          <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-red-800 font-medium">Terjadi kesalahan:</span>
          </div>
          <ul class="mt-2 text-red-700 text-sm">
                    @foreach($errors->all() as $error)
              <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

      <!-- Form -->
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
        <div class="p-6 border-b border-gray-200/50">
          <h3 class="text-lg font-semibold text-gray-800">Form Edit Data Laser</h3>
        </div>
        
        <form action="{{ route('laser.update', $laserShoot->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $laserShoot->tanggal) }}" 
                     class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pasien</label>
                    <select name="nama_pasien" class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" required>
                        <option value="">Pilih Pasien</option>
                        @foreach($pasien as $p)
                            <option value="{{ $p->name }}" {{ old('nama_pasien', $laserShoot->nama_pasien) == $p->name ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No RM</label>
                    <input type="text" name="no_rm" value="{{ old('no_rm', $laserShoot->no_rm) }}" 
                     class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" 
                     placeholder="Masukkan nomor RM" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Beautician</label>
                    <select name="nama_bc" class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" required>
                        <option value="">Pilih Beautician</option>
                        @foreach($beautician as $b)
                            <option value="{{ $b->name }}" {{ old('nama_bc', $laserShoot->nama_bc) == $b->name ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Dokter</label>
                    <select name="nama_dokter" class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" required>
                        <option value="">Pilih Dokter</option>
                        @foreach($dokter as $d)
                            <option value="{{ $d->name }}" {{ old('nama_dokter', $laserShoot->nama_dokter) == $d->name ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Laser</label>
              <select name="jenis_laser" id="jenis_laser" 
                      class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" required>
                        <option value="">Pilih Jenis Laser</option>
                        @foreach($jenisLaserOptions as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_laser', $laserShoot->jenis_laser) == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bagian</label>
              <select name="bagian" id="bagian" 
                      class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" required>
                        <option value="">Pilih Jenis Laser terlebih dahulu</option>
                        @foreach($bagianOptions as $bagian)
                            <option value="{{ $bagian }}" {{ old('bagian', $laserShoot->bagian) == $bagian ? 'selected' : '' }}>{{ $bagian }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Shoot Awal</label>
                    <input type="number" name="shoot_awal" value="{{ old('shoot_awal', $laserShoot->shoot_awal) }}" 
                     class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" 
                     placeholder="Masukkan shoot awal">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Shoot Akhir</label>
                    <input type="number" name="shoot_akhir" value="{{ old('shoot_akhir', $laserShoot->shoot_akhir) }}" 
                     class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" 
                     placeholder="Masukkan shoot akhir">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Shoot Terpakai</label>
                    <input type="number" name="shoot_terpakai" value="{{ old('shoot_terpakai', $laserShoot->shoot_terpakai) }}" 
                     class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-gray-50" 
                     placeholder="Akan dihitung otomatis" readonly>
                    <p class="text-xs text-gray-500 mt-1">Dihitung otomatis: Shoot Akhir - Shoot Awal</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                    <input type="text" name="keterangan" id="keterangan" value="{{ old('keterangan', $laserShoot->keterangan) }}" 
                     class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors bg-gray-50" readonly>
                    <p class="text-xs text-gray-500 mt-1">Akan diisi otomatis berdasarkan standar</p>
                </div>
            </div>

          <div class="flex justify-end space-x-3 pt-6">
            <a href="{{ route('input-data.laser') }}" 
               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200">
                    Batal
                </a>
                <button type="submit" 
                    class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg">
                    Update Data
                </button>
            </div>
        </form>
      </div>
    </main>
    </div>
</div>

<!-- Alpine.js for dropdown functionality -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
// JavaScript untuk menghitung shoot terpakai dan keterangan
document.addEventListener('DOMContentLoaded', function() {
    const shootAwalInput = document.querySelector('input[name="shoot_awal"]');
    const shootAkhirInput = document.querySelector('input[name="shoot_akhir"]');
    const shootTerpakaiInput = document.querySelector('input[name="shoot_terpakai"]');
    const keteranganInput = document.querySelector('input[name="keterangan"]');
    const jenisLaserSelect = document.querySelector('select[name="jenis_laser"]');
    const bagianSelect = document.querySelector('select[name="bagian"]');

    // Fungsi untuk menghitung shoot terpakai
    function hitungShootTerpakai() {
        const shootAwal = parseInt(shootAwalInput.value) || 0;
        const shootAkhir = parseInt(shootAkhirInput.value) || 0;
        
        if (shootAwal > 0 && shootAkhir > 0) {
            const terpakai = shootAkhir - shootAwal;
            shootTerpakaiInput.value = terpakai;
            hitungKeterangan(terpakai);
        }
    }

    // Fungsi untuk menghitung keterangan
    function hitungKeterangan(shootTerpakai) {
        // Logika sederhana untuk menentukan keterangan
        if (shootTerpakai < 100) {
            keteranganInput.value = 'KURANG';
        } else if (shootTerpakai >= 100 && shootTerpakai <= 200) {
            keteranganInput.value = 'STANDAR';
        } else {
            keteranganInput.value = 'LEBIH';
        }
    }

    // Event listeners
    if (shootAwalInput && shootAkhirInput) {
        shootAwalInput.addEventListener('input', hitungShootTerpakai);
        shootAkhirInput.addEventListener('input', hitungShootTerpakai);
    }

    if (shootTerpakaiInput) {
        shootTerpakaiInput.addEventListener('input', function() {
            const terpakai = parseInt(this.value) || 0;
            hitungKeterangan(terpakai);
        });
    }

    // Load bagian options berdasarkan jenis laser
    if (jenisLaserSelect) {
        jenisLaserSelect.addEventListener('change', function() {
            const jenisLaser = this.value;
            console.log('Jenis laser selected:', jenisLaser);
            
            if (jenisLaser) {
                bagianSelect.innerHTML = '<option value="">Loading...</option>';
                
                fetch(`/api/bagian-by-jenis-laser?jenis_laser=${encodeURIComponent(jenisLaser)}`)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Data received:', data);
                    bagianSelect.innerHTML = '<option value="">Pilih Bagian</option>';
                    
                    // Check if data is object with properties or array
                    if (data && typeof data === 'object') {
                        const bagianList = Array.isArray(data) ? data : Object.values(data);
                        
                        if (bagianList.length > 0) {
                            bagianList.forEach(bagian => {
                                bagianSelect.innerHTML += `<option value="${bagian}">${bagian}</option>`;
                            });
                        } else {
                            bagianSelect.innerHTML += '<option value="">Tidak ada bagian tersedia</option>';
                        }
                    } else {
                        bagianSelect.innerHTML += '<option value="">Tidak ada bagian tersedia</option>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching bagian:', error);
                    bagianSelect.innerHTML = '<option value="">Error loading bagian</option>';
                });
            } else {
                bagianSelect.innerHTML = '<option value="">Pilih Jenis Laser terlebih dahulu</option>';
            }
        });
    }

    // Form validation sebelum submit
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const shootTerpakaiValue = shootTerpakaiInput.value;
            
            // Jika shoot terpakai kosong, coba hitung ulang dari shoot awal/akhir
            if (!shootTerpakaiValue || shootTerpakaiValue === '0') {
                hitungShootTerpakai();
                
                // Jika masih kosong setelah dihitung ulang, set ke 0
                if (!shootTerpakaiInput.value) {
                    shootTerpakaiInput.value = '0';
                }
            }
        });
    }
});
</script>
@endsection
