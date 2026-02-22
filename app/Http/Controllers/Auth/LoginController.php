<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

use Illuminate\Http\Request;
use App\Admin;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

// use Auth;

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

    public function showLoginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);


        $credentials = $request->only('username', 'password');
 
        $admin = Admin::where('username', $credentials['username'])->first();
        // $token = $admin->createToken('mobile')->plainTextToken;

        if($admin && Hash::check($credentials['password'], $admin->password)) {


            // Auth::attempt($admin);
            Auth::guard('admin')->login($admin);


            $request->session()->put([
                'admin_id'    => $admin->id,
                'admin_name'  => $admin->name,
            ]);




            return redirect('/dashboard');
            // return response()->json([
            //     'token' => $token
            // ]);
        };
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function logout(Request $request) {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }


    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}
