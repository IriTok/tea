@extends('layouts.layout')

@section('title', 'Админ-панель')

@push('styles')
    @vite('resources/css/admin/admin.css')
@endpush

@section('content')
<div class="container">
    <div class="admin-dashboard">

        <a href="{{ route('admin.products.index') }}" class="admin-link">ТОВАРЫ</a>
        <a href="{{ route('admin.categories.index') }}" class="admin-link">КАТЕГОРИИ</a>
        <a href="{{ route('admin.flavors.index') }}" class="admin-link">ВКУСЫ</a>
        <a href="{{ route('admin.bookings.index') }}" class="admin-link">БРОНИ</a>
        <a href="{{ route('admin.orders.index') }}" class="admin-link">ЗАКАЗЫ</a>
        <a href="{{ route('admin.users.index') }}" class="admin-link">ПОЛЬЗОВАТЕЛИ</a>

    </div>
</div>
@endsection