@extends('layouts.layout')

@section('title', 'Редактировать бронь')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="admin-form">
        @csrf
        @method('PUT')

        <label for="user_id">Пользователь</label>
        <select id="user_id" name="user_id" class="admin-input" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $booking->user_id == $user->id ? 'selected' : '' }}>
                    {{ $user->surname }} {{ $user->name }}
                </option>
            @endforeach
        </select>

        <label for="format_id">Формат</label>
        <select id="format_id" name="format_id" class="admin-input" required>
            @foreach($formats as $format)
                <option value="{{ $format->id }}" {{ $booking->format_id == $format->id ? 'selected' : '' }}>
                    {{ $format->name }} — {{ $format->price }} ₽
                </option>
            @endforeach
        </select>

        <label for="quantity">Количество гостей</label>
        <input type="number" id="quantity" name="quantity" class="admin-input" value="{{ old('quantity', $booking->quantity) }}" min="1" max="6" required>

        <label for="date">Дата и время</label>
        <input type="datetime-local" id="date" name="date" class="admin-input" value="{{ old('date', \Carbon\Carbon::parse($booking->date)->format('Y-m-d\TH:i')) }}" required>

        <button type="submit" class="admin-submit">СОХРАНИТЬ</button>
    </form>

</div>
@endsection