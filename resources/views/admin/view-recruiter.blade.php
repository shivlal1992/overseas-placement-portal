@extends('layouts.app')

@push('styles')
<style>
  :root{
    --ink:#0f172a; --muted:#64748b; --ring:#94a3b8;
    --card: rgba(255,255,255,.94); --bd: rgba(2,6,23,.08);
    --shadow: 0 24px 60px rgba(2,6,23,.14), 0 10px 26px rgba(2,6,23,.10);
  }

  /* Hero */
  .neo-hero{position:relative; overflow:hidden; border-radius:18px;}
  .neo-hero .bg{
    position:absolute; inset:0;
    background:
      radial-gradient(1200px 520px at -10% -20%, rgba(99,102,241,.22), transparent 60%),
      radial-gradient(1000px 600px at 110% 0%, rgba(34,197,94,.18), transparent 55%),
      linear-gradient(135deg,#312e81 0%, #1e3a8a 45%, #0ea5e9 100%);
  }
  .neo-hero .veil{position:absolute; inset:0; background:linear-gradient(180deg, rgba(2,6,23,.55), rgba(2,6,23,.35));}
  .neo-hero .body{position:relative; z-index:1; color:#fff; padding:24px}
  .neo-hero h1{margin:0; font-weight:800; letter-spacing:-.02em; font-size:clamp(22px,3.2vw,34px)}
  .chip{display:inline-flex;align-items:center;gap:.5rem;padding:.38rem .7rem;border-radius:999px;font-weight:700;font-size:.85rem}
  .chip.pending{background:#fff7ed;color:#92400e;border:1px solid #fed7aa}
  .chip.ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0}
  .chip.bad{background:#fff1f2;color:#9f1239;border:1px solid #fecdd3}

  /* Cards */
  .neo-card{
    background:var(--card); border:1px solid var(--bd); border-radius:18px;
    box-shadow:var(--shadow); backdrop-filter:blur(10px) saturate(130%);
  }
  .neo-card .hd{padding:16px 20px; border-bottom:1px solid rgba(2,6,23,.06); font-weight:800; color:var(--ink)}
  .neo-card .bd{padding:18px 20px}

  /* Definition grid */
  .def{display:grid;grid-template-columns:1fr;row-gap:.9rem}
  .def > div{display:grid;grid-template-columns:220px 1fr;align-items:start;column-gap:1rem}
  .def dt{font-size:.72rem;letter-spacing:.06em;text-transform:uppercase;color:#64748b}
  .def dd{color:#0f172a;font-weight:600}
  @media (max-width:640px){ .def > div{grid-template-columns:1fr} }

  .meta{display:flex;flex-wrap:wrap;gap:.75rem; margin-top:.5rem}
  .meta span{display:inline-flex;align-items:center;gap:.5rem;background:rgba(255,255,255,.12);
             border:1px solid rgba(255,255,255,.25); padding:.45rem .7rem; border-radius:999px}
  .btn-row{display:flex;gap:.6rem;flex-wrap:wrap}
  .btn-neo{display:inline-flex;align-items:center;gap:.5rem;border:1px solid #e2e8f0;background:#fff;
           padding:.6rem .9rem;border-radius:12px;font-weight:700;color:#0f172a}
  .btn-neo:hover{background:#f8fafc}
  .btn-primary{display:inline-flex;align-items:center;gap:.5rem;background:linear-gradient(90deg,#4f46e5,#06b6d4);
               color:#fff;border:none;padding:.6rem 1rem;border-radius:12px;font-weight:800;box-shadow:0 10px 22px rgba(79,70,229,.28)}
</style>
@endpush

@section('content')
<div class="container my-4">

  {{-- HERO / SUMMARY --}}
  <section class="neo-hero mb-4">
    <div class="bg"></div><div class="veil"></div>
    <div class="body">
      <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
          <h1>{{ $recruiter->agency_name }}</h1>
          <div class="meta">
            <span><i class="bi bi-person-badge-fill"></i> Authorized: <strong>{{ $recruiter->authorized_name }}</strong></span>
            <span><i class="bi bi-diagram-3-fill"></i> {{ $recruiter->organization_type }}</span>
          </div>
          <div class="meta" style="margin-top:10px">
            <span><i class="bi bi-envelope"></i> {{ $recruiter->email }}</span>
            <span><i class="bi bi-telephone"></i> {{ $recruiter->mobile_number }}</span>
          </div>
        </div>

        {{-- Status pill --}}
        <div>
          @php
            $s = strtolower($recruiter->status);
          @endphp
          <span class="chip {{ $s === 'approved' ? 'ok' : ($s === 'pending' ? 'pending' : 'bad') }}">
            <i class="bi {{ $s==='approved' ? 'bi-patch-check-fill' : ($s==='pending' ? 'bi-hourglass-split' : 'bi-x-circle-fill') }}"></i>
            {{ ucfirst($recruiter->status) }}
          </span>
        </div>
      </div>

      <div class="btn-row mt-3">
        <a href="{{ url()->previous() }}" class="btn-neo"><i class="bi bi-arrow-left"></i> Back</a>
      </div>
    </div>
  </section>

  {{-- DETAILS GRID --}}
  <div class="row g-4">
    {{-- Organization / Registration --}}
    <div class="col-12 col-lg-6">
      <div class="neo-card h-100">
        <div class="hd">Organization & Registration</div>
        <div class="bd">
          <div class="def">
            <div><dt>ID</dt><dd>{{ $recruiter->id }}</dd></div>
            <div><dt>Agency Name</dt><dd>{{ $recruiter->agency_name }}</dd></div>
            <div><dt>Organization Type</dt><dd>{{ $recruiter->organization_type }}</dd></div>
            <div><dt>Registration Number</dt><dd>{{ $recruiter->registration_number }}</dd></div>
            <div><dt>Date of Incorporation</dt><dd>{{ $recruiter->date_of_incorporation }}</dd></div>
          </div>
        </div>
      </div>
    </div>

    {{-- Compliance --}}
    <div class="col-12 col-lg-6">
      <div class="neo-card h-100">
        <div class="hd">Compliance</div>
        <div class="bd">
          <div class="def">
            <div><dt>PAN Number</dt><dd>{{ $recruiter->pan_number }}</dd></div>
            <div><dt>GST Number</dt><dd>{{ $recruiter->gst_number }}</dd></div>
            <div><dt>Status</dt>
              <dd>
                <span class="chip {{ $s === 'approved' ? 'ok' : ($s === 'pending' ? 'pending' : 'bad') }}">
                  <i class="bi {{ $s==='approved' ? 'bi-patch-check-fill' : ($s==='pending' ? 'bi-hourglass-split' : 'bi-x-circle-fill') }}"></i>
                  {{ ucfirst($recruiter->status) }}
                </span>
              </dd>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Contact --}}
    <div class="col-12 col-lg-6">
      <div class="neo-card h-100">
        <div class="hd">Primary Contact</div>
        <div class="bd">
          <div class="def">
            <div><dt>Authorized Person</dt><dd>{{ $recruiter->authorized_name }}</dd></div>
            <div><dt>Email</dt><dd>{{ $recruiter->email }}</dd></div>
            <div><dt>Mobile Number</dt><dd>{{ $recruiter->mobile_number }}</dd></div>
          </div>
        </div>
      </div>
    </div>

    {{-- Addresses --}}
    <div class="col-12 col-lg-6">
      <div class="neo-card h-100">
        <div class="hd">Addresses</div>
        <div class="bd">
          <div class="def">
            <div><dt>Registered Office</dt><dd>{{ $recruiter->registered_office_address }}</dd></div>
            <div><dt>Branch Offices</dt><dd>{{ $recruiter->branch_offices }}</dd></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
   