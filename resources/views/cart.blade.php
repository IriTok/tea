@extends('layouts.layout')

@section('title', 'Tea')
@push('styles')
    @vite(['resources/css/home.css', 'resources/css/card.css'])
@endpush
@section('content')
<h1>Корзина</h1>

@if(empty($cart))
    <p>Корзина пуста</p>
@else
    <div id="cart-container">
        <table>
            @foreach($cart as $id => $item)
    <tr>
        <td>{{ $item['name'] }}</td>
        <td>{{ $item['price'] }} ₽</td>
        <td>
            <input type="number" class="cart-qty" data-id="{{ $id }}" value="{{ $item['quantity'] }}" min="1">
        </td>
        <td>
            <form action="{{ route('cart.remove', $id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </td>
    </tr>
@endforeach
        </table>

        <p><strong>Итого: {{ $total }} ₽</strong></p>
    </div>
@endif
@endsection