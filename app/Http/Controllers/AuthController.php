<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login'); // resources/views/login.blade.php
    }

    public function login(Request $request)
    {
        // Formadan gelen maglumatlar
        $username = $request->input('username');
        $password = $request->input('password');

        // Dogry (seniň isleýäniň) maglumatlar:
        $correctUsername = 'capa';
        $correctPassword = '12345678';

        if ($username === $correctUsername && $password === $correctPassword) {
            // Ulgamda sesiya bellik (isleseň ulan)
            $request->session()->put('user', $correctUsername);

            // Ulgamda menu.index rout-a geç
            return redirect()->route('menu.index');
        }

        // Ýalňyş bolsa yzyna we hata habary bilen
        return back()->with('error', 'Nädogry login ýa-da parol girizdiň!');
    }

    // Isleseň logout hem goşup bilersiň:
    public function logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect()->route('welcome');
    }
}
