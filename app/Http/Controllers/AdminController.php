<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\InterviewRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\Recruiter; // << Add this line
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Models\Grievance;

class AdminController extends Controller
{
    public function dashboard()
    {
        // ----- Month windows (for trend %)
        $now    = Carbon::now();
        $start  = (clone $now)->startOfMonth();
        $end    = (clone $now)->endOfMonth();
        $pStart = (clone $start)->subMonth();
        $pEnd   = (clone $end)->subMonth();

        // Count helper (guards missing created_at)
        $countMonth = function (string $table, \Closure $filter, Carbon $from, Carbon $to) {
            $q = DB::table($table);
            $filter($q);
            if (Schema::hasColumn($table, 'created_at')) {
                $q->whereBetween('created_at', [$from, $to]);
            } else {
                return null;
            }
            return (int) $q->count();
        };

        // % change helper
        $pct = function (?int $curr, ?int $prev): ?float {
            if ($curr === null || $prev === null) return null;
            if ($prev === 0) return $curr > 0 ? 100.0 : 0.0;
            return (($curr - $prev) / $prev) * 100.0;
        };

        // ===== CANDIDATES =====
        $totalCandidates = User::whereIn('role', ['user','candidate'])->count();
        $newUsersCurr = $countMonth('users', fn($q) => $q->whereIn('role',['user','candidate']), $start, $end);
        $newUsersPrev = $countMonth('users', fn($q) => $q->whereIn('role',['user','candidate']), $pStart, $pEnd);
        $candDeltaPct = $pct($newUsersCurr, $newUsersPrev);

        // ===== ACTIVE JOBS =====
        $activeJobsTotal = DB::table('job_posts')
            ->when(Schema::hasColumn('job_posts','status'), fn($q) => $q->where('status','active'))
            ->count();

        $jobFilter = function ($q) {
            if (Schema::hasColumn('job_posts','status')) $q->where('status','active');
        };
        $newActiveCurr = $countMonth('job_posts', $jobFilter, $start, $end);
        $newActivePrev = $countMonth('job_posts', $jobFilter, $pStart, $pEnd);
        $jobsDeltaPct  = $pct($newActiveCurr, $newActivePrev);

        // ===== PLACEMENTS =====
        $placementsTotal = DB::table('job_applications')
            ->when(
                Schema::hasColumn('job_applications','status'),
                fn($q) => $q->whereIn('status',['hired','selected','placed']),
                fn($q) => $q->whereRaw('1=0')
            )->count();

        $placeFilter = function ($q) {
            if (Schema::hasColumn('job_applications','status')) {
                $q->whereIn('status',['hired','selected','placed']);
            } else {
                $q->whereRaw('1=0');
            }
        };
        $placeCurr = $countMonth('job_applications', $placeFilter, $start, $end);
        $placePrev = $countMonth('job_applications', $placeFilter, $pStart, $pEnd);
        $placeDeltaPct = $pct($placeCurr, $placePrev);

        // ===== ACTIVE AGENTS =====
        if (Schema::hasTable('recruiters')) {
            $agentsTotal = DB::table('recruiters')
                ->when(Schema::hasColumn('recruiters','status'), fn($q) => $q->where('status','active'))
                ->when(!Schema::hasColumn('recruiters','status') && Schema::hasColumn('recruiters','is_verified'),
                       fn($q) => $q->where('is_verified',1))
                ->count();

            $agentFilter = function ($q) {
                if (Schema::hasColumn('recruiters','status'))           $q->where('status','active');
                elseif (Schema::hasColumn('recruiters','is_verified'))  $q->where('is_verified',1);
            };
            $agentsCurr = $countMonth('recruiters', $agentFilter, $start, $end);
            $agentsPrev = $countMonth('recruiters', $agentFilter, $pStart, $pEnd);
            $agentsDeltaPct = $pct($agentsCurr, $agentsPrev);
        } else {
            $agentsTotal = User::where('role','recruiter')->count();
            $agentsCurr  = $countMonth('users', fn($q) => $q->where('role','recruiter'), $start, $end);
            $agentsPrev  = $countMonth('users', fn($q) => $q->where('role','recruiter'), $pStart, $pEnd);
            $agentsDeltaPct = $pct($agentsCurr, $agentsPrev);
        }

        $metrics = [
            'totalCandidates' => $totalCandidates,
            'activeJobs'      => $activeJobsTotal,
            'placements'      => $placementsTotal,
            'activeAgents'    => $agentsTotal,
            'trends' => [
                'candidates' => $candDeltaPct,
                'jobs'       => $jobsDeltaPct,
                'placements' => $placeDeltaPct,
                'agents'     => $agentsDeltaPct,
            ],
        ];

        // ===== Most In-Demand Skills (label + cnt; GROUP BY safe) =====
        $skillRows = DB::table('users')
            ->selectRaw('LOWER(TRIM(preferred_job_role)) AS label, COUNT(*) AS cnt')
            ->whereIn('role', ['user','candidate'])
            ->whereNotNull('preferred_job_role')
            ->whereRaw("preferred_job_role <> ''")
            ->groupByRaw('LOWER(TRIM(preferred_job_role))')
            ->orderByDesc('cnt')
            ->limit(8)
            ->get();

        // ===== Candidate Distribution by District (subquery; GROUP BY safe) =====
        $sub = DB::table('users')
            ->selectRaw("COALESCE(NULLIF(TRIM(district), ''), 'Others') AS d")
            ->whereIn('role', ['user','candidate']);

        $districtRows = DB::query()
            ->fromSub($sub, 't')
            ->selectRaw('d AS district, COUNT(*) AS cnt')
            ->groupBy('d')
            ->orderByDesc('cnt')
            ->limit(5)
            ->get();

// ===== Platform Analytics (live from FastAPI) =====
$platform = [
    'accuracy_pct'     => null,
    'avg_response_sec' => null,
    'matches'          => null,
    'source'           => null,
];

try {
    $platform = Cache::remember('ai_metrics.dashboard', 30, function () {
        $base = rtrim(config('services.ai_metrics.url'), '/'); // e.g. http://127.0.0.1:8025
        $key  = config('services.ai_metrics.key');

        $req = Http::timeout(10);                                // ⬅️ longer timeout
    if (!empty($key)) {
        $req = $req->withHeaders(['X-Metrics-Key' => $key]);
    }

    try {
        $resp = $req->get($base . '/metrics/ai', [
            'from' => now()->subDays(30)->toDateString(),
            'to'   => now()->toDateString(),
        ]);
    } catch (\Throwable $e) {
        \Log::warning('ai_metrics http error', ['err' => $e->getMessage()]);
        return [
            'accuracy_pct'     => null,
            'avg_response_sec' => null,
            'matches'          => null,
            'source'           => 'ai_analytics http error',
        ];
    }


        if (!$resp->ok()) {
            return [
                'accuracy_pct'     => null,
                'avg_response_sec' => null,
                'matches'          => null,
                'source'           => 'ai_analytics error ' . $resp->status(),
            ];
        }

        $data = $resp->json() ?? [];
        return [
            'accuracy_pct'     => isset($data['match_accuracy'])        ? (float) $data['match_accuracy']        : null,
            'avg_response_sec' => isset($data['avg_response_time_s'])    ? (float) $data['avg_response_time_s']   : null,
            'matches'          => isset($data['matches_generated'])      ? (int)   $data['matches_generated']     : null, // ✅ add this line
            'source'           => $data['source'] ?? 'ai_analytics',
        ];
    });
} catch (\Throwable $e) {
    $platform['source'] = 'ai_analytics (unreachable)';
}

        // ===== Derive AI delta (vs last stored) + system-health labels =====
$currAcc = is_numeric($platform['accuracy_pct'] ?? null) ? (float)$platform['accuracy_pct'] : null;
$prevAcc = Cache::get('ai_metrics.prev_accuracy');
$prevAt  = Cache::get('ai_metrics.prev_accuracy_at');

$aiDelta = [
    'delta_pct'  => null,
    'delta_text' => 'n/a',
    'when_human' => $prevAt ? Carbon::parse($prevAt)->diffForHumans() : 'just now',
];

if ($currAcc !== null && is_numeric($prevAcc)) {
    $d = round($currAcc - (float)$prevAcc, 2);
    $aiDelta['delta_pct']  = $d;
    $aiDelta['delta_text'] = ($d >= 0 ? '+' : '') . number_format($d, 2) . '%';
}

// store current accuracy/time for next comparison (persist a few days)
Cache::put('ai_metrics.prev_accuracy',    $currAcc, now()->addDays(7));
Cache::put('ai_metrics.prev_accuracy_at', now(),    now()->addDays(7));

// System Health labels
$rt      = $platform['avg_response_sec'] ?? null;
$apiLbl  = 'Unknown';
if (is_numeric($rt)) {
    $rt = (float)$rt;
    if      ($rt < 0.25) $apiLbl = 'Excellent';
    elseif  ($rt < 0.50) $apiLbl = 'Good';
    elseif  ($rt < 1.00) $apiLbl = 'Fair';
    else                 $apiLbl = 'Degraded';
}
$aiLbl = ($currAcc !== null) ? 'Active' : 'Offline';

$systemHealth = [
    'api_response_label' => $apiLbl,
    'api_response_value' => $rt,
    'ai_model_label'     => $aiLbl,
    'ai_accuracy_value'  => $currAcc,
];
$reportedIssuesOpen = Grievance::where('status', 'open')->count();

    // ✅ New Section: Recent System Activity
    $recentRecruiter = Recruiter::where('status', 'approved')
        ->with('user')
        ->latest('updated_at')
        ->first();

    $bulkCandidate = User::where('role', 'user')
        ->whereDate('created_at', '>=', now()->subDays(7))
        ->selectRaw('district, COUNT(*) as total, MAX(created_at) as latest_time')
        ->groupBy('district')
        ->orderByDesc('latest_time')
        ->first();


        return view('admin.dashboard', [
            'metrics'      => $metrics,
            'districtRows' => $districtRows, // matches Blade
            'skillRows'    => $skillRows,    // matches Blade
            'aiMetricsUrl' => config('services.ai_metrics.url'),
            'platform'     => $platform,
            'aiDelta'      => $aiDelta,       // ⬅️ new
            'systemHealth' => $systemHealth,  // ⬅️ new
            'reportedIssuesOpen' => $reportedIssuesOpen,
            'recentRecruiter'      => $recentRecruiter,
            'bulkCandidate'        => $bulkCandidate,
        ]);
    }

