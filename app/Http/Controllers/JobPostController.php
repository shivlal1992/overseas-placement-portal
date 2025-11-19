<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Recruiter; // ✅ Import Recruiter 
use Illuminate\Support\Facades\DB;     // <-- needed
use App\Models\JobApplication;
use Illuminate\Support\Facades\Schema;

class JobPostController extends Controller
{
    /**
     * List all jobs created by the logged-in recruiter,
     * including the number of applications per job.
     */
    public function index(\Illuminate\Http\Request $request)
{
    $user = $request->user();

    // possible recruiter identifiers for this user
    $recruiterIds = [$user->id];

    if (\Illuminate\Support\Facades\Schema::hasTable('recruiters')) {
        $rid = \Illuminate\Support\Facades\DB::table('recruiters')
            ->where('user_id', $user->id)
            ->value('id');
        if ($rid) {
            $recruiterIds[] = (int) $rid;
        }
    }

    // detect the foreign key column in job_applications -> job_posts.id
    $appFk = null;
    if (\Illuminate\Support\Facades\Schema::hasTable('job_applications')) {
        if (\Illuminate\Support\Facades\Schema::hasColumn('job_applications', 'job_post_id')) {
            $appFk = 'job_post_id';
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('job_applications', 'job_id')) {
            $appFk = 'job_id';
        }
    }

    // base query
    $query = \Illuminate\Support\Facades\DB::table('job_posts as jp')
        ->where(function ($q) use ($recruiterIds, $user) {
            $q->whereIn('jp.recruiter_id', $recruiterIds);

            // some schemas use jp.user_id
            if (\Illuminate\Support\Facades\Schema::hasColumn('job_posts', 'user_id')) {
                $q->orWhere('jp.user_id', $user->id);
            }
        })
        ->orderByDesc('jp.created_at');

       // join applications if the FK exists, else return 0 as applications_count
    if ($appFk) {
        $query->leftJoin('job_applications as ja', "ja.$appFk", '=', 'jp.id')
            ->select(
                'jp.id',
                'jp.job_title',
                'jp.company_name',
                'jp.status',
                'jp.created_at',
                \Illuminate\Support\Facades\DB::raw('COUNT(ja.id) as applications_count')
            )
            ->groupBy(
                'jp.id',
                'jp.job_title',
                'jp.company_name',
                'jp.status',
                'jp.created_at'
            );
    } else {
        $query->select('jp.id', 'jp.job_title', 'jp.company_name', 'jp.status', 'jp.created_at', \Illuminate\Support\Facades\DB::raw('0 as applications_count'));
    }

    $jobs = $query->paginate(12)->withQueryString();

    // prefer a blade if present
    $candidates = [
        'jobs.index',
        'recruiters.jobs.index',
        'recruiters.jobs',
        'recruiter.jobs.index',
        'recruiter.jobs',
    ];
    foreach ($candidates as $view) {
        if (\Illuminate\Support\Facades\View::exists($view)) {
            return view($view, compact('jobs'));
        }
    }

    // fallback HTML (so you still see data)
    $html  = '<!doctype html><meta charset="utf-8"><title>Your Job Posts</title>';
    $html .= '<link rel="stylesheet" href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css">';
    $html .= '<div class="max-w-5xl mx-auto p-6 space-y-4">';
    $html .= '<h1 class="text-2xl font-semibold">Your Job Posts</h1>';

    if ($jobs->count() === 0) {
        $html .= '<div class="p-6 border rounded-xl bg-gray-50 text-gray-500">No jobs yet.</div>';
    } else {
        foreach ($jobs as $j) {
            $title   = e($j->job_title ?? $j->title ?? 'Untitled');
            $company = e($j->company_name ?? '—');
            $status  = e($j->status ?? '—');
            $apps    = (int)($j->applications_count ?? 0);

            $badgeClass = 'border text-gray-600';
            if (strcasecmp($status, 'Active') === 0) $badgeClass = 'bg-green-50 text-green-700 border border-green-200';
            if (strcasecmp($status, 'Draft')  === 0) $badgeClass = 'bg-yellow-50 text-yellow-700 border border-yellow-200';
            if (strcasecmp($status, 'Closed') === 0) $badgeClass = 'bg-gray-100 text-gray-700 border border-gray-200';

            $html .= "<div class='p-4 border rounded-xl flex items-center justify-between'>
                        <div>
                          <div class='font-medium'>{$title}</div>
                          <div class='text-sm text-gray-500'>{$company}</div>
                        </div>
                        <div class=\"flex items-center gap-4\">
                          <span class='text-sm text-gray-600'>{$apps} application".($apps===1?'':'s')."</span>
                          <span class='text-xs px-2 py-1 rounded-full {$badgeClass}'>{$status}</span>
                        </div>
                      </div>";
        }
        $html .= '<div class="pt-4">'.(string) $jobs->withPath(route('jobs.list'))->links().'</div>';
    }

    $html .= '</div>';

    return response($html);
}

