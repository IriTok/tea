@extends('layouts.layout')

@section('title', 'Tea')
@push('styles')
    @vite(['resources/css/home.css', 'resources/css/card.css'])
@endpush
@section('content')
<div class="block1-home">
    <div class="block1-card">
        <a href="{{ route('catalog') }}">
            <img class="block1-img" src="{{ asset('image/icon_catalog.png') }}" alt="Каталог">
            <div class="block1-overlay">
                <span class="block1-text">Каталог</span>
            </div>
        </a>
    </div>
    <div class="block1-card">
        <a href="{{ route('booking.create') }}">
            <img class="block1-img" src="{{ asset('image/icon_booking.png') }}" alt="Запись">
            <div class="block1-overlay">
                <span class="block1-text">Запись</span>
            </div>
        </a>
    </div>
</div>
<div class="block2-container">
    <h2>Новый товары</h2>
    <div class="latest-products">
        @foreach($latestProducts as $product)
        @include('layouts.card', ['product' => $product])
        @endforeach
    </div>
</div>
@endsection
