<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Пользователи' => null,
        ];
        
        return view('admin.users.index', compact('users', 'breadcrumbs'));
    }

    public function edit(User $user)
    {
        
        $breadcrumbs = [
            'Админка' => route('admin.dashboard'),
            'Пользователи' => route('admin.categories.index'),
            'Редактировать' => null,
        ];
        
        return view('admin.users.edit', compact('user', 'breadcrumbs'));
    }

    public function update(Request $request, User $user)
    {
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);
        $request->merge(['phone' => $cleanPhone]);
        
        $request->validate([
            'surname' => 'required|string|max:50',
            'name' => 'required|string|max:50',
            'patronymic' => 'nullable|string|max:50',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|size:11|unique:users,phone,' . $user->id,
            'login' => 'required|string|max:50|unique:users,login,' . $user->id,
            'role' => 'required|in:user,admin',
        ]);

        $user->update([
            'surname' => $request->surname,
            'name' => $request->name,
            'patronymic' => $request->patronymic,
            'email' => $request->email,
            'phone' => $cleanPhone,
            'login' => $request->login,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Пользователь обновлён');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'Нельзя удалить самого себя');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Пользователь удалён');
    }
}