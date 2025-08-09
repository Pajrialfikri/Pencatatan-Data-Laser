@extends('layouts.app-with-sidebar')

@section('title', 'Dashboard - BENING\'S Laser Management')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your laser management system')

@section('content')
<!-- Welcome Section -->
<div class="mb-8">
  <h2 class="text-2xl font-bold text-gray-800 mb-2">Welcome back, <span class="text-blue-600">Admin</span> 👋</h2>
  <p class="text-gray-600">Here's what's happening with your laser system today.</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
  <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">Total Sessions</p>
        <p class="text-2xl font-bold text-gray-900">{{ $laserShoots->count() }}</p>
      </div>
      <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
        </svg>
      </div>
    </div>
    <div class="mt-4 flex items-center text-sm">
      <span class="text-green-600 font-medium">+12.5%</span>
      <span class="text-gray-500 ml-2">from last month</span>
    </div>
  </div>

  <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">Active Users</p>
        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
      </div>
      <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
        </svg>
      </div>
    </div>
    <div class="mt-4 flex items-center text-sm">
      <span class="text-green-600 font-medium">+8.3%</span>
      <span class="text-gray-500 ml-2">from last month</span>
    </div>
  </div>

  <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">This Month</p>
        <p class="text-2xl font-bold text-gray-900">{{ $laserShoots->where('created_at', '>=', now()->startOfMonth())->count() }}</p>
      </div>
      <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
      </div>
    </div>
    <div class="mt-4 flex items-center text-sm">
      <span class="text-green-600 font-medium">+15.2%</span>
      <span class="text-gray-500 ml-2">from last month</span>
    </div>
  </div>

  <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6 shadow-lg card-hover border border-white/20">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-sm font-medium text-gray-600">Avg. Efficiency</p>
        <p class="text-2xl font-bold text-gray-900">94.5%</p>
      </div>
      <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
        </svg>
      </div>
    </div>
    <div class="mt-4 flex items-center text-sm">
      <span class="text-green-600 font-medium">+2.1%</span>
      <span class="text-gray-500 ml-2">from last month</span>
    </div>
  </div>
</div>

<!-- Recent Activity & Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
  <!-- Recent Sessions -->
  <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
    <div class="p-6 border-b border-gray-200/50">
      <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-800">Recent Sessions</h3>
        <a href="{{ route('input-data.laser') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View All</a>
      </div>
    </div>
    <div class="p-6">
      @if($laserShoots->count() > 0)
        <div class="space-y-4">
          @foreach($laserShoots->take(5) as $shoot)
            <div class="flex items-center justify-between p-4 bg-gray-50/50 rounded-xl">
              <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                  <span class="text-blue-600 font-medium text-sm">{{ substr($shoot->jenis_laser ?? 'N/A', 0, 2) }}</span>
                </div>
                <div>
                  <p class="font-medium text-gray-900">{{ $shoot->nama_pasien }}</p>
                  <p class="text-sm text-gray-500">{{ $shoot->jenis_laser ?? 'N/A' }} - {{ $shoot->bagian ?? 'N/A' }}</p>
                </div>
              </div>
              <div class="text-right">
                <p class="text-sm font-medium text-gray-900">{{ $shoot->shoot_terpakai ?? 0 }} shots</p>
                <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($shoot->tanggal)->format('M d, Y') }}</p>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-center py-8">
          <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
          </svg>
          <p class="text-gray-500">No recent sessions</p>
          <a href="{{ route('input-data.laser') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">Add your first session</a>
        </div>
      @endif
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-white/20 overflow-hidden">
    <div class="p-6 border-b border-gray-200/50">
      <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
    </div>
    <div class="p-6">
      <div class="grid grid-cols-2 gap-4">
        <a href="{{ route('laser.create') }}" class="flex flex-col items-center justify-center p-6 bg-blue-50/50 rounded-xl hover:bg-blue-100/50 transition-colors group">
          <div class="w-12 h-12 bg-blue-100 group-hover:bg-blue-200 rounded-xl flex items-center justify-center mb-3 transition-colors">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-800">New Session</span>
        </a>

        <a href="{{ route('input-data.pasien') }}" class="flex flex-col items-center justify-center p-6 bg-green-50/50 rounded-xl hover:bg-green-100/50 transition-colors group">
          <div class="w-12 h-12 bg-green-100 group-hover:bg-green-200 rounded-xl flex items-center justify-center mb-3 transition-colors">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-800">Add Patient</span>
        </a>

        <a href="{{ route('input-data.dokter') }}" class="flex flex-col items-center justify-center p-6 bg-red-50/50 rounded-xl hover:bg-red-100/50 transition-colors group">
          <div class="w-12 h-12 bg-red-100 group-hover:bg-red-200 rounded-xl flex items-center justify-center mb-3 transition-colors">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-800">Add Doctor</span>
        </a>

        <a href="{{ route('input-data.beautician') }}" class="flex flex-col items-center justify-center p-6 bg-yellow-50/50 rounded-xl hover:bg-yellow-100/50 transition-colors group">
          <div class="w-12 h-12 bg-yellow-100 group-hover:bg-yellow-200 rounded-xl flex items-center justify-center mb-3 transition-colors">
            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.5a2.5 2.5 0 110 5H9m4.5-1.206a11.955 11.955 0 01-2.5 2.829 11.955 11.955 0 01-2.5-2.829m0 0a11.996 11.996 0 01-2.5-5.657m0 0a12 12 0 012.5-5.657 11.996 11.996 0 012.5 5.657"></path>
            </svg>
          </div>
          <span class="text-sm font-medium text-gray-800">Add Beautician</span>
        </a>
      </div>
    </div>
  </div>
</div>
@endsection