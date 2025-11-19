@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-4 text-gray-800">
            Jobs Posted by {{ $recruiter->agency_name ?? 'Recruiter' }}
        </h2>

        @if($jobs->isEmpty())
            <p class="text-gray-500">No job posts found for this recruiter.</p>
        @else
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">ID</th>
                        <th class="border px-4 py-2">Job Title</th>
                        <th class="border px-4 py-2">Company</th>
                        <th class="border px-4 py-2">Applications</th>
                        <th class="border px-4 py-2">Status</th>
                        <th class="border px-4 py-2">Posted On</th>
                        <!-- <th class="border px-4 py-2">Action</th> -->
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jobs as $job)
                    <tr>
                        <td class="border px-4 py-2">{{ $job->id }}</td>
                        <td class="border px-4 py-2">{{ $job->job_title }}</td>
                        <td class="border px-4 py-2">{{ $job->company_name }}</td>
                        <td class="border px-4 py-2">{{ $job->applications_count }}</td>
                        <td class="border px-4 py-2">{{ ucfirst($job->status) }}</td>
                        <td class="border px-4 py-2">{{ $job->created_at->format('d M Y') }}</td>
                        <!-- <td class="border px-4 py-2">
                            <a href="/jobs/{{ $job->id }}" class="text-blue-600 hover:underline">View</a>
                        </td> -->
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
