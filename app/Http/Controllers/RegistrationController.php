<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Message;
use Illuminate\Support\Str;
use App\Models\JobApplication;
use App\Models\CandidateProfileView; 
use App\Services\AiAnalytics;
use Illuminate\Support\Facades\DB;
use App\Models\Grievance;

// if you have this model

class RegistrationController extends Controller
{
    /* ====================== DASHBOARD & BASIC VIEWS ====================== */

public function dashboard()
{
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login')->withErrors('Please log in first.');
    }

    /* ---- counts ---- */
    $activeApplicationsCount = \App\Models\JobApplication::where('user_id', $user->id)
        ->whereIn('status', ['submitted', 'review', 'interview'])
        ->count();

    $profileViews = class_exists(\App\Models\CandidateProfileView::class)
        ? \App\Models\CandidateProfileView::where('candidate_id', $user->id)->count()
        : 0;

    $recentApplications = \App\Models\JobApplication::with('jobPost')
        ->where('user_id', $user->id)
        ->latest()
        ->take(5)
        ->get();

    /* ---- recent messages for this candidate ---- */
    $recentMessages = \App\Models\Message::with(['sender:id,first_name,last_name', 'jobPost:id,job_title'])
        ->where('recipient_id', $user->id)
        ->latest()
        ->limit(5)
        ->get();

    $unreadCount = \App\Models\Message::where('recipient_id', $user->id)
        ->where('is_read', false)
        ->count();

    /* -----------------------------------------------------------------
       AI Job Recommendations
       - only preferred role
       - exclude already placed/hired/selected jobs for this user
       - newest first
       - compute a simple match_percent
       ----------------------------------------------------------------- */
    $preferredRole = trim(strtolower((string)($user->preferred_job_role ?? '')));

    // If no preferred role saved, keep it empty list (avoids noisy recs)
    $recommendedJobs = collect();
    if ($preferredRole !== '') {
        $recommendedJobs = \App\Models\JobPost::query()
            ->active()
            ->whereNotExists(function ($q) use ($user) {
                $q->select(\DB::raw(1))
                  ->from('job_applications as ja')
                  ->whereColumn('ja.job_id', 'job_posts.id')
                  ->where('ja.user_id', $user->id)
                  ->whereIn('ja.status', ['hired','placed','selected']);
            })
            ->where(function ($q) use ($preferredRole) {
                // match on job_title or category/sub_category (case-insensitive)
                $like = '%' . $preferredRole . '%';
                $q->whereRaw('LOWER(job_title) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(category) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(sub_category) LIKE ?', [$like]);
            })
            ->orderByDesc('created_at')
            ->take(12)
            ->get();

        // ----- compute a rough match % -----
        $candSkills    = collect(preg_split('/[,\n]+/', (string)($user->additional_skills ?? ''), -1, PREG_SPLIT_NO_EMPTY))
                            ->map(fn($s) => strtolower(trim($s)))->filter()->unique();
        $candLangs     = collect(preg_split('/[,\n]+/', (string)($user->languages_known ?? ''), -1, PREG_SPLIT_NO_EMPTY))
                            ->map(fn($s) => strtolower(trim($s)))->filter()->unique();
        $candCountry   = strtolower(trim((string)($user->country ?? '')));
        $candExpYears  = is_numeric($user->total_work_experience ?? null)
            ? max(0, round(((int)$user->total_work_experience) / 12, 1))
            : null;

        $recommendedJobs = $recommendedJobs->map(function ($job) use ($candSkills, $candLangs, $candCountry, $candExpYears) {
            // skills overlap (60%)
            $jobSkills = collect(preg_split('/[,\n]+/', (string)($job->skills ?? ''), -1, PREG_SPLIT_NO_EMPTY))
                ->map(fn($s) => strtolower(trim($s)))->filter()->unique();

            $skillScore = 0.0;
            if ($jobSkills->isNotEmpty() && $candSkills->isNotEmpty()) {
                $overlap = $jobSkills->intersect($candSkills)->count();
                $skillScore = ($overlap / max(1, $jobSkills->count())) * 60.0;
            } elseif ($jobSkills->isEmpty()) {
                // if job didn't specify skills, don't penalize the candidate
                $skillScore = 60.0 * 0.6; // neutral 60% of skills weight
            }

            // experience (25%)
            $expScore = 0.0;
            $req = is_numeric($job->experience_years ?? null) ? (float)$job->experience_years : null;
            if ($req === null) {
                $expScore = 25.0 * 0.6; // neutral if not specified
            } elseif ($candExpYears !== null) {
                $ratio   = min(1.0, $candExpYears / max(0.5, $req)); // cap 0..1
                $expScore = $ratio * 25.0;
            }

            // location (10%) — country match only (simple)
            $locScore = 0.0;
            $jobCountry = strtolower(trim((string)($job->country ?? '')));
            if ($jobCountry === '' || $candCountry === '') {
                $locScore = 10.0 * 0.5; // neutral if missing
            } elseif ($jobCountry === $candCountry) {
                $locScore = 10.0;
            }

            // languages (5%) — any overlap gives full 5
            $langScore = 0.0;
            $jobLangs = collect(preg_split('/[,\n]+/', (string)($job->languages ?? ''), -1, PREG_SPLIT_NO_EMPTY))
                ->map(fn($s) => strtolower(trim($s)))->filter()->unique();
            if ($jobLangs->isEmpty() || $candLangs->isEmpty()) {
                $langScore = 5.0 * 0.5; // neutral
            } elseif ($jobLangs->intersect($candLangs)->isNotEmpty()) {
                $langScore = 5.0;
            }

            $pct = round(min(100, $skillScore + $expScore + $locScore + $langScore));

            // attach to model (so Blade/JS can read it)
            $job->match_percent = $pct;
            return $job;
        })
        // Optionally hide super-low scores (< 10%)
        ->filter(fn($j) => ($j->match_percent ?? 0) >= 10)
        // Keep newest first; if you prefer best score first, swap the sort:
        // ->sortByDesc('match_percent')
        ->values();
    }

// ---- dashboard KPIs ----

// 1) Interviews Scheduled = applications currently in 'interview' state
$interviewsScheduled = \App\Models\JobApplication::where('user_id', $user->id)
    ->where('status', 'interview')
    ->count();

// 2) Match Score = avg of top-3 recommended job matches (fallback to max, then null)
$matchScore = null;
if (isset($recommendedJobs) && $recommendedJobs instanceof \Illuminate\Support\Collection && $recommendedJobs->isNotEmpty()) {
    $scores = $recommendedJobs->pluck('match_percent')
        ->filter(fn($v) => is_numeric($v))
        ->map(fn($v) => (int) $v)
        ->sortDesc()
        ->values();

    if ($scores->isNotEmpty()) {
        // average of top-3; if fewer than 3, avg what we have
        $matchScore = (int) round($scores->take(3)->avg());
    }
}

    /* ---- profile completion logic ---- */
    $hasBasic =
        filled($user->first_name) &&
        filled($user->last_name) &&
        filled($user->gender) &&
        filled($user->date_of_birth) &&
        filled($user->mobile_number) &&
        filled($user->email) &&
        (filled($user->detail_address_for_communication) || filled($user->address_of_candidate)) &&
        filled($user->district) &&
        filled($user->tehsil) &&
        filled($user->pincode) &&
        filled($user->qualification);

    $hasWork =
        (
            strcasecmp((string)$user->previous_work_experience, 'No') === 0
            && filled($user->total_work_experience)
        )
        ||
        (
            strcasecmp((string)$user->previous_work_experience, 'Yes') === 0
            && filled($user->total_work_experience)
            && filled($user->national_work_experience_details)
            && filled($user->international_work_experience_details)
        );

    $hasSkills =
        filled($user->languages_known) &&
        filled($user->preferred_job_role) &&
        filled($user->additional_skills);

    // documents: try user table first, fallback to job_applications
    $docUserCols = [
        $user->resume_file ?? null,
        $user->passport_copy ?? null,
        $user->visa_or_work_permit ?? null,
        $user->education_certificates ?? null,
        $user->photograph ?? ($user->profile_image ?? null),
    ];
    $docsCount = collect($docUserCols)->filter(fn($v) => filled($v))->count();

