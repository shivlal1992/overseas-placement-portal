@extends('layouts.role')

@section('content')
@php
  $fullName = trim(($user->first_name ?? '').' '.($user->middle_name ?? '').' '.($user->last_name ?? ''));
  $address  = trim(collect([
                $user->detail_address_for_communication ?? null,
                $user->tehsil ?? null,
                $user->district ?? null,
                $user->pincode ?? null
             ])->filter()->implode(', '));
  $dob = $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('Y-m-d') : '';
  $languages = $user->languages_known ?? '';
  $qual = $user->qualification ?? '';
  $grad = $user->graduation_post_graduation_details ?? '';
  $totalExp = (int)($user->total_work_experience ?? 0);
  $natExp = $user->national_work_experience_details ?? '';
  $intlExp = $user->international_work_experience_details ?? '';
  $skills = $user->additional_skills ?? '';
  $passport = $user->passport ?? '';

  // seed experiences from user JSON if available
  try {
      $seedExperiences = $user->work_experiences ? json_decode($user->work_experiences, true) : [];
      if (!is_array($seedExperiences)) $seedExperiences = [];
  } catch (\Throwable $e) {
      $seedExperiences = [];
  }
@endphp

<div class="relative">
  {{-- Ambient backdrop --}}
  <div class="pointer-events-none fixed inset-0 -z-10">
    <div class="h-full w-full"
         style="background:
            radial-gradient(1000px 480px at -10% 0%, rgba(99,102,241,.08), transparent 55%),
            radial-gradient(900px 520px at 110% 10%, rgba(6,182,212,.10), transparent 58%),
            radial-gradient(820px 600px at 50% 120%, rgba(16,185,129,.08), transparent 60%),
            linear-gradient(180deg,#f7f9fc 0%, #ffffff 70%);"></div>
  </div>

  <div class="max-w-5xl mx-auto px-4 py-8 space-y-6">

    {{-- Job header --}}
    <section class="relative overflow-hidden rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
      <div class="absolute inset-0 pointer-events-none"
           style="background:
              radial-gradient(600px 120px at 0% -10%, rgba(99,102,241,.12), transparent 60%),
              radial-gradient(500px 120px at 100% -10%, rgba(6,182,212,.12), transparent 60%);"></div>
      <div class="relative">
        <p class="text-xs font-semibold tracking-wider text-indigo-700/80 uppercase">Applying To</p>
        <h1 class="mt-1 text-2xl md:text-3xl font-extrabold tracking-tight text-slate-900">
          {{ $job->job_title }}
        </h1>
        <p class="mt-1 text-slate-600">
          {{ $job->company_name }}
          @if($job->city) • {{ $job->city }}@endif
          @if($job->country) • {{ $job->country }}@endif
        </p>
      </div>
    </section>

    {{-- Errors --}}
    @if ($errors->any())
      <div class="rounded-xl bg-rose-50 p-4 ring-1 ring-rose-200 text-rose-800">
        <div class="font-semibold mb-1">Please fix the following:</div>
        <ul class="list-disc ms-5">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form --}}
    <form id="applyForm"
          action="{{ route('jobs.apply.submit', $job->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">
      @csrf

      {{-- Applicant --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-indigo-200 bg-indigo-50 text-indigo-700">
            <i class="fa fa-id-card"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Applicant</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm text-slate-600">Full Name</label>
            <input type="text" name="full_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                   value="{{ old('full_name', $fullName) }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Email</label>
            <input type="email" name="email" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 focus:outline-none focus:ring-4 focus:ring-indigo-100"
                   value="{{ old('email', $user->email ?? $user->email_id ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Mobile</label>
            <input type="text" name="mobile" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('mobile', $user->mobile_number ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">WhatsApp</label>
            <input type="text" name="whatsapp" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('whatsapp', $user->whatsapp_number ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Date of Birth</label>
            <input type="date" name="dob" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('dob', $dob) }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Gender</label>
            <input type="text" name="gender" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('gender', $user->gender ?? '') }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Passport (Yes/No)</label>
            <input type="text" name="passport" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('passport', $passport) }}">
          </div>
        </div>
      </section>

      {{-- Address --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-cyan-200 bg-cyan-50 text-cyan-700">
            <i class="fa fa-location-dot"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Address</h2>
        </div>
        <div class="grid grid-cols-1 gap-4">
          <div>
            <label class="block text-sm text-slate-600">Current Address</label>
            <input type="text" name="address" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('address', $address) }}">
          </div>
        </div>
      </section>

      {{-- Education & Experience (revamped like registration) --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-amber-200 bg-amber-50 text-amber-700">
            <i class="fa fa-graduation-cap"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Education & Experience</h2>
        </div>

        {{-- Education quick fields --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
          <div>
            <label class="block text-sm text-slate-600">Highest Qualification</label>
            <input type="text" name="qualification" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('qualification', $qual) }}">
          </div>
          <div>
            <label class="block text-sm text-slate-600">Total Experience (months)</label>
            <input id="totalMonths" type="number" min="0" name="total_experience_months"
                   class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('total_experience_months', $totalExp) }}">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm text-slate-600">Graduation / PG Details</label>
            <input type="text" name="grad_details" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('grad_details', $grad) }}">
          </div>
        </div>

        {{-- Work Experience (repeatable like registration) --}}
        <div class="flex items-center justify-between mb-2">
          <h3 class="font-semibold text-slate-900">Work Experience</h3>
          <button type="button" id="addExp"
                  class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            + Add Experience
          </button>
        </div>

        <div id="expList" class="space-y-4">
          {{-- JS will render cards here --}}
        </div>

        {{-- Legacy free-text (kept but hidden so you don’t lose data if backend expects them) --}}
        <input type="hidden" name="exp_national" id="legacyNat" value="{{ old('exp_national', $natExp) }}">
        <input type="hidden" name="exp_international" id="legacyIntl" value="{{ old('exp_international', $intlExp) }}">
      </section>

      {{-- Skills --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-emerald-200 bg-emerald-50 text-emerald-700">
            <i class="fa fa-wand-magic-sparkles"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Skills & Languages</h2>
        </div>
        <div class="grid grid-cols-1 gap-4">
          <div>
            <label class="block text-sm text-slate-600">Languages Known</label>
            <input type="text" name="languages" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2"
                   value="{{ old('languages', $languages) }}">
            <p class="text-xs text-slate-500 mt-1">e.g., English: Read, Write | Hindi: Speak</p>
          </div>

          {{-- Skill tags input --}}
          <div>
            <label class="block text-sm text-slate-600 mb-1">Skills</label>
            <div id="skills-container"
                 class="min-h-[46px] w-full rounded-xl border border-slate-200 px-2 py-2 flex flex-wrap gap-2 cursor-text bg-white"
                 onclick="document.getElementById('skills-input').focus()">
              {{-- tags injected here --}}
              <input type="text" id="skills-input"
                     class="flex-1 min-w-[140px] border-none outline-none focus:ring-0 px-2"
                     placeholder="Type a skill and press Enter or comma">
            </div>
            <input type="hidden" name="skills" id="skills-hidden" value="{{ old('skills', $skills) }}">
          </div>
        </div>
      </section>

      {{-- Job title (readonly) --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-fuchsia-200 bg-fuchsia-50 text-fuchsia-700">
            <i class="fa fa-briefcase"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Position</h2>
        </div>
        <div>
          <label class="block text-sm text-slate-600">Job Title Applying For</label>
          <input type="text"
                 name="job_title"
                 value="{{ old('job_title', $job->job_title) }}"
                 readonly
                 tabindex="-1"
                 class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 bg-slate-50 cursor-not-allowed">
        </div>
      </section>

      {{-- Documents --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-slate-200 bg-slate-50 text-slate-700">
            <i class="fa fa-paperclip"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Documents Upload</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Resume / CV</label>
            <input type="file" name="resume" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Passport Copy</label>
            <input type="file" name="passport_copy" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Certificates (Education / Professional)</label>
            <input type="file" name="certificates[]" multiple class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Photograph</label>
            <input type="file" name="photo" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white">
          </div>
        </div>
      </section>

      {{-- Declarations --}}
      <section class="rounded-2xl ring-1 ring-slate-200/70 bg-white/90 backdrop-blur p-6">
        <div class="flex items-center gap-2 mb-4">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl ring-1 ring-emerald-200 bg-emerald-50 text-emerald-700">
            <i class="fa fa-square-check"></i>
          </span>
          <h2 class="text-lg md:text-xl font-extrabold text-slate-900">Declarations & Consent</h2>
        </div>
        <div class="space-y-3">
          <label class="inline-flex items-start gap-3">
            <input type="checkbox" name="declaration" class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span class="text-slate-700">I confirm that the above details are true and correct.</span>
          </label>
          <label class="inline-flex items-start gap-3">
            <input type="checkbox" name="consent" class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span class="text-slate-700">I consent to my data being shared with overseas employers for recruitment purposes.</span>
          </label>
        </div>
      </section>

      {{-- Bottom actions --}}
      <div class="flex flex-wrap items-center gap-3 justify-end">
        <a href="{{ url()->previous() }}" class="px-5 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-slate-50">
          Back
        </a>

        {{-- Inline submit: visible below lg only --}}
        <button id="submitInline" type="submit"
                class="inline-flex items-center gap-2 rounded-xl px-6 py-2.5 font-semibold text-white
                       bg-gradient-to-r from-indigo-600 via-fuchsia-500 to-cyan-500
                       shadow-lg hover:brightness-105 lg:hidden">
          <i class="fa fa-paper-plane"></i>
          Submit Application
        </button>
      </div>

    </form>
  </div>

  {{-- Sticky submit (desktop only) --}}
  <div id="stickyBar" class="hidden lg:block fixed bottom-4 left-0 right-0 z-50">
    <div class="mx-auto max-w-5xl px-4">
      <div class="rounded-2xl bg-white/85 backdrop-blur ring-1 ring-slate-200 shadow-lg
                  flex items-center justify-between px-4 py-3">
        <div class="text-sm text-slate-600">Ready? Submit your application when you’re done.</div>
        <button id="stickySubmit" type="button"
                class="inline-flex items-center gap-2 rounded-xl px-5 py-2.5 font-semibold text-white
                       bg-gradient-to-r from-indigo-600 via-fuchsia-500 to-cyan-500 shadow">
          <i class="fa fa-paper-plane"></i> Submit
        </button>
      </div>
    </div>
  </div>

</div>

{{-- Skill tags script --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
  const input = document.getElementById("skills-input");
  const container = document.getElementById("skills-container");
  const hidden = document.getElementById("skills-hidden");

  let skills = (hidden.value || "")
    .split(/[,|]/).map(s => s.trim()).filter(Boolean);

  function renderTags() {
    [...container.querySelectorAll('[data-skill]')].forEach(n => n.remove());
    skills.forEach(skill => {
      const tag = document.createElement("span");
      tag.dataset.skill = skill;
      tag.className = "bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-sm flex items-center gap-2 ring-1 ring-indigo-200";
      tag.innerHTML = `<span>${skill}</span>
        <button type="button" class="ml-1 rounded-full h-5 w-5 grid place-items-center ring-1 ring-indigo-200 hover:bg-indigo-100">&times;</button>`;
      tag.querySelector("button").addEventListener("click", () => {
        skills = skills.filter(s => s !== skill);
        updateHidden();
      });
      container.insertBefore(tag, input);
    });
  }
  function updateHidden() { hidden.value = skills.join(","); renderTags(); }
  function addSkill(s) {
    const v = (s || "").trim();
    if (v && !skills.includes(v)) { skills.push(v); updateHidden(); }
    input.value = "";
  }
  input.addEventListener("keydown", (e) => {
    if (e.key === "Enter" || e.key === ",") { e.preventDefault(); addSkill(input.value); }
    else if (e.key === "Backspace" && !input.value && skills.length) { skills.pop(); updateHidden(); }
  });
  updateHidden();
});
</script>

{{-- Work Experience (repeatable) --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const expList = document.getElementById('expList');
  const addBtn  = document.getElementById('addExp');
  const totalEl = document.getElementById('totalMonths');
  const COUNTRIES = @json(config('countries'));

  const seed = @json($seedExperiences);
  let rows = Array.isArray(seed) && seed.length ? seed : [{
    type:'national', designation:'', employer:'', country:null, from:null, to:null, months:0, notes:null, present:false
  }];

  function monthsBetween(ymFrom, ymTo, inclusive=true){
    if(!ymFrom) return 0;
    const [fy,fm] = ymFrom.split('-').map(n=>parseInt(n,10));
    let ty, tm;
    if(!ymTo){
      return 0;
    } else {
      [ty, tm] = ymTo.split('-').map(n=>parseInt(n,10));
    }
    if(isNaN(fy)||isNaN(fm)||isNaN(ty)||isNaN(tm)) return 0;
    let diff = (ty - fy) * 12 + (tm - fm);
    if(inclusive) diff += 1;
    return Math.max(0, diff);
  }

  // Build <option> list and normalize saved value (code or name) to code
  function countryOptions(selected) {
    const codeByName = Object.fromEntries(
      Object.entries(COUNTRIES).map(([code, name]) => [name.toLowerCase(), code])
    );
    let selCode = '';
    if (selected) {
      const s = String(selected).trim();
      if (s.length === 2 && COUNTRIES[s.toUpperCase()]) selCode = s.toUpperCase();
      else selCode = codeByName[s.toLowerCase()] || '';
    }
    const pairs = Object.entries(COUNTRIES).sort((a, b) => a[1].localeCompare(b[1]));
    let html = '<option value="">Select country</option>';
    for (const [code, name] of pairs) {
      html += `<option value="${code}" ${selCode === code ? 'selected' : ''}>${name} (${code})</option>`;
    }
    return html;
  }

  function nowYM(){
    const d = new Date();
    return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`;
  }

  function recomputeTotals(){
    let total = 0;
    rows.forEach(r=>{
      const end = r.present ? nowYM() : (r.to || null);
      r.months = monthsBetween(r.from, end);
      total += (r.months||0);
    });
    if(totalEl){
      totalEl.value = total;
    }
    // update months fields
    [...expList.querySelectorAll('[data-idx]')].forEach(card=>{
      const i = parseInt(card.dataset.idx,10);
      const m = rows[i]?.months ?? 0;
      const mInput = card.querySelector('input[name^="work_entries"][name$="[months]"]');
      if(mInput) mInput.value = m;
    });
  }

  function render(){
    expList.innerHTML = '';
    rows.forEach((r, idx)=>{
      const card = document.createElement('div');
      card.dataset.idx = idx;
      card.className = "rounded-xl border border-slate-200 bg-white p-4";

      const countryField = `
        <div>
          <label class="block text-sm text-slate-600">Country</label>
          <select name="work_entries[${idx}][country]" data-country
                  class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2">
            ${countryOptions(r.country)}
          </select>
        </div>`;

      card.innerHTML = `
        <div class="flex items-center justify-between mb-3">
          <div class="text-sm font-semibold text-slate-900">Experience #${idx+1}</div>
          <button type="button" class="text-rose-600 hover:bg-rose-50 border border-rose-200 rounded-lg px-3 py-1"
                  data-remove>✕ Remove</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
          <div class="md:col-span-2">
            <label class="block text-sm text-slate-600">Company / Role</label>
            <input type="text" name="work_entries[${idx}][employer]" value="${r.employer ?? ''}"
                   class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" placeholder="Company">
            <input type="text" name="work_entries[${idx}][designation]" value="${r.designation ?? ''}"
                   class="mt-2 w-full rounded-xl border border-slate-200 px-3 py-2" placeholder="Role / Designation">
          </div>

          <div>
            <label class="block text-sm text-slate-600">Type</label>
            <select name="work_entries[${idx}][type]"
                    class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" data-type>
              <option value="national" ${r.type==='national'?'selected':''}>National</option>
              <option value="international" ${r.type==='international'?'selected':''}>International</option>
            </select>
          </div>

          <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
            ${r.type==='international' ? countryField : `<div data-country-holder></div>`}

            <div>
              <label class="block text-sm text-slate-600">From</label>
              <input type="month" name="work_entries[${idx}][from]" value="${r.from ?? ''}"
                     class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" data-from>
            </div>

            <div>
              <label class="block text-sm text-slate-600">To</label>
              <input type="month" name="work_entries[${idx}][to]" value="${r.to ?? ''}"
                     class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" data-to ${r.present?'disabled':''}>
            </div>

            <label class="inline-flex items-center gap-2 mb-1">
              <input type="checkbox" ${r.present?'checked':''} data-present
                     class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
              <span class="text-sm text-slate-700">Till Present</span>
            </label>

            <div>
              <label class="block text-sm text-slate-600">Months</label>
              <input type="number" name="work_entries[${idx}][months]" value="${r.months ?? 0}"
                     class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" readonly>
            </div>
          </div>

          <div class="md:col-span-3">
            <label class="block text-sm text-slate-600">Notes (optional)</label>
            <input type="text" name="work_entries[${idx}][notes]" value="${r.notes ?? ''}"
                   class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2" placeholder="Anything relevant">
          </div>
        </div>
      `;

      // Hook events
      const selCountry = card.querySelector('select[data-country]');
      if (selCountry) {
        selCountry.addEventListener('change', (e)=> {
          rows[idx].country = e.target.value; // store as country CODE
        });
      }

      card.querySelector('[data-remove]').addEventListener('click', ()=>{
        rows.splice(idx,1);
        if(rows.length===0){
          rows.push({type:'national',designation:'',employer:'',country:null,from:null,to:null,months:0,notes:null,present:false});
        }
        render(); recomputeTotals();
      });

      card.querySelector('[data-type]').addEventListener('change', (e)=>{
        rows[idx].type = e.target.value;
        render(); // re-render to show/hide country field
        recomputeTotals();
      });

      card.querySelector('[data-from]').addEventListener('change', (e)=>{
        rows[idx].from = e.target.value || null;
        recomputeTotals();
      });

      const toEl = card.querySelector('[data-to]');
      if(toEl){
        toEl.addEventListener('change', (e)=>{
          rows[idx].to = e.target.value || null;
          recomputeTotals();
        });
      }

      card.querySelector('[data-present]').addEventListener('change', (e)=>{
        rows[idx].present = !!e.target.checked;
        const to = card.querySelector('[data-to]');
        if(to){ to.disabled = rows[idx].present; }
        recomputeTotals();
      });

      expList.appendChild(card);
    });
  }

  addBtn.addEventListener('click', ()=>{
    rows.push({type:'national',designation:'',employer:'',country:null,from:null,to:null,months:0,notes:null,present:false});
    render();
  });

  render();
  recomputeTotals();

  totalEl?.addEventListener('input', ()=>{ /* allow manual tweak */ });
});
</script>

{{-- Sticky submit: robust fallback (no requestSubmit required) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('applyForm');
  const stickyBtn = document.getElementById('stickySubmit');
  if (!form || !stickyBtn) return;

  function submitViaHiddenButton() {
    let hidden = form.querySelector('#__hiddenSubmit');
    if (!hidden) {
      hidden = document.createElement('button');
      hidden.type = 'submit';
      hidden.id = '__hiddenSubmit';
      hidden.style.display = 'none';
      form.appendChild(hidden);
    }
    hidden.click();
  }

  stickyBtn.addEventListener('click', function (e) {
    e.preventDefault();
    if (typeof form.requestSubmit === 'function') {
      form.requestSubmit();
    } else {
      if (typeof form.reportValidity === 'function' && !form.reportValidity()) return;
      submitViaHiddenButton();
    }
  });
});
</script>
@endsection
