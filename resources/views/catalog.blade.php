@extends('layouts.layout')

@section('title', 'Каталог')
@push('styles')
    @vite(['resources/css/home.css', 'resources/css/card.css', 'resources/css/filter.css'])
@endpush
@section('content')
<div>
    <button type="button" class="btn filter-toggle-btn" id="toggle-filters-btn">ФИЛЬТРЫ</button>

    <div class="filters-wrapper" id="filters-wrapper">
        <div class="filters-inner">
            <form id="filters-form" data-url="{{ route('catalog')}}">
                <div class="filter-group">
                    <h4>РЕГИОНЫ</h4>
                    <div class="filter-options">
                        @foreach($countries as $country)
                            <label class="filter-option">
                                <input type="checkbox" name="country[]" value="{{$country}}">
                                <span>{{$country}}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="filter-group">
                    <h4>ВИД</h4>
                    <div class="filter-options">
                        @foreach($types as $type)
                            <label class="filter-option">
                                <input type="checkbox" name="type[]" value="{{$type}}">
                                <span>{{$type}}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="filter-group">
                    <h4>МАТЕРИАЛ</h4>
                    <div class="filter-options">
                        @foreach($materials as $material)
                            <label class="filter-option">
                                <input type="checkbox" name="material[]" value="{{$material}}">
                                <span>{{$material}}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="filter-group">
                    <h4>ВКУС</h4>
                    <div class="filter-options">
                        @foreach($flavors as $id => $flavorName)
                            <label class="filter-option">
                                <input type="checkbox" name="flavors[]" value="{{$id}}">
                                <span>{{$flavorName}}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="products-container" id="products-container">
        @foreach($products as $product)
            @include('layouts.card')
        @endforeach
    </div> 
</div>
@endsection