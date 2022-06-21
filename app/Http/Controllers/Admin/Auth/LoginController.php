<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    // use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected function redirectTo()
    {
        if (Auth::guard('admin')->check()) {
            return redirect('admin/home');
        }

        return redirect('admin/login');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('admin.guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // validation
        $this->validate($request, [
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials = $request->only(
            'username',
            'password'
        );

        // set the remember me cookie if the user check the box
        $remember = ($request->has('remember')) ? true : false;

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            return $this->redirectTo();
        }

        return redirect('admin/login')->withErrors(['username' => 'Invalid credentials.']);
    }


    public function logout()
    {        
        Auth::guard('admin')->logout();
        return redirect('admin/login');
    }
}
