@extends('layouts.layout')

@section('title', 'Новый пароль')

@push('styles')
    @vite('resources/css/login.css')
@endpush

@section('content')
<form action="{{ route('password.update') }}" method="POST" class="login-form">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <label for="email">Email</label>
    <input type="email" id="email" name="email" class="form-input" value="{{ old('email', $email) }}" readonly>

    <label for="password">Новый пароль</label>
    <input type="password" id="password" name="password" class="form-input" required>

    <label for="password_confirmation">Повторите пароль</label>
    <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" required>

    <button type="submit" class="submit-btn">СОХРАНИТЬ ПАРОЛЬ</button>
</form>
@endsection