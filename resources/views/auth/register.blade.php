@extends('layouts.app')
@section('title','Register - BloodFinder')
@section('content')
<div class="max-w-md mx-auto">
  <div class="text-center mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">Join as a Donor</h1>
    <p class="text-gray-600">Create your account and start saving lives</p>
  </div>

  <div class="bg-white rounded-2xl shadow-xl p-8">
    <form method="POST" action="{{ route('register.post') }}" class="space-y-6">
      @csrf
      
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
        <input 
          type="text" 
          name="name" 
          value="{{ old('name') }}" 
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-colors"
          placeholder="Enter your full name"
          required 
        />
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
        <input 
          type="tel" 
          name="phone" 
          value="{{ old('phone') }}" 
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-colors"
          placeholder="01XXXXXXXXX"
          required 
        />
        <p class="mt-1 text-xs text-gray-500">Used for login and contact</p>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
          Email Address <span class="text-gray-400 font-normal">(Optional)</span>
        </label>
        <input 
          type="email" 
          name="email" 
          value="{{ old('email') }}" 
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-colors"
          placeholder="your@email.com"
        />
        <p class="mt-1 text-xs text-blue-600 flex items-start gap-1">
          <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
          </svg>
          <span>Providing your email helps us notify you instantly when someone requests blood from you</span>
        </p>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Blood Group</label>
          <select 
            name="blood_group" 
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-colors"
            required
          >
            <option value="">Select</option>
            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg)
              <option value="{{ $bg }}" @selected(old('blood_group')==$bg)>{{ $bg }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">City</label>
          <select 
            name="city" 
            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-colors"
          >
            <option value="">Select city</option>
            @foreach($cities as $c)
              <option value="{{ $c }}" @selected(old('city')==$c)>{{ $c }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
        <input 
          type="password" 
          name="password" 
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-colors"
          placeholder="Minimum 6 characters"
          required 
        />
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
        <input 
          type="password" 
          name="password_confirmation" 
          class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-colors"
          placeholder="Re-enter password"
          required 
        />
      </div>

      <button 
        type="submit"
        class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white font-bold py-4 rounded-lg hover:from-red-700 hover:to-red-800 transition-all shadow-lg hover:shadow-xl transform hover:scale-[1.02]"
      >
        Create Account
      </button>

      <p class="text-center text-sm text-gray-600 mt-4">
        Already have an account? 
        <a href="{{ route('login') }}" class="text-red-600 hover:text-red-700 font-semibold">Login here</a>
      </p>
    </form>
  </div>
</div>
@endsection
