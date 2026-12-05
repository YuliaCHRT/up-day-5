<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'login' => 'required|string|min:6|unique:users|regex:/^[a-zA-Z0-9]+$/',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'full_name' => 'required|string|max:50',
        ],[
            'login.regex' =>'Логин сожержит только латинские буквы и цифры',
            'login.min' =>'Логин должен содержать минимум 6 символов',
            'password.min' =>'Пароль должен содержать минимум 8 символов',
            'login.confirmed' =>'Пароли не совпадают',
        ]);
        $user = User::create([
            'login' => $request->login,
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required'],
            'password' => ['required'],
        ]);

        // Аутентификация по полю login (не email!)
        if (Auth::attempt([
            'login' => $credentials['login'],
            'password' => $credentials['password']
        ])) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        // Если неверно — возвращаем с ошибкой
        return back()->withErrors([
            'login' => 'Неверный логин или пароль.',
        ]);
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
