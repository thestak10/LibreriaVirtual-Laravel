<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;


class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('login');
    }

    public function login (Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if(Auth::attempt($validated)){
            $request->session()->regenerate();
            return redirect()->route('books.index');
        }

        throw ValidationException::withMessages([                //usado en clase
            'credentials' => 'Email y/o password incorrectos.'
        ]);
    }


    public function logout (Request $request){

        Auth::logout();                         //borra el usuario de la memoria y despues destruimos la sesion
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('books.index');
    }
}
