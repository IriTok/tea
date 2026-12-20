@extends('layouts.layout')

@section('title', 'Корзина')

@push('styles')
    @vite('resources/css/cart.css')
@endpush

@section('content')
<div class="cart-page">
    @if(empty($cart))
        <p class="cart-empty">Корзина пуста</p>
    @else
        <div id="cart-container">
            @foreach($cart as $id => $item)
                <div class="cart-item product-card">
                    <div class="cart-item-image">
                        <img src="{{ asset('image/' . $item['image']) }}" alt="{{ $item['name'] }}">
                    </div>

                    <div class="cart-item-info">
                        <h3 class="cart-item-title">{{ $item['name'] }}</h3>

                        <div class="cart-item-bottom">
                            <div class="quantity-counter" data-price="{{ $item['price'] }}" data-product-id="{{ $id }}">
                            <button type="button" class="quantity-btn quantity-minus">−</button>
                            <span class="quantity-value">{{ $item['quantity'] }}</span>
                            <button type="button" class="quantity-btn quantity-plus">+</button>
                        </div>

                            <span class="cart-item-details product-price">{{ $item['price'] * $item['quantity'] }} ₽</span>
                        </div>
                    </div>

                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="cart-item-remove">
                        @csrf
                        @method('DELETE')
                        <button type="submit">✕</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="cart-total">
            ИТОГО: <span id="cart-total">{{ $total }}</span> ₽
        </div>

        <a href="{{ route('checkout') }}" class="cart-checkout">
            ПЕРЕЙТИ К ОФОРМЛЕНИЮ
        </a>
    @endif
</div>
@endsection