    if ($docsCount === 0) {
        $latestApp = \App\Models\JobApplication::with('jobPost')
            ->where('user_id', $user->id)
            ->latest()
            ->first();

        if ($latestApp) {
            $docsCount = collect([
                $latestApp->resume ?? null,
                $latestApp->passport ?? null,
                $latestApp->certificates ?? null,
                $latestApp->photo ?? null,
            ])->filter(fn($v) => filled($v))->count();
        }
    }
    $hasDocs = $docsCount >= 3;

    $profileCompletion =
          ($hasBasic ? 35 : 0)
        + ($hasWork  ? 25 : 0)
        + ($hasSkills ? 20 : 0)
        + ($hasDocs   ? 20 : 0);

    $sectionStatus = [
        'basic'  => $hasBasic,
        'work'   => $hasWork,
        'skills' => $hasSkills,
        'docs'   => $hasDocs,
    ];

    return view('candidates.candidates', [
        'user'                    => $user,
        'activeApplicationsCount' => $activeApplicationsCount,
        'profileViews'            => $profileViews,
        'profileCompletion'       => $profileCompletion,
        'sectionStatus'           => $sectionStatus,
        'recentApplications'      => $recentApplications,
        'recentMessages'          => $recentMessages,
        'unreadCount'             => $unreadCount,
        'recommendedJobs'         => $recommendedJobs, // now filtered + scored
        'matchScore'            => $matchScore,
        'interviewsScheduled'   => $interviewsScheduled,
    ]);
}

public function messages()
{
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login')->withErrors('Please log in first.');
    }

    // All messages for this candidate
    $messages = Message::with(['sender:id,first_name,last_name', 'jobPost:id,job_title'])
        ->where('recipient_id', $user->id)
        ->latest()
        ->paginate(10); // paginate for inbox

    $unreadCount = Message::where('recipient_id', $user->id)
        ->where('is_read', false)
        ->count();

    return view('candidates.inbox', compact('messages', 'unreadCount'));
}


public function showCandidate($id)
{
    // The candidate being viewed
    $candidate = User::findOrFail($id);

    // If a recruiter (not the same user) is viewing, log a profile view (throttled)
    if (
        auth()->check() &&
        auth()->user()->role === 'recruiter' &&
        auth()->id() !== $candidate->id &&
        !CandidateProfileView::hasViewed($candidate->id, auth()->id(), 1) // 1 hour throttle
    ) {
        CandidateProfileView::create([
            'candidate_id' => $candidate->id,
            'recruiter_id' => auth()->id(),
        ]);
    }

    // Optional: show the most recent application from this candidate
    $application = JobApplication::where('user_id', $candidate->id)->latest()->first();

    return view('candidates.show', compact('candidate', 'application'));
}
    // Show all users (formerly candidates)
    public function index()
    {
        $users = User::all();
        return view('candidates.index', compact('users'));
    }

  // when candidate views their own profile
public function showProfile()
{
    $candidate = auth()->user();

    $latestApplication = \App\Models\JobApplication::where('user_id', $candidate->id)
        ->latest('id')
        ->first();

    return view('candidates.show', compact('candidate', 'latestApplication'));
}

