<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be re-sent if the user didn't receive the original email message.
    |
    */

    use VerifiesEmails;

    /**
     * Where to redirect users after verification.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except(['show', 'verify', 'verifyCode', 'resend']);
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
    
    /**
     * Show the email verification notice.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function show(Request $request)
    {
        // Check if we have an authenticated user
        if ($request->user() && $request->user()->hasVerifiedEmail()) {
            return redirect($this->redirectPath());
        }
        
        // For non-logged in users, check if we have registration data in session
        if (!$request->session()->has('user_registration')) {
            // If no registration data and no auth user, redirect to register
            if (!$request->user()) {
                return redirect()->route('register')
                    ->withErrors(['email' => 'Please register before verifying your email.']);
            }
        }
        
        return view('auth.verify');
    }
    
    /**
     * Send verification code to the user's email.
     */
    public function sendVerificationCode(Request $request)
    {
        // Generate a random 6 digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store the code in the session
        $request->session()->put('verification_code', $code);
        
        $email = $request->email ?? session('email');
        
        // Send the code via email
        Mail::send('emails.verification-code', ['code' => $code], function ($message) use ($email) {
            $message->to($email);
            $message->subject('Your Email Verification Code');
        });
        
        return response()->json(['message' => 'Verification code sent to your email']);
    }
    
    /**
     * Verify the email verification code.
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|min:6|max:6'
        ]);
        
        // Check if the code matches the one in the session
        $sessionCode = $request->session()->get('verification_code');
        
        if (!$sessionCode || $request->code !== $sessionCode) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }
        
        // Get the registration data from the session
        $userData = $request->session()->get('user_registration');
        
        if (!$userData) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Registration session expired. Please register again.']);
        }
        
        // Create the user in the database now that email is verified
        $user = User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'password' => Hash::make($userData['password']),
            'email_verified_at' => Carbon::now(),
        ]);
        
        // Clear the session data
        $request->session()->forget(['user_registration', 'verification_code']);
        
        // Login the user
        Auth::login($user);
        
        return redirect('/')->with('status', 'Your email has been verified and your account has been created!');
    }
    
    /**
     * Resend the email verification code.
     */
    public function resend(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        
        // Check if the email matches the one in the registration session
        $userData = $request->session()->get('user_registration');
        
        if (!$userData || $userData['email'] !== $request->email) {
            return back()->withErrors(['email' => 'Invalid email address.']);
        }
        
        // Generate a new verification code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $request->session()->put('verification_code', $code);
        
        // Send the verification code
        Mail::send('emails.verification-code', ['code' => $code], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Your Email Verification Code');
        });
        
        return back()->with('resent', true);
    }
}
