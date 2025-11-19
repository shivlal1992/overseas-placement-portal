
@extends('layouts.app')

@push('styles')
<style>
  /* One-line filter bar (scrollable on small) */
  .filters-bar{ background:rgba(255,255,255,.92); backdrop-filter:blur(12px); }
  .filters-scroll{ overflow-x:auto; -ms-overflow-style:none; scrollbar-width:none; white-space:nowrap; }
  .filters-scroll::-webkit-scrollbar{ display:none; }

  .fx-input{
    border:1px solid #e2e8f0; border-radius:12px; padding:10px 12px; font-size:14px; height:40px; background:#fff;
  }
  .fx-input:focus{ outline:none; border-color:#60a5fa; box-shadow:0 0 0 4px rgba(59,130,246,.15); }
  .fx-select, .filters-bar select{
    height:40px; line-height:1; border-radius:12px; border:1px solid #e2e8f0; padding:0 12px; font-size:14px; background:#fff;
  }
  .filters-bar select:focus{ outline:none; border-color:#60a5fa; box-shadow:0 0 0 4px rgba(59,130,246,.15); }

  /* Job card */
  .job-card{
    position:relative; border-radius:20px; background:#fff; border:1px solid rgba(15,23,42,.08);
    box-shadow:0 12px 30px rgba(2,6,23,.06); transition:transform .15s ease, box-shadow .15s ease, border-color .15s ease;
  }
  .job-card:hover{ transform:translateY(-2px); box-shadow:0 18px 42px rgba(2,6,23,.08); border-color:rgba(99,102,241,.25); }
  .job-card::after{
    content:""; position:absolute; inset:-1px; border-radius:20px; pointer-events:none; opacity:.0;
    background:linear-gradient(90deg,rgba(99,102,241,.18),rgba(14,165,233,.18),rgba(16,185,129,.18));
    transition:opacity .2s ease;
  }
  .job-card:hover::after{ opacity:.35; }

  .logo-dot{ width:42px; height:42px; border-radius:12px; display:grid; place-items:center; font-weight:800;
    background:linear-gradient(135deg,#eef2ff,#ecfeff); color:#4338ca; border:1px solid rgba(15,23,42,.08);
  }
  .chip{ display:inline-flex; align-items:center; gap:.35rem; border:1px solid #e2e8f0; border-radius:9999px;
    padding:.25rem .6rem; font-size:12px; color:#334155; background:#fff;
  }
  .tag{ display:inline-flex; align-items:center; gap:.25rem; background:#f1f5f9; color:#334155;
    border-radius:9999px; padding:.25rem .55rem; font-size:11px;
  }

  /* Applied (disabled) CTA */
  .btn-applied{
    background:#e2e8f0; color:#475569; border:1px solid #cbd5e1;
    cursor:not-allowed; opacity:.95;
  }
</style>
@endpush

@section('content')
<div class="w-full max-w-none px-4 md:px-8 py-6 md:py-8 space-y-8">  

  {{-- HERO / HEADING (inline styles so nothing overrides it) --}}
  <header
    class="p-6 md:p-8 rounded-[24px] shadow-[0_16px_48px_rgba(2,6,23,.18)]"
    style="position:relative; overflow:hidden; color:#fff;
           background:linear-gradient(135deg,#4f46e5 0%, #a855f7 45%, #06b6d4 100%);">
    <div style="position:absolute; inset:-10%; pointer-events:none;
                background:
                  radial-gradient(600px 300px at 10% -10%, rgba(255,255,255,.25), transparent 60%),
                  radial-gradient(600px 300px at 110% 10%, rgba(255,255,255,.18), transparent 60%);"></div>

    <div class="relative z-[1] flex flex-col md:flex-row md:items-end md:justify-between gap-5">
      <div class="min-w-0">
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Browse Jobs</h1>
        <p class="mt-1 text-white/90">Find overseas roles matched to your skills, experience, and preferred country.</p>
      </div>
      <div class="flex items-center gap-3 rounded-2xl bg-white/15 ring-1 ring-white/25 px-4 py-2">
        <div class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/20">
          <i class="fa fa-briefcase"></i>
        </div>
        <div class="leading-tight">
          <div class="text-xs text-white/80">Open positions</div>
          <div class="text-sm font-semibold">{{ number_format($jobs->total()) }}</div>
        </div>
      </div>
    </div>
  </header>

  {{-- FILTERS (single row; horizontal scroll if needed) --}}
  <div class="filters-bar rounded-2xl ring-1 ring-slate-200 shadow-[0_10px_30px_rgba(2,6,23,0.08)] p-3">
    <form method="GET" action="{{ route('jobs.browse') }}" class="filters-scroll flex flex-nowrap items-center gap-3 pr-2">
      {{-- Keyword --}}
      <label class="inline-flex items-center gap-2 min-w-[240px]">
        <i class="fa fa-magnifying-glass text-slate-400"></i>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Job title, company, skills" class="fx-input w-[240px]">
      </label>

      {{-- Country --}}
      <label class="inline-flex items-center gap-2">
        <i class="fa fa-earth-asia text-slate-400"></i>
        <select name="country" class="fx-select min-w-[170px]">
          <option value="">🌍 Any Country</option>
          @foreach(["India"=>"🇮🇳","Canada"=>"🇨🇦","USA"=>"🇺🇸","UAE"=>"🇦🇪","UK"=>"🇬🇧","Australia"=>"🇦🇺","Qatar"=>"🇶🇦"] as $c => $flag)
            <option value="{{ $c }}" {{ request('country')===$c ? 'selected' : '' }}>{{ $flag }} {{ $c }}</option>
          @endforeach
        </select>
      </label>

      {{-- Experience --}}
      <label class="inline-flex items-center gap-2">
        <i class="fa fa-briefcase text-slate-400"></i>
        @php $expOpts = ["0-1"=>"0 - 1 year","2-4"=>"2 - 4 years","5+"=>"5+ years"]; @endphp
        <select name="exp" class="fx-select min-w-[160px]">
          <option value="">💼 Any Experience</option>
          @foreach($expOpts as $val => $label)
            <option value="{{ $val }}" {{ request('exp')===$val ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </label>

      {{-- Job Type --}}
      <label class="inline-flex items-center gap-2">
        <i class="fa fa-clipboard-list text-slate-400"></i>
        @php $types = ["Full-time","Contract","Temporary","Internship"]; @endphp
        <select name="type" class="fx-select min-w-[150px]">
          <option value="">🗂️ Any Type</option>
          @foreach($types as $t)
            <option value="{{ $t }}" {{ request('type')===$t ? 'selected' : '' }}>{{ $t }}</option>
          @endforeach
        </select>
      </label>

      {{-- Sort --}}
      <label class="inline-flex items-center gap-2">
        <i class="fa fa-arrow-down-short-wide text-slate-400"></i>
        @php $sort = request('sort'); @endphp
        <select name="sort" class="fx-select min-w-[170px]">
          <option value="latest" {{ $sort==='latest'||!$sort ? 'selected' : '' }}>Newest first</option>
          <option value="oldest" {{ $sort==='oldest' ? 'selected' : '' }}>Oldest first</option>
          <option value="salary_desc" {{ $sort==='salary_desc' ? 'selected' : '' }}>Salary (High → Low)</option>
          <option value="salary_asc" {{ $sort==='salary_asc' ? 'selected' : '' }}>Salary (Low → High)</option>
        </select>
      </label>

      {{-- Show per page --}}
      @php $pp = (int) request('per_page', $jobs->perPage()); @endphp
      <label class="inline-flex items-center gap-2">
        <i class="fa fa-list-ol text-slate-400"></i>
        <select name="per_page" class="fx-select min-w-[120px]">
          @foreach([9,12,18,24,30,36,48] as $n)
            <option value="{{ $n }}" {{ $pp==$n ? 'selected' : '' }}>Show {{ $n }}</option>
          @endforeach
        </select>
      </label>

      {{-- Search / Clear --}}
      <div class="flex items-center gap-2 ml-2 shrink-0">
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 h-10 font-semibold text-white shadow hover:bg-indigo-700 shrink-0"> 
          <i class="fa fa-search"></i> Search
        </button>
        @if(request()->hasAny(['q','country','exp','type','sort','per_page']))
          <a href="{{ route('jobs.browse') }}" class="hidden sm:inline-flex items-center justify-center rounded-xl px-4 h-10 font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200">
            Clear
          </a>
        @endif
      </div>
    </form>

    {{-- Active filter chips --}}
    @php
      $chips = collect([
        'q'        => request('q') ? 'Keyword: "'.request('q').'"' : null,
        'country'  => request('country') ? 'Country: '.request('country') : null,
        'exp'      => request('exp') ? 'Experience: '.request('exp') : null,
        'type'     => request('type') ? 'Type: '.request('type') : null,
        'sort'     => (request('sort') && request('sort')!=='latest') ? 'Sort: '.str_replace('_',' ',request('sort')) : null,
        'per_page' => (request('per_page') && request('per_page') != $jobs->perPage()) ? 'Show: '.request('per_page') : null,
      ])->filter();
    @endphp

    @if($chips->count())
      <div class="mt-2 flex flex-wrap gap-2">
        @foreach($chips as $key => $label)
          @php $params = request()->except($key); @endphp
          <a href="{{ route('jobs.browse', $params) }}" class="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
            <i class="fa fa-xmark text-slate-400"></i> {{ $label }}
          </a>
        @endforeach
      </div>
    @endif
  </div>

  {{-- Fast lookup for already-applied jobs (no route/logic changes) --}}
  @php
    /** If controller already sent $appliedJobIds, use it; else do a light lookup here. */
    $appliedJobIds = $appliedJobIds
        ?? (auth()->check()
            ? \App\Models\JobApplication::where('user_id', auth()->id())->pluck('job_id')->all()
            : []);
    $appliedLookup = array_fill_keys($appliedJobIds, true);
  @endphp

  {{-- RESULTS --}}
  @if($jobs->count())
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
      @foreach($jobs as $job)
        @php $already = auth()->check() && isset($appliedLookup[$job->id]); @endphp
        <article class="job-card p-5 group">
          <div class="flex items-start gap-3">
            <div class="logo-dot shrink-0">{{ strtoupper(substr($job->company_name ?? 'C',0,2)) }}</div>
            <div class="min-w-0">
              <h3 class="truncate text-lg font-extrabold text-slate-900">{{ $job->job_title }}</h3>
              <p class="truncate text-sm text-slate-600">{{ $job->company_name }}</p>
            </div>
            @if(!empty($job->employment_type))
              <span class="ml-auto shrink-0 chip bg-indigo-50 text-indigo-700 border-indigo-100">{{ $job->employment_type }}</span>
            @endif
          </div>

          <div class="mt-4 grid grid-cols-2 gap-3 text-[13px] text-slate-600">
            <div class="flex items-center gap-2"><i class="fa fa-location-dot text-slate-400"></i><span class="truncate">{{ $job->city }}, {{ $job->state }}, {{ $job->country }}</span></div>
            <div class="flex items-center gap-2"><i class="fa fa-briefcase text-slate-400"></i><span>{{ $job->experience_years ?? 'N/A' }} yrs exp.</span></div>
            @if(!empty($job->salary_min) || !empty($job->salary_max))
              <div class="flex items-center gap-2"><i class="fa fa-indian-rupee-sign text-slate-400"></i><span>
                @if($job->salary_min && $job->salary_max)
                  ₹{{ number_format($job->salary_min) }} – ₹{{ number_format($job->salary_max) }}
                @elseif($job->salary_min)
                  From ₹{{ number_format($job->salary_min) }}
                @elseif($job->salary_max)
                  Up to ₹{{ number_format($job->salary_max) }}
                @endif
              </span></div>
            @endif
            <div class="flex items-center gap-2"><i class="fa fa-calendar text-slate-400"></i><span>Posted {{ $job->created_at->diffForHumans() }}</span></div>
          </div>

          @php
            $tags = [];
            if (!empty($job->skills)) {
              $tags = is_array($job->skills) ? $job->skills : explode(',', $job->skills);
            }
          @endphp
          @if(!empty($tags))
            <div class="mt-3 flex flex-wrap gap-2">
              @foreach(collect($tags)->take(5) as $tag)
                <span class="tag">#{{ trim($tag) }}</span>
              @endforeach
              @if(count($tags) > 5)
                <span class="tag text-slate-600">+{{ count($tags) - 5 }}</span>
              @endif
            </div>
          @endif

          <div class="mt-5 flex items-center justify-between">
            <a href="{{ route('jobs.browse', $job->id) }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-800">View details</a>

            @if($already)
              <span class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 font-semibold btn-applied" title="You already applied to this job">
                <i class="fa fa-check"></i> Applied
              </span>
            @else
              <a href="{{ route('jobs.apply.form', $job->id) }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 font-semibold text-white bg-slate-900 hover:bg-slate-800 shadow">
                Apply Now <span aria-hidden>→</span>
              </a>
            @endif
          </div>
        </article>
      @endforeach
    </div>

    {{-- PAGINATION FOOTER --}}
    @php
      $total   = $jobs->total();
      $perPage = $jobs->perPage();
      $page    = $jobs->currentPage();
      $from    = $total ? (($page - 1) * $perPage) + 1 : 0;
      $to      = $total ? min($from + $perPage - 1, $total) : 0;
    @endphp

    <div class="mt-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div class="text-sm text-slate-600">
        Showing <strong>{{ $from }}</strong>–<strong>{{ $to }}</strong> of <strong>{{ number_format($total) }}</strong> jobs
      </div>

      <div class="flex items-center gap-3">
        {{-- per-page control re-posts all current params --}}
        <form method="GET" action="{{ route('jobs.browse') }}" class="hidden sm:flex items-center gap-2">
          @foreach(request()->except('per_page','page') as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
          @endforeach
          <label class="text-sm text-slate-600">Show</label>
          <select name="per_page" class="fx-select" onchange="this.form.submit()">
            @foreach([9,12,18,24,30,36,48] as $n)
              <option value="{{ $n }}" {{ $perPage==$n ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
          </select>
          <span class="text-sm text-slate-600">per page</span>
        </form>

        <div>
          {{ $jobs->withQueryString()->links() }}
        </div>
      </div>
    </div>
  @else
    {{-- EMPTY STATE --}}
    <div class="rounded-2xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200">
      <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
        <i class="fa fa-circle-exclamation"></i>
      </div>
      <h3 class="text-lg font-bold text-slate-900">No jobs matched your filters</h3>
      <p class="mt-1 text-slate-600">Try broadening your search or clearing the filters.</p>
      <div class="mt-4">
        <a href="{{ route('jobs.browse') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white shadow hover:bg-indigo-700">
          Clear all filters
        </a>
      </div>
    </div>
  @endif
</div>
@endsection

  