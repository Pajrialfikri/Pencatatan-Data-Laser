@extends('layouts.app')

@section('title', 'Input Data Laser')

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
          <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Input Data Laser</h1>
          <div class="h-6 w-px bg-gray-300"></div>
          <p class="text-gray-500">Tambah data laser shoot baru</p>
        </div>
        
        <div class="flex items-center space-x-6">
          <!-- Search -->
          <div class="relative">
            <input type="text" placeholder="Search data..." class="pl-12 pr-4 py-3 w-80 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white/50 backdrop-blur-sm">
            <svg class="absolute left-4 top-3.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
          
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
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Input Data Laser <span class="text-blue-600">Shoot</span> 🎯</h2>
        <p class="text-gray-600">Isi data laser shoot dengan lengkap dan akurat untuk tracking yang optimal.</p>
      </div>

      <!-- Form Input Data Laser -->
      <div class="max-w-4xl mx-auto">
      <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
        <div class="p-6 border-b border-gray-200/50">
            <h3 class="text-lg font-semibold text-gray-800">Form Input Data Laser</h3>
            <p class="text-gray-600 mt-1">Isi data laser shoot dengan lengkap dan akurat</p>
          </div>
          
          @if(session('success'))
            <div class="mx-6 mt-6 p-4 bg-green-50 border border-green-200 rounded-xl">
              <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span class="text-green-800 font-medium">{{ session('success') }}</span>
              </div>
            </div>
          @endif

          @if($errors->any())
            <div class="mx-6 mt-6 p-4 bg-red-50 border border-red-200 rounded-xl">
              <div class="flex items-center space-x-2 mb-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-red-800 font-medium">Terjadi kesalahan:</span>
              </div>
              <ul class="text-red-700 text-sm space-y-1">
                @foreach($errors->all() as $error)
                  <li>• {{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          
          <form action="{{ route('laser.store') }}" method="POST" class="p-6 space-y-6" id="laserForm">
            @csrf
            
            <!-- Row 1: Tanggal dan Nama Pasien -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('tanggal') border-red-500 @enderror">
                @error('tanggal')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="nama_pasien" class="block text-sm font-medium text-gray-700 mb-2">Nama Pasien <span class="text-red-500">*</span></label>
                <input type="text" name="nama_pasien" id="nama_pasien" value="{{ old('nama_pasien') }}" required
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('nama_pasien') border-red-500 @enderror"
                       placeholder="Masukkan nama pasien">
                @error('nama_pasien')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- Row 2: No RM dan Nama BC -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="no_rm" class="block text-sm font-medium text-gray-700 mb-2">No. RM <span class="text-red-500">*</span></label>
                <input type="text" name="no_rm" id="no_rm" value="{{ old('no_rm') }}" required
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('no_rm') border-red-500 @enderror"
                       placeholder="Nomor Rekam Medis">
                @error('no_rm')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="nama_bc" class="block text-sm font-medium text-gray-700 mb-2">Nama BC <span class="text-red-500">*</span></label>
                <input type="text" name="nama_bc" id="nama_bc" value="{{ old('nama_bc') }}" required
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('nama_bc') border-red-500 @enderror"
                       placeholder="Nama Beautician">
                @error('nama_bc')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- Row 3: Nama Dokter dan Jenis Laser -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="nama_dokter" class="block text-sm font-medium text-gray-700 mb-2">Nama Dokter <span class="text-red-500">*</span></label>
                <input type="text" name="nama_dokter" id="nama_dokter" value="{{ old('nama_dokter') }}" required
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('nama_dokter') border-red-500 @enderror"
                       placeholder="Nama Dokter">
                @error('nama_dokter')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="jenis_laser" class="block text-sm font-medium text-gray-700 mb-2">Jenis Laser <span class="text-red-500">*</span></label>
                <select name="jenis_laser" id="jenis_laser" required
                        class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('jenis_laser') border-red-500 @enderror">
                  <option value="">Pilih Jenis Laser</option>
                  <option value="IPL" {{ old('jenis_laser') == 'IPL' ? 'selected' : '' }}>IPL</option>
                  <option value="PICOSURE" {{ old('jenis_laser') == 'PICOSURE' ? 'selected' : '' }}>PICOSURE</option>
                  <option value="PROYELLOW" {{ old('jenis_laser') == 'PROYELLOW' ? 'selected' : '' }}>PROYELLOW</option>
                  <option value="NDYAG" {{ old('jenis_laser') == 'NDYAG' ? 'selected' : '' }}>NDYAG</option>
                  <option value="CO2" {{ old('jenis_laser') == 'CO2' ? 'selected' : '' }}>CO2</option>
                  <option value="HIFU" {{ old('jenis_laser') == 'HIFU' ? 'selected' : '' }}>HIFU</option>
                </select>
                @error('jenis_laser')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- Row 4: Bagian dan Shoot Awal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="bagian" class="block text-sm font-medium text-gray-700 mb-2">Bagian <span class="text-red-500">*</span></label>
                <select name="bagian" id="bagian" required
                        class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('bagian') border-red-500 @enderror">
                  <option value="">Pilih Bagian</option>
                  <option value="Wajah" {{ old('bagian') == 'Wajah' ? 'selected' : '' }}>Wajah</option>
                  <option value="Betis" {{ old('bagian') == 'Betis' ? 'selected' : '' }}>Betis</option>
                  <option value="Tangan" {{ old('bagian') == 'Tangan' ? 'selected' : '' }}>Tangan</option>
                  <option value="Leher" {{ old('bagian') == 'Leher' ? 'selected' : '' }}>Leher</option>
                </select>
                @error('bagian')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="shoot_awal" class="block text-sm font-medium text-gray-700 mb-2">Shoot Awal</label>
                <input type="number" name="shoot_awal" id="shoot_awal" value="{{ old('shoot_awal') }}" min="0"
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('shoot_awal') border-red-500 @enderror"
                       placeholder="Shoot awal">
                @error('shoot_awal')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- Row 5: Shoot Akhir dan Shoot Terpakai -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="shoot_akhir" class="block text-sm font-medium text-gray-700 mb-2">Shoot Akhir</label>
                <input type="number" name="shoot_akhir" id="shoot_akhir" value="{{ old('shoot_akhir') }}" min="0"
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('shoot_akhir') border-red-500 @enderror"
                       placeholder="Shoot akhir">
                @error('shoot_akhir')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="shoot_terpakai" class="block text-sm font-medium text-gray-700 mb-2">Shoot Terpakai <span class="text-red-500">*</span></label>
                <input type="number" name="shoot_terpakai" id="shoot_terpakai" value="{{ old('shoot_terpakai') }}" required min="1"
                       class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('shoot_terpakai') border-red-500 @enderror"
                       placeholder="Jumlah shoot yang terpakai">
                @error('shoot_terpakai')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- Row 6: Keterangan dan Penjelasan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan" value="{{ old('keterangan') }}" readonly
                       class="w-full border border-gray-300 rounded-xl p-3 bg-gray-50 transition-colors @error('keterangan') border-red-500 @enderror"
                       placeholder="Keterangan akan diisi otomatis">
                @error('keterangan')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
              </div>
              
              <div>
                <label for="penjelasan" class="block text-sm font-medium text-gray-700 mb-2">Penjelasan</label>
                <textarea name="penjelasan" id="penjelasan" rows="3"
                          class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors @error('penjelasan') border-red-500 @enderror"
                          placeholder="Penjelasan tambahan (opsional)">{{ old('penjelasan') }}</textarea>
                @error('penjelasan')
                  <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
          </div>
        </div>
        
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200/50">
              <a href="{{ route('dashboard') }}" 
                 class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200 font-medium">
                Batal
              </a>
              <button type="submit" 
                      class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-8 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg font-medium flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                      </svg>
                <span>Simpan Data</span>
                    </button>
                  </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Alpine.js for dropdown functionality -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
// Auto-calculate shoot_terpakai when shoot_awal and shoot_akhir are filled
document.addEventListener('DOMContentLoaded', function() {
    const shootAwal = document.getElementById('shoot_awal');
    const shootAkhir = document.getElementById('shoot_akhir');
    const shootTerpakai = document.getElementById('shoot_terpakai');

    function calculateShootTerpakai() {
        if (shootAwal.value && shootAkhir.value) {
            const awal = parseInt(shootAwal.value);
            const akhir = parseInt(shootAkhir.value);
            if (akhir >= awal) {
                shootTerpakai.value = akhir - awal + 1;
            }
        }
    }

    shootAwal.addEventListener('input', calculateShootTerpakai);
    shootAkhir.addEventListener('input', calculateShootTerpakai);

    // Form validation
    const form = document.getElementById('laserForm');
    form.addEventListener('submit', function(e) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('border-red-500');
                isValid = false;
            } else {
                field.classList.remove('border-red-500');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua field yang wajib diisi');
        }
    });
});
</script>
@endsection
