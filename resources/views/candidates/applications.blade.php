@extends('layouts.app')

@push('styles')
<style>
  .report-wrap{ background:rgba(255,255,255,.9); backdrop-filter:blur(10px); }
  .pill{ display:inline-flex; align-items:center; gap:.35rem; border:1px solid #e2e8f0; border-radius:9999px; padding:.25rem .6rem; font-size:12px; color:#334155; background:#fff; }
  .chip{ display:inline-flex; align-items:center; gap:.35rem; border-radius:9999px; padding:.25rem .6rem; font-size:12px; font-weight:700; }
  .chip--submitted{ background:#eef2ff; color:#4338ca; border:1px solid #c7d2fe; }
  .chip--review{ background:#fef3c7; color:#92400e; border:1px solid #fde68a; }
  .chip--interview{ background:#dcfce7; color:#065f46; border:1px solid #86efac; }
  .chip--hired{ background:#cffafe; color:#155e75; border:1px solid #a5f3fc; }
  .chip--rejected{ background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }

  .table-card{
    border-radius:20px; background:#fff; border:1px solid rgba(15,23,42,.08);
    box-shadow:0 12px 30px rgba(2,6,23,.06);
  }
  .row-hover:hover{ background:#f8fafc; }
  .logo-dot{ width:40px; height:40px; border-radius:12px; display:grid; place-items:center; font-weight:800;
    background:linear-gradient(135deg,#eef2ff,#ecfeff); color:#4338ca; border:1px solid rgba(15,23,42,.08);
  }
</style>
@endpush

@section('content')
<div class="w-full max-w-none px-4 md:px-8 py-6 md:py-8 space-y-8">

  {{-- HEADER --}}
  <header
    class="p-6 md:p-8 rounded-[24px] shadow-[0_16px_48px_rgba(2,6,23,.18)] report-wrap"
    style="position:relative; overflow:hidden;">
    <div style="position:absolute; inset:-10%; pointer-events:none;
                background:
                  radial-gradient(600px 300px at 10% -10%, rgba(99,102,241,.12), transparent 60%),
                  radial-gradient(600px 300px at 110% 10%, rgba(6,182,212,.12), transparent 60%);"></div>
    <div class="relative z-[1] flex flex-col md:flex-row md:items-end md:justify-between gap-5">
      <div class="min-w-0">
        <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">My Applications</h1>
        <p class="mt-1 text-slate-600">Track your applied jobs and see the current status.</p>
      </div>

      {{-- quick stats from current page data (non-authoritative total) --}}
      @php
        $collection = $applications instanceof \Illuminate\Pagination\AbstractPaginator
          ? collect($applications->items())
          : collect($applications);
        $countTotal     = $applications instanceof \Illuminate\Pagination\AbstractPaginator ? $applications->total() : $collection->count();
        $countSubmitted = $collection->filter(fn($a)=>strtolower($a->status ?? '')==='submitted')->count();
        $countReview    = $collection->filter(fn($a)=>strtolower($a->status ?? '')==='review')->count();
        $countInterview = $collection->filter(fn($a)=>strtolower($a->status ?? '')==='interview')->count();
      @endphp
      <div class="grid grid-cols-3 gap-3">
        <div class="rounded-2xl bg-white/70 ring-1 ring-slate-200 p-3 text-center">
          <div class="text-xs text-slate-500">Total</div>
          <div class="text-lg font-extrabold text-slate-900">{{ number_format($countTotal) }}</div>
        </div>
        <div class="rounded-2xl bg-white/70 ring-1 ring-slate-200 p-3 text-center">
          <div class="text-xs text-slate-500">Submitted</div>
          <div class="text-lg font-extrabold text-slate-900">{{ $countSubmitted }}</div>
        </div>
        <div class="rounded-2xl bg-white/70 ring-1 ring-slate-200 p-3 text-center">
          <div class="text-xs text-slate-500">Interview</div>
          <div class="text-lg font-extrabold text-slate-900">{{ $countInterview }}</div>
        </div>
      </div>
    </div>
  </header>

  {{-- FILTER BAR (GET -> applications.index) --}}
  <div class="rounded-2xl ring-1 ring-slate-200 shadow-[0_10px_30px_rgba(2,6,23,0.08)] p-3 bg-white">
    <form method="GET" action="{{ route('applications.index') }}" class="flex flex-wrap items-center gap-3">
      <label class="inline-flex items-center gap-2">
        <i class="fa fa-magnifying-glass text-slate-400"></i>
        <input name="q" value="{{ request('q') }}" placeholder="Search job title / company"
               class="border border-slate-200 rounded-xl px-3 h-10 text-sm w-[240px]">
      </label>

      @php $statusOptions = ['' => 'Any status', 'submitted' => 'Submitted', 'review' => 'In Review', 'interview' => 'Interview', 'hired' => 'Hired', 'rejected' => 'Rejected']; @endphp
      <label class="inline-flex items-center gap-2">
        <i class="fa fa-filter text-slate-400"></i>
        <select name="status" class="border border-slate-200 rounded-xl px-3 h-10 text-sm min-w-[160px]">
          @foreach($statusOptions as $val => $label)
            <option value="{{ $val }}" {{ request('status')===$val ? 'selected' : '' }}>{{ $label }}</option>
          @endforeach
        </select>
      </label>

      <div class="ml-auto flex items-center gap-2">
        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 h-10 font-semibold text-white shadow hover:bg-indigo-700">
          <i class="fa fa-search"></i> Search
        </button>
        @if(request()->hasAny(['q','status']))
          <a href="{{ route('applications.index') }}" class="inline-flex items-center justify-center rounded-xl px-4 h-10 font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200">
            Clear
          </a>
        @endif
      </div>
    </form>
  </div>

  {{-- LIST / TABLE --}}
  @if(($applications instanceof \Illuminate\Support\Collection && $applications->count())
      || ($applications instanceof \Illuminate\Pagination\AbstractPaginator && $applications->total()))
    <div class="table-card overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
          <thead class="bg-slate-50 text-slate-600">
            <tr>
              <th class="text-left font-semibold px-4 py-3">Job</th>
              <th class="text-left font-semibold px-4 py-3">Company</th>
              <th class="text-left font-semibold px-4 py-3">Location</th>
              <th class="text-left font-semibold px-4 py-3">Type</th>
              <th class="text-left font-semibold px-4 py-3">Applied</th>
              <th class="text-left font-semibold px-4 py-3">Status</th>
              <th class="text-right font-semibold px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($applications as $app)
              @php
                $job     = $app->jobPost ?? $app->job ?? null;
                $title   = $job->job_title ?? $app->job_title ?? 'Job';
                $company = $job->company_name ?? $app->company_name ?? '—';
                $city    = $job->city ?? null;
                $state   = $job->state ?? null;
                $country = $job->country ?? null;
                $loc     = collect([$city, $state, $country])->filter()->join(', ');
                $type    = $job->employment_type ?? '—';
                $applied = $app->created_at ? $app->created_at->diffForHumans() : '—';
                $status  = strtolower($app->status ?? 'submitted');

                $statusClass = match($status){
                  'submitted' => 'chip chip--submitted',
                  'review','in review' => 'chip chip--review',
                  'interview' => 'chip chip--interview',
                  'hired' => 'chip chip--hired',
                  'rejected' => 'chip chip--rejected',
                  default => 'pill'
                };

                $jobId = $job->id ?? $app->job_id ?? null;
              @endphp
              <tr class="row-hover">
                <td class="px-4 py-3">
                  <div class="flex items-center gap-3 max-w-[340px]">
                    <div class="logo-dot">{{ strtoupper(substr($company,0,2)) }}</div>
                    <div class="min-w-0">
                      <div class="font-semibold text-slate-900 truncate">{{ $title }}</div>
                      <div class="text-[12px] text-slate-500 truncate">Application #{{ $app->id }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-4 py-3">
                  <div class="truncate">{{ $company }}</div>
                </td>
                <td class="px-4 py-3">
                  <div class="truncate text-slate-600">{{ $loc ?: '—' }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="pill">{{ $type }}</span>
                </td>
                <td class="px-4 py-3">
                  <span class="text-slate-700">{{ $applied }}</span>
                </td>
                <td class="px-4 py-3">
                  <span class="{{ $statusClass }}">{{ ucfirst($status) }}</span>
                </td>
                <td class="px-4 py-3 text-right">
                  @if($jobId)
                    {{-- Re-use existing pattern used elsewhere for "View details" --}}
                    <a href="{{ route('jobs.browse', $jobId) }}"
                       class="inline-flex items-center gap-1 text-indigo-700 hover:text-indigo-900 font-semibold">
                      View details <i class="fa fa-arrow-right-long"></i>
                    </a>
                  @else
                    <span class="text-slate-400">—</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- PAGINATION --}}
      @if($applications instanceof \Illuminate\Pagination\AbstractPaginator)
        @php
          $total   = $applications->total();
          $perPage = $applications->perPage();
          $page    = $applications->currentPage();
          $from    = $total ? (($page - 1) * $perPage) + 1 : 0;
          $to      = $total ? min($from + $perPage - 1, $total) : 0;
        @endphp
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 p-4 border-t border-slate-100">
          <div class="text-sm text-slate-600">
            Showing <strong>{{ $from }}</strong>–<strong>{{ $to }}</strong> of <strong>{{ number_format($total) }}</strong> applications
          </div>
          <div>
            {{ $applications->withQueryString()->links() }}
          </div>
        </div>
      @endif
    </div>
  @else
    {{-- EMPTY STATE --}}
    <div class="rounded-2xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200">
      <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
        <i class="fa fa-circle-exclamation"></i>
      </div>
      <h3 class="text-lg font-bold text-slate-900">You haven’t applied to any jobs yet</h3>
      <p class="mt-1 text-slate-600">Start exploring roles that match your profile.</p>
      <div class="mt-4">
        <a href="{{ route('jobs.browse') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white shadow hover:bg-indigo-700">
          Browse Jobs
        </a>
      </div>
    </div>
  @endif
</div>
@endsection
