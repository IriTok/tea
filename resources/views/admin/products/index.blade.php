@extends('layouts.layout')

@section('title', 'Товары')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <a href="{{ route('admin.products.create') }}" class="admin-create">СОЗДАТЬ</a>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Фото</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Остаток</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>
                        <img src="{{ asset('image/' . $product->image) }}" alt="{{ $product->name }}" class="admin-thumb">
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->name ?? '—' }}</td>
                    <td>{{ $product->price }} ₽</td>
                    <td>{{ $product->stock_quantity }}</td>
                    <td class="admin-actions">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="admin-edit">
                            <img src="{{ asset('image/pen.png') }}" alt="Редактировать">
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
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