    // ✅ Show form to create a job
    public function createForm()
    {
        return view('jobs.create');
    }

    // ✅ Store new job
    public function store(Request $request)
{
    // Validation (kept simple; adds types where needed)
    $request->validate([
        'job_title'            => 'required|string|max:255',
        'category'             => 'required|string',
        'job_type'             => 'required|string',
        'country'              => 'required|string',
        'city'                 => 'required|string',
        'company_name'         => 'required|string',
        'status'               => 'required|string',
        'salary_min'           => 'nullable|numeric',
        'salary_max'           => 'nullable|numeric',
        'company_website'      => 'nullable|url',
        'apply_email'          => 'nullable|email',
        'application_deadline' => 'nullable|date',
        'preferred_start_date' => 'nullable|date',
        'posting_duration'     => 'nullable|integer|min:1',
        'visa_sponsorship'     => 'nullable|boolean',
        'relocation_assistance'=> 'nullable|boolean',
        'travel_required'      => 'nullable|in:0,1',
    ]);

    // ✅ logged-in recruiter's profile
    $recruiter = Recruiter::where('user_id', auth()->id())->first();
    if (!$recruiter) {
        return back()->withErrors(['error' => 'Recruiter profile not found. Please complete recruiter profile first.']);
    }

    // helpers: clean money/ints (handles "200,000" etc.)
    $toInt = function ($v) {
        if ($v === null || $v === '') return null;
        return (int) preg_replace('/[^\d]/', '', (string) $v);
    };

    $job = JobPost::create([
        'job_title'         => $request->job_title,
        'job_reference'     => $request->job_reference,
        'category'          => $request->category,
        'sub_category'      => $request->sub_category,
        'job_type'          => $request->job_type,
        'work_mode'         => $request->work_mode,
        'country'           => $request->country,
        'state'             => $request->state,
        'city'              => $request->city,
        'zip'               => $request->zip,
        'working_hours'     => $request->working_hours,
        'time_zone'         => $request->time_zone,

        'salary_min'        => $toInt($request->salary_min),
        'salary_max'        => $toInt($request->salary_max),
        'salary_period'     => $request->salary_period,
        'benefits'          => $request->benefits,

        'experience_years'  => $request->experience_years !== null ? (int)$request->experience_years : null,
        'education_level'   => $request->education_level,
        'skills'            => $request->skills,
        'certifications'    => $request->certifications,
        'languages'         => $request->languages,

        'summary'           => $request->summary,
        'responsibilities'  => $request->responsibilities,
        'deliverables'      => $request->deliverables,
        'working_conditions'=> $request->working_conditions,

        'company_name'      => $request->company_name,
        'company_size'      => $request->company_size,
        'company_website'   => $request->company_website,
        'industry_sector'   => $request->industry_sector,
        'company_description'=> $request->company_description,

        'application_deadline' => $request->application_deadline,
        'apply_method'         => $request->apply_method,
        'apply_contact_person' => $request->apply_contact_person,
        'apply_email'          => $request->apply_email,
        'documents_required'   => $request->documents_required,

        // ✅ cast checkboxes to 0/1 (never null)
        'visa_sponsorship'     => $request->boolean('visa_sponsorship') ? 1 : 0,
        'relocation_assistance'=> $request->boolean('relocation_assistance') ? 1 : 0,
        'preferred_start_date' => $request->preferred_start_date,
        'probation_period'     => $request->probation_period,
        'travel_required'      => (int) $request->input('travel_required', 0),

        'visibility'        => $request->visibility,
        'status'            => $request->status,
        'posting_duration'  => (int) $request->input('posting_duration', 30),

        'recruiter_id'      => $recruiter->id,
    ]);
    $this->matcherUpsertJobSilently($job);

    return redirect()
        ->route('recruiters.dashboard')
        ->with('success', 'Job post created successfully.');

}

    // ✅ Show single job
    public function view($id)
    {
        $job = JobPost::findOrFail($id);
        return view('jobs.show', compact('job'));
        //return redirect('/jobs/reports')->with('success', 'View successfully.');
    }

    // ✅ Show edit form
    public function editForm($id)
    {
        $job = JobPost::findOrFail($id);
        return view('jobs.edit', compact('job'));
        
    }

    // ✅ Update job
    public function update(Request $request, $id)
    {
        $job = JobPost::findOrFail($id);

        $data = $request->validate([
            'job_title' => 'required|string|max:255',
            'category' => 'required|string',
            'job_type' => 'required|string',
            'country' => 'required|string',
            'city' => 'required|string',
            'company_name' => 'required|string',
            'status' => 'nullable|string',
        ]);

        $job->update($data);
        $this->matcherUpsertJobSilently($job);

        //return redirect()->route('jobs.list')->with('success', 'Job updated successfully!');
        return redirect('/jobs/reports')->with('success', 'Job updated successfully.');
    }

    // ✅ Delete job
    public function delete($id)
    {
        $job = JobPost::findOrFail($id);
        $job->delete();

        //return redirect()->route('jobs.list')->with('success', 'Job deleted!');
        return redirect('/jobs/reports')->with('success', 'Job updated successfully.');
    }

