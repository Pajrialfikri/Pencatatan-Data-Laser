@extends('layouts.app')

@section('title', 'Data Beautician')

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

        <a href="{{ route('input-data.laser') }}" class="flex items-center space-x-4 text-gray-700 hover:text-purple-600 p-3 rounded-xl hover:bg-purple-50/80 transition-all duration-200 group">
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
          <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">Data Beautician</h1>
          <div class="h-6 w-px bg-gray-300"></div>
          <p class="text-gray-500">Kelola data beautician laser treatment</p>
        </div>
        
        <div class="flex items-center space-x-6">
          <!-- Search -->
          <div class="relative">
            <input type="text" placeholder="Search beautician..." class="pl-12 pr-4 py-3 w-80 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white/50 backdrop-blur-sm">
            <svg class="absolute left-4 top-3.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </div>
          
          <!-- Add Button -->
          <button onclick="openModal()" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <span>Tambah Beautician</span>
          </button>
          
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
        <h2 class="text-2xl font-bold text-gray-800 mb-2">Data <span class="text-blue-600">Beautician</span> 💄</h2>
        <p class="text-gray-600">Kelola data beautician yang melakukan laser treatment - Total {{ $beautician->count() }} beautician</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600">Total Beautician</p>
              <p class="text-2xl font-bold text-gray-900">{{ $beautician->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
          </div>
        </div>

        <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-sm font-medium text-gray-600">Beautician Aktif</p>
              <p class="text-2xl font-bold text-gray-900">{{ $beautician->where('created_at', '>=', now()->subMonths(3))->count() }}</p>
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
              <p class="text-2xl font-bold text-gray-900">{{ $beautician->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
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
              <p class="text-sm font-medium text-gray-600">Spesialisasi</p>
              <p class="text-2xl font-bold text-gray-900">{{ $beautician->pluck('spesialisasi')->unique()->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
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
            <h3 class="text-lg font-semibold text-gray-800">Daftar Beautician</h3>
            <div class="flex items-center space-x-4">
              <button onclick="openModal()" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-2 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Tambah Beautician</span>
              </button>
            </div>
          </div>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left">
            <thead class="bg-gray-50/80">
              <tr>
                <th class="px-6 py-4 font-medium text-gray-700">Nama Lengkap</th>
                <th class="px-6 py-4 font-medium text-gray-700">Spesialisasi</th>
                <th class="px-6 py-4 font-medium text-gray-700">No. SIP</th>
                <th class="px-6 py-4 font-medium text-gray-700">Alamat</th>
                <th class="px-6 py-4 font-medium text-gray-700">No. Telepon</th>
                <th class="px-6 py-4 font-medium text-gray-700">Tanggal Daftar</th>
                <th class="px-6 py-4 font-medium text-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200/50">
              @forelse($beautician as $beauticianItem)
              <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-4 text-gray-900 font-medium">{{ $beauticianItem->name }}</td>
                <td class="px-6 py-4">
                  <span class="px-3 py-1 text-xs font-medium bg-pink-100 text-pink-800 rounded-full">{{ $beauticianItem->spesialisasi ?? 'Umum' }}</span>
                </td>
                <td class="px-6 py-4 text-gray-900">{{ $beauticianItem->no_sip ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-900">{{ $beauticianItem->alamat ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-900">{{ $beauticianItem->no_telepon ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-900">{{ $beauticianItem->created_at ? \Carbon\Carbon::parse($beauticianItem->created_at)->format('d/m/Y') : '-' }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-2">
                    <button class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                      </svg>
                    </button>
                    <button class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                  <div class="flex flex-col items-center space-y-2">
                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <p class="text-lg font-medium">Tidak ada data</p>
                    <p class="text-sm">Belum ada data beautician yang tersimpan</p>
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

<!-- Modal Tambah Beautician -->
<div id="addBeauticianModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
  <div class="flex items-center justify-center min-h-screen p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
      <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
          <h3 class="text-lg font-semibold text-gray-900">Tambah Beautician Baru</h3>
          <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>
      </div>
      
      <form action="{{ route('beautician.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Daftar</label>
          <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                 class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
          <input type="text" name="nama_lengkap" required
                 class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                 placeholder="Masukkan nama lengkap">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Spesialisasi</label>
          <select name="spesialisasi" required
                  class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors">
            <option value="">Pilih Spesialisasi</option>
            <option value="Laser Treatment">Laser Treatment</option>
            <option value="Facial">Facial</option>
            <option value="Body Treatment">Body Treatment</option>
            <option value="Umum">Umum</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">No. SIP</label>
          <input type="text" name="no_sip" required
                 class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                 placeholder="Nomor SIP">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
          <textarea name="alamat" rows="3"
                    class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                    placeholder="Masukkan alamat lengkap"></textarea>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
          <input type="text" name="no_telepon"
                 class="w-full border border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                 placeholder="Masukkan nomor telepon">
        </div>
        <div class="flex justify-end space-x-3 pt-4">
          <button type="button" onclick="closeModal()" 
                  class="px-4 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200">
            Batal
          </button>
          <button type="submit" 
                  class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-2 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-200 shadow-lg">
            Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Alpine.js for dropdown functionality -->
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
function openModal() {
    document.getElementById('addBeauticianModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('addBeauticianModal').classList.add('hidden');
}
</script>
@endsection 