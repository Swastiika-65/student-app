<?php

namespace App\Http\Controllers;

use App\Models\CounselorList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function ShowLoginForm()
    {
        return view('auth.login'); 
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('/show'); // Redirect to intended or dashboard
        }
        CounselorList::create([
            'provider_name' => 'Michael Felix',
            'name_of_firm' => 'A&E Career Counseling',
            'address' => 'PO Box 1702, Temple City, CA 91780',
            'telephone_number' => 6262743347,
            'email_address' => 'aecareercounseling@gmail.com',
            'vrtwc_specialty' => 'Vocational Counseling',
            'languages' => 'es',
        ]);


        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
