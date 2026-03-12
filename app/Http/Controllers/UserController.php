<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
     
    public function show_registration()
    {
       return view('registration');
    }

    public function show_login()
    {
       return view('login');
    }

    public function registration(Request $request)
    {
       $validator= Validator::make($request->all(),
       [
        'username' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:10'
       ],
       [
        'password.min' => 'Min 10 ',
        'password.required' => 'Must have',
        'username.required' => 'Must have',
        'email.required' => 'Must have',
        'email.unique' => 'This email already in use',
       ]);

       if($validator->fails()){
        return redirect('/registration')->withErrors($validator);
       }

       $validated = $validator->validated();

       $user = User::create([
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
       ]);

       Auth::login($user);
       $request->session()->regenerate();

       return redirect('/login')->with('success');
    }

    public function login(Request $request)
    {
       $credentials = Validator::make($request->all(),
       [
        'email' => 'required|email|exists:users,email',
        'password' => 'required|string|min:10'
       ],
       [
        'password.min' => 'Min 10 ',
        'password.required' => 'Must have',
        'email.required' => 'Must have',
        'email.exist' => 'This useer was not found',
        'email.email' => 'Must be an email',
       ]
       );

       if ($credentials->fails()){
        return redirect('/login')->withErrors($credentials);
       }

       $data = $credentials->validated();

       if(Auth::attempt(
        ['email'=> $data['email'],
        'password'=> $data['password'],
       ]))

       {
        $user = Auth::user();
        $request->session()->regenerate();

        return redirect('/home')->with('success');
       } else {

        return back()->withErrors(['email'=> 'Email or password is not correct']);
       }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->regenerate();
        $request->session()->forget('id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with('success');
    }

}
