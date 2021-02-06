<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return redirect('signup');
        // return redirect('login');
    }

    public function userLogin(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->loginValidation($request);
            $credentials = $request->only('email', 'password');
            $credentials['status'] = 1;

            if (Auth::attempt($credentials)) {
                return redirect()->route('userDashboard');
            } else {
                $request->session()->flash('alert-danger', 'You have entered invalid username or password.');
                return redirect('login')->withInput();
            }
            //dd($request->all());
        }

        return view('user.Auth.login');
    }
    public function userRegister(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->registerValidation($request);
            $user_data = $request->except('_token', 'cpassword');
            $user_data['password'] = bcrypt($user_data['password']);

            $timestamp = strtotime($user_data['dob']);
            $user_data['dob'] = date('Y-m-d', $timestamp);
            $user = User::create($user_data);
            $request->session()->flash('alert-success', 'Your registration successfully. Now you able to login.');

            $minutes = 2629746;
            // return redirect()->route('login')->withCookie(cookie()->forever('CookieName', 'user_cookies'));
            return redirect()->route('login')->withCookie(Cookie::make('CookieName', $user, $minutes));
        }

        $value = $request->cookie('CookieName');
        if ($value) {
            //Cookie::forget('CookieName');
            return  redirect('login');
        } else {
            return view('user.Auth.register');
        }
    }

    public function userDashboard()
    {
        dd('User dashboard', Auth::user()->toArray());
    }

    public function forgetPassword()
    {
        return view('user.Auth.password');
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    public function userLogout(Request $request)
    {
        Auth::logout();

        $request->session()->flash('alert-success', 'Logout successfully.');
        return  redirect('login');
    }

    public function loginValidation($request)
    {
        $rules = [
            'email' => ['required', 'email', 'exists:users'],
            'password' => 'required|min:6',
        ];
        $message = [];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function registerValidation($request, $id = '')
    {
        $rules = [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'dob' => ['required'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],

            'password' => 'required|min:6',
            'cpassword' => 'required|same:password'
        ];
        $message = [
            'first_name.required' => 'Please fill your first name.',
            'last_name.required' => 'Please fill your last name.',
            'email.required' => 'Please fill your email id.',
            'dob.required' => 'Please fill your date of birth.',
            // 'password.required' => 'Please fill your date of birth.',
            // 'rpassword.same' => 'Please fill your date of birth.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }
}
