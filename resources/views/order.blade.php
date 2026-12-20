@extends('layouts.layout')

@section('title', 'Оформление заказа')

@push('styles')
    @vite('resources/css/order.css')
@endpush

@section('content')
<div class="container">
    <form action="{{ route('checkout.store') }}" method="POST" class="checkout-form">
        @csrf

        <input type="text" name="name" class="checkout-input" placeholder="ФИО"
               value="{{ old('name', $user->surname . ' ' . $user->name . ' ' . $user->patronymic) }}" required>

        <input type="tel" id="phone" name="phone" class="checkout-input" placeholder="ТЕЛЕФОН"
               value="{{ old('phone', $user->phone) }}" required>

        <input type="email" name="email" class="checkout-input" placeholder="EMAIL"
               value="{{ old('email', $user->email) }}" required>

        <div class="delivery-tabs">
            <button type="button" class="delivery-tab active" data-delivery="pickup">САМОВЫВОЗ</button>
            <button type="button" class="delivery-tab" data-delivery="delivery">ДОСТАВКА</button>
        </div>

        <input type="hidden" name="delivery_method" id="delivery_method" value="pickup">

        <input type="text" name="address" id="address" class="checkout-input" placeholder="АДРЕС ДОСТАВКИ"
       value="{{ old('address', $user->address ?? '') }}"
       style="{{ old('delivery_method', 'pickup') === 'delivery' ? '' : 'display: none;' }}"
       {{ old('delivery_method', 'pickup') === 'delivery' ? '' : 'disabled' }}>

        <div class="checkout-total">
            ИТОГО: {{ $total }} ₽
        </div>

        <button type="submit" class="checkout-submit">ОФОРМИТЬ</button>
    </form>

</div>
@endsection