    public function applyForm($id)
{
    $job  = \App\Models\JobPost::findOrFail($id);
    $user = auth()->user(); // candidate must be logged in to apply

    if (!$user) {
        return redirect()->route('login')->withErrors('Please log in to apply.');
    }

    return view('candidates.apply', compact('job', 'user'));
}

public function browse(Request $request)
{
    $q       = $request->input('q');
    $country = $request->input('country');
    $exp     = $request->input('exp'); // '0-1', '2-4', '5+'

    $jobs = JobPost::query()
        ->whereRaw("LOWER(status) = 'active'")
        ->when($q, function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('job_title', 'like', "%{$q}%")
                    ->orWhere('company_name', 'like', "%{$q}%")
                    ->orWhere('skills', 'like', "%{$q}%")
                    ->orWhere('summary', 'like', "%{$q}%");
            });
        })
        ->when($country, fn($query) => $query->where('country', $country))
        ->when($exp, function ($query) use ($exp) {
            if ($exp === '0-1') {
                $query->where('experience_years', '<=', 1);
            } elseif ($exp === '2-4') {
                $query->whereBetween('experience_years', [2, 4]);
            } elseif ($exp === '5+') {
                $query->where('experience_years', '>=', 5);
            }
        })
        ->orderByDesc('created_at')
        ->paginate(12)
        ->withQueryString();

    return view('jobs.browse', compact('jobs'));
}

public function applySubmit(Request $request, $id)
{
    $job = JobPost::findOrFail($id);
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login')->withErrors('Please log in to apply.');
    }

    // ✅ Handle file uploads
    $resumePath   = $request->file('resume')?->store('resumes', 'public');
    $passportPath = $request->file('passport_copy')?->store('passports', 'public');
    $certsPath    = null;
    if ($request->hasFile('certificates')) {
        $certs = [];
        foreach ($request->file('certificates') as $cert) {
            $certs[] = $cert->store('certificates', 'public');
        }
        $certsPath = json_encode($certs);
    }
    $photoPath = $request->file('photo')?->store('photos', 'public');

    // ✅ Create new application
    JobApplication::create([
        'job_id'       => $job->id,
        'user_id'      => $user->id,
        'skills'       => $request->skills,
        'resume'       => $resumePath,
        'passport'     => $passportPath,
        'certificates' => $certsPath,
        'photo'        => $photoPath,
        'status'       => 'pending',
    ]);

    return redirect()->route('candidates.dashboard')->with('success', 'Application submitted successfully!');
}


public function shortlistCandidate(\Illuminate\Http\Request $request, \App\Models\JobPost $job, \App\Models\User $user)
{
    // Only the owning recruiter can shortlist for this job
    $auth = $request->user();
    if ($auth->role !== 'recruiter' || (int) $job->recruiter_id !== (int) $auth->id) {
        abort(403);
    }

    // job_applications FK can be job_id or job_post_id in your schema
    $appFk = \Illuminate\Support\Facades\Schema::hasColumn('job_applications', 'job_post_id')
        ? 'job_post_id'
        : 'job_id';

    // Upsert an application row and mark it as "review"
    $app = \App\Models\JobApplication::updateOrCreate(
        [$appFk => $job->id, 'user_id' => $user->id],
        ['status' => 'review']   // 👈 now goes to "review"
    );

    return response()->json([
        'ok'              => true,
        'application_id'  => $app->id,
        'status'          => $app->status,
    ]);
}

public function reports()
{
    $jobs = JobPost::orderByDesc('created_at')->get();
    return view('jobs.reports', compact('jobs'));
}

public function deactivate($id)
{
    $job = JobPost::findOrFail($id);
    $job->update(['status' => 'Closed']); // ✅ Must match ENUM exactly
    return back()->with('success', 'Job deactivated successfully.');
}

public function activate($id)
{
    $job = JobPost::findOrFail($id);
    $job->update(['status' => 'Active']); // ✅ Must match ENUM exactly
    return back()->with('success', 'Job activated successfully.');
}
// --- matcher upsert (safe/no-throw) ---
private function matcherUpsertJobSilently(\App\Models\JobPost $job): void
{
    try {
        $base = config('services.matcher.url') ?: env('MATCHER_BASE');
        if (!$base) return;

        $payload = [
            'job_id'   => 'job-' . (string) $job->id,
            'title'    => (string) $job->job_title,
            'skills'   => (string) ($job->skills ?? ''),
            'country'  => (string) ($job->country ?? ''),
            'state'    => (string) ($job->state ?? ''),
            'city'     => (string) ($job->city ?? ''),
            'status'   => (string) ($job->status ?? ''),
            'company'  => (string) ($job->company_name ?? ''),
        ];

        \Illuminate\Support\Facades\Http::timeout(6)
            ->post(rtrim($base, '/').'/upsert/job', $payload);
    } catch (\Throwable $__) {
        // ignore
    }
}

}
