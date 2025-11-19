@extends('layouts.role')

@push('styles')
<style>
  /* Soft page background that matches your theme */
  .themed-surface::before{
    content:""; position:fixed; inset:0; z-index:-1; pointer-events:none;
    background:
      radial-gradient(900px 480px at -10% 0%, rgba(29,78,216,.08), transparent 55%),
      radial-gradient(800px 520px at 110% 10%, rgba(14,165,233,.10), transparent 58%),
      radial-gradient(820px 600px at 50% 120%, rgba(16,185,129,.08), transparent 60%),
      linear-gradient(180deg,#f7f9fc 0%, #ffffff 70%);
  }

  /* Simple dashed file field wrapper without @apply (works without Tailwind compiler) */
  .file-tile {
    display:flex; align-items:center; justify-content:space-between; gap:.75rem;
    border:1px dashed rgb(203 213 225); background:rgba(248,250,252,.8);
    padding:.75rem 1rem; border-radius:.75rem; cursor:pointer;
  }
  .file-tile:hover{ background:rgba(248,250,252,1); }
  .file-icon {
    display:grid; place-items:center; width:36px; height:36px;
    border-radius:.5rem; background:rgba(238,242,255,1); color:rgb(79,70,229);
  }
</style>
@endpush

@section('content')
<div class="themed-surface">
  <div class="mx-auto w-full max-w-7xl px-6 py-8 md:py-10">

    {{-- Header --}}
<header class="mb-6 relative z-10">
  <div class="relative isolate overflow-hidden rounded-2xl p-6 text-white shadow ring-1 ring-white/20 bg-slate-900">
    <!-- gradient layer (painted behind the content) -->
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500"></div>

    <!-- soft blur highlight; keep it behind & non-interactive -->
    <div class="pointer-events-none absolute -right-24 -top-24 h-56 w-56 -z-10 rounded-full bg-white/15 blur-2xl"></div>

    <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Recruiter Registration</h1>
    <p class="mt-1 text-white/90">
      Tell us about your agency. Fields marked
      <span class="font-semibold text-amber-300">*</span> are required.
    </p>
  </div>
</header>


    {{-- Section tabs --}}
    <nav class="mb-6 -mt-3">
      <ol class="flex w-max max-w-full gap-2 overflow-x-auto rounded-xl bg-white p-2 shadow ring-1 ring-slate-200">
        <li><a href="#org" class="px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 rounded-lg">A. Organization</a></li>
        <li><a href="#contact" class="px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 rounded-lg">B. Contact</a></li>
        <li><a href="#emigration" class="px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 rounded-lg">C. Emigration</a></li>
        <li><a href="#nature" class="px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 rounded-lg">D. Recruitment</a></li>
        <li><a href="#docs" class="px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 rounded-lg">E. Documents</a></li>
      </ol>
    </nav>

    {{-- Card --}}
    <div class="rounded-2xl bg-white/95 p-6 shadow ring-1 ring-slate-200 md:p-8">
      {{-- Global errors --}}
      @if ($errors->any())
        <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
          <div class="font-semibold">Please fix the following:</div>
          <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('recruiters.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Honeypot --}}
        <div class="sr-only" aria-hidden="true">
          <label for="website">Leave this field empty</label>
          <input type="text" id="website" name="website" autocomplete="off" tabindex="-1">
          <input type="hidden" name="form_started_at" value="{{ now()->timestamp }}">
        </div>

        {{-- A. Organization --}}
        <section id="org" class="scroll-mt-28">
          <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-50 text-indigo-600">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M3 10.5l9-7 9 7V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1v-9.5z"/></svg>
            </span>
            A. Organization Details
          </h2>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-medium text-slate-700">Agency Name <span class="text-rose-600">*</span></label>
              <input type="text" name="agency_name" value="{{ old('agency_name') }}" required
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('agency_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Organization Type <span class="text-rose-600">*</span></label>
              <select name="organization_type" required
                      class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">-- Select --</option>
                @foreach (['Proprietorship','Partnership','Pvt Ltd','Govt Org','Other'] as $opt)
                  <option value="{{ $opt }}" @selected(old('organization_type')===$opt)>{{ $opt }}</option>
                @endforeach
              </select>
              @error('organization_type')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Registration Number</label>
              <input type="text" name="registration_number" value="{{ old('registration_number') }}"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('registration_number')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Date of Incorporation</label>
              <input type="date" name="date_of_incorporation" value="{{ old('date_of_incorporation') }}"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('date_of_incorporation')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">PAN Number</label>
              <input type="text" name="pan_number" value="{{ old('pan_number') }}" placeholder="ABCDE1234F"
                     pattern="[A-Z]{5}[0-9]{4}[A-Z]" maxlength="10"
                     class="mt-1 w-full uppercase rounded-lg border-slate-200 bg-white px-3 py-2 tracking-widest shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('pan_number')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">GST Number</label>
              <input type="text" name="gst_number" value="{{ old('gst_number') }}" placeholder="22ABCDE1234F1Z5"
                     pattern="[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]" maxlength="15"
                     class="mt-1 w-full uppercase rounded-lg border-slate-200 bg-white px-3 py-2 tracking-widest shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('gst_number')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
          </div>

          <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-medium text-slate-700">Registered Office Address</label>
              <textarea name="registered_office_address" rows="3"
                        class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('registered_office_address') }}</textarea>
              @error('registered_office_address')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Branch Offices</label>
              <textarea name="branch_offices" rows="3"
                        class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('branch_offices') }}</textarea>
              @error('branch_offices')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
          </div>
        </section>

        <hr class="my-8 border-slate-200">

        {{-- B. Contact --}}
        <section id="contact" class="scroll-mt-28">
          <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-50 text-indigo-600">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M2 5a2 2 0 012-2h2l2 4-2 1 2 3-2 1 2 4H4a2 2 0 01-2-2V5zm12 0h6a2 2 0 012 2v10a2 2 0 01-2 2h-6l-2-4 2-1-2-3 2-1-2-4z"/></svg>
            </span>
            B. Contact Details
          </h2>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-medium text-slate-700">Authorized Person Name <span class="text-rose-600">*</span></label>
              <input type="text" name="authorized_name" value="{{ old('authorized_name') }}" required
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('authorized_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Designation</label>
              <input type="text" name="designation" value="{{ old('designation') }}"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('designation')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Mobile Number <span class="text-rose-600">*</span></label>
              <input type="tel" name="mobile_number" value="{{ old('mobile_number') }}" required
                     pattern="^[6-9]\d{9}$" inputmode="numeric" maxlength="10" placeholder="10-digit number"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('mobile_number')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Email (for login) <span class="text-rose-600">*</span></label>
              <input type="email" name="email"
       value="{{ old('email', $recruiter->email ?? '') }}" required
       class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-slate-700">Alternate Contact</label>
              <input type="text" name="alternate_contact" value="{{ old('alternate_contact') }}"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('alternate_contact')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
          </div>
        </section>

        <hr class="my-8 border-slate-200">

        {{-- C. Emigration --}}
        <section id="emigration" class="scroll-mt-28">
          <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-50 text-indigo-600">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l8 4v6c0 5-3.5 9.74-8 10-4.5-.26-8-5-8-10V6l8-4z"/></svg>
            </span>
            C. Emigration Registration
          </h2>

          <div class="grid gap-4 sm:grid-cols-3">
            <div>
              <label class="block text-sm font-medium text-slate-700">RA Number</label>
              <input type="text" name="ra_number" value="{{ old('ra_number') }}"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('ra_number')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">Valid Till</label>
              <input type="date" name="valid_till" value="{{ old('valid_till') }}"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('valid_till')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
              <label class="block text-sm font-medium text-slate-700">RA Certificate (PDF/JPG, ≤ 5MB)</label>
              <label class="file-tile mt-1">
                <div class="flex items-center gap-3">
                  <span class="file-icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V9m0 0l-3 3m3-3l3 3"/></svg>
                  </span>
                  <span class="text-sm text-slate-700 file-name">Click to upload</span>
                </div>
                <span class="text-xs text-slate-400">PDF/JPG</span>
                <input type="file" name="ra_certificate" accept=".pdf,image/*" class="sr-only file-input">
              </label>
              @error('ra_certificate')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
          </div>
        </section>

        <hr class="my-8 border-slate-200">

        {{-- D. Nature --}}
        <section id="nature" class="scroll-mt-28">
          <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-slate-900">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-50 text-indigo-600">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h16v4H4zM4 10h10v4H4zM4 16h16v4H4z"/></svg>
            </span>
            D. Nature of Recruitment
          </h2>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-medium text-slate-700">Sectors (select multiple)</label>
              @php($sectors = old('sectors', []))
              <div class="mt-2 flex flex-wrap gap-2">
                @foreach (['Construction','Healthcare','Hospitality','IT','Manufacturing','Other'] as $s)
                  <label class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-700 hover:bg-slate-50">
                    <input type="checkbox" name="sectors[]" value="{{ $s }}" @checked(collect($sectors)->contains($s))
                           class="rounded text-indigo-600 focus:ring-indigo-500">
                    {{ $s }}
                  </label>
                @endforeach
              </div>
              @error('sectors')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Countries of Operation</label>
              <input type="text" name="countries" value="{{ old('countries') }}" placeholder="e.g., UAE, Saudi Arabia, Qatar"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('countries')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
              <label class="block text-sm font-medium text-slate-700">Average Candidates Per Year</label>
              <input type="number" name="avg_candidates_per_year" value="{{ old('avg_candidates_per_year') }}" min="0"
                     class="mt-1 w-full rounded-lg border-slate-200 bg-white px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
              @error('avg_candidates_per_year')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2">
              <input type="checkbox" name="partnering_with_foreign_employers" value="1" @checked(old('partnering_with_foreign_employers'))
                     class="h-4 w-4 rounded text-indigo-600 focus:ring-indigo-500">
              <label class="text-sm font-medium text-slate-700">Partnering with Foreign Employers</label>
            </div>

            <div class="sm:col-span-2">
              <label class="block text-sm font-medium text-slate-700">MOU / Contract (PDF/JPG, ≤ 5MB)</label>
              <label class="file-tile mt-1">
                <div class="flex items-center gap-3">
                  <span class="file-icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V9m0 0l-3 3m3-3l3 3"/></svg>
                  </span>
                  <span class="text-sm text-slate-700 file-name">Click to upload</span>
                </div>
                <span class="text-xs text-slate-400">PDF/JPG</span>
                <input type="file" name="mou_contract" accept=".pdf,image/*" class="sr-only file-input">
              </label>
              @error('mou_contract')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
          </div>
        </section>

        <hr class="my-8 border-slate-200">

        {{-- E. Documents --}}
        <section id="docs" class="scroll-mt-28">
          <h2 class="mb-2 flex items-center gap-2 text-lg font-bold text-slate-900">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-50 text-indigo-600">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 2h8l4 4v14a2 2 0 01-2 2H8a2 2 0 01-2-2V4a2 2 0 012-2z"/>
              </svg>
            </span>
            E. Documents
          </h2>
          <p class="mb-4 text-sm text-slate-600">Upload clear scans. PDFs or images up to 5MB each.</p>

          <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
              'company_registration_certificate' => 'Company Registration Certificate',
              'pan_card_file'                    => 'PAN Card',
              'gst_certificate_file'             => 'GST Certificate',
              'emigration_certificate_file'      => 'Emigration Certificate',
              'mou_agreement_file'               => 'MOU Agreement',
              'company_profile_file'             => 'Company Profile',
              'office_photos'                    => 'Office Photos',
              'authorized_signatory_id'          => 'Authorized Signatory ID',
            ] as $name => $label)
              <div>
                <label class="block text-sm font-medium text-slate-700">{{ $label }} (PDF/JPG, ≤ 5MB)</label>
                <label class="file-tile mt-1">
                  <div class="flex items-center gap-3">
                    <span class="file-icon">
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V9m0 0l-3 3m3-3l3 3"/></svg>
                    </span>
                    <span class="text-sm text-slate-700 file-name">Click to upload</span>
                  </div>
                  <span class="text-xs text-slate-400">PDF/JPG</span>
                  <input type="file" name="{{ $name }}" accept=".pdf,image/*" class="sr-only file-input">
                </label>
                @error($name)<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
              </div>
            @endforeach
          </div>
        </section>

        {{-- Consent --}}
        <div class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-4">
          <label class="flex items-start gap-3">
            <input type="checkbox" name="consent" value="1" @checked(old('consent'))
                   class="mt-1 h-4 w-4 rounded text-indigo-600 focus:ring-indigo-500" required>
            <span class="text-sm text-slate-700">
              I confirm the above information is true and I agree to the
              <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-500">Terms of Service</a> and
              <a href="#" class="font-semibold text-indigo-600 hover:text-indigo-500">Privacy Policy</a>.
            </span>
          </label>
        </div>

        {{-- Actions --}}
        <div class="mt-6 flex items-center justify-end gap-3">
          <a href="{{ url()->previous() }}"
             class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">
            Cancel
          </a>
          <button type="submit"
                  class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-300">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Register Recruiter
          </button>
        </div>
      </form>

      <p class="mt-4 text-xs text-slate-500">Tip: PDFs or images up to 5MB each. Sensitive IDs are stored securely; please redact anything not required.</p>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // Update "Click to upload" with chosen file name(s)
  document.addEventListener('change', function(e){
    if(!e.target.classList.contains('file-input')) return;
    const wrapper = e.target.closest('label.file-tile');
    const nameEl  = wrapper?.querySelector('.file-name');
    if(!nameEl) return;
    const files = Array.from(e.target.files || []);
    nameEl.textContent = files.length ? files.map(f => f.name).join(', ') : 'Click to upload';
  });
</script>
@endpush
