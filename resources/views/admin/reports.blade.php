@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <div class="bg-white shadow-lg rounded-lg p-6">

        <!-- 🔗 View Reports Link -->
        <!-- <a href="{{ route('jobs.reports') }}"
           class="flex items-center justify-between w-full rounded-xl border border-gray-200 px-4 py-3 mb-6 hover:bg-gray-50">
            <span class="flex items-center gap-3">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 3v18M5 13v8m12-14v14m6-6H1"/>
                    </svg>
                </span>
                <span class="font-medium text-amber-700">View Reports</span>
            </span>
            <span class="text-gray-400">&rsaquo;</span>
        </a> -->

        <h2 class="text-2xl font-bold mb-6 text-gray-800">Generate Reports</h2>

        <!-- Dropdown -->
        <div class="mb-6">
            <label for="reportType" class="block text-sm font-semibold text-gray-700 mb-2">Select Report Type</label>
            <select id="reportType" class="border-gray-300 rounded-md w-64 p-2">
                <option value="">-- Select --</option>
                <option value="user">Users</option>
                <option value="recruiter">Recruiters</option>
                <option value="job">Job Posts</option>
            </select>
        </div>

        <!-- ✅ Search Bar -->
        <div class="mb-4 flex items-center space-x-2">
            <input type="text" id="searchInput" placeholder="Search..." 
                   class="border border-gray-300 rounded-md px-3 py-2 w-72 focus:ring focus:ring-blue-200">
            <button id="searchBtn" 
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Search</button>
        </div>

        <!-- Table -->
        <div id="reportTable" class="overflow-x-auto"></div>
    </div>
</div>

<script>
const typeSelect = document.getElementById('reportType');
const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const tableDiv = document.getElementById('reportTable');

function fetchData() {
    const type = typeSelect.value;
    const search = searchInput.value.trim();

    if (!type) {
        tableDiv.innerHTML = '<p class="text-gray-500">Please select a report type.</p>';
        return;
    }

    fetch(`{{ route('admin.reports.fetch') }}?type=${type}&search=${encodeURIComponent(search)}`)
        .then(res => res.json())
        .then(data => {
            let html = '';
            if (type === 'user') html = renderUserTable(data);
            else if (type === 'recruiter') html = renderRecruiterTable(data);
            else if (type === 'job') html = renderJobTable(data);
            tableDiv.innerHTML = html || '<p class="text-gray-500">No data found.</p>';
        })
        .catch(() => {
            tableDiv.innerHTML = '<p class="text-red-500">Error fetching data.</p>';
        });
}

// ✅ Trigger fetch on dropdown change or search click
typeSelect.addEventListener('change', fetchData);
searchBtn.addEventListener('click', fetchData);

// ✅ Auto refresh when search is cleared + Enter key search
searchInput.addEventListener('keyup', (e) => {
    if (e.key === 'Enter') {
        fetchData();
    } else if (e.key === 'Backspace' && searchInput.value.trim() === '') {
        fetchData();
    }
});

// ✅ Also handle when user clears text using mouse (not just backspace)
searchInput.addEventListener('input', () => {
    if (searchInput.value.trim() === '') {
        fetchData();
    }
});

// ✅ User table
function renderUserTable(data) {
    return `
    <table class="min-w-full border border-gray-200 rounded-lg text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border">ID</th>
                <th class="px-4 py-2 border">Name</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Mobile</th>
                <th class="px-4 py-2 border">District</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            ${data.map(u => `
                <tr>
                    <td class="border px-4 py-2">${u.id}</td>
                    <td class="border px-4 py-2">${u.first_name ?? ''} ${u.last_name ?? ''}</td>
                    <td class="border px-4 py-2">${u.email ?? '-'}</td>
                    <td class="border px-4 py-2">${u.mobile_number ?? '-'}</td>
                    <td class="border px-4 py-2">${u.district ?? '-'}</td>
                    <td class="border px-4 py-2 space-x-2">
                        <button onclick='viewUserDetails(${JSON.stringify(u)})' 
                                class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">View</button>
                    </td>
                </tr>
            `).join('')}
        </tbody>
    </table>
    `;
}

