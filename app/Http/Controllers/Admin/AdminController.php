<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }

    public function login_submit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credential = [
            'email' => $request->email,
            'password' => $request->password
        ];
        

        // $credential = $request->only('email','password');
            
        if(Auth::attempt($credential)) {


            $user = Auth::user();
            $verificationCode = random_int(100000,999999);
            session(['verification_code'=>$verificationCode, 'user_id'=>$user->id]);
            if ($request->user()->role === 'admin') {
                Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));
                Auth::logout();
                return redirect()->intended(route('custom.verification.form'))->with('status', 'Verification Code Send to your Email');
            } elseif ($request->user()->role === 'user') {
                return redirect()->intended(route('user.dashboard'))->with('success', 'User Login Successfully');
            } 
            return redirect()->back()->withErrors('email','Invalid Credentials Provided');
            
        } else {
            return redirect()->route('admin_login')->with('error', 'Information is not correct!');
        }
    }

    public function ShowVerification()
    {
       return view('admin.verify');
    }

    public function VerificationVerify(Request $request)
    {
        $request->validate(['code' => 'required|numeric']);

        if($request->code == session('verification_code')){
            Auth::loginUsingId(session('user_id'));
            session()->forget('verification_code','user_id');
            return redirect()->intended(route('admin.dashboard'))->with('status', 'User Login Successfully with Code');
        }
        return redirect()->route('custom.verification.form')->with('code','Invalid verification code');
    }


        /**
     * Destroy an authenticated session.
     */
    public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
