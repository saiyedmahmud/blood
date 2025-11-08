@extends('layouts.app')

@section('title', 'Welcome to BloodFinder')

@section('content')
<div class="min-h-screen -mt-8 -mx-4 sm:-mx-6 lg:-mx-8">
  <!-- Hero Section -->
  <section class="relative bg-gradient-to-br from-red-600 via-red-700 to-red-800 text-white py-20 px-4 sm:px-6 lg:px-8 overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="max-w-7xl mx-auto relative z-10">
      <div class="grid lg:grid-cols-2 gap-12 items-center">
        <div class="text-center lg:text-left">
          <h1 class="text-5xl lg:text-6xl font-extrabold mb-6 leading-tight">
            Save Lives,<br>
            <span class="text-red-200">Donate Blood</span>
          </h1>
          <p class="text-xl text-red-100 mb-8 leading-relaxed">
            Connect with blood donors in your area. Every donation counts. Join our community of lifesavers today.
          </p>
          <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-red-600 rounded-xl hover:bg-red-50 transition-all shadow-xl font-bold text-lg hover:scale-105 transform">
              Become a Donor
            </a>
            <a href="{{ route('search.index') }}" class="px-8 py-4 bg-red-800 text-white border-2 border-white rounded-xl hover:bg-red-900 transition-all shadow-xl font-bold text-lg">
              Find Donors
            </a>
          </div>
        </div>
        <div class="hidden lg:block">
          <div class="relative">
            <div class="w-96 h-96 bg-white bg-opacity-10 rounded-full absolute top-0 right-0 float-animation"></div>
            <div class="w-72 h-72 bg-white bg-opacity-20 rounded-full absolute bottom-0 left-0" style="animation: float 4s ease-in-out infinite;"></div>
            <svg class="w-full h-auto relative z-10" viewBox="0 0 400 400" fill="none">
              <path d="M200 350C200 350 50 250 50 150C50 100 80 50 130 50C160 50 180 70 200 90C220 70 240 50 270 50C320 50 350 100 350 150C350 250 200 350 200 350Z" fill="white" fill-opacity="0.9"/>
              <circle cx="200" cy="200" r="80" fill="#dc2626" opacity="0.8"/>
              <circle cx="200" cy="200" r="60" fill="white"/>
              <path d="M200 170V230M170 200H230" stroke="#dc2626" stroke-width="10" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
  <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
        <div class="text-center">
          <div class="text-4xl font-bold text-red-600 mb-2">1000+</div>
          <div class="text-gray-600 font-medium">Registered Donors</div>
        </div>
        <div class="text-center">
          <div class="text-4xl font-bold text-red-600 mb-2">500+</div>
          <div class="text-gray-600 font-medium">Lives Saved</div>
        </div>
        <div class="text-center">
          <div class="text-4xl font-bold text-red-600 mb-2">24/7</div>
          <div class="text-gray-600 font-medium">Available</div>
        </div>
        <div class="text-center">
          <div class="text-4xl font-bold text-red-600 mb-2">64</div>
          <div class="text-gray-600 font-medium">Districts</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Choose BloodFinder?</h2>
        <p class="text-xl text-gray-600">Fast, reliable, and easy blood donor search</p>
      </div>
      
      <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
          <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Quick Search</h3>
          <p class="text-gray-600">Find blood donors in your city within seconds. Filter by blood group and location.</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
          <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Verified Donors</h3>
          <p class="text-gray-600">All donors are verified with complete information and donation history.</p>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow">
          <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">24/7 Access</h3>
          <p class="text-gray-600">Access our platform anytime, anywhere. Emergency? We're here round the clock.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works Section -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
        <p class="text-xl text-gray-600">Three simple steps to save a life</p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <div class="text-center">
          <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold shadow-lg">
            1
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Register</h3>
          <p class="text-gray-600">Create your free account with basic information and blood group details.</p>
        </div>

        <div class="text-center">
          <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold shadow-lg">
            2
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Search</h3>
          <p class="text-gray-600">Search for donors by blood group and location when you need blood.</p>
        </div>

        <div class="text-center">
          <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold shadow-lg">
            3
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Connect</h3>
          <p class="text-gray-600">Contact donors directly and save lives. It's that simple!</p>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-20 bg-gradient-to-r from-red-600 to-red-700 text-white">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
      <h2 class="text-4xl font-bold mb-6">Ready to Make a Difference?</h2>
      <p class="text-xl mb-8 text-red-100">Join thousands of donors saving lives every day</p>
      <a href="{{ route('register') }}" class="inline-block px-10 py-4 bg-white text-red-600 rounded-xl hover:bg-red-50 transition-all shadow-2xl font-bold text-lg hover:scale-105 transform">
        Register as a Donor Now
      </a>
    </div>
  </section>

  <!-- Announcements Section -->
  @if($announcements->count() > 0)
  <section class="py-16 bg-gradient-to-r from-yellow-50 to-orange-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center gap-3 mb-8">
        <svg class="w-8 h-8 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
          <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 12c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"/>
        </svg>
        <h2 class="text-3xl font-bold text-gray-900">Latest Announcements</h2>
      </div>
      <div class="grid md:grid-cols-3 gap-6">
        @foreach($announcements as $announcement)
          <div class="bg-white p-6 rounded-xl shadow-lg border-l-4 border-orange-500 hover:shadow-xl transition-shadow">
            <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $announcement->title }}</h3>
            <p class="text-gray-600 leading-relaxed">{{ Str::limit($announcement->content, 150) }}</p>
            <div class="mt-4 text-sm text-gray-500">
              <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
              </svg>
              {{ $announcement->created_at->format('M d, Y') }}
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif
</div>

<script>
  window.addEventListener('load', function() {
    setTimeout(function() {
      document.getElementById('pageLoader').classList.add('hidden');
    }, 300);
  });
</script>
@endsection
