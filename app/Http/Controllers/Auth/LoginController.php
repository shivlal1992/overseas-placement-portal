<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function logout(Request $request)
    {
        // ✅ Log out the user
        auth()->logout();

        // ✅ Clear the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

          // 👇 Directly return welcome.blade.php
    return redirect('/');
    }
}