// if you also have a route like candidates.show/{id} (recruiter opens profile)
public function showProfileById($id)
{
    $candidate = \App\Models\User::findOrFail($id);

    $latestApplication = \App\Models\JobApplication::where('user_id', $candidate->id)
        ->latest('id')
        ->first();

    return view('candidates.show', compact('candidate', 'latestApplication'));
}
    public function editProfile()
    {
        $candidate = auth()->user();
        if (!$candidate) {
            return redirect()->route('login')->withErrors('Please log in first.');
        }
        return view('candidates.edit', compact('candidate'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('candidates.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('candidates.edit', compact('user'));
    }

    /* ====================== REGISTRATION / SAVE ====================== */

    
  public function store(Request $request)
{
    // ---------- 0) Normalize front-end "exp" rows to Work_Entries ----------
    $normalizedWork = [];
    $exp = $request->input('exp', []); // from the Blade rows

    if (is_array($exp) && count($exp)) {
        foreach ($exp as $row) {
            $type = strtolower($row['type'] ?? 'national'); // "National" -> "national"
            $present = !empty($row['present']);             // checkbox "on" -> true

            $normalizedWork[] = [
                'type'        => in_array($type, ['national','international'], true) ? $type : 'national',
                'designation' => null,                         // you only collect a single "title" field
                'employer'    => $row['title'] ?? null,        // map "Company / Role" into employer
                'country'     => ($type === 'international')
                                    ? strtoupper($row['country'] ?? '')
                                    : null,                     // ignore for national
                'from'        => $row['from'] ?? null,         // YYYY-MM
                'to'          => $present ? null : ($row['to'] ?? null),
                'months'      => null,                         // will compute below
                'notes'       => null,
                'present'     => $present ? 1 : 0,
            ];
        }
        // Merge so the validator sees Work_Entries[*]
        $request->merge(['Work_Entries' => $normalizedWork]);
    }

    // ---------- 1) Validate ----------
    $validated = $request->validate([
        'First_Name' => 'required|string|max:255',
        'Middle_Name' => 'nullable|string|max:255',
        'Last_Name' => 'nullable|string|max:255',
        'Gender' => 'required|string|max:10',
        'Date_of_Birth' => 'required|string|max:20',
        'Mobile_Number' => 'required|string|max:20|unique:users,mobile_number',
        'Whatsapp_Number' => 'nullable|string|max:20',
        'Email_ID' => 'required|email|max:255|unique:users,email',
        'Height_(in_cms)' => 'nullable|integer',
        'District' => 'nullable|string|max:255',
        'Tehsil' => 'nullable|string|max:255',
        'Detail_Address_for_Communication' => 'nullable|string|max:500',
        'Passport' => 'nullable|string|max:10',
        'Aadhaar_Details' => 'nullable|string|max:20|unique:users,aadhaar_details',
        'Pincode' => 'nullable|string|max:10',
        'Driving_License' => 'nullable|string|max:100',
        'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'Qualification' => 'nullable|string|max:100',
        'Graduation/Post_Graduation_Details' => 'nullable|string|max:500',
        'Previous_Work_Experience' => 'nullable|string|max:10',
        'Total_work_experience' => 'nullable|integer',
        'National_Work_experience_details' => 'nullable|string|max:500',
        'International_Work_experience_details' => 'nullable|string|max:500',
        'Languages_Known' => 'nullable|string|max:500',
        'Other_Languages_and_Certifications' => 'nullable|string|max:500',
        'Preferred_Job_Role' => 'nullable|string|max:255',
        'Additional_Skills' => 'nullable|string|max:500',

        'Preferred_Countries' => 'nullable|array|max:3',
        'Preferred_Countries.*' => 'string|size:2',

        // Work entries (now normalized)
        'Work_Entries' => 'nullable|array',
        'Work_Entries.*.type' => 'required_with:Work_Entries|in:national,international',
        'Work_Entries.*.designation' => 'nullable|string|max:255',
        'Work_Entries.*.employer' => 'nullable|string|max:255',
        'Work_Entries.*.country' => 'nullable|string|size:2',
        'Work_Entries.*.from' => 'nullable|date_format:Y-m',
        // If "present" = 1, ignore "to"
        'Work_Entries.*.present' => 'nullable|boolean',
        'Work_Entries.*.to' => 'exclude_if:Work_Entries.*.present,1|nullable|date_format:Y-m|after_or_equal:Work_Entries.*.from',
        'Work_Entries.*.months' => 'nullable|integer|min:0',
        'Work_Entries.*.notes' => 'nullable|string|max:500',
    ], [
        'Aadhaar_Details.unique' => 'Aadhaar number already present.',
    ]);

    // ---------- 2) Handle profile image (file OR live base64) ----------
    $profileImagePath = null;
    if ($request->hasFile('profile_image')) {
        $profileImagePath = $request->file('profile_image')->store('profile_images', 'public');
    } elseif ($request->filled('live_profile_image')) {
        $base64Image = $request->input('live_profile_image');
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $imageData = substr($base64Image, strpos($base64Image, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, etc.
            $imageData = base64_decode($imageData);

            $fileName = 'live_' . uniqid() . '.' . $type;
            $filePath = storage_path('app/public/profile_images/' . $fileName);
            file_put_contents($filePath, $imageData);
            $profileImagePath = 'profile_images/' . $fileName;
        }
    }

    // ---------- 3) Create user ----------
    $user = new \App\Models\User();
    $user->first_name = $validated['First_Name'];
    $user->middle_name = $request->Middle_Name;
    $user->last_name = $request->Last_Name;
    $user->gender = $validated['Gender'];
    $user->date_of_birth = \Carbon\Carbon::parse($validated['Date_of_Birth'])->format('Y-m-d');
    $user->mobile_number = $validated['Mobile_Number'];
    $user->whatsapp_number = $request->Whatsapp_Number;
    $user->email = $validated['Email_ID'];
    $user->height_in_cms = $request->input('Height_(in_cms)');
    $user->district = $request->District;
    $user->tehsil = $request->Tehsil;
    $user->detail_address_for_communication = $request->Detail_Address_for_Communication;
    $user->passport = $request->Passport;
    $user->aadhaar_details = $request->Aadhaar_Details;
    $user->pincode = $request->Pincode;
    $user->driving_license = $request->Driving_License;
    $user->profile_image = $profileImagePath;
    $user->qualification = $request->Qualification;
    $user->graduation_post_graduation_details = $request->input('Graduation/Post_Graduation_Details');
    $user->previous_work_experience = $request->Previous_Work_Experience ?? "No";

    $user->national_work_experience_details = $request->National_Work_experience_details ?? null;
    $user->international_work_experience_details = $request->International_Work_experience_details ?? null;

    $user->languages_known = $request->Languages_Known ?? null;
    $user->other_languages_and_certifications = $request->Other_Languages_and_Certifications;
    $user->preferred_job_role = $request->Preferred_Job_Role;
    $user->additional_skills = $request->Additional_Skills;

    // Preferred countries (json)
    $prefCountries = $request->input('Preferred_Countries', []);
    if (is_array($prefCountries)) {
        $prefCountries = array_values(array_unique(array_filter(array_map('strtoupper', $prefCountries))));
        $prefCountries = array_slice($prefCountries, 0, 3);
        $user->preferred_countries = json_encode($prefCountries);
    } else {
        $user->preferred_countries = json_encode([]);
    }

    // ---------- 4) Compute work entries & total months (supports "present") ----------
    $entries = $request->input('Work_Entries', []);
    $cleaned = [];
    $totalMonths = 0;

    if (is_array($entries) && ($user->previous_work_experience === 'Yes')) {
        foreach ($entries as $e) {
            $type    = in_array(($e['type'] ?? ''), ['national','international'], true) ? $e['type'] : 'national';
            $from    = $e['from'] ?? null; // YYYY-MM
            $present = !empty($e['present']);
            $to      = $present ? null : ($e['to'] ?? null);

            $months  = (int)($e['months'] ?? 0);

            // Compute if not provided
            if ((!$months || $months <= 0) && $from) {
                try {
                    $start = \Carbon\Carbon::createFromFormat('Y-m', $from)->startOfMonth();
                    $end   = $present
                        ? now()->startOfMonth()
                        : ($to ? \Carbon\Carbon::createFromFormat('Y-m', $to)->startOfMonth() : null);

                    if ($end && $end->gte($start)) {
                        $months = $start->diffInMonths($end) + 1; // inclusive
                    } else {
                        $months = 0;
                    }
                } catch (\Throwable $ex) {
                    $months = 0;
                }
            }

            $row = [
                'type'    => $type,
                'designation' => $e['designation'] ?? null,
                'employer'    => $e['employer'] ?? ($e['title'] ?? null),
                'country' => $type === 'international'
                    ? (isset($e['country']) ? strtoupper($e['country']) : null)
                    : null,
                'from'    => $from,
                'to'      => $to,
                'present' => $present ? 1 : 0,
                'months'  => max(0, $months),
                'notes'   => $e['notes'] ?? null,
            ];

            $cleaned[] = $row;
            $totalMonths += $row['months'];
        }
    }

    $user->work_experiences = json_encode($cleaned);
    $user->total_work_experience = $totalMonths > 0
        ? $totalMonths
        : ($request->Total_work_experience ?? 0);

    $user->save();

    // Push to matcher
    $this->matcherUpsertCandidateSilently($user);

    return redirect()->route('login')
        ->with('success', 'You have successfully registered! Please login to continue.');
}

    /* ====================== DIRECT RESUME DOWNLOAD (kept) ====================== */

    public function downloadResume(Request $request, $id = null)
    {
        return $this->downloadMyResume($request);
    }

    public function downloadMyResume(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $payload = $this->buildPayloadFromUser($user);

        try {
            $endpoint = $this->resolveResumeEndpoint();
            $resp = Http::timeout(60)->accept('application/pdf')->asJson()->post($endpoint, $payload);

            if (!$this->isPdfResponse($resp)) {
                Log::error('Resume API error (download)', [
                    'endpoint' => $endpoint, 'status' => $resp->status(),
                    'ct' => $resp->header('content-type'), 'body' => Str::limit($resp->body() ?? '', 800),
                ]);
                return back()->with('error', 'Could not generate resume. Please try again.');
            }

            $filename = 'resume_'.($user->id ?? 'me').'.pdf';
            return response($resp->body(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
        } catch (\Throwable $e) {
            Log::error('Resume API exception (download)', ['err' => $e->getMessage()]);
            return back()->with('error', 'Error generating resume: '.$e->getMessage());
        }
    }

    /* ====================== PREVIEW → EDIT → DOWNLOAD FLOW ====================== */

    // 1) GET preview page with prefilled form + initial PDF preview
    public function previewResume(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $form = $this->prefillFormFromUser($user);
        $previewUrl = $this->generateAndStorePreview($form, $user);

        return view('candidates.resume_preview', [
            'candidate'  => $user,
            'form'       => $form,
            'previewUrl' => $previewUrl,
        ]);
    }

    // 2) POST updated fields → regenerate preview, stay on page
    public function updateResumePreview(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $form = $this->formFromRequest($request, $user);
        $previewUrl = $this->generateAndStorePreview($form, $user);

        return view('candidates.resume_preview', [
            'candidate'  => $user,
            'form'       => $form,
            'previewUrl' => $previewUrl,
            'saved'      => true,
        ]);
    }

    // 3) POST edited fields → download final PDF
    public function downloadEditedResume(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $form = $this->formFromRequest($request, $user);
        $payload = $this->buildPayloadFromForm($form);

        try {
            $endpoint = $this->resolveResumeEndpoint();
            $resp = Http::timeout(60)->accept('application/pdf')->asJson()->post($endpoint, $payload);

            if (!$this->isPdfResponse($resp)) {
                Log::error('Resume API error (downloadEdited)', [
                    'endpoint' => $endpoint, 'status' => $resp->status(),
                    'ct' => $resp->header('content-type'), 'body' => Str::limit($resp->body() ?? '', 800),
                ]);
                return back()->with('error', 'Could not generate resume. Please try again.');
            }

            $filename = 'resume_'.($user->id ?? 'me').'.pdf';
            return response($resp->body(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
            ]);
        } catch (\Throwable $e) {
            Log::error('Resume API exception (downloadEdited)', ['err' => $e->getMessage()]);
            return back()->with('error', 'Error generating resume: '.$e->getMessage());
        }
    }

    /* ====================== MATCHER: CANDIDATE-FACING ENDPOINTS ====================== */

    // JSON endpoint: top-K jobs recommended for the logged-in candidate (used by candidate UI)
public function apiRecommendJobs(\Illuminate\Http\Request $request)
{
    $user = auth()->user();
    if (!$user) {
        return response()->json(['error' => 'unauthorized'], 401);
    }

    // ensure candidate exists in matcher (non-blocking)
    $this->matcherUpsertCandidateSilently($user);

    // ---- normalize candidate prefs/skills once ----
    $rawPref = (string) (
    $user->preferred_job_role
    ?? $user->preferred_role
    ?? $user->target_role
    ?? $user->desired_role
    ?? ''
);

    $lpref = strtolower(trim(preg_replace('/\s+/u', ' ', $rawPref)));

    $userSkillsRaw = (string)($user->additional_skills ?? '');
    $userSkillsArr = array_values(array_unique(array_filter(array_map(
        fn($s) => mb_strtolower(trim($s), 'UTF-8'),
        preg_split('/[,;\n]+/', $userSkillsRaw) ?: []
    ))));

    // skill-overlap scoring (when preferred role is set)
    $scoreFn = function (?string $jobTitle, ?string $jobSkills) use ($lpref, $userSkillsArr): int {
        $t = mb_strtolower((string)$jobTitle, 'UTF-8');
        $contains = ($lpref !== '' && str_contains($t, $lpref));
        $exact    = ($lpref !== '' && $t === $lpref);

        // base from title match
        if ($lpref === '') {
            // no preferred role -> neutral base; let matcher score dominate later
            $base = 50;
        } else {
            $base = $exact ? 90 : ($contains ? 80 : 0); // if 0, caller will filter out anyway
        }

        // skill overlap bonus: up to +9 points, proportional to Jaccard similarity
        $jobSkillsArr = array_values(array_unique(array_filter(array_map(
            fn($s) => mb_strtolower(trim($s), 'UTF-8'),
            preg_split('/[,;\n]+/', (string)$jobSkills) ?: []
        ))));

        $bonus = 0;
        if (!empty($userSkillsArr) && !empty($jobSkillsArr)) {
            $setU = array_flip($userSkillsArr);
            $inter = 0;
            foreach ($jobSkillsArr as $s) {
                if (isset($setU[$s])) $inter++;
            }
            $union = count($userSkillsArr) + count($jobSkillsArr) - $inter;
            if ($union > 0) {
                $jacc = $inter / $union;           // 0..1
                $bonus = (int) round($jacc * 9);   // 0..9
            }
        }

        $pct = min(99, max(0, $base + $bonus));
        return $pct;
    };

    $t0 = microtime(true);

    try {
        $base = $this->resolveMatcherBase();
        $k    = max(1, min((int)$request->query('k', 10), 50));
        $url  = rtrim($base, '/') . '/recommend/jobs/' . urlencode((string)$user->id) . '?k=' . $k;

        $resp = \Illuminate\Support\Facades\Http::timeout(20)->get($url);

        // latency metric
        try {
            $elapsedMs = (int) round((microtime(true) - $t0) * 1000);
            \App\Services\AiAnalytics::recordLatency('matcher.recommend_jobs', $elapsedMs);
        } catch (\Throwable $__) {}

        $rows = [];
        if ($resp->successful()) {
            $rows = (array)($resp->json('results') ?? []);
        } else {
            \Log::warning('Matcher recommend jobs failed', [
                'status' => $resp->status(),
                'body'   => \Illuminate\Support\Str::limit($resp->body() ?? '', 300),
            ]);
        }

        // exclude hired/accepted
        $alreadyHiredIds = \App\Models\JobApplication::where('user_id', $user->id)
            ->whereIn('status', ['hired','accepted'])
            ->pluck('job_id')->filter()->values()->all();

        if (!empty($alreadyHiredIds)) {
            $rows = array_values(array_filter($rows, function ($r) use ($alreadyHiredIds) {
                $raw = (string)($r['job_id'] ?? $r['id'] ?? '');
                $jid = (int) preg_replace('/\D+/', '', $raw);
                return $jid && !in_array($jid, $alreadyHiredIds, true);
            }));
        }

        // collect ids
        $jobIds = collect($rows)->map(function ($r) {
                $raw = (string)($r['job_id'] ?? $r['id'] ?? '');
                if ($raw === '') return 0;
                if (is_numeric($raw)) return (int)$raw;
                $digits = preg_replace('/\D+/', '', $raw);
                return $digits !== '' ? (int)$digits : 0;
            })
            ->filter()->unique()->values();

        $results = [];

        if ($jobIds->isNotEmpty()) {
            $jobs = \App\Models\JobPost::whereIn('id', $jobIds->all())->get([
    'id','job_title','company_name','skills',
    'salary_min','salary_max','salary_period',
    'city','state','country','created_at','status',
    'experience_years','languages',      // <-- add these
])->keyBy('id');

            foreach ($rows as $r) {
                $rawId = (string)($r['job_id'] ?? $r['id'] ?? '');
                $jid   = (int) preg_replace('/^job-/', '', $rawId);
                if (!$jid) continue;

                $job = $jobs->get($jid);
                if (!$job) continue;
                if (strtolower((string)$job->status) !== 'active') continue;

                // HARD GATE: if preferred role set, require title contains role
                if ($lpref !== '') {
                    $t = mb_strtolower((string)$job->job_title, 'UTF-8');
                    if ($t === '' || !str_contains($t, $lpref)) continue;
                }


                \Log::info('HEURISTIC DEBUG', [
    'jid'   => $jid,
    'title' => $job->job_title,
    'match_percent' => $pct ?? null,
]);
                // Use the same heuristic everywhere so Dashboard == Browse All
                $pct = $this->computeHeuristicPercent($user, $job);

                $skills = [];
                if (!empty($job->skills)) {
                    $skills = array_slice(
                        array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', (string)$job->skills)))),
                        0, 4
                    );
                }

                $per = (string)($job->salary_period ?? '');
                $min = is_null($job->salary_min) ? null : number_format((float)$job->salary_min, 0);
                $max = is_null($job->salary_max) ? null : number_format((float)$job->salary_max, 0);
                $salaryText = null;
                if ($min && $max)      $salaryText = "{$min} – {$max}" . ($per ? " {$per}" : '');
                elseif ($min)          $salaryText = "{$min}" . ($per ? " {$per}" : '');
                elseif ($max)          $salaryText = "{$max}" . ($per ? " {$per}" : '');

                $results[] = [
                    'id'            => $jid,
                    'title'         => $job->job_title ?? 'Job',
                    'company'       => $job->company_name ?? '',
                    'location'      => collect([$job->city, $job->state, $job->country])->filter()->implode(', '),
                    'skills'        => $skills,
                    'salary_min'    => $job->salary_min,
                    'salary_max'    => $job->salary_max,
                    'salary_period' => $job->salary_period,
                    'salary_text'   => $salaryText,
                    'created_at'    => optional($job->created_at)->toDateString(),
                    'match_percent' => $pct,
                ];
            }
        }

        // fallback: DB search strictly by preferred role title (only if pref is set)
        if (empty($results) && $lpref !== '') {
            $fallback = \App\Models\JobPost::query()
                ->whereRaw("LOWER(status) = 'active'")
                ->whereRaw('LOWER(job_title) LIKE ?', ['%'.$lpref.'%'])
                ->orderByDesc('created_at')
                ->limit(max(5, (int)$request->query('k', 10)))
                ->get([
                    'id','job_title','company_name','skills',
                    'salary_min','salary_max','salary_period',
                    'city','state','country','created_at'
                ]);

            foreach ($fallback as $job) {
                $skills = [];
                if (!empty($job->skills)) {
                    $skills = array_slice(
                        array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', (string)$job->skills)))),
                        0, 4
                    );
                }

                $per = (string)($job->salary_period ?? '');
                $min = is_null($job->salary_min) ? null : number_format((float)$job->salary_min, 0);
                $max = is_null($job->salary_max) ? null : number_format((float)$job->salary_max, 0);
                $salaryText = null;
                if ($min && $max)      $salaryText = "{$min} – {$max}" . ($per ? " {$per}" : '');
                elseif ($min)          $salaryText = "{$min}" . ($per ? " {$per}" : '');
                elseif ($max)          $salaryText = "{$max}" . ($per ? " {$per}" : '');

                $pct = $this->computeHeuristicPercent($user, $job);

                $results[] = [
                    'id'            => $job->id,
                    'title'         => (string)$job->job_title,
                    'company'       => $job->company_name ?? '',
                    'location'      => collect([$job->city, $job->state, $job->country])->filter()->implode(', '),
                    'skills'        => $skills,
                    'salary_min'    => $job->salary_min,
                    'salary_max'    => $job->salary_max,
                    'salary_period' => $job->salary_period,
                    'salary_text'   => $salaryText,
                    'created_at'    => optional($job->created_at)->toDateString(),
                    'match_percent' => $pct,
                ];
            }
        }

        // final sort: score desc, then recency
        usort($results, function($a,$b){
            $ds = (int)($b['match_percent'] ?? -1) - (int)($a['match_percent'] ?? -1);
            if ($ds !== 0) return $ds;
            return strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? ''));
        });

        // analytics-one consolidated line
        try {
    $elapsedMs = (int) round((microtime(true) - $t0) * 1000);
    $shown = is_array($results) ? count($results) : 0;

    $vals = array_values(array_filter(array_map(
        fn($r) => is_numeric($r['match_percent'] ?? null) ? (float)$r['match_percent'] : null,
        $results
    )));
    $avgPct = count($vals) ? (array_sum($vals) / count($vals)) : null;

    \App\Services\AiAnalytics::recordSummary('recommend_jobs', $elapsedMs, $shown, $avgPct);
} catch (\Throwable $__) {}

        return response()
            ->json(['results' => $results], 200)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');

    } catch (\Throwable $e) {
        \Log::error('Matcher recommend jobs exception', ['err' => $e->getMessage()]);
        return response()->json(['results' => []], 200);
    }
}

public function browseRecommendations(\Illuminate\Http\Request $request)
{
    $user = auth()->user();
    if (!$user) {
        return redirect()->route('login')->withErrors('Please log in first.');
    }

    // best-effort: make sure candidate exists in matcher
    $this->matcherUpsertCandidateSilently($user);

    // ---- 1) pull from matcher (no gating here) ------------------------------
    $rows = [];
    try {
        $base = $this->resolveMatcherBase();
        $k    = 50; // FastAPI caps k<=50
        $url  = rtrim($base, '/').'/recommend/jobs/'.urlencode((string)$user->id).'?k='.$k;

        $resp = \Illuminate\Support\Facades\Http::timeout(20)->get($url);
        if ($resp->successful()) {
            $rows = (array)($resp->json('results') ?? []);
        } else {
            \Log::warning('browseRecommendations: matcher request failed', [
                'status' => $resp->status(),
                'body'   => \Illuminate\Support\Str::limit($resp->body() ?? '', 300),
            ]);
        }
    } catch (\Throwable $e) {
        \Log::error('browseRecommendations exception', ['err' => $e->getMessage()]);
    }

    // nothing from matcher? render empty nicely
    if (empty($rows)) {
        return view('candidates.recommendations', [
            'results'   => [],
            'filters'   => [
                'role'    => (string)$request->query('role', ''),
                'country' => (string)$request->query('country', ''),
                'min'     => $request->query('min'),
                'max'     => $request->query('max'),
            ],
            'countries' => config('countries', []),
        ]);
    }

    // ---- 2) collect ids (preserve order) ------------------------------------
    $jobIds = collect($rows)
        ->map(function ($r) {
            $raw = (string)($r['job_id'] ?? $r['id'] ?? '');
            if ($raw === '') return 0;
            if (is_numeric($raw)) return (int)$raw;
            $digits = preg_replace('/\D+/', '', $raw);
            return $digits !== '' ? (int)$digits : 0;
        })
        ->filter()
        ->unique()
        ->values();

    if ($jobIds->isEmpty()) {
        return view('candidates.recommendations', [
            'results'   => [],
            'filters'   => [
                'role'    => (string)$request->query('role', ''),
                'country' => (string)$request->query('country', ''),
                'min'     => $request->query('min'),
                'max'     => $request->query('max'),
            ],
            'countries' => config('countries', []),
        ]);
    }

    // ---- 3) load job details (NO hard filter in SQL) ------------------------
    $jobs = \App\Models\JobPost::whereIn('id', $jobIds->all())->get([
        'id','job_title','company_name','skills',
        'salary_min','salary_max','salary_period',
        'city','state','country','created_at','status','languages','experience_years'
    ])->keyBy('id');

    // acceptable statuses (soft filter in PHP; DOES NOT kill unknown/null)
    $okStatuses = ['active','open','published','approved','live'];

    // ---- build list ONCE per unique job id; same heuristic as dashboard
$items = [];
$hideStatuses = ['closed','inactive','archived','deleted','expired','filled','draft'];

foreach ($jobIds as $jid) {
    $jid = (int)$jid;
    $job = $jobs->get($jid);
    if (!$job) continue;

    $st = strtolower(trim((string)($job->status ?? '')));
    if ($st !== '' && in_array($st, $hideStatuses, true)) {
        continue; // hide closed/draft/etc.
    }

    $pct = $this->computeHeuristicPercent($user, $job);

    $skills = [];
    if (!empty($job->skills)) {
        $skills = array_slice(
            array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', (string)$job->skills)))),
            0, 6
        );
    }

    $items[] = [
        'id'            => $job->id,
        'title'         => $job->job_title ?? 'Job',
        'company'       => $job->company_name ?? '',
        'skills'        => $skills,
        'salary_min'    => $job->salary_min,
        'salary_max'    => $job->salary_max,
        'salary_period' => $job->salary_period,
        'city'          => $job->city,
        'state'         => $job->state,
        'country'       => $job->country,
        'location'      => collect([$job->city, $job->state, $job->country])->filter()->implode(', '),
        'created_at'    => optional($job->created_at)->toDateString(),
        'status'        => $job->status,
        'match_percent' => $pct,
    ];
}

    // --- Fallback: ensure candidate's preferred role jobs are also visible ---
$rawPref = (string) (
    $user->preferred_job_role
    ?? $user->preferred_role
    ?? $user->target_role
    ?? $user->desired_role
    ?? ''
);
$lpref = strtolower(trim(preg_replace('/\s+/u', ' ', $rawPref)));

if ($lpref !== '') {
    $presentIds = collect($items)->pluck('id')->filter()->map(fn($v)=>(int)$v)->all();

    $fallbackJobs = \App\Models\JobPost::query()
        ->whereRaw("LOWER(status) = 'active'")
        ->whereRaw('LOWER(job_title) LIKE ?', ['%'.$lpref.'%'])
        ->orderByDesc('created_at')
        ->limit(30)
        ->get([
            'id','job_title','company_name','skills',
            'salary_min','salary_max','salary_period',
            'city','state','country','created_at','status',
            'experience_years','languages'
        ]);

    foreach ($fallbackJobs as $job) {
        if (in_array((int)$job->id, $presentIds, true)) continue;

        $skills = [];
        if (!empty($job->skills)) {
            $skills = array_slice(
                array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', (string)$job->skills)))),
                0, 6
            );
        }

        $pct = $this->computeHeuristicPercent($user, $job);

        $items[] = [
            'id'            => $job->id,
            'title'         => $job->job_title ?? 'Job',
            'company'       => $job->company_name ?? '',
            'skills'        => $skills,
            'salary_min'    => $job->salary_min,
            'salary_max'    => $job->salary_max,
            'salary_period' => $job->salary_period,
            'city'          => $job->city,
            'state'         => $job->state,
            'country'       => $job->country,
            'location'      => collect([$job->city, $job->state, $job->country])->filter()->implode(', '),
            'created_at'    => optional($job->created_at)->toDateString(),
            'status'        => $job->status,
            'match_percent' => $pct,
        ];
    }
}

    // ---- 5) apply optional filters from query string ------------------------
    $roleQ    = strtolower(trim((string)$request->query('role', '')));
    $countryQ = strtolower(trim((string)$request->query('country', '')));
    if (preg_match('/\(([A-Za-z]{2,3})\)\s*$/', $countryQ, $m)) {
        $countryCode = strtolower($m[1]);
    } else {
        $countryCode = null;
    }
    $minQ = $request->query('min');
    $maxQ = $request->query('max');

    $filtered = array_values(array_filter($items, function ($it) use ($roleQ, $countryQ, $countryCode, $minQ, $maxQ) {
        // role matches title or skills
        if ($roleQ !== '') {
            $title = strtolower((string)($it['title'] ?? ''));
            $skillStr = strtolower(implode(' ', (array)($it['skills'] ?? [])));
            if (!str_contains($title, $roleQ) && !str_contains($skillStr, $roleQ)) {
                return false;
            }
        }

        // country by name or code
        if ($countryQ !== '') {
            $jobCountry = strtolower((string)($it['country'] ?? ''));
            $byName = ($jobCountry !== '' && str_contains($jobCountry, $countryQ));
            $byCode = false;
            if ($countryCode) {
                $codes = array_change_key_case(config('countries', []), CASE_LOWER);
                $byCode = isset($codes[$countryCode]) && (
                    $jobCountry === strtolower($codes[$countryCode]) || str_contains($jobCountry, strtolower($codes[$countryCode]))
                );
            }
            if (!$byName && !$byCode) return false;
        }

        // salary
        if ($minQ !== null || $maxQ !== null) {
            $min = $it['salary_min'] ?? null;
            $max = $it['salary_max'] ?? null;
            if ($min === null && $max === null) return true; // let pass if job has no salary
            $comp = $min !== null ? (float)$min : (float)$max;
            if ($minQ !== null && $comp < (float)$minQ) return false;
            if ($maxQ !== null && $comp > (float)$maxQ) return false;
        }

        return true;
    }));

    // ---- 6) sort: highest match first, then newest --------------------------
    usort($filtered, function ($a, $b) {
        $sa = (int)($a['match_percent'] ?? -1);
        $sb = (int)($b['match_percent'] ?? -1);
        if ($sb !== $sa) return $sb <=> $sa;
        return strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? ''));
    });

    return view('candidates.recommendations', [
        'results'   => $filtered,
        'filters'   => [
            'role'    => (string)$request->query('role', ''),
            'country' => (string)$request->query('country', ''),
            'min'     => $minQ,
            'max'     => $maxQ,
        ],
        'countries' => config('countries', []),
    ]);
}

private function computeHeuristicPercent(\App\Models\User $user, \App\Models\JobPost $job): int
{
    // ----- candidate normalized -----
    $candSkills = collect(preg_split('/[,\n]+/', (string)($user->additional_skills ?? ''), -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn($s) => strtolower(trim($s)))->filter()->unique();

    $candLangs = collect(preg_split('/[,\n]+/', (string)($user->languages_known ?? ''), -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn($s) => strtolower(trim($s)))->filter()->unique();

    $candCountry = strtolower(trim((string)($user->country ?? '')));

    $candExpYears = is_numeric($user->total_work_experience ?? null)
        ? max(0.0, round(((float)$user->total_work_experience) / 12.0, 1)) // months→years if you store months
        : null;

    $pref = strtolower(trim((string)($user->preferred_job_role ?? '')));

    // ----- job normalized -----
    $jobSkills = collect(preg_split('/[,\n]+/', (string)($job->skills ?? ''), -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn($s) => strtolower(trim($s)))->filter()->unique();

    $jobTitle   = strtolower(trim((string)($job->job_title ?? '')));
    $jobCountry = strtolower(trim((string)($job->country ?? '')));

    // ----- weights -----
    // keep same total = 100 but remove “free points” baselines
    $W_SKILL = 60.0;
    $W_EXP   = 25.0;
    $W_LOC   = 10.0;
    $W_LANG  = 5.0;

    // skills (0..60)
    $skillScore = 0.0;
    if ($jobSkills->isNotEmpty() && $candSkills->isNotEmpty()) {
        $overlap = $jobSkills->intersect($candSkills)->count();
        $skillScore = ($overlap / max(1, $jobSkills->count())) * $W_SKILL;
    }

    // experience (0..25)
    $expScore = 0.0;
    $reqYears = is_numeric($job->experience_years ?? null) ? (float)$job->experience_years : null;
    if ($reqYears !== null && $candExpYears !== null && $reqYears > 0) {
        $expScore = min(1.0, $candExpYears / $reqYears) * $W_EXP;
    }

    // location (0..10)
    $locScore = 0.0;
    if ($jobCountry !== '' && $candCountry !== '' && $jobCountry === $candCountry) {
        $locScore = $W_LOC;
    }

    // languages (0..5)
    $langScore = 0.0;
    $jobLangs = collect(preg_split('/[,\n]+/', (string)($job->languages ?? ''), -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn($s) => strtolower(trim($s)))->filter()->unique();
    if ($jobLangs->isNotEmpty() && $candLangs->isNotEmpty() && $jobLangs->intersect($candLangs)->isNotEmpty()) {
        $langScore = $W_LANG;
    }

    // base total without any freebies
    $total = $skillScore + $expScore + $locScore + $langScore;

    // preferred-title alignment penalty/bonus
    if ($pref !== '') {
        if ($jobTitle === $pref) {
            $total = min(100.0, $total + 8.0);          // exact match bonus
        } elseif (str_contains($jobTitle, $pref)) {
            $total = min(100.0, $total + 4.0);          // partial bonus
        } else {
            $total = max(0.0, $total * 0.60);           // mismatch penalty
        }
    }

    return (int) round(min(100.0, max(0.0, $total)));
}

    // JSON helper: return this candidate’s match score for a given jobId (optional, for job cards)
    public function apiMyMatchForJob(Request $request, $jobId)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['error' => 'unauthorized'], 401);

        try {
            $base = $this->resolveMatcherBase();
            $k = max(1, min((int)$request->query('k', 10), 50));
            $url = rtrim($base, '/').'/recommend/candidates/'.urlencode((string)$jobId).'?k='.$k;

            $resp = Http::timeout(20)->get($url);
            if (!$resp->successful()) {
                return response()->json(['score' => null], 200);
            }
            $data = $resp->json();
            $score = null;
            if (isset($data['results']) && is_array($data['results'])) {
                foreach ($data['results'] as $row) {
                    if ((string)($row['cand_id'] ?? '') === (string)$user->id) {
                        $score = $row['score'] ?? null;
                        break;
                    }
                }
            }
            return response()->json(['score' => $score], 200);
        } catch (\Throwable $e) {
            Log::error('Matcher my score exception', ['err' => $e->getMessage()]);
            return response()->json(['score' => null], 200);
        }
    }

    // Optional: manual upsert trigger for this candidate (AJAX call if needed)
    public function matcherUpsertSelf(Request $request)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['ok' => false, 'error' => 'unauthorized'], 401);

        try {
            $ok = $this->matcherUpsertCandidateSilently($user);
            return response()->json(['ok' => $ok], 200);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /* ====================== INTERNAL: MATCHER HELPERS ====================== */

    private function resolveMatcherBase(): string
    {
        // Prefer config/services.php ('matcher' => ['url' => 'http://host:8012'])
        // Fallback to env MATCHER_API_URL (just base like http://127.0.0.1:8012)
        $base = config('services.matcher.url') ?: env('MATCHER_API_URL', 'https://psychological-criterion-territories-metres.trycloudflare.com');
        return rtrim($base, '/');
    }

    // Non-blocking upsert to matcher (called after store/update and before recommendations)
    private function matcherUpsertCandidateSilently($user): bool
    {
        try {
            $base = $this->resolveMatcherBase();
            $url  = rtrim($base, '/').'/candidates/upsert';
            $payload = $this->buildMatcherCandidatePayload($user);
            $resp = Http::timeout(15)->post($url, $payload);
            if (!$resp->successful()) {
                Log::warning('Matcher upsert failed', ['status' => $resp->status(), 'body' => Str::limit($resp->body() ?? '', 300)]);
                return false;
            }
            return true;
        } catch (\Throwable $e) {
            Log::error('Matcher upsert exception', ['err' => $e->getMessage()]);
            return false;
        }
    }

private function buildMatcherCandidatePayload(\App\Models\User $user): array
{
    // roles
    $roles = [];
    if (!empty($user->preferred_job_role) && strcasecmp($user->preferred_job_role, 'NA') !== 0) {
        $roles[] = (string)$user->preferred_job_role;
    }

    // skills
    $skills = [];
    if (!empty($user->additional_skills) && strcasecmp($user->additional_skills, 'NA') !== 0) {
        $skills = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', (string)$user->additional_skills))));
    }

    // licenses / certs (+ driving license flag)
    $licenses = [];
    if (!empty($user->other_languages_and_certifications) && strcasecmp($user->other_languages_and_certifications, 'NA') !== 0) {
        $licenses = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', (string)$user->other_languages_and_certifications))));
    }
    if (!empty($user->driving_license) && strcasecmp($user->driving_license, 'NA') !== 0) {
        $licenses[] = 'Driving License';
    }

    // languages (merge both fields, de-dup)
    $langList = [];
    foreach ([(string)($user->languages_known ?? ''), (string)($user->other_languages_and_certifications ?? '')] as $src) {
        if ($src !== '' && strcasecmp($src, 'NA') !== 0) {
            foreach (array_map('trim', preg_split('/[,\\n]+/', $src)) as $p) {
                if ($p !== '') $langList[] = $p;
            }
        }
    }
    $languages = array_values(array_unique($langList));

    // experience: matcher requires an INTEGER number of years
$months   = (int)($user->total_work_experience ?? 0);
$expYears = $months > 0 ? floor($months / 12) : 0;   // must be integer

    // location
    $location = collect([$user->tehsil, $user->district])->filter()->implode(', ');

    // ---- Synthesize resume_text exactly like candidate side ----
    $resumeTextBits = [];
    if (!empty($roles))    $resumeTextBits[] = 'Roles: '.implode(', ', $roles);
    if (!empty($skills))   $resumeTextBits[] = 'Skills: '.implode(', ', $skills);
    if (!empty($licenses)) $resumeTextBits[] = 'Licenses: '.implode(', ', $licenses);
    if (!empty($languages))$resumeTextBits[] = 'Languages: '.implode(', ', $languages);
    if (!empty($user->national_work_experience_details))     $resumeTextBits[] = (string)$user->national_work_experience_details;
    if (!empty($user->international_work_experience_details))$resumeTextBits[] = (string)$user->international_work_experience_details;
    $resume_text = trim(implode(' | ', array_filter($resumeTextBits)));

    return [
        'id'               => (string)$user->id,
        'roles'            => $roles,
        'skills'           => $skills,
        'licenses'         => $licenses,
        'languages'        => $languages,
        'experience_years' => $expYears,
        'location'         => $location,
        'resume_text'      => $resume_text,   // ← previously null
        'expected_salary'  => null,
    ];
}
    /* ====================== RESUME API HELPERS ====================== */

private function resolveResumeEndpoint(): string
{
    $base = config('services.resume.url') ?: env('RESUME_API_URL', 'http://127.0.0.1:8001');
    $base = rtrim($base, '/');

    $path = parse_url($base, PHP_URL_PATH) ?: '';
    if (preg_match('~/(generate[_-]resume)$~i', $path)) {
        return $base;
    }

    $scheme   = parse_url($base, PHP_URL_SCHEME) ?: 'http';
    $host     = parse_url($base, PHP_URL_HOST);
    $port     = parse_url($base, PHP_URL_PORT);
    $hostOnly = $host ? $scheme.'://'.$host.($port?":$port":'') : $base;

    return $hostOnly.'/generate_resume';
}

private function isPdfResponse($resp): bool
{
    $ct = strtolower($resp->header('content-type') ?? '');
    return $resp->successful() && str_contains($ct, 'application/pdf');
}

private function sanitizeField($value): string
{
    $s = trim((string)($value ?? ''));
    if ($s === '' || strcasecmp($s, 'NA') === 0) {
        return '';
    }
    return $s;
}

/* ====================== MAPPERS ====================== */

private function mapEducation($user): array
{
    $items = [];
    if (!empty($user->qualification) && strcasecmp($user->qualification, 'NA') !== 0) {
        $items[] = $user->qualification;
    }
    if (!empty($user->graduation_post_graduation_details) && strcasecmp($user->graduation_post_graduation_details, 'NA') !== 0) {
        $items[] = $user->graduation_post_graduation_details;
    }
    return array_map(fn($x) => ['degree' => $x], $items);
}

private function mapExperience($user): array
{
    $points = [];
    if (!empty($user->national_work_experience_details) && strcasecmp($user->national_work_experience_details, 'NA') !== 0) {
        $points[] = $user->national_work_experience_details;
    }
    if (!empty($user->international_work_experience_details) && strcasecmp($user->international_work_experience_details, 'NA') !== 0) {
        $points[] = $user->international_work_experience_details;
    }

    return [[
        'role'    => $this->sanitizeField($user->preferred_job_role) ?: 'Worker',
        'company' => '',
        'from'    => '',
        'to'      => '',
        'summary' => $points ?: null,
    ]];
}

private function mapProjects($user): array
{
    // extend later if you add projects to user
    return [];
}

private function mapSkills($user): array
{
    $s = trim($user->additional_skills ?? '');
    if ($s === '' || strcasecmp($s, 'NA') === 0) return [];
    return array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $s))));
}

