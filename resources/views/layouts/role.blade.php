<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HP Overseas Job Portal - {{ ucfirst(Auth::user()->role ?? 'User') }}</title>

    {{-- Tailwind + app JS (if any) via Vite --}}
    @vite(['resources/css/app.css','resources/js/app.js'])

    {{-- Page-level styles pushed with @push('styles') --}}
    @stack('styles')
</head>
<body class="font-sans antialiased flex flex-col app-bg min-h-app overflow-x-clip">

    {{-- Common Role Header --}}
    <header class="bg-white/90 backdrop-blur shadow px-8 py-4 sticky top-0 z-50">
      <style>
        /* Fallback so the logout button is always visible even if utilities collide */
        .btn-logout{
          background: linear-gradient(90deg,#ef4444,#dc2626); /* red-500 → red-600 */
        }
        .btn-logout:hover{ filter: brightness(1.05); }
      </style>

      <div class="relative flex items-center justify-between">
        {{-- Left: Logo + Title --}}
        <div class="flex items-center gap-4">
          <img src="{{ asset('images/hp-gov-logo.png') }}" alt="HP Logo" class="h-16 rounded">
          <div>
            <h1 class="text-2xl font-bold text-blue-800 tracking-wide">HP Overseas Job Portal</h1>
            <p class="text-sm text-gray-600 font-medium">Government of Himachal Pradesh</p>
          </div>
        </div>

        {{-- Right: Logout only --}}
        <form method="POST" action="{{ route('logout') }}" class="z-10">
          @csrf
          <button type="submit"
            class="btn-logout inline-flex items-center gap-2 px-5 py-2.5 rounded-full
                   text-white font-semibold text-base shadow-lg ring-2 ring-red-700/20
                   hover:shadow-xl transition focus:outline-none focus:ring-4 focus:ring-red-400/30">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2v-1m0-10V5a2 2 0 012-2h4a2 2 0 012 2v1"/>
            </svg>
            Logout
          </button>
        </form>

        <div class="pointer-events-none absolute inset-0 -z-10"></div>
      </div>
    </header>

    <main class="flex-1 px-10 py-5">
      @yield('content')
    </main>

    <script>
      window.routes = {
        userRegister: "{{ route('register.form') }}",
        recruiterRegister: "{{ route('recruiters.register') }}"
      };
    </script>
    <script src="{{ asset('js/role-handler.js') }}"></script>

    {{-- Page-level scripts pushed with @push('scripts') --}}
    @stack('scripts')
</body>
</html>
