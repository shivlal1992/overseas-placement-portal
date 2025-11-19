@extends('layouts.role')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
  {{-- Header --}}
  <div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold">Grievance Redressal</h2>
    <a href="{{ route('admin.dashboard') }}"
       class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-full shadow">
      ← Back to Dashboard
    </a>
  </div>

  {{-- Filters --}}
  @php
    $curr = request('status');
    $chip = function(string $label, ?string $val) use ($curr) {
      $is = ($curr === $val) || ($val === null && empty($curr));
      $url = $val ? route('admin.grievances', ['status'=>$val]) : route('admin.grievances');
      return '<a href="'.$url.'" class="px-3 py-1 rounded-full text-sm '
           .($is ? 'bg-blue-600 text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50')
           .'">'.$label.'</a>';
    };
  @endphp
  <div class="flex flex-wrap gap-2">
    {!! $chip('All', null) !!}
    {!! $chip('Open', 'open') !!}
    {!! $chip('In-Progress', 'in_progress') !!}
    {!! $chip('Resolved', 'resolved') !!}
    {!! $chip('Closed', 'closed') !!}
  </div>

  {{-- Table --}}
  <div class="bg-white shadow rounded-2xl overflow-hidden">
    <table class="min-w-full border border-gray-200 text-sm">
      <thead class="bg-gray-50 text-gray-700">
        <tr>
          <th class="px-4 py-2 text-left">ID</th>
          <th class="px-4 py-2 text-left">User</th>
          <th class="px-4 py-2 text-left">Email</th>
          <th class="px-4 py-2 text-left">Subject</th>
          <th class="px-4 py-2 text-left">Priority</th>
          <th class="px-4 py-2 text-left">Status</th>
          <th class="px-4 py-2 text-left">Created</th>
          <th class="px-4 py-2 text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($grievances as $g)
          @php
            $status = strtolower($g->status ?? 'open');
            $priority = strtolower($g->priority ?? 'normal');

            $statusBadge = [
              'open'        => 'bg-red-100 text-red-700 ring-1 ring-red-200',
              'in_progress' => 'bg-yellow-100 text-yellow-700 ring-1 ring-yellow-200',
              'resolved'    => 'bg-green-100 text-green-700 ring-1 ring-green-200',
              'closed'      => 'bg-gray-100 text-gray-700 ring-1 ring-gray-200',
            ][$status] ?? 'bg-gray-100 text-gray-700 ring-1 ring-gray-200';

            $prioBadge = [
              'low'    => 'bg-gray-100 text-gray-700 ring-1 ring-gray-200',
              'normal' => 'bg-blue-100 text-blue-700 ring-1 ring-blue-200',
              'high'   => 'bg-orange-100 text-orange-700 ring-1 ring-orange-200',
              'urgent' => 'bg-red-100 text-red-700 ring-1 ring-red-200',
            ][$priority] ?? 'bg-gray-100 text-gray-700 ring-1 ring-gray-200';

            $actions = [];
            if (in_array($status, ['open','in_progress'])) {
              $actions = [
                ['label'=>'Mark Resolved','to'=>'resolved','class'=>'bg-green-600 hover:bg-green-700'],
                ['label'=>'Close','to'=>'closed','class'=>'bg-gray-800 hover:bg-black'],
              ];
              if ($status==='open') {
                array_unshift($actions, ['label'=>'Start Progress','to'=>'in_progress','class'=>'bg-yellow-600 hover:bg-yellow-700']);
              }
            } else {
              $actions = [['label'=>'Reopen','to'=>'open','class'=>'bg-blue-600 hover:bg-blue-700']];
            }
          @endphp

          <tr class="border-t">
            <td class="px-4 py-2 font-semibold">#{{ $g->id }}</td>
            <td class="px-4 py-2">{{ $g->user_name ?? '—' }}</td>
            <td class="px-4 py-2">{{ $g->user_email ?? '—' }}</td>
            <td class="px-4 py-2">{{ $g->subject ?? '—' }}</td>
            <td class="px-4 py-2">
              <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $prioBadge }}">{{ ucfirst($priority) }}</span>
            </td>
            <td class="px-4 py-2">
              <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusBadge }}">
                {{ str_replace('_',' ', ucfirst($status)) }}
              </span>
            </td>
            <td class="px-4 py-2">
              {{ \Carbon\Carbon::parse($g->created_at)->format('d M Y, h:i A') }}
            </td>
            <td class="px-4 py-2">
              <div class="flex items-center justify-end gap-2 flex-wrap">

                {{-- View Button --}}
                <a href="{{ route('admin.grievances.show', $g->id) }}"
                   class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">
                  View
                </a>

                {{-- Status Actions --}}
                @foreach($actions as $act)
                  <form method="POST" action="{{ route('admin.grievances.updateStatus', $g->id) }}"
                        onsubmit="return confirm('Change status to {{ $act['to'] }}?');">
                    @csrf
                    <input type="hidden" name="status" value="{{ $act['to'] }}">
                    <button type="submit"
                      class="inline-flex items-center px-3 py-1 rounded-lg text-white {{ $act['class'] }}">
                      {{ $act['label'] }}
                    </button>
                  </form>
                @endforeach
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="8" class="px-4 py-8 text-center text-gray-500">No grievances found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div>{{ $grievances->withQueryString()->links() }}</div>
</div>
@endsection
