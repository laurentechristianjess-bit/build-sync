<?php namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\Registrar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Hash;
use App\User; 
class AuthController extends Controller {




	public function __construct(Guard $auth, Registrar $registrar)
	{
		$this->auth = $auth;
		$this->registrar = $registrar;

		$this->middleware('guest', ['except' => 'getLogout']);
	}
	public function index(){

		return view('auth.login');
	}

	public function login(Request $request)
	{
		// Validate input (Laravel 5.0 style)
		$validator = Validator::make($request->all(), [
			'username' => 'required',
			'password' => 'required',
		]);

		if ($validator->fails()) {
			return redirect()->back()
				->withErrors($validator)
				->withInput();
		}

		// Find user (case-sensitive check)
		$user = User::where('username', $request->input('username'))->first();

		if ($user && $user->username === $request->input('username')) {
			if (Hash::check($request->input('password'), $user->password)) {
				Auth::login($user);
				return redirect()->intended('home');
			} else {
				return redirect()->back()->withErrors(['login' => 'Invalid password.']);
			}
		}

		return redirect()->back()->withErrors(['login' => 'Invalid username or password']);
	}

	public function getLogout()
    {
        Auth::logout();
        return redirect('/auth/login');
    }

}
