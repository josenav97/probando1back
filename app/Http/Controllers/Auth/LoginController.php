<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
     // ⬇️ Este método bloquea login manual de usuarios tipo guestXXX@activit.me
    public function credentials(Request $request)
    {
        $email = $request->input('email');

        if (str_ends_with($email, '@activit.me') && str_starts_with($email, 'guest')) {
            throw ValidationException::withMessages([
                'email' => ['Guest accounts can only be used via guest access.'],
            ]);
        }

        return $request->only($this->username(), 'password');
    }
}
