<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\SuperAdmin;
use Carbon\Carbon;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('super_admin.auth.forget');
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:super_admins,email']);
        
        $admin = SuperAdmin::where('email', $request->email)->first();
        $otp = rand(100000, 999999);
        $token = Str::random(60);
        
        $admin->otp = $otp;
        $admin->otp_expires_at = Carbon::now()->addMinutes(10);
        $admin->password_reset_token = $token;
        $admin->save();
        
        Mail::send('emails.otp', ['otp' => $otp], function($message) use ($request) {
            $message->to($request->email);
            $message->subject('Your OTP for Password Reset');
        });

        return redirect()->route('super.admin.reset-password', $token)->with('success', 'OTP has been sent to your email.');
    }

    public function showResetPasswordForm($token)
    {
        return view('super_admin.auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'otp' => 'required|integer',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = SuperAdmin::where('password_reset_token', $request->token)
                      ->where('otp', $request->otp)
                      ->where('otp_expires_at', '>=', Carbon::now())
                      ->first();

        if (!$admin) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $admin->password = Hash::make($request->password);
        $admin->otp = null;
        $admin->otp_expires_at = null;
        $admin->password_reset_token = null;
        $admin->save();

        return redirect()->route('super.admin.login')->with('success', 'Password has been reset successfully.');
    }
}