    public function showRegisterForm()
    {
        return view('admin.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name'             => 'required|string|max:100',
            'middle_name'            => 'nullable|string|max:100',
            'last_name'              => 'required|string|max:100',
            'email'                  => 'required|email|unique:users,email',
            'mobile_number'          => 'required|string|max:15',
            'correspondence_address' => 'required|string|max:255',
            'permanent_address'      => 'required|string|max:255',
            'date_of_birth'          => 'required|date',
            'password'               => 'required|string|min:6|confirmed',
        ]);

        $admin = User::create([
            'first_name'                       => $request->first_name,
            'middle_name'                      => $request->middle_name,
            'last_name'                        => $request->last_name,
            'email'                            => $request->email,
            'mobile_number'                    => $request->mobile_number,
            'address_of_candidate'             => $request->permanent_address,
            'detail_address_for_communication' => $request->correspondence_address,
            'date_of_birth'                    => $request->date_of_birth,
            'role'                             => 'admin',
            'password'                         => Hash::make($request->password),
        ]);

        auth()->login($admin);

        return redirect()->route('admin.dashboard')->with('success', 'Admin registered successfully.');
    }

public function viewAgent($id)
{
    $recruiter = \App\Models\Recruiter::with('user')->findOrFail($id);

    return view('admin.view-recruiter', compact('recruiter'));
}


