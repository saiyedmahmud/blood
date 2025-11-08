@extends('layouts.app')
@section('title','Eligible Donors - BloodFinder')
@section('content')
<div class="max-w-6xl mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">Eligible Donors</h1>
    <p class="text-gray-600">Donors who are ready to donate (4+ months since last donation)</p>
  </div>

  <!-- Search Form -->
  <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
    <form method="GET" action="{{ route('eligible.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
          <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
          </svg>
          Blood Group
        </label>
        <select name="blood_group" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all">
          <option value="">All blood groups</option>
          @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $b)
            <option value="{{ $b }}" @selected(request('blood_group')==$b)>{{ $b }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
          <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          City
        </label>
        <select name="city" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-200 focus:border-green-500 transition-all">
          <option value="">Any city</option>
          @foreach(config('cities', []) as $c)
            <option value="{{ $c }}" @selected(request('city')==$c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex items-end">
        <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg font-semibold hover:scale-[1.02] hover:shadow-lg transition-all">
          <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          Search Eligible Donors
        </button>
      </div>
    </form>
  </div>

  <!-- Info Banner -->
  <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-lg p-6 mb-8 text-white">
    <div class="flex items-center gap-4">
      <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
      </div>
      <div>
        <h3 class="text-lg font-bold mb-1">These donors are ready to help!</h3>
        <p class="text-green-100 text-sm">All donors listed here have waited at least 4 months since their last donation and are medically eligible to donate blood.</p>
      </div>
    </div>
  </div>

  <!-- Eligible Donors List -->
  <div class="space-y-4">
    @forelse($users as $u)
      <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
          <!-- Donor Info -->
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center text-white font-bold text-xl flex-shrink-0">
              {{ $u->blood_group }}
            </div>
            <div>
              <a href="{{ route('donors.show', $u) }}" class="text-xl font-bold text-gray-900 hover:text-green-600 transition-colors">
                {{ $u->name }}
              </a>
              <div class="flex items-center text-sm text-gray-600 mt-1">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                </svg>
                {{ $u->city ?? 'Location not set' }}
              </div>
            </div>
          </div>

          <!-- Contact Info -->
          <div>
            <label class="text-sm font-semibold text-gray-700 block mb-1">Contact</label>
            @if($u->phone_visible)
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span class="phone-display font-mono text-gray-900" data-full="{{ $u->phone }}">
                  {{ auth()->user()->role === 'admin' ? $u->phone : mask_phone($u->phone) }}
                </span>
                @if(auth()->user()->role !== 'admin')
                  <button type="button" class="toggle-phone text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-md font-medium transition-colors">
                    Show
                  </button>
                @endif
              </div>
            @else
              <div class="flex items-center gap-2 text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span class="text-sm italic">Hidden</span>
                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Request to view</span>
              </div>
            @endif
          </div>

          <!-- Last Donation -->
          <div>
            <label class="text-sm font-semibold text-gray-700 block mb-1">Last Donation</label>
            <div class="text-lg font-bold text-gray-900">
              {{ $u->last_donation_date->format('M d, Y') }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
              {{ $u->last_donation_date->diffForHumans() }}
            </div>
          </div>

          <!-- Eligibility Badge & Actions -->
          <div class="flex flex-col items-end gap-3">
            <div class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full font-semibold text-sm">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
              </svg>
              Eligible to Donate
            </div>
            @if($u->id !== auth()->id())
              <a 
                href="{{ route('donation-requests.create', $u) }}" 
                class="inline-flex items-center gap-2 bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:scale-[1.02] hover:shadow-lg transition-all"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Request Donation
              </a>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No eligible donors at the moment</h3>
        <p class="text-gray-600">Check back later for donors who are ready to donate.</p>
      </div>
    @endforelse
  </div>

  <!-- Pagination -->
  @if($users->hasPages())
    <div class="mt-8">
      {{ $users->links() }}
    </div>
  @endif
</div>
@endsection
