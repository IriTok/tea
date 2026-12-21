<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm() 
    {
        return view('auth/login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ])) {
            $request->session()->regenerate();
            session()->flash('success', 'Вы вошли');

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended('/');
        }

        return redirect()->back()->with('error', 'Неверный логин или пароль');
    }

    public function showRegisterForm()
    {
        return view('auth/registration');
    }

    public function register(Request $request)
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);
    
        $request->merge(['phone' => $cleanPhone]);

        $request->validate([
            'surname' => 'required|string',
            'name' => 'required|string',
            'patronymic' => 'nullable|string',
            'login' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string|size:11',
            'password' => 'required|confirmed|min:6',
        ]);
        
        $user = User::create([
            'surname' => $request->surname,
            'name' => $request->name,
            'patronymic' => $request->patronymic,
            'login' => $request->login,
            'email' => $request->email,
            'phone' => $cleanPhone,
            'password' => bcrypt($request->password),
        ]);

        session()->flash('success', 'Регистрация пройдена');
        Auth::login($user);

        return redirect()->intended('/');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget('cart');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

