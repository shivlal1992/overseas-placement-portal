@extends('layouts.app')

@push('styles')
<style>
  :root{
    --ink:#0f172a; --muted:#64748b; --ring:#6366f1;
    --soft:#f8fafc; --bd:#e2e8f0;
  }
  .fx-card{ background:#fff; border:1px solid var(--bd); border-radius:16px; box-shadow:0 12px 32px rgba(2,6,23,.06); }
  .fx-card .card-body{ padding:18px 18px; }
  .fx-hero{
    background:
      radial-gradient(700px 280px at -10% -20%, rgba(99,102,241,.12), transparent 60%),
      radial-gradient(600px 320px at 110% 0%, rgba(16,185,129,.12), transparent 58%),
      linear-gradient(180deg,#f7f9fc,#fff);
    border-radius:16px;
    border:1px solid var(--bd);
  }
  .table-modern thead th{
    font-weight:800; letter-spacing:.02em; color:#334155; background:#f8fafc;
    border-bottom-color:#e5e7eb !important;
  }
  .table-modern tbody tr{
    transition:background-color .12s ease, transform .06s ease;
  }
  .table-modern tbody tr:hover{
    background:#fafbff;
  }
  .pill{
    display:inline-flex; align-items:center; gap:.4rem;
    padding:.25rem .6rem; border-radius:999px; font-weight:700; font-size:.78rem;
    border:1px solid transparent;
  }
  .pill-pending  { color:#a16207; background:#fef9c3; border-color:#fde68a; }
  .pill-approved { color:#065f46; background:#d1fae5; border-color:#a7f3d0; }
  .pill-rejected { color:#991b1b; background:#fee2e2; border-color:#fecaca; }

  .mode-chip{
    display:inline-flex; align-items:center; gap:.35rem; font-weight:700;
    font-size:.8rem; padding:.25rem .55rem; border-radius:10px; border:1px solid #e2e8f0;
    background:#fff;
  }
  .toolbar .btn{ border-radius:12px; }
  .btn-soft{
    background:#fff; border:1px solid #e2e8f0; color:#0f172a;
  }
  .btn-soft:hover{ background:#f8fafc; }
  .btn-primary{
    background:linear-gradient(90deg,#4f46e5,#06b6d4); border:none; font-weight:800;
  }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 px-md-4">

  {{-- Page header --}}
  <div class="fx-hero p-3 p-md-4 mb-3">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2">
      <div>
        <h1 class="h4 mb-0 fw-extrabold text-slate-800">Interview Requests</h1>
        <div class="text-muted small">Review & moderate recruiter interview schedules.</div>
      </div>
      <div class="toolbar d-flex gap-2">
        <a href="{{ route('admin.interviews.index') }}" class="btn btn-soft">
          <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </a>
      </div>
    </div>
  </div>

  {{-- Filters --}}
  <form method="GET" class="fx-card mb-4">
    <div class="card-body row g-3 align-items-end">
      <div class="col-12 col-md-6 col-lg-5">
        <label class="form-label fw-semibold text-slate-700">Search (Agency name or ID)</label>
        <div class="input-group">
          <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
          <input type="text" name="q" value="{{ old('q', $q ?? '') }}" class="form-control" placeholder="e.g., Star Overseas or 42">
        </div>
      </div>
      <div class="col-12 col-md-4 col-lg-3">
        <label class="form-label fw-semibold text-slate-700">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <option value="pending"  @selected(($status??'')==='pending')>Pending</option>
          <option value="approved" @selected(($status??'')==='approved')>Approved</option>
          <option value="rejected" @selected(($status??'')==='rejected')>Rejected</option>
        </select>
      </div>
      <div class="col-12 col-md-2 d-flex gap-2">
        <button class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i> Apply</button>
        <a href="{{ route('admin.interviews.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
      </div>
    </div>
  </form>

  @if (session('status'))
    <div class="alert alert-success shadow-sm">{{ session('status') }}</div>
  @endif

  {{-- Table --}}
  <div class="fx-card">
    <div class="table-responsive">
      <table class="table table-modern align-middle mb-0">
        <thead>
          <tr>
            <th class="text-nowrap">ID</th>
            <th>Agency</th>
            <th>Job</th>
            <th class="text-nowrap">When</th>
            <th>Mode</th>
            <th>Where / Link</th>
            <th>Requested</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
        @forelse($requests as $r)
          <tr>
            <td class="fw-bold">#{{ $r->id }}</td>

            <td>
              @php $agency = $r->recruiter->agency_name ?? ('Recruiter #'.$r->recruiter_id); @endphp
              <div class="fw-semibold">{{ $agency }}</div>
              <div class="mt-1">
                @if($r->status === 'approved')
                  <span class="pill pill-approved"><i class="bi bi-check2-circle"></i> Approved</span>
                @elseif($r->status === 'rejected')
                  <span class="pill pill-rejected" @if($r->rejection_reason) title="{{ $r->rejection_reason }}" @endif>
                    <i class="bi bi-x-circle"></i> Rejected
                  </span>
                @else
                  <span class="pill pill-pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                @endif
              </div>
            </td>

            <td>
              <div class="fw-semibold">{{ optional($r->jobPost)->job_title }}</div>
              @if(optional($r->jobPost)->company_name)
                <div class="text-muted small">{{ $r->jobPost->company_name }}</div>
              @endif
            </td>

            <td class="text-nowrap">
              @if($r->interview_at)
                <div class="fw-semibold">{{ $r->interview_at->format('d M Y, H:i') }}</div>
              @else
                —
              @endif
            </td>

            <td>
              <span class="mode-chip">
                @if($r->mode === 'offline')
                  <i class="bi bi-geo-alt"></i> Offline
                @else
                  <i class="bi bi-camera-video"></i> Online
                @endif
              </span>
            </td>

            <td class="small" style="max-width:320px">
              @if($r->mode === 'offline')
                {{ $r->venue ?: '—' }}
              @else
                @if($r->platform) <div class="fw-semibold">{{ $r->platform }}</div> @endif
                @if($r->meeting_link)
                  <a href="{{ $r->meeting_link }}" target="_blank" class="text-decoration-none">
                    <i class="bi bi-box-arrow-up-right"></i> {{ \Illuminate\Support\Str::limit($r->meeting_link, 46) }}
                  </a>
                @endif
              @endif
            </td>

            <td class="text-muted small">{{ $r->created_at->diffForHumans() }}</td>

            <td class="text-end">
              @if($r->status === 'approved')
                <span class="badge rounded-pill text-bg-success px-3 py-2">Approved</span>
              @elseif($r->status === 'rejected')
                <span class="badge rounded-pill text-bg-danger px-3 py-2" @if($r->rejection_reason) title="{{ $r->rejection_reason }}" @endif>Rejected</span>
              @else
                <form action="{{ route('admin.interviews.approve', $r->id) }}" method="POST" class="d-inline">
                  @csrf
                  <button class="btn btn-success btn-sm" onclick="return confirm('Approve this request?')">
                    <i class="bi bi-check2"></i> Approve
                  </button>
                </form>

                <form action="{{ route('admin.interviews.reject', $r->id) }}" method="POST" class="d-inline ms-1">
                  @csrf
                  <input type="hidden" name="reason" value="">
                  <button class="btn btn-outline-danger btn-sm" onclick="return confirmReject(this)">
                    <i class="bi bi-x-lg"></i> Reject
                  </button>
                </form>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="text-center text-muted py-5">
              <i class="bi bi-calendar2-x fs-4 d-block mb-2"></i>
              No interview requests found.
            </td>
          </tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="small text-muted">
        Showing {{ $requests->firstItem() ?? 0 }}–{{ $requests->lastItem() ?? 0 }}
        of {{ $requests->total() ?? 0 }}
      </div>
      {{-- pagination --}}
      {{ $requests->withQueryString()->onEachSide(1)->links() }}
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
function confirmReject(btn){
  const reason = prompt('Optional: add a reject reason (or leave blank).');
  if (reason === null) return false;
  btn.closest('form').querySelector('input[name="reason"]').value = reason;
  return true;
}
</script>
@endsection
  