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
      <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 text-gray-700 hover:text-blue-600 p-3 rounded-xl hover:bg-blue-50/80 transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-blue-50/80 text-blue-600' : '' }}">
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

      <!-- Input Data Dropdown -->
      <div x-data="{ open: {{ request()->routeIs('input-data.*') || request()->routeIs('laser.*') ? 'true' : 'false' }} }" class="relative">
        <button @click="open = !open" class="flex items-center justify-between w-full text-gray-700 hover:text-purple-600 p-3 rounded-xl hover:bg-purple-50/80 transition-all duration-200 group {{ request()->routeIs('input-data.*') || request()->routeIs('laser.*') ? 'bg-purple-50/80 text-purple-600' : '' }}">
          <div class="flex items-center space-x-4">
            <div class="w-10 h-10 bg-purple-100 group-hover:bg-purple-200 rounded-lg flex items-center justify-center transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
            </div>
            <span class="font-medium">Input Data</span>
          </div>
          <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>
        
        <div x-show="open" x-transition class="ml-14 mt-2 space-y-2">
          <a href="{{ route('input-data.laser') }}" class="flex items-center space-x-3 p-2 rounded-lg text-sm transition-all duration-200 {{ request()->routeIs('input-data.laser') || request()->routeIs('laser.*') ? 'text-blue-600 bg-blue-50/60' : 'text-gray-600 hover:text-blue-600 hover:bg-blue-50/60' }}">
            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
            <span>Data Laser</span>
          </a>
          <a href="{{ route('input-data.pasien') }}" class="flex items-center space-x-3 p-2 rounded-lg text-sm transition-all duration-200 {{ request()->routeIs('input-data.pasien') ? 'text-green-600 bg-green-50/60' : 'text-gray-600 hover:text-green-600 hover:bg-green-50/60' }}">
            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
            <span>Data Pasien</span>
          </a>
          <a href="{{ route('input-data.dokter') }}" class="flex items-center space-x-3 p-2 rounded-lg text-sm transition-all duration-200 {{ request()->routeIs('input-data.dokter') ? 'text-red-600 bg-red-50/60' : 'text-gray-600 hover:text-red-600 hover:bg-red-50/60' }}">
            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
            <span>Data Dokter</span>
          </a>
          <a href="{{ route('input-data.beautician') }}" class="flex items-center space-x-3 p-2 rounded-lg text-sm transition-all duration-200 {{ request()->routeIs('input-data.beautician') ? 'text-yellow-600 bg-yellow-50/60' : 'text-gray-600 hover:text-yellow-600 hover:bg-yellow-50/60' }}">
            <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
            <span>Data Beautician</span>
          </a>
        </div>
      </div>

      <!-- Laporan Per Jenis Laser -->
      <div class="pt-6 border-t border-gray-200/50">
        <h3 class="text-sm font-semibold text-gray-500 mb-4 uppercase tracking-wider">LAPORAN PER JENIS</h3>
        <div class="space-y-2">
          @php
            $jenisLaserList = \App\Services\LaserShootService::getJenisLaserOptions();
            $colors = ['blue', 'green', 'red', 'yellow', 'purple', 'indigo', 'pink', 'orange', 'teal', 'cyan', 'gray'];
          @endphp
          
          @foreach($jenisLaserList as $jenis)
            @php($colorIndex = $loop->index % count($colors))
            @php($color = $colors[$colorIndex])
            <a href="{{ route('laporan.jenis', $jenis) }}" class="flex items-center space-x-3 p-2 rounded-lg text-sm transition-all duration-200 {{ request()->route('jenisLaser') === $jenis ? 'text-'.$color.'-600 bg-'.$color.'-50/60' : 'text-gray-600 hover:text-'.$color.'-600 hover:bg-'.$color.'-50/60' }}">
              <div class="w-2 h-2 bg-{{ $color }}-500 rounded-full"></div>
              <span>{{ $jenis }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </nav>
  </div>
</div>
