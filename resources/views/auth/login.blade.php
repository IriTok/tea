@extends('layouts.layout')
@section('title', 'Вход')
@push('styles')
    @vite('resources/css/login.css')
@endpush
@section('content')
<form action="{{ route('login') }}" method="post" class="login-form">
    @csrf
    <div class="input-group">
        <input type="email" class="form-input" placeholder="EMAIL" name="email" value="{{ old('email') }}">
    </div>

    <div class="input-group">
        <input type="password" class="form-input" placeholder="ПАРОЛЬ" name="password">
    </div>

    <button type="submit" class="submit-btn">ВОЙТИ</button>
    <a href="{{route ('register')}}">ЗАРЕГИСТРИРОВАТЬСЯ</a>
</form>
@endsection