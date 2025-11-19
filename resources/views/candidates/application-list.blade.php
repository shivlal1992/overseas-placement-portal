@extends('layouts.app')

@section('content')
<div class="container py-6">
    <h2 class="text-xl font-bold mb-4">Your Job Applications</h2>

    @foreach($applications as $app)
    <a href="{{ route('candidate.application.status', $app->id) }}">
        <div class="p-4 rounded-lg border bg-white mb-3 flex justify-between items-center">
            <div>
                <div class="font-bold">{{ $app->jobPost->job_title }}</div>
                <div class="text-sm text-gray-600">{{ $app->jobPost->company_name }}</div>
            </div>
            <span class="px-3 py-1 rounded bg-indigo-100 text-indigo-700">
                {{ ucfirst($app->status) }}
            </span>
        </div>
    </a>
    @endforeach
</div>
@endsection
