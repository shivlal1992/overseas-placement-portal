@extends('layouts.app')

@push('styles')
<style>
  /* ambient bg */
  .surface::before{
    content:""; position:fixed; inset:0; z-index:-1; pointer-events:none;
    background:
      radial-gradient(900px 480px at -10% 0%, rgba(29,78,216,.08), transparent 55%),
      radial-gradient(800px 520px at 110% 10%, rgba(14,165,233,.10), transparent 58%),
      radial-gradient(820px 600px at 50% 120%, rgba(16,185,129,.08), transparent 60%),
      linear-gradient(180deg,#f7f9fc 0%, #ffffff 70%);
  }

  /* hard overrides to beat Bootstrap */
  .btn-approve{ background:#059669 !important; color:#fff !important; }
  .btn-approve:hover{ background:#10b981 !important; }
  .btn-reject{ background:#e11d48 !important; color:#fff !important; }
  .btn-reject:hover{ background:#f43f5e !important; }

  .btn-view{
    background:#fff; color:#0f172a; border:1px solid #e2e8f0;
  }
  .btn-view:hover{ background:#f8fafc; }
</style>
@endpush

@section('content')
<div class="surface px-4 md:px-8 py-6 md:py-8">

  {{-- Header --}}
  <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-6">
    <div>
      <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900">Verify New Agents</h2>
      <p class="text-slate-600">Review submitted recruiter profiles and approve or reject them.</p>
    </div>
    <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 text-indigo-700 px-3 py-1.5 text-sm font-semibold ring-1 ring-indigo-200">
      <i class="bi bi-person-badge"></i>
      Pending: <b>{{ $recruiters instanceof \Illuminate\Pagination\AbstractPaginator ? $recruiters->total() : $recruiters->count() }}</b>
    </span>
  </div>

  {{-- Server-side search (optional but scales) --}}
  <form method="GET" class="mb-5 flex flex-col md:flex-row md:items-center gap-3">
    <div class="relative w-full md:max-w-md">
      <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
      <input name="q" value="{{ request('q') }}" type="text"
             placeholder="Search agency, person, email, mobile…"
             class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-slate-200 bg-white shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
    </div>

    <select name="per_page" class="rounded-xl border border-slate-200 px-3 py-2 bg-white">
      @foreach([12,24,36,48] as $n)
        <option value="{{ $n }}" @selected((int)request('per_page',24)===$n)>{{ $n }} / page</option>
      @endforeach
    </select>

    <button class="rounded-xl bg-indigo-600 text-white font-semibold px-4 py-2 shadow hover:bg-indigo-500">
      Apply
    </button>
  </form>

  {{-- Empty state --}}
  @if(($recruiters instanceof \Illuminate\Support\Collection && $recruiters->isEmpty()) ||
      ($recruiters instanceof \Illuminate\Pagination\AbstractPaginator && $recruiters->count()===0))
    <div class="rounded-2xl bg-white p-8 text-center ring-1 ring-slate-200 shadow-sm">
      <div class="mx-auto mb-2 h-10 w-10 rounded-full bg-slate-100 grid place-items-center text-slate-500">
        <i class="bi bi-inbox"></i>
      </div>
      <h3 class="font-bold text-slate-900">No pending agents</h3>
      <p class="text-slate-600">New submissions will appear here for review.</p>
    </div>
  @else
    {{-- Cards grid --}}
    <div class="grid gap-4 sm:gap-5 grid-cols-1 md:grid-cols-2 xl:grid-cols-3">
      @foreach($recruiters as $recruiter)
        <div class="rounded-2xl bg-white ring-1 ring-slate-200 p-5 shadow-sm hover:shadow-md transition">
          <div class="flex items-start justify-between gap-3">
            <div>
              <h4 class="text-lg font-extrabold text-slate-900">{{ $recruiter->agency_name }}</h4>
              <p class="text-sm text-slate-600">Authorized:
                <span class="font-semibold text-slate-800">{{ $recruiter->authorized_name }}</span>
              </p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 text-amber-700 px-2.5 py-1 text-xs font-semibold ring-1 ring-amber-200">
              <i class="bi bi-hourglass-split"></i> Pending
            </span>
          </div>

          <div class="mt-3 grid grid-cols-1 gap-2 text-sm">
            <div class="flex items-center gap-2 text-slate-700">
              <i class="bi bi-envelope text-slate-400"></i>
              <span class="truncate">{{ $recruiter->email }}</span>
            </div>
            <div class="flex items-center gap-2 text-slate-700">
              <i class="bi bi-telephone text-slate-400"></i>
              <span>{{ $recruiter->mobile_number }}</span>
            </div>
            @if(!empty($recruiter->created_at))
              <div class="flex items-center gap-2 text-slate-700">
                <i class="bi bi-calendar-event text-slate-400"></i>
                <span>Submitted: {{ optional($recruiter->created_at)->format('d M Y') }}</span>
              </div>
            @endif
          </div>

          <div class="mt-4 flex flex-wrap items-center gap-2">
            {{-- View --}}
            <a href="{{ route('admin.viewAgent', $recruiter->id) }}"
               class="btn-view inline-flex items-center gap-2 rounded-lg px-3 py-1.5 font-semibold shadow-sm">
              <i class="bi bi-eye"></i> <span>View</span>
            </a>

            {{-- Approve --}}
            <form action="{{ route('admin.approveAgent', $recruiter->id) }}" method="POST"
                  onsubmit="return confirm('Approve this agent?');">
              @csrf
              <button type="submit"
                      class="btn-approve inline-flex items-center gap-2 rounded-lg px-3 py-1.5 font-semibold shadow">
                <i class="bi bi-check2-circle"></i> <span>Approve</span>
              </button>
            </form>

            {{-- Reject --}}
            <form action="{{ route('admin.rejectAgent', $recruiter->id) }}" method="POST"
                  onsubmit="return confirm('Reject this agent?');">
              @csrf
              <button type="submit"
                      class="btn-reject inline-flex items-center gap-2 rounded-lg px-3 py-1.5 font-semibold shadow">
                <i class="bi bi-x-circle"></i> <span>Reject</span>
              </button>
            </form>
          </div>
        </div>
      @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
      {{ $recruiters instanceof \Illuminate\Pagination\AbstractPaginator
          ? $recruiters->withQueryString()->onEachSide(1)->links()
          : '' }}
    </div>
  @endif
</div>
@endsection
   