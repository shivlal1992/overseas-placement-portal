@php
    $fmt = fn($v) => is_null($v) ? '—' : ( ($v >= 0 ? '+' : '') . number_format($v, 1) . '%' );
    $cls = fn($v) => is_null($v) ? 'text-gray-400' : ($v >= 0 ? 'text-green-600' : 'text-red-600');
@endphp


@extends('layouts.role')

@section('content')
<div class="min-h-[calc(100vh-100px)] flex flex-col">

    <style>
        /* make sure footer isn't fixed on top by any global */
        footer, .site-footer {
            position: relative !important;
            top: auto !important;
            bottom: auto !important;
            z-index: 10;
        }
    </style>

    <main class="flex-1 max-w-7xl mx-auto px-6 py-8">

        {{-- Header --}}
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center gap-4">
                <!-- <img src="{{ asset('images/hp-logo.png') }}" alt="HP Logo" class="h-12 w-12 rounded-md object-cover"> -->
                <div>
                    <h1 class="text-2xl font-extrabold leading-tight">HP Overseas Job Portal - Admin Dashboard</h1>
                    <p class="text-gray-600">Government of Himachal Pradesh • System Administration</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M21 15v4a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7 10l5 5 5-5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M12 15V3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Export Report
                </button>

                <a href="#" 
   class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-full shadow">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
    <path d="M12 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
  Settings
</a>
            </div>
        </div>

