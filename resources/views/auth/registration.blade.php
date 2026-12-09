@extends('layouts.layout')
@section('title', 'Регистрация')
@push('styles')
    @vite('resources/css/login.css')
@endpush
@section('content')
<form action="{{ route('register') }}" method="post" class="login-form">
    @csrf
    <div class="input-group">
        <input type="text" class="form-input" placeholder="Фамилия" name="surname" value="{{ old('surname') }}" required>
    </div>
    <div class="input-group">
        <input type="text" class="form-input" placeholder="Имя" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="input-group">
        <input type="text" class="form-input" placeholder="Отчество" name="patronymic" value="{{ old('patronymic') }}">
    </div>
    <div class="input-group">
        <input type="text" class="form-input" placeholder="Логин" name="login" value="{{ old('login') }}" required>
    </div>
    <div class="input-group">
        <input type="email" class="form-input" placeholder="Email" name="email" value="{{ old('email') }}" required>
    </div>
    <div class="input-group">
        <input type="tel" id="phone" class="form-input" placeholder="Телефон" name="phone" value="{{ old('phone') }}" required>
    </div>
    <div class="input-group">
        <input type="password" class="form-input" placeholder="Пароль" name="password" required>
    </div>
    <div class="input-group">
        <input type="password" class="form-input" placeholder="Повторите пароль" name="password_confirmation" required>
    </div>
    
    <button type="submit" class="submit-btn">ЗАРЕГИСТРИРОВАТЬСЯ</button>
    <a href="{{route ('login')}}">ВОЙТИ</a>
</form>
@endsection