private function mapCerts($user): array
{
    $s = trim($user->other_languages_and_certifications ?? '');
    if ($s === '' || strcasecmp($s, 'NA') === 0) return [];
    return array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $s))));
}

/* ====================== TEXTAREA HELPERS ====================== */

private function educationToTextarea($user): string
{
    $lines = [];
    if (!empty($user->qualification) && strcasecmp($user->qualification, 'NA') !== 0) {
        $lines[] = $user->qualification;
    }
    if (!empty($user->graduation_post_graduation_details) && strcasecmp($user->graduation_post_graduation_details, 'NA') !== 0) {
        $lines[] = $user->graduation_post_graduation_details;
    }
    return implode("\n", $lines);
}

private function experienceToTextarea($user): string
{
    $lines = [];
    if (!empty($user->national_work_experience_details) && strcasecmp($user->national_work_experience_details, 'NA') !== 0) {
        $lines[] = $user->national_work_experience_details;
    }
    if (!empty($user->international_work_experience_details) && strcasecmp($user->international_work_experience_details, 'NA') !== 0) {
        $lines[] = $user->international_work_experience_details;
    }
    return implode("\n", $lines);
}

/* ====================== PAYLOAD BUILDERS ====================== */

private function buildPayloadFromUser($user): array
{
    $fullName = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
    if ($fullName === '' || strcasecmp($fullName, 'na') === 0) {
        $fullName = 'Candidate';
    }

    $dob = $user->date_of_birth ? Carbon::parse($user->date_of_birth)->format('Y-m-d') : null;

    return [
        'name'           => $fullName,
        'date_of_birth'  => $dob,
        'phone'          => $this->sanitizeField($user->mobile_number),
        'email'          => $this->sanitizeField($user->email ?? $user->email_id),
        'address'        => trim(implode(' ', array_filter([
            $this->sanitizeField($user->district),
            $this->sanitizeField($user->tehsil),
            $this->sanitizeField($user->detail_address_for_communication),
        ]))),
        'job_target'     => $this->sanitizeField($user->preferred_job_role),
        'education'      => $this->mapEducation($user),
        'experience'     => $this->mapExperience($user),
        'projects'       => $this->mapProjects($user),
        'skills'         => $this->mapSkills($user),
        'certifications' => $this->mapCerts($user),
        'lang'           => 'en',
    ];
}

