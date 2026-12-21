@extends('layouts.layout')

@section('title', 'Заказ №' . $order->id)

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <div class="admin-info">
        <p><strong>Пользователь:</strong> {{ $order->user->surname }} {{ $order->user->name }} {{ $order->user->patronymic }}</p>
        <p><strong>Телефон:</strong> {{ $order->user->phone }}</p>
        <p><strong>Сумма:</strong> {{ $order->total }} ₽</p>
        <p><strong>Способ получения:</strong> {{ $order->delivery_method === 'delivery' ? 'Доставка' : 'Самовывоз' }}</p>
        @if($order->address)
            <p><strong>Адрес:</strong> {{ $order->address }}</p>
        @endif
        <p><strong>Дата:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>
    </div>

    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" class="admin-form">
        @csrf
        @method('PATCH')

        <label for="status">Статус заказа</label>
        <select id="status" name="status" class="admin-input" required>
            <option value="new" {{ $order->status === 'new' ? 'selected' : '' }}>Новый</option>
            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>В сборке</option>
            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Выполнен</option>
            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Отменён</option>
        </select>

        <button type="submit" class="admin-submit">СОХРАНИТЬ</button>
    </form>

    <h2 class="admin-subtitle">Состав заказа</h2>

    <table class="admin-table">
        <thead>
            <tr>
                <th>Фото</th>
                <th>Товар</th>
                <th>Количество</th>
                <th>Цена на момент покупки</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>
                        <img src="{{ asset('image/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="admin-thumb">
                    </td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }} шт.</td>
                    <td>{{ $item->price_at_moment }} ₽</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection