<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Recruiter Portal</title>

  {{-- Optional: Bootstrap base CSS --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

  {{-- Fonts & icons --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" referrerpolicy="no-referrer"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>

  {{-- Tailwind via Vite --}}
  @vite(['resources/css/app.css','resources/js/app.js'])

  <style>
    /* Full-bleed helper if you ever need it inside a constrained container */
    .full-bleed { margin-left: calc(50% - 50vw); margin-right: calc(50% - 50vw); }

    /* Footer must own its background and span the viewport */
    #hp-footer{
      position:relative; left:50%; right:50%;
      margin-left:-50vw; margin-right:-50vw; width:100vw;
      background:#0b1220; color:#cbd5e1; isolation:isolate;
    }

    /* Header pills */
    .nav-pill {
      @apply inline-flex items-center gap-2 px-3 py-1.5 rounded-full font-semibold text-slate-700 hover:text-slate-900
             bg-white/60 hover:bg-white ring-1 ring-slate-200/70 shadow-sm transition;
    }
    .nav-pill.active {
      @apply text-white bg-indigo-600 ring-indigo-600 shadow-indigo-500/30;
    }

    /* Glassy header */
    .navbar-wrap {
      @apply sticky top-0 z-50 bg-white/85 backdrop-blur border-b border-slate-200/60;
    }

    /* Mobile menu drawer */
    details.nav-drawer summary { list-style: none; }
    details.nav-drawer summary::-webkit-details-marker { display: none; }
  </style>

  @stack('styles')
</head>

<body class="min-h-screen flex flex-col bg-white font-sans text-slate-900">

  {{-- Header --}}
  @php
    $role        = auth()->check() ? (auth()->user()->role ?? 'user') : 'guest';
    $isCandidate = in_array($role, ['user','candidate','guest']);
    $isRecruiter = ($role === 'recruiter');   // ← recruiter only
    $isAdmin     = ($role === 'admin');       // ← admin separated

    $isJobs      = request()->routeIs('jobs.*');
    $isApps      = request()->routeIs('applications.*') || request()->routeIs('jobs.applications*');
    $isProfile   = request()->routeIs('candidates.*') || request()->routeIs('recruiter.profile');
    $isDash      = request()->routeIs('recruiters.dashboard');
    $isDashAdmin = request()->routeIs('admin.*') || request()->routeIs('admin.dashboard');
  @endphp

  <header class="navbar-wrap">
    <div class="w-full max-w-none px-4 md:px-8 h-16 flex items-center justify-between">

      {{-- Brand --}}
      <a href="{{ url('/') }}" class="brand-wrap">
        <span class="inline-grid place-items-center w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-fuchsia-500 text-white shadow">
          <i class="fa fa-briefcase"></i>
        </span>
        <div class="ms-2">
          <div class="brand-title">
            @if($isAdmin)
              Admin Console
            @elseif($isRecruiter)
              Recruiter Portal
            @else
              Apply for Jobs
            @endif
          </div>
          <div class="brand-sub hidden sm:block">
            @if($isAdmin)
              Platform management
            @elseif($isRecruiter)
              Hire globally, faster
            @else
              Discover overseas roles
            @endif
          </div>
        </div>
      </a>

      {{-- Desktop Nav --}}
      <nav class="hidden md:flex items-center gap-2">
        @if($isAdmin)
          <a href="{{ route('admin.dashboard') }}" class="nav-pill {{ $isDashAdmin ? 'active' : '' }}">
            <i class="fa fa-gauge-high"></i> Dashboard
          </a>
        @elseif($isRecruiter)
          <a href="{{ route('jobs.create') }}" class="nav-pill {{ request()->routeIs('jobs.create') ? 'active' : '' }}">
            <i class="fa fa-briefcase"></i> Jobs
          </a>
          <a href="{{ route('jobs.create') }}" class="nav-pill {{ request()->routeIs('jobs.create') ? 'active' : '' }}">
            <i class="fa fa-square-plus"></i> Post a Job
          </a>
          <a href="{{ route('recruiters.dashboard') }}" class="nav-pill {{ $isDash ? 'active' : '' }}">
            <i class="fa fa-chart-line"></i> Dashboard
          </a>
        @else
          <a href="{{ route('jobs.browse') }}" class="nav-pill {{ $isJobs ? 'active' : '' }}">
            <i class="fa fa-magnifying-glass"></i> Browse Jobs
          </a>
          <a href="{{ route('jobs.browse') }}" class="nav-pill {{ $isApps ? 'active' : '' }}">
            <i class="fa fa-folder-open"></i> My Applications
          </a>
          <a href="{{ route('candidates.dashboard') }}" class="nav-pill {{ $isProfile ? 'active' : '' }}">
            <i class="fa fa-user-circle"></i> Dashboard
          </a>
        @endif
      </nav>

      {{-- Desktop actions --}}
      <div class="hidden md:flex items-center gap-3">
        @auth
          @if($isRecruiter)
            <a href="{{ route('recruiters.profile.edit') }}" class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 font-semibold bg-white/70 hover:bg-white ring-1 ring-slate-200 text-slate-800">
              <i class="fa fa-user-gear"></i> Profile
            </a>
          @elseif($isCandidate)
            <a href="{{ route('candidates.profile') }}" class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 font-semibold bg-white/70 hover:bg-white ring-1 ring-slate-200 text-slate-800">
              <i class="fa fa-user"></i> Profile
            </a>
          @endif

          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow">
              <i class="fa fa-arrow-right-from-bracket"></i> Logout
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow">
            <i class="fa fa-right-to-bracket"></i> Sign In
          </a>
        @endauth
      </div>

      {{-- Mobile: summary toggler --}}
      <details class="nav-drawer md:hidden">
        <summary class="inline-flex items-center justify-center p-2 rounded-md text-slate-700 hover:bg-slate-100" aria-label="Open menu">
          <i class="fa fa-bars text-lg"></i>
        </summary>
        <div class="absolute left-0 right-0 mt-2 px-4">
          <div class="rounded-2xl bg-white/95 backdrop-blur ring-1 ring-slate-200 p-3 shadow-lg">
            {{-- Links --}}
            <div class="grid gap-2 mb-3">
              @if($isAdmin)
                <a href="{{ route('admin.dashboard') }}" class="nav-pill {{ $isDashAdmin ? 'active' : '' }}">
                  <i class="fa fa-gauge-high"></i> Dashboard
                </a>
              @elseif($isRecruiter)
                <a href="{{ route('jobs.create') }}" class="nav-pill {{ request()->routeIs('recruiter.jobs.create') ? 'active' : '' }}"><i class="fa fa-briefcase"></i> Jobs</a>
                <a href="{{ route('jobs.create') }}" class="nav-pill {{ request()->routeIs('jobs.create') ? 'active' : '' }}"><i class="fa fa-square-plus"></i> Post a Job</a>
                <a href="{{ route('recruiters.dashboard') }}" class="nav-pill {{ $isDash ? 'active' : '' }}"><i class="fa fa-chart-line"></i> Dashboard</a>
              @else
                <a href="{{ route('jobs.browse') }}" class="nav-pill {{ $isJobs ? 'active' : '' }}"><i class="fa fa-magnifying-glass"></i> Browse Jobs</a>
                <a href="{{ route('jobs.browse') }}" class="nav-pill {{ $isApps ? 'active' : '' }}"><i class="fa fa-folder-open"></i> My Applications</a>
                <a href="{{ route('candidates.profile') }}" class="nav-pill {{ $isProfile ? 'active' : '' }}"><i class="fa fa-user-circle"></i> Profile</a>
              @endif
            </div>
            {{-- Actions --}}
            <div class="grid gap-2">
              @auth
                @if($isRecruiter)
                  <a href="{{ route('recruiters.profile.edit') }}" class="btn-ghost"><i class="fa fa-user-gear"></i> Profile</a>
                @elseif($isCandidate)
                  <a href="{{ route('candidates.profile') }}" class="btn-ghost"><i class="fa fa-user"></i> Profile</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="btn-primary"><i class="fa fa-arrow-right-from-bracket"></i> Logout</button>
                </form>
              @else
                <a href="{{ route('login') }}" class="btn-primary"><i class="fa fa-right-to-bracket"></i> Sign In</a>
              @endauth
            </div>
          </div>
        </div>
      </details>

    </div>

    {{-- subtle gradient divider --}}
    <div class="h-px bg-gradient-to-r from-indigo-500/30 via-cyan-400/30 to-emerald-400/30"></div>
  </header>

  {{-- Page content --}}
  <main class="flex-1">
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('layouts.footer')

  @stack('scripts')
</body>
</html>
