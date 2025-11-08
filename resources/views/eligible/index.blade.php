@extends('layouts.app')
@section('title','Eligible Donors - BloodFinder')
@section('content')
<div class="max-w-6xl mx-auto">
  <!-- Header Section -->
  <div class="mb-6">
    <h1 class="text-3xl sm:text-4xl font-black mb-2" style="color: #1C1C1E; letter-spacing: -0.03em;">Eligible Donors</h1>
    <p class="text-base font-medium" style="color: #8E8E93;">Donors who are ready to donate (4+ months since last donation)</p>
  </div>

  <!-- Search Form -->
  <div class="rounded-3xl p-6 mb-6" style="background: white; box-shadow: 0 8px 30px rgba(0,0,0,0.08);">
    <form method="GET" action="{{ route('eligible.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <div>
        <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
          <div class="w-5 h-5 rounded-lg flex items-center justify-center" style="background: rgba(52, 199, 89, 0.1);">
            <svg class="w-3 h-3" style="color: #34C759;" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
            </svg>
          </div>
          Blood Group
        </label>
        <select name="blood_group" class="w-full px-4 py-3 rounded-xl transition-all text-base font-medium appearance-none" style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7 url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e') no-repeat right 0.75rem center/1.25rem 1.25rem;" onfocus="this.style.borderColor='#007AFF'; this.style.background='white url(\'data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23007AFF%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e\') no-repeat right 0.75rem center/1.25rem 1.25rem'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'" onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7 url(\'data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e\') no-repeat right 0.75rem center/1.25rem 1.25rem'; this.style.boxShadow='none'">
          <option value="">All blood groups</option>
          @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $b)
            <option value="{{ $b }}" @selected(request('blood_group')==$b)>{{ $b }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
          <div class="w-5 h-5 rounded-lg flex items-center justify-center" style="background: rgba(175, 82, 222, 0.1);">
            <svg class="w-3 h-3" style="color: #AF52DE;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
          </div>
          City
        </label>
        <select name="city" class="w-full px-4 py-3 rounded-xl transition-all text-base font-medium appearance-none" style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7 url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e') no-repeat right 0.75rem center/1.25rem 1.25rem;" onfocus="this.style.borderColor='#007AFF'; this.style.background='white url(\'data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23007AFF%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e\') no-repeat right 0.75rem center/1.25rem 1.25rem'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'" onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7 url(\'data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e\') no-repeat right 0.75rem center/1.25rem 1.25rem'; this.style.boxShadow='none'">
          <option value="">Any city</option>
          @foreach(config('cities', []) as $c)
            <option value="{{ $c }}" @selected(request('city')==$c)>{{ $c }}</option>
          @endforeach
        </select>
      </div>

      <div class="flex items-end">
        <button type="submit" class="w-full px-6 py-3 rounded-xl font-bold text-base transition-all text-white" style="background: linear-gradient(135deg, #34C759, #30D158); box-shadow: 0 4px 15px rgba(52, 199, 89, 0.3);" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(52, 199, 89, 0.4)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(52, 199, 89, 0.3)'">
          <span class="flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Search Eligible
          </span>
        </button>
      </div>
    </form>
  </div>

  <!-- Info Banner -->
  <div class="rounded-3xl p-6 mb-6 text-white" style="background: linear-gradient(135deg, #34C759, #30D158); box-shadow: 0 8px 30px rgba(52, 199, 89, 0.3);">
    <div class="flex items-start sm:items-center gap-4">
      <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
      </div>
      <div class="flex-1">
        <h3 class="text-lg font-black mb-1" style="letter-spacing: -0.02em;">These donors are ready to help!</h3>
        <p class="text-sm font-medium" style="color: rgba(255,255,255,0.9);">All donors listed here have waited at least 4 months since their last donation and are medically eligible to donate blood.</p>
      </div>
    </div>
  </div>

  <!-- Eligible Donors List -->
  <div class="space-y-4">
    @forelse($users as $u)
      <div class="rounded-3xl p-6 transition-all" style="background: white; box-shadow: 0 8px 30px rgba(0,0,0,0.08);" onmouseover="this.style.boxShadow='0 12px 40px rgba(0,0,0,0.12)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.08)'; this.style.transform='translateY(0)'">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
          <!-- Donor Info -->
          <div class="lg:col-span-4 flex items-center gap-4">
            <div class="relative w-16 h-16 sm:w-20 sm:h-20 shrink-0">
              <div class="absolute inset-0 rounded-2xl" style="background: linear-gradient(135deg, #34C759, #30D158); box-shadow: 0 8px 20px rgba(52, 199, 89, 0.35);"></div>
              <div class="absolute inset-0 rounded-2xl flex items-center justify-center text-white font-black text-xl sm:text-2xl">
                {{ $u->blood_group }}
              </div>
            </div>
            <div class="flex-1 min-w-0">
              <a href="{{ route('donors.show', $u) }}" class="block text-xl font-black truncate transition-colors" style="color: #1C1C1E; letter-spacing: -0.02em;" onmouseover="this.style.color='#34C759'" onmouseout="this.style.color='#1C1C1E'">
                {{ $u->name }}
              </a>
              <div class="flex items-center gap-1.5 mt-1 font-semibold text-sm" style="color: #8E8E93;">
                <div class="w-4 h-4 rounded-lg flex items-center justify-center" style="background: rgba(175, 82, 222, 0.15);">
                  <svg class="w-2.5 h-2.5" style="color: #AF52DE;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  </svg>
                </div>
                {{ $u->city ?? 'Location not set' }}
              </div>
            </div>
          </div>

          <!-- Contact Info -->
          <div class="lg:col-span-3">
            <label class="text-xs font-bold mb-1.5 block" style="color: #8E8E93;">CONTACT</label>
            @if($u->phone_visible)
              <div class="flex items-center gap-2 p-3 rounded-xl" style="background: #F2F2F7;">
                <div class="w-5 h-5 rounded-lg flex items-center justify-center shrink-0" style="background: rgba(0, 122, 255, 0.1);">
                  <svg class="w-3 h-3" style="color: #007AFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                  </svg>
                </div>
                <span class="phone-display font-mono font-semibold text-sm flex-1" style="color: #1C1C1E;" data-full="{{ $u->phone }}">
                  {{ auth()->user()->role === 'admin' ? $u->phone : mask_phone($u->phone) }}
                </span>
                @if(auth()->user()->role !== 'admin')
                  <button type="button" class="toggle-phone text-xs font-bold px-3 py-1.5 rounded-lg transition-all" style="background: rgba(0, 122, 255, 0.1); color: #007AFF;" onmouseover="this.style.background='rgba(0, 122, 255, 0.2)'" onmouseout="this.style.background='rgba(0, 122, 255, 0.1)'">
                    Show
                  </button>
                @endif
              </div>
            @else
              <div class="flex items-center gap-2 p-3 rounded-xl" style="background: #F2F2F7;">
                <div class="w-5 h-5 rounded-lg flex items-center justify-center shrink-0" style="background: rgba(142, 142, 147, 0.15);">
                  <svg class="w-3 h-3" style="color: #8E8E93;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                  </svg>
                </div>
                <span class="text-xs font-semibold italic flex-1" style="color: #8E8E93;">Hidden by donor</span>
                <span class="text-xs font-bold px-2 py-1 rounded-lg" style="background: rgba(0, 122, 255, 0.1); color: #007AFF;">Request</span>
              </div>
            @endif
          </div>

          <!-- Last Donation -->
          <div class="lg:col-span-3">
            <label class="text-xs font-bold mb-1.5 block" style="color: #8E8E93;">LAST DONATION</label>
            <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, rgba(52, 199, 89, 0.1), rgba(48, 209, 88, 0.08));">
              <div class="text-base font-black" style="color: #1C1C1E; letter-spacing: -0.01em;">
                {{ $u->last_donation_date->format('M d, Y') }}
              </div>
              <div class="text-xs font-semibold mt-0.5" style="color: #34C759;">
                {{ $u->last_donation_date->diffForHumans() }}
              </div>
            </div>
          </div>

          <!-- Eligibility Badge & Actions -->
          <div class="lg:col-span-2 flex flex-col gap-3">
            <div class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl font-bold text-xs text-white" style="background: linear-gradient(135deg, #34C759, #30D158); box-shadow: 0 4px 12px rgba(52, 199, 89, 0.3);">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
              </svg>
              Eligible
            </div>
            @if($u->id !== auth()->id())
              <a 
                href="{{ route('donation-requests.create', $u) }}" 
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl font-bold text-sm text-white transition-all"
                style="background: linear-gradient(135deg, #34C759, #30D158); box-shadow: 0 4px 12px rgba(52, 199, 89, 0.3);"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(52, 199, 89, 0.4)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(52, 199, 89, 0.3)'"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Request
              </a>
            @else
              <div class="text-center px-4 py-2.5 rounded-xl font-bold text-xs" style="background: #F2F2F7; color: #8E8E93;">
                Your Profile
              </div>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="rounded-3xl p-12 text-center" style="background: white; box-shadow: 0 8px 30px rgba(0,0,0,0.08);">
        <div class="w-20 h-20 rounded-3xl mx-auto mb-4 flex items-center justify-center" style="background: linear-gradient(135deg, rgba(52, 199, 89, 0.1), rgba(48, 209, 88, 0.08));">
          <svg class="w-10 h-10" style="color: #34C759;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
        </div>
        <h3 class="text-xl font-black mb-2" style="color: #1C1C1E; letter-spacing: -0.02em;">No eligible donors at the moment</h3>
        <p class="font-medium" style="color: #8E8E93;">Check back later for donors who are ready to donate.</p>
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
