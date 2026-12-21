@extends('layouts.layout')

@section('title', 'Категории')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <a href="{{ route('admin.categories.create') }}" class="admin-create">СОЗДАТЬ</a>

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
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->slug }}</td>
                    <td class="admin-actions">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="admin-edit">
                            <img src="{{ asset('image/pen.png') }}" alt="Редактировать">
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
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