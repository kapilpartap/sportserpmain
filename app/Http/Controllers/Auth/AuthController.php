<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class AuthController extends Controller
{
    //Login 
    public function login()
    {
        return view('auth.loginpage');
    }

  public function loginAction(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $credentials = $request->only('username', 'password');

    if (Auth::guard('admin')->attempt([
        'username' => $credentials['username'],
        'password' => $credentials['password'],
        'status' => 1,
        'del_status' => 0,
    ])) {
        $admin = Auth::guard('admin')->user();

        session([
            'name' => $admin->name,
            'email' => $admin->email,
            'uid' => $admin->id,
            'profile_image' => $admin->profile_image,
        ]);

        return redirect()->route('index')->with('success', 'Login successful');
    }

    return back()->withErrors(['username' => 'Invalid credentials']);

}

//Logout 

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully');
    }
    
     public function forgotpassword()
    {
        return view('forgotpasswordpage');
    }
}


