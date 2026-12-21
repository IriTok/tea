@extends('layouts.layout')

@section('title', 'Редактировать товар')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf
        @method('PUT')

        <label for="name">Название</label>
        <input type="text" id="name" name="name" class="admin-input" value="{{ old('name', $product->name) }}" required>

        <label for="category_id">Категория</label>
        <select id="category_id" name="category_id" class="admin-input" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label for="country">Регион</label>
        <input type="text" id="country" name="country" class="admin-input" value="{{ old('country', $product->country) }}" required>

        <label for="type">Вид чая</label>
        <input type="text" id="type" name="type" class="admin-input" value="{{ old('type', $product->type) }}" required>

        <label for="material">Тип сырья</label>
        <input type="text" id="material" name="material" class="admin-input" value="{{ old('material', $product->material) }}" required>

        <div class="product-flavors-edit">
            <label>Вкусы и интенсивность</label>

            @foreach($flavors as $flavor)
                @php
                    $current = $product->flavors->firstWhere('id', $flavor->id);
                    $checked = $current || old('flavors.' . $flavor->id . '.enabled');
                    $intensity = $current->pivot->intensity ?? old('flavors.' . $flavor->id . '.intensity', 0);
                @endphp

                <div class="flavor-row">
                    <label>
                        <input type="checkbox" name="flavors[{{ $flavor->id }}][enabled]" value="1"
                            {{ $checked ? 'checked' : '' }}>
                        {{ $flavor->name }}
                    </label>

                    <input type="number" name="flavors[{{ $flavor->id }}][intensity]"
                        class="admin-input" placeholder="%"
                        min="0" max="100"
                        value="{{ $intensity }}">
                </div>
            @endforeach
        </div>

        <label for="price">Цена</label>
        <input type="number" step="0.01" id="price" name="price" class="admin-input" value="{{ old('price', $product->price) }}" required>

        <label for="stock_quantity">Остаток</label>
        <input type="number" id="stock_quantity" name="stock_quantity" class="admin-input" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>

        <label for="description">Описание</label>
        <textarea id="description" name="description" class="admin-input" rows="5" required>{{ old('description', $product->description) }}</textarea>

        <label>Текущее фото</label>
        <img src="{{ asset('image/' . $product->image) }}" alt="{{ $product->name }}" class="admin-thumb">

        <label for="image">Заменить фото</label>
        <input type="file" id="image" name="image" class="admin-input">

        <button type="submit" class="admin-submit">СОХРАНИТЬ</button>
    </form>

</div>
@endsection