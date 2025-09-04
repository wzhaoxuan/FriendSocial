<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    //
    public function create(){
        return view('auth/login');
    }

    public function store(Request $request){
        $attributes = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

            // Attempt to authenticate the user
            if(!Auth::attempt($attributes)){
                throw ValidationException::withMessages([
                    'email' => 'Your provided credentials could not be verified.'
                ]);
            }
            
            // Regenerate the session when
            request()->session()->regenerate();
            return redirect('/posts');    
    }

    public function destroy(){
        Auth::logout();
        return redirect('/');
    }
}
