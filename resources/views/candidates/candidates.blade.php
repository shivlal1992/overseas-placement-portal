@extends('layouts.role')

@push('styles')
<style>
  :root{
    --ink:#0f172a;          /* headings */
    --muted:#6b7280;        /* secondary text */
    --card:#ffffff;         /* surfaces */
    --bd:rgba(15,23,42,.08);/* borders */
    --accent:#2563eb;       /* indigo-600 */
    --accent-700:#1d4ed8;   /* hover */
    --accent-50:#eef2ff;    /* very light */
  }

  /* Calm background (no heavy gradients) */
  .dash-surface::before{
    content:""; position:fixed; inset:0; z-index:-1;
    background:linear-gradient(180deg,#f8fafc 0%, #ffffff 85%);
  }

  /* Cards / wrappers */
  .glass{background:var(--card);border:1px solid var(--bd);border-radius:16px;box-shadow:0 8px 24px rgba(2,6,23,.06);}
  .g-border{position:relative;border-radius:18px;}
  .g-border::before{content:'';position:absolute;inset:0;border-radius:18px;pointer-events:none;box-shadow:0 0 0 1px rgba(37,99,235,.08) inset;}

  /* Header CTA placement (unchanged) */
  .header-card{position:relative;}
  .header-card .apply-now{position:absolute!important;top:1rem!important;right:1rem!important;left:auto!important;z-index:30;}

  /* Buttons (reuse your class names) */
  .btn{display:inline-flex;align-items:center;gap:.5rem;font-weight:600;border-radius:12px;padding:.6rem 1rem;transition:.15s ease;}
  .btn-ghost{background:#fff;color:var(--ink);border:1px solid #e5e7eb;}
  .btn-ghost:hover{background:#f8fafc;}
  .btn-dark{background:#111827;color:#fff;}
  .btn-dark:hover{background:#0b1220;}
  .btn-grad{background:var(--accent);color:#fff;box-shadow:0 8px 16px rgba(37,99,235,.25);}
  .btn-grad:hover{background:var(--accent-700);}

  /* KPI cards – unified look */
  .kpi{ text-align:center; padding:18px; border:1px solid #e5e7eb; background:#fff; border-radius:14px; }
  .kpi .num{ font-size:30px; font-weight:800; color:var(--ink); }
  .kpi .lbl{ margin-top:6px; font-size:13px; color:var(--muted); }
  .kpi-1,.kpi-2,.kpi-3,.kpi-4{ background:#fff; border-color:#e5e7eb; }

  /* Chips – neutral single accent */
  .chip{display:inline-block;padding:.35rem .6rem;font-size:.72rem;font-weight:600;border-radius:999px;border:1px solid #e5e7eb;background:#fff;color:var(--ink);}
  .chip-ok,.chip-warn{border-color:rgba(37,99,235,.25);background:var(--accent-50);color:#1e293b;}

  /* Progress bar */
  .bar{height:.45rem;border-radius:9999px;background:#e5e7eb;}
  .bar>span{display:block;height:100%;border-radius:inherit;background:var(--accent);}

  /* Skeletons */
  .skeleton{position:relative;overflow:hidden;background:#f1f5f9;border-radius:.5rem;}
  .skeleton::after{content:"";position:absolute;inset:0;transform:translateX(-100%);
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.65),transparent);
    animation:shimmer 1.5s infinite;}
  @keyframes shimmer{100%{transform:translateX(100%)}}

  /* Small utilities */
  .text-ink{color:var(--ink)} .muted{color:var(--muted)}
</style>
@endpush

@section('content')
@php
  $candidate = $user ?? Auth::user();
  $pc = isset($profileCompletion) ? max(0, min(100, (int)$profileCompletion)) : 0;
  $ss = $sectionStatus ?? ['basic'=>false,'work'=>false,'skills'=>false,'docs'=>false];
@endphp

<div class="dash-surface">
  <div class="mx-auto w-full max-w-7xl px-4 py-6 space-y-6">

    {{-- ===== HEADER ===== --}}
    <section class="g-border header-card">
      <div class="glass p-6">
        <a href="{{ route('jobs.browse') }}" class="apply-now btn btn-grad">Apply Now</a>

        <div class="grid gap-6 md:grid-cols-2 md:items-center">
          {{-- LEFT: identity --}}
          <div class="flex items-center gap-4">
            @if($candidate && $candidate->profile_image)
              <img src="{{ asset('storage/' . $candidate->profile_image) }}" class="h-20 w-20 rounded-2xl object-cover ring-2 ring-white shadow" alt="Profile photo">
            @else
              <img src="{{ asset('images/avatar.png') }}" class="h-20 w-20 rounded-2xl object-cover ring-2 ring-white shadow" alt="Profile photo">
            @endif

            <div>
              <div class="flex items-center gap-2">
                <h1 class="text-xl font-extrabold tracking-tight text-ink">
                  {{ $candidate?->first_name ?? 'Candidate' }} {{ $candidate?->last_name ?? '' }}
                </h1>
                <a href="{{ route('candidates.profile.edit') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white ring-1 ring-slate-200 hover:text-indigo-600" title="Edit Profile" aria-label="Edit Profile">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16.862 3.487l3.651 3.651m-9.193 9.193l-4.32.669.669-4.32 8.845-8.845a1.875 1.875 0 112.651 2.651L10.66 16.33z"/>
                  </svg>
                </a>
                <a href="{{ route('candidates.profile') }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white ring-1 ring-slate-200 hover:text-slate-800" title="View Profile" aria-label="View Profile">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                    <circle cx="12" cy="12" r="3" stroke-width="2"/>
                  </svg>
                </a>
              </div>

              <p class="text-sm muted">{{ $candidate?->email ?? $candidate?->email_id ?? '—' }}</p>
              <div class="mt-1 flex flex-wrap items-center gap-2">
                <span class="chip chip-ok">✓ Profile Complete</span>
                <span class="text-xs muted">
                  Last updated: {{ $candidate?->updated_at ? $candidate->updated_at->diffForHumans() : 'N/A' }}
                </span>
              </div>
            </div>
          </div>
          {{-- RIGHT: reserved --}}
        </div>
      </div>
    </section>

    {{-- ===== KPI STRIP ===== --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      <div class="kpi kpi-1">
        <div class="num">{{ $activeApplicationsCount }}</div>
        <div class="lbl">Active Applications</div>
      </div>
      <div class="kpi kpi-2">
        <div class="num">{{ $profileViews }}</div>
        <div class="lbl">Profile Views</div>
      </div>
      <div class="kpi kpi-3">
        <div class="num">{{ $matchScore !== null ? $matchScore.'%' : '—' }}</div>
        <div class="lbl">Match Score</div>
      </div>
      <div class="kpi kpi-4">
        <div class="num">{{ $interviewsScheduled }}</div>
        <div class="lbl">Interviews Scheduled</div>
      </div>
    </section>

    {{-- ===== BODY GRID ===== --}}
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
      {{-- LEFT rail --}}
      <div class="space-y-6 lg:col-span-2">

        {{-- AI Recommendations --}}
        <div class="g-border">
          <div class="glass p-6">
            <div class="mb-4 flex items-center justify-between">
              <h2 class="text-lg font-bold text-ink">AI Job Recommendations</h2>
              <a href="{{ route('candidate.recommendations.browse') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                Browse All
              </a>
            </div>

            {{-- Filters --}}
            <form id="recFiltersForm" class="mb-5 flex flex-wrap items-center gap-3" action="#" method="GET">
              <input id="recRole" name="role" type="text" value="" placeholder="Filter by role…"
                     class="w-44 flex-shrink-0 rounded-full border border-slate-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" autocomplete="off" />

              <div class="relative">
                <input id="recCountry" name="country" type="text" list="recCountryList" placeholder="Any Country"
                       class="w-52 flex-shrink-0 rounded-full border border-slate-200 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" autocomplete="off" />
                <datalist id="recCountryList">
                  <option value="Any Country"></option>
                  @foreach (config('countries') as $code => $name)
                    <option value="{{ $name }} ({{ $code }})"></option>
                    <option value="{{ $code }}"></option>
                    <option value="{{ $name }}"></option>
                  @endforeach
                </datalist>
              </div>

              <input id="recMin" name="min" type="number" placeholder="Min salary"
                     class="w-28 rounded-full border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />
              <input id="recMax" name="max" type="number" placeholder="Max salary"
                     class="w-28 rounded-full border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500" />

              <button id="recApply" type="button" class="btn btn-grad px-6 py-2 text-sm">Apply</button>
              <button id="recClear" type="button" class="btn btn-ghost px-5 py-2 text-sm">Clear</button>
            </form>

            {{-- Recommendations container --}}
            <div id="jobRecs" class="space-y-4">
              <p class="muted text-sm">Loading recommendations...</p>
              @for ($i = 0; $i < 4; $i++)
                <div class="rounded-xl border border-slate-200 p-5">
                  <div class="h-5 w-2/3 skeleton mb-2"></div>
                  <div class="h-4 w-1/2 skeleton mb-4"></div>
                  <div class="flex gap-2">
                    <div class="h-6 w-16 skeleton rounded"></div>
                    <div class="h-6 w-14 skeleton rounded"></div>
                    <div class="h-6 w-20 skeleton rounded"></div>
                  </div>
                </div>
              @endfor
            </div>
          </div>
        </div>

        {{-- Recent Applications --}}
        <div class="g-border">
          <div class="glass p-6">
            <div class="mb-4 flex items-center justify-between">
              <!-- <h2 class="text-lg font-bold text-ink">Recent Applications</h2>
              <a href="{{ route('jobs.browse') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Find More Jobs</a> -->
<h2 class="text-lg font-bold text-ink">Recent Applications</h2>

<div class="flex items-center gap-4">
    <a href="{{ route('candidate.application.list') }}"
       class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">
       Application Status
    </a>

    <a href="{{ route('jobs.browse') }}"
       class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">
       Find More Jobs
    </a>
</div>

            </div>

            @forelse($recentApplications as $app)
              @php
                $jobTitle = $app->jobPost?->job_title ?? 'Job';
                $company  = $app->jobPost?->company_name ?? '';
                // single neutral accent badge
                $badge = 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200';
                $status = ucfirst(strtolower($app->status ?? 'submitted'));
              @endphp
              <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between border rounded-xl p-4 mb-3 bg-white/60">
                <div>
                  <div class="font-semibold text-ink">{{ $jobTitle }}</div>
                  <div class="text-sm muted">{{ $company }}</div>
                </div>
                <!-- shiv15/11/2025 -->
                <span class="self-start rounded-md px-3 py-1 text-sm font-semibold {{ $badge }}">
                  {{ $status }}
                </span>
<!-- <button 
  onclick="showApplicationInfo(
      '{{ $jobTitle }}',
      '{{ $company }}',
      '{{ $app->status }}',
      '{{ $app->id }}',
      '{{ $app->candidate_decision ?? 'pending' }}'
  )"
  class="self-start rounded-md px-3 py-1 text-sm font-semibold {{ $badge }} cursor-pointer">
    {{ $status }}
</button> -->


              </div>
            @empty
              <p class="muted">You haven’t applied to any jobs yet.</p>
            @endforelse
          </div>
        </div>

        <!-- /shiv -->
<!-- Application Details Modal -->
<div id="applicationModal"
     class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
  <div class="bg-white rounded-xl p-6 w-full max-w-lg shadow-xl relative">

    <!-- Close Button -->
    <button onclick="closeAppModal()"
            class="absolute right-3 top-3 text-gray-600 hover:text-black text-xl">
      &times;
    </button>

    <h2 class="text-xl font-bold text-ink mb-3">Application Details</h2>

    <div id="modalContent" class="space-y-3 text-sm"></div>
  </div>
</div>
<!-- shiv -->
        
      </div>

      {{-- RIGHT rail --}}
      <div class="space-y-6">
        {{-- Profile Completion --}}
        <div class="g-border">
          <div class="glass p-6">
            <h2 class="mb-4 font-bold text-ink">Profile Completion</h2>

            <div class="bar mb-2"><span style="width: {{ $pc }}%"></span></div>
            <p class="text-sm muted">Progress: <b>{{ $pc }}%</b></p>

            <ul class="mt-3 space-y-1 text-sm text-ink">
              <li>{!! $ss['basic']  ? '<span class="chip chip-ok">Done</span>' : '<span class="chip chip-warn">Pending</span>' !!} <b>Basic Info</b></li>
              <li>{!! $ss['work']   ? '<span class="chip chip-ok">Done</span>' : '<span class="chip chip-warn">Pending</span>' !!} <b>Work Experience</b></li>
              <li>{!! $ss['skills'] ? '<span class="chip chip-ok">Done</span>' : '<span class="chip chip-warn">Pending</span>' !!} <b>Skills Assessment</b></li>
              <li>{!! $ss['docs']   ? '<span class="chip chip-ok">Done</span>' : '<span class="chip chip-warn">Pending</span>' !!} <b>Documents</b></li>
            </ul>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
              <a href="{{ route('candidates.resume.preview') }}" class="btn btn-ghost w-full text-center">Preview Resume</a>
              <a href="{{ route('candidates.downloadMyResume') }}" class="btn btn-dark w-full text-center">📄 Download Resume</a>
            </div>
          </div>
        </div>

        {{-- Recent Messages --}}
        <div class="g-border">
          <div class="glass p-6">
            <div class="flex items-center justify-between mb-4">
              <h2 class="font-bold text-ink">Recent Messages</h2>
              @if(!empty($unreadCount) && $unreadCount > 0)
                <span class="text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded-full ring-1 ring-indigo-200">
                  {{ $unreadCount }} unread
                </span>
              @endif
            </div>

            <ul class="space-y-3">
              @forelse($recentMessages as $m)
                <li class="p-3 border rounded-lg bg-white/60">
                  <b>
                    @if($m->type === 'job_match')
                      New Opportunity
                      @if($m->jobPost)
                        – {{ $m->jobPost->job_title }}
                      @endif
                    @else
                      {{ optional($m->sender)->first_name }} {{ optional($m->sender)->last_name }}
                    @endif
                  </b>
                  @if($m->subject)
                    – {{ $m->subject }}
                  @endif
                  <span class="text-gray-400 text-xs">{{ $m->created_at->diffForHumans() }}</span>
                </li>
              @empty
                <li class="p-3 border rounded-lg text-gray-500 bg-white/60">
                  No messages yet.
                </li>
              @endforelse
            </ul>

            <a href="{{ route('messages.inbox') ?? '#' }}" class="text-indigo-600 text-sm mt-3 block">
              View All Messages
            </a>
          </div>
        </div>

        {{-- Quick Actions --}}
        <div class="g-border">
          <div class="glass p-6">
            <h2 class="font-bold text-ink mb-4">Quick Actions</h2>
            <div class="flex flex-col gap-3">
              <a href="{{ route('jobs.browse') }}" class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <span class="flex items-center gap-2">🔎 <span>Browse All Jobs</span></span>
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
              </a>

              <a href="{{ route('candidates.resume.preview') }}" class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <span class="flex items-center gap-2">📄 <span>Resume Builder</span></span>
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
              </a>

              <a href="#" class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                <span class="flex items-center gap-2">🎤 <span>Interview Prep</span></span>
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"/></svg>
              </a>

              <a href="{{ route('grievance.form') }}"
   class="inline-flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
  <span class="flex items-center gap-2">📊 <span>Grievance Submit</span></span>
  <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
    <path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414L12.414 10l-3.707 3.293a1 1 0 01-1.414 0z"/>
  </svg>
</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    @include('layouts.footer')
  </div>
</div>
@endsection

@push('scripts')
<script>
/* === Inline loader for AI recs (same logic; neutral visuals) === */
document.addEventListener('DOMContentLoaded', async () => {
  const box = document.getElementById('jobRecs');
  if (!box || box.dataset.loaded === '1') return;
  box.dataset.loaded = '1';

  const fetchUrl = "{{ route('candidate.recommendations.json') }}?k=10";

  // filters
  const fCountry = document.getElementById('recCountry') || document.querySelector('[name="country"]');
  const fRole    = document.getElementById('recRole')    || document.querySelector('[name="role"]');
  const fSalary  = document.getElementById('recSalary')  || document.querySelector('[name="salary"]');
  const fMin     = document.getElementById('recMin')     || document.querySelector('[name="min"]');
  const fMax     = document.getElementById('recMax')     || document.querySelector('[name="max"]');
  const fClear   = document.getElementById('recClear');
  const fApply   = document.getElementById('recApply');

  const COUNTRY_BY_CODE = @json(config('countries'));
  const CODE_BY_NAME = Object.fromEntries(Object.entries(COUNTRY_BY_CODE).map(([c,n]) => [n.toLowerCase(), c]));
  const normalizeCountryToken = (input) => {
    if (!input) return '';
    const s = String(input).trim(), uc = s.toUpperCase();
    if (COUNTRY_BY_CODE[uc]) return uc;
    const fromName = CODE_BY_NAME[s.toLowerCase()];
    if (fromName) return fromName;
    return uc.length === 2 ? uc : '';
  };
  const lc = (s)=> (s ?? '').toString().toLowerCase().trim();
  function normalizeSalaryToMonthly(min,max,per){
    if (min==null && max==null) return [null,null];
    const p = (per || '').toString().toLowerCase();
    const toM = (v)=> {const n=Number(v); if(!isFinite(n)) return null; return p.includes('year') ? Math.round(n/12) : n;};
    return [toM(min), toM(max)];
  }
  const esc=(s)=> (s??'').toString().replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
  const normScore=(r)=>{ if(r==null) return null; const n=typeof r==='number'?r:parseFloat(r); if(isNaN(n)) return null; const p=n<=1?Math.round(n*100):Math.round(n); return Math.max(0,Math.min(100,p)); };
  console.log("Testing normScore:", normScore(0.98), normScore(98));
  const pick=(o,k,f=null)=>{for(const x of k){if(o && o[x]!=null) return o[x]} return f};
  const parseSkills=(row)=>{ const raw=pick(row,['skills','job_skills','skills_required','requirements'],[]); if(Array.isArray(raw)) return raw.map(String).map(s=>s.trim()).filter(Boolean); return (''+raw).split(/[,\n]/).map(s=>s.trim()).filter(Boolean); };
  const joinLoc=(row)=> row.location || [row.city,row.state,row.country].filter(Boolean).join(', ');
  const fmtNum=(x)=> (x??'').toString().replace(/\B(?=(\d{3})+(?!\d))/g,',');
  const fmtSalary=(row)=>{ const mi=pick(row,['salary_min','min_salary']), ma=pick(row,['salary_max','max_salary']); const per=(row.salary_period||'').toString().trim(); if(mi==null && ma==null) return ''; const p=[mi,ma].filter(v=>v!=null).map(fmtNum).join(' - '); return `$ ${p}${per ? ' '+per.toUpperCase() : ''}`; };
  const parseDate=(v)=>{ if(!v) return null; const d=new Date(v); return isNaN(d)?null:d; };
  const fmtPosted=(row)=>{ const iso=pick(row,['posted_at','created_at','postedAt','createdAt']); const d=parseDate(iso); return d ? `Posted ${d.toLocaleDateString()}` : ''; };

  // Always fetch fresh; only fall back to __RECS if fetch fails
let source = null;
try {
  const freshUrl = fetchUrl + (fetchUrl.includes('?') ? '&' : '?') + 't=' + Date.now();
  const res = await fetch(freshUrl, {
    cache: 'no-store',
    headers: { 'Accept': 'application/json' }
  });
  if (!res.ok) throw new Error('Bad response: ' + res.status);
  const data = await res.json();
  source = Array.isArray(data.results) ? data.results : (Array.isArray(data) ? data : []);
} catch (e) {
  console.error(e);
  // fallback to server hydration only if fetch failed
  source = [];
}

  const CLOSED = new Set(['closed','filled','inactive','archived']);
  const HIDE_APP_STAT = new Set(['hired']);

  let items = source.map(r => {
    const id = r.job_id ?? r.id ?? null;
    const dt = parseDate(pick(r,['posted_at','created_at','postedAt','createdAt']));
    return { ...r,
      _id:id, _score:normScore(pick(r,['match_percent','score'])),
      _postedAt: dt ? dt.getTime() : 0,
      _jobStatus:(pick(r,['status','job_status'])||'').toString().toLowerCase(),
      _appStatus:(pick(r,['application_status','app_status'])||'').toString().toLowerCase(),
    };
  }).filter(r => r._id != null)
    .filter(r => !CLOSED.has(r._jobStatus) && !HIDE_APP_STAT.has(r._appStatus));

  const seen=new Set();
  items = items.filter(r => (seen.has(r._id)?false:(seen.add(r._id),true)));
  items.sort((a,b)=> {
  const ds = (b._score ?? -1) - (a._score ?? -1);
  return ds !== 0 ? ds : (b._postedAt - a._postedAt);
});

  function applyUiFilters(list){
    const wantCountry = normalizeCountryToken(fCountry?.value||'');
    const wantRole = lc(fRole?.value||'');
    const bucket = (fSalary?.value || 'any').toString();
    const minIn = fMin?.value ? Number(fMin.value) : null;
    const maxIn = fMax?.value ? Number(fMax.value) : null;

    return list.filter(row=>{
      if (wantCountry) {
        const tok = normalizeCountryToken(row.country_code || row.country || (row.location||'').split(',').pop());
        if (!tok || tok !== wantCountry) return false;
      }
      if (wantRole) {
        const t = lc(row.title || row.job_title || '');
        const roles = Array.isArray(row.roles) ? row.roles.map(v=>lc(v||'')) : [];
        if (!(t.includes(wantRole) || roles.some(r=>r.includes(wantRole)))) return false;
      }
      const min=row.salary_min ?? row.min_salary ?? null;
      const max=row.salary_max ?? row.max_salary ?? null;
      const per=row.salary_period ?? null;
      const [minM,maxM]=normalizeSalaryToMonthly(min,max,per);
      const comp=(minM!=null?minM:maxM);

      if (bucket!=='any' && bucket){
        if (minM==null && maxM==null) return false;
        const pass = (bucket==='lt2000' && comp<2000) || (bucket==='2kto5k' && comp>=2000 && comp<=5000) || (bucket==='gt5000' && comp>5000);
        if (!pass) return false;
      }
      if (minIn!=null || maxIn!=null){
        if (minM==null && maxM==null) return false;
        const low=(minM!=null?minM:maxM), high=(maxM!=null?maxM:minM);
        if (minIn!=null && (low==null || high<minIn)) return false;
        if (maxIn!=null && (high==null || low>maxIn)) return false;
      }
      return true;
    });
  }

  function renderNow(){
    let filtered=applyUiFilters(items);
    filtered.sort((a,b)=> {
  const ds = (b._score ?? -1) - (a._score ?? -1);
  return ds !== 0 ? ds : (b._postedAt - a._postedAt);
});
    const rows = filtered.slice(0,5);

    if (!rows.length){ box.innerHTML='<p class="muted text-sm">No recommendations available right now.</p>'; return; }

    let html='';
    rows.forEach(row=>{
      const jobId=row.job_id ?? row.id ?? '';
      const title=row.title ?? row.job_title ?? 'Job Title';
      const company=row.company ?? row.company_name ?? '';
      const loc=joinLoc(row);
      const salary=fmtSalary(row);
      const posted=fmtPosted(row);
      const skills=parseSkills(row).slice(0,4);
      const pct=row._score;
      const link=`/jobs/${jobId}`;

      // neutral chips
      let skillsHtml='';
      for(const s of skills){
        skillsHtml += '<span class="inline-block text-xs bg-white text-slate-700 px-2.5 py-1 rounded-full ring-1 ring-slate-200">'
                    + esc(s) + '</span>';
      }

      // single-accent badge
      const badgeClass='bg-indigo-50 text-indigo-700 ring-1 ring-indigo-200';

      html+=`
        <div class="border rounded-2xl p-4 hover:shadow-sm transition bg-white/70">
          <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
              <a href="${esc(link)}" class="font-semibold hover:underline truncate block text-ink">${esc(title)}</a>
              <div class="muted text-sm truncate">${esc(company)}</div>
              ${loc ? `<div class="text-xs muted mt-0.5">📍 ${esc(loc)}</div>` : ''}
              ${skills.length ? `<div class="flex flex-wrap gap-2 mt-3">${skillsHtml}</div>` : ''}
              ${salary ? `<div class="text-sm text-gray-700 mt-3">${esc(salary)}</div>` : ''}
              ${posted ? `<div class="text-xs muted mt-1">${esc(posted)}</div>` : ''}
            </div>
            <div class="shrink-0 flex flex-col items-end gap-2">
              ${typeof pct==='number' ? `<span class="px-3 py-1 rounded-full text-xs ${badgeClass}">${pct}% Match</span>` : ''}
              <a href="{{ route('jobs.browse') }}" class="inline-flex items-center justify-center rounded-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2">Apply Now</a>
            </div>
          </div>
        </div>`;
    });
    box.innerHTML=html;
  }

  [fCountry,fRole,fSalary].forEach(el=> el && el.addEventListener('change',renderNow));
  if (fClear){ fClear.addEventListener('click',e=>{ e.preventDefault(); if(fCountry) fCountry.value=''; if(fRole) fRole.value=''; if(fSalary) fSalary.value='any'; renderNow(); }); }
  if (fApply){ fApply.addEventListener('click',e=>{ e.preventDefault(); e.stopPropagation(); renderNow(); }); }

  renderNow();
});
</script>

<script>
/* Older helper block – disabled (replaced by new async loader) */
if (false) {
  (function () {
    const recosBox = document.getElementById('ai-recos');
    if (recosBox) {
      const userId = recosBox.dataset.userId;
      const base   = recosBox.dataset.endpoint; // '/api/recommend/jobs'
      if (userId && base) {
        fetch(`${base}/${encodeURIComponent(userId)}?t=${Date.now()}`, {
          method: 'GET',
          credentials: 'include',
          cache: 'no-store',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          }
        })
        .then(async (r) => { if (!r.ok) throw new Error(await r.text()); return r.json(); })
        .then((data) => {
          const results = (data && data.results) ? data.results : [];
          if (!Array.isArray(results) || results.length === 0) return;
          const esc = (s)=> (s==null?'':String(s)
            .replace(/&/g,'&amp;')
            .replace(/</g,'&lt;')
            .replace(/>/g,'&gt;')
            .replace(/"/g,'&quot;')
            .replace(/'/g,'&#39;'));
          recosBox.innerHTML = results.map((item) => {
            const title = item.title || 'Job';
            const pct   = Math.round((item.score || 0) * 100);
            const id    = item.job_id || '';
            const company = item.company || '';
            const location = item.location || '';
            return `
              <div class="border rounded-xl p-4 mb-2 bg-white/70">
                <h4 class="font-bold text-ink">${esc(title)}</h4>
                <p class="muted">${esc(company)} ${company && location ? '· ' : ''}${esc(location)}</p>
                <div class="flex justify-between items-center mt-3">
                  <span class="text-indigo-700 font-bold">${pct}% Match</span>
                  <a href="/jobs/view/${encodeURIComponent(id)}" class="btn btn-dark">View</a>
                </div>
              </div>
            `;
          }).join('');
        })
        .catch((err) => console.warn('AI recos fetch failed:', err));
      }
    }
  })();
}
</script>


<!-- shiv15/11/2025 -->
 <!-- <script>
function openAppModal(contentHtml) {
    document.getElementById('modalContent').innerHTML = contentHtml;
    document.getElementById('applicationModal').classList.remove('hidden');
}

function closeAppModal() {
    document.getElementById('applicationModal').classList.add('hidden');
}
</script>

<script>
function showApplicationInfo(jobTitle, company, status, appId, decision) {

    let html = `
        <div><b>Job Title:</b> ${jobTitle}</div>
        <div><b>Company:</b> ${company}</div>
        <div><b>Status:</b> ${status}</div>
    `;

    // Only show Accept/Reject if recruiter hired candidate
    if (status === 'hired' && decision === 'pending') {
        html += `
            <div class="mt-4 flex gap-3">
                <form method="POST" action="/candidate/application/${appId}/accept">
                    @csrf
                    <button class="px-4 py-2 bg-green-600 text-white rounded-lg">
                        Accept Offer
                    </button>
                </form>

                <form method="POST" action="/candidate/application/${appId}/reject">
                    @csrf
                    <button class="px-4 py-2 bg-red-600 text-white rounded-lg">
                        Reject Offer
                    </button>
                </form>
            </div>
        `;
    }

    // When accepted
    if (status === 'placed') {
        html += `<div class="mt-4 text-green-700 font-semibold">✔ You have accepted this offer.</div>`;
    }

    // When rejected
    if (decision === 'rejected') {
        html += `<div class="mt-4 text-red-600 font-semibold">✘ You rejected this offer.</div>`;
    }

    openAppModal(html);
}
</script> -->



<script>
  /* Hydration from server (kept) */
  window.__RECS = @json($recommendedJobs);
</script>
@endpush
    
