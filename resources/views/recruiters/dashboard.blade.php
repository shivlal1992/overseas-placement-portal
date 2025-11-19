@php
  $shortlistUrl = \Illuminate\Support\Facades\Route::has('recruiters.applications.shortlist')
      ? route('recruiters.applications.shortlist')
      : url('/recruiters/applications/shortlist');
      $shortlistedUrl = route('recruiters.applications.shortlisted');
@endphp



{{-- resources/views/recruiters/dashboard.blade.php --}}
@extends('layouts.role')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- Recruiter Profile Card --}}
<div class="bg-white rounded-2xl shadow-md p-6 mb-6 flex items-center justify-between">
    <div class="flex items-center gap-4">
        {{-- ✅ Show uploaded company profile image if available, else fallback --}}
        @if(!empty($recruiter->company_profile_file))
            <img src="{{ asset('storage/' . $recruiter->company_profile_file) }}" 
                 alt="Company" 
                 class="h-20 w-20 rounded-full object-cover border">
        @else
            <img src="{{ asset('images/company-avatar.png') }}" 
                 alt="Company" 
                 class="h-20 w-20 rounded-full object-cover border">
        @endif

        <div>
            {{-- ✅ Agency Name --}}
            <h2 class="text-2xl font-bold text-gray-800">
                {{ $recruiter->agency_name ?? 'Agency Name' }}
            </h2>

            {{-- ✅ Organization Type --}}
            <p class="text-sm text-gray-500">
                {{ $recruiter->organization_type ?? 'Organization Type' }}
            </p>

            <div class="mt-2 flex items-center gap-3">
    {{-- ✅ Example Verified Badge --}}
    <span class="inline-flex items-center bg-green-50 text-green-700 text-xs font-medium px-3 py-1 rounded-full">
        Verified Agent
    </span>

    {{-- ✅ Registration Number (safe check) --}}
    @if($recruiter?->registration_number)
        <span class="text-xs text-gray-500">
            License: {{ $recruiter->registration_number }}
        </span>
    @endif
</div>

{{-- ✅ Registered Office Address (safe check) --}}
@if($recruiter?->registered_office_address)
    <p class="text-xs text-gray-400 mt-2">
        {{ $recruiter->registered_office_address }}
    </p>
@endif
        </div>
    </div>

    <div class="flex items-center gap-3">

    <a href="{{ route('recruiters.shortlisted.index') }}"
   class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-white text-blue-700 border border-blue-700 hover:bg-blue-50">
  Shortlisted Candidates
</a>
        <a href="{{ route('jobs.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" 
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" 
                      stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Post Job
        </a>
        <a href="{{ route('recruiters.profile.edit') }}" 
   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">
    Edit Profile
</a>
    </div>
</div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Candidates --}}
        <div class="bg-white rounded-xl shadow-sm p-4 flex items-center gap-4">
            <div class="h-12 w-12 rounded-full bg-blue-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.761 0 5.293.786 7.879 2.104M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
           <div class="p-4 bg-white rounded shadow text-center">
    <div class="text-2xl font-bold">{{ $totalCandidates }}</div>
    <div class="text-sm text-gray-600">Total Candidates</div>
</div>
        </div>

        {{-- Active Jobs --}}
        <div class="bg-white rounded-xl shadow-sm p-4 flex items-center gap-4">
            <div class="h-12 w-12 rounded-full bg-green-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11V7m0 0V6m0 1h6a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2V9a2 2 0 012-2h6z" />
                </svg>
            </div>
           <div class="p-4 bg-white rounded shadow text-center">
    <div class="text-2xl font-bold">{{ $activeJobsCount }}</div>
    <div class="text-sm text-gray-600">Active Jobs</div>
</div>
        </div>

        {{-- Successful Placements --}}
        <div class="bg-white rounded-xl shadow-sm p-4 flex items-center gap-4">
  <div class="h-12 w-12 rounded-full bg-orange-50 flex items-center justify-center">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l6 6m0 0l6-6M9 13l6 6" />
    </svg>
  </div>
  <div class="p-4 bg-white rounded shadow text-center">
    <div class="text-2xl font-bold">{{ number_format($successfulPlacements ?? 0) }}</div>
    <div class="text-sm text-gray-600">Successful Placements</div>
  </div>
