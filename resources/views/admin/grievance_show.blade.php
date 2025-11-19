@extends('layouts.role')

@push('styles')
<style>
  .badge{display:inline-flex;align-items:center;font-weight:700;border-radius:999px;padding:.25rem .6rem;font-size:.75rem}
  .badge.open{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
  .badge.in_progress{background:#fff7ed;color:#9a3412;border:1px solid #fed7aa}
  .badge.resolved{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
  .badge.closed{background:#f1f5f9;color:#334155;border:1px solid #e2e8f0}
  .badge.low{background:#eef2ff;color:#3730a3;border:1px solid #e0e7ff}
  .badge.normal{background:#f1f5f9;color:#0f172a;border:1px solid #e2e8f0}
  .badge.high{background:#fef9c3;color:#854d0e;border:1px solid #fde68a}
  .badge.urgent{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
  .card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;box-shadow:0 8px 24px rgba(2,6,23,.06)}
  .muted{color:#64748b}
  .mono{font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;}
  .msg{white-space:pre-wrap}
  .form-input{width:100%; border:1px solid #e5e7eb; border-radius:12px; padding:.6rem .8rem;}
  .btn{display:inline-flex;align-items:center;gap:.5rem;font-weight:700;border-radius:12px;padding:.6rem 1rem;}
  .btn-dark{background:#111827;color:#fff;}
  .btn-light{background:#fff;border:1px solid #e5e7eb;}
  .btn-green{background:#16a34a;color:#fff;}
  .btn-amber{background:#f59e0b;color:#fff;}
  .btn-slate{background:#e5e7eb;color:#0f172a;}
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <h2 class="text-2xl font-extrabold text-slate-900">Grievance Details</h2>
    <a href="{{ route('admin.grievances') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-slate-200 bg-white hover:bg-slate-50 font-semibold">
      ← Back to Grievances
    </a>
  </div>

  {{-- flashes --}}
  @if(session('success'))
    <div class="p-3 rounded-lg border border-green-200 bg-green-50 text-green-800">{{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="p-3 rounded-lg border border-rose-200 bg-rose-50 text-rose-800">
      <ul class="list-disc pl-6">
        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
      </ul>
    </div>
  @endif

  <div class="card p-6">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
      <div>
        <div class="text-sm muted">Subject</div>
        <div class="text-lg font-bold">{{ $grievance->subject }}</div>
      </div>
      <div class="flex items-center gap-2">
        <span class="badge {{ str_replace('-','_', $grievance->status) }}">{{ ucfirst($grievance->status) }}</span>
        <span class="badge {{ $grievance->priority }}">{{ ucfirst($grievance->priority) }}</span>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
      <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/50">
        <div class="text-sm muted">Reported By</div>
        @php
          $u = $grievance->user;
          $name = trim(implode(' ', array_filter([
            $u->first_name ?? null,
            $u->middle_name ?? null,
            $u->last_name ?? null,
          ])));
          if ($name === '') { $name = $u->email ?? 'User #'.$u->id; }
        @endphp
        <div class="font-semibold">
          {{ $name }}
          @if(!empty($u?->email))
            <span class="muted mono text-xs"> &lt;{{ $u->email }}&gt;</span>
          @endif
        </div>
        <div class="text-xs muted mt-1">User ID: {{ $u->id ?? '—' }}</div>
      </div>

      <div class="p-4 rounded-lg border border-slate-200 bg-slate-50/50">
        <div class="text-sm muted">Timestamps</div>
        <div class="text-sm">
          <div>Created: <span class="font-semibold">{{ optional($grievance->created_at)->format('d M Y, h:i A') ?? '—' }}</span></div>
          <div>Updated: <span class="font-semibold">{{ optional($grievance->updated_at)->format('d M Y, h:i A') ?? '—' }}</span></div>
          @if($grievance->responded_at)
            <div>Responded: <span class="font-semibold">{{ optional($grievance->responded_at)->format('d M Y, h:i A') }}</span></div>
          @endif
          @if($grievance->resolved_at)
            <div>Resolved: <span class="font-semibold">{{ optional($grievance->resolved_at)->format('d M Y, h:i A') }}</span></div>
          @endif
        </div>
      </div>
    </div>

    <hr class="my-6 border-slate-200">

    <div>
      <div class="text-sm muted mb-2">Message</div>
      <div class="msg text-slate-900 leading-relaxed">{{ $grievance->message }}</div>
    </div>

    @if(!empty($attachments))
      <div class="mt-6">
        <div class="text-sm muted mb-2">Attachments</div>
        <ul class="list-disc pl-5 space-y-1">
          @foreach($attachments as $path)
            @php
              $url = Str::startsWith($path, ['http://','https://'])
                    ? $path
                    : (Str::startsWith($path, ['storage/','public/']) ? asset($path) : asset('storage/'.$path));
              $base = basename($path);
            @endphp
            <li>
              <a href="{{ $url }}" target="_blank" class="text-indigo-600 hover:underline">{{ $base }}</a>
            </li>
          @endforeach
        </ul>
      </div>
    @endif

    @if(!empty($grievance->response_message))
      <div class="mt-6">
        <div class="text-sm muted mb-2">Admin Response</div>
        <div class="p-4 rounded-lg border border-slate-200 bg-white msg">{{ $grievance->response_message }}</div>
      </div>
    @endif

    {{-- =====================  ADMIN RESPONSE BOX  ===================== --}}
    <hr class="my-6 border-slate-200">

    <form method="POST" action="{{ route('admin.grievances.respond', $grievance->id) }}">
      @csrf
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
          <label class="block text-sm font-semibold text-slate-700 mb-1">Add / Update Response</label>
          <textarea name="response_message" rows="5" class="form-input"
                    placeholder="Write your response for the candidate…">{{ old('response_message', $grievance->response_message) }}</textarea>
          <p class="text-xs muted mt-1">This message will be visible to the candidate on their “View Message” page.</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Status</label>
          <select name="status" class="form-input">
            @foreach(['open'=>'Open','in_progress'=>'In Progress','resolved'=>'Resolved','closed'=>'Closed'] as $k=>$v)
              <option value="{{ $k }}" @selected(old('status',$grievance->status)===$k)>{{ $v }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Priority</label>
          <select name="priority" class="form-input">
            @foreach(['low'=>'Low','normal'=>'Normal','high'=>'High','urgent'=>'Urgent'] as $k=>$v)
              <option value="{{ $k }}" @selected(old('priority',$grievance->priority)===$k)>{{ $v }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="mt-5 flex items-center gap-2 flex-wrap">
        <button type="submit" class="btn btn-dark">Save Response</button>

        <button type="submit" class="btn btn-amber"
                onclick="this.form.status.value='in_progress'">
          Mark In-Progress
        </button>

        <button type="submit" class="btn btn-green"
                onclick="this.form.status.value='resolved'">
          Mark Resolved
        </button>

        <button type="submit" class="btn btn-slate"
                onclick="this.form.status.value='closed'">
          Close
        </button>
      </div>
    </form>
    {{-- ================================================================ --}}
  </div>
</div>
@endsection
