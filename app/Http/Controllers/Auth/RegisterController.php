<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Controllers\Auth\VerificationController;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/email/verify';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
    
    /**
     * Override the registration method to handle custom verification
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();
        
        // Instead of creating the user, store the data in the session
        $userData = $request->all();
        $request->session()->put('user_registration', $userData);
        
        // Generate a verification code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $request->session()->put('verification_code', $code);
        
        // Send verification code
        Mail::send('emails.verification-code', ['code' => $code], function ($message) use ($userData) {
            $message->to($userData['email']);
            $message->subject('Your Email Verification Code');
        });
        
        // Redirect to verification page
        return redirect()->route('verification.notice')->with([
            'email' => $userData['email'],
            'resent' => true,
            'message' => 'Please check your email for the verification code.'
        ]);
    }
}
