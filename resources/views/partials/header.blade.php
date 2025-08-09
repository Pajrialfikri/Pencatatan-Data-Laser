<!-- Header -->
<header class="bg-white/80 backdrop-blur-xl border-b border-white/20 shadow-sm">
  <div class="flex justify-between items-center px-8 py-6">
    <div class="flex items-center space-x-6">
      <h1 class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
        @yield('page-title', 'Laser Management')
      </h1>
      <div class="h-6 w-px bg-gray-300"></div>
      <p class="text-gray-500">@yield('page-description', 'Manage your laser data efficiently')</p>
    </div>
    
    <div class="flex items-center space-x-6">
      @yield('header-actions')
      
      <!-- Search -->
      <div class="relative">
        <input type="text" placeholder="Search..." class="pl-12 pr-4 py-3 w-80 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white/50 backdrop-blur-sm">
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
