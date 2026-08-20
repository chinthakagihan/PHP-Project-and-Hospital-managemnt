<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validate form inputs
        $request->validate([
            'user_name' => 'required',
            'Password'  => 'required',
        ]);

        // 2. Find the user
        $user = User::where('user_name', $request->user_name)->first();

        if (!$user) {
            return back()->withErrors([
                'user_name' => 'The username is not available in our records.',
            ])->withInput($request->only('user_name'));
        }

        // 3. Check hashed password
        if ($user->Password !== $request->Password) {
            return back()->withErrors([
                'Password' => 'The password you entered is incorrect.',
            ])->withInput($request->only('user_name'));
        }

        // 4. Log the user in
        Auth::login($user);

        // Regenerate session after login
        $request->session()->regenerate();

        // 5. Redirect according to professional role
        if (
            $user->Role === 'admin' ||
            $user->professional === 'admin'
        ) {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->Role === 'reception') {
            return redirect()->intended('/reception/dashboard');
        }

        if ($user->Role === 'doctor') {
            return redirect()->intended('/doctor/dashboard');
        }

        // Default
        return redirect()->intended('/welcome');
    }
  public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // This line kicks the user back to the login page (welcome route)
    return redirect()->route('Welcome'); 
}
}