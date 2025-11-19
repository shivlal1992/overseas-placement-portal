@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6">
  <div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-slate-900">All Job Recommendations</h1>
    <a href="{{ url('/candidates') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Back to Dashboard</a>
  </div>

  {{-- Filters (UI only; JS below applies them in-place) --}}
  <form id="recFiltersForm" class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-5" action="#" method="GET">
    {{-- Role --}}
    <input
      id="recRole"
      name="role"
      type="text"
      value=""
      placeholder="Filter by role…"
      class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
      autocomplete="off"
    />

    {{-- Country (searchable with datalist) --}}
    <div class="w-full">
      <input
        id="recCountry"
        name="country"
        type="text"
        list="recCountryList"
        placeholder="Any Country"
        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
        autocomplete="off"
      />
      <datalist id="recCountryList">
        <option value="Any Country"></option>
        @foreach ($countries as $code => $name)
          <option value="{{ $name }} ({{ $code }})"></option>
          <option value="{{ $code }}"></option>
          <option value="{{ $name }}"></option>
        @endforeach
      </datalist>
    </div>

    {{-- Salary min --}}
    <input
      id="recMin"
      name="min"
      type="number"
      inputmode="numeric"
      placeholder="Min salary"
      class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
    />

    {{-- Salary max --}}
    <input
      id="recMax"
      name="max"
      type="number"
      inputmode="numeric"
      placeholder="Max salary"
      class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
    />

    {{-- Actions --}}
    <div class="flex items-center gap-2">
      <button
        id="recApply"
        type="button"
        class="flex-1 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 px-5 py-2 text-sm font-semibold text-white hover:from-purple-600 hover:to-indigo-600"
      >Apply</button>

      <button
        id="recClear"
        type="button"
        class="rounded-full border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
      >Clear</button>
    </div>
  </form>

  <div id="jobRecs" class="space-y-4">
    <p class="text-gray-500 text-sm">Loading recommendations...</p>
    {{-- skeleton loaders --}}
    @for ($i = 0; $i < 6; $i++)
      <div class="rounded-xl border border-slate-200 p-5">
        <div class="h-5 w-2/3 skeleton mb-2"></div>
        <div class="h-4 w-1/2 skeleton mb-4"></div>
        <div class="flex gap-2">
          <div class="h-6 w-16 skeleton rounded"></div>
          <div class="h-6 w-14 skeleton rounded"></div>
          <div class="h-6 w-20 skeleton rounded"></div>
        </div>
      </div>
    @endfor
  </div>
</div>

{{-- Hydrate from controller --}}
<script>
  window.__RECS = @json($results);
</script>

{{-- Inline renderer (no external fetch; filters applied on the client) --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const box = document.getElementById('jobRecs');
  if (!box) return;

  // filter handles
  const fRole    = document.getElementById('recRole');
  const fCountry = document.getElementById('recCountry');
  const fMin     = document.getElementById('recMin');
  const fMax     = document.getElementById('recMax');
  const fApply   = document.getElementById('recApply');
  const fClear   = document.getElementById('recClear');

  // data source from server
  const source = Array.isArray(window.__RECS) ? window.__RECS : [];

  // helpers
  const esc = (s) => (s ?? '').toString()
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
  const lc = (s) => (s ?? '').toString().toLowerCase().trim();
  const joinLoc = (row) => row.location || [row.city, row.state, row.country].filter(Boolean).join(', ');
  const fmtNumber = (x) => (x ?? '').toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  const fmtSalary = (row) => {
    const min = row.salary_min ?? null;
    const max = row.salary_max ?? null;
    const per = (row.salary_period || '').toString().trim();
    if (min == null && max == null) return '';
    const parts = [min, max].filter(v => v != null).map(fmtNumber).join(' - ');
    return `$ ${parts}${per ? ' ' + per.toUpperCase() : ''}`;
  };
  const parseSkills = (row) => {
    const raw = row.skills ?? [];
    if (Array.isArray(raw)) return raw.map(String).map(s => s.trim()).filter(Boolean);
    return (''+raw).split(/[,\n]/).map(s => s.trim()).filter(Boolean);
  };
  const parseDate = (v) => {
    if (!v) return null;
    const d = new Date(v);
    return isNaN(d) ? null : d;
  };
  const fmtPosted = (row) => {
    const d = parseDate(row.created_at);
    return d ? `Posted ${d.toLocaleDateString()}` : '';
  };
  const normScore = (raw) => {
    if (raw == null) return null;
    const n = typeof raw === 'number' ? raw : parseFloat(raw);
    if (isNaN(n)) return null;
    const pct = n <= 1 ? Math.round(n * 100) : Math.round(n);
    return Math.max(0, Math.min(100, pct));
  };

  // normalize
  let items = source.map(r => {
    const dt = parseDate(r.created_at);
    return {
      ...r,
      _id: r.id ?? r.job_id ?? null,
      _score: normScore(r.match_percent ?? r.score),
      _postedAt: dt ? dt.getTime() : 0,
      _countryLC: lc(r.country),
      _titleLC: lc(r.title || r.job_title),
      _rolesLC: Array.isArray(r.roles) ? r.roles.map(lc) : [],
    };
  }).filter(r => r._id != null);

  // render + filter
  function applyFilters(list) {
    const wantRole = lc(fRole?.value || '');
    const wantCountryRaw = (fCountry?.value || '').trim();
    // normalize country input: allow "Name (CC)" / "CC" / "Name"
    let wantCountry = lc(wantCountryRaw.replace(/\((.*?)\)/g, '').trim()); // strip "(US)"
    if (/^[A-Z]{2}$/.test(wantCountryRaw)) wantCountry = lc(wantCountryRaw); // if code entered

    // salary bounds
    const min = fMin?.value ? Number(fMin.value) : null;
    const max = fMax?.value ? Number(fMax.value) : null;

    return list.filter(row => {
      // role
      if (wantRole) {
        const hit = (row._titleLC && row._titleLC.includes(wantRole))
          || (Array.isArray(row._rolesLC) && row._rolesLC.some(r => r.includes(wantRole)));
        if (!hit) return false;
      }
      // country
      if (wantCountry) {
        const rowCountry = row._countryLC || '';
        if (!rowCountry || !rowCountry.includes(wantCountry)) return false;
      }
      // salary
      if (min != null || max != null) {
        const sMin = row.salary_min ?? null;
        const sMax = row.salary_max ?? null;
        // if job has no salary info, hide it when user set a bound
        if (sMin == null && sMax == null) return false;

        const compMin = sMin != null ? Number(sMin) : (sMax != null ? Number(sMax) : null);
        const compMax = sMax != null ? Number(sMax) : (sMin != null ? Number(sMin) : null);

        if (min != null && compMax != null && compMax < min) return false;
        if (max != null && compMin != null && compMin > max) return false;
      }
      return true;
    });
  }

  function renderNow() {
    let rows = applyFilters(items);

    // score first, then newest (matches dashboard + backend)
rows.sort((a, b) => {
  const ds = (b._score ?? -1) - (a._score ?? -1);
  if (ds !== 0) return ds;
  return b._postedAt - a._postedAt;
});

    if (!rows.length) {
      box.innerHTML = '<p class="text-gray-500 text-sm">No recommendations found for the selected filters.</p>';
      return;
    }

    let html = '';
    rows.forEach(row => {
      const jobId  = row.id ?? row.job_id ?? '';
      const title  = row.title ?? row.job_title ?? 'Job Title';
      const company= row.company ?? row.company_name ?? '';
      const loc    = joinLoc(row);
      const salary = fmtSalary(row);
      const posted = fmtPosted(row);
      const skills = parseSkills(row).slice(0, 6);
      const pct    = row._score;
      const link   = '/jobs/' + encodeURIComponent(jobId);

      // skill chips
      let skillsHtml = '';
      for (const s of skills) {
        skillsHtml += '<span class="inline-block text-xs bg-black text-white px-2.5 py-1 rounded-full">' + esc(s) + '</span>';
      }

      // badge color
      let badgeClass = 'bg-red-100 text-red-700';
      if (typeof pct === 'number') {
        if (pct >= 80) badgeClass = 'bg-green-100 text-green-700';
        else if (pct >= 60) badgeClass = 'bg-yellow-100 text-yellow-700';
        else if (pct >= 30) badgeClass = 'bg-orange-100 text-orange-700';
      }

      html += ''
        + '<div class="border rounded-2xl p-4 hover:shadow-sm transition">'
          + '<div class="flex items-start justify-between gap-4">'
            + '<div class="min-w-0">'
              + '<a href="' + esc(link) + '" class="font-semibold hover:underline truncate block">' + esc(title) + '</a>'
              + '<div class="text-gray-600 text-sm truncate">' + esc(company) + '</div>'
              + (loc ? '<div class="text-xs text-gray-500 mt-0.5">📍 ' + esc(loc) + '</div>' : '')
              + (skills.length ? '<div class="flex flex-wrap gap-2 mt-3">' + skillsHtml + '</div>' : '')
              + (salary ? '<div class="text-sm text-gray-700 mt-3">' + esc(salary) + '</div>' : '')
              + (posted ? '<div class="text-xs text-gray-500 mt-1">' + esc(posted) + '</div>' : '')
            + '</div>'
            + '<div class="shrink-0 flex flex-col items-end gap-2">'
              + (typeof pct === 'number'
                    ? '<span class="px-3 py-1 rounded-full text-xs ' + badgeClass + '">' + pct + '% Match</span>'
                    : '')
              + '<a href="{{ url('/jobs') }}"'
                + ' class="inline-flex items-center justify-center rounded-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2">'
                + 'Apply Now'
                + '</a>'
            + '</div>'
          + '</div>'
        + '</div>';
    });

    box.innerHTML = html;
  }

  // events
  if (fApply) {
    fApply.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); renderNow(); });
  }
  if (fClear) {
    fClear.addEventListener('click', (e) => {
      e.preventDefault();
      if (fRole)    fRole.value    = '';
      if (fCountry) fCountry.value = '';
      if (fMin)     fMin.value     = '';
      if (fMax)     fMax.value     = '';
      renderNow();
    });
  }
  [fRole, fCountry, fMin, fMax].forEach(el => el && el.addEventListener('change', renderNow));

  // first paint
  renderNow();
});
</script>
@endsection