{{-- Top stats (kept compact) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-2xl shadow">
        <div class="flex items-center gap-4">
            <div class="bg-blue-50 p-3 rounded-full">
                <svg class="w-7 h-7 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M16 11c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM8 11c1.657 0 3-1.343 3-3S9.657 5 8 5 5 6.343 5 8s1.343 3 3 3z" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M2 20a8 8 0 0 1 8-8h4a8 8 0 0 1 8 8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-bold">{{ number_format($metrics['totalCandidates']) }}</div>
                <div class="text-gray-500">Total Candidates</div>
                <div class="{{ $cls($metrics['trends']['candidates']) }} text-sm mt-1">
                    {{ $fmt($metrics['trends']['candidates']) }} this month
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <div class="flex items-center gap-4">
            <div class="bg-green-50 p-3 rounded-full">
                <svg class="w-7 h-7 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-bold">{{ number_format($metrics['activeJobs']) }}</div>
                <div class="text-gray-500">Active Jobs</div>
                <div class="{{ $cls($metrics['trends']['jobs']) }} text-sm mt-1">
                    {{ $fmt($metrics['trends']['jobs']) }} this month
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <div class="flex items-center gap-4">
            <div class="bg-orange-50 p-3 rounded-full">
                <svg class="w-7 h-7 text-orange-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M21 15v4a1 1 0 0 1-1 1h-7" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M3 8l6.5 6.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M14 7l3 3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-bold">{{ number_format($metrics['placements']) }}</div>
                <div class="text-gray-500">Placements</div>
                <div class="{{ $cls($metrics['trends']['placements']) }} text-sm mt-1">
                    {{ $fmt($metrics['trends']['placements']) }} this month
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow">
        <div class="flex items-center gap-4">
            <div class="bg-yellow-50 p-3 rounded-full">
                <svg class="w-7 h-7 text-yellow-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M3 21h18" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5 21V6h14v15" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <div class="text-2xl font-bold">{{ number_format($metrics['activeAgents']) }}</div>
                <div class="text-gray-500">Active Agents</div>
                <div class="{{ $cls($metrics['trends']['agents']) }} text-sm mt-1">
                    {{ $fmt($metrics['trends']['agents']) }} this month
                </div>
            </div>
        </div>
    </div>
</div>
      {{-- Analytics + System Health --}}
<div class="grid grid-cols-12 gap-8 mb-8">
    <!-- Platform Analytics -->
    <div id="aiMetricsBlock"
     data-ai-url="{{ $aiMetricsUrl ?? config('services.ai_metrics.url') }}"
     class="col-span-12 lg:col-span-8 bg-white p-6 rounded-2xl shadow">
  <h3 class="font-bold mb-4 flex items-center gap-2">
    <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
      <path d="M12 20V10M18 20V4M6 20v-6" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    Platform Analytics
  </h3>
  


  <h3 class="mb-4 flex items-center gap-2">AI Matching Performance</h3>

  <div class="grid grid-cols-2 gap-6">
    <div class="bg-gray-50 p-4 rounded-xl flex flex-col items-center justify-center">
      <svg class="w-6 h-6 text-green-600 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
        <path d="M12 20V10M18 20V4M6 20v-6" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <div class="text-2xl font-bold text-green-600">
  {{ isset($platform['accuracy_pct']) && $platform['accuracy_pct'] !== null
      ? number_format((float)$platform['accuracy_pct'], 1) . '%'
      : '—' }}
</div>
      <div class="text-gray-500 text-sm">Match Accuracy</div>
    </div>

    <div class="bg-gray-50 p-4 rounded-xl flex flex-col items-center justify-center">
      <svg class="w-6 h-6 text-blue-600 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
        <path d="M12 8v4l3 3" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="12" cy="12" r="10"/>
      </svg>
      <div class="text-2xl font-bold text-blue-600">
  {{ isset($platform['avg_response_sec']) && $platform['avg_response_sec'] !== null
      ? number_format((float)$platform['avg_response_sec'], 2) . ' s'
      : '—' }}
</div>
      <div class="text-gray-500 text-sm">Avg Response Time</div>
    </div>

    <div class="bg-gray-50 p-4 rounded-xl flex flex-col items-center justify-center">
      <svg class="w-6 h-6 text-red-600 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
        <path d="M3 12h18M12 3v18" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <div class="text-2xl font-bold text-red-600">
  {{ isset($platform['matches']) && $platform['matches'] !== null
      ? number_format((int)$platform['matches'])
      : '—' }}
</div>
      <div class="text-gray-500 text-sm">Matches Generated</div>
    </div>
  </div>
</div>
    <!-- System Health -->
   <div class="col-span-12 lg:col-span-4 bg-white p-6 rounded-2xl shadow">
        <h3 class="font-bold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 6v6l4 2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            System Health
        </h3>
        <ul class="space-y-3">
            <li class="flex justify-between">
  <span>API Response Time</span>
  <span class="text-green-600 font-bold">
    {{ $systemHealth['api_response_label'] ?? 'Unknown' }}
  </span>
</li>
            <li class="flex justify-between"><span>Database Performance</span><span class="text-green-600 font-bold">Optimal</span></li>
            <li class="flex justify-between">
  <span>AI Model Status</span>
  <span class="text-green-600 font-bold">
    {{ $systemHealth['ai_model_label'] ?? 'Unknown' }}
  </span>
</li>
            <li class="flex justify-between"><span>Security Status</span><span class="text-green-600 font-bold">Secure</span></li>
            <li class="flex justify-between"><span>Backup Status</span><span class="text-green-600 font-bold">Current</span></li>
        </ul>
    </div>
</div>

        {{-- Candidate Distribution (wider) + Admin Actions (right) --}}
<div class="grid grid-cols-12 gap-8 mb-8">
    <!-- Left: large distribution (8/12) -->
    <div class="col-span-12 lg:col-span-8 bg-white p-6 rounded-2xl shadow">
        <h3 class="font-bold mb-4">Candidate Distribution by District</h3>

        @php
            $rows = $districtRows ?? collect();
            $max  = max(1, (int) ($rows->max('cnt') ?? 0)); // avoid divide-by-zero
            // Keep your original color vibes per row (0..n)
            $bars = [
                'linear-gradient(90deg,#1e90ff,#2b9cff)',   // blue
                'linear-gradient(90deg,#2ecc71,#28b76b)',   // green
                'linear-gradient(90deg,#ff7a59,#ff6a3d)',   // orange
                'linear-gradient(90deg,#ffc857,#ffb020)',   // yellow
                'linear-gradient(90deg,#9aa0a6,#8d95a0)',   // gray
            ];
        @endphp

        {{-- Each row: label | bar | number --}}
        {{-- Using inline styles for percent widths so the bar visual matches numbers --}}
        <div class="space-y-4">
            @forelse($rows as $i => $r)
                @php
                    $label = $r->district ?? 'Others';
                    $cnt   = (int) $r->cnt;
                    $pct   = round(($cnt / $max) * 100); // width relative to top row
                    $bg    = $bars[$i] ?? end($bars);
                @endphp
                <div class="flex items-center gap-4">
                    <div class="w-32 text-gray-700">{{ $label }}</div>
                    <div class="flex-1">
                        <div class="relative h-3 bg-gray-200 rounded-full overflow-hidden">
                            <div class="absolute left-0 top-0 h-full rounded-full"
                                 style="width:{{ $pct }}%; background:{{ $bg }};"></div>
                        </div>
                    </div>
                    <div class="w-20 text-right text-gray-700 font-semibold">{{ number_format($cnt) }}</div>
                </div>
            @empty
                {{-- Fallback to preserve layout if no data --}}
                <div class="flex items-center gap-4">
                    <div class="w-32 text-gray-700">No data</div>
                    <div class="flex-1">
                        <div class="relative h-3 bg-gray-200 rounded-full overflow-hidden">
                            <div class="absolute left-0 top-0 h-full rounded-full"
                                 style="width:0%; background:linear-gradient(90deg,#9aa0a6,#8d95a0);"></div>
                        </div>
                    </div>
                    <div class="w-20 text-right text-gray-700 font-semibold">0</div>
                </div>
            @endforelse
        </div>

        {{-- Most In-Demand Skills --}}
        <h4 class="font-bold mt-6 mb-3">Most In-Demand Skills</h4>
        @php
            $skills = $skillRows ?? collect();
            // keep color accents similar to your static version order
            $skillAccents = [
                ['text' => 'text-blue-600',   'bg' => 'bg-gray-50'],
                ['text' => 'text-green-600',  'bg' => 'bg-gray-50'],
                ['text' => 'text-orange-600', 'bg' => 'bg-gray-50'],
                ['text' => 'text-yellow-600', 'bg' => 'bg-gray-50'],
            ];
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            @forelse($skills->take(4) as $i => $s)
                @php
                    $accent = $skillAccents[$i] ?? ['text' => 'text-blue-600', 'bg' => 'bg-gray-50'];
                @endphp
                <div class="{{ $accent['bg'] }} p-3 rounded text-center">
                    <div class="font-bold">{{ $s->label ?? '—' }}</div>
                    <div class="text-sm {{ $accent['text'] }}">{{ number_format((int)($s->cnt ?? 0)) }} candidates</div>
                </div>
            @empty
                {{-- Preserve grid layout with placeholders if no data --}}
                @for ($i = 0; $i < 4; $i++)
                    <div class="bg-gray-50 p-3 rounded text-center">
                        <div class="font-bold">—</div>
                        <div class="text-sm text-gray-400">0 candidates</div>
                    </div>
                @endfor
            @endforelse
        </div>
    </div>

    <!-- Right: Admin Actions (4/12) -->
    <div class="col-span-12 lg:col-span-4 bg-white p-6 rounded-2xl shadow">
        <h3 class="font-bold mb-4">Admin Actions</h3>

        {{-- Actions list: left icon + label (aligned left) --}}
        <ul class="space-y-3">
         <li>
    <a href="{{ route('admin.verifyAgents') }}" class="w-full flex items-center justify-between gap-3 bg-gray-50 px-4 py-3 rounded-full">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.4">
                    <path d="M3 7h18" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6 7v13" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M18 7v13" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M9 7v13" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="text-left">Verify New Agents</div>
        </div>
        <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
             fill="none" stroke="currentColor">
            <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>
</li>


            <li>
                <button class="w-full flex items-center justify-between gap-3 bg-gray-50 px-4 py-3 rounded-full">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.4">
                                <path d="M12 5v14M5 12h14" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="text-left"><a href="{{ route('admin.reports') }}" 
   class="flex items-center gap-3 bg-green-100 hover:bg-green-200 px-4 py-2 rounded-lg font-medium text-green-800">
   <span class="text-2xl font-bold">+</span> Generate Reports
</a></div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor">
                        <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </li>

            <li>
                <a href="{{ route('admin.grievances') }}" 
   class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-full shadow">
  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
    <path d="M12 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33" stroke-linecap="round" stroke-linejoin="round"/>
  </svg>
  Grievance Redressal
</a>
            </li>

            <li>
                <a href="{{ route('admin.interviews.index') }}"
   class="w-full flex items-center justify-between gap-3 bg-gray-50 px-4 py-3 rounded-full">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-orange-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.4">
                <path d="M12 2l2 6h6l-5 4 2 6-5-3-5 3 2-6L4 8h6z"
                      stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="text-left">Interviews Approval</div>
    </div>
    <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
         fill="none" stroke="currentColor">
        <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</a>
            </li>

            <!-- <li>
                <button class="w-full flex items-center justify-between gap-3 bg-gray-50 px-4 py-3 rounded-full">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="1.4">
                                <path d="M12 3v18M3 12h18" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="text-left">Backup System</div>
                    </div>
                    <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor">
                        <path d="M9 18l6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </li> -->
        </ul>
    </div>
</div>
       {{-- Recent Activity + Pending Approvals --}}
<div class="grid grid-cols-12 gap-8">
    <!-- Recent Activity -->
    <div class="col-span-12 lg:col-span-8 bg-white p-6 rounded-2xl shadow">
        <h3 class="font-bold mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <path d="M3 5h18M3 12h18M3 19h18" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Recent System Activity
        </h3>
        <ul class="space-y-4">
    {{-- ✅ Recruiter Approval --}}
    @if($recentRecruiter)
    <li class="flex justify-between items-start">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <div class="font-medium">New recruitment agent verified</div>
                <div class="text-gray-500 text-sm">{{ $recentRecruiter->agency_name }} approved for platform</div>
            </div>
        </div>
        <div class="text-sm text-gray-400">{{ $recentRecruiter->updated_at->diffForHumans() }}</div>
    </li>
    @endif

    {{-- ✅ Bulk Candidate Registration --}}
    @if($bulkCandidate)
    <li class="flex justify-between items-start">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                    <path d="M3 12h18M3 6h18M3 18h18" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <div class="font-medium">Bulk candidate registration</div>
                <div class="text-gray-500 text-sm">{{ $bulkCandidate->total }} new candidates added from {{ $bulkCandidate->district }} exchange</div>
            </div>
        </div>
        <div class="text-sm text-gray-400">{{ \Carbon\Carbon::parse($bulkCandidate->latest_time)->diffForHumans() }}</div>
    </li>
    @endif

            <li class="flex justify-between items-start">
  <div class="flex items-start gap-3">
    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
      <svg class="w-5 h-5 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
        <path d="M12 9v2m0 4h.01" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
    <div>
      <div class="font-medium">AI model update deployed</div>
      <div class="text-gray-500 text-sm">
        Matching accuracy change:
        <span class="{{ ($aiDelta['delta_pct'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }} font-semibold">
          {{ $aiDelta['delta_text'] ?? 'n/a' }}
        </span>
      </div>
    </div>
  </div>
  <div class="text-sm text-gray-400">
    {{ $aiDelta['when_human'] ?? '—' }}
  </div>
</li>
            <li class="flex justify-between items-start">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <path d="M3 12h18M3 6h18M3 18h18" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-medium">System maintenance completed</div>
                        <div class="text-gray-500 text-sm">Database optimization and security updates</div>
                    </div>
                </div>
                <div class="text-sm text-gray-400">2 days ago</div>
            </li>
        </ul>
    </div>

<div class="col-span-12 lg:col-span-4 bg-white p-6 rounded-2xl shadow">
    <h3 class="font-bold mb-4">Pending Approvals</h3>
    <ul class="space-y-3">
        {{-- Agent Verifications (leave static/dynamic to Laravel dev) --}}
        <li class="flex items-center justify-between gap-3 bg-yellow-50 px-4 py-3 rounded">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-yellow-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 2a7 7 0 0 1 7 7v5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M19 21H5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <div class="font-medium">Agent Verifications</div>
            <div class="text-sm text-gray-500">{{ $pendingApprovals ?? 0 }} pending</div>

        </div>
    </div>
    <a href="{{ route('admin.verifyAgents') }}" class="bg-blue-600 text-white px-3 py-1 rounded">Review</a>
</li>


        {{-- Interview Approvals --}}
        <li class="flex items-center justify-between gap-3 bg-blue-50 px-4 py-3 rounded">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M12 8v4l3 2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div>
                    <div class="font-medium">Interview Approvals</div>
                    <div class="text-sm text-gray-500">
                        {{ $pendingInterviewCount ?? 0 }} pending
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.interviews.index', ['status' => 'pending']) }}" class="bg-green-600 text-white px-3 py-1 rounded">
                Review
            </a>
        </li>

        {{-- Reported Issues --}}
        <li class="flex items-center justify-between gap-3 bg-red-50 px-4 py-3 rounded">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
            <svg class="w-5 h-5 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M12 9v2m0 4h.01" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div>
            <div class="font-medium">Reported Issues</div>
            <div class="text-sm text-gray-500">
                {{ $reportedIssuesOpen ?? 0 }} open
            </div>
        </div>
    </div>
    <a href="{{ route('admin.grievances') }}"
       class="bg-red-600 text-white px-3 py-1 rounded">
        {{ ($reportedIssuesOpen ?? 0) > 0 ? 'Urgent' : 'All Clear' }}
    </a>
</li>
    </ul>
</div>
        </div>

    </main>

    {{-- Place footer inside so it appears after page content --}}
    <div class="max-w-7xl mx-auto px-6 pb-8">
        @include('layouts.footer')
    </div>
</div>

//{{--<script>
//document.addEventListener('DOMContentLoaded', async () => {
//  const el = document.getElementById('aiMetricsBlock');
//  if (!el) return;
  //const url = (el.dataset.aiUrl || '').trim();
  //if (!url) return;

  //try {
    //const res = await fetch(url, { method: 'GET' });
    //if (!res.ok) throw new Error(`HTTP ${res.status}`);
    //const data = await res.json();

   // const acc = (typeof data.match_accuracy === 'number') ? `${data.match_accuracy.toFixed(1)}%` : '—';
    //const rt = (typeof data.avg_response_time_s === 'number') ? `${data.avg_response_time_s.toFixed(2)}s` : '—';
   // const mg = (typeof data.matches_generated === 'number') ? data.matches_generated.toLocaleString() : '—';

    //const accNode = el.querySelector('[data-ai="accuracy"]');
   // const rtNode = el.querySelector('[data-ai="resp-time"]');
   // const mgNode = el.querySelector('[data-ai="matches"]');
   // if (accNode) accNode.textContent = acc;
   // if (rtNode) rtNode.textContent = rt;
   // if (mgNode) mgNode.textContent = mg;
  //} catch (e) {
   // console.warn('AI metrics fetch failed:', e);
   // ['accuracy','resp-time','matches'].forEach(k => {
    //  const n = el.querySelector(`[data-ai="${k}"]`);
     // if (n) n.textContent = '—';
   // });
 // }
//});
//</script> --}}
@endsection