</div>

        {{-- Rating Score --}}
        <div class="bg-white rounded-xl shadow-sm p-4 flex items-center gap-4">
            <div class="h-12 w-12 rounded-full bg-yellow-50 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.373 2.45a1 1 0 00-.364 1.118l1.286 3.957c.3.921-.755 1.688-1.54 1.118l-3.373-2.45a1 1 0 00-1.176 0l-3.373 2.45c-.785.57-1.84-.197-1.54-1.118l1.286-3.957a1 1 0 00-.364-1.118L2.06 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.289-3.957z" />
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-2xl font-bold text-gray-800">4.8</p>
                <p class="text-sm text-gray-500">Rating Score</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
       {{-- Main column (search + results) --}}
<div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">
    {{-- AI Search header --}}
    <div class="flex items-center gap-3 mb-4">
        <div class="h-10 w-10 flex items-center justify-center bg-blue-50 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1016.65 16.65z" />
            </svg>
        </div>
        <div>
            <h3 class="text-lg font-semibold text-gray-800">AI-Powered Candidate Search</h3>
            <p class="text-sm text-gray-500">Find top matched candidates using skills, experience and preferences</p>
        </div>
    </div>

    {{-- Search form --}}
    <form
      id="aiSearchForm"
  class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end mb-4"
  data-url="{{ url('recruiters/ai-candidates/json') }}"
  method="GET"
    >
        <div class="relative">
            <label class="text-xs text-gray-500 ml-2">Job Title/Skills</label>
            <input id="skillsQuery" name="q" type="text" placeholder="e.g. Carpenter, Driver"
                   class="mt-1 w-full rounded-full border px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-100" />
        </div>

        <div class="relative">
            <label class="text-xs text-gray-500 ml-2">Experience Level</label>
            <select id="expFilter" name="exp" class="mt-1 w-full rounded-full border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <option value="">Any Experience</option>
                <option value="0-1">0 - 1 year</option>
                <option value="2-4">2 - 4 years</option>
                <option value="5+">5+ years</option>
            </select>
        </div>
        
        <div class="relative">
  <label class="text-xs text-gray-500 ml-2">Gender</label>
  <select id="genderFilter" name="gender" class="mt-1 w-full rounded-full border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-100">
    <option value="">Any</option>
    <option value="male">Male</option>
    <option value="female">Female</option>
    <option value="other">Other</option>
  </select>
</div>

        <div class="relative">
            <label class="text-xs text-gray-500 ml-2">Preferred Country</label>
            <select id="countryFilter" name="country" class="mt-1 w-full rounded-full border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <option value="">Any Country</option>
@foreach(config('countries') as $code => $label)
  <option value="{{ $code }}">{{ $label }}</option>
@endforeach
            </select>
        </div>

        <div class="relative">
            <label class="text-xs text-gray-500 ml-2">Select Job</label>
            <select id="jobSelect" name="job_id" class="mt-1 w-full rounded-full border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @forelse($jobs as $job)
                    <option value="{{ $job->id }}">{{ $job->job_title }} @if($job->company_name) — {{ $job->company_name }} @endif</option>
                @empty
                    <option value="">No jobs yet — create one first</option>
                @endforelse
            </select>
        </div>

        <div class="md:col-span-3">
            <button id="searchBtn" type="submit" class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2 rounded-full hover:bg-blue-700">
                Search Candidates
            </button>
            <button
  type="button"
  id="shortlistAllBtn"
  class="inline-flex items-center gap-2 border border-purple-700 text-purple-700 hover:bg-purple-50 px-4 py-2 rounded-full ml-3">
  Shortlist All
