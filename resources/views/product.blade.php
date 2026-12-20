@extends('layouts.layout')

@section('title', $product->name)
@push('styles')
    @vite('resources/css/product.css')
@endpush
@section('content')
<div class="product-page">

    <div class="product-main">
        <div class="product-main-image">
            <img src="{{ asset('image/' . $product->image) }}" alt="{{ $product->name }}">
        </div>

        <div class="product-main-info">
            <h1 class="product-main-title">{{ $product->name }}</h1>

            <div class="product-meta">
                <p><strong>Регион:</strong> {{ $product->country }}</p>
                <p><strong>Вид чая:</strong> {{ $product->type }}</p>
                <p><strong>Тип сырья:</strong> {{ $product->material }}</p>
            </div>
            @php $cartQty = $cart[$product->id]['quantity'] ?? 1; @endphp
            <div class="price-weight-container">
                <span class="product-price" data-base-price="{{ $product->price }}">{{ (int)($product->price * $cartQty) }} ₽</span>
                <span class="product-weight">50 гр.</span>
            </div>
        
            <div class="counter-cart-container">
                <div class="quantity-counter" data-price="{{ $product->price }}" data-product-id="{{ $product->id }}">
                    <button type="button" class="quantity-btn quantity-minus">−</button>
                    <span class="quantity-value">{{ $cartQty }}</span>
                    <button type="button" class="quantity-btn quantity-plus">+</button>
                </div>
                @if(isset($cart[$product->id]))
                <span class="product-added">Добавлено</span>
                @else
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                        @csrf
                        <input type="hidden" name="quantity" value="{{ $cartQty }}" class="quantity-input">
                        <button type="submit" class="product-buy">В КОРЗИНУ</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="product-flavors">
        <h2>Вкусовые оттенки</h2>
            @foreach($product->flavors as $flavor)
                <div class="flavor-item">
                    <span class="flavor-name">{{ $flavor->name }}</span>
                    <div class="flavor-bar">
                        <div class="flavor-fill" style="width: {{$flavor->pivot->intensity}}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

    <div class="product-description">
        <h2>Описание</h2>
        <p>{{ $product->description }}</p>
    </div>

</div>
@endsection