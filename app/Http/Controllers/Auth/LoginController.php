<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Display login page
    public function showLoginForm()
    {
        return view('login');
    }

// Process login
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Check if the account exists
    $user = User::where('email', $credentials['email'])->first();

    // Prevent login if account is already blocked
    if ($user && $user->account_status === 'blocked') {
        return back()->withErrors([
            'email' => 'Your account has been blocked due to 3 consecutive failed login attempts. Please contact the administrator.',
        ])->onlyInput('email');
    }

    // Attempt authentication
    if (Auth::attempt($credentials, $request->boolean('remember'))) {

        $request->session()->regenerate();

        $user = Auth::user();

        // Check account status
        if ($user->account_status !== 'active') {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Your account is pending approval or inactive. Please contact the administrator.',
            ])->onlyInput('email');
        }

        // Reset failed login attempts
        $user->failed_login_attempts = 0;
        $user->save();

        // Redirect users based on their role
        switch ($user->role_id) {

            case 8: // Training Committee
                return redirect()->route('trainingCommittee.dashboard');

            case 7: // Treasurer
                return redirect()->route('treasurer.dashboard');

            case 6: // Administrator
                return redirect()->route('dashboard');

            case 3: // Application Reviewer
                return redirect()->route('dashboard');

            case 4: // Board Approver
                return redirect()->route('dashboard');

            default:
                return redirect()->intended('/dashboard');
        }
    }

    // If authentication fails, increment attempts
    if ($user) {

        $user->increment('failed_login_attempts');

        // Automatically block after 3 failed attempts
        if ($user->fresh()->failed_login_attempts >= 3) {

            $user->account_status = 'blocked';
            $user->save();

            return back()->withErrors([
                'email' => 'Your account has been blocked due to 3 consecutive failed login attempts. Please contact the administrator.',
            ])->onlyInput('email');
        }
    }

    return back()->withErrors([
        'email' => 'Invalid email address or password.',
    ])->onlyInput('email');
}

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have successfully logged out.');
    }
}