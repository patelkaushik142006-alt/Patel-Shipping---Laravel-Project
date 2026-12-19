<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Login Page
    public function login()
    {
        return view('login');
    }

    // Login Process
    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Invalid Email or Password');
    }

    // Forgot Password Page
public function forgotPassword()
{
    return view('auth.forgotpassword');
}

// Send Reset Password Link
public function sendResetLink(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return back()->with(
        $status == Password::RESET_LINK_SENT ? 'success' : 'error',
        __($status)
    );
}

// Reset Password Page
public function resetPasswordPage(Request $request, $token)
{
    return view('auth.resetpassword', [
        'token' => $token,
        'email' => $request->email
    ]);
}

// Update New Password
public function updatePassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        ),
        function ($user, $password) {
            $user->password = Hash::make($password);
            $user->setRememberToken(Str::random(60));
            $user->save();
        }
    );

    return $status == Password::PASSWORD_RESET
        ? redirect()->route('login')->with('success', 'Password Changed Successfully!')
        : back()->withErrors(['email' => __($status)]);
}
    // Dashboard
    public function dashboard()
    {
        return view('dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}