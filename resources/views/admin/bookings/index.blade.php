@extends('layouts.layout')

@section('title', 'Брони')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <a href="{{ route('admin.bookings.create') }}" class="admin-create">СОЗДАТЬ</a>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Пользователь</th>
                <th>Формат</th>
                <th>Гостей</th>
                <th>Дата и время</th>
                <th>Сумма</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->user->surname }} {{ $booking->user->name }}</td>
                    <td>{{ $booking->format->name ?? '—' }}</td>
                    <td>{{ $booking->quantity }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->date)->format('d-m-Y H:i') }}</td>
                    <td>{{ $booking->total }} ₽</td>
                    <td class="admin-actions">
                        <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="admin-edit">
                            <img src="{{ asset('image/pen.png') }}" alt="Редактировать">
                        </a>
                        <form action="{{ route('admin.bookings.destroy', $booking->id) }}" method="POST">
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