public function verifyAgents(Request $request)
{
    $q       = trim((string) $request->query('q', ''));
    $perPage = (int) $request->query('per_page', 24);
    // whitelist to prevent abuse
    $perPage = in_array($perPage, [12, 24, 36, 48], true) ? $perPage : 24;

    $recruiters = \App\Models\Recruiter::query()
        ->select(['id','agency_name','authorized_name','email','mobile_number','status','created_at'])
        ->where('status', 'pending')
        ->when($q !== '', function ($query) use ($q) {
            $like = "%{$q}%";
            $query->where(function ($qq) use ($like) {
                $qq->where('agency_name', 'like', $like)
                   ->orWhere('authorized_name', 'like', $like)
                   ->orWhere('email', 'like', $like)
                   ->orWhere('mobile_number', 'like', $like);
            });
        })
        ->orderByDesc('created_at')
        ->paginate($perPage);

    return view('admin.verify-agents', compact('recruiters'));
}


public function approveAgent($id)
{
    $recruiter = Recruiter::findOrFail($id);
    $recruiter->update(['status' => 'approved']);

    return back()->with('success', 'Recruiter approved successfully.');
}

public function rejectAgent($id)
{
    $recruiter = Recruiter::findOrFail($id);
    $recruiter->update(['status' => 'rejected']);

    return back()->with('success', 'Recruiter rejected.');
}


