<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth; // ✅ add this

class EmailOtpController extends Controller
{
    /**
     * Send OTP to email
     */
    public function sendEmailOtp(Request $request)
{
    $request->validate([
        'email_id' => 'required|email',
        'role'     => 'nullable|in:user,recruiter,admin',
    ]);

    // Must already be a registered account
    $user = User::where('email', $request->email_id)->first();
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'No account found for this email. Please register first.',
        ], 404);
    }

    // If role was sent, it must match stored role
    if ($request->filled('role') && $user->role !== $request->role) {
        return response()->json([
            'success' => false,
            'message' => "This email is registered as '{$user->role}', not '{$request->role}'. Please choose the correct portal.",
        ], 422);
    }

    // Recruiters must be approved to receive OTP
    if ($user->role === 'recruiter') {
        $recruiter = $user->recruiter; // relation
        if (!$recruiter || $recruiter->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your recruiter account is not approved yet.',
            ], 403);
        }
    }

    // Issue OTP
    $otp = random_int(1111, 9999);
    Otp::updateOrCreate(
        ['email_id' => $request->email_id],
        [
            'otp'               => $otp,
            'is_email_verified' => false,
            'expires_at'        => Carbon::now()->addMinutes(5),
        ]
    );

    // Send OTP email (kept as-is)
    $msg = "Dear user, $otp is the OTP to verify your email. DATACD";
    Mail::raw($msg, function ($message) use ($request) {
        $message->to($request->email_id)->subject("Your Email OTP Code");
    });

    return response()->json([
        'success' => true,
        'message' => 'OTP sent to email successfully',
    ]);
}

public function verifyEmailOtp(Request $request)
{
    $request->validate([
        'email_id' => 'required|email',
        'otp'      => 'required|digits:4',
        'role'     => 'nullable|in:user,recruiter,admin',
    ]);

    $email         = $request->email_id;
    $attemptedRole = $request->input('role');

    // OTP must exist and be fresh
    $otpRecord = Otp::where('email_id', $email)
        ->where('otp', $request->otp)
        ->first();

    if (!$otpRecord) {
        return response()->json(['success' => false, 'message' => 'Invalid OTP'], 422);
    }
    if (now()->greaterThan($otpRecord->expires_at)) {
        return response()->json(['success' => false, 'message' => 'OTP expired'], 410);
    }

    // User must already exist (no auto-create)
    $user = User::where('email', $email)->first();
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'No account found for this email. Please register first.',
        ], 404);
    }

    // If a role was requested and it doesn't match the stored role, block
    if ($attemptedRole && $attemptedRole !== $user->role) {
        return response()->json([
            'success' => false,
            'message' => "This email is registered as '{$user->role}', not '{$attemptedRole}'.",
        ], 403);
    }

    // Recruiters must be approved
    if ($user->role === 'recruiter') {
        $recruiter = $user->recruiter;
        if (!$recruiter || $recruiter->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your recruiter account is not approved yet.',
            ], 403);
        }
    }

    // One-time use: invalidate OTP (or mark verified)
    $otpRecord->delete(); // or $otpRecord->update(['is_email_verified' => true, 'expires_at' => now()]);

    Auth::login($user);

    $redirectUrl = match ($user->role) {
        'admin'     => route('admin.dashboard'),
        'recruiter' => route('recruiters.dashboard'),
        default     => route('candidates.dashboard'),
    };

    return response()->json([
        'success'  => true,
        'message'  => 'Email OTP verified successfully',
        'redirect' => $redirectUrl,
    ]);
}
   

}
