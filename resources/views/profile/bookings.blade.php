@extends('layouts.layout')

@section('title', 'Записи')

@push('styles')
    @vite('resources/css/bookings.css')
@endpush

@section('content')
<div class="bookings-page">
    @if($bookings->isEmpty())
        <p class="bookings-empty">Записей пока нет</p>
    @else
        @foreach($bookings as $booking)
            <div class="booking-card">
                <p class="booking-format">Формат: {{ $booking->format->name ?? '—' }}</p>
                <p class="booking-guests">Гостей: {{ $booking->quantity }}</p>
                <p class="booking-date">Дата и время: {{ \Carbon\Carbon::parse($booking->date)->format('d-m-Y H:i') }}</p>
                <p class="booking-total">Сумма: {{ $booking->total }} ₽</p>

                <form action="{{ route('profile.bookings.cancel', $booking->id) }}" method="POST" class="booking-cancel-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="booking-cancel">ОТМЕНИТЬ</button>
                </form>
            </div>
        @endforeach
    @endif

</div>
@endsection