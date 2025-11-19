@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Job Reports</h2>

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 text-sm rounded-lg overflow-hidden">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Job Title</th>
                    <th class="p-3 text-left">Company</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
            @forelse($jobs as $job)
                <tr class="hover:bg-blue-50 transition">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3 font-medium text-blue-700">{{ $job->job_title }}</td>
                    <td class="p-3">{{ $job->company_name }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold 
                            @if($job->status == 'Active') bg-green-100 text-green-700
                            @elseif($job->status == 'Inactive') bg-red-100 text-red-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ $job->status }}
                        </span>
                    </td>

                    {{-- ✅ Action Buttons (Always Visible, Colored, Aligned) --}}
                    <td class="p-3">
                        <div class="flex flex-wrap gap-2">
                            {{-- View --}}
                            <a href="{{ route('jobs.view', $job->id) }}"
                               class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 shadow-sm transition">
                                View
                            </a>

                            {{-- Edit --}}
                            <a href="{{ route('jobs.edit', $job->id) }}"
                               class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600 shadow-sm transition">
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('jobs.delete', $job->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this job?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 shadow-sm transition">
                                    Delete
                                </button>
                            </form>

                            {{-- Activate / Deactivate --}}
                            @if($job->status !== 'Active')
                                <form action="{{ route('jobs.activate', $job->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1 bg-green-600 text-white rounded text-xs hover:bg-green-700 shadow-sm transition">
                                        Activate
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('jobs.deactivate', $job->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="px-3 py-1 bg-gray-600 text-white rounded text-xs hover:bg-gray-700 shadow-sm transition">
                                        Deactivate
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">
                        No jobs found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
