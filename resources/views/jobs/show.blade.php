@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-3xl font-bold mb-6 text-gray-800">Job Details</h2>

        {{-- Grid Fields --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">

            <p><strong>Job Title:</strong> {{ $job->job_title }}</p>
            <p><strong>Job Reference:</strong> {{ $job->job_reference ?? '—' }}</p>
            <p><strong>Category:</strong> {{ $job->category }}</p>
            <p><strong>Sub Category:</strong> {{ $job->sub_category ?? '—' }}</p>
            <p><strong>Job Type:</strong> {{ $job->job_type }}</p>
            <p><strong>Work Mode:</strong> {{ $job->work_mode ?? '—' }}</p>
            <p><strong>Country:</strong> {{ $job->country }}</p>
            <p><strong>State:</strong> {{ $job->state ?? '—' }}</p>
            <p><strong>City:</strong> {{ $job->city }}</p>
            <p><strong>Zip:</strong> {{ $job->zip ?? '—' }}</p>
            <p><strong>Working Hours:</strong> {{ $job->working_hours ?? '—' }}</p>
            <p><strong>Time Zone:</strong> {{ $job->time_zone ?? '—' }}</p>

            <p><strong>Salary Min:</strong> ₹{{ $job->salary_min ?? '—' }}</p>
            <p><strong>Salary Max:</strong> ₹{{ $job->salary_max ?? '—' }}</p>
            <p><strong>Salary Period:</strong> {{ $job->salary_period ?? '—' }}</p>

            <p><strong>Benefits:</strong> {{ $job->benefits ?? '—' }}</p>
            <p><strong>Experience (Years):</strong> {{ $job->experience_years ?? '—' }}</p>
            <p><strong>Education Level:</strong> {{ $job->education_level ?? '—' }}</p>
            <p><strong>Skills:</strong> {{ $job->skills ?? '—' }}</p>
            <p><strong>Certifications:</strong> {{ $job->certifications ?? '—' }}</p>
            <p><strong>Languages:</strong> {{ $job->languages ?? '—' }}</p>

            <p><strong>Company Name:</strong> {{ $job->company_name }}</p>
            <p><strong>Company Size:</strong> {{ $job->company_size ?? '—' }}</p>
            <p><strong>Company Website:</strong>
                @if($job->company_website)
                    <a href="{{ $job->company_website }}" target="_blank" class="text-blue-600 underline">
                        {{ $job->company_website }}
                    </a>
                @else
                    —
                @endif
            </p>
            <p><strong>Industry Sector:</strong> {{ $job->industry_sector ?? '—' }}</p>
            <p><strong>Company Description:</strong> {{ $job->company_description ?? '—' }}</p>

            <p><strong>Application Deadline:</strong> {{ $job->application_deadline ?? '—' }}</p>
            <p><strong>Apply Method:</strong> {{ $job->apply_method ?? '—' }}</p>
            <p><strong>Contact Person:</strong> {{ $job->apply_contact_person ?? '—' }}</p>
            <p><strong>Apply Email:</strong> {{ $job->apply_email ?? '—' }}</p>
            <p><strong>Documents Required:</strong> {{ $job->documents_required ?? '—' }}</p>

            <p><strong>Visa Sponsorship:</strong> {{ $job->visa_sponsorship ?? '—' }}</p>
            <p><strong>Relocation Assistance:</strong> {{ $job->relocation_assistance ?? '—' }}</p>
            <p><strong>Preferred Start Date:</strong> {{ $job->preferred_start_date ?? '—' }}</p>
            <p><strong>Probation Period:</strong> {{ $job->probation_period ?? '—' }}</p>
            <p><strong>Travel Required:</strong> {{ $job->travel_required ?? '—' }}</p>

            <p><strong>Visibility:</strong> {{ $job->visibility ?? '—' }}</p>
            <p><strong>Status:</strong> {{ $job->status }}</p>
            <p><strong>Posting Duration:</strong> {{ $job->posting_duration ?? '—' }}</p>
            <p><strong>Recruiter ID:</strong> {{ $job->recruiter_id ?? '—' }}</p>

        </div>

        {{-- Long Text Sections --}}
        <div class="mt-8 space-y-6">
            <div>
                <h3 class="font-semibold text-lg mb-2">Job Summary</h3>
                <p class="text-gray-600 whitespace-pre-line">{{ $job->summary ?? '—' }}</p>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-2">Responsibilities</h3>
                <p class="text-gray-600 whitespace-pre-line">{{ $job->responsibilities ?? '—' }}</p>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-2">Deliverables</h3>
                <p class="text-gray-600 whitespace-pre-line">{{ $job->deliverables ?? '—' }}</p>
            </div>

            <div>
                <h3 class="font-semibold text-lg mb-2">Working Conditions</h3>
                <p class="text-gray-600 whitespace-pre-line">{{ $job->working_conditions ?? '—' }}</p>
            </div>
        </div>

        {{-- Back Button --}}
        <div class="mt-10">
            <a href="{{ route('jobs.list') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                ← Back to Job List
            </a>
        </div>
    </div>
</div>
@endsection
