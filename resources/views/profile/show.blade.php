@extends('layouts.app')
@section('title','My Profile - BloodFinder')
@section('content')
<div class="max-w-4xl mx-auto">
  <!-- Header Section -->
  <div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">My Profile</h1>
    <p class="text-gray-600">Update your personal information and donation history</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Profile Summary Card -->
    <div class="lg:col-span-1">
      <div class="bg-white rounded-2xl shadow-xl p-6 sticky top-6">
        <div class="text-center">
          <div class="w-24 h-24 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white font-bold text-3xl mx-auto mb-4">
            {{ $user->blood_group }}
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $user->name }}</h3>
          <p class="text-gray-600 mb-4">{{ $user->phone }}</p>
          
          <div class="border-t border-gray-200 pt-4 space-y-3">
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600">City</span>
              <span class="font-semibold text-gray-900">{{ $user->city ?? 'Not set' }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600">Last Donation</span>
              <span class="font-semibold text-gray-900">{{ optional($user->last_donation_date)->format('M d, Y') ?? 'Never' }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
              <span class="text-gray-600">Member Since</span>
              <span class="font-semibold text-gray-900">{{ $user->created_at->format('Y') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Form -->
    <div class="lg:col-span-2">
      <div class="bg-white rounded-2xl shadow-xl p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Information</h2>
        
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
          @csrf
          @method('PUT')

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
            <input 
              type="text"
              name="name" 
              value="{{ old('name', $user->name) }}" 
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
              required 
            />
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
            <input 
              type="text"
              value="{{ $user->phone }}" 
              readonly 
              class="w-full px-4 py-3 border border-gray-200 bg-gray-50 rounded-lg text-gray-600 cursor-not-allowed" 
            />
            <p class="text-xs text-gray-500 mt-1">Phone number cannot be changed</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
              Email Address <span class="text-gray-400 font-normal">(Optional)</span>
            </label>
            <input 
              type="email"
              name="email" 
              value="{{ old('email', $user->email) }}" 
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
              placeholder="your@email.com"
            />
            <p class="mt-1 text-xs text-blue-600 flex items-start gap-1">
              <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
              </svg>
              <span>Providing your email helps us notify you instantly when someone requests blood from you</span>
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">Blood Group</label>
              <select 
                name="blood_group" 
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
                required
              >
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                  <option value="{{ $bg }}" @selected(old('blood_group', $user->blood_group)==$bg)>{{ $bg }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">City</label>
              <select 
                name="city" 
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all"
              >
                <option value="">Select city</option>
                @foreach($cities as $c)
                  <option value="{{ $c }}" @selected(old('city', $user->city)==$c)>{{ $c }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Last Donation Date</label>
            <input 
              type="date" 
              name="last_donation_date" 
              value="{{ old('last_donation_date', optional($user->last_donation_date)->format('Y-m-d')) }}" 
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
            />
            <p class="text-xs text-gray-500 mt-1">Update this after each donation to help others find eligible donors</p>
          </div>

          <div class="border-t border-gray-200 pt-6 pb-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Privacy Settings</h3>
            
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-6">
              <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                  <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                  </svg>
                </div>
                <div class="flex-1">
                  <div class="flex items-center justify-between mb-2">
                    <div>
                      <h4 class="font-bold text-gray-900">Phone Number Visibility</h4>
                      <p class="text-sm text-gray-600 mt-1">Control who can see your phone number in search results</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer ml-4">
                      <input 
                        type="checkbox" 
                        name="phone_visible" 
                        value="1" 
                        {{ old('phone_visible', $user->phone_visible) ? 'checked' : '' }}
                        class="sr-only peer"
                      />
                      <div class="w-14 h-8 bg-gray-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                  </div>
                  <div class="text-xs text-gray-600 mt-3 space-y-1">
                    <p>✓ <strong>Enabled:</strong> Your phone number will be visible (masked with show/hide button) in search results</p>
                    <p>✓ <strong>Disabled:</strong> Your phone number will only be visible when you accept a donation request</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Change Password</h3>
            
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                <input 
                  type="password" 
                  name="password" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
                  placeholder="Leave blank to keep current password"
                />
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm New Password</label>
                <input 
                  type="password" 
                  name="password_confirmation" 
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
                  placeholder="Confirm your new password"
                />
              </div>
            </div>
          </div>

          <div class="flex gap-4 pt-4">
            <button 
              type="submit" 
              class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-3 rounded-lg font-semibold hover:scale-[1.02] hover:shadow-lg transition-all"
            >
              Save Changes
            </button>
            <a 
              href="{{ route('dashboard') }}" 
              class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 transition-all"
            >
              Cancel
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
