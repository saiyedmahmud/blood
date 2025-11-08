@extends('layouts.app')
@section('title','My Profile - BloodFinder')
@section('content')
<div class="max-w-4xl mx-auto">
  <!-- Header Section with iOS style -->
  <div class="mb-6">
    <h1 class="text-3xl sm:text-4xl font-black mb-2" style="color: #1C1C1E; letter-spacing: -0.03em;">My Profile</h1>
    <p style="color: #8E8E93; font-weight: 500;">Update your personal information and donation history</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
    <!-- Profile Summary Card with iOS Styling -->
    <div class="lg:col-span-1">
      <div class="rounded-3xl p-6 sm:p-8 sticky top-6" style="background: white; box-shadow: 0 8px 30px rgba(0,0,0,0.08);">
        <div class="text-center">
          <!-- Avatar with glassmorphism effect -->
          <div class="relative w-28 h-28 mx-auto mb-6">
            <div class="absolute inset-0 rounded-3xl" style="background: linear-gradient(135deg, #FF3B30, #FF6B6B, #FF9500); box-shadow: 0 12px 40px rgba(255, 59, 48, 0.4);"></div>
            <div class="absolute inset-0 rounded-3xl flex items-center justify-center text-white font-black text-4xl" style="backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
              {{ $user->blood_group }}
            </div>
          </div>
          
          <h3 class="text-2xl font-black mb-2" style="color: #1C1C1E; letter-spacing: -0.02em;">{{ $user->name }}</h3>
          <p class="mb-6 font-semibold" style="color: #8E8E93;">{{ $user->phone }}</p>
          
          <div class="pt-4 space-y-4" style="border-top: 1px solid rgba(0,0,0,0.08);">
            <!-- City -->
            <div class="flex items-center justify-between">
              <span class="flex items-center gap-2 font-semibold" style="color: #8E8E93;">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: rgba(175, 82, 222, 0.1);">
                  <svg class="w-4 h-4" style="color: #AF52DE;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  </svg>
                </div>
                City
              </span>
              <span class="font-bold" style="color: #1C1C1E;">{{ $user->city ?? 'Not set' }}</span>
            </div>
            
            <!-- Last Donation -->
            <div class="flex items-center justify-between">
              <span class="flex items-center gap-2 font-semibold" style="color: #8E8E93;">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: rgba(52, 199, 89, 0.1);">
                  <svg class="w-4 h-4" style="color: #34C759;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                Last Donation
              </span>
              <span class="font-bold" style="color: #1C1C1E;">{{ optional($user->last_donation_date)->format('M d, Y') ?? 'Never' }}</span>
            </div>
            
            <!-- Member Since -->
            <div class="flex items-center justify-between">
              <span class="flex items-center gap-2 font-semibold" style="color: #8E8E93;">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: rgba(0, 122, 255, 0.1);">
                  <svg class="w-4 h-4" style="color: #007AFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                </div>
                Member Since
              </span>
              <span class="font-bold" style="color: #1C1C1E;">{{ $user->created_at->format('Y') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Form with iOS Styling -->
    <div class="lg:col-span-2">
      <div class="rounded-3xl p-6 sm:p-8" style="background: white; box-shadow: 0 8px 30px rgba(0,0,0,0.08);">
        <h2 class="text-2xl font-black mb-6" style="color: #1C1C1E; letter-spacing: -0.02em;">Edit Information</h2>
        
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
          @csrf
          @method('PUT')

          <!-- Full Name -->
          <div>
            <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
              <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(52, 199, 89, 0.1);">
                <svg class="w-3.5 h-3.5" style="color: #34C759;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
              </div>
              Full Name
            </label>
            <input 
              type="text"
              name="name" 
              value="{{ old('name', $user->name) }}" 
              class="w-full px-4 py-3.5 rounded-xl transition-all text-base font-medium" 
              style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7;"
              onfocus="this.style.borderColor='#007AFF'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'"
              onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7'; this.style.boxShadow='none'"
              required 
            />
          </div>

          <!-- Phone Number -->
          <div>
            <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
              <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(0, 122, 255, 0.1);">
                <svg class="w-3.5 h-3.5" style="color: #007AFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
              </div>
              Phone Number
            </label>
            <input 
              type="text"
              value="{{ $user->phone }}" 
              readonly 
              class="w-full px-4 py-3.5 rounded-xl text-base font-medium cursor-not-allowed" 
              style="border: 1.5px solid rgba(0,0,0,0.05); color: #8E8E93; background: rgba(0,0,0,0.02);"
            />
            <p class="text-xs font-medium mt-1.5" style="color: #8E8E93;">Phone number cannot be changed</p>
          </div>

          <!-- Email Address -->
          <div>
            <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
              <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(255, 149, 0, 0.1);">
                <svg class="w-3.5 h-3.5" style="color: #FF9500;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
              </div>
              Email Address <span class="font-normal" style="color: #8E8E93;">(Optional)</span>
            </label>
            <input 
              type="email"
              name="email" 
              value="{{ old('email', $user->email) }}" 
              class="w-full px-4 py-3.5 rounded-xl transition-all text-base font-medium" 
              style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7;"
              onfocus="this.style.borderColor='#007AFF'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'"
              onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7'; this.style.boxShadow='none'"
              placeholder="your@email.com"
            />
            <div class="mt-2 rounded-xl p-3" style="background: rgba(0, 122, 255, 0.08);">
              <p class="text-xs font-semibold flex items-start gap-2" style="color: #007AFF;">
                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
                <span>Providing your email helps us notify you instantly when someone requests blood from you</span>
              </p>
            </div>
          </div>

          <!-- Blood Group & City -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
                <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(255, 59, 48, 0.1);">
                  <svg class="w-3.5 h-3.5" style="color: #FF3B30;" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C10 2 8 4 8 6c0 4 4 8 4 12 0-4 4-8 4-12 0-2-2-4-4-4z"/>
                  </svg>
                </div>
                Blood Group
              </label>
              <select 
                name="blood_group" 
                class="w-full px-4 py-3.5 rounded-xl transition-all text-base font-bold appearance-none cursor-pointer" 
                style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7 url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e') no-repeat right 12px center; background-size: 20px;"
                onfocus="this.style.borderColor='#007AFF'; this.style.background='white url(data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23007AFF%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e) no-repeat right 12px center'; this.style.backgroundSize='20px'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'"
                onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7 url(data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e) no-repeat right 12px center'; this.style.backgroundSize='20px'; this.style.boxShadow='none'"
                required
              >
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
                  <option value="{{ $bg }}" @selected(old('blood_group', $user->blood_group)==$bg)>{{ $bg }}</option>
                @endforeach
              </select>
            </div>

            <div>
              <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
                <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(175, 82, 222, 0.1);">
                  <svg class="w-3.5 h-3.5" style="color: #AF52DE;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  </svg>
                </div>
                City
              </label>
              <select 
                name="city" 
                class="w-full px-4 py-3.5 rounded-xl transition-all text-base font-semibold appearance-none cursor-pointer" 
                style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7 url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e') no-repeat right 12px center; background-size: 20px;"
                onfocus="this.style.borderColor='#007AFF'; this.style.background='white url(data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23007AFF%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e) no-repeat right 12px center'; this.style.backgroundSize='20px'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'"
                onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7 url(data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%238E8E93%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e) no-repeat right 12px center'; this.style.backgroundSize='20px'; this.style.boxShadow='none'"
              >
                <option value="">Select city</option>
                @foreach($cities as $c)
                  <option value="{{ $c }}" @selected(old('city', $user->city)==$c)>{{ $c }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <!-- Last Donation Date -->
          <div>
            <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
              <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(52, 199, 89, 0.1);">
                <svg class="w-3.5 h-3.5" style="color: #34C759;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </div>
              Last Donation Date
            </label>
            <input 
              type="date" 
              name="last_donation_date" 
              value="{{ old('last_donation_date', optional($user->last_donation_date)->format('Y-m-d')) }}" 
              class="w-full px-4 py-3.5 rounded-xl transition-all text-base font-medium" 
              style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7;"
              onfocus="this.style.borderColor='#007AFF'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'"
              onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7'; this.style.boxShadow='none'"
            />
            <p class="text-xs font-medium mt-1.5" style="color: #8E8E93;">Update this after each donation to help others find eligible donors</p>
          </div>

          <!-- Privacy Settings Section -->
          <div class="pt-5 pb-5" style="border-top: 1.5px solid rgba(0,0,0,0.06);">
            <h3 class="text-lg font-black mb-4" style="color: #1C1C1E; letter-spacing: -0.01em;">Privacy Settings</h3>
            
            <div class="rounded-2xl p-5" style="background: linear-gradient(135deg, rgba(0, 122, 255, 0.08), rgba(88, 86, 214, 0.08)); border: 1.5px solid rgba(0, 122, 255, 0.2);">
              <div class="flex items-start gap-4">
                <div class="shrink-0">
                  <div class="w-12 h-12 rounded-xl flex items-center justify-center" style="background: rgba(0, 122, 255, 0.15);">
                    <svg class="w-6 h-6" style="color: #007AFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                  </div>
                </div>
                <div class="flex-1 min-w-0">
                  <div class="flex items-center justify-between gap-4 mb-2">
                    <div class="flex-1">
                      <h4 class="font-black mb-1" style="color: #1C1C1E;">Phone Number Visibility</h4>
                      <p class="text-sm font-medium" style="color: #8E8E93;">Control who can see your phone number in search results</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                      <input 
                        type="checkbox" 
                        name="phone_visible" 
                        value="1" 
                        {{ old('phone_visible', $user->phone_visible) ? 'checked' : '' }}
                        class="sr-only peer"
                      />
                      <div class="w-14 h-8 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-1 after:left-1 after:bg-white after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:shadow-lg transition-all" style="background: {{ old('phone_visible', $user->phone_visible) ? '#34C759' : 'rgba(0,0,0,0.15)' }}; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);"></div>
                    </label>
                  </div>
                  <div class="text-xs font-medium mt-3 space-y-1.5" style="color: #007AFF;">
                    <p>✓ <strong>Enabled:</strong> Your phone number will be visible (masked with show/hide button) in search results</p>
                    <p>✓ <strong>Disabled:</strong> Your phone number will only be visible when you accept a donation request</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Change Password Section -->
          <div class="pt-5" style="border-top: 1.5px solid rgba(0,0,0,0.06);">
            <h3 class="text-lg font-black mb-4" style="color: #1C1C1E; letter-spacing: -0.01em;">Change Password</h3>
            
            <div class="space-y-4">
              <div>
                <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
                  <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(255, 59, 48, 0.1);">
                    <svg class="w-3.5 h-3.5" style="color: #FF3B30;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                  </div>
                  New Password
                </label>
                <input 
                  type="password" 
                  name="password" 
                  class="w-full px-4 py-3.5 rounded-xl transition-all text-base font-medium" 
                  style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7;"
                  onfocus="this.style.borderColor='#007AFF'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'"
                  onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7'; this.style.boxShadow='none'"
                  placeholder="Leave blank to keep current password"
                />
              </div>

              <div>
                <label class="flex items-center gap-2 text-sm font-bold mb-2" style="color: #1C1C1E;">
                  <div class="w-6 h-6 rounded-lg flex items-center justify-center" style="background: rgba(255, 59, 48, 0.1);">
                    <svg class="w-3.5 h-3.5" style="color: #FF3B30;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                  </div>
                  Confirm New Password
                </label>
                <input 
                  type="password" 
                  name="password_confirmation" 
                  class="w-full px-4 py-3.5 rounded-xl transition-all text-base font-medium" 
                  style="border: 1.5px solid rgba(0,0,0,0.08); color: #1C1C1E; background: #F2F2F7;"
                  onfocus="this.style.borderColor='#007AFF'; this.style.background='white'; this.style.boxShadow='0 0 0 4px rgba(0, 122, 255, 0.1)'"
                  onblur="this.style.borderColor='rgba(0,0,0,0.08)'; this.style.background='#F2F2F7'; this.style.boxShadow='none'"
                  placeholder="Confirm your new password"
                />
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button 
              type="submit" 
              class="flex-1 px-6 py-4 rounded-2xl font-bold text-base transition-all text-white"
              style="background: linear-gradient(135deg, #FF3B30, #FF6B6B); box-shadow: 0 4px 15px rgba(255, 59, 48, 0.3);"
              onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(255, 59, 48, 0.4)'"
              onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(255, 59, 48, 0.3)'"
            >
              Save Changes
            </button>
            <a 
              href="{{ route('dashboard') }}" 
              class="px-6 py-4 rounded-2xl font-bold text-base transition-all text-center"
              style="border: 2px solid rgba(0,0,0,0.1); color: #1C1C1E; background: white;"
              onmouseover="this.style.background='#F2F2F7'; this.style.borderColor='rgba(0,0,0,0.15)'"
              onmouseout="this.style.background='white'; this.style.borderColor='rgba(0,0,0,0.1)'"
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
