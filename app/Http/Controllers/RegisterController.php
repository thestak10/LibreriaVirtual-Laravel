<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register');
    }

    public function register (Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required','string' ,'email','unique:users','max:255'],
            'password' => ['required','confirmed'],                                 //confirmed comprueba que sean iguales los dos campos de contrasenas en el formulario
            'phone_number' => ['required','string','min:9','max:9'],
            'address' => ['required','string','max:255'],
            'zip_code' => ['required','string','min:5','max:5'],
            'dni' => ['required','string','unique:users','min:9','max:9'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone_number' => $validated['phone_number'],
            'address' => $validated['address'],
            'zip_code' => $validated['zip_code'],
            'dni' => $validated['dni'],
        ]);


        Auth::login($user);     //Usado en clase para loguear al usuario directamente despues del registro

        return redirect()->route('books.index');

    }
}
