@extends('layouts.layout')

@section('title', 'Восстановление пароля')

@push('styles')
    @vite('resources/css/login.css')
@endpush

@section('content')
<form action="{{ route('password.email') }}" method="POST" class="login-form">
    @csrf

    <label for="email">Email</label>
    <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required>

    <button type="submit" class="submit-btn">ОТПРАВИТЬ ССЫЛКУ</button>
</form>
@endsection