// ✅ Recruiter table
function renderRecruiterTable(data) {
    return `
    <table class="min-w-full border border-gray-200 rounded-lg text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border">ID</th>
                <th class="px-4 py-2 border">Agency</th>
                <th class="px-4 py-2 border">Authorized Name</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Status</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            ${data.map(r => `
                <tr>
                    <td class="border px-4 py-2">${r.id}</td>
                    <td class="border px-4 py-2">${r.agency_name ?? '-'}</td>
                    <td class="border px-4 py-2">${r.authorized_name ?? '-'}</td>
                    <td class="border px-4 py-2">${r.email ?? '-'}</td>
                    <td class="border px-4 py-2">${r.status ?? '-'}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ url('/admin/recruiter') }}/${r.id}/jobs" class="text-blue-600 text-sm">Job Posted</a>
                    </td>
                </tr>
            `).join('')}
        </tbody>
    </table>
    `;
}

// ✅ Job table
function renderJobTable(data) {
    return `
    <table class="min-w-full border border-gray-200 rounded-lg text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border">ID</th>
                <th class="px-4 py-2 border">Job Title</th>
                <th class="px-4 py-2 border">Company</th>
                <th class="px-4 py-2 border">Recruiter</th>
                <th class="px-4 py-2 border">Applications</th>
                <th class="px-4 py-2 border">Status</th>
                <th class="px-4 py-2 border">Posted On</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            ${data.map(j => `
                <tr>
                    <td class="border px-4 py-2">${j.id}</td>
                    <td class="border px-4 py-2">${j.job_title ?? '-'}</td>
                    <td class="border px-4 py-2">${j.company_name ?? '-'}</td>
                    <td class="border px-4 py-2">${j.recruiter_name ?? '-'}</td>
                    <td class="border px-4 py-2">${j.applications_count ?? 0}</td>
                    <td class="border px-4 py-2">${j.status ?? '-'}</td>
                    <td class="border px-4 py-2">
                        ${j.created_at ? new Date(j.created_at).toLocaleDateString() : '-'}
                    </td>
                    <td class="border px-4 py-2 space-y-2">
                        <!-- 🔹 Existing "View Job" Button -->


                        <!-- 🟠 New "View Reports" Link -->
                        <a href="{{ route('jobs.reports') }}" 
                           class="flex items-center justify-between w-full rounded-lg border border-gray-200 px-3 py-2 hover:bg-gray-50">
                            <span class="flex items-center gap-2">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" 
                                         class="h-3.5 w-3.5 text-amber-600" fill="none" 
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 3v18M5 13v8m12-14v14m6-6H1"/>
                                    </svg>
                                </span>
                                <span class="font-medium text-amber-700 text-sm">View Reports</span>
                            </span>
                            <span class="text-gray-400">&rsaquo;</span>
                        </a>
                    </td>
                </tr>
            `).join('')}
        </tbody>
    </table>
    `;
}


// ✅ Modal for User Details
function viewUserDetails(user) {
    const modal = document.createElement('div');
    modal.className = "fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50";
    modal.innerHTML = `
        <div class="bg-white w-11/12 md:w-3/4 lg:w-1/2 p-6 rounded-lg shadow-lg overflow-y-auto max-h-[90vh]">
            <h3 class="text-xl font-bold mb-4 text-gray-800">User Details</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
                ${Object.entries(user).map(([key, value]) => `
                    <div>
                        <strong class="capitalize">${key.replace(/_/g, ' ')}:</strong>
                        <p>${value ?? '-'}</p>
                    </div>
                `).join('')}
            </div>
            <div class="mt-6 flex justify-end">
                <button onclick="this.closest('.fixed').remove()" 
                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Close</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}
</script>
@endsection

