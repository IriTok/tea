@extends('layouts.layout')

@section('title', 'Вкусы')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <a href="{{ route('admin.flavors.create') }}" class="admin-create">СОЗДАТЬ</a>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>NAME</th>
                <th>SLUG</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($flavors as $flavor)
                <tr>
                    <td>{{ $flavor->id }}</td>
                    <td>{{ $flavor->name }}</td>
                    <td>{{ $flavor->slug }}</td>
                    <td class="admin-actions">
                        <a href="{{ route('admin.flavors.edit', $flavor->id) }}" class="admin-edit">
                            <img src="{{ asset('image/pen.png') }}" alt="Редактировать">
                        </a>
                        <form action="{{ route('admin.flavors.destroy', $flavor->id) }}" method="POST">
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