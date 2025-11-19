@extends('layouts.app')

@section('content')
<div class="container py-6">

    <h2 class="text-xl font-bold mb-4">Application Status</h2>

    <div class="p-6 bg-white rounded-xl border shadow-sm">
        <h3 class="text-lg font-semibold">{{ $application->jobPost->job_title }}</h3>
        <p class="text-gray-600">{{ $application->jobPost->company_name }}</p>

        <div class="mt-4">
            <b>Status:</b>
            <span class="px-3 py-1 rounded bg-indigo-100 text-indigo-700">
                {{ ucfirst($application->status) }}
            </span>
        </div>

        {{-- Show Accept/Reject when recruiter hired --}}
        @if($application->status === 'hired' && $application->candidate_decision === 'pending')
        <div class="mt-6 flex gap-4">

            <form method="POST" action="{{ route('candidate.application.accept', $application->id) }}">
                @csrf
                <button class="px-4 py-2 bg-green-600 text-white rounded-lg">
                    Accept Offer
                </button>
            </form>

            <form method="POST" action="{{ route('candidate.application.reject', $application->id) }}">
                @csrf
                <button class="px-4 py-2 bg-red-600 text-white rounded-lg">
                    Reject Offer
                </button>
            </form>

        </div>
        @endif

        {{-- Accepted --}}
        @if($application->status === 'placed')
        <div class="mt-6 text-green-700 font-semibold">
            ✔ You have accepted this job offer.
        </div>
        @endif

        {{-- Rejected --}}
        @if($application->candidate_decision === 'rejected')
        <div class="mt-6 text-red-600 font-semibold">
            ✘ You rejected this job offer.
        </div>
        @endif

    </div>

</div>
@endsection
