<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;   // ✅ using users table now
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth; // ✅ add this
class OtpController extends Controller
{
    /**
     * Send OTP to mobile number
     */
   public function sendOtp(Request $request)
{
    $request->validate([
        'mobile_number' => 'required|digits:10',
        // role can be passed from the login page; keep optional to avoid breaking existing calls
        'role'          => 'nullable|in:user,recruiter,admin',
    ]);

    // Must be an existing account
    $user = User::where('mobile_number', $request->mobile_number)->first();
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'No account found for this mobile number. Please register first.',
        ], 404);
    }

    // If role was sent, it must match the stored role
    if ($request->filled('role') && $user->role !== $request->role) {
        return response()->json([
            'success' => false,
            'message' => "This number is registered as '{$user->role}', not '{$request->role}'. Please choose the correct portal.",
        ], 422);
    }

    // Recruiters must be approved before they can receive OTP
    if ($user->role === 'recruiter') {
        $recruiter = $user->recruiter; // assumes relation
        if (!$recruiter || $recruiter->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your recruiter account is not approved yet.',
            ], 403);
        }
    }

    // Generate + store OTP
    $otp = random_int(1111, 9999);
    Otp::updateOrCreate(
        ['mobile_number' => $request->mobile_number],
        [
            'otp'         => $otp,
            'is_verified' => false,
            'expires_at'  => Carbon::now()->addMinutes(5),
        ]
    );

    // Send via your existing SMS gateway (unchanged)
    $msg = "Dear user, {$otp} is the OTP to verify your mobile number. DATACD";
    $username   = env('SMSGW_USERNAME', 'DATACODE');
    $password   = env('SMSGW_PASSWORD', '654654');
    $sender     = env('SMSGW_SENDER', 'DATACD');
    $peId       = env('SMSGW_PE_ID', '1701163730646150667');
    $templateId = env('SMSGW_TEMPLATE_ID', '1707170054336183594');

    $url = "http://web.smsgw.in/smsapi/httpapi.jsp?"
        . "username=" . urlencode($username)
        . "&password=" . urlencode($password)
        . "&from=" . urlencode($sender)
        . "&to=" . urlencode($request->mobile_number)
        . "&text=" . urlencode($msg)
        . "&coding=0"
        . "&pe_id=" . urlencode($peId)
        . "&template_id=" . urlencode($templateId);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    return response()->json([
        'success' => true,
        'message' => 'OTP sent successfully',
        'gateway_response' => $response,
    ]);
}


    /**
     * Verify OTP and login user
     */
   // ✅ Verify OTP and login user
 public function verifyOtp(Request $request)
{
    $request->validate([
        'mobile_number' => ['required','digits:10'],
        'otp'           => ['required','digits:4'],
        // role is optional hint; we still enforce against the stored role if provided
        'role'          => ['nullable','in:user,recruiter,admin'],
    ]);

    $mobile        = $request->mobile_number;
    $attemptedRole = $request->input('role'); // may be null

    // OTP must exist and be fresh
    $otpRecord = Otp::where('mobile_number', $mobile)
        ->where('otp', $request->otp)
        ->first();

    if (!$otpRecord) {
        return response()->json(['success' => false, 'message' => 'Invalid OTP'], 422);
    }
    if (now()->greaterThan($otpRecord->expires_at)) {
        return response()->json(['success' => false, 'message' => 'OTP expired'], 410);
    }

    // User must already exist (no auto-create for any role)
    $user = User::where('mobile_number', $mobile)->first();
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'No account found for this mobile number. Please register first.',
        ], 404);
    }

    // If a role was requested and it doesn't match the stored role, block
    if ($attemptedRole && $attemptedRole !== $user->role) {
        return response()->json([
            'success' => false,
            'message' => "This number is registered as '{$user->role}', not '{$attemptedRole}'.",
        ], 403);
    }

    // Recruiter accounts must be approved
    if ($user->role === 'recruiter') {
        $recruiter = $user->recruiter;
        if (!$recruiter || $recruiter->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your recruiter account is not approved yet.',
            ], 403);
        }
    }

    // One-time use: invalidate OTP
    $otpRecord->delete(); // or $otpRecord->update(['is_verified' => true, 'expires_at' => now()]);

    Auth::login($user);

    $redirectUrl = match ($user->role) {
        'admin'     => route('admin.dashboard'),
        'recruiter' => route('recruiters.dashboard'),
        default     => route('candidates.dashboard'),
    };

    return response()->json([
        'success'  => true,
        'message'  => 'OTP verified successfully',
        'redirect' => $redirectUrl,
    ]);
}  




}