private function prefillFormFromUser($user): array
{
    $fullName = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
    if ($fullName === '' || strcasecmp($fullName, 'na') === 0) {
        $fullName = '';
    }

    $dob = $user->date_of_birth ? Carbon::parse($user->date_of_birth)->format('Y-m-d') : '';

    return [
        'name'           => $fullName,
        'date_of_birth'  => $dob,
        'phone'          => $this->sanitizeField($user->mobile_number),
        'email'          => $this->sanitizeField($user->email ?? $user->email_id),
        'address'        => trim(implode(' ', array_filter([
            $this->sanitizeField($user->district),
            $this->sanitizeField($user->tehsil),
            $this->sanitizeField($user->detail_address_for_communication),
        ]))),
        'job_target'     => $this->sanitizeField($user->preferred_job_role),
        'skills'         => $this->sanitizeField($user->additional_skills),
        'education_text' => $this->educationToTextarea($user),
        'experience_text'=> $this->experienceToTextarea($user),
        'projects_text'  => '',
        'certs_text'     => $this->sanitizeField($user->other_languages_and_certifications),
        'lang'           => 'en',
    ];
}

private function formFromRequest(Request $r, $user): array
{
    return [
        'name'           => $this->sanitizeField($r->input('name', '')),
        'date_of_birth'  => trim($r->input('date_of_birth', '')),
        'phone'          => $this->sanitizeField($r->input('phone', '')),
        'email'          => $this->sanitizeField($r->input('email', '')),
        'address'        => $this->sanitizeField($r->input('address', '')),
        'job_target'     => $this->sanitizeField($r->input('job_target', '')),
        'skills'         => $this->sanitizeField($r->input('skills', '')),
        'education_text' => $this->sanitizeField($r->input('education_text', '')),
        'experience_text'=> $this->sanitizeField($r->input('experience_text', '')),
        'projects_text'  => $this->sanitizeField($r->input('projects_text', '')),
        'certs_text'     => $this->sanitizeField($r->input('certs_text', '')),
        'lang'           => in_array($r->input('lang'), ['en','hi']) ? $r->input('lang') : 'en',
    ];
}

