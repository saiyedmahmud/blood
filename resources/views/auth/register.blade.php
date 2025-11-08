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
