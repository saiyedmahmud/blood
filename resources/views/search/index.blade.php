@extends('layouts.app')
@section('title','Search Donors - BloodFinder')
@section('content')
<div class="max-w-6xl mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">Find Blood Donors</h1>
    <p class="text-gray-600">Search for donors by blood group and location</p>
  </div>

  <!-- Search Form -->
  <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
    <form method="GET" action="{{ route('search.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
          <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
          </svg>
          Blood Group
        </label>
        <select name="blood_group" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all">
          <option value="">All blood groups</option>
          @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $b)
            <option value="{{ $b }}" @selected($bg==$b)>{{ $b }}</option>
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
        <select name="city" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all">
          <option value="">Any city</option>
          @foreach(config('cities', []) as $c)
            <option value="{{ $c }}" @selected($city==$c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex items-end">
        <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-lg font-semibold hover:scale-[1.02] hover:shadow-lg transition-all">
          <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
          Search Donors
        </button>
      </div>
    </form>
  </div>

  <!-- Results -->
  <div class="space-y-4">
    @forelse($users as $u)
      <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Donor Info -->
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white font-bold text-xl flex-shrink-0">
              {{ $u->blood_group }}
            </div>
            <div>
              <a href="{{ route('donors.show', $u) }}" class="text-xl font-bold text-gray-900 hover:text-red-600 transition-colors">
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
          <div class="flex items-center">
            <div class="w-full">
              <label class="text-sm font-semibold text-gray-700 block mb-1">Contact Number</label>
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
                  <span class="text-sm italic">Hidden by user</span>
                  <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Send request to view</span>
                </div>
              @endif
            </div>
          </div>

          <!-- Donation Info & Actions -->
          <div class="flex flex-col items-end gap-3">
            <div class="text-right">
              <div class="text-sm text-gray-600 mb-1">
                <span class="font-semibold">Last Donation:</span>
              </div>
              <div class="text-lg font-bold text-gray-900">
                {{ optional($u->last_donation_date)->format('M d, Y') ?? 'Never' }}
              </div>
              <div class="text-sm text-gray-500 mt-1">
                Total Donations: <span class="font-semibold text-red-600">{{ $u->donations_count ?? 0 }}</span>
              </div>
            </div>
            @if($u->id !== auth()->id())
              <a 
                href="{{ route('donation-requests.create', $u) }}" 
                class="inline-flex items-center gap-2 bg-gradient-to-r from-red-600 to-red-700 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:scale-[1.02] hover:shadow-lg transition-all"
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
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <h3 class="text-xl font-bold text-gray-900 mb-2">No donors found</h3>
        <p class="text-gray-600">Try adjusting your search filters to find more donors.</p>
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
