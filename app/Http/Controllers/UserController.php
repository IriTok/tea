<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $breadcrumbs = [
            'Главная' => route('home'),
            'Профиль' => null,
        ];
        return view('profile.index', compact('user', 'breadcrumbs'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);
    
        $request->merge(['phone' => $cleanPhone]);
        $request->validate([
            'surname' => 'required|string|max:50',
            'name' => 'required|string|max:50',
            'patronymic' => 'nullable|string|max:50',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:11|unique:users,phone,' . $user->id,
            'login' => 'required|string|max:50|unique:users,login,' . $user->id,
        ]);

        $user->update([
            'surname' => $request->surname,
            'name' => $request->name,
            'patronymic' => $request->patronymic,
            'email' => $request->email,
            'phone' => $cleanPhone,
            'login' => $request->login,
        ]);

        return redirect()->route('profile.index')->with('success', 'Профиль обновлён');
    }
}