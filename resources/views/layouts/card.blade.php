<div class="product-card {{$loop->even ? 'card-light' : 'card-dark'}}">
    
    <div class="product-card-image">
        <a href="{{ route('product.show', $product->slug) }}"><img src="{{ asset('image/' . $product->image) }}" alt="{{ $product->name }}"></a>
    </div>
    <div class="product-card-info">
        <a href="{{ route('product.show', $product->slug) }}"><h3 class="product-title">{{ $product->name}}</h3></a>
        <p class="product-desc">{{$product->country}} · {{$product->type}} · {{$product->material}}</p>
        <div class="product-flavors">
            @foreach($product->flavors as $flavor)
                <div class="flavor-item">
                    <span class="flavor-name">{{ $flavor->name }}</span>
                    <div class="flavor-bar">
                        <div class="flavor-fill" style="width: {{$flavor->pivot->intensity}}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="product-bottom">
            <span class="product-price" data-base-price="{{ $product->price }}">{{ (int)$product->price }} ₽</span>
            <span>10 гр.</span>
            @if($loop->even)
            <a href="{{ route('product.show', $product->slug) }}" class="product-buy"><img src="{{ asset('image/dark-cart.png') }}" alt=""></a>
            @else
            <a href="{{ route('product.show', $product->slug) }}" class="product-buy"><img src="{{ asset('image/cart.png') }}" alt=""></a>
            @endif
        </div>
        <div class="quantity-counter" data-price="{{ $product->price }}">
            <button type="button" class="quantity-btn quantity-minus">−</button>
            <span class="quantity-value">1</span>
            <button type="button" class="quantity-btn quantity-plus">+</button>
        </div>
    </div>
</div>