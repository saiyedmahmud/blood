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
    body {
      opacity: 0;
      animation: fadeIn 0.3s ease-out forwards;
    }
    @keyframes fadeIn {
      to { opacity: 1; }
    }
  </style>
</head>
<body class="min-h-full bg-gradient-to-br from-gray-50 to-gray-100">
  <div class="page-loader" id="pageLoader">
    <div class="spinner"></div>
  </div>

  <nav class="bg-white shadow-lg border-b border-red-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <div class="flex items-center space-x-8">
          <a href="{{ auth()->check() ? route('dashboard') : route('welcome') }}" class="flex items-center gap-3 group">
            <div class="bg-gradient-to-br from-red-600 to-red-700 text-white rounded-xl w-12 h-12 flex items-center justify-center font-bold text-xl shadow-lg group-hover:scale-105 transition-transform">
              <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
              </svg>
            </div>
            <div>
              <div class="font-bold text-xl text-gray-900">Blood<span class="text-red-600">Finder</span></div>
              <div class="text-xs text-gray-500">Save Lives Together</div>
            </div>
          </a>

          @auth
            <div class="hidden md:flex items-center space-x-1">
              <a href="{{ route('search.index') }}" class="px-4 py-2 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors font-medium">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                  </svg>
                  Search
                </span>
              </a>
              <a href="{{ route('eligible.index') }}" class="px-4 py-2 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors font-medium">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  Eligible
                </span>
              </a>
              <a href="{{ route('donation-requests.index') }}" class="px-4 py-2 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-600 transition-colors font-medium">
                <span class="flex items-center gap-2">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  Requests
                </span>
              </a>
            </div>
          @endauth
        </div>

        <div class="flex items-center space-x-3">
          @auth
            <a href="{{ route('profile.show') }}" class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors">
              <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-pink-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
              </div>
              <span class="font-medium">{{ auth()->user()->name }}</span>
            </a>
            @if(auth()->user()->role === 'admin')
              <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 transition-all shadow-md font-medium">
                Admin Dashboard
              </a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="inline">
              @csrf
              <button type="submit" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors font-medium">
                Logout
              </button>
            </form>
          @else
            <a href="{{ route('login') }}" class="px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors font-medium">
              Login
            </a>
            <a href="{{ route('register') }}" class="px-6 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 transition-all shadow-md font-medium">
              Register Now
            </a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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
