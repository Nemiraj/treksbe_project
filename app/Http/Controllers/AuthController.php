<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /* ================= LOGIN VIEW ================= */
    public function showLogin()
    {
        return view('auth.login');
    }

    /* ================= LOGIN PROCESS ================= */
    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required|min:6',
    //     ]);

    //     $user = DB::table('usersadmin')
    //                 ->where('email', $request->email)
    //                 ->first();

    //     if (!$user || !Hash::check($request->password, $user->password)) {
    //         return back()->withErrors([
    //             'email' => 'Invalid email or password'
    //         ])->withInput();
    //     }

    //     session([
    //         'superadmin_logged_in' => true,
    //         'superadmin_id'        => $user->id,
    //         'superadmin_name'      => $user->name,
    //     ]);

    //     return redirect()->route('dashboard');
    // }
  public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ]);

    $user = DB::table('usersadmin')
        ->where('email', $request->email)
        ->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withErrors([
            'email' => 'Invalid email or password'
        ])->withInput();
    }

    session([
        'logged_in'  => true,
        'user_id'    => $user->id,
        'user_name'  => $user->name,
        'user_level' => $user->userlevel, // ✅ THIS WAS MISSING
    ]);

    return redirect()->route('dashboard');
}


    /* ================= SIGNUP VIEW ================= */
    public function showSignup()
    {
        return view('auth.signup');
    }

    /* ================= SIGNUP PROCESS ================= */
    public function signup(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:usersadmin,email',
            'password' => 'required|min:6',
        ]);

        DB::table('usersadmin')->insert([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'created_at' => now(),
            'updated_at' => now(),
            'userlevel'  => $request->user_level,
        ]);

        return redirect()->route('login')->with('success', 'Signup successful. Please login.');
    }

    /* ================= LOGOUT ================= */
    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
