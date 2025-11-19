<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Recruiter;
use App\Models\JobPost;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports');
    }

    public function fetch(Request $request)
    {
        $type = $request->input('type');
        $search = $request->input('search');

        if ($type === 'user') {
            $query = User::where('role', 'user');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%")
                        ->orWhere('district', 'like', "%{$search}%");
                });
            }

            $data = $query->get();
        } elseif ($type === 'recruiter') {
            $query = Recruiter::with('user');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('agency_name', 'like', "%{$search}%")
                        ->orWhere('authorized_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            }

            $data = $query->get();
        } elseif ($type === 'job') {
            // ✅ Fixed and optimized Job search query
            $query = JobPost::query()
                ->select(
                    'job_posts.id',
                    'job_posts.job_title',
                    'job_posts.company_name',
                    'job_posts.status',
                    'job_posts.created_at',
                    'job_posts.recruiter_id',
                    DB::raw('(SELECT COUNT(*) FROM job_applications WHERE job_applications.job_id = job_posts.id) AS applications_count')
                )
                ->leftJoin('recruiters', 'recruiters.id', '=', 'job_posts.recruiter_id')
                ->addSelect('recruiters.agency_name AS recruiter_name');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('job_posts.job_title', 'like', "%{$search}%")
                        ->orWhere('job_posts.company_name', 'like', "%{$search}%")
                        ->orWhere('job_posts.status', 'like', "%{$search}%")
                        ->orWhere('recruiters.agency_name', 'like', "%{$search}%");
                });
            }

            $data = $query->orderByDesc('job_posts.created_at')->get();
        } else {
            $data = [];
        }

        return response()->json($data);
    }

    // ✅ Deactivate user or recruiter
    public function deactivate($id, Request $request)
    {
        if ($request->input('type') === 'user') {
            $user = User::findOrFail($id);
            $user->status = 'deactivated';
            $user->save();
            return back()->with('success', 'User deactivated successfully.');
        } else {
            $recruiter = Recruiter::findOrFail($id);
            $recruiter->status = 'deactivated';
            $recruiter->save();
            return back()->with('success', 'Recruiter deactivated successfully.');
        }
    }

    // ✅ Delete user or recruiter
    public function destroy($id, Request $request)
    {
        if ($request->input('type') === 'user') {
            $user = User::findOrFail($id);
            $user->delete();
            return back()->with('success', 'User deleted successfully.');
        } else {
            $recruiter = Recruiter::findOrFail($id);
            $recruiter->delete();
            return back()->with('success', 'Recruiter deleted successfully.');
        }
    }

    public function recruiterJobs($id)
    {
        // Fetch recruiter
        $recruiter = Recruiter::with('user')->findOrFail($id);

        // Fetch all job posts of this recruiter
        $jobs = JobPost::where('recruiter_id', $id)
            ->withCount('applications')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.recruiter_jobs', compact('recruiter', 'jobs'));
    }
}

