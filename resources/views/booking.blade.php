@extends('layouts.layout')

@section('title', 'Запись')

@push('styles')
    @vite('resources/css/booking.css')
@endpush

@section('content')
<div class="container">

    <form action="{{ route('booking.store') }}" method="POST" class="booking-form">
        @csrf

        <div class="booking-user-info">
            <p><strong>ФИО:</strong> {{ $user->surname }} {{ $user->name }} {{ $user->patronymic }}</p>
            <p><strong>Телефон:</strong> {{ $user->phone }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        </div>

        <div class="booking-note">
            Проверьте данные перед оформлением.
            <a href="{{ route('profile.index') }}">Изменить в случае необходимости</a>
        </div>

        <div class="format-tabs">
            @foreach($formats as $format)
                <label class="format-tab">
                    <input type="radio" name="format_id" value="{{ $format->id }}"
                           data-price="{{ $format->price }}"
                           {{ old('format_id') == $format->id ? 'checked' : '' }}>
                    <span>{{ $format->name }}</span>
                </label>
            @endforeach
        </div>

        <div class="booking-row">
            <div class="booking-guests">
                <span>КОЛИЧЕСТВО ГОСТЕЙ</span>
                <div class="guests-counter">
                    <button type="button" class="quantity-btn quantity-minus">−</button>
                    <span class="quantity-value" id="guests-value">1</span>
                    <button type="button" class="quantity-btn quantity-plus">+</button>
                </div>
                <input type="hidden" name="quantity" id="guests-input" value="1">
            </div>

            <div class="booking-datetime">
                <span>ДАТА И ВРЕМЯ</span>
                <select name="date" id="booking-date" class="booking-input" required>
                    <option value="">Выберите дату</option>
                    @foreach($availableDates as $date)
                        <option value="{{ $date }}">{{ $date }}</option>
                    @endforeach
                </select>
                <select name="time" id="booking-time" class="booking-input" required disabled>
                    <option value="">Сначала выберите дату</option>
                </select>
            </div>
        </div>

        <div class="booking-total">
            ИТОГО: <span id="booking-total">{{ $formats->first()->price ?? 0 }}</span> ₽
        </div>

        <button type="submit" class="booking-submit">ОФОРМИТЬ</button>
    </form>

</div>
@endsection