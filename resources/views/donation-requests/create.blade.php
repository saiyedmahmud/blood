@extends('layouts.app')
@section('title','Request Donation - BloodFinder')
@section('content')
<div class="max-w-2xl mx-auto">
  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 mb-2">Request Blood Donation</h1>
    <p class="text-gray-600">Send a donation request to <span class="font-semibold text-red-600">{{ $user->name }}</span></p>
  </div>

  <!-- Donor Info Card -->
  <div class="bg-gradient-to-r from-red-50 to-pink-50 border border-red-200 rounded-xl p-6 mb-8">
    <div class="flex items-center gap-4">
      <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center text-white font-bold text-2xl">
        {{ $user->blood_group }}
      </div>
      <div>
        <h3 class="text-xl font-bold text-gray-900">{{ $user->name }}</h3>
        <p class="text-gray-600">{{ $user->city }} • {{ $user->blood_group }}</p>
      </div>
    </div>
  </div>

  <!-- Request Form -->
  <div class="bg-white rounded-2xl shadow-xl p-8">
    <form method="POST" action="{{ route('donation-requests.store') }}" class="space-y-6">
      @csrf
      <input type="hidden" name="donor_id" value="{{ $user->id }}">
      <input type="hidden" name="blood_group" value="{{ $user->blood_group }}">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Patient Name *</label>
          <input 
            type="text"
            name="patient_name" 
            value="{{ old('patient_name') }}" 
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
            required 
          />
          @error('patient_name')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Hospital Name *</label>
          <input 
            type="text"
            name="hospital_name" 
            value="{{ old('hospital_name') }}" 
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
            required 
          />
          @error('hospital_name')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Location (Hospital Address) *</label>
        <input 
          type="text"
          name="location" 
          value="{{ old('location') }}" 
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
          placeholder="e.g., Dhanmondi, Dhaka"
          required 
        />
        @error('location')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Needed Date *</label>
          <input 
            type="date"
            name="needed_date" 
            value="{{ old('needed_date') }}" 
            min="{{ date('Y-m-d') }}"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
            required 
          />
          @error('needed_date')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Needed Time *</label>
          <input 
            type="time"
            name="needed_time" 
            value="{{ old('needed_time') }}" 
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
            required 
          />
          @error('needed_time')
            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Patient Condition *</label>
        <textarea 
          name="patient_condition" 
          rows="4"
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
          placeholder="Describe the patient's condition and why blood is needed"
          required
        >{{ old('patient_condition') }}</textarea>
        @error('patient_condition')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Additional Notes (Optional)</label>
        <textarea 
          name="additional_notes" 
          rows="3"
          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-200 focus:border-red-500 transition-all" 
          placeholder="Any additional information you'd like to share"
        >{{ old('additional_notes') }}</textarea>
        @error('additional_notes')
          <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex gap-4 pt-4">
        <button 
          type="submit" 
          class="flex-1 bg-gradient-to-r from-red-600 to-red-700 text-white px-6 py-4 rounded-lg font-bold text-lg hover:scale-[1.02] hover:shadow-lg transition-all"
        >
          <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
          </svg>
          Send Donation Request
        </button>
        <a 
          href="{{ url()->previous() }}" 
          class="px-6 py-4 border border-gray-300 text-gray-700 rounded-lg font-bold hover:bg-gray-50 transition-all"
        >
          Cancel
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
