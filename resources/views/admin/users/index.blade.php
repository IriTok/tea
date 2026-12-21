@extends('layouts.layout')

@section('title', 'Пользователи')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Email</th>
                <th>Телефон</th>
                <th>Логин</th>
                <th>Роль</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->surname }} {{ $user->name }} {{ $user->patronymic }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->login }}</td>
                    <td>{{ $user->role }}</td>
                    <td class="admin-actions">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="admin-edit">
                            <img src="{{ asset('image/pen.png') }}" alt="Редактировать">
                        </a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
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