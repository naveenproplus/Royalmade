<?php

namespace App\Http\Controllers;

use App\Models\ActionLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::check() && Auth::user()->user_type === 'admin') {
            return redirect()->route('dashboard');
        }

        $user = User::where('email', $request->email)->where('user_type', 'admin')->first();
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            ActionLog::logLogin($user, $request->boolean('remember'), 'web');
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function refreshCsrfToken(Request $request)
    {
        return response()->json([
            'csrf_token' => csrf_token()
        ]);
    }
}