</button>
        </div>
    </form>

    {{-- Matching Candidates --}}
    <div class="flex items-center justify-between mb-4">
        <h4 class="text-lg font-semibold">Matching Candidates</h4>
        <p class="text-sm text-gray-500"><span id="resultCount">0</span> results</p>
    </div>
    <div id="matchResults" class="space-y-4">
        <p class="text-gray-500 text-sm">Use the search above to find candidates.</p>
    </div>
</div>

{{-- Inline JS to fetch & render results --}}
<script>
  // at top
  function getCookie(name){ const m=document.cookie.match(new RegExp('(?:^|; )'+name.replace(/[-[\]{}()*+?.,\\^$|#\\s]/g,'\\$&')+'=([^;]*)')); return m?decodeURIComponent(m[1]):'' }
  const XSRF_COOKIE = getCookie('XSRF-TOKEN');

  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('aiSearchForm');
    const resultsBox = document.getElementById('matchResults');
    const countSpan = document.getElementById('resultCount');

    // We'll stash the chosen job id here so the Contact button can include it
    window.currentJobId = '';

    // CSRF token (added in <head> as <meta name="csrf-token" ...>)
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    window.CSRF_TOKEN = CSRF_TOKEN; // ← make available globally

    // Shortlist endpoints
    const SHORTLIST_URL   = @json(route('recruiters.applications.shortlist'));
    const SHORTLISTED_URL = @json($shortlistedUrl);
    window.SHORTLIST_URL = SHORTLIST_URL; // ← make available globally

    // --- Persist/restore last AI search ---
function restoreAiResults() {
  try {
    const params = JSON.parse(sessionStorage.getItem('aiParams') || '{}');
    const rows   = JSON.parse(sessionStorage.getItem('aiResults') || '[]');

    if (!rows.length) return;

    // Refill form fields if present
    const skills = document.getElementById('skillsQuery');
    const exp    = document.getElementById('expFilter');
    const gender = document.getElementById('genderFilter');
    const country= document.getElementById('countryFilter');
    const jobSel = document.getElementById('jobSelect');

    if (skills && 'q' in params) skills.value = params.q || '';
    if (exp && 'exp' in params) exp.value = params.exp || '';
    if (gender && 'gender' in params) gender.value = params.gender || '';
    if (country && 'country' in params) country.value = params.country || '';
    if (jobSel && 'job_id' in params)  jobSel.value = params.job_id || '';

    window.currentJobId = params.job_id || '';
    const box  = document.getElementById('matchResults');
    const cnt  = document.getElementById('resultCount');

    if (box) box.innerHTML = rows.map(renderCandidateCard).join('');
    if (cnt) cnt.textContent = String(rows.length);
  } catch (_) { /* ignore */ }
}

// Run on normal load…
restoreAiResults();
// …and also when coming back from bfcache (Back/Forward)
window.addEventListener('pageshow', (e) => {
  if (e.persisted) restoreAiResults();
});

    const escapeHtml = (s) => (s ?? '').toString()
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');

    function renderCandidateCard(r) {
      const id = r.cand_id ?? r.id ?? '';
      const name = r.name ?? (id ? `Candidate #${id}` : 'Candidate');
      const email = r.email ?? '';

      const expVal = r.experience_years ?? r.experience ?? '';
      const expTxt = expVal !== '' ? `${expVal} ${Number(expVal) === 1 ? 'year' : 'years'} experience` : '';

      const loc = r.location ?? [r.city, r.state, r.country].filter(Boolean).join(', ');

      const skills = Array.isArray(r.skills) ? r.skills
                   : (r.skills ? r.skills.split(',').map(s=>s.trim()).filter(Boolean) : []);

      const langs = Array.isArray(r.languages) ? r.languages : (r.languages ? [r.languages] : []);
      const prefs = Array.isArray(r.preferred_countries) ? r.preferred_countries
                   : (r.preferred_country ? [r.preferred_country] : []);

      // match percent (supports number 0-100, 0-1, or "97%")
      let pct = r.match_percent ?? r._candidate_side_match ?? r.match ?? r.score;
if (typeof pct === 'string' && pct.endsWith('%')) pct = pct.slice(0, -1);
if (typeof pct === 'number' && pct > 0 && pct <= 1) pct = Math.round(pct * 100);
if (pct !== undefined && pct !== null && !Number.isNaN(Number(pct))) pct = Math.round(Number(pct));
else pct = null;
      const avatar = r.avatarUrl || r.avatar_url || "{{ asset('images/avatar.png') }}";

      // Build contact URL to the compose page (includes selected job)
      const contactUrl =
        `{{ route('recruiters.messages.create') }}?to=${encodeURIComponent(id)}${window.currentJobId ? `&job_id=${encodeURIComponent(window.currentJobId)}` : ''}`;

      // View Profile URL
      const viewUrl = id ? "{{ route('candidates.show', ':id') }}".replace(':id', id) : '#';

      // ——— shortlist control (switches to a filled/disabled pill when already shortlisted) ———
      const shortlisted = !!r._shortlisted;
      const shortlistControl = shortlisted
        ? `
            <span
              class="inline-flex items-center gap-2 bg-purple-600 text-white px-4 py-2 rounded-full border border-purple-600 cursor-default select-none"
              title="Already shortlisted"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Shortlisted
            </span>
          `
        : `
            <button
              type="button"
              class="js-shortlist inline-flex items-center gap-2 border border-purple-700 text-purple-700 hover:bg-purple-50 px-4 py-2 rounded-full"
              data-user-id="${escapeHtml(id)}"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              Shortlist
            </button>
          `;

      // choose badge color by score (inline style so purge doesn't kill it)
const badgeStyle =
  pct === null ? '' :
  (pct >= 80 ? 'background-color:#16a34a;color:#fff' :
   pct >= 60 ? 'background-color:#f97316;color:#fff' :
   pct >= 30 ? 'background-color:#eab308;color:#111827' :
               'background-color:#dc2626;color:#fff');

      return `
        <div class="rounded-2xl border border-gray-200 p-5 hover:shadow-sm transition">
          <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-4">
              <img src="${escapeHtml(avatar)}" alt="${escapeHtml(name)}"
                   class="w-14 h-14 rounded-full object-cover ring-1 ring-gray-200" />
              <div>
                <div class="flex items-center gap-2">
                  <h5 class="font-semibold text-gray-900">${escapeHtml(name)}</h5>
                  ${pct !== null ? `
  <span class="inline-flex items-center text-xs px-2 py-1 rounded-full" style="${badgeStyle}">
    ${pct}% Match
  </span>` : ``}
                </div>

                ${expTxt ? `<p class="text-sm text-gray-600 mt-1">${escapeHtml(expTxt)}</p>` : ``}

                ${loc ? `
                  <p class="text-sm text-gray-500 flex items-center gap-1 mt-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a3 3 0 100-6 3 3 0 000 6z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z" />
                    </svg>
                    ${escapeHtml(loc)}
                  </p>` : ``}

                ${skills.length ? `
                  <div class="flex flex-wrap gap-2 mt-3">
                    ${skills.slice(0, 8).map(s => `
                      <span class="inline-block text-xs bg-gray-900 text-white px-2.5 py-1 rounded-full">
                        ${escapeHtml(s)}
                      </span>`).join('')}
                  </div>` : ``}

                ${langs.length ? `
                  <p class="text-sm text-gray-500 mt-3">
                    <span class="mr-1">☆</span> ${langs.map(escapeHtml).join(', ')}
                  </p>` : ``}

                ${prefs.length ? `
                  <p class="text-sm text-gray-500 mt-1">
                    <span class="mr-1">◎</span> Preferred: ${prefs.map(escapeHtml).join(', ')}
                  </p>` : ``}
              </div>
            </div>

            <div class="flex flex-col items-end gap-3 shrink-0">
              <a href="${viewUrl}"
                 class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                View Profile
              </a>

              <a href="${contactUrl}"
                 data-contact="${contactUrl}"
                 class="js-contact-link inline-flex items-center gap-2 border border-green-700 text-green-700 hover:bg-green-50 px-4 py-2 rounded-full">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                Contact
              </a>

              ${shortlistControl}
            </div>
          </div>
        </div>
      `;
    }

    // Delegate clicks — CONTACT
    resultsBox.addEventListener('click', (e) => {
      const a = e.target.closest('a.js-contact-link');
      if (!a) return;
      e.preventDefault();
      e.stopPropagation();
      const url = a.getAttribute('data-contact') || a.href;
      if (url && url !== '#') window.location.href = url;
    });

    // Delegate clicks — SHORTLIST
    resultsBox.addEventListener('click', async (e) => {
      const btn = e.target.closest('button.js-shortlist');
      if (!btn) return;
      e.preventDefault();

      const userId = btn.getAttribute('data-user-id');
      const jobId = window.currentJobId || (document.getElementById('jobSelect')?.value || '');

      if (!jobId || !userId) {
        alert('Please select a job first.');
        return;
      }

      // optimistic UI
      const origText = btn.textContent;
      btn.disabled = true;
      btn.textContent = 'Shortlisting…';

      try {
        const res = await fetch(SHORTLIST_URL, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'X-XSRF-TOKEN': XSRF_COOKIE
          },
          body: JSON.stringify({ job_id: jobId, user_id: userId })
        });
        const data = await res.json().catch(() => ({}));

        if (!res.ok || data.ok === false) {
          throw new Error(data.error || 'Failed');
        }

        // success UI → turn into the filled/disabled pill
        btn.replaceWith((() => {
          const wrap = document.createElement('span');
          wrap.className = 'inline-flex items-center gap-2 bg-purple-600 text-white px-4 py-2 rounded-full border border-purple-600 cursor-default select-none';
          wrap.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Shortlisted
          `;
          return wrap;
        })());

        // update a shortlisted counter if you have one on the page
        const sc = document.getElementById('shortlistedCount');
        if (sc) {
          const n = parseInt(sc.textContent || '0', 10);
          sc.textContent = String(n + 1);
        }

      } catch (err) {
        console.error(err);
        alert('Could not shortlist candidate. Please try again.');
        btn.disabled = false;
        btn.textContent = origText;
      }
    });

    // --- Shortlist All (bulk) ---
    document.getElementById('shortlistAllBtn')?.addEventListener('click', async () => {
      const jobId = window.currentJobId || (document.getElementById('jobSelect')?.value || '');
      if (!jobId) {
        alert('Please select a job first.');
        return;
      }

      // all not-yet-shortlisted buttons
      const btns = Array.from(document.querySelectorAll('#matchResults button.js-shortlist[data-user-id]'))
        .filter(b => b.textContent.trim().toLowerCase() !== 'shortlisted');

      if (!btns.length) {
        alert('Everyone shown is already shortlisted.');
        return;
      }

      if (!confirm(`Shortlist all ${btns.length} candidates for this job?`)) return;

      const bulkBtn = document.getElementById('shortlistAllBtn');
      const bulkOld = bulkBtn.textContent;
      bulkBtn.disabled = true;
      bulkBtn.textContent = 'Shortlisting…';

      const originals = new Map();
      btns.forEach(b => {
        originals.set(b, b.textContent);
        b.disabled = true;
        b.textContent = 'Shortlisting…';
      });

      const results = await Promise.allSettled(
        btns.map(b => {
          const userId = b.getAttribute('data-user-id');
          return fetch(SHORTLIST_URL, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': CSRF_TOKEN,
              'X-XSRF-TOKEN': XSRF_COOKIE
            },
            body: JSON.stringify({ job_id: jobId, user_id: userId })
          }).then(r => r.json().then(j => ({ ok: r.ok && j?.ok !== false })))
            .catch(() => ({ ok: false }));
        })
      );

      let okCount = 0;
      results.forEach((res, i) => {
        const b = btns[i];
        if (res.status === 'fulfilled' && res.value.ok) {
          okCount++;
          // turn into pill
          const pill = document.createElement('span');
          pill.className = 'inline-flex items-center gap-2 bg-purple-600 text-white px-4 py-2 rounded-full border border-purple-600 cursor-default select-none';
          pill.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Shortlisted
          `;
          b.replaceWith(pill);
        } else {
          b.disabled = false;
          b.textContent = originals.get(b) || 'Shortlist';
        }
      });

      const sc = document.getElementById('shortlistedCount');
      if (sc && okCount > 0) {
        const n = parseInt(sc.textContent || '0', 10);
        sc.textContent = String(n + okCount);
      }

      bulkBtn.disabled = false;
      bulkBtn.textContent = bulkOld;

      if (okCount === 0) {
        alert('Shortlisting failed. Please try again.');
      } else if (okCount < btns.length) {
        alert(`Shortlisted ${okCount} of ${btns.length}. Some may have failed.`);
      }
    });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      // Capture selected job id (supports #jobSelect or a select[name="job_id"])
      const jobSelect = document.getElementById('jobSelect') || form.querySelector('[name="job_id"]');
      window.currentJobId = jobSelect ? jobSelect.value : '';

      const url =form.dataset.url;
      const params = new URLSearchParams(new FormData(form));

      resultsBox.innerHTML = `
        <div class="p-4 border rounded-lg">
          <span class="text-sm text-gray-500">Searching…</span>
        </div>`;
      countSpan.textContent = '0';

      try {
        // 1) fetch candidates
        const res = await fetch(`${url}?${params.toString()}`, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error('Network error');
        const data = await res.json();
        const rows = Array.isArray(data.results) ? data.results : [];
        countSpan.textContent = String(rows.length);

        if (!rows.length) {
          resultsBox.innerHTML = `
            <div class="p-4 border rounded-lg">
              <span class="text-sm text-gray-500">No candidates found for the given filters.</span>
            </div>`;
          return;
        }

        // 2) fetch already-shortlisted user_ids for this job and mark rows
        let shortlistedSet = new Set();
        if (window.currentJobId) {
          try {
            const slRes = await fetch(`${SHORTLISTED_URL}?job_id=${encodeURIComponent(window.currentJobId)}`, { headers: { 'Accept': 'application/json' }});
            if (slRes.ok) {
              const slData = await slRes.json();
              shortlistedSet = new Set((slData.user_ids || []).map(String));
            }
          } catch (_) { /* non-fatal */ }
        }
        rows.forEach(r => {
          const cid = String(r.cand_id ?? r.id ?? '');
          r._shortlisted = shortlistedSet.has(cid);
        });
  
        // Persist for Back navigation
const savedParams = {
  q: form.querySelector('[name="q"]')?.value || '',
  exp: form.querySelector('[name="exp"]')?.value || '',
  gender: form.querySelector('[name="gender"]')?.value || '',
  country: form.querySelector('[name="country"]')?.value || '',
  job_id: window.currentJobId || (document.getElementById('jobSelect')?.value || '')
};
sessionStorage.setItem('aiParams', JSON.stringify(savedParams));
sessionStorage.setItem('aiResults', JSON.stringify(rows));

        // 3) render
        resultsBox.innerHTML = rows.map(renderCandidateCard).join('');

      } catch (err) {
        console.error(err);
        resultsBox.innerHTML = `
          <div class="p-4 border rounded-lg bg-red-50 text-red-700 text-sm">
            Error loading candidates. Please try again.
          </div>`;
      }
    });
  });
</script>

        {{-- Right Sidebar --}}
<aside class="space-y-4">

    {{-- Active Job Postings --}}
    <div class="bg-white rounded-xl p-4 shadow-sm">
        <h4 class="text-lg font-semibold mb-3">Active Job Postings</h4>

        @forelse($jobs as $job)
            <div class="mb-3 rounded-lg border border-gray-100 p-3">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="font-semibold">{{ $job->job_title }}</p>
                        <p class="text-sm text-gray-500">{{ $job->company_name }}</p>

                        <a href="{{ route('recruiters.jobs.applicants', $job->id) }}"
                           class="text-sm text-gray-400 hover:text-blue-600 mt-1 inline-block">
                            {{ $job->applications_count }}
                            {{ \Illuminate\Support\Str::plural('application', $job->applications_count) }}
                        </a>
                    </div>

                    @if($job->status === 'active')
                        <span class="inline-flex items-center text-xs bg-green-600 text-white px-2 py-1 rounded">Active</span>
                    @elseif($job->status === 'review')
                        <span class="inline-flex items-center text-xs bg-yellow-400 text-white px-2 py-1 rounded">Review</span>
                    @else
                        <span class="inline-flex items-center text-xs bg-gray-400 text-white px-2 py-1 rounded">
                            {{ ucfirst($job->status) }}
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-500">No jobs found.</p>
        @endforelse

        <a href="{{ route('jobs.list') }}" class="text-blue-600 text-sm">View All Jobs</a>
    </div>

    {{-- Quick Tools --}}
    <div class="bg-white rounded-xl p-4 shadow-sm">
        <h4 class="text-lg font-semibold mb-3">Quick Tools</h4>

        <div class="space-y-3">
            {{-- Post New Job --}}
            <a href="{{ route('jobs.create') }}"
               class="flex items-center justify-between w-full rounded-xl border border-gray-200 px-4 py-3 hover:bg-gray-50">
                <span class="flex items-center gap-3">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </span>
                    <span class="font-medium">Post New Job</span>
                </span>
                <span class="text-gray-400">&rsaquo;</span>
            </a>
          

            {{-- Export Candidates --}}
          <a href="{{ route('recruiter.export.candidates') }}"
   class="flex items-center justify-between w-full rounded-xl border border-gray-200 px-4 py-3 hover:bg-gray-50">
    <span class="flex items-center gap-3">
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
            </svg>
        </span>
        <span class="font-medium">Export Candidates</span>
    </span>
    <span class="text-gray-400">&rsaquo;</span>
</a>

            {{-- Schedule Interview --}}
            <a href="{{ route('recruiters.interviews.create') }}"
   class="flex items-center justify-between w-full rounded-xl border border-gray-200 px-4 py-3 hover:bg-gray-50">
    <span class="flex items-center gap-3">
        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-orange-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 7V3m8 4V3M4 11h16M5 21h14a2 2 0 002-2V7a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </span>
        <span class="font-medium">Schedule Interview</span>
    </span>
    <span class="text-gray-400">&rsaquo;</span>
</a>

            {{-- View Reports --}}
            <a href="{{ route('jobs.reports') }}"
               class="flex items-center justify-between w-full rounded-xl border border-gray-200 px-4 py-3 hover:bg-gray-50">
                <span class="flex items-center gap-3">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-50">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 3v18M5 13v8m12-14v14m6-6H1"/>
                        </svg>
                    </span>
                    <span class="font-medium">View Reports</span>
                </span>
                <span class="text-gray-400">&rsaquo;</span>
            </a>
        </div>
    </div>

</aside>
</div>
    {{-- Footer --}}
    <div class="mt-10">@include('layouts.footer')</div>
</div>

{{-- Script for dynamic matcher (synced with inline script) --}}
<script>
(function () {
  const form = document.getElementById('aiSearchForm');
  const jobSel = document.getElementById('jobSelect'); // or <select name="job_id">
  if (!form) return;

  // Helper: run the same fetch/render that inline script handles
  function triggerSearch() {
    form.dispatchEvent(new Event('submit', { cancelable: true }));
  }

  // Keep current job id in sync for Contact links
  if (jobSel) {
    window.currentJobId = jobSel.value || '';
    jobSel.addEventListener('change', () => {
      window.currentJobId = jobSel.value || '';
      triggerSearch();
    });
  }

  // Auto-search when other filters change (e.g. keyword, experience, country)
  const filterEls = form.querySelectorAll('input[name="q"], select[name="exp"], select[name="country"]');
  let debounceTimer = null;
  filterEls.forEach(el => {
    ['input', 'change'].forEach(evt => {
      el.addEventListener(evt, () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(triggerSearch, 400); // debounce
      });
    });
  });

  // Run an initial search if job already selected on load
  if (jobSel && jobSel.value) {
    setTimeout(triggerSearch, 0);
  }
})();
</script>
@endsection
