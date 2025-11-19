{{-- Header (glass, sticky) --}}
{{-- Overlap-proof styles for this header only --}}
<style>
  /* Container */
  .navbar-glass{ position:sticky; top:0; z-index:50; background:rgba(255,255,255,.88); backdrop-filter:blur(10px); border-bottom:1px solid rgba(100,116,139,.25); }

  /* Brand */
  .brand-wrap{
    display:flex; align-items:center; gap:.75rem; min-width:0; /* allow truncation */
    text-decoration:none; color:inherit;
  }
  .brand-wrap img{ flex:0 0 auto; } /* never shrink logo */
  .brand-title{ font-weight:800; line-height:1.1; white-space:nowrap; }
  .brand-sub{ font-size:.8125rem; color:#64748b; white-space:nowrap; }

  /* Login / Dashboard button */
  .btn-login{
    display:inline-flex; align-items:center; white-space:nowrap; line-height:1;
    padding:.5rem .875rem; border-radius:.75rem; font-weight:600;
    background:#111827; color:#fff; box-shadow:0 8px 18px rgba(2,6,23,.12);
  }
  /* Don’t rely on gap: give the icon explicit margin so it never overlaps text */
  .btn-login i{
    display:inline-block; width:1.1rem; height:1.1rem; margin-right:.5rem; flex:0 0 auto;
  }

  /* Role selector */
  .role-select{ position:relative; }
  .select-modern{
    appearance:none; padding:.5rem 2.25rem .5rem .75rem; /* right pad for trailing icon */
    border-radius:.75rem; border:1px solid #e2e8f0; background:#fff; font-weight:600;
  }
  .role-select .fa{
    position:absolute; right:.75rem; top:50%; transform:translateY(-50%);
    color:#64748b; pointer-events:none;
  }
</style>

<nav class="navbar-glass">
  <div class="mx-auto max-w-7xl px-4 md:px-6 h-16 md:h-20 flex items-center justify-between gap-4">

    {{-- Brand --}}
    <a href="{{ url('/') }}" class="brand-wrap">
      <img src="{{ asset('images/hp-gov-logo.png') }}" alt="Gov of HP" class="h-10 w-auto rounded-sm bg-white/80 ring-1 ring-slate-200/70 p-1">
      <div class="leading-tight min-w-0">
        <div class="brand-title truncate">HP Overseas Job Portal</div>
        <div class="brand-sub truncate">Government of Himachal Pradesh</div>
      </div>
    </a>

    {{-- Right controls --}}
    <div class="flex items-center gap-3">
      {{-- Role selector (guest only) --}}
      @guest
      <div class="role-select relative">
        <label for="roleSelect" class="sr-only">Select role</label>
        <select id="roleSelect" class="select-modern" aria-label="Select role">
          <option value="candidate">Candidate</option>
          <option value="recruiter">Recruitment Agent</option>
          <option value="admin">Admin</option>
        </select>
        <i class="fa fa-user-gear"></i>
      </div>
      @endguest

      {{-- Login / Dashboard --}}
      @guest
        {{-- make login RELATIVE (no leading slash) --}}
        @php $loginRel = ltrim(route('login', [], false), '/'); @endphp
        <a id="loginBtn" href="{{ $loginRel }}" class="btn-login">
          <i class="fa fa-right-to-bracket"></i><span>Login</span>
        </a>
      @else
        @php
          $role = auth()->user()->role ?? 'user';
          $dashRel = match ($role) {
            'recruiter' => ltrim(route('recruiter.dashboard', [], false), '/'),
            'admin'     => ltrim(route('admin.dashboard', [], false), '/'),
            default     => ltrim(route('candidates.dashboard', [], false), '/'),
          };
        @endphp
        <a href="{{ $dashRel }}" class="btn-login">
          <i class="fa fa-gauge-high"></i><span>Dashboard</span>
        </a>
      @endguest
    </div>
  </div>
</nav>

{{-- Map role -> login URL (guest only) --}}
@guest
<script>
(() => {
  // Use RELATIVE paths so they respect <base href> and subfolders
  const baseLoginRel = "{{ ltrim(route('login', [], false), '/') }}"; // "login"

  const routes = {
    candidate: baseLoginRel,                   // login
    recruiter: baseLoginRel + '?role=recruiter',
    admin:     baseLoginRel + '?role=admin',
  };

  const sel = document.getElementById('roleSelect');
  const btn = document.getElementById('loginBtn');

  const apply = () => {
    const key = sel && routes[sel.value] ? sel.value : 'candidate';
    if (btn) btn.href = routes[key]; // stays relative
    localStorage.setItem('hp_role', key);
  };

  const saved = localStorage.getItem('hp_role');
  if (sel && saved && routes[saved]) sel.value = saved;

  apply();
  sel && sel.addEventListener('change', apply, { passive: true });
})();
</script>
@endguest
