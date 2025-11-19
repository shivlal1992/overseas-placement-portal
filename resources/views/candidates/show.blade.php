@extends('layouts.app')

@push('styles')
<style>
  /* Ambient background */
  .surface{ position:relative; z-index:0; }
  .surface::before{
    content:""; position:fixed; inset:0; z-index:-1; pointer-events:none;
    background:
      radial-gradient(900px 480px at -10% 0%, rgba(29,78,216,.08), transparent 55%),
      radial-gradient(800px 520px at 110% 10%, rgba(14,165,233,.10), transparent 58%),
      radial-gradient(820px 600px at 50% 120%, rgba(16,185,129,.08), transparent 60%),
      linear-gradient(180deg,#f7f9fc 0%, #ffffff 70%);
  }

  /* Full-bleed helper */
  .hero-bleed{ position:relative; left:50%; right:50%; margin-left:-50vw; margin-right:-50vw; width:100vw; }
  .hero-gradient{
    background:
      radial-gradient(1000px 520px at 0% 0%, rgba(99,102,241,.15), transparent 60%),
      radial-gradient(1000px 520px at 100% 0%, rgba(45,212,191,.15), transparent 60%),
      linear-gradient(90deg,#6366f1 0%, #a855f7 45%, #06b6d4 100%);
  }

  /* Chips */
  .chip{display:inline-flex;align-items:center;gap:.5rem;padding:.375rem .7rem;border-radius:999px;
        background:rgba(255,255,255,.15); color:#fff; font-weight:600; font-size:.85rem}

  /* Definition list – tidy labels & values */
  .def{display:grid;grid-template-columns:1fr;row-gap:.8rem}
  .def > div{display:grid;grid-template-columns: 200px 1fr;align-items:start;column-gap:1rem}
  .def dt{font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;color:#64748b}
  .def dd{color:#0f172a;font-weight:600}
  @media (max-width: 640px){
    .def > div{grid-template-columns:1fr}
  }

  /* Sticky aside */
  @media (min-width: 1024px){
    .sticky-rail{ position: sticky; top: 90px; }
  }
</style>
@endpush

@section('content')
@php
  /** @var \App\Models\User|\App\Models\Candidate $c */
  $c = $candidate ?? Auth::user();

  $avatar = $c && $c->profile_image ? asset('storage/'.$c->profile_image) : asset('images/avatar.png');
  $email  = $c?->email ?? $c?->email_id ?? '—';

  $fields = ['first_name','last_name','email_id','mobile_number','profile_image'];
  $filled = 0; if ($c) { foreach ($fields as $f) { if (!empty($c->$f)) $filled++; } }
  $pc = (int) round(($filled / max(count($fields),1)) * 100);

  $latestApp = $latestApplication ?? ($application ?? null);
  $docResume       = $c->resume_file            ?? ($latestApp->resume       ?? null);
  $docPassport     = $c->passport_copy          ?? ($latestApp->passport     ?? null);
  $docCertificates = $c->education_certificates ?? ($latestApp->certificates ?? null);
  $docPhoto        = $c->photograph             ?? ($latestApp->photo        ?? null);
  $fileUrl = fn($path) => $path ? asset('storage/'.$path) : null;

  $experienceMonths = isset($c->total_work_experience) ? (int)$c->total_work_experience : 0;
  $langsCount = 0;
  if (!empty($c->languages_known)) {
      $langsCount = count(array_filter(preg_split('/[,;|]/', $c->languages_known)));
  }

  // 🔐 Only the candidate themself (owner) can edit & see quick links
  $viewer  = auth()->user();
  $isOwner = $viewer
          && $c
          && (int)$viewer->id === (int)$c->id
          && in_array($viewer->role, ['user','candidate'], true);
@endphp

<div class="surface">

  {{-- ===== HERO ===== --}}
  <section class="hero-bleed">
    <div class="hero-gradient">
      <div class="px-4 md:px-8 py-8">
        <div class="flex flex-col lg:flex-row lg:items-center gap-6">

          {{-- Identity --}}
          <div class="flex items-center gap-4 min-w-0">
            <img src="{{ $avatar }}" alt="Profile photo"
                 class="h-18 w-18 md:h-20 md:w-20 rounded-2xl ring-2 ring-white/90 object-cover shadow" />
            <div class="min-w-0">
              <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-white truncate">
                {{ trim(($c?->first_name ?? '').' '.($c?->middle_name ?? '').' '.($c?->last_name ?? '')) ?: 'Candidate' }}
              </h1>

              <div class="text-white/90 mt-1 flex flex-wrap items-center gap-x-6 gap-y-1">
                <span class="truncate"><i class="bi bi-envelope"></i> {{ $email }}</span>
                @if($c?->mobile_number)
                  <span><i class="bi bi-telephone"></i> {{ $c->mobile_number }}</span>
                @endif
              </div>

              <div class="mt-3 flex flex-wrap items-center gap-2">
                <span class="chip"><i class="bi bi-patch-check-fill"></i> Profile Active</span>
                @if($c?->qualification)
                  <span class="chip"><i class="bi bi-mortarboard-fill"></i> {{ $c->qualification }}</span>
                @endif
                <span class="chip"><i class="bi bi-briefcase-fill"></i> {{ $experienceMonths }} months</span>
                <span class="chip"><i class="bi bi-translate"></i> {{ $langsCount }} languages</span>
              </div>

              <p class="text-xs text-white/80 mt-1">Last updated: {{ $c?->updated_at ? $c->updated_at->diffForHumans() : 'N/A' }}</p>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  {{-- ===== CONTENT ===== --}}
  <div class="mx-auto w-full max-w-7xl px-4 md:px-8 py-8 space-y-8">

    <section class="grid grid-cols-1 gap-8 lg:grid-cols-3">

      {{-- LEFT rail (main info) --}}
      <div class="space-y-8 lg:col-span-2">

        {{-- Snapshot (Basic details) --}}
        <div class="fx-card p-6 shadow-sm">
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-extrabold text-slate-900 flex items-center gap-2">
              <i class="bi bi-person-badge"></i> Profile Snapshot
            </h2>
          </div>

          <div class="def">
            <div><dt>First Name</dt><dd>{{ $c?->first_name ?? '—' }}</dd></div>
            <div><dt>Middle Name</dt><dd>{{ $c?->middle_name ?? '—' }}</dd></div>
            <div><dt>Last Name</dt><dd>{{ $c?->last_name ?? '—' }}</dd></div>
            <div><dt>Email</dt><dd>{{ $email }}</dd></div>
            <div><dt>Mobile</dt><dd>{{ $c?->mobile_number ?? '—' }}</dd></div>
          </div>

          @if($c?->profile_image)
            <div class="mt-6">
              <dt class="text-xs uppercase tracking-wide text-slate-500 mb-2">Profile Photo</dt>
              <img src="{{ asset('storage/'.$c->profile_image) }}"
                   class="h-28 w-28 rounded-2xl object-cover ring-1 ring-slate-200" alt="Profile image">
            </div>
          @endif
        </div>

        {{-- Personal Information --}}
        <div class="fx-card p-6 shadow-sm">
          <h2 class="text-xl font-extrabold text-slate-900 mb-4 flex items-center gap-2">
            <i class="bi bi-card-checklist"></i> Personal Information
          </h2>

          <div class="def">
            <div><dt>Gender</dt><dd>{{ $c->gender ?? '—' }}</dd></div>
            <div><dt>Date of Birth</dt><dd>{{ $c->date_of_birth ? \Carbon\Carbon::parse($c->date_of_birth)->format('d M Y') : '—' }}</dd></div>
            <div><dt>Height</dt><dd>{{ $c->height_in_cms ? $c->height_in_cms.' cm' : '—' }}</dd></div>
            <div><dt>Passport</dt><dd>{{ $c->passport ?? '—' }}</dd></div>
            <div><dt>Aadhaar</dt><dd>{{ $c->aadhaar_details ?? '—' }}</dd></div>
            <div><dt>Driving License</dt><dd>{{ $c->driving_license ?? '—' }}</dd></div>
            <div><dt>WhatsApp</dt><dd>{{ $c->whatsapp_number ?? '—' }}</dd></div>
          </div>
        </div>

        {{-- Address --}}
        <div class="fx-card p-6 shadow-sm">
          <h2 class="text-xl font-extrabold text-slate-900 mb-4 flex items-center gap-2">
            <i class="bi bi-geo-alt"></i> Address
          </h2>

          <div class="def">
            <div><dt>District</dt><dd>{{ $c->district ?? '—' }}</dd></div>
            <div><dt>Tehsil</dt><dd>{{ $c->tehsil ?? '—' }}</dd></div>
            <div><dt>Communication Address</dt><dd>{{ $c->detail_address_for_communication ?? '—' }}</dd></div>
            <div><dt>Pincode</dt><dd>{{ $c->pincode ?? '—' }}</dd></div>
          </div>
        </div>

        {{-- Education --}}
        <div class="fx-card p-6 shadow-sm">
          <h2 class="text-xl font-extrabold text-slate-900 mb-4 flex items-center gap-2">
            <i class="bi bi-mortarboard"></i> Education
          </h2>

          <div class="def">
            <div><dt>Qualification</dt><dd>{{ $c->qualification ?? '—' }}</dd></div>
            <div><dt>Graduation / PG Details</dt><dd>{{ $c->graduation_post_graduation_details ?? '—' }}</dd></div>
          </div>
        </div>

        {{-- Work Experience --}}
        <div class="fx-card p-6 shadow-sm">
          <h2 class="text-xl font-extrabold text-slate-900 mb-4 flex items-center gap-2">
            <i class="bi bi-briefcase"></i> Work Experience
          </h2>

          <div class="def">
            <div><dt>Previous Work Experience</dt><dd>{{ $c->previous_work_experience ?? '—' }}</dd></div>
            <div><dt>Total Work Experience</dt><dd>{{ $experienceMonths }} months</dd></div>
            <div><dt>National Work Experience</dt><dd>{{ $c->national_work_experience_details ?? '—' }}</dd></div>
            <div><dt>International Work Experience</dt><dd>{{ $c->international_work_experience_details ?? '—' }}</dd></div>
          </div>
        </div>

        {{-- Languages & Skills --}}
        <div class="fx-card p-6 shadow-sm">
          <h2 class="text-xl font-extrabold text-slate-900 mb-4 flex items-center gap-2">
            <i class="bi bi-translate"></i> Languages & Skills
          </h2>

          <div class="def">
            <div><dt>Languages Known</dt><dd>{{ $c->languages_known ?? '—' }}</dd></div>
            <div><dt>Other Languages / Certifications</dt><dd>{{ $c->other_languages_and_certifications ?? '—' }}</dd></div>
            <div><dt>Preferred Job Role</dt><dd>{{ $c->preferred_job_role ?? '—' }}</dd></div>
            <div><dt>Additional Skills</dt><dd>{{ $c->additional_skills ?? '—' }}</dd></div>
          </div>
        </div>

      </div>

      {{-- RIGHT rail (sticky) --}}
      <aside class="space-y-8 sticky-rail">

        {{-- Profile completion --}}
        <div class="fx-card p-6 shadow-sm">
          <h3 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
            <i class="bi bi-activity"></i> Profile Strength
          </h3>
          <div class="mb-2 h-2 w-full rounded-full bg-slate-200">
            <div class="h-2 rounded-full bg-indigo-600" style="width: {{ $pc }}%"></div>
          </div>
          <p class="text-sm text-slate-600">Progress: <b>{{ $pc }}%</b></p>
          <ul class="mt-3 space-y-1 text-sm text-slate-700">
            <li>{!! !empty($c?->first_name) || !empty($c?->last_name) ? '✅' : '⚠️' !!} Basic Info</li>
            <li>{!! !empty($c?->email_id ?? $c?->email) ? '✅' : '⚠️' !!} Email</li>
            <li>{!! !empty($c?->mobile_number) ? '✅' : '⚠️' !!} Mobile</li>
            <li>{!! !empty($c?->profile_image) ? '✅' : '⚠️' !!} Profile Image</li>
          </ul>
          <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <a href="{{ route('candidates.resume.preview') }}" class="link-neo">Preview Resume</a>

            {{-- ✏️ Edit button visible only to owner --}}
            @if($isOwner)
              <a href="{{ route('candidates.profile.edit') }}" class="btn-neo">
                <i class="bi bi-pencil-square me-1"></i> Edit Profile
              </a>
            @endif
          </div>
        </div>

        {{-- Quick actions (candidate-only) --}}
        @if($isOwner)
          <div class="fx-card p-6 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
              <i class="bi bi-lightning-charge"></i> Quick Actions
            </h3>
            <div class="flex flex-col gap-3">
              <a href="{{ route('jobs.browse') }}" class="btn-neo-outline">
                <i class="bi bi-search me-2"></i> Browse Jobs
              </a>
              <a href="{{ route('candidates.profile') }}" class="btn-neo-outline">
                <i class="bi bi-person-badge me-2"></i> View Profile
              </a>
            </div>
          </div>
        @endif

        {{-- Documents (kept handy) --}}
        <div class="fx-card p-6 shadow-sm">
          <h3 class="font-bold text-slate-900 mb-3 flex items-center gap-2">
            <i class="bi bi-folder2-open"></i> Documents
          </h3>
          <div class="space-y-3 text-sm">
            <p><span class="font-semibold text-slate-900">Resume:</span>
              @if($docResume)
                <a href="{{ $fileUrl($docResume) }}" target="_blank" class="text-indigo-600 hover:underline">View / Download</a>
              @else <span class="text-slate-500">Not provided</span> @endif
            </p>
            <p><span class="font-semibold text-slate-900">Passport Copy:</span>
              @if($docPassport)
                <a href="{{ $fileUrl($docPassport) }}" target="_blank" class="text-indigo-600 hover:underline">View</a>
              @else <span class="text-slate-500">Not provided</span> @endif
            </p>
            <p><span class="font-semibold text-slate-900">Certificates:</span>
              @if($docCertificates)
                <a href="{{ $fileUrl($docCertificates) }}" target="_blank" class="text-indigo-600 hover:underline">View</a>
              @else <span class="text-slate-500">Not provided</span> @endif
            </p>
            <p><span class="font-semibold text-slate-900">Photo:</span>
              @if($docPhoto)
                <a href="{{ $fileUrl($docPhoto) }}" target="_blank" class="text-indigo-600 hover:underline">View</a>
              @else <span class="text-slate-500">Not provided</span> @endif
            </p>

            @if($latestApp)
              <p class="pt-1 border-t border-slate-200 mt-3">
                <span class="font-semibold text-slate-900">Latest Application Status:</span>
                <span class="text-slate-800">{{ $latestApp->status ?? 'pending' }}</span>
              </p>
            @endif
          </div>
        </div>

      </aside>
    </section>

  </div>
</div>
@endsection
