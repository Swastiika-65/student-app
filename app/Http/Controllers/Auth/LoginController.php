<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('student.login');
    }

    public function login(Request $request)
{
    // Validate login inputs
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Attempt login using Laravel Auth
    if (Auth::attempt($request->only('email', 'password'))) {

        // Get logged-in user
        $user = Auth::user();

        // If SUPERADMIN → go to student list
        if ($user->role == 'superadmin') {
            return redirect()->route('student.index')
                ->with('success', 'Welcome Super Admin!');
        }

        // If ADMIN → go to student list
        if ($user->role == 'admin') {
            return redirect()->route('student.index')
                ->with('success', 'Welcome Admin!');
        }

        // If USER → go to their own page
        return redirect()->route('student.show', $user->id)
            ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    // If login fails
    return back()->with('error', 'Invalid Email or Password');
}



    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
