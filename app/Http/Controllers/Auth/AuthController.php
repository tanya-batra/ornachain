<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // public function Login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required',
    //         'password' => 'required'
    //     ]);

    //     $email = $request->email;
    //     $password = $request->password;

    //     $admin = Admin::where('email', $email)->first();

    //     if (!$admin) {
    //         return back()->withErrors(['email' => 'Email is invalid'])->withInput();
    //     }

    //     if (!Hash::check($password, $admin->password)) {
    //         return back()->withErrors(['password' => 'Password is invalid'])->withInput();
    //     }

    //     // ---- Step 3 : Final Login Using Guard Attempt ----
    //     if (Auth::guard('admin')->attempt(['email' => $email, 'password' => $password])) {
    //         return redirect()->route('admin.dashboard')->with('success', 'Login successful');
    //     }

    //     return back()->withErrors([
    //         'email' => 'Something went wrong! Please try again.'
    //     ]);
    // }

    public function Login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $login = $request->email; // Email ya Name field
        $password = $request->password;

        // User ko email ya name se find karo
        $admin = Admin::where('email', $login)
            ->orWhere('name', 'like', "%{$login}%")
            ->first();

        if (!$admin) {
            return back()->withErrors(['email' => 'Email or Name is invalid'])->withInput();
        }

        // Password check
        if (!Hash::check($password, $admin->password)) {
            return back()->withErrors(['password' => 'Password is invalid'])->withInput();
        }

        // Final Login using Guard
        if (Auth::guard('admin')->loginUsingId($admin->id)) {
            return redirect()->route('admin.dashboard')->with('success', 'Login successful');
        }

        return back()->withErrors([
            'email' => 'Something went wrong! Please try again.'
        ]);
    }



    public function logout()
    {
        Auth::guard('admin')->logout();

        return redirect()->route('login')
            ->with('success', 'Logged out successfully');
    }
}
