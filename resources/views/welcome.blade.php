<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>HP Overseas Job Portal</title>

  {{-- Fonts + Tailwind via Vite --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  @vite('resources/css/app.css')

  {{-- Icons (optional) --}}
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer"/>

  <style>
    .feature-list li::before { content: "\2714"; margin-right: .5rem; color: #10b981; font-weight: 700; }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased">

  {{-- Header with Role + Login --}}
  @include('role')

  @php
    $role = auth()->check() ? (auth()->user()->role ?? 'guest') : 'guest';
  @endphp

  {{-- =====================  HERO  ===================== --}}
  <section class="relative min-h-[72vh] grid place-items-center pb-40 md:pb-52">
    <div class="absolute inset-0 -z-10 overflow-hidden">
      <div class="absolute inset-0 bg-cover bg-center"
           style="background-image:url('https://images.unsplash.com/photo-1521208917413-8e10345c6e16?ixlib=rb-4.0.3&q=80&fm=jpg&crop=entropy');"></div>
      <div class="absolute inset-0 bg-gradient-to-b from-blue-900/85 via-blue-900/75 to-blue-900/80"></div>
      <div class="absolute -top-40 -left-40 w-[36rem] h-[36rem] rounded-full bg-indigo-400/30 blur-3xl"></div>
      <div class="absolute -bottom-52 -right-52 w-[40rem] h-[40rem] rounded-full bg-cyan-400/25 blur-3xl"></div>
    </div>

    <div class="relative z-10 px-6 md:px-12 text-center max-w-5xl">
      <h1 class="text-4xl md:text-6xl font-extrabold leading-tight tracking-tight text-white [text-shadow:0_2px_10px_rgba(0,0,0,.5)]">
        Gateway to
        <span class="bg-clip-text text-transparent bg-gradient-to-r from-amber-300 via-white to-cyan-200">
          Global Opportunities
        </span>
      </h1>

      <p class="mt-4 text-lg md:text-2xl text-white/90 [text-shadow:0_1px_6px_rgba(0,0,0,.45)]">
        AI-powered platform connecting Himachali talent with overseas employment opportunities
      </p>

      {{-- Role-aware CTAs --}}
      <div class="mt-8 md:mt-12 flex flex-col md:flex-row gap-4 justify-center">
        @guest
          <a href="{{ route('register.form') }}" class="btn-primary ring-glow">
            <i class="fa fa-user"></i><span>Find Jobs Abroad</span>
          </a>
          <a href="{{ route('recruiters.register') }}" class="btn-secondary">
            <i class="fa fa-handshake"></i><span>For Recruitment Agents</span>
          </a>
        @else
          @if($role === 'user' || $role === 'candidate')
            <a href="{{ route('jobs.browse') }}" class="btn-primary ring-glow">
              <i class="fa fa-magnifying-glass"></i><span>Browse Jobs</span>
            </a>
            <a href="{{ route('candidates.dashboard') }}" class="btn-secondary">
              <i class="fa fa-gauge-high"></i><span>Candidate Dashboard</span>
            </a>
          @elseif($role === 'recruiter')
            <a href="{{ route('jobs.create') }}" class="btn-primary ring-glow">
              <i class="fa fa-square-plus"></i><span>Post a Job</span>
            </a>
            <a href="{{ route('recruiters.dashboard') }}" class="btn-secondary">
              <i class="fa fa-chart-line"></i><span>Recruiter Dashboard</span>
            </a>
          @elseif($role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="btn-primary ring-glow">
              <i class="fa fa-shield"></i><span>Admin Dashboard</span>
            </a>
            <a href="{{ route('login') }}" class="btn-secondary">
              <i class="fa fa-right-to-bracket"></i><span>Switch Account</span>
            </a>
          @endif
        @endguest
      </div>
    </div>
  </section>

  {{-- =====================  FLOATING METRICS RIBBON  ===================== --}}
  <div class="relative z-30 -mt-16 md:-mt-24">
    <div class="max-w-7xl mx-auto px-6 md:px-8">
      <div class="relative overflow-hidden rounded-2xl bg-white/90 backdrop-blur-2xl
            ring-1 ring-white/40 shadow-[0_20px_50px_rgba(2,6,23,0.25)]">
        <div class="pointer-events-none absolute inset-0 rounded-2xl shadow-[0_0_60px_20px_rgba(255,255,255,0.35)]"></div>

        <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-slate-200/40">
          {{-- Registered Candidates --}}
          <div class="stat-cell">
            <div class="icon-pill from-blue-100 to-indigo-100 text-blue-600">
              <i class="fa fa-users"></i>
            </div>
            <div class="stat-num text-slate-900 font-bold">
              <span class="counter" data-target="{{ number_format($totalCandidates) }}">0</span>+
            </div>
            <div class="stat-label text-slate-600">Registered Candidates</div>
          </div>

          {{-- Jobs Posted (active) --}}
          <div class="stat-cell">
            <div class="icon-pill from-emerald-100 to-teal-100 text-emerald-600">
              <i class="fa fa-briefcase"></i>
            </div>
            <div class="stat-num text-emerald-700 font-bold">
              <span class="counter" data-target="{{ number_format($activeJobs) }}">0</span>+
            </div>
            <div class="stat-label text-slate-600">Jobs Posted</div>
          </div>

          {{-- Successful Placements --}}
          <div class="stat-cell">
            <div class="icon-pill from-amber-100 to-orange-100 text-amber-600">
              <i class="fa fa-check-double"></i>
            </div>
            <div class="stat-num text-amber-700 font-bold">
              <span class="counter" data-target="{{ $stats['placements'] ?? 0 }}">0</span>+
            </div>
            <div class="stat-label text-slate-600">Successful Placements</div>
          </div>

          {{-- Match Accuracy --}}
          <div class="stat-cell">
            <div class="icon-pill from-violet-100 to-fuchsia-100 text-violet-600">
              <i class="fa fa-bullseye"></i>
            </div>
            <div class="stat-num text-indigo-700 font-bold">
              {{ number_format((float)$matchAccuracy, 1) }}<span class="align-top text-base">%</span>
            </div>
            <div class="stat-label text-slate-600">Match Accuracy</div>
          </div>
        </div>

      </div>
    </div>
  </div>

  {{-- =====================  CHOOSE YOUR PORTAL  ===================== --}}
  <section id="portals" class="relative section-cap max-w-7xl mx-auto px-6 md:px-8 pt-24 md:pt-32 pb-16">
    <div class="text-center mb-12">
      <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight">
        Choose Your <span class="text-gradient">Portal</span>
      </h2>
    </div>

    <div class="grid md:grid-cols-3 gap-8 md:gap-12">
      {{-- Job Seekers --}}
      <article class="card-portal group reveal-up">
        <div class="icon-bubble from-indigo-100 to-indigo-50 text-indigo-600">
          <i class="fa fa-user text-2xl"></i>
        </div>
        <h5 class="card-title">Job Seekers</h5>
        <p class="card-sub">Create your profile, browse opportunities, and get AI-powered job matches</p>
        <ul class="feature-list">
          <li>Smart job matching</li>
          <li>Resume builder</li>
          <li>Interview preparation</li>
          <li>Application tracking</li>
        </ul>
        <a href="{{ route('register.form') }}" class="btn-portal">
          Start as Job Seeker <i class="fa fa-arrow-right ml-1"></i>
        </a>
      </article>

      {{-- Recruitment Agents --}}
      <article class="card-portal group reveal-up">
        <div class="icon-bubble from-emerald-100 to-emerald-50 text-emerald-600">
          <i class="fa fa-handshake text-2xl"></i>
        </div>
        <h5 class="card-title">Recruitment Agents</h5>
        <p class="card-sub">Access qualified candidates and manage recruitment workflows efficiently</p>
        <ul class="feature-list">
          <li>Candidate database</li>
          <li>Advanced search filters</li>
          <li>Communication tools</li>
          <li>Performance analytics</li>
        </ul>
        <a href="{{ route('recruiters.register') }}" class="btn-portal">
          Join as Agent <i class="fa fa-arrow-right ml-1"></i>
        </a>
      </article>

      {{-- Overseas Employers — hidden as requested --}}
      {{-- @if(false)
      <article class="card-portal group reveal-up">
        ...
      </article>
      @endif --}}
    </div>
  </section>

  {{-- =====================  CTA BAND  ===================== --}}
  <section class="relative py-14">
    <div class="absolute inset-x-0 -z-10 h-24 -mt-10 bg-gradient-to-t from-slate-100 to-transparent"></div>
    <div class="max-w-6xl mx-auto px-6 md:px-8">
      <div class="cta-gradient rounded-2xl p-8 md:p-10 flex flex-col md:flex-row items-start md:items-center gap-6">
        <div class="flex-1">
          <h3 class="text-2xl md:text-3xl font-extrabold">Ready to explore opportunities worldwide?</h3>
          <p class="text-slate-600 mt-1">Create an account in under a minute and start applying today.</p>
        </div>
        <div class="flex gap-3">
          @guest
            <a href="{{ route('register.form') }}" class="btn-primary">
              <i class="fa fa-rocket"></i> Start for free
            </a>
            <a href="{{ route('login') }}" class="btn-secondary">
              <i class="fa fa-box-arrow-in-right"></i> Sign in
            </a>
          @else
            @if($role === 'user' || $role === 'candidate')
              <a href="{{ route('jobs.browse') }}" class="btn-primary">
                <i class="fa fa-magnifying-glass"></i> Browse Jobs
              </a>
              <a href="{{ route('candidates.dashboard') }}" class="btn-secondary">
                <i class="fa fa-gauge-high"></i> Dashboard
              </a>
            @elseif($role === 'recruiter')
              <a href="{{ route('jobs.create') }}" class="btn-primary">
                <i class="fa fa-square-plus"></i> Post a Job
              </a>
              <a href="{{ route('recruiters.dashboard') }}" class="btn-secondary">
                <i class="fa fa-chart-line"></i> Dashboard
              </a>
            @elseif($role === 'admin')
              <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                <i class="fa fa-shield"></i> Admin
              </a>
              <a href="{{ route('login') }}" class="btn-secondary">
                <i class="fa fa-arrow-right-from-bracket"></i> Switch
              </a>
            @endif
          @endguest
        </div>
      </div>
    </div>
  </section>

  {{-- Footer --}}
  @include('footer')

  {{-- Counters + reveal-on-scroll --}}
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // counters
      const counters = document.querySelectorAll('.counter');
      const animateCounter = (el) => {
        const target = +el.dataset.target;
        let n = 0;
        const step = Math.max(1, Math.round(target / 60));
        const iv = setInterval(() => {
          n += step;
          if (n >= target) { n = target; clearInterval(iv); }
          el.textContent = n.toLocaleString();
        }, 16);
      };
      const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => {
          if (e.isIntersecting) { animateCounter(e.target); counterObserver.unobserve(e.target); }
        });
      }, { threshold: 0.4 });
      counters.forEach(c => counterObserver.observe(c));

      // reveal-up
      const revealItems = document.querySelectorAll('.reveal-up');
      if (revealItems.length) {
        const revealObserver = new IntersectionObserver((entries) => {
          entries.forEach(e => {
            if (e.isIntersecting) {
              e.target.classList.add('is-visible');
              revealObserver.unobserve(e.target);
            }
          });
        }, { rootMargin: '0px 0px -10% 0px', threshold: 0.15 });
        revealItems.forEach(el => revealObserver.observe(el));
      }
    });
  </script>
</body>
</html>
