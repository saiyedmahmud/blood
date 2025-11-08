<!doctype html>
<html lang="en" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Blood Finder')</title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><path fill='%23dc2626' d='M50 10C40 10 35 20 35 30c0 15 15 35 15 50 0-15 15-35 15-50 0-10-5-20-15-20z'/><circle cx='50' cy='55' r='15' fill='%23991b1b'/></svg>">
  
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#dc2626',
            secondary: '#991b1b',
          }
        }
      }
    }
  </script>
  <style>
    [x-cloak] { display: none !important; }
    .page-loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: white;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      opacity: 1;
      transition: opacity 0.3s ease-out;
    }
    .page-loader.hidden {
      opacity: 0;
      pointer-events: none;
    }
    .spinner {
      width: 50px;
      height: 50px;
      border: 4px solid #f3f4f6;
      border-top-color: #dc2626;
      border-radius: 50%;
      animation: spin 0.8s linear infinite;
    }
    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    @keyframes pulse-ring {
      0% {
        transform: scale(0.95);
        opacity: 1;
      }
      50% {
        transform: scale(1);
        opacity: 0.7;
      }
      100% {
        transform: scale(0.95);
        opacity: 1;
      }
    }
    .animate-pulse-ring {
      animation: pulse-ring 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    body {
      opacity: 0;
      animation: fadeIn 0.3s ease-out forwards;
    }
    @keyframes fadeIn {
      to { opacity: 1; }
    }
  </style>
</head>
<body class="min-h-full" style="background: #F2F2F7;">
  <div class="page-loader" id="pageLoader">
    <div class="spinner"></div>
  </div>

  <nav class="sticky top-0 z-50" style="background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 0.5px solid rgba(0,0,0,0.06); box-shadow: 0 1px 10px rgba(0,0,0,0.03);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 sm:h-18">
        <!-- Logo -->
        <div class="flex items-center space-x-6 sm:space-x-8">
          <a href="{{ auth()->check() ? route('dashboard') : route('welcome') }}" class="flex items-center gap-2 sm:gap-3 group">
            <div class="w-9 h-9 sm:w-11 sm:h-11 flex items-center justify-center rounded-2xl group-hover:scale-105 transition-transform" style="background: linear-gradient(135deg, #FF3B30 0%, #FF2D55 100%); box-shadow: 0 4px 16px rgba(255, 59, 48, 0.25);">
              <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
              </svg>
            </div>
            <div>
              <div class="font-bold text-lg sm:text-xl" style="color: #1C1C1E; letter-spacing: -0.03em;">
                Blood<span style="background: linear-gradient(135deg, #FF3B30, #FF6B6B); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Finder</span>
              </div>
              <div class="text-xs hidden sm:block" style="color: #8E8E93; font-weight: 500;">Save Lives Together</div>
            </div>
          </a>

          <!-- Main Navigation Links (Desktop) -->
          @auth
            <div class="hidden lg:flex items-center space-x-1">
              <a href="{{ route('search.index') }}" class="group px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200" style="color: #1C1C1E;">
                <span class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform" style="background: rgba(0, 122, 255, 0.1);">
                    <svg class="w-4 h-4" style="color: #007AFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                  </div>
                  <span class="group-hover:text-blue-600">Search</span>
                </span>
              </a>
              <a href="{{ route('eligible.index') }}" class="group px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200" style="color: #1C1C1E;">
                <span class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform" style="background: rgba(52, 199, 89, 0.1);">
                    <svg class="w-4 h-4" style="color: #34C759;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                  </div>
                  <span class="group-hover:text-green-600">Eligible</span>
                </span>
              </a>
              <a href="{{ route('donation-requests.index') }}" class="group px-4 py-2 rounded-xl text-sm font-semibold transition-all duration-200" style="color: #1C1C1E;">
                <span class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform" style="background: rgba(255, 59, 48, 0.1);">
                    <svg class="w-4 h-4" style="color: #FF3B30;" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                  </div>
                  <span class="group-hover:text-red-600">Requests</span>
                </span>
              </a>
            </div>
          @endauth
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center gap-2 sm:gap-3">
          @auth
            <!-- Profile Button -->
            <a href="{{ route('profile.show') }}" class="hidden sm:flex items-center gap-2 sm:gap-3 px-3 sm:px-4 py-2 rounded-xl transition-all duration-200 hover:scale-105" style="background: rgba(0,0,0,0.04);">
              <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl flex items-center justify-center text-white font-bold text-sm" style="background: linear-gradient(135deg, #FF3B30, #FF6B6B); box-shadow: 0 4px 12px rgba(255, 59, 48, 0.3);">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
              </div>
              <span class="font-semibold text-sm hidden lg:block" style="color: #1C1C1E;">{{ Str::limit(auth()->user()->name, 12) }}</span>
            </a>
            
            <!-- Admin Button -->
            @if(auth()->user()->role === 'admin')
              <a href="{{ route('admin.dashboard') }}" class="hidden md:flex items-center gap-2 px-4 py-2 rounded-xl font-semibold text-sm transition-all duration-200 hover:scale-105" style="background: linear-gradient(135deg, #FF3B30, #FF6B6B); color: white; box-shadow: 0 4px 16px rgba(255, 59, 48, 0.3);">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                </svg>
                <span>Admin</span>
              </a>
            @endif
            
            <!-- Logout Button -->
            <form method="POST" action="{{ route('logout') }}" class="inline">
              @csrf
              <button type="submit" class="px-4 py-2 rounded-xl font-semibold text-sm transition-all duration-200" style="color: #FF3B30; background: rgba(255, 59, 48, 0.08);" onmouseover="this.style.background='rgba(255, 59, 48, 0.15)'" onmouseout="this.style.background='rgba(255, 59, 48, 0.08)'">
                Logout
              </button>
            </form>
          @else
            <!-- Login Button -->
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl font-semibold text-sm transition-all duration-200" style="color: #1C1C1E; background: rgba(0,0,0,0.04);" onmouseover="this.style.background='rgba(0,0,0,0.08)'" onmouseout="this.style.background='rgba(0,0,0,0.04)'">
              Login
            </a>
            
            <!-- Register Button -->
            <a href="{{ route('register') }}" class="px-4 sm:px-6 py-2 sm:py-2.5 rounded-xl font-bold text-sm transition-all duration-200 hover:scale-105" style="background: linear-gradient(135deg, #FF3B30, #FF6B6B); color: white; box-shadow: 0 4px 16px rgba(255, 59, 48, 0.3);">
              Register
            </a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 @auth pb-20 lg:pb-8 @endauth">
    @if(session('success'))
      <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-800 rounded-lg shadow-sm animate-fadeIn">
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span class="font-medium">{{ session('success') }}</span>
        </div>
      </div>
    @endif

    @if($errors->any())
      <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-lg shadow-sm animate-fadeIn">
        <div class="flex">
          <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
          </svg>
          <div>
            <ul class="space-y-1">
              @foreach($errors->all() as $err)
                <li class="font-medium">{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  <!-- Mobile Bottom Navigation (Only for authenticated users) -->
  @auth
  <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-50" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-top: 0.5px solid rgba(0,0,0,0.06); box-shadow: 0 -2px 10px rgba(0,0,0,0.05); padding-bottom: env(safe-area-inset-bottom);">
    <div class="grid grid-cols-5 h-16">
      <!-- Home -->
      <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-1 transition-all {{ request()->routeIs('dashboard') ? 'active-nav' : '' }}">
        <svg class="w-6 h-6" style="color: {{ request()->routeIs('dashboard') ? '#FF3B30' : '#8E8E93' }};" fill="{{ request()->routeIs('dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span class="text-xs font-semibold" style="color: {{ request()->routeIs('dashboard') ? '#FF3B30' : '#8E8E93' }};">Home</span>
      </a>

      <!-- Search -->
      <a href="{{ route('search.index') }}" class="flex flex-col items-center justify-center gap-1 transition-all {{ request()->routeIs('search.*') || request()->routeIs('donors.*') ? 'active-nav' : '' }}">
        <svg class="w-6 h-6" style="color: {{ request()->routeIs('search.*') || request()->routeIs('donors.*') ? '#007AFF' : '#8E8E93' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>
        <span class="text-xs font-semibold" style="color: {{ request()->routeIs('search.*') || request()->routeIs('donors.*') ? '#007AFF' : '#8E8E93' }};">Search</span>
      </a>

      <!-- Eligible -->
      <a href="{{ route('eligible.index') }}" class="flex flex-col items-center justify-center gap-1 transition-all {{ request()->routeIs('eligible.*') ? 'active-nav' : '' }}">
        <svg class="w-6 h-6" style="color: {{ request()->routeIs('eligible.*') ? '#34C759' : '#8E8E93' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="text-xs font-semibold" style="color: {{ request()->routeIs('eligible.*') ? '#34C759' : '#8E8E93' }};">Eligible</span>
      </a>

      <!-- Requests -->
      <a href="{{ route('donation-requests.index') }}" class="flex flex-col items-center justify-center gap-1 transition-all {{ request()->routeIs('donation-requests.*') ? 'active-nav' : '' }}">
        <svg class="w-6 h-6" style="color: {{ request()->routeIs('donation-requests.*') ? '#FF9500' : '#8E8E93' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-xs font-semibold" style="color: {{ request()->routeIs('donation-requests.*') ? '#FF9500' : '#8E8E93' }};">Requests</span>
      </a>

      <!-- Profile -->
      <a href="{{ route('profile.show') }}" class="flex flex-col items-center justify-center gap-1 transition-all {{ request()->routeIs('profile.*') ? 'active-nav' : '' }}">
        <svg class="w-6 h-6" style="color: {{ request()->routeIs('profile.*') ? '#AF52DE' : '#8E8E93' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span class="text-xs font-semibold" style="color: {{ request()->routeIs('profile.*') ? '#AF52DE' : '#8E8E93' }};">Profile</span>
      </a>
    </div>
  </nav>
  @endauth

  <!-- Add padding bottom for mobile nav -->
  @auth
  <div class="lg:hidden h-16"></div>
  @endauth

  <footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="text-center text-gray-600">
        <p class="font-medium">&copy; {{ date('Y') }} BloodFinder. Saving lives together.</p>
        <p class="text-sm mt-2">A platform connecting blood donors with those in need.</p>
      </div>
    </div>
  </footer>

  <script>
    // Hide page loader
    window.addEventListener('load', function() {
      setTimeout(function() {
        document.getElementById('pageLoader').classList.add('hidden');
      }, 300);
    });

    // Phone toggle functionality
    document.addEventListener('click', function(e){
      if (e.target && e.target.classList.contains('toggle-phone')) {
        var btn = e.target;
        var container = btn.closest('div');
        var display = container.querySelector('.phone-display');
        if (!display) return;
        var full = display.getAttribute('data-full');
        var currentText = display.textContent.trim();
        
        if (btn.dataset.shown === '1') {
          // Hide - show masked version
          var masked = full.slice(0, 3) + '••••••' + full.slice(-2);
          display.textContent = masked;
          btn.textContent = 'Show';
          btn.dataset.shown = '0';
        } else {
          // Show full number
          display.textContent = full;
          btn.textContent = 'Hide';
          btn.dataset.shown = '1';
        }
      }
    });
  </script>
</body>
</html>
