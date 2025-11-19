<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AadhaarController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\EmailOtpController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\MatcherController;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ReportController;  
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;  
use App\Http\Controllers\HomeController;

//Route::get('/', function () {
  //  return view('welcome');
//});

Route::get('/', [HomeController::class, 'welcome']);
 
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/'); // 👈 landing page (welcome.blade.php)
})->name('logout');   

Route::get('/register', [AadhaarController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegistrationController::class, 'store'])->name('register.store');

Route::post('/parse-qr-image', [AadhaarController::class, 'parseQrImage'])->name('aadhaar.parseQrImage');
Route::post('/parse-xml', [AadhaarController::class, 'parseXml'])->name('aadhaar.parseXml');

Route::middleware('auth')->group(function () {

//shiv15/11/2025
Route::post('/candidate/application/{application}/accept',
    [RegistrationController::class, 'acceptOffer'])
    ->name('candidate.application.accept');

Route::post('/candidate/application/{application}/reject',
    [RegistrationController::class, 'rejectOffer'])
    ->name('candidate.application.reject');


    Route::get('/candidates/profile', [RegistrationController::class, 'showProfile'])->name('candidates.profile');
    Route::get('/candidates/profile/edit', [RegistrationController::class, 'editProfile'])->name('candidates.profile.edit');
    Route::post('/candidates/profile/update', [\App\Http\Controllers\RegistrationController::class, 'updateProfile'])
    ->name('candidates.profile.update');

    Route::middleware('auth')->get('/api/recommendations', [\App\Http\Controllers\RegistrationController::class, 'apiRecommendJobs'])
    ->name('api.recommendations');
    
    Route::get('/candidate/recommendations/json', [\App\Http\Controllers\RegistrationController::class, 'apiRecommendJobs'])
    ->name('candidate.recommendations.json');
       // Browse-all UI page for candidate recommendations
       Route::get('/api/jobs/{job}/my-match', [\App\Http\Controllers\RegistrationController::class, 'apiMyMatchForJob'])
    ->name('candidate.myMatchForJob');
Route::get('/recommendations', [\App\Http\Controllers\RegistrationController::class, 'browseRecommendations'])
    ->name('candidate.recommendations.browse');

    Route::get('/candidates/{id}', [RegistrationController::class, 'showCandidate'])
    ->name('candidates.show');
    
    // ✅ Resume Download (direct)
    Route::get('/my/resume', [RegistrationController::class, 'downloadMyResume'])
        ->name('candidates.downloadMyResume');
    Route::get('/candidates/{id}/resume', [RegistrationController::class, 'downloadResume'])
        ->name('candidates.downloadResume');

   // Resume flow
Route::get('/candidates/resume/preview', [RegistrationController::class, 'previewResume'])
    ->name('candidates.resume.preview');

Route::post('/candidates/resume/update', [RegistrationController::class, 'updateResumePreview'])
    ->name('candidates.resume.update');

Route::post('/candidates/resume/download', [RegistrationController::class, 'downloadEditedResume'])
    ->name('candidates.resume.downloadEdited');
// Grievance  route
Route::post('/grievance/submit', [RegistrationController::class, 'submitGrievance'])
     ->name('grievance.submit')->middleware('auth');        
Route::get('/grievance/new', function () {
    return view('candidates.grievance_form');
})->name('grievance.form')->middleware('auth');
Route::get('/my-grievances', [RegistrationController::class, 'myGrievances'])
    ->name('grievances.my')
    ->middleware('auth');
Route::get('/grievances/{id}/view', [RegistrationController::class, 'viewGrievance'])
    ->name('grievances.view')
    ->middleware('auth');

    // 🔎 Debug
    Route::get('/debug/session-check', function () {
        return response()->json([
            'auth' => auth()->check(),
            'user_id' => auth()->id(),
        ]);
    })->name('debug.session');

    // Recruiter Routes
    Route::get('/recruiters', [RecruiterController::class, 'dashboard'])->name('recruiters.dashboard');

    // Admin Routes
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
Route::get('/admin/grievances', [AdminController::class, 'showGrievances'])->name('admin.grievances');
Route::post('/admin/grievances/{id}/status', [AdminController::class, 'updateGrievanceStatus'])->name('admin.grievances.updateStatus');
Route::get('/admin/grievances/{id}', [AdminController::class, 'showGrievancesDetail'])
     ->name('admin.grievances.show');
Route::post('/admin/grievances/{id}/respond', [AdminController::class, 'respondToGrievance'])
    ->name('admin.grievances.respond');
// Email OTP
Route::post('/send-email-otp', [EmailOtpController::class, 'sendEmailOtp'])->name('email-otp.send');
Route::post('/verify-email-otp', [EmailOtpController::class, 'verifyEmailOtp'])->name('email-otp.verify');

// Recruiter Registration
Route::get('/recruiter/register', [RecruiterController::class, 'showRegistrationForm'])->name('recruiters.register');
Route::post('/recruiter/register', [RecruiterController::class, 'store'])->name('recruiters.store');

Route::middleware(['auth'])->group(function () {
  Route::get('/recruiters/jobs/{job}/candidates/ai', [RecruiterController::class, 'aiCandidatesForJob'])
       ->name('recruiters.jobs.candidates.ai');
});

Route::get('/recruiters/ai-candidates/json', [RecruiterController::class, 'aiCandidatesJson'])
    ->name('recruiters.aiCandidates.json')
    ->middleware('auth');

// Login Page (all roles)
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Candidate Dashboard
Route::middleware('auth')->get('/candidates', [RegistrationController::class, 'dashboard'])->name('candidates.dashboard');
Route::get('/messages/inbox', [RegistrationController::class, 'messages'])
    ->name('messages.inbox');  
// Recruiter Dashboard
Route::middleware('auth')->get('/recruiters', [RecruiterController::class, 'dashboard'])->name('recruiters.dashboard');
Route::get('/recruiters/jobs/{job}/applicants', [\App\Http\Controllers\RecruiterController::class, 'applicants'])
     ->name('recruiters.jobs.applicants')
     ->middleware('auth');
Route::get('/recruiters/profile/edit', [RecruiterController::class, 'editProfile'])
        ->name('recruiters.profile.edit');
Route::put('/recruiters/profile', [RecruiterController::class, 'updateProfile'])
        ->name('recruiters.profile.update');  
//Route::put('/recruiters/profile', [RecruiterController::class, 'updateProfile'])
       // ->name('recruiters.update');
Route::middleware('auth')->get(
    '/recruiters/export-candidates',
    [RecruiterController::class, 'exportCandidates']
)->name('recruiter.export.candidates');

Route::post('/recruiters/messages', [RecruiterController::class, 'sendMessage'])
    ->name('recruiters.messages.send')
    ->middleware('auth');
Route::get('/recruiters/messages/create', [RecruiterController::class, 'createMessage'])
    ->name('recruiters.messages.create');        
    
     // submit the message
Route::post('/recruiters/messages', [RecruiterController::class, 'storeMessage'])
        ->name('recruiters.messages.store');
              
Route::get('/recruiters/messages', [RecruiterController::class, 'createMessage'])
    ->name('recruiters.messages.index');  

Route::post('/recruiters/applications/{application}/status',
    [RecruiterController::class, 'updateApplicationStatus']
)->name('recruiters.applications.updateStatus'); 
// Admin Dashboard
Route::middleware('auth')->get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// OTP Routes
Route::post('/otp/send', [OtpController::class, 'sendOtp'])->name('otp.send');
Route::post('/otp/verify', [OtpController::class, 'verifyOtp'])->name('otp.verify');

// Registration forms
Route::get('/register/user', [RegistrationController::class, 'showUserForm'])->name('register.user');
Route::get('/recruiter/register', [RecruiterController::class, 'showRegistrationForm'])->name('recruiters.register');
//Route::get('/register/admin', [AdminController::class, 'showAdminForm'])->name('register.admin');
Route::get('/register/admin', [AdminController::class, 'showRegisterForm'])->name('register.admin');
// Matcher APIs
Route::prefix('api')->group(function () {
    Route::get('/recommend/candidates/{job}', [MatcherController::class, 'candidatesForJob']);
    Route::get('/recommend/jobs/{user}', [MatcherController::class, 'jobsForCandidate']);
});

// Job Posting
Route::prefix('jobs')->group(function () {
    Route::get('/', [JobPostController::class, 'index'])->name('jobs.list');
    Route::get('/create', [JobPostController::class, 'createForm'])->name('jobs.create');
    Route::post('/store', [JobPostController::class, 'store'])->name('jobs.store');
    Route::get('/view/{id}', [JobPostController::class, 'view'])->name('jobs.view');
    Route::get('/edit/{id}', [JobPostController::class, 'editForm'])->name('jobs.edit');
    Route::put('/update/{id}', [JobPostController::class, 'update'])->name('jobs.update'); 
    Route::delete('/delete/{id}', [JobPostController::class, 'delete'])->name('jobs.delete');
    Route::get('/{id}/apply', [JobPostController::class, 'applyForm'])->name('jobs.apply.form');
    Route::get('/jobs/browse', [JobPostController::class, 'browse'])->name('jobs.browse');
    Route::post('/jobs/{id}/apply', [JobPostController::class, 'applySubmit'])->name('jobs.apply.submit');
    Route::post('/{id}/apply', [JobPostController::class, 'applySubmit'])->name('jobs.apply.submit');
}); 

Route::get('/jobs/reports', [JobPostController::class, 'reports'])->name('jobs.reports');

Route::post('/jobs/{id}/activate', [JobPostController::class, 'activate'])->name('jobs.activate');
Route::post('/jobs/{id}/deactivate', [JobPostController::class, 'deactivate'])->name('jobs.deactivate');

// Recruiter shortlist & applicants flow
Route::middleware(['auth'])->group(function () {
    Route::post('/recruiters/jobs/{job}/shortlist/{user}', [\App\Http\Controllers\RecruiterController::class, 'shortlistCandidate'])
        ->name('recruiters.shortlist');

    Route::post('/recruiters/applications/shortlist', [\App\Http\Controllers\RecruiterController::class, 'shortlist'])
        ->name('recruiters.applications.shortlist');

    Route::prefix('recruiters')->name('recruiters.')->group(function () {
        Route::post('/applications/shortlist', [\App\Http\Controllers\RecruiterController::class, 'shortlist'])
            ->name('applications.shortlist');
    });

    Route::get('/recruiters/applications/shortlisted', [\App\Http\Controllers\RecruiterController::class, 'shortlisted'])
        ->name('recruiters.applications.shortlisted');

    Route::get('/recruiters/shortlisted', [\App\Http\Controllers\RecruiterController::class, 'shortlistedIndex'])
        ->name('recruiters.shortlisted.index');

    // Interviews
    Route::get('/recruiters/interviews/create', [\App\Http\Controllers\RecruiterController::class, 'scheduleInterviewForm'])
        ->name('recruiters.interviews.create');
    Route::post('/recruiters/interviews', [\App\Http\Controllers\RecruiterController::class, 'scheduleInterviewStore'])
        ->name('recruiters.interviews.store');
    Route::get('/recruiters/interviews', [\App\Http\Controllers\RecruiterController::class, 'interviewRequestsIndex'])
        ->name('recruiters.interviews.index');
    Route::post('/recruiters/interviews/{interviewRequest}/notify', [\App\Http\Controllers\RecruiterController::class, 'interviewNotifyAll'])
        ->name('recruiters.interviews.notify');
    Route::post('/recruiters/interviews/{interviewRequest}/notify-all', [\App\Http\Controllers\RecruiterController::class, 'notifyAllShortlisted'])
        ->name('recruiters.interviews.notifyAll');
    Route::post('/recruiters/interviews/{interviewRequest}/send', [\App\Http\Controllers\RecruiterController::class, 'sendInterviewNotifications'])
        ->name('recruiters.interviews.send');

    // Hire / Reject
    Route::post('/recruiters/applications/{application}/hire', [\App\Http\Controllers\RecruiterController::class, 'hireApplication'])
        ->name('recruiters.applications.hire');
    Route::post('/recruiters/applications/{application}/reject', [\App\Http\Controllers\RecruiterController::class, 'rejectApplication'])
        ->name('recruiters.applications.reject');

    // Hired list
    Route::get('/recruiters/hired', [\App\Http\Controllers\RecruiterController::class, 'hiredIndex'])
        ->name('recruiters.hired.index');
});

// (Optional alt mapping present in one old file)
Route::post('/recruiters/jobs/{job}/shortlist/{user}', [\App\Http\Controllers\JobPostController::class, 'shortlistCandidate'])
    ->name('recruiters.jobs.shortlist')
    ->middleware('auth');

// Admin review flows
Route::middleware(['auth'])->group(function () {
    // Agents verify/approve/reject
    Route::get('/admin/verify-agents', [\App\Http\Controllers\AdminController::class, 'verifyAgents'])
        ->name('admin.verifyAgents');
    Route::post('/admin/approve-agent/{id}', [\App\Http\Controllers\AdminController::class, 'approveAgent'])
        ->name('admin.approveAgent');
    Route::post('/admin/reject-agent/{id}', [\App\Http\Controllers\AdminController::class, 'rejectAgent'])
        ->name('admin.rejectAgent');
    Route::get('/admin/recruiters/{id}', [App\Http\Controllers\AdminController::class, 'viewAgent'])
    ->name('admin.viewAgent');

    // Interviews moderation
    Route::get('/admin/interviews', [\App\Http\Controllers\AdminController::class, 'interviewRequestsIndex'])
        ->name('admin.interviews.index');
    Route::post('/admin/interviews/{interviewRequest}/approve', [\App\Http\Controllers\AdminController::class, 'interviewApprove'])
        ->name('admin.interviews.approve');
    Route::post('/admin/interviews/{interviewRequest}/reject', [\App\Http\Controllers\AdminController::class, 'interviewReject'])
        ->name('admin.interviews.reject');

    // Issues lifecycle
    Route::get('/admin/issues', [\App\Http\Controllers\AdminController::class, 'issuesIndex'])
        ->name('admin.issues.index');
    Route::get('/admin/issues/{id}', [\App\Http\Controllers\AdminController::class, 'issueShow'])
        ->name('admin.issues.show');
    Route::post('/admin/issues/{id}/resolve', [\App\Http\Controllers\AdminController::class, 'issueResolve'])
        ->name('admin.issues.resolve');
    Route::post('/admin/issues/{id}/close', [\App\Http\Controllers\AdminController::class, 'issueClose'])
        ->name('admin.issues.close');
	
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
    Route::get('/reports/fetch', [ReportController::class, 'fetch'])->name('admin.reports.fetch');

    // unified deactivate and delete routes
    Route::post('/reports/{id}/deactivate', [ReportController::class, 'deactivate'])->name('admin.reports.deactivate');
    Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('admin.reports.destroy');
});  


Route::get('/admin/register', [AdminController::class, 'showRegisterForm'])->name('admin.register.form');
Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register');

