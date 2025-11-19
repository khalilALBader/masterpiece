<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use App\Models\Seller; // Import the Seller model

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function authenticated(Request $request, $user)
    {
        if ($user instanceof Admin) {
            return redirect()->route('admin.dashboard'); // إذا كان admin
        }

        if ($user instanceof Seller) {
            return redirect()->route('seller.dashboard'); // إذا كان seller
        }

        return redirect()->route('home'); // إذا كان user عادي
    }

    public function login(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // First, check if the email exists in the admins table
        $admin = Admin::where('email', $request->email)->first();

        // dd($admin);
        if ($admin && Hash::check($request->password, $admin->password)) {
            // dd('ss');
            Auth::guard('admin')->login($admin);
            return redirect()->route('admin.dashboard');
        }

        // Next, check if the email exists in the sellers table
        $seller = Seller::where('email', $request->email)->first();
        if ($seller && Hash::check($request->password, $seller->password)) {
            Auth::guard('seller')->login($seller);
            return redirect()->route('seller.dashboard');
        }

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::guard('web')->login($user);
            return redirect()->route('home');
        }


        // If the credentials are incorrect
        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect'],
        ]);
    }

    // logout method    
    public function logout(Request $request)
    {
        // Check which guard is currently authenticated and logout accordingly
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('seller')->check()) {
            Auth::guard('seller')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to the home page
        return redirect()->route('home');
    }
}