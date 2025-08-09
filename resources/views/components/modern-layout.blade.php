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
            <a href="{{ route('input-data.laser') }}" class="flex items-center space-x-3 text-gray-600 hover:text-blue-600 p-2 rounded-lg hover:bg-blue-50/60 text-sm transition-all duration-200 {{ request()->routeIs('input-data.laser') ? 'bg-blue-50/60 text-blue-600' : '' }}">
              <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
              <span>Data Laser</span>
            </a>
            <a href="{{ route('input-data.pasien') }}" class="flex items-center space-x-3 text-gray-600 hover:text-green-600 p-2 rounded-lg hover:bg-green-50/60 text-sm transition-all duration-200 {{ request()->routeIs('input-data.pasien') ? 'bg-green-50/60 text-green-600' : '' }}">
              <div class="w-2 h-2 bg-green-500 rounded-full"></div>
              <span>Data Pasien</span>
            </a>
            <a href="{{ route('input-data.dokter') }}" class="flex items-center space-x-3 text-gray-600 hover:text-red-600 p-2 rounded-lg hover:bg-red-50/60 text-sm transition-all duration-200 {{ request()->routeIs('input-data.dokter') ? 'bg-red-50/60 text-red-600' : '' }}">
              <div class="w-2 h-2 bg-red-500 rounded-full"></div>
              <span>Data Dokter</span>
            </a>
            <a href="{{ route('input-data.beautician') }}" class="flex items-center space-x-3 text-gray-600 hover:text-yellow-600 p-2 rounded-lg hover:bg-yellow-50/60 text-sm transition-all duration-200 {{ request()->routeIs('input-data.beautician') ? 'bg-yellow-50/60 text-yellow-600' : '' }}">
              <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
              <span>Data Beautician</span>
            </a>
          </div>
        </div>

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
          <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">@yield('page-title', 'Dashboard')</h1>
          <div class="h-6 w-px bg-gray-300"></div>
          <p class="text-gray-500">@yield('page-description', 'Welcome to your laser management dashboard')</p>
        </div>
        
        <div class="flex items-center space-x-6">
          <!-- Search -->
          <div class="relative">
            <input type="text" placeholder="Search anything..." class="pl-12 pr-4 py-3 w-80 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white/50 backdrop-blur-sm">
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
      @yield('content')
    </main>
  </div>
</div> 