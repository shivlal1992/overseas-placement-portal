@extends('layouts.role')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
  <div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold">Grievance Details</h2>
    <a href="{{ route('grievances.my') }}"
       class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold">
      ← Back to My Grievances
    </a>
  </div>

  <div class="bg-white rounded-xl shadow p-6 space-y-4 border border-slate-200">
    <div class="flex items-center justify-between">
      <div>
        <div class="text-sm text-gray-500">Subject</div>
        <div class="text-lg font-semibold">{{ $grievance->subject }}</div>
      </div>
      <div class="flex items-center gap-2">
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 border">{{ ucfirst($grievance->priority) }}</span>
        <span class="px-3 py-1 rounded-full text-xs font-bold 
          {{ $grievance->status == 'resolved' ? 'bg-green-100 text-green-800 border-green-300' :
             ($grievance->status == 'in_progress' ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : 'bg-red-100 text-red-800 border-red-300') }}">
          {{ ucfirst($grievance->status) }}
        </span>
      </div>
    </div>

    <hr>

    <div>
      <div class="text-sm text-gray-500">Your Message</div>
      <div class="whitespace-pre-wrap text-gray-800 mt-1">{{ $grievance->message }}</div>
    </div>

    @if(!empty($grievance->attachments))
      <div>
        <div class="text-sm text-gray-500">Attachment</div>
        @php
          $attachments = json_decode($grievance->attachments, true);
          if (!is_array($attachments)) $attachments = [$grievance->attachments];
        @endphp
        <ul class="list-disc pl-6 mt-1">
          @foreach($attachments as $a)
            <li><a href="{{ asset('storage/'.$a) }}" target="_blank" class="text-blue-600 hover:underline">{{ basename($a) }}</a></li>
          @endforeach
        </ul>
      </div>
    @endif

    @if(!empty($grievance->response_message))
      <div>
        <div class="text-sm text-gray-500">Admin’s Response</div>
        <div class="p-4 bg-green-50 border border-green-200 rounded-lg mt-1 whitespace-pre-wrap">
          {{ $grievance->response_message }}
        </div>
        <div class="text-xs text-gray-500 mt-1">
          Responded on {{ optional($grievance->responded_at)->format('d M Y, h:i A') ?? '—' }}
        </div>
      </div>
    @else
      <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800">
        The grievance has not been responded to yet.
      </div>
    @endif
  </div>
</div>
@endsection
