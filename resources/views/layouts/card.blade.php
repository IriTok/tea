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
        @php $cartQty = $cart[$product->id]['quantity'] ?? 1; @endphp
        <span class="product-price" data-base-price="{{ $product->price }}">{{ (int)($product->price * $cartQty) }} ₽</span>
        <span class="product-weight">50 гр.</span>
            @if(isset($cart[$product->id]))
                <span class="product-added">Добавлено</span>
            @else
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="add-to-cart-form">
                    @csrf
                    <input type="hidden" name="quantity" value="{{ $cartQty }}" class="quantity-input">
                    <button type="submit" class="product-buy">
                        @if($loop->even)
                            <img src="{{ asset('image/dark-cart.png') }}" alt="В корзину">
                        @else
                            <img src="{{ asset('image/cart.png') }}" alt="В корзину">
                        @endif
                    </button>
                </form>
            @endif
        </div>
        <div class="quantity-counter" data-price="{{ $product->price }}" data-product-id="{{ $product->id }}">
            <button type="button" class="quantity-btn quantity-minus">−</button>
            <span class="quantity-value">{{ $cartQty }}</span>
            <button type="button" class="quantity-btn quantity-plus">+</button>
        </div>
    </div>
    </div>