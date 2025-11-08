@extends('layouts.app')
@section('title', $user->name . ' - Donor Profile')
@section('content')
<div class="max-w-5xl mx-auto">
  <!-- Hero Section -->
  <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl shadow-xl p-8 mb-8 text-white">
    <div class="flex flex-col md:flex-row items-center gap-8">
      <div class="w-32 h-32 bg-white rounded-full flex items-center justify-center text-red-600 font-bold text-5xl flex-shrink-0 shadow-lg">
        {{ $user->blood_group }}
      </div>
      <div class="flex-1 text-center md:text-left">
        <h1 class="text-4xl font-bold mb-2">{{ $user->name }}</h1>
        <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 text-red-100">
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
            <span>{{ $user->city ?? 'Location not set' }}</span>
          </div>
          <span class="text-red-300">•</span>
          <div class="flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
            </svg>
            <span>{{ $user->blood_group }} Blood Type</span>
          </div>
        </div>
      </div>
      <div class="text-center bg-white/10 rounded-xl p-6 backdrop-blur-sm">
        <div class="text-3xl font-bold mb-1">{{ $user->donations_count ?? 0 }}</div>
        <div class="text-sm text-red-100">Total Donations</div>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Contact Card -->
    <div class="lg:col-span-1">
      <div class="bg-white rounded-2xl shadow-xl p-6 mb-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
          <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
          </svg>
          Contact Information
        </h3>
        <div class="space-y-4">
          <div>
            <label class="text-sm font-semibold text-gray-600 block mb-2">Phone Number</label>
            <div class="flex items-center gap-2">
              <span class="phone-display font-mono text-lg text-gray-900" data-full="{{ $user->phone }}">
                {{ auth()->check() && auth()->user()->role==='admin' ? $user->phone : mask_phone($user->phone) }}
              </span>
              @if(! (auth()->check() && auth()->user()->role==='admin'))
                <button type="button" class="toggle-phone text-sm bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-md font-medium transition-colors">
                  Show
                </button>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- Stats Card -->
      <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Donation Stats</h3>
        <div class="space-y-4">
          <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
            <span class="text-sm font-medium text-gray-600">Blood Group</span>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-700">
              {{ $user->blood_group }}
            </span>
          </div>
          <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
            <span class="text-sm font-medium text-gray-600">Total Donations</span>
            <span class="text-lg font-bold text-gray-900">{{ $user->donations_count ?? 0 }}</span>
          </div>
          <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
            <span class="text-sm font-medium text-gray-600">Last Donation</span>
            <span class="text-sm font-bold text-gray-900">
              {{ optional($user->last_donation_date)->format('M d, Y') ?? 'Never' }}
            </span>
          </div>
          <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
            <span class="text-sm font-medium text-gray-600">Member Since</span>
            <span class="text-sm font-bold text-gray-900">{{ $user->created_at->format('M Y') }}</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Donation History -->
    <div class="lg:col-span-2">
      <div class="bg-white rounded-2xl shadow-xl p-8">
        <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
          <svg class="w-7 h-7 text-red-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
          </svg>
          Donation History
        </h3>
        
        @if($donations->isNotEmpty())
          <div class="space-y-4">
            @foreach($donations as $d)
              <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg border-l-4 border-red-500 hover:bg-gray-100 transition-colors">
                <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white flex-shrink-0">
                  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="font-semibold text-gray-900">Blood Donation</div>
                  <div class="text-sm text-gray-600">Saved lives through donation</div>
                </div>
                <div class="text-right">
                  <div class="font-bold text-gray-900">{{ $d->donated_at->format('M d, Y') }}</div>
                  <div class="text-xs text-gray-500">{{ $d->donated_at->diffForHumans() }}</div>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h4 class="text-lg font-bold text-gray-900 mb-2">No Donation History</h4>
            <p class="text-gray-600">This donor hasn't recorded any donations yet.</p>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Back Button -->
  <div class="mt-8 text-center">
    <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-colors">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
      </svg>
      Go Back
    </a>
  </div>
</div>
@endsection
