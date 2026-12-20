@extends('layouts.layout')

@section('title', $user->name)

@push('styles')
    @vite('resources/css/profile.css')
@endpush

@section('content')
<div class="container">
<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
    @csrf
    @method('PATCH')

    <div class="profile-field">
        <label for="surname">Фамилия</label>
        <input type="text" id="surname" name="surname" class="profile-input" placeholder="Фамилия" value="{{ old('surname', $user->surname) }}" required>
    </div>

    <div class="profile-field">
        <label for="name">Имя</label>
        <input type="text" id="name" name="name" class="profile-input" placeholder="Имя" value="{{ old('name', $user->name) }}" required>
    </div>

    <div class="profile-field">
        <label for="patronymic">Отчество</label>
        <input type="text" id="patronymic" name="patronymic" class="profile-input" placeholder="Отчество" value="{{ old('patronymic', $user->patronymic) }}">
    </div>

    <div class="profile-field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="profile-input" placeholder="Email" value="{{ old('email', $user->email) }}" required>
    </div>

    <div class="profile-field">
        <label for="phone">Телефон</label>
        <input type="tel" id="phone" name="phone" class="profile-input" placeholder="Телефон" value="{{ old('phone', $user->phone) }}" required>
    </div>

    <div class="profile-field">
        <label for="login">Логин</label>
        <input type="text" id="login" name="login" class="profile-input" placeholder="Логин" value="{{ old('login', $user->login) }}" required>
    </div>

    <button type="submit" class="profile-submit">СОХРАНИТЬ</button>
</form>
</div>
@endsection