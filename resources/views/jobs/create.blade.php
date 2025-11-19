@extends('layouts.app')

@push('styles')
<style>
  /* --- Neo Glass theme (works fine with Tailwind or plain CSS) --- */
  :root{
    --ink:#0f172a; --muted:#475569; --ring:#6366f1;
    --card: rgba(255,255,255,.92); --bd: rgba(2,6,23,.08);
    --shadow: 0 24px 60px rgba(2,6,23,.14), 0 10px 26px rgba(2,6,23,.10);
  }
  html, body { background: linear-gradient(180deg,#f7f9fc, #ffffff); }
  .neo-hero{
    position:relative; overflow:hidden; min-height:180px;
    display:grid; place-items:center; margin-bottom:1rem;
  }
  .neo-hero .bg{
    position:absolute; inset:0;
    background:
      radial-gradient(1200px 500px at -10% -20%, rgba(99,102,241,.18), transparent 60%),
      radial-gradient(1000px 600px at 110% 0%, rgba(20,184,166,.16), transparent 55%),
      linear-gradient(135deg,#312e81 0%, #1e3a8a 40%, #0891b2 100%);
    filter:saturate(105%) brightness(.98);
  }
  .neo-hero .shade{ position:absolute; inset:0; background:linear-gradient(180deg, rgba(2,6,23,.55), rgba(2,6,23,.35)); }
  .neo-hero h1{
    color:#fff; font-weight:800; letter-spacing:-.02em;
    font-size:clamp(24px,3.4vw,38px); text-align:center; margin:0;
    text-shadow:0 10px 28px rgba(0,0,0,.35);
  }
  .neo-hero p{ color:#e5e7eb; margin:.4rem 0 0; text-align:center; }

  .card-soft{
    background:var(--card); border:1px solid var(--bd); border-radius:18px;
    box-shadow:var(--shadow); backdrop-filter:blur(10px) saturate(130%);
  }
  .section-head{
    display:flex; align-items:center; gap:.6rem; font-weight:800; color:var(--ink);
    margin:6px 0 14px;
  }
  .section-head::before{
    content:""; width:10px; height:10px; border-radius:999px;
    background:#22d3ee; box-shadow:0 0 0 8px rgba(34,211,238,.18);
  }

  /* Form controls – keep your names, just nicer visuals */
  .form-control, select.form-control, textarea.form-control{
    width:100%; border-radius:12px; border:1px solid #e2e8f0; background:#fff;
    padding:.65rem .85rem; color:var(--ink); outline:none; transition:.15s ease;
    box-shadow:0 1px 0 rgba(2,6,23,.02);
  }
  .form-control:focus, select.form-control:focus, textarea.form-control:focus{
    border-color:var(--ring); box-shadow:0 0 0 .18rem rgba(99,102,241,.22);
  }
  label{ display:block; font-weight:700; color:#0f172a; margin-bottom:.25rem; }
  .help{ font-size:.85rem; color:var(--muted); }

  /* Pretty checkboxes / switches */
  .switch{
    position:relative; width:44px; height:24px; display:inline-block; vertical-align:middle;
  }
  .switch input{ display:none; }
  .slider{ position:absolute; inset:0; background:#e5e7eb; border-radius:999px; transition:.2s; }
  .slider:before{ content:""; position:absolute; width:18px; height:18px; top:3px; left:3px; border-radius:999px; background:#fff; box-shadow:0 1px 2px rgba(0,0,0,.2); transition:.2s; }
  .switch input:checked + .slider{ background:#22c55e; }
  .switch input:checked + .slider:before{ transform:translateX(20px); }

  /* Sticky footer bar */
  .sticky-bar{
    position:sticky; bottom:0; z-index:30; padding:10px 0; margin-top:12px;
    background:rgba(255,255,255,.86); backdrop-filter:blur(8px) saturate(140%);
    border-top:1px solid rgba(2,6,23,.08); box-shadow:0 -10px 24px rgba(2,6,23,.06);
  }
  .btn-primary{
    background:linear-gradient(90deg,#4f46e5,#06b6d4); color:#fff; border:none;
    padding:.8rem 1.1rem; border-radius:12px; font-weight:800;
    box-shadow:0 12px 22px rgba(79,70,229,.28);
  }
  .btn-primary:hover{ filter:brightness(1.05); }
  .btn-ghost{
    padding:.75rem 1rem; border-radius:12px; font-weight:700; color:#334155;
    border:1px solid #e2e8f0; background:#fff;
  }

  /* Small grid helpers if Tailwind is absent */
  .grid{ display:grid; gap:14px; }
  .grid-2{ grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); }
  .grid-3{ grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); }
</style>
@endpush

@section('content')
  {{-- HERO --}}
  <section class="neo-hero">
    <div class="bg"></div><div class="shade"></div>
    <div class="relative z-10 px-4 py-8 text-center">
      <h1>Post a <span style="background:linear-gradient(90deg,#fde68a,#fff,#67e8f9);-webkit-background-clip:text;background-clip:text;color:transparent;">New Job</span></h1>
      <p>Create a compelling listing with clear details, benefits, and requirements.</p>
    </div>
  </section>

  <div class="container mx-auto px-4 md:px-6 pb-6">
    <form method="POST" action="{{ route('jobs.store') }}" enctype="multipart/form-data" class="space-y-5">
      @csrf

      {{-- Job Basics --}}
      <div class="card-soft p-5">
        <div class="section-head">Job Basics</div>
        <div class="grid grid-2">
          <div>
            <label>Job Title</label>
            <input type="text" name="job_title" class="form-control" required>
            <div class="help">Keep it specific (e.g., “Senior Laravel Developer”).</div>
          </div>
          <div>
            <label>Reference ID</label>
            <input type="text" name="job_reference" class="form-control" placeholder="Optional internal code">
          </div>
          <div>
            <label>Category</label>
            <input type="text" name="category" class="form-control" required>
          </div>
          <div>
            <label>Sub-Category</label>
            <input type="text" name="sub_category" class="form-control">
          </div>
          <div>
            <label>Job Type</label>
            <select name="job_type" class="form-control" required>
              <option>Full-time</option>
              <option>Part-time</option>
              <option>Contract</option>
              <option>Internship</option>
              <option>Freelance</option>
            </select>
          </div>
          <div>
            <label>Work Mode</label>
            <select name="work_mode" class="form-control">
              <option>On-site</option>
              <option>Remote</option>
              <option>Hybrid</option>
            </select>
          </div>
        </div>
      </div>

      {{-- Location & Time --}}
      <div class="card-soft p-5">
        <div class="section-head">Location & Time</div>
        <div class="grid grid-2">
          <div><label>Country</label><input type="text" name="country" class="form-control" required></div>
          <div><label>State</label><input type="text" name="state" class="form-control"></div>
          <div><label>City</label><input type="text" name="city" class="form-control" required></div>
          <div><label>ZIP Code</label><input type="text" name="zip" class="form-control"></div>
          <div><label>Working Hours</label><input type="text" name="working_hours" class="form-control" placeholder="e.g., 9am–6pm IST"></div>
          <div><label>Time Zone</label><input type="text" name="time_zone" class="form-control" placeholder="e.g., Asia/Kolkata"></div>
        </div>
      </div>

      {{-- Compensation --}}
      <div class="card-soft p-5">
        <div class="section-head">Compensation & Benefits</div>
        <div class="grid grid-3">
          <div><label>Salary Min</label><input type="text" name="salary_min" class="form-control" placeholder="e.g., 50,000"></div>
          <div><label>Salary Max</label><input type="text" name="salary_max" class="form-control" placeholder="e.g., 80,000"></div>
          <div>
            <label>Salary Period</label>
            <select name="salary_period" class="form-control">
              <option value="month">Per Month</option>
              <option value="year">Per Year</option>
              <option value="hour">Per Hour</option>
            </select>
          </div>
        </div>
        <div class="mt-3">
          <label>Benefits</label>
          <textarea name="benefits" class="form-control" rows="3" placeholder="Health insurance, bonus, flexible hours…"></textarea>
        </div>
      </div>

      {{-- Experience & Qualifications --}}
      <div class="card-soft p-5">
        <div class="section-head">Experience & Qualifications</div>
        <div class="grid grid-2">
          <div><label>Experience (Years)</label><input type="number" name="experience_years" class="form-control" min="0" step="1"></div>
          <div>
            <label>Education Level</label>
            <select name="education_level" class="form-control">
              <option>High School</option>
              <option>Bachelor</option>
              <option>Master</option>
              <option>PhD</option>
            </select>
          </div>
        </div>
        <div class="mt-3">
          <label>Skills</label>
          <textarea name="skills" class="form-control" rows="2" placeholder="e.g. PHP, Laravel, React"></textarea>
        </div>
        <div class="mt-3">
          <label>Certifications</label>
          <input type="text" name="certifications" class="form-control" placeholder="Optional">
        </div>
        <div class="mt-3">
          <label>Languages</label>
          <input type="text" name="languages" class="form-control" placeholder="e.g., English, Hindi">
        </div>
      </div>

      {{-- Job Description --}}
      <div class="card-soft p-5">
        <div class="section-head">Job Description</div>
        <div class="grid">
          <div>
            <label>Summary</label>
            <textarea name="summary" class="form-control" rows="3" placeholder="A crisp overview in 2–3 lines"></textarea>
          </div>
          <div>
            <label>Responsibilities</label>
            <textarea name="responsibilities" class="form-control" rows="4" placeholder="Bullet points recommended"></textarea>
          </div>
          <div>
            <label>Deliverables</label>
            <textarea name="deliverables" class="form-control" rows="3"></textarea>
          </div>
          <div>
            <label>Working Conditions</label>
            <input type="text" name="working_conditions" class="form-control" placeholder="Shifts, travel, on-call, etc.">
          </div>
        </div>
      </div>

      {{-- Company Info --}}
      <div class="card-soft p-5">
        <div class="section-head">Company Information</div>
        <div class="grid grid-2">
          <div><label>Company Name</label><input type="text" name="company_name" class="form-control" required></div>
          <div><label>Company Size</label><input type="text" name="company_size" class="form-control" placeholder="e.g., 51–200"></div>
          <div><label>Website</label><input type="url" name="company_website" class="form-control" placeholder="https://"></div>
          <div><label>Industry</label><input type="text" name="industry_sector" class="form-control"></div>
        </div>
        <div class="mt-3">
          <label>Company Description</label>
          <textarea name="company_description" class="form-control" rows="3"></textarea>
        </div>
      </div>

      {{-- Application Process --}}
      <div class="card-soft p-5">
        <div class="section-head">Application Process</div>
        <div class="grid grid-2">
          <div>
            <label>Application Deadline</label>
            <input type="date" name="application_deadline" class="form-control">
          </div>
          <div>
            <label>Application Method</label>
            <select name="apply_method" class="form-control">
              <option value="email">Email</option>
              <option value="portal">Portal</option>
            </select>
          </div>
          <div><label>Contact Person</label><input type="text" name="apply_contact_person" class="form-control"></div>
          <div><label>Email</label><input type="email" name="apply_email" class="form-control"></div>
        </div>
        <div class="mt-3">
          <label>Documents Required</label>
          <input type="text" name="documents_required" class="form-control" placeholder="e.g. Resume, Cover Letter">
        </div>
      </div>

      {{-- Visa / Relocation --}}
      <div class="card-soft p-5">
        <div class="section-head">Visa & Relocation</div>
        <div class="grid grid-2 items-center">
          <div>
            <label class="flex items-center gap-3 font-semibold">
              <span class="switch"><input type="checkbox" name="visa_sponsorship" value="1"><span class="slider"></span></span>
              Visa Sponsorship Available
            </label>
          </div>
          <div>
            <label class="flex items-center gap-3 font-semibold">
              <span class="switch"><input type="checkbox" name="relocation_assistance" value="1"><span class="slider"></span></span>
              Relocation Assistance Provided
            </label>
          </div>
        </div>
      </div>

      {{-- Settings --}}
      <div class="card-soft p-5">
        <div class="section-head">Job Settings</div>
        <div class="grid grid-2">
          <div><label>Preferred Start Date</label><input type="date" name="preferred_start_date" class="form-control"></div>
          <div><label>Probation Period</label><input type="text" name="probation_period" class="form-control" placeholder="e.g., 3 months"></div>
          <div>
            <label>Travel Required?</label>
            <select name="travel_required" class="form-control">
              <option value="0">No</option>
              <option value="1">Yes</option>
            </select>
          </div>
          <div>
            <label>Visibility</label>
            <select name="visibility" class="form-control">
              <option>Public</option>
              <option>Private</option>
            </select>
          </div>
          <div>
            <label>Status</label>
            <select name="status" class="form-control">
              <option>Draft</option>
              <option>Active</option>
              <option>Closed</option>
            </select>
          </div>
          <div>
            <label>Posting Duration (days)</label>
            <input type="number" name="posting_duration" class="form-control" value="30" min="1">
          </div>
        </div>
      </div>

      {{-- Sticky action bar --}}
      <div class="sticky-bar">
        <div class="container mx-auto px-4 md:px-6 flex items-center justify-end gap-3">
          <button type="reset" class="btn-ghost">Clear</button>
          <button type="submit" class="btn-primary">Post Job</button>
        </div>
      </div>
    </form>
  </div>
@endsection
