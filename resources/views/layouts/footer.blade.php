<footer>
    <div class="footer-bg">
        <div class="container">
            <div class="footer-column-1">
                <a href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.dashboard') : route('home') }}">
                    <img class="logo-img" src="{{ asset('image/logo.png') }}" alt="{{ asset('image/no-image.png') }}">
                </a>
            </div>

            @if(!Auth::check() || Auth::user()->role !== 'admin')
                <div class="footer-column-2">
                    <ul>
                        <li><a href="{{ route('catalog') }}">КАТАЛОГ</a></li>
                        <li><a href="{{ route('booking.create') }}">ЗАПИСЬ</a></li>
                        <li><a href="{{ route('profile.orders') }}">ЗАКАЗЫ</a></li>
                    </ul>
                </div>
                <div class="footer-column-3">
                    <ul>
                        <li><a href="#">ДОСТАВКА</a></li>
                        <li><a href="#">ОПЛАТА</a></li>
                        <li><a href="{{ route('cart.index') }}">КОРЗИНА</a></li>
                    </ul>
                </div>
                <div class="footer-column-4">
                    <ul>
                        <li><p>Луговая ул. д. 8</p></li>
                        <li><a href="tel:+79570000000" class="phone-link">+7 957 000 00 00</a></li>
                        <li><a href="mailto:tea@mail.ru" class="phone-link">tea@mail.ru</a></li>
                    </ul>
                </div>
            @endif
        </div>

        <div class="footer-line"></div>
        <div class="footer-under-line">
            <p>Ⓒ Чайная 2026</p>
        </div>
    </div>
</footer>