public function interviewRequestsIndex(\Illuminate\Http\Request $request)
{
    $term = trim((string) $request->query('q', ''));

    $q = \App\Models\InterviewRequest::query()
        ->latestFirst()
        ->with([
            'recruiter:id,agency_name',
            'jobPost:id,job_title',  // ← use jobPost, not job
        ]);

    if ($term !== '') {
        $q->search($term); // your scope on recruiter (agency name / id)
    }

    // (optional) filter by job
    if ($request->filled('job_id')) {
        $q->where('job_post_id', (int) $request->job_id);
    }

    // (optional) filter by status
    if ($request->filled('status')) {
        $q->where('status', $request->status);
    }

    $requests = $q->paginate(20)->appends($request->query());

    return view('admin.interviews.index', compact('requests', 'term'));
}

public function interviewApprove(\App\Models\InterviewRequest $interviewRequest)
{
    // mark approved using existing columns
    $interviewRequest->status         = 'approved';
    $interviewRequest->approved_at    = now();
    $interviewRequest->approved_by    = auth()->id();
    $interviewRequest->rejection_reason = null; // clear any previous reason
    $interviewRequest->save();

    return back()->with('status', 'Interview request approved.');
}

public function interviewReject(
    \Illuminate\Http\Request $request,
    \App\Models\InterviewRequest $interviewRequest
) {
    $reason = trim((string) $request->input('reason', ''));

    // mark rejected using existing columns
    $interviewRequest->status            = 'rejected';
    $interviewRequest->approved_at       = null;
    $interviewRequest->approved_by       = null;
    $interviewRequest->rejection_reason  = $reason ?: null;
    $interviewRequest->save();

    return back()->with('status', 'Interview request rejected.');
}

public function showGrievances(Request $request)
{
    $status = $request->query('status');

    $grievances = DB::table('grievances')
        ->leftJoin('users', 'grievances.user_id', '=', 'users.id')
        ->when($status, fn($q) => $q->where('grievances.status', $status))
        ->select([
            'grievances.id',
            // Build user_name from first/middle/last; fallback to email
            DB::raw("
                COALESCE(
                    NULLIF(TRIM(CONCAT_WS(' ',
                        NULLIF(users.first_name, ''),
                        NULLIF(users.middle_name, ''),
                        NULLIF(users.last_name, '')
                    )), ''),
                    users.email
                ) AS user_name
            "),
            'users.email AS user_email',
            'grievances.subject',
            'grievances.status',
            'grievances.priority',
            'grievances.created_at',
        ])
        ->orderByDesc('grievances.created_at')
        ->paginate(15);

    return view('admin.grievances', compact('grievances'));
}

public function updateGrievanceStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|in:open,in_progress,resolved,closed',
    ]);

    DB::table('grievances')->where('id', $id)->update([
        'status'           => $validated['status'],
        'last_activity_at' => now(),
        // optional timestamp touches:
        'resolved_at'      => in_array($validated['status'], ['resolved','closed']) ? now() : null,
        'updated_at'       => now(),
    ]);

    return back()->with('success', 'Grievance status updated.');
}

public function showGrievancesDetail($id)
{
    // Load grievance + reporting user
    $grievance = \App\Models\Grievance::with('user')->findOrFail($id);

    // Normalize attachments to an array of strings
    $attachments = [];
    if (!empty($grievance->attachments)) {
        $decoded = json_decode($grievance->attachments, true);
        if (is_array($decoded)) {
            // Keep only string-ish paths
            $attachments = array_values(array_filter($decoded, fn($v) => is_string($v) && $v !== ''));
        } elseif (is_string($grievance->attachments)) {
            $attachments = [$grievance->attachments];
        }
    }

    return view('admin.grievance_show', compact('grievance', 'attachments'));
}

public function respondToGrievance(Request $request, $id)
{
    $request->validate([
        'response_message' => 'required|string',
        'status' => 'required|in:in_progress,resolved,closed',
    ]);

    $grievance = \App\Models\Grievance::findOrFail($id);
    $grievance->response_message = $request->response_message;
    $grievance->status = $request->status;
    $grievance->responded_at = now();
    $grievance->save();

    return redirect()->route('admin.grievances.show', $grievance->id)
                     ->with('success', 'Response sent and status updated.');
}

}
