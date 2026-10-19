<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
        ]);

        $identity = $request->input('identity');

        $user = User::where('email', $identity)
            ->orWhere('username', $identity)
            ->first();

        if (!$user || !Hash::check($request->input('password'), $user->password)) {
            return back()
                ->withErrors([
                    'identity' => 'Email/username ya password ghalat hai.',
                ])
                ->onlyInput('identity');
        }

        if ($user->role !== 'admin') {
            return back()
                ->withErrors([
                    'identity' => 'Sirf admin login kar sakta hai.',
                ])
                ->onlyInput('identity');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}