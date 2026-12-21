@extends('layouts.layout')

@section('title', 'Создать бронь')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <form action="{{ route('admin.bookings.store') }}" method="POST" class="admin-form">
        @csrf

        <label for="user_id">Пользователь</label>
        <select id="user_id" name="user_id" class="admin-input" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->surname }} {{ $user->name }}</option>
            @endforeach
        </select>

        <label for="format_id">Формат</label>
        <select id="format_id" name="format_id" class="admin-input" required>
            @foreach($formats as $format)
                <option value="{{ $format->id }}">{{ $format->name }} — {{ $format->price }} ₽</option>
            @endforeach
        </select>

        <label for="quantity">Количество гостей</label>
        <input type="number" id="quantity" name="quantity" class="admin-input" value="{{ old('quantity', 1) }}" min="1" max="6" required>

        <label for="date">Дата и время</label>
        <input type="datetime-local" id="date" name="date" class="admin-input" value="{{ old('date') }}" required>

        <button type="submit" class="admin-submit">СОХРАНИТЬ</button>
    </form>

</div>
@endsection