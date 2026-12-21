<header class="site-header">
    <div class="container">

        <div class="header-left">
            <a href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.dashboard') : route('home') }}" class="logo-link">
                <img src="{{ asset('image/logo.png') }}" alt="{{ asset('image/no-image.png') }}" class="logo-img">
            </a>
            @if(!Auth::check() || Auth::user()->role !== 'admin')
                <div class="contact-info">
                    <p class="address">Луговская ул, д. 8</p>
                    <a href="tel:+79570000000" class="phone-link">+7 957 000 00 00</a>
                </div>
            @endif
        </div>

        @if(!Auth::check() || Auth::user()->role !== 'admin')
            <nav class="header-nav">
                <ul class="nav-list">
                    <li><a href="{{ route('catalog') }}">КАТАЛОГ</a></li>
                    <li><a href="{{ route('booking.create') }}">ЗАПИСЬ</a></li>
                    <li class="tablet"><a href="{{ route('faq') }}">ДОСТАВКА</a></li>
                    <li class="tablet"><a href="{{ route('faq') }}">ОПЛАТА</a></li>
                </ul>
            </nav>
        @endif

        <div class="header-right">
            @auth
                @if(Auth::user()->role === 'admin')
                    <form action="{{ route('logout') }}" method="POST" class="admin-logout">
                        @csrf
                        <button type="submit" class="icon-link admin-logout-btn">ВЫХОД</button>
                    </form>
                @else
                    <div class="user-dropdown-wrapper">
                        <a href="#" class="icon-link user-dropdown-btn">
                            <img src="{{ asset('image/user.png') }}" alt="{{ asset('image/no-image.png') }}">
                        </a>
                        <div class="user-dropdown-menu">
                            <a href="{{ route('profile.index') }}" class="dropdown-link">ПРОФИЛЬ</a>
                            <a href="{{ route('profile.orders') }}" class="dropdown-link">ЗАКАЗЫ</a>
                            <a href="{{ route('profile.bookings') }}" class="dropdown-link">ЗАПИСИ</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-link">ВЫХОД</button>
                            </form>
                        </div>
                    </div>

                    <a href="{{ route('cart.index') }}" class="icon-link cart-link">
                        <img src="{{ asset('image/cart.png') }}" alt="{{ asset('image/no-image.png') }}">
                        <span class="cart-count">{{ array_sum(array_column(session('cart', []), 'quantity')) }}</span>
                    </a>
                @endif
            @endauth

            @guest
                <a href="{{ route('login') }}" class="icon-link">ВОЙТИ</a>
            @endguest

            @if(!Auth::check() || Auth::user()->role !== 'admin')
                <div class="menu">
                    <button class="menu_hamburger">
                        <span></span>
                    </button>

                    <div class="menu_list">
                        <a href="{{ route('catalog') }}" class="menu_link">КАТАЛОГ</a>
                        <a href="{{ route('booking.create') }}" class="menu_link">ЗАПИСЬ</a>
                        <a href="{{ route('faq') }}" class="menu_link">ДОСТАВКА</a>
                        <a href="{{ route('faq') }}" class="menu_link">ОПЛАТА</a>
                    </div>
                </div>
            @endif
        </div>

    </div>
</header>