private function buildPayloadFromForm(array $form): array
{
    $splitLines = function(string $s): array {
        if ($s === '') return [];
        $arr = preg_split('/\r\n|\r|\n/', $s);
        return array_values(array_filter(array_map('trim', $arr), fn($x) => $x !== '' && strcasecmp($x, 'NA') !== 0));
    };

    $education = array_map(fn($line) => ['degree' => $line], $splitLines($form['education_text'] ?? ''));

    $expBullets = $splitLines($form['experience_text'] ?? '');
    $experience = [[
        'role'    => $form['job_target'] ?: 'Worker',
        'company' => '',
        'from'    => '',
        'to'      => '',
        'summary' => $expBullets ?: null,
    ]];

    $projBullets = $splitLines($form['projects_text'] ?? '');
    $projects = !empty($projBullets) ? [['title' => 'Projects', 'points' => $projBullets]] : [];

    $skills = [];
    if (!empty($form['skills']) && strcasecmp($form['skills'], 'NA') !== 0) {
        $skills = array_values(array_filter(array_map('trim', preg_split('/[,\\n]+/', $form['skills']))));
    }

    $certs = $splitLines($form['certs_text'] ?? '');

    $dob = trim($form['date_of_birth'] ?? '') ?: null;

    return [
        'name'           => $form['name'] !== '' ? $form['name'] : 'Candidate',
        'date_of_birth'  => $dob,
        'phone'          => $form['phone'] ?? '',
        'email'          => $form['email'] ?? '',
        'address'        => $form['address'] ?? '',
        'job_target'     => $form['job_target'] ?? '',
        'education'      => $education,
        'experience'     => $experience,
        'projects'       => $projects,
        'skills'         => $skills,
        'certifications' => $certs,
        'lang'           => $form['lang'] ?? 'en',
    ];
}

private function generateAndStorePreview(array $form, $user): ?string
{
    try {
        $endpoint = $this->resolveResumeEndpoint();
        $payload  = $this->buildPayloadFromForm($form);

        $resp = Http::timeout(60)->accept('application/pdf')->asJson()->post($endpoint, $payload);
        if (!$this->isPdfResponse($resp)) {
            Log::error('Resume API error (preview)', [
                'endpoint' => $endpoint, 'status' => $resp->status(),
                'ct' => $resp->header('content-type'), 'body' => Str::limit($resp->body() ?? '', 600),
            ]);
            return null;
        }

        $bytes = $resp->body();
        $path  = 'previews/resume_'.$user->id.'.pdf';
        Storage::disk('public')->put($path, $bytes);

        return asset('storage/'.$path).'?t='.time(); // cache-buster
    } catch (\Throwable $e) {
        Log::error('Resume preview exception', ['err' => $e->getMessage()]);
        return null;
    }
}
    /* ====================== PROFILE UPDATE (OPTIONAL) ====================== */

   public function updateProfile(Request $request)
{
    $user = auth()->user();

    // 1) Validate inputs (tight file rules)
    $validated = $request->validate([
        // text fields (add more as you need)
        'first_name'                     => 'nullable|string|max:255',
        'middle_name'                    => 'nullable|string|max:255',
        'last_name'                      => 'nullable|string|max:255',
        'email'                          => 'nullable|email',
        'mobile_number'                  => 'nullable|string|max:20',
        'whatsapp_number'                => 'nullable|string|max:20',
        'gender'                         => 'nullable|string|max:20',
        'date_of_birth'                  => 'nullable|date',
        'height_in_cms'                  => 'nullable|numeric|min:0|max:300',
        'district'                       => 'nullable|string|max:255',
        'tehsil'                         => 'nullable|string|max:255',
        'pincode'                        => 'nullable|string|max:20',
        'detail_address_for_communication'=> 'nullable|string|max:2000',
        'address_of_candidate'           => 'nullable|string|max:2000',
        'passport'                       => 'nullable|string|max:50',
        'aadhaar_details'                => 'nullable|string|max:20',
        'driving_license'                => 'nullable|string|max:50',
        'license_details'                => 'nullable|string|max:500',
        'qualification'                  => 'nullable|string|max:255',
        'graduation_post_graduation_details' => 'nullable|string|max:1000',
        'previous_work_experience'       => 'nullable|string|max:50',
        'total_work_experience'          => 'nullable|numeric|min:0|max:600',
        'national_work_experience_details'=> 'nullable|string|max:2000',
        'international_work_experience_details'=> 'nullable|string|max:2000',
        'languages_known'                => 'nullable|string|max:2000',
        'other_languages_and_certifications'=> 'nullable|string|max:2000',
        'preferred_job_role'             => 'nullable|string|max:255',
        'additional_skills'              => 'nullable|string|max:2000',
        'tvl_lv_national'                => 'nullable|numeric|min:0|max:10',
        'tvl_lv_international'           => 'nullable|numeric|min:0|max:10',
        'tvl_hv_national'                => 'nullable|numeric|min:0|max:10',
        'tvl_hv_international'           => 'nullable|numeric|min:0|max:10',

        // files
        'profile_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=200,min_height=200',
        'resume_file'            => 'nullable|mimes:pdf|max:5120',
        'passport_copy'          => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'visa_or_work_permit'    => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'education_certificates' => 'nullable|mimes:pdf,jpg,jpeg,png|max:5120',
        'photograph'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ]);

    // 2) Fill non-file fields
    $user->fill($request->except([
        '_token',
        'profile_image',
        'resume_file',
        'passport_copy',
        'visa_or_work_permit',
        'education_certificates',
        'photograph',
    ]));

    // 3) Handle uploads (public disk so links work)
    if ($request->hasFile('profile_image')) {
        $user->profile_image = $request->file('profile_image')->store('candidates/profile', 'public');
    }
    if ($request->hasFile('resume_file')) {
        $user->resume_file = $request->file('resume_file')->store('candidates', 'public');
    }
    if ($request->hasFile('passport_copy')) {
        $user->passport_copy = $request->file('passport_copy')->store('candidates', 'public');
    }
    if ($request->hasFile('visa_or_work_permit')) {
        $user->visa_or_work_permit = $request->file('visa_or_work_permit')->store('candidates', 'public');
    }
    if ($request->hasFile('education_certificates')) {
        $user->education_certificates = $request->file('education_certificates')->store('candidates', 'public');
    }
    if ($request->hasFile('photograph')) {
        $user->photograph = $request->file('photograph')->store('candidates', 'public');
    }

    // 4) Save
    $user->save();
    // 🔄 Re-sync candidate embedding to matcher (so AI recommendations update)
    $this->matcherUpsertCandidateSilently($user);
    auth()->setUser($user->fresh());
    return redirect()
        ->route('candidates.profile')
        ->with('success', 'Profile updated successfully!');
}
    /* ====================== GENERIC TOKEN SPLITTER ====================== */

    private function splitTokens(?string $s): array
    {
        $txt = trim((string)($s ?? ''));
        if ($txt === '') return [];
        $arr = preg_split('/[,;\n]+/u', $txt);
        $out = [];
        foreach ($arr as $t) {
            $t = trim((string)$t);
            if ($t !== '' && strcasecmp($t, 'NA') !== 0) $out[] = $t;
        }
        // de-dup case-insensitively
        $uniq = [];
        foreach ($out as $t) { $uniq[mb_strtolower($t)] = $t; }
        return array_values($uniq);
    }
   public function submitGrievance(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:200',
        'message' => 'required|string',
        'priority' => 'nullable|in:low,normal,high,urgent',
    ]);

    $grievance = Grievance::create([
        'user_id'   => auth()->id(),
        'subject'   => $request->subject,
        'message'   => $request->message,
        'priority'  => $request->priority ?? 'normal',
        'status'    => 'open',
        'created_at'=> now(),
        'updated_at'=> now(),
    ]);

    return redirect()->route('candidates.profile')
    ->with('success', 'Your grievance has been submitted successfully and will be reviewed soon.');
}

public function myGrievances()
{
    $grievances = \App\Models\Grievance::where('user_id', auth()->id())
        ->orderByDesc('created_at')
        ->get();

    // was: view('candidate.my_grievances', ...)
    return view('candidates.my_grievances', compact('grievances'));
}

public function viewGrievance($id)
{
    $grievance = \App\Models\Grievance::where('user_id', auth()->id())
        ->findOrFail($id);

    // was: view('candidate.grievance_view', ...)
    return view('candidates.grievance_view', compact('grievance'));
}

/**
 * Candidate ACCEPTS the job offer
 */
public function acceptOffer(Request $request, JobApplication $application)
{
    $user = auth()->user();

    // Ensure this application belongs to the logged-in candidate
    if ($application->user_id !== $user->id) {
        abort(403, 'Unauthorized action.');
    }

    // Update final placement status
    $application->update([
        'candidate_decision' => 'accepted',
        'status' => 'placed',    // final successful placement
    ]);

    return back()->with('success', 'You have accepted the job offer.');
}

/**
 * Candidate REJECTS the job offer
 */
public function rejectOffer(Request $request, JobApplication $application)
{
    $user = auth()->user();

    // Ensure this application belongs to the logged-in candidate
    if ($application->user_id !== $user->id) {
        abort(403, 'Unauthorized action.');
    }

    $application->update([
        'candidate_decision' => 'rejected',
        'status' => 'rejected_by_candidate',
    ]);

    return back()->with('success', 'You have rejected the job offer.');
}


}
