<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    // public function authenticate(Request $request)
    // {
    //     $user = User::where('USERNAME', $request->USERNAME)->first();

    //     if ($user && Hash::check($request->PASSWORD, $user->PASSWORD)) {
    //         Auth::login($user);
    //         $request->session()->regenerate();

    //         return redirect()->route('dashboard');
    //     }

    //     return back()->with('error', 'Username atau Password salah.');
    // }
    public function authenticate(Request $request)
{
    $user = User::where('USERNAME', $request->USERNAME)->first();

    dd(
        $user,
        Hash::check($request->PASSWORD, $user?->PASSWORD)
    );
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}