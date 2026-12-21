@extends('layouts.layout')

@section('title', 'Редактировать пользователя')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="admin-form">
        @csrf
        @method('PUT')

        <label for="surname">Фамилия</label>
        <input type="text" id="surname" name="surname" class="admin-input" value="{{ old('surname', $user->surname) }}" required>

        <label for="name">Имя</label>
        <input type="text" id="name" name="name" class="admin-input" value="{{ old('name', $user->name) }}" required>

        <label for="patronymic">Отчество</label>
        <input type="text" id="patronymic" name="patronymic" class="admin-input" value="{{ old('patronymic', $user->patronymic) }}">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="admin-input" value="{{ old('email', $user->email) }}" required>

        <label for="phone">Телефон</label>
        <input type="tel" id="phone" name="phone" class="admin-input" value="{{ old('phone', $user->phone) }}" required>

        <label for="login">Логин</label>
        <input type="text" id="login" name="login" class="admin-input" value="{{ old('login', $user->login) }}" required>

        <label for="role">Роль</label>
        <select id="role" name="role" class="admin-input" required>
            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Пользователь</option>
            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Администратор</option>
        </select>

        <button type="submit" class="admin-submit">СОХРАНИТЬ</button>
    </form>

</div>
@endsection