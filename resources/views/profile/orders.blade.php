@extends('layouts.layout')

@section('title', 'Заказы')

@push('styles')
    @vite('resources/css/orders.css')
@endpush

@section('content')
<div class="container">
<div class="orders-page">
    @if($orders->isEmpty())
        <p class="orders-empty">Заказов пока нет</p>
    @else
        @foreach($orders as $order)
            <div class="order-card">

                <div class="order-header">
                    <span class="order-number">Заказ №{{ $order->id }}</span>
                    <span class="order-status">Статус: {{ $order->status }}</span>
                    <span class="order-recipient">Получатель: {{ $order->user->surname }} {{ $order->user->name }} {{ $order->user->patronymic }}</span>
                    <span class="order-date">Дата заказа: {{ $order->created_at->format('d-m-Y') }}</span>
                    <span class="order-total">Сумма: {{ $order->total }} ₽</span>
                </div>

                <div class="order-items">
                    <span class="order-items-title">Состав:</span>

                    @foreach($order->items as $item)
                        <div class="order-item">
                            <div class="order-item-image">
                                <img src="{{ asset('image/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                            </div>

                            <div class="order-item-info">
                                <span class="order-item-name">{{ $item->product->name }}</span>
                                <span class="order-item-qty">{{ $item->quantity }} шт — {{ $item->price_at_moment }} ₽</span>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        @endforeach
    @endif
</div>
</div>
@endsection