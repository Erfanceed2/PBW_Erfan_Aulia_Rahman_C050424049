<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Credentials not match'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // Simple password reset flow (local): store token and show link to reset
    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendReset(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);
        $email = $data['email'];
        $token = Str::random(60);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        // For local/dev convenience, show reset link on screen
        $resetUrl = route('password.reset', ['token' => $token, 'email' => $email]);
        return view('auth.forgot')->with('resetUrl', $resetUrl)->with('message', 'Reset link (dev):');
    }

    public function showReset(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');
        return view('auth.reset', compact('token', 'email'));
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|confirmed|min:6',
        ]);

        $row = DB::table('password_resets')->where('email', $data['email'])->first();
        if (! $row) {
            return back()->withErrors(['email' => 'No reset request found']);
        }

        if (! Hash::check($data['token'], $row->token)) {
            return back()->withErrors(['token' => 'Invalid token']);
        }

        $user = User::where('email', $data['email'])->first();
        if (! $user) {
            return back()->withErrors(['email' => 'User not found']);
        }

        $user->password = $data['password'];
        $user->save();

        DB::table('password_resets')->where('email', $data['email'])->delete();

        return redirect()->route('login')->with('success', 'Password has been reset. You can login now.');
    }
}
