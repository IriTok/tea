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
<div class="block3-container">
    <h2>О нас</h2>
    <div>
        <img src="{{asset('image/banner-us.png')}}" alt="О нас">
        <div class="block3-text">
            <p>
                <span>Больше, чем просто чайная</span><br><br>

Наша история началась с желания создать пространство, где древние традиции чаепития органично вписываются в современный ритм жизни. Мы ушли от формата пыльных лавок и создали место, куда приятно зайти за быстрой чашкой напитка или остаться на несколько часов за неспешной беседой.<br><br>

<span>Что мы предлагаем:</span><br>
• <span>Чай:</span> Мы лично отбираем сорта у проверенных фермеров. В нашем ассортименте — от классических китайских улунов до авторских травяных сборов. <br>
• <span>Оборудование:</span> Помогаем подобрать инвентарь для дома и профессионалов — от изящных гайваней до современных чайников и аксессуаров. <br>
• <span>Сувениры:</span> Керамика ручной работы, эко-упаковка и готовые подарочные наборы для тех, кто ценит вещи с характером. <br>
• <span>Чайные церемонии:</span> Проводим камерные дегустации и мастер-классы в современном интерактивном формате. Это не скучные лекции, а погружение в мир вкусов и ароматов.<br><br>

<span>Наша миссия</span><br>
Мы верим, что чай — это инструмент для замедления и общения. Наша цель — сделать культуру чая понятной и доступной, помогая вам находить вдохновение и гармонию в каждой чашке.
            </p>
        </div>
    </div>
</div>
@endsection