@extends('layouts.role')

@push('styles')
<style>
  .badge {
    display:inline-flex;align-items:center;font-weight:700;
    border-radius:999px;padding:.25rem .6rem;font-size:.75rem
  }
  .badge.open{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
  .badge.in_progress{background:#fff7ed;color:#9a3412;border:1px solid #fed7aa}
  .badge.resolved{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
  .badge.closed{background:#f1f5f9;color:#334155;border:1px solid #e2e8f0}
  .badge.low{background:#eef2ff;color:#3730a3;border:1px solid #e0e7ff}
  .badge.normal{background:#f1f5f9;color:#0f172a;border:1px solid #e2e8f0}
  .badge.high{background:#fef9c3;color:#854d0e;border:1px solid #fde68a}
  .badge.urgent{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
  .card {
    background:#fff;border:1px solid #e5e7eb;
    border-radius:16px;box-shadow:0 8px 24px rgba(2,6,23,.06)
  }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

  {{-- Header --}}
  <div class="flex items-center justify-between">
    <h2 class="text-2xl font-extrabold text-slate-900">My Grievances</h2>
    <div class="flex items-center gap-3">
      {{-- Back to Grievance Form --}}
      <a href="{{ route('grievance.form') }}"
         class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-slate-200 bg-white hover:bg-slate-50 font-semibold">
        ← Back to Grievance Form
      </a>
    </div>
  </div>

  {{-- Table --}}
  <div class="card p-6 overflow-x-auto">
    @if($grievances->isEmpty())
      <p class="text-center text-gray-500">No grievances submitted yet.</p>
    @else
      <table class="min-w-full border-collapse">
        <thead>
          <tr class="bg-slate-100 text-left text-sm font-semibold text-slate-700">
            <th class="px-4 py-3 border-b">#</th>
            <th class="px-4 py-3 border-b">Subject</th>
            <th class="px-4 py-3 border-b">Priority</th>
            <th class="px-4 py-3 border-b">Status</th>
            <th class="px-4 py-3 border-b">Created At</th>
            <th class="px-4 py-3 border-b text-center">Actions</th>
          </tr>
        </thead>
        <tbody class="text-sm text-slate-800">
          @foreach($grievances as $index => $g)
          <tr class="border-b hover:bg-slate-50 transition">
            <td class="px-4 py-3 font-medium">{{ $index + 1 }}</td>
            <td class="px-4 py-3">{{ $g->subject }}</td>
            <td class="px-4 py-3">
              <span class="badge {{ $g->priority }}">{{ ucfirst($g->priority) }}</span>
            </td>
            <td class="px-4 py-3">
              <span class="badge {{ str_replace('-','_', $g->status) }}">{{ ucfirst($g->status) }}</span>
            </td>
            <td class="px-4 py-3">{{ optional($g->created_at)->format('d M Y, h:i A') }}</td>
            <td class="px-4 py-3 text-center">
              <a href="{{ route('grievances.view', $g->id) }}"
                 class="text-indigo-600 hover:underline font-semibold">
                View Message →
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</div>
@endsection
