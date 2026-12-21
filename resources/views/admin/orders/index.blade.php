@extends('layouts.layout')

@section('title', 'Заказы')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Статус</th>
                <th>Сумма</th>
                <th>Дата</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->surname }} {{ $order->user->name }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->total }} ₽</td>
                    <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                    <td class="admin-actions">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="admin-edit">
                            <img src="{{ asset('image/pen.png') }}" alt="Просмотр">
                        </a>
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="admin-delete">
                                <img src="{{ asset('image/trash.png') }}" alt="Удалить">
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection