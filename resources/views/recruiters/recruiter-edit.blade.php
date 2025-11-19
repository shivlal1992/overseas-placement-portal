@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Recruiter Profile</h2>

    {{-- Flash + validation --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
      // Normalize multi-selects / booleans
      $selectedSectors = old('sectors', is_array($recruiter->sectors ?? null) ? $recruiter->sectors : ( ($recruiter->sectors ?? null) ? explode(',', $recruiter->sectors) : [] ));
      $isPartnering    = (int) old('partnering_with_foreign_employers', (int)($recruiter->partnering_with_foreign_employers ?? 0));
      // Convenience: file links helper
      function file_link($path, $label='View current') {
        return $path ? '<a href="'.e(asset('storage/'.$path)).'" target="_blank" rel="noopener">'.$label.'</a>' : '<span class="text-muted">No file</span>';
      }
    @endphp

    <form action="{{ route('recruiters.profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

        {{-- SECTION A: Organization Details --}}
        <h4 class="mt-4">A. Organization Details</h4>

        <div class="form-group">
            <label>Agency Name *</label>
            <input type="text" name="agency_name" class="form-control" required
                   value="{{ old('agency_name', $recruiter->agency_name) }}">
        </div>

        <div class="form-group">
            <label>Organization Type *</label>
            <select name="organization_type" class="form-control" required>
                @php $org = old('organization_type', $recruiter->organization_type); @endphp
                <option value="">-- Select --</option>
                @foreach (['Proprietorship','Partnership','Pvt Ltd','Govt Org','Other'] as $opt)
                    <option value="{{ $opt }}" {{ $org===$opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Registration Number</label>
            <input type="text" name="registration_number" class="form-control"
                   value="{{ old('registration_number', $recruiter->registration_number) }}">
        </div>

        <div class="form-group">
            <label>Date of Incorporation</label>
            <input type="date" name="date_of_incorporation" class="form-control"
                   value="{{ old('date_of_incorporation', optional($recruiter->date_of_incorporation)->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label>PAN Number</label>
            <input type="text" name="pan_number" class="form-control"
                   value="{{ old('pan_number', $recruiter->pan_number) }}">
        </div>

        <div class="form-group">
            <label>GST Number</label>
            <input type="text" name="gst_number" class="form-control"
                   value="{{ old('gst_number', $recruiter->gst_number) }}">
        </div>

        <div class="form-group">
            <label>Registered Office Address</label>
            <textarea name="registered_office_address" class="form-control">{{ old('registered_office_address', $recruiter->registered_office_address) }}</textarea>
        </div>

        <div class="form-group">
            <label>Branch Offices</label>
            <textarea name="branch_offices" class="form-control">{{ old('branch_offices', $recruiter->branch_offices) }}</textarea>
        </div>

        {{-- SECTION B: Contact Details --}}
        <h4 class="mt-4">B. Contact Details</h4>

        <div class="form-group">
            <label>Authorized Person Name *</label>
            <input type="text" name="authorized_name" class="form-control" required
                   value="{{ old('authorized_name', $recruiter->authorized_name) }}">
        </div>

        <div class="form-group">
            <label>Designation</label>
            <input type="text" name="designation" class="form-control"
                   value="{{ old('designation', $recruiter->designation) }}">
        </div>

        <div class="form-group">
            <label>Mobile Number *</label>
            <input type="text" name="mobile_number" class="form-control" required
                   value="{{ old('mobile_number', $recruiter->mobile_number) }}">
        </div>

        <div class="form-group">
            <label>Email (for login) *</label>
            <input type="email" name="email" class="form-control" required
                   value="{{ old('email', $recruiter->email) }}">
        </div>

        <div class="form-group">
            <label>Alternate Contact</label>
            <input type="text" name="alternate_contact" class="form-control"
                   value="{{ old('alternate_contact', $recruiter->alternate_contact) }}">
        </div>

        {{-- SECTION C: Emigration Registration --}}
        <h4 class="mt-4">C. Emigration Registration</h4>

        <div class="form-group">
            <label>RA Number</label>
            <input type="text" name="ra_number" class="form-control"
                   value="{{ old('ra_number', $recruiter->ra_number) }}">
        </div>

        <div class="form-group">
            <label>Valid Till</label>
            <input type="date" name="valid_till" class="form-control"
                   value="{{ old('valid_till', optional($recruiter->valid_till)->format('Y-m-d')) }}">
        </div>

        <div class="form-group">
            <label>RA Certificate (Upload)</label>
            <input type="file" name="ra_certificate" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->ra_certificate ?? null) !!}
            </small>
        </div>

        {{-- SECTION D: Nature of Recruitment --}}
        <h4 class="mt-4">D. Nature of Recruitment</h4>

        <div class="form-group">
            <label>Sectors (Select Multiple)</label>
            <select name="sectors[]" class="form-control" multiple>
                @foreach (['Construction','Healthcare','Hospitality','IT','Manufacturing','Other'] as $opt)
                    <option value="{{ $opt }}" {{ in_array($opt, (array)$selectedSectors, true) ? 'selected' : '' }}>
                        {{ $opt }}
                    </option>
                @endforeach
            </select>
            @if(is_array($selectedSectors) && count($selectedSectors))
                <small class="form-text text-muted">Selected: {{ implode(', ', $selectedSectors) }}</small>
            @endif
        </div>

        <div class="form-group">
            <label>Countries of Operation</label>
            <input type="text" name="countries" class="form-control"
                   value="{{ old('countries', $recruiter->countries) }}">
        </div>

        <div class="form-group">
            <label>Average Candidates Per Year</label>
            <input type="number" name="avg_candidates_per_year" class="form-control"
                   value="{{ old('avg_candidates_per_year', $recruiter->avg_candidates_per_year) }}">
        </div>

        <div class="form-check">
            <input type="checkbox" name="partnering_with_foreign_employers" value="1" class="form-check-input"
                   {{ $isPartnering ? 'checked' : '' }}>
            <label class="form-check-label">Partnering with Foreign Employers</label>
        </div>

        <div class="form-group">
            <label>MOU / Contract (Upload)</label>
            <input type="file" name="mou_contract" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->mou_contract ?? null) !!}
            </small>
        </div>

        {{-- SECTION E: Document Checklist --}}
        <h4 class="mt-4">E. Document Checklist</h4>

        <div class="form-group">
            <label>Company Registration Certificate</label>
            <input type="file" name="company_registration_certificate" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->company_registration_certificate ?? null) !!}
            </small>
        </div>

        <div class="form-group">
            <label>PAN Card</label>
            <input type="file" name="pan_card_file" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->pan_card_file ?? null) !!}
            </small>
        </div>

        <div class="form-group">
            <label>GST Certificate</label>
            <input type="file" name="gst_certificate_file" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->gst_certificate_file ?? null) !!}
            </small>
        </div>

        <div class="form-group">
            <label>Emigration Certificate</label>
            <input type="file" name="emigration_certificate_file" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->emigration_certificate_file ?? null) !!}
            </small>
        </div>

        <div class="form-group">
            <label>MOU Agreement</label>
            <input type="file" name="mou_agreement_file" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->mou_agreement_file ?? null) !!}
            </small>
        </div>

        <div class="form-group">
            <label>Company Profile</label>
            <input type="file" name="company_profile_file" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->company_profile_file ?? null) !!}
            </small>
        </div>

        <div class="form-group">
            <label>Office Photos</label>
            <input type="file" name="office_photos" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->office_photos ?? null) !!}
            </small>
        </div>

        <div class="form-group">
            <label>Authorized Signatory ID</label>
            <input type="file" name="authorized_signatory_id" class="form-control">
            <small class="form-text text-muted">
                {!! file_link($recruiter->authorized_signatory_id ?? null) !!}
            </small>
        </div>

        {{-- SUBMIT --}}
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ url()->previous() }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div>
@endsection
