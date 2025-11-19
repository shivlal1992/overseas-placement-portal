@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-4">Edit Job Post</h2>

    <form action="{{ route('jobs.update', $job->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- ✅ Job Basic Info --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold">Job Title</label>
                <input type="text" name="job_title" value="{{ old('job_title', $job->job_title) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Job Reference</label>
                <input type="text" name="job_reference" value="{{ old('job_reference', $job->job_reference) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Category</label>
                <input type="text" name="category" value="{{ old('category', $job->category) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Sub Category</label>
                <input type="text" name="sub_category" value="{{ old('sub_category', $job->sub_category) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Job Type</label>
                <input type="text" name="job_type" value="{{ old('job_type', $job->job_type) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Work Mode</label>
                <input type="text" name="work_mode" value="{{ old('work_mode', $job->work_mode) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Working Hours</label>
                <input type="text" name="working_hours" value="{{ old('working_hours', $job->working_hours) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Time Zone</label>
                <input type="text" name="time_zone" value="{{ old('time_zone', $job->time_zone) }}" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- ✅ Location --}}
        <div class="grid grid-cols-4 gap-4">
            <div>
                <label class="block font-semibold">Country</label>
                <input type="text" name="country" value="{{ old('country', $job->country) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">State</label>
                <input type="text" name="state" value="{{ old('state', $job->state) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">City</label>
                <input type="text" name="city" value="{{ old('city', $job->city) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">ZIP</label>
                <input type="text" name="zip" value="{{ old('zip', $job->zip) }}" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- ✅ Salary --}}
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Salary Min</label>
                <input type="number" name="salary_min" value="{{ old('salary_min', $job->salary_min) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Salary Max</label>
                <input type="number" name="salary_max" value="{{ old('salary_max', $job->salary_max) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Salary Period</label>
                <input type="text" name="salary_period" value="{{ old('salary_period', $job->salary_period) }}" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- ✅ Job Requirements --}}
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Experience (Years)</label>
                <input type="text" name="experience_years" value="{{ old('experience_years', $job->experience_years) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Education Level</label>
                <input type="text" name="education_level" value="{{ old('education_level', $job->education_level) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Certifications</label>
                <input type="text" name="certifications" value="{{ old('certifications', $job->certifications) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div>
            <label class="block font-semibold">Skills</label>
            <textarea name="skills" rows="2" class="w-full border rounded p-2">{{ old('skills', $job->skills) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Languages</label>
            <textarea name="languages" rows="2" class="w-full border rounded p-2">{{ old('languages', $job->languages) }}</textarea>
        </div>

        {{-- ✅ Job Description --}}
        <div>
            <label class="block font-semibold">Summary</label>
            <textarea name="summary" rows="3" class="w-full border rounded p-2">{{ old('summary', $job->summary) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Responsibilities</label>
            <textarea name="responsibilities" rows="3" class="w-full border rounded p-2">{{ old('responsibilities', $job->responsibilities) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Deliverables</label>
            <textarea name="deliverables" rows="3" class="w-full border rounded p-2">{{ old('deliverables', $job->deliverables) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Working Conditions</label>
            <textarea name="working_conditions" rows="2" class="w-full border rounded p-2">{{ old('working_conditions', $job->working_conditions) }}</textarea>
        </div>

        {{-- ✅ Company Info --}}
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name', $job->company_name) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Company Size</label>
                <input type="text" name="company_size" value="{{ old('company_size', $job->company_size) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Industry Sector</label>
                <input type="text" name="industry_sector" value="{{ old('industry_sector', $job->industry_sector) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div>
            <label class="block font-semibold">Company Website</label>
            <input type="text" name="company_website" value="{{ old('company_website', $job->company_website) }}" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-semibold">Company Description</label>
            <textarea name="company_description" rows="3" class="w-full border rounded p-2">{{ old('company_description', $job->company_description) }}</textarea>
        </div>

        {{-- ✅ Application Details --}}
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Application Deadline</label>
                <input type="date" name="application_deadline" value="{{ old('application_deadline', $job->application_deadline) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Apply Method</label>
                <input type="text" name="apply_method" value="{{ old('apply_method', $job->apply_method) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Apply Contact Person</label>
                <input type="text" name="apply_contact_person" value="{{ old('apply_contact_person', $job->apply_contact_person) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold">Apply Email</label>
                <input type="email" name="apply_email" value="{{ old('apply_email', $job->apply_email) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Documents Required</label>
                <input type="text" name="documents_required" value="{{ old('documents_required', $job->documents_required) }}" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- ✅ Other Conditions --}}
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Visa Sponsorship</label>
                <input type="text" name="visa_sponsorship" value="{{ old('visa_sponsorship', $job->visa_sponsorship) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Relocation Assistance</label>
                <input type="text" name="relocation_assistance" value="{{ old('relocation_assistance', $job->relocation_assistance) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Preferred Start Date</label>
                <input type="date" name="preferred_start_date" value="{{ old('preferred_start_date', $job->preferred_start_date) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">Probation Period</label>
                <input type="text" name="probation_period" value="{{ old('probation_period', $job->probation_period) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Travel Required</label>
                <input type="text" name="travel_required" value="{{ old('travel_required', $job->travel_required) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-semibold">Visibility</label>
                <input type="text" name="visibility" value="{{ old('visibility', $job->visibility) }}" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- ✅ Status & Duration --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold">Status</label>
                <select name="status" class="w-full border rounded p-2">
                    <option value="active" {{ $job->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $job->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold">Posting Duration</label>
                <input type="text" name="posting_duration" value="{{ old('posting_duration', $job->posting_duration) }}" class="w-full border rounded p-2">
            </div>
        </div>

        {{-- ✅ Submit Buttons --}}
        <div class="pt-6 flex justify-start gap-3">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update Job</button>
            <a href="{{ route('recruiters.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
        </div>
    </form>
</div>
@endsection
