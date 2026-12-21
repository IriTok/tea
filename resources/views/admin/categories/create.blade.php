@extends('layouts.layout')

@section('title', 'Создать категорию')

@push('styles')
    @vite('resources/css/admin.css')
@endpush

@section('content')
<div class="admin-page">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="admin-form">
        @csrf

        <label for="name">Название</label>
        <input type="text" id="name" name="name" class="admin-input" value="{{ old('name') }}" required>

        <button type="submit" class="admin-submit">СОХРАНИТЬ</button>
    </form>

</div>
@endsection