@extends('layouts.layout')

@section('title', 'Создать товар')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="admin-form">
        @csrf

        <label for="name">Название</label>
        <input type="text" id="name" name="name" class="admin-input" value="{{ old('name') }}" required>

        <label for="category_id">Категория</label>
        <select id="category_id" name="category_id" class="admin-input" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label for="country">Регион</label>
        <input type="text" id="country" name="country" class="admin-input" value="{{ old('country') }}" required>

        <label for="type">Вид чая</label>
        <input type="text" id="type" name="type" class="admin-input" value="{{ old('type') }}" required>

        <label for="material">Тип сырья</label>
        <input type="text" id="material" name="material" class="admin-input" value="{{ old('material') }}" required>

        <div class="product-flavors-edit">
            <label>Вкусы и интенсивность</label>

            @foreach($flavors as $flavor)
                <div class="flavor-row">
                    <label>
                        <input type="checkbox" name="flavors[{{ $flavor->id }}][enabled]" value="1"
                            {{ isset(old('flavors')[$flavor->id]) ? 'checked' : '' }}>
                        {{ $flavor->name }}
                    </label>

                    <input type="number" name="flavors[{{ $flavor->id }}][intensity]"
                        class="admin-input" placeholder="%"
                        min="0" max="100"
                        value="{{ old('flavors.' . $flavor->id . '.intensity', 0) }}">
                </div>
            @endforeach
        </div>

        <label for="price">Цена</label>
        <input type="number" step="0.01" id="price" name="price" class="admin-input" value="{{ old('price') }}" required>

        <label for="stock_quantity">Остаток</label>
        <input type="number" id="stock_quantity" name="stock_quantity" class="admin-input" value="{{ old('stock_quantity', 0) }}" required>

        <label for="description">Описание</label>
        <textarea id="description" name="description" class="admin-input" rows="5" required>{{ old('description') }}</textarea>

        <label for="image">Изображение</label>
        <input type="file" id="image" name="image" class="admin-input" required>

        <button type="submit" class="admin-submit">СОХРАНИТЬ</button>
    </form>

</div>
@endsection