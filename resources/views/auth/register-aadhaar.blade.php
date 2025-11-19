
{{-- Candidate Registration — Landing-themed (neo-glass) --}}
@extends('layouts.auth-wide')

@section('title', 'Candidate Registration')

@push('styles')
<style>
  :root{
    --hp-navy:#0b1e59; --hero-blue:#1e3a8a; --hero-blue-2:#1d4ed8; --cyan:#06b6d4; --violet:#7c3aed; --amber:#f59e0b;
    --slate-900:#0f172a; --slate-700:#334155; --slate-600:#475569; --slate-500:#64748b;
    --card-bg:rgba(255,255,255,.94); --card-bd:rgba(15,23,42,.08); --ring:#2563eb;
    --shadow-1:0 24px 60px rgba(2,6,23,.14), 0 10px 26px rgba(2,6,23,.10);
  }
  html, body { min-height:100%; }
  body{
    background:
      radial-gradient(1200px 600px at 10% -10%, rgba(124,58,237,.07), transparent 60%),
      radial-gradient(900px 500px at 100% 0%, rgba(6,182,212,.07), transparent 55%),
      linear-gradient(180deg, #f7f9fc 0%, #ffffff 100%);
    background-color:#f7f9fc !important;
    overflow-x: clip;
  }

  /* ===== HERO ===== */
  .neo-hero{position:relative; min-height:220px; display:grid; place-items:center; margin-bottom:10px; overflow:hidden;}
  .neo-hero-bg{position:absolute; inset:0; z-index:-2; background:url('https://images.unsplash.com/photo-1521208917413-8e10345c6e16?ixlib=rb-4.0.3&q=80&fm=jpg&crop=entropy') center/cover; filter:saturate(105%) brightness(.98);}
  .neo-hero-shade{
    position:absolute; inset:0; z-index:-1;
    background:
      radial-gradient(60% 60% at 50% 0%, rgba(15,23,42,.75), rgba(15,23,42,.55) 60%, rgba(15,23,42,.45) 100%),
      linear-gradient(180deg, rgba(2,6,23,.72) 0%, rgba(2,6,23,.58) 52%, rgba(2,6,23,.62) 100%);
  }
  .neo-hero::after{content:""; position:absolute; inset:0; pointer-events:none; background:radial-gradient(120% 90% at 50% 0%, rgba(2,6,23,.20), transparent 55%);}
  .neo-hero-blob{position:absolute; filter:blur(80px); opacity:.18; pointer-events:none;}
  .blob-a{width:34rem; height:34rem; border-radius:9999px; background:#7c3aed; top:-8rem; left:-8rem;}
  .blob-b{width:38rem; height:38rem; border-radius:9999px; background:#22d3ee; bottom:-10rem; right:-10rem;}
  .hero-inner{position:relative; text-align:center; color:#fff; padding:32px 16px; max-width:960px;}
  .hero-title{font-weight:800; letter-spacing:-.02em; line-height:1.1; font-size:clamp(28px,4.2vw,40px); text-shadow:0 10px 28px rgba(0,0,0,.45), 0 2px 6px rgba(0,0,0,.35); margin:0 0 6px;}
  .hero-gradient{background:linear-gradient(90deg,#fbbf24 0%, #ffffff 45%, #21bfd1 100%); -webkit-background-clip:text; background-clip:text; color:transparent;}
  .hero-sub{font-size:clamp(14px,2vw,18px); color:rgba(255,255,255,.96); text-shadow:0 6px 18px rgba(0,0,0,.45); margin:0;}
  .hero-ribbon{
    margin:14px auto 0; width:min(1100px,92%); border-radius:18px; background:rgba(255,255,255,.92); color:#0f172a;
    border:1px solid #e2e8f0; backdrop-filter:blur(10px); padding:8px 14px; font-weight:700;
    box-shadow:0 10px 26px rgba(2,6,23,.10), inset 0 1px 0 rgba(255,255,255,.65);
  }

  /* ===== Container under hero ===== */
  .neo-wrap{ margin-top:-18px; }

  /* ===== Glowy card ===== */
  .card-soft{ background:var(--card-bg); border:1px solid var(--card-bd); border-radius:20px; box-shadow:var(--shadow-1); backdrop-filter:blur(12px) saturate(130%);}
  .card-soft--halo::before{
    content:""; position:absolute; inset:-14px; border-radius:28px; z-index:-1;
    background:
      radial-gradient(70% 50% at 18% -10%, rgba(255,255,255,.6), transparent 60%),
      radial-gradient(60% 50% at 95% 85%, rgba(165,243,252,.45), transparent 60%);
    filter: blur(22px);
  }

  /* ===== Stepper ===== */
  .stepper{display:flex; flex-wrap:wrap; gap:.5rem; justify-content:center; margin:24px auto 14px;}
  .stepper .step{padding:.45rem .75rem; border-radius:999px; font-weight:700; font-size:.9rem; background:#fff; color:#1f2937; border:1px solid #e6edf6;}
  .stepper .step.active{background:linear-gradient(90deg,#2563eb,#0ea5e9); color:#fff; border-color:#2563eb; box-shadow:0 10px 22px rgba(37,99,235,.28);}
  .stepper .step.done{ background:#16a34a; color:#fff; border-color:#16a34a; }

  /* ===== Inputs ===== */
  .form-control, .form-select, .form-check-input{ border-radius:.8rem !important; border-color:#dbe2ea; }
  .form-control:focus, .form-select:focus{ box-shadow:0 0 0 .25rem rgba(37,99,235,.16); border-color:var(--ring); }

  /* ===== Segmented radios ===== */
  .segmented .form-check{ margin-right:.5rem; margin-bottom:.5rem; }
  .segmented .form-check-input{ display:none; }
  .segmented .form-check-label{ cursor:pointer; padding:.55rem .9rem; border:1px solid #cbd5e1; border-radius:999px; background:#fff; color:#0f172a; font-weight:700; transition:all .15s ease; }
  .segmented .form-check-input:checked + .form-check-label{ background:linear-gradient(90deg,#2563eb,#0ea5e9); color:#fff; border-color:#2563eb; box-shadow:0 10px 22px rgba(37,99,235,.28); }

  .btn{ border-radius:.9rem }
  .btn-primary{ background:linear-gradient(90deg,#2563eb,#0ea5e9); border:none; box-shadow:0 10px 22px rgba(37,99,235,.28); }
  .btn-primary:hover{ filter:brightness(1.05); }
  .btn-success{ box-shadow:0 10px 22px rgba(16,185,129,.22); }

  .section-title{ display:flex; align-items:center; gap:.6rem; font-weight:800; color:var(--slate-900);}
  .section-title::before{ content:""; width:10px; height:10px; border-radius:50%; background:var(--cyan); box-shadow:0 0 0 8px rgba(6,182,212,.16); }

  .image-preview{width:110px; height:110px; object-fit:cover; border-radius:12px; border:1px solid #e2e8f0; display:none;}
  .chip{ display:inline-flex; align-items:center; gap:.35rem; padding:.25rem .6rem; border-radius:999px; font-size:.8rem; border:1px solid #dbeafe; color:#1e293b; background:#eff6ff; }
  .subtle{ color: var(--slate-600); }

  /* License reveal */
  .license-details{ overflow:hidden; max-height:0; opacity:0; transform:translateY(-6px); transition:max-height .45s cubic-bezier(.2,.8,.2,1),opacity .32s ease,transform .32s ease; }
  .license-details.is-open{ max-height:900px; opacity:1; transform:translateY(0); }

  /* Hide inner prev/next rows inside step cards */
  .form-step > .d-flex.justify-content-between{ display:none !important; }

  /* Sticky wizard footer */
  .wizard-footer{ position:sticky; bottom:0; z-index:40; padding:12px 0; border-top:1px solid rgba(15,23,42,.08);
                  background:rgba(255,255,255,.85); backdrop-filter:blur(8px) saturate(140%); box-shadow:0 -10px 24px rgba(2,6,23,.06); }
  @supports not (backdrop-filter: blur(8px)) { .wizard-footer{ background:#fff; } }
  .wizard-footer .invisible { visibility:hidden !important; }

  /* Language cards */
  .lang-list{ display:grid; gap:12px; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); }
  .lang-card{ border:1px solid #e6edf6; border-radius:16px; background:#fff; box-shadow:0 6px 18px rgba(2,6,23,.06); padding:14px 14px 12px; }
  .lang-head{ display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
  .lang-name{ font-weight:800; color:#0f172a; letter-spacing:.2px; display:flex; align-items:center; gap:.5rem; }
  .lang-chip{ width:10px; height:10px; border-radius:999px; background:#22d3ee; box-shadow:0 0 0 6px rgba(34,211,238,.16); }
  .lang-remove{ border:none; background:transparent; color:#64748b; padding:4px 6px; border-radius:8px; }
  .lang-remove:hover{ color:#ef4444; background:#fee2e2; }
  .pills{ display:flex; flex-wrap:wrap; gap:8px; }
  .pill{ user-select:none; cursor:pointer; font-weight:700; border-radius:999px; padding:.45rem .8rem; border:1px solid #cbd5e1; background:#fff; color:#0f172a; transition:.15s ease; }
  .pill.active{ background:linear-gradient(90deg,#2563eb,#0ea5e9); border-color:#2563eb; color:#fff; box-shadow:0 10px 22px rgba(37,99,235,.28); }
  .pill small{ opacity:.9; font-weight:600; }
  
  /* For selects we visually lock (e.g., National -> India) */
  .is-readonly {
    pointer-events: none;
    background-color: #f8fafc;
    color: #475569;
  }


</style>
@endpush


@section('content')
  {{-- HERO --}}
  <section class="neo-hero">
    <div class="neo-hero-bg"></div>
    <div class="neo-hero-shade"></div>
    <div class="neo-hero-blob blob-a"></div>
    <div class="neo-hero-blob blob-b"></div>

    <div class="hero-inner">
      <h1 class="hero-title">Create your <span class="hero-gradient">Candidate Profile</span></h1>
      <p class="hero-sub">Complete the steps below to register. Your data is protected.</p>
      <div class="hero-ribbon">Step-by-step guided form • Save &amp; continue later • Guided autofill via Aadhaar QR</div>
    </div>
  </section>

  {{-- CONTENT --}}
  <div class="container neo-wrap pb-4">
    {{-- Stepper --}}
    <div class="stepper" aria-label="Form steps">
      <div class="step" data-step-pill="0">Profile & Address</div>
      <div class="step" data-step-pill="1">Driving License</div>
      <div class="step" data-step-pill="2">Qualification & Work</div>
      <div class="step" data-step-pill="3">Languages</div>
      <div class="step" data-step-pill="4">Job Role & Skills</div>
    </div>

    @php
      // Countries list (fallback if config missing)
      $countries = (array) config('countries.catalogue', []);
      if (empty($countries)) {
        $countries = [
          'AE' => 'United Arab Emirates','SA' => 'Saudi Arabia','QA' => 'Qatar','OM' => 'Oman','KW' => 'Kuwait','BH' => 'Bahrain',
          'US' => 'United States','GB' => 'United Kingdom','CA' => 'Canada','SG' => 'Singapore','AU' => 'Australia',
          'DE' => 'Germany','FR' => 'France','IT' => 'Italy','ES' => 'Spain','IN' => 'India',
        ];
      }
    @endphp

    <form
      action="{{ route('register.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="needs-validation"
      novalidate
      autocomplete="on"
      data-csrf="{{ csrf_token() }}"
    >
      @csrf

      {{-- Flash/validation --}}
      @if ($errors->any())
        <div class="alert alert-danger mb-3">
          <div class="fw-bold">Please fix the following:</div>
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if (session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
      @endif

      {{-- ===== STEP 1 ===== --}}
      <div class="position-relative card-soft card-soft--halo p-3 p-md-4 mb-3 form-step" role="group" aria-labelledby="step1-title">
        <div class="section-title mb-3" id="step1-title">Profile &amp; Basic Details</div>

        {{-- Aadhaar QR Upload --}}
        <div class="mb-4">
          <label for="qr_image" class="form-label fw-semibold">Upload Aadhaar QR</label>
          <div class="input-group">
            <input type="file" id="qr_image" class="form-control" accept="image/png,image/jpeg,image/webp" aria-describedby="qr_help">
            <button type="button" id="scan_qr" class="btn btn-primary">Scan &amp; Autofill</button>
          </div>
          <div id="qr_help" class="form-text mt-1">
            <span class="chip">Max 2 MB</span>
            <span class="chip">PNG / JPG / WEBP</span>
          </div>
          <div class="spinner-border spinner-border-sm text-primary d-none mt-2" id="qr_spinner" role="status" aria-live="polite" aria-label="Scanning"></div>
        </div>

        {{-- Profile Picture + Live capture --}}
        <div class="mb-4">
          <label for="profile_image" class="form-label fw-semibold">Profile Picture</label>

          <div class="d-flex align-items-center gap-3">
            <input type="file" name="profile_image" id="profile_image" class="form-control" accept="image/*">
            <button type="button" id="takeLivePhoto" class="btn btn-outline-primary btn-sm">
              <i class="bi bi-camera"></i> Take Live Photo
            </button>
          </div>

          <div class="mt-2">
            <video id="cameraStream" width="240" height="180" autoplay playsinline class="border rounded d-none"></video>
            <canvas id="photoCanvas" width="240" height="180" class="d-none"></canvas>
            <img id="capturedPhotoPreview" src="" alt="Captured Photo" class="mt-2 d-none border rounded" width="240">
          </div>

          <input type="hidden" name="live_profile_image" id="live_profile_image">
          <div class="form-text">Upload or take a live passport-size photo</div>
        </div>

        {{-- Basic Details --}}
        <div class="row g-3">
          <div class="col-md-4">
            <div class="form-floating">
              <input type="text" name="First_Name" id="first_name" class="form-control" placeholder="First Name" required maxlength="80" autocomplete="given-name">
              <label for="first_name">First Name <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please enter first name.</div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-floating">
              <input type="text" name="Middle_Name" id="middle_name" class="form-control" placeholder="Middle Name" maxlength="80" autocomplete="additional-name">
              <label for="middle_name">Middle Name</label>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-floating">
              <input type="text" name="Last_Name" id="last_name" class="form-control" placeholder="Last Name" required maxlength="80" autocomplete="family-name">
              <label for="last_name">Last Name <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please enter last name.</div>
            </div>
          </div>

          {{-- Gender --}}
          <div class="col-md-6">
            <label class="form-label d-block">Gender <span class="text-danger">*</span></label>
            <div class="segmented">
              <div class="form-check form-check-inline">
                <input class="form-check-input" id="gender_m" type="radio" name="Gender" value="Male" required>
                <label class="form-check-label" for="gender_m">Male</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" id="gender_f" type="radio" name="Gender" value="Female">
                <label class="form-check-label" for="gender_f">Female</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" id="gender_o" type="radio" name="Gender" value="Other">
                <label class="form-check-label" for="gender_o">Other</label>
              </div>
            </div>
            <div class="form-text">Select one.</div>
          </div>

          {{-- Phones --}}
          <div class="col-md-6">
            <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">+91</span>
              <input type="tel" name="Mobile_Number" class="form-control" placeholder="10-digit mobile" required inputmode="numeric" pattern="[0-9]{10}" maxlength="10" autocomplete="tel-national">
            </div>
            <div class="invalid-feedback">Enter a valid 10-digit mobile number.</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Whatsapp Number <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text">+91</span>
              <input type="tel" name="Whatsapp_Number" class="form-control" placeholder="10-digit WhatsApp" required inputmode="numeric" pattern="[0-9]{10}" maxlength="10" autocomplete="tel">
            </div>
            <div class="invalid-feedback">Enter a valid 10-digit WhatsApp number.</div>

          </div>

          <div class="col-md-6">
            <div class="form-floating">
              <input type="email" name="Email_ID" id="email_id" class="form-control" placeholder="name@example.com" required maxlength="120" autocomplete="email">
              <label for="email_id">Email ID <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Enter a valid email address.</div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-floating">
              <input type="date" name="Date_of_Birth" id="dob" class="form-control" placeholder="YYYY-MM-DD" required>
              <label for="dob">Date of Birth <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please select your date of birth.</div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-floating">
              <input type="number" name="Height_(in_cms)" id="height" class="form-control" placeholder="Height" min="50" max="300" step="1" required inputmode="numeric">
              <label for="height">Height (in cms) <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Enter height between 50 and 300 cm.</div>
            </div>
          </div>

          <div class="section-title mt-3 mb-2">Address of the Candidate</div>

          <!-- District -->
          <div class="col-md-6">
            <div class="form-floating">
              <select name="District" id="district" class="form-select" required>
                <option value="">Select District</option>
                <!-- fallback options -->
                <option>Bilaspur</option>
                <option>Chamba</option>
                <option>Hamirpur</option>
                <option>Kangra</option>
                <option>Kinnaur</option>
                <option>Kullu</option>
                <option>Lahaul and Spiti</option>
                <option>Mandi</option>
                <option>Shimla</option>
                <option>Sirmaur</option>
                <option>Solan</option>
                <option>Una</option>
              </select>
              <label for="district">District <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please select district.</div>
            </div>
          </div>

          <!-- Tehsil (dependent) -->
          <div class="col-md-6">
            <div class="form-floating">
              <select name="Tehsil" id="tehsil" class="form-select" required disabled>
                <option value="">Select Tehsil</option>
              </select>
              <label for="tehsil">Tehsil <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please select tehsil.</div>
            </div>
          </div>

          <div class="col-12">
            <div class="form-floating">
              <textarea name="Detail_Address_for_Communication" id="addr" class="form-control" placeholder="As per address proof" style="height: 90px" required maxlength="500" autocomplete="street-address"></textarea>
              <label for="addr">Detail Address for Communication <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please enter communication address.</div>
            </div>
            <div class="form-text subtle">As per address proof (Aadhaar/Passport)</div>
          </div>

          <div class="col-md-6">
            <label class="form-label d-block">Passport <span class="text-danger">*</span></label>
            <div class="segmented">
              <div class="form-check form-check-inline">
                <input class="form-check-input" id="passport_yes" type="radio" name="Passport" value="Yes" required>
                <label class="form-check-label" for="passport_yes">Yes</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" id="passport_no" type="radio" name="Passport" value="No">
                <label class="form-check-label" for="passport_no">No</label>
              </div>
            </div>
            <div class="invalid-feedback">Please select passport availability.</div>

          </div>

          <div class="col-md-6">
            <label class="form-label">Aadhaar Details <span class="text-danger">*</span></label>
            <input
              type="text"
              name="Aadhaar_Details"
              id="aadhaar"
              class="form-control"
              inputmode="numeric"
              placeholder="1234 5678 9012 or NO"
              title="Enter 12 digits (e.g., 1234 5678 9012) or type NO"
              pattern="\s*(?:\d{12}|\d{4}\s\d{4}\s\d{4}|[Nn][Oo])\s*"
              maxlength="19"
              required
              aria-describedby="aadhaar_help"
            />
            <div id="aadhaar_help" class="form-text subtle">Enter 12-digit Aadhaar (auto-formats) or 'NO'.</div>
            <div class="invalid-feedback">Enter valid 12-digit Aadhaar or 'NO'.</div>
          </div>

          <div class="col-md-6">
            <div class="form-floating">
              <input type="text" name="Pincode" id="pin" class="form-control" placeholder="PIN" inputmode="numeric" pattern="[1-9][0-9]{5}" maxlength="6" autocomplete="postal-code">
              <label for="pin">Pincode</label>
              <div class="invalid-feedback">Enter a valid 6-digit PIN.</div>
            </div>
          </div>
        </div>
      </div>

      {{-- ===== STEP 2 ===== --}}
      <div class="card-soft card-soft--halo p-4 mb-4 form-step" role="group" aria-labelledby="step2-title">
        <div class="section-title mb-3" id="step2-title">
          <i class="bi bi-card-checklist text-primary"></i> Driving License
        </div>

        {{-- Main choice --}}
        <div class="mb-4">
          <label class="form-label fw-semibold">Driving License <span class="text-danger">*</span></label>
          <div class="btn-group w-100" role="group" aria-label="License type">
            <input type="radio" class="btn-check" name="Driving_License" id="dl_tvl" value="Transport Vehicle License" required>
            <label class="btn btn-outline-primary" for="dl_tvl">
              <i class="bi bi-truck"></i> Transport Vehicle
            </label>

            <input type="radio" class="btn-check" name="Driving_License" id="dl_ntvl" value="Non Transport Vehicle License">
            <label class="btn btn-outline-primary" for="dl_ntvl">
              <i class="bi bi-car-front"></i> Non-Transport Vehicle
            </label>

            <input type="radio" class="btn-check" name="Driving_License" id="dl_none" value="Not Available">
            <label class="btn btn-outline-secondary" for="dl_none">
              <i class="bi bi-x-circle"></i> Not Available
            </label>
          </div>
        </div>

        {{-- Transport vehicle details --}}
        <div id="tvl_section" class="license-details" hidden>
          <h6 class="fw-bold mb-3">Transport Vehicle License Details</h6>
          <div class="row g-4">
            <div class="col-md-6">
              <div class="card border-0 shadow-sm p-3">
                <h6 class="fw-semibold mb-2"><i class="bi bi-car-front"></i> Light Vehicle</h6>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="tvl_lv_nat" name="National_License_(Light_Vehicle)">
                  <label class="form-check-label" for="tvl_lv_nat">National License</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="tvl_lv_int" name="International_License_(Light_Vehicle)">
                  <label class="form-check-label" for="tvl_lv_int">International License</label>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card border-0 shadow-sm p-3">
                <h6 class="fw-semibold mb-2"><i class="bi bi-truck-front"></i> Heavy Vehicle</h6>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="tvl_hv_nat" name="National_License_(Heavy_Vehicle)">
                  <label class="form-check-label" for="tvl_hv_nat">National License</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="tvl_hv_int" name="International_License_(Heavy_Vehicle)">
                  <label class="form-check-label" for="tvl_hv_int">International License</label>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Non-transport vehicle details --}}
        <div id="ntvl_section" class="license-details" hidden>
          <h6 class="fw-bold mb-3">Non-Transport Vehicle License Details</h6>
          <div class="row g-4">
            <div class="col-md-6">
              <div class="card border-0 shadow-sm p-3">
                <h6 class="fw-semibold mb-2"><i class="bi bi-bicycle"></i> Motor Cycle</h6>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="ntvl_mc_nat" name="National_License_(Motor_cycle)">
                  <label class="form-check-label" for="ntvl_mc_nat">National License</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="ntvl_mc_int" name="International_License_(Motor_cycle)">
                  <label class="form-check-label" for="ntvl_mc_int">International License</label>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card border-0 shadow-sm p-3">
                <h6 class="fw-semibold mb-2"><i class="bi bi-car-front-fill"></i> Four Wheeler</h6>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="ntvl_fw_nat" name="National_License_(Four_wheeler)">
                  <label class="form-check-label" for="ntvl_fw_nat">National License</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="ntvl_fw_int" name="International_License_(Four_wheeler)">
                  <label class="form-check-label" for="ntvl_fw_int">International License</label>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Extra info --}}
        <div class="mt-4">
          <label class="form-label fw-semibold">Other information regarding License (if any)</label>
          <textarea name="License_Details" class="form-control" rows="2" placeholder="Optional" maxlength="400"></textarea>
        </div>
      </div>

      {{-- ===== STEP 3 ===== --}}
      <div class="position-relative card-soft card-soft--halo p-3 p-md-4 mb-3 form-step" role="group" aria-labelledby="step3-title">
        <div class="section-title mb-3" id="step3-title">Qualifications and Work Experience</div>

        <div class="row g-3">
          <div class="col-md-6">
            <div class="form-floating">
              <select name="Qualification" id="qual" class="form-select" required>
                <option value="">Please select the highest Qualification</option>
                <option>10th</option><option>12th</option><option>Graduation</option><option>Post Graduation</option>
              </select>
              <label for="qual">Qualification <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please select highest qualification.</div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-floating">
              <input type="text" name="Graduation/Post_Graduation_Details" id="gp_detail" class="form-control" placeholder="Degree - Field - Year" maxlength="140">
              <label for="gp_detail">Graduation/Post Graduation Details</label>
              <div class="form-text subtle">Format: Degree – Specific field – Year of completion.</div>
            </div>
          </div>
        </div>

        <hr class="my-4">

        {{-- Work Experience --}}
        <h5 class="fw-bold mt-2 mb-3">National and International Work Experience</h5>

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label d-block">Previous Work Experience <span class="text-danger">*</span></label>
            <div class="form-check form-check-inline">
              <input class="form-check-input" id="pwe_yes" type="radio" name="Previous_Work_Experience" value="Yes" required>
              <label class="form-check-label" for="pwe_yes">Yes</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" id="pwe_no" type="radio" name="Previous_Work_Experience" value="No">
              <label class="form-check-label" for="pwe_no">No</label>
            </div>
          </div>
        </div>

        {{-- Revealed only if Yes --}}
        <div id="work_experience_section" class="row g-3 mt-3" style="display:none;">
          <div class="col-md-6">
            <label class="form-label">Total work experience (months) <span class="text-danger">*</span></label>
            <input type="number" name="Total_work_experience" id="total_work_experience" class="form-control" min="0" step="1" placeholder="0" readonly>
            <div class="form-text">Auto-calculated from entries below.</div>
          </div>

          <div class="col-12">
            <label class="form-label d-flex align-items-center justify-content-between">
              <span>Experience Entries</span>
              <button type="button" class="btn btn-sm btn-outline-primary" id="addExperienceBtn">+ Add Experience</button>
            </label>

            <div id="experienceList" class="vstack gap-3"></div>

            <div class="form-text mt-2">
              Add each past job. For <b>International</b>, select the country. Duration (months) auto-fills from <b>From → To</b> (inclusive).
            </div>
          </div>
        </div>

        <div class="mt-3 d-flex justify-content-between">
          <button type="button" class="btn btn-secondary prev-step">Previous</button>
          <button type="button" class="btn btn-primary next-step">Save & Next</button>
        </div>
      </div>

      {{-- ===== STEP 4 ===== --}}
      <div class="position-relative card-soft card-soft--halo p-3 p-md-4 mb-3 form-step" role="group" aria-labelledby="step4-title">
        <div class="section-title mb-3" id="step4-title">Languages Proficiency</div>

        <div id="langList" class="lang-list"></div>

        {{-- Add language --}}
        <div class="row g-2 align-items-end mt-2">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Add another language</label>
            <input id="langInput" class="form-control" list="langSuggest" placeholder="Type a language and press Add">
            <datalist id="langSuggest">
              <option value="Assamese"></option><option value="Bengali"></option><option value="English"></option>
              <option value="Gujarati"></option><option value="Hindi"></option><option value="Kannada"></option>
              <option value="Kashmiri"></option><option value="Konkani"></option><option value="Maithili"></option>
              <option value="Malayalam"></option><option value="Manipuri"></option><option value="Marathi"></option>
              <option value="Nepali"></option><option value="Odia"></option><option value="Punjabi"></option>
              <option value="Santali"></option><option value="Sindhi"></option><option value="Tamil"></option>
              <option value="Telugu"></option><option value="Urdu"></option><option value="Arabic"></option>
              <option value="French"></option><option value="German"></option><option value="Spanish"></option>
              <option value="Portuguese"></option><option value="Russian"></option><option value="Chinese"></option>
              <option value="Japanese"></option><option value="Korean"></option>
            </datalist>
          </div>
          <div class="col-md-3">
            <button type="button" id="btnAddLang" class="btn btn-primary w-100">+ Add</button>
          </div>
        </div>

        {{-- Hidden store for backend --}}
        <textarea name="Languages_Known" id="languages_known_store" class="d-none" aria-hidden="true"></textarea>

        <div class="mt-3">
          <label class="form-label">Other Languages and Certifications</label>
          <textarea name="Other_Languages_and_Certifications" class="form-control" rows="2"
            placeholder="Language – Proficiency (Read, Write, Speak) – Certification (if any)" maxlength="600"></textarea>
          <div class="form-text subtle">Example: French – Read, Speak – DELF A2</div>
        </div>
      </div>

      {{-- ===== STEP 5 ===== --}}
      <div class="position-relative card-soft card-soft--halo p-3 p-md-4 form-step" role="group" aria-labelledby="step5-title">
        <div class="section-title mb-3" id="step5-title">Job Role and Skills</div>

        <div class="row g-3">
          <div class="col-md-6">
            <div class="form-floating">
              <select name="Preferred_Job_Role" id="job_role" class="form-select" required>
                <option value="">Select a role</option>
                <option>Carpenter</option><option>Cashiers</option><option>Cleaner</option>
                <option>Conceirge</option><option>Construction Worker</option><option>Crane Operator</option>
                <option>Delivery Personel</option><option>Doctor</option><option>Drilling Supervisor</option>
                <option>Driver (Heavy Vehicle)</option><option>Driver (Light Vehicle)</option><option>Electrician</option>
                <option>Freight and Cargo Handler</option><option>Ground Staff</option><option>Hotel Manager</option>
                <option>House Helper</option><option>Mason</option><option>Medical Technician</option>
                <option>Motor Cycle rider</option><option>Nurse</option><option>Painter</option>
                <option>Pharmacist</option><option>Pipeline technician</option><option>Plumber</option>
                <option>Rig Operator</option><option>Security Guard</option><option>Site Supervisor</option>
                <option>Tour guide</option><option>Waiter</option><option>Welder</option>
              </select>
              <label for="job_role">Preferred Job Role <span class="text-danger">*</span></label>
              <div class="invalid-feedback">Please select preferred role.</div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-floating">
              <textarea name="Additional_Skills" id="skills" class="form-control" placeholder="Your answer" style="height: 90px" maxlength="600"></textarea>
              <label for="skills">Additional Skills</label>
            </div>
          </div>
        </div>
      </div>

      {{-- Wizard footer (sticky) --}}
      <div id="wizardFooter" class="wizard-footer">
        <div class="container d-flex align-items-center justify-content-between gap-2">
          <button type="button" id="btnPrev"  class="btn btn-secondary btn-lg">Previous</button>
          <div class="ms-auto">
            <button type="button" id="btnNext"   class="btn btn-primary btn-lg">Save &amp; Next</button>
            <button type="submit" id="btnSubmit" class="btn btn-success btn-lg d-none">Register</button>
          </div>
        </div>
      </div>
    </form>
  </div>
@endsection


@push('scripts')
{{-- Basic form-level validation (Bootstrap native) --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.needs-validation');
  if (!form) return;
  form.addEventListener('submit', (e) => {
    if (!form.checkValidity()) {
      e.preventDefault(); e.stopPropagation(); form.classList.add('was-validated');
      const bad = form.querySelector(':invalid');
      if (bad) { bad.scrollIntoView({ behavior: 'smooth', block: 'center' }); bad.focus({ preventScroll: true }); }
    }
  }, true);
});
</script>

{{-- Stepper + validate-current-step-only --}}
<script>
(() => {
  const $  = (s, r=document)=>r.querySelector(s);
  const $$ = (s, r=document)=>Array.from(r.querySelectorAll(s));

  const steps    = $$('.form-step');
  const pills    = $$('[data-step-pill]');
  const btnPrev  = $('#btnPrev');
  const btnNext  = $('#btnNext');
  const btnSubmit= $('#btnSubmit');
  let currentStep= 0;

  function setStepperUI(){
    pills.forEach((p,i)=>{
      p.classList.toggle('active', i===currentStep);
      p.classList.toggle('done',   i< currentStep);
    });
  }
  function updateFooter(){
    btnPrev.classList.toggle('invisible', currentStep===0);
    const isLast = currentStep === steps.length-1;
    btnNext.classList.toggle('d-none', isLast);
    btnSubmit.classList.toggle('d-none', !isLast);
  }
  function showStep(i){
    steps.forEach((s,idx)=> s.style.display = idx===i ? 'block' : 'none');
    currentStep = i; setStepperUI(); updateFooter();
    document.getElementById('wizardFooter')?.scrollIntoView({block:'end'});
  }

  // Validate only fields in current step
  function validateCurrentStep() {
    const wrap = steps[currentStep];
    const fields = $$('input,select,textarea', wrap)
      .filter(el => !el.disabled && el.offsetParent !== null); // visible

    // If Work Experience section is shown, require at least one entry
    const weWrap = document.getElementById('work_experience_section');
    if (weWrap && weWrap.style.display !== 'none') {
      const total = document.getElementById('total_work_experience');
      const rows  = weWrap.querySelectorAll('[data-exp-row]');
      if (rows.length === 0) {
        if (total) total.setCustomValidity('Add at least one experience entry.');
      } else if (total) {
        total.setCustomValidity('');
      }
    }

    for (const el of fields) {
      if (!el.checkValidity()) { el.reportValidity(); el.focus(); return false; }
    }
    return true;
  }

  btnPrev?.addEventListener('click', () => (currentStep>0) && showStep(currentStep-1));
  btnNext?.addEventListener('click', () => { if (validateCurrentStep()) showStep(Math.min(currentStep+1, steps.length-1)); });

  // Also wire inner buttons (if present in step 3 block)
  document.querySelector('.next-step')?.addEventListener('click', () => {
    if (currentStep === 2 && !validateCurrentStep()) return;
    showStep(Math.min(currentStep+1, steps.length-1));
  });
  document.querySelector('.prev-step')?.addEventListener('click', () => {
    if (currentStep > 0) showStep(currentStep-1);
  });

  // init
  showStep(0);
})();
</script>

<script>
(() => {
  const el = document.getElementById('aadhaar');
  if (!el) return;

  const digitsOnly = s => (s || '').replace(/[^\d]/g, '').slice(0, 12);
  const fmt = d => d.replace(/(\d{4})(\d{4})(\d{0,4})/, (_,a,b,c) => c ? `${a} ${b} ${c}` : `${a} ${b}`);

  const setOK = ok => el.setCustomValidity(ok ? '' : 'Enter 12 digits (with or without spaces) or NO');

  el.addEventListener('input', e => {
    const v = e.target.value.trim();
    if (/^[Nn][Oo]$/.test(v)) { setOK(true); return; }
    const d = digitsOnly(v);
    // live light formatting
    const pretty = d.length > 8 ? fmt(d) : d.replace(/(\d{4})(\d{0,4})/, (_,a,b)=> b ? `${a} ${b}` : a);
    e.target.value = pretty;
    setOK(d.length === 12);
  });

  el.addEventListener('blur', e => {
    const v = e.target.value.trim();
    if (/^[Nn][Oo]$/.test(v)) { setOK(true); return; }
    const d = digitsOnly(v);
    e.target.value = d ? fmt(d) : '';
    setOK(d.length === 12);
  });

  // On submit, strip spaces so backend receives only digits (unless it's NO)
  el.form && el.form.addEventListener('submit', () => {
    const v = el.value.trim();
    if (!/^[Nn][Oo]$/.test(v)) el.value = digitsOnly(v);
  });
})();
</script>

{{-- Languages UI --}}
<script>
(function(){
  const initial = [
    {name:'English', read:false, write:false, speak:false},
    {name:'Hindi',   read:false, write:false, speak:false},
  ];

  const langList = document.getElementById('langList');
  const store    = document.getElementById('languages_known_store');
  const addBtn   = document.getElementById('btnAddLang');
  const input    = document.getElementById('langInput');

  let langs = [...initial];

  function normalizeLabel(s){ return (s||'').trim().replace(/\s+/g,' ').replace(/^./,c=>c.toUpperCase()); }

  function render(){
    langList.innerHTML = '';
    langs.forEach((L, idx) => {
      const card = document.createElement('div');
      card.className = 'lang-card';
      card.innerHTML = `
        <div class="lang-head">
          <div class="lang-name">
            <span class="lang-chip"></span>${L.name}
          </div>
          <button type="button" class="lang-remove" data-remove="${idx}" title="Remove">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        <div class="pills" data-idx="${idx}">
          <span class="pill ${L.read  ? 'active':''}"  data-skill="read">Read</span>
          <span class="pill ${L.write ? 'active':''}" data-skill="write">Write</span>
          <span class="pill ${L.speak ? 'active':''}" data-skill="speak">Speak</span>
        </div>
      `;
      langList.appendChild(card);
    });

    const out = langs
      .map(L => {
        const skills = [];
        if (L.read)  skills.push('Read');
        if (L.write) skills.push('Write');
        if (L.speak) skills.push('Speak');
        return skills.length ? `${L.name}: ${skills.join(', ')}` : '';
      })
      .filter(Boolean)
      .join(' | ');
    store.value = out;
  }

  langList.addEventListener('click', (e)=>{
    const pill = e.target.closest('.pill');
    if (pill) {
      const wrap = pill.closest('.pills');
      const idx  = +wrap.dataset.idx;
      const skill= pill.dataset.skill;
      langs[idx][skill] = !langs[idx][skill];
      render();
      return;
    }
    const btn = e.target.closest('[data-remove]');
    if (btn) {
      const idx = +btn.dataset.remove;
      langs.splice(idx,1);
      render();
    }
  });

  addBtn.addEventListener('click', ()=>{
    const name = normalizeLabel(input.value);
    if (!name) return input.focus();
    if (langs.some(l => l.name.toLowerCase() === name.toLowerCase())) {
      input.value=''; return;
    }
    langs.push({name, read:false, write:false, speak:false});
    input.value='';
    render();
  });

  input.addEventListener('keydown', (e)=>{ if (e.key === 'Enter') { e.preventDefault(); addBtn.click(); } });

  render();
})();
</script>

{{-- Work experience: reveal + builder + auto-month calc + National/International country logic --}}
<script>
(() => {
  const yes   = document.getElementById('pwe_yes');
  const no    = document.getElementById('pwe_no');
  const box   = document.getElementById('work_experience_section');

  const list    = document.getElementById('experienceList');
  const addBtn  = document.getElementById('addExperienceBtn');
  const totalEl = document.getElementById('total_work_experience');

  if (!list || !addBtn || !totalEl) return;

  // PHP -> JS countries (dynamic)
  window.COUNTRIES = window.COUNTRIES || @json($countries);

  // Split into India (National) and International
  const NATIONAL_COUNTRY_CODE = 'IN';
  const NATIONAL_OPTIONS = `<option value="${NATIONAL_COUNTRY_CODE}">${COUNTRIES[NATIONAL_COUNTRY_CODE] ?? 'India'}</option>`;

  const INTERNATIONAL_COUNTRIES = Object.entries(COUNTRIES)
    .filter(([code]) => code !== NATIONAL_COUNTRY_CODE)
    .sort((a,b) => a[1].localeCompare(b[1]));

  const INTERNATIONAL_OPTIONS = INTERNATIONAL_COUNTRIES
    .map(([code,name]) => `<option value="${code}">${name}</option>`)
    .join('');

  function monthsBetween(start, end) {
    if (!start || !end) return 0;
    const a = new Date(start + '-01');
    const b = new Date(end   + '-01');
    if (isNaN(a) || isNaN(b) || b < a) return 0;
    return (b.getFullYear() - a.getFullYear()) * 12 + (b.getMonth() - a.getMonth() + 1); // inclusive
  }

  

  function ym(dateLike){
    // returns {y, m} where m = 0..11
    const d = new Date(dateLike);
    return { y: d.getFullYear(), m: d.getMonth() };
  }
  function monthsBetweenInclusive(startYM, endYM){
    if (!startYM || !endYM) return 0;
    const {y: y1, m: m1} = startYM, {y: y2, m: m2} = endYM;
    if (y2 < y1 || (y2 === y1 && m2 < m1)) return 0;
    return (y2 - y1) * 12 + (m2 - m1) + 1; // inclusive
  }
  function parseYYYYMM(v){
    // v like "2025-10" -> Date at 1st of month
    if (!v || !/^\d{4}-\d{2}$/.test(v)) return null;
    return ym(v + '-01T00:00:00');
  }

  function recalcTotal() {
    const nowYM = ym(new Date());
    let sum = 0;
    list.querySelectorAll('[data-exp-row]').forEach(row => {
      const fromVal = row.querySelector('[data-exp-from]')?.value;
      const toVal   = row.querySelector('[data-exp-to]')?.value;
      const present = row.querySelector('[data-exp-present]')?.checked;

      const startYM = parseYYYYMM(fromVal);
      const endYM   = present ? nowYM : parseYYYYMM(toVal);

      const dur = monthsBetweenInclusive(startYM, endYM);
      row.querySelector('[data-exp-months]').value = dur || '';
      sum += dur || 0;
    });
    totalEl.value = sum;
  }

  function makeRow(idx) {
    const div = document.createElement('div');
    div.className = 'card border-0 shadow-sm p-3';
    div.setAttribute('data-exp-row','');

    div.innerHTML = `
      <div class="row g-2 align-items-end">
        <div class="col-md-4">
          <label class="form-label">Company / Role</label>
          <input name="exp[${idx}][title]" class="form-control" placeholder="e.g., ACME – Electrician" required>
        </div>

        <div class="col-md-2">
          <label class="form-label">Type</label>
          <select class="form-select" name="exp[${idx}][type]" data-exp-type required>
            <option value="National">National</option>
            <option value="International">International</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label">Country</label>
          <select name="exp[${idx}][country]" class="form-select" data-exp-country required>
            ${NATIONAL_OPTIONS}
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label">From</label>
          <input type="month" class="form-control" name="exp[${idx}][from]" data-exp-from required>
        </div>

        <div class="col-md-2">
          <div class="d-flex align-items-center justify-content-between">
            <label class="form-label mb-0">To</label>
            <div class="form-check ms-2">
              <input class="form-check-input" type="checkbox" id="present_${idx}" name="exp[${idx}][present]" data-exp-present>
              <label class="form-check-label small" for="present_${idx}">Till Present</label>
            </div>
          </div>
          <input type="month" class="form-control mt-1" name="exp[${idx}][to]" data-exp-to required>
        </div>

        <div class="col-md-1">
          <label class="form-label">Months</label>
          <input class="form-control" data-exp-months readonly>
        </div>
      </div>

      <div class="d-flex justify-content-end mt-2">
        <button type="button" class="btn btn-sm btn-outline-danger" data-exp-remove>&times; Remove</button>
      </div>
    `;

    // ---- Dynamic behavior ----
    const typeSelect    = div.querySelector('[data-exp-type]');
    const countrySelect = div.querySelector('[data-exp-country]');
    const toInput       = div.querySelector('[data-exp-to]');
    const presentChk    = div.querySelector('[data-exp-present]');

    function applyNational() {
      countrySelect.innerHTML = NATIONAL_OPTIONS;
      countrySelect.value = NATIONAL_COUNTRY_CODE;
      countrySelect.disabled = true;
    }
    function applyInternational() {
      countrySelect.innerHTML = INTERNATIONAL_OPTIONS;
      countrySelect.disabled = false;
      const first = INTERNATIONAL_COUNTRIES[0]?.[0];
      if (first) countrySelect.value = first;
    }

    typeSelect.addEventListener('change', () => {
      if (typeSelect.value === 'National') applyNational();
      else applyInternational();
    });

    // Present toggle -> disable/enable "To" field and recalc
    const syncPresent = () => {
      const on = presentChk.checked;
      toInput.disabled = on;
      toInput.required = !on;
      if (on) toInput.value = '';
      recalcTotal();
    };
    presentChk.addEventListener('change', syncPresent);

    // Watch date changes for recalculation
    div.addEventListener('change', (e) => {
      if (e.target.matches('[data-exp-from],[data-exp-to]')) recalcTotal();
    });

    // Remove row
    div.querySelector('[data-exp-remove]').addEventListener('click', () => {
      div.remove(); recalcTotal();
    });

    // Defaults
    applyNational();
    syncPresent();
    return div;
  }

   
   
  

  let counter = 0;
  addBtn.addEventListener('click', () => {
    list.appendChild(makeRow(counter++));
    recalcTotal();
  });

  function syncWE(){
    const show = !!(yes && yes.checked);
    box.style.display = show ? 'flex' : 'none';
    if (!show) { totalEl.setCustomValidity(''); }
  }
  [yes, no].forEach(r => r && r.addEventListener('change', syncWE));
  syncWE();
})();
</script>

{{-- License section reveal --}}
<script>
(function(){
  const tvl  = document.getElementById('tvl_section');
  const ntvl = document.getElementById('ntvl_section');

  const rTVL  = document.getElementById('dl_tvl');
  const rNTVL = document.getElementById('dl_ntvl');
  const rNone = document.getElementById('dl_none');

  function openSection(el){ if (!el) return; el.hidden=false; void el.offsetHeight; el.classList.add('is-open'); }
  function closeSection(el){ if (!el) return; el.classList.remove('is-open'); setTimeout(()=>{ el.hidden=true; },420); }

  function sync(){
    if (rTVL.checked){ openSection(tvl); closeSection(ntvl); }
    else if (rNTVL.checked){ openSection(ntvl); closeSection(tvl); }
    else { closeSection(tvl); closeSection(ntvl); }
  }

  [rTVL, rNTVL, rNone].forEach(r => r && r.addEventListener('change', sync));
  if (tvl)  tvl.hidden = true;
  if (ntvl) ntvl.hidden = true;
  sync();
})();
</script>

{{-- Live Photo capture --}}
<script>
(() => {
  const btn      = document.getElementById('takeLivePhoto');
  const fileIn   = document.getElementById('profile_image');
  const videoEl  = document.getElementById('cameraStream');
  const canvasEl = document.getElementById('photoCanvas');
  const preview  = document.getElementById('capturedPhotoPreview');
  const liveIn   = document.getElementById('live_profile_image');

  if (!btn || !fileIn) return;

  const ua = navigator.userAgent || '';
  const isAndroid = /Android/i.test(ua);
  const isIOS     = /iPhone|iPad|iPod/i.test(ua) || (/Macintosh/i.test(ua) && 'ontouchend' in document);
  const isLocal   = ['localhost','127.0.0.1','[::1]'].includes(location.hostname);
  const isHTTPS   = location.protocol === 'https:';
  const canUseGUM = (isHTTPS || isLocal) && !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia);

  function applyCameraHints(front = true) {
    if (isAndroid) {
      fileIn.setAttribute('accept', 'image/*;capture=camera');
      fileIn.setAttribute('capture', front ? 'user' : 'environment');
    } else if (isIOS) {
      fileIn.setAttribute('accept', 'image/*');
      fileIn.setAttribute('capture', front ? 'user' : 'environment');
    } else {
      fileIn.setAttribute('accept', 'image/*');
      fileIn.removeAttribute('capture');
    }
  }

  fileIn.addEventListener('change', () => {
    const f = fileIn.files?.[0];
    if (!f) return;
    const r = new FileReader();
    r.onload = () => {
      preview.src = r.result;
      preview.classList.remove('d-none');
      try { liveIn.value = String(r.result); } catch {}
    };
    r.readAsDataURL(f);
  });

  let stream = null;
  let shooting = false;

  btn.addEventListener('click', async () => {
    if (canUseGUM) {
      if (shooting) {
        const ctx = canvasEl.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(videoEl, 0, 0, canvasEl.width, canvasEl.height);
        const dataUrl = canvasEl.toDataURL('image/jpeg', 0.92);
        liveIn.value = dataUrl;
        preview.src = dataUrl;
        preview.classList.remove('d-none');

        stream?.getTracks()?.forEach(t => t.stop());
        stream = null;
        shooting = false;

        videoEl.classList.add('d-none');
        btn.innerHTML = '<i class="bi bi-camera"></i> Retake Live Photo';
        return;
      }

      try {
        stream = await navigator.mediaDevices.getUserMedia({
          video: { facingMode: 'user', width: { ideal: 720 }, height: { ideal: 720 } },
          audio: false
        });
        videoEl.playsInline = true;
        videoEl.srcObject = stream;
        await videoEl.play();

        preview.classList.add('d-none');
        videoEl.classList.remove('d-none');
        btn.innerHTML = '<i class="bi bi-camera-fill"></i> Capture Photo';
        shooting = true;
      } catch (e) {
        console.warn('getUserMedia failed:', e);
        applyCameraHints(true);
        fileIn.click();
      }
      return;
    }

    applyCameraHints(true);
    fileIn.click();
  });

  window.addEventListener('beforeunload', () => stream?.getTracks()?.forEach(t => t.stop()));
})();
</script>

<script>
/** Himachal Pradesh → Tehsils (practical list) */
const HP_TEHSILS = {
  "Bilaspur": [
    "Bilaspur Sadar","Ghumarwin","Jhanduta","Shri Naina Devi Ji"
  ],
  "Chamba": [
    "Chamba","Dalhousie","Bharmour","Pangi (Killar)","Salooni","Churah (Tissa)"
  ],
  "Hamirpur": [
    "Hamirpur","Nadaun","Bhoranj","Barsar","Sujanpur"
  ],
  "Kangra": [
    "Dharamshala","Kangra","Palampur","Baijnath","Shahpur",
    "Dehra","Nurpur","Indora","Fatehpur","Jawali",
    "Nagrota Bagwan","Jaisinghpur"
  ],
  "Kinnaur": [
    "Kalpa","Nichar","Sangla","Pooh","Morang"
  ],
  "Kullu": [
    "Kullu","Manali","Banjar","Anni","Nirmand","Sainj"
  ],
  "Lahaul and Spiti": [
    "Keylong","Udaipur","Kaza (Spiti)"
  ],
  "Mandi": [
    "Mandi Sadar","Sarkaghat","Sundernagar","Jogindernagar","Karsog",
    "Padhar","Thunag","Balh","Dharampur","Gohar"
  ],
  "Shimla": [
    "Shimla (Sadar)","Theog","Rohru","Rampur Bushahr","Jubbal",
    "Kotkhai","Chopal","Kumarsain","Seoni (Sunni)","Nankhari"
  ],
  "Sirmaur": [
    "Nahan","Paonta Sahib","Rajgarh","Pachhad","Shillai","Sangrah"
  ],
  "Solan": [
    "Solan","Nalagarh","Arki","Kasauli","Kandaghat","Baddi"
  ],
  "Una": [
    "Una","Amb","Bangana","Haroli","Gagret"
  ]
};

(function () {
  const districtEl = document.getElementById('district');
  const tehsilEl   = document.getElementById('tehsil');

  if (!districtEl || !tehsilEl) return;

  const OLD_DISTRICT = @json(old('District'));
  const OLD_TEHSIL   = @json(old('Tehsil'));

  const known = new Set([...districtEl.querySelectorAll('option')].map(o => o.value));
  Object.keys(HP_TEHSILS).forEach(d => {
    if (!known.has(d)) districtEl.add(new Option(d, d));
  });

  function fillTehsils(district, keepOld = false) {
    tehsilEl.innerHTML = '<option value="">Select Tehsil</option>';
    const list = HP_TEHSILS[district] || [];
    list.forEach(t => tehsilEl.add(new Option(t, t)));
    tehsilEl.disabled = list.length === 0;

    if (keepOld && OLD_TEHSIL && list.includes(OLD_TEHSIL)) {
      tehsilEl.value = OLD_TEHSIL;
    } else {
      tehsilEl.value = '';
    }
  }

  districtEl.addEventListener('change', (e) => fillTehsils(e.target.value));

  if (OLD_DISTRICT && HP_TEHSILS[OLD_DISTRICT]) {
    districtEl.value = OLD_DISTRICT;
    fillTehsils(OLD_DISTRICT, true);
  }
})();
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form.needs-validation');
  if (!form) return;

  // 1) On submit: inject hidden copies for any disabled selects (e.g., Country=India)
  function injectHiddenForDisabledFields() {
    // remove prior injections on repeat submits
    form.querySelectorAll('input[data-injected="1"]').forEach(n => n.remove());

    form.querySelectorAll('select:disabled').forEach(sel => {
      // only inject if it has a name & value
      if (!sel.name || !sel.value) return;
      const clone = document.createElement('input');
      clone.type  = 'hidden';
      clone.name  = sel.name;
      clone.value = sel.value;
      clone.setAttribute('data-injected', '1');
      form.appendChild(clone);
    });
  }

  // 2) Native validation with smooth scroll
  form.addEventListener('submit', (e) => {
    // add hidden mirrors for disabled controls right before validity check
    injectHiddenForDisabledFields();

    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
      form.classList.add('was-validated');

      const bad = form.querySelector(':invalid');
      if (bad) {
        bad.scrollIntoView({ behavior: 'smooth', block: 'center' });
        bad.focus({ preventScroll: true });
      }
    }
    // if valid, let it submit normally
  }, true);
});
</script>

@endpush
```
   