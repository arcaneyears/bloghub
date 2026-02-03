<?php

namespace App\Http\Controllers;

use App\Http\Requests\loginRequest;
use App\Http\Requests\registerRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

   public function register(registerRequest $request){
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);


        $request->session()->put('user_id', $user->id);
        $request->session()->regenerate();
        return redirect('/home');
    }

   public function login(loginRequest $request){
        $validated = $request->validated();
        $user = User::where('email', $validated['email'])->first();

        if($user && Hash::check($validated['password'], $user->password) ){
            $request->session()->put('user_id', $user->id);
            $request->session()->regenerate();

            return redirect('/home');

        }else{
            return redirect('/login')->withErrors(['email'=>'email or password is incorrect']);
        }




   }

   public function logout(Request $request)
   {
       $request->session()->remove('user_id');
       $request->session()->regenerate();

       return redirect('/login');

   }
}
