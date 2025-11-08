@extends('layouts.app')
@section('title','Dashboard - BloodFinder')
@section('content')

<style>
@keyframes fade-in-up {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes scale-in {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}
</style>

<div style="background: #F2F2F7; min-height: calc(100vh - 5rem);" class="py-6 sm:py-8">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  
    <!-- Profile Header Card -->
    <div class="ios-card mb-5 sm:mb-6 overflow-hidden" style="animation: fade-in-up 0.5s ease-out; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);">
      <div class="p-6 sm:p-8 relative overflow-hidden" style="background: linear-gradient(135deg, #FF3B30 0%, #FF2D55 50%, #FF6B6B 100%);">
        <!-- Decorative elements -->
        <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-10" style="background: white; transform: translate(30%, -30%);"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 rounded-full opacity-10" style="background: white; transform: translate(-30%, 30%);"></div>
        
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 relative z-10">
          <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl flex items-center justify-center text-white text-3xl sm:text-4xl font-black shrink-0" style="background: rgba(255,255,255,0.25); backdrop-filter: blur(10px); border: 3px solid rgba(255,255,255,0.4); box-shadow: 0 8px 24px rgba(0,0,0,0.15);">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
          <div class="flex-1 text-white text-center sm:text-left">
            <h1 class="text-3xl sm:text-4xl font-black mb-2" style="letter-spacing: -0.03em;">{{ auth()->user()->name }}</h1>
            <div class="flex flex-col sm:flex-row items-center justify-center sm:justify-start gap-2 sm:gap-4 text-base opacity-95 font-medium">
              <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg" style="background: rgba(255,255,255,0.2);">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                </svg>
                {{ auth()->user()->blood_group }}
              </span>
              <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg" style="background: rgba(255,255,255,0.2);">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                {{ auth()->user()->city ?? 'No location' }}
              </span>
            </div>
          </div>
          <div class="text-white text-center sm:text-right mt-2 sm:mt-0">
            <div class="text-xs opacity-80 mb-1 font-medium">Member since</div>
            <div class="text-xl sm:text-2xl font-black" style="letter-spacing: -0.02em;">{{ auth()->user()->created_at->format('M Y') }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5 sm:mb-6">
      <!-- Blood Type -->
      <div class="ios-card p-5 sm:p-6 text-center hover:scale-105 transition-transform" style="animation: scale-in 0.6s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl mx-auto mb-3 flex items-center justify-center" style="background: linear-gradient(135deg, #FF3B30 0%, #FF2D55 50%, #FF6B6B 100%); box-shadow: 0 8px 24px rgba(255, 59, 48, 0.25);">
          <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
          </svg>
        </div>
        <div class="text-3xl sm:text-4xl font-black mb-1" style="color: #1C1C1E; letter-spacing: -0.04em;">{{ auth()->user()->blood_group }}</div>
        <div class="text-xs font-bold" style="color: #8E8E93;">Blood Type</div>
      </div>

      <!-- Location -->
      <div class="ios-card p-5 sm:p-6 text-center hover:scale-105 transition-transform" style="animation: scale-in 0.7s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl mx-auto mb-3 flex items-center justify-center" style="background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%); box-shadow: 0 8px 24px rgba(0, 122, 255, 0.25);">
          <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
        <div class="text-lg sm:text-xl font-black mb-1 truncate px-2" style="color: #1C1C1E; letter-spacing: -0.02em;">{{ auth()->user()->city ?? 'N/A' }}</div>
        <div class="text-xs font-bold" style="color: #8E8E93;">Location</div>
      </div>

      <!-- Last Donation -->
      <div class="ios-card p-5 sm:p-6 text-center hover:scale-105 transition-transform" style="animation: scale-in 0.8s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl mx-auto mb-3 flex items-center justify-center" style="background: linear-gradient(135deg, #34C759 0%, #30D158 100%); box-shadow: 0 8px 24px rgba(52, 199, 89, 0.25);">
          <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <div class="text-xs sm:text-sm font-black mb-1 px-2" style="color: #1C1C1E; letter-spacing: -0.01em;">
          {{ auth()->user()->last_donation_date ? auth()->user()->last_donation_date->format('M d, Y') : 'Never' }}
        </div>
        <div class="text-xs font-bold" style="color: #8E8E93;">Last Donation</div>
      </div>

      <!-- Lives Saved -->
      <div class="ios-card p-5 sm:p-6 text-center hover:scale-105 transition-transform" style="animation: scale-in 0.9s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl mx-auto mb-3 flex items-center justify-center" style="background: linear-gradient(135deg, #FF9500 0%, #FF6B00 100%); box-shadow: 0 8px 24px rgba(255, 149, 0, 0.25);">
          <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
        </div>
        <div class="text-3xl sm:text-4xl font-black mb-1" style="color: #1C1C1E; letter-spacing: -0.04em;">24</div>
        <div class="text-xs font-bold" style="color: #8E8E93;">Lives Saved</div>
      </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="mb-5 sm:mb-6">
      <h2 class="text-xl sm:text-2xl font-black mb-4 px-1" style="color: #1C1C1E; letter-spacing: -0.03em;">Quick Actions</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- My Profile -->
        <a href="{{ route('profile.show') }}" class="ios-card p-5 sm:p-6 group hover:scale-105 transition-all" style="animation: scale-in 1s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110 shrink-0" style="background: linear-gradient(135deg, #AF52DE 0%, #5856D6 100%); box-shadow: 0 8px 20px rgba(175, 82, 222, 0.3);">
              <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="font-black mb-1 text-base sm:text-lg truncate" style="color: #1C1C1E; letter-spacing: -0.02em;">My Profile</h3>
              <p class="text-xs sm:text-sm" style="color: #8E8E93;">Update info</p>
            </div>
            <svg class="w-6 h-6 transition-transform group-hover:translate-x-1 shrink-0 hidden sm:block" style="color: #C7C7CC;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </div>
        </a>

        <!-- Search Donors -->
        <a href="{{ route('search.index') }}" class="ios-card p-5 sm:p-6 group hover:scale-105 transition-all" style="animation: scale-in 1.1s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110 shrink-0" style="background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%); box-shadow: 0 8px 20px rgba(0, 122, 255, 0.3);">
              <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="font-black mb-1 text-base sm:text-lg truncate" style="color: #1C1C1E; letter-spacing: -0.02em;">Search Donors</h3>
              <p class="text-xs sm:text-sm" style="color: #8E8E93;">Find by blood</p>
            </div>
            <svg class="w-6 h-6 transition-transform group-hover:translate-x-1 shrink-0 hidden sm:block" style="color: #C7C7CC;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </div>
        </a>

        <!-- Eligible Donors -->
        <a href="{{ route('eligible.index') }}" class="ios-card p-5 sm:p-6 group hover:scale-105 transition-all" style="animation: scale-in 1.2s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110 shrink-0" style="background: linear-gradient(135deg, #34C759 0%, #30D158 100%); box-shadow: 0 8px 20px rgba(52, 199, 89, 0.3);">
              <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="font-black mb-1 text-base sm:text-lg truncate" style="color: #1C1C1E; letter-spacing: -0.02em;">Eligible Donors</h3>
              <p class="text-xs sm:text-sm" style="color: #8E8E93;">Ready to donate</p>
            </div>
            <svg class="w-6 h-6 transition-transform group-hover:translate-x-1 shrink-0 hidden sm:block" style="color: #C7C7CC;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </div>
        </a>

        <!-- Donation Requests -->
        <a href="{{ route('donation-requests.index') }}" class="ios-card p-5 sm:p-6 group hover:scale-105 transition-all" style="animation: scale-in 1.3s ease-out; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
          <div class="flex items-center gap-4">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110 shrink-0" style="background: linear-gradient(135deg, #FF3B30 0%, #FF2D55 50%, #FF6B6B 100%); box-shadow: 0 8px 20px rgba(255, 59, 48, 0.3);">
              <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <h3 class="font-black mb-1 text-base sm:text-lg truncate" style="color: #1C1C1E; letter-spacing: -0.02em;">Requests</h3>
              <p class="text-xs sm:text-sm" style="color: #8E8E93;">View all requests</p>
            </div>
            <svg class="w-6 h-6 transition-transform group-hover:translate-x-1 shrink-0 hidden sm:block" style="color: #C7C7CC;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
          </div>
        </a>
      </div>
    </div>

    <!-- Announcements Section -->
    @if($announcements->count() > 0)
    <div>
      <div class="flex items-center justify-between mb-4 px-1">
        <h2 class="text-xl sm:text-2xl font-black" style="color: #1C1C1E; letter-spacing: -0.03em;">Announcements</h2>
        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #FF9500 0%, #FF6B00 100%);">
          <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
            <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 12c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
          </svg>
        </div>
      </div>
      
      <div class="space-y-3 sm:space-y-4">
        @foreach($announcements as $announcement)
          <div class="ios-card p-5 sm:p-6 hover:scale-[1.02] transition-transform" style="animation: fade-in-up {{ 1.3 + $loop->index * 0.1 }}s ease-out; border-left: 4px solid #FF9500; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-xl flex items-center justify-center shrink-0" style="background: linear-gradient(135deg, #FF9500 0%, #FF6B00 100%); box-shadow: 0 6px 16px rgba(255, 149, 0, 0.25);">
                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 12c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <h3 class="font-black text-base sm:text-lg mb-2" style="color: #1C1C1E; letter-spacing: -0.02em;">{{ $announcement->title }}</h3>
                <p class="text-sm sm:text-base leading-relaxed mb-3" style="color: #3C3C43;">{{ Str::limit($announcement->content, 150) }}</p>
                <div class="flex items-center gap-2 text-xs font-bold" style="color: #8E8E93;">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                  </svg>
                  {{ $announcement->created_at->format('M d, Y') }}
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
    @endif

  </div>
</div>
@endsection
