@extends('layouts.app')

@section('content')
<div class="container mx-auto space-y-6">

  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold">Shortlisted Candidates</h1>

    <div class="flex items-center gap-3">
      <a href="{{ route('recruiters.hired.index') }}"
         class="px-4 py-2 rounded border border-gray-300 hover:bg-gray-50">
        Hired Candidates
      </a>
      <a href="{{ route('recruiters.dashboard') }}" class="text-blue-600 hover:underline">
        ← Back to Dashboard
      </a>
    </div>
  </div>

  {{-- Filters --}}
  <form method="GET" class="grid md:grid-cols-4 gap-3 p-4 rounded-lg border border-gray-200 bg-white">
    <div>
      <label class="block text-sm text-gray-600 mb-1">Job</label>
      <select id="jobSelect" name="job_id" class="w-full border rounded px-3 py-2">
        <option value="">All jobs</option>
<div class="text-xs text-muted">debug: count={{ $apps ? $apps->count() : 'null' }}</div>
        @foreach($jobs as $j)
          <option value="{{ $j->id }}" @selected((int)$jobId === $j->id)>
            {{ $j->job_title }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="block text-sm text-gray-600 mb-1">Min Experience (yrs)</label>
      <input type="number" min="0" name="min_exp" value="{{ old('min_exp', $minExp) }}" class="w-full border rounded px-3 py-2">
    </div>

    <div>
      <label class="block text-sm text-gray-600 mb-1">Max Experience (yrs)</label>
      <input type="number" min="0" name="max_exp" value="{{ old('max_exp', $maxExp) }}" class="w-full border rounded px-3 py-2">
    </div>

    <div class="flex items-end gap-2">
      <button class="px-4 py-2 rounded bg-green-600 text-white hover:bg-green-700">Apply</button>
      <a href="{{ route('recruiters.shortlisted.index') }}" class="px-4 py-2 rounded border">Reset</a>
    </div>
  </form>

  {{-- Results --}}
  <div class="rounded-2xl border border-gray-200 bg-white p-4">
    <div class="flex items-center justify-between mb-4">
      <div class="text-sm text-gray-600">
        Showing <span id="resultCount">{{ $apps->total() }}</span> result{{ $apps->total() === 1 ? '' : 's' }}
      </div>
    </div>

    <div id="shortlistedResults" class="space-y-4">
      {{-- JS will render the cards here --}}
    </div>

    <div class="mt-4">
      {{ $apps->appends(request()->query())->links() }}
    </div>
  </div>

</div>
@endsection

@php
  // Prepare "rows" array for the renderer
  $rows = $apps->map(function ($a) {
      $u = $a->user;

      // name
      $name = trim(implode(' ', array_filter([$u->first_name ?? null, $u->middle_name ?? null, $u->last_name ?? null])));
      if ($name === '') { $name = $u->name ?? 'Candidate'; }

      // experience_years (months -> years if needed)
      $expYears = null;
      if (is_numeric($u->total_work_experience ?? null)) {
          $expYears = round(((int)$u->total_work_experience) / 12, 1);
          if (abs($expYears - round($expYears)) < 0.01) $expYears = (int)round($expYears);
      }

      // location
      $city    = $u->city    ?? $u->tehsil   ?? null;
      $state   = $u->state   ?? $u->district ?? null;
      $country = $u->country ?? null;
      $location = implode(', ', array_filter([$city, $state, $country]));

      // skills & languages
      $skills    = $u->additional_skills ?? '';
      $languages = $u->languages_known   ?? '';

      // avatar
      $avatarUrl = null;
      if (!empty($u->profile_image)) {
          $avatarUrl = preg_match('#^https?://#i', $u->profile_image)
              ? $u->profile_image
              : asset('storage/'.$u->profile_image);
      }

      return [
          'id'               => (string)$u->id,
          'app_id'           => (int)$a->id,     // <-- needed for Hire/Reject
          'name'             => $name,
          'email'            => $u->email,
          'experience_years' => $expYears,
          'skills'           => $skills,
          'languages'        => $languages,
          'city'             => $city,
          'state'            => $state,
          'country'          => $country,
          'location'         => $location ?: null,
          'avatarUrl'        => $avatarUrl,
          '_shortlisted'     => true,
      ];
  })->values();
@endphp

@push('scripts')
<script>
  // CSRF / helpers
  function getCookie(name){ const m=document.cookie.match(new RegExp('(?:^|; )'+name.replace(/[-[\]{}()*+?.,\\^$|#\\s]/g,'\\$&')+'=([^;]*)')); return m?decodeURIComponent(m[1]):'' }
  const CSRF_TOKEN  = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const XSRF_COOKIE = getCookie('XSRF-TOKEN');

  // expose job id (used in "Contact" button URL)
  window.currentJobId = document.getElementById('jobSelect')?.value || '';

  const escapeHtml = (s) => (s ?? '').toString()
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');

  // route templates for Hire/Reject
  const HIRE_URL_TPL   = @json(route('recruiters.applications.hire',   ':id'));
  const REJECT_URL_TPL = @json(route('recruiters.applications.reject', ':id'));

  function renderCandidateCard(r) {
    const id    = r.cand_id ?? r.id ?? '';
    const appId = r.app_id ?? '';
    const name  = r.name ?? (id ? `Candidate #${id}` : 'Candidate');

    const expVal = r.experience_years ?? r.experience ?? '';
    const expTxt = expVal !== '' ? `${expVal} ${Number(expVal) === 1 ? 'year' : 'years'} experience` : '';

    const loc = r.location ?? [r.city, r.state, r.country].filter(Boolean).join(', ');

    const skills = Array.isArray(r.skills) ? r.skills
                : (r.skills ? r.skills.split(',').map(s=>s.trim()).filter(Boolean) : []);

    const langs = Array.isArray(r.languages) ? r.languages : (r.languages ? [r.languages] : []);

    const avatar = r.avatarUrl || r.avatar_url || @json(asset('images/avatar.png'));

    const contactUrl =
      @json(route('recruiters.messages.create'))
      + `?to=${encodeURIComponent(id)}${window.currentJobId ? `&job_id=${encodeURIComponent(window.currentJobId)}` : ''}`;

    const viewUrl = id ? @json(route('candidates.show', ':id')).replace(':id', id) : '#';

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

    // Actions dropdown (Hire / Reject). Uses POST forms with CSRF.
    const actions = appId ? `
      <details class="mt-1">
        <summary class="inline-flex items-center gap-2 border border-gray-300 hover:bg-gray-50 px-3 py-1.5 rounded-full cursor-pointer text-sm">
          Actions ▾
        </summary>
        <div class="mt-2 space-y-1">
          <form method="POST" action="${HIRE_URL_TPL.replace(':id', appId)}">
            <input type="hidden" name="_token" value="${escapeHtml(CSRF_TOKEN)}">
            <button class="w-full text-left px-3 py-1.5 rounded hover:bg-green-50 text-green-700 text-sm">
              Mark as Hired
            </button>
          </form>
          <form method="POST" action="${REJECT_URL_TPL.replace(':id', appId)}">
            <input type="hidden" name="_token" value="${escapeHtml(CSRF_TOKEN)}">
            <button class="w-full text-left px-3 py-1.5 rounded hover:bg-red-50 text-red-600 text-sm">
              Mark as Rejected
            </button>
          </form>
        </div>
      </details>
    ` : '';

    return `
      <div class="rounded-2xl border border-gray-200 p-5 hover:shadow-sm transition">
        <div class="flex items-start justify-between gap-4">
          <div class="flex items-start gap-4">
            <img src="${escapeHtml(avatar)}" alt="${escapeHtml(name)}"
                 class="w-14 h-14 rounded-full object-cover ring-1 ring-gray-200" />
            <div>
              <div class="flex items-center gap-2">
                <h5 class="font-semibold text-gray-900">${escapeHtml(name)}</h5>
              </div>

              ${expTxt ? `<p class="text-sm text-gray-600 mt-1">${escapeHtml(expTxt)}</p>` : ``}

              ${loc ? `
                <p class="text-sm text-gray-500 flex items-center gap-1 mt-1">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 11a3 3 0 100-6 3 3 0 000 6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 22s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z" />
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
            </div>
          </div>

          <div class="flex flex-col items-end gap-3 shrink-0">
            <a href="${viewUrl}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              View Profile
            </a>

            <a href="${contactUrl}"
               data-contact="${contactUrl}"
               class="js-contact-link inline-flex items-center gap-2 border border-green-700 text-green-700 hover:bg-green-50 px-4 py-2 rounded-full">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              Contact
            </a>

            ${shortlistControl}
            ${actions}
          </div>
        </div>
      </div>
    `;
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('jobSelect')?.addEventListener('change', (e) => {
      window.currentJobId = e.target.value || '';
    });

    const rows = @json($rows);
    const box  = document.getElementById('shortlistedResults');
    if (!rows.length) {
      box.innerHTML = `
        <div class="p-4 border rounded-lg">
          <span class="text-sm text-gray-500">No shortlisted candidates found for the selected filters.</span>
        </div>`;
    } else {
      box.innerHTML = rows.map(renderCandidateCard).join('');
      document.getElementById('resultCount').textContent = String(rows.length);
    }

    // Contact link delegation
    box.addEventListener('click', (e) => {
      const a = e.target.closest('a.js-contact-link');
      if (!a) return;
      e.preventDefault();
      e.stopPropagation();
      const url = a.getAttribute('data-contact') || a.href;
      if (url && url !== '#') window.location.href = url;
    });
  });
</script>
@endpush
