import './bootstrap';
import IMask from 'imask';

function updateCartCount(count) {
    if (count !== undefined) {
        document.querySelectorAll('.cart-count').forEach(el => el.textContent = count);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        IMask(phoneInput, {
            mask: '+{7} (000) 000-00-00',
            lazy: true
        });
    }

    const hamburger = document.querySelector('.menu_hamburger');
    const menuContainer = document.querySelector('.menu');
    if (hamburger && menuContainer) {
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation();
            menuContainer.classList.toggle('menu_active');
        });
        document.addEventListener('click', (e) => {
            if (!menuContainer.contains(e.target)) {
                menuContainer.classList.remove('menu_active');
            }
        });
    }

    const userBtn = document.querySelector('.user-dropdown-btn');
    const userWrapper = document.querySelector('.user-dropdown-wrapper');
    if (userBtn && userWrapper) {
        userBtn.addEventListener('click', (e) => {
            e.preventDefault();
            userWrapper.classList.toggle('show');
        });
        document.addEventListener('click', (e) => {
            if (!userWrapper.contains(e.target)) {
                userWrapper.classList.remove('show');
            }
        });
    }

    const toggleBtn = document.getElementById('toggle-filters-btn');
    const filtersWrapper = document.getElementById('filters-wrapper');
    const filtersForm = document.getElementById('filters-form');
    const productsContainer = document.getElementById('products-container');

    if (filtersForm && productsContainer) {
        if (toggleBtn && filtersWrapper) {
            toggleBtn.addEventListener('click', () => filtersWrapper.classList.toggle('open'));
        }

        filtersForm.addEventListener('change', async () => {
            const params = new URLSearchParams(new FormData(filtersForm));
            const url = filtersForm.getAttribute('data-url');
            const response = await fetch(`${url}?${params.toString()}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const html = await response.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newProducts = doc.getElementById('products-container');
            if (newProducts) productsContainer.innerHTML = newProducts.innerHTML;
        });
    }

    document.querySelectorAll('.quantity-counter').forEach(counter => {
        const minusBtn = counter.querySelector('.quantity-minus');
        const plusBtn = counter.querySelector('.quantity-plus');
        const valueElement = counter.querySelector('.quantity-value');
        const basePrice = parseFloat(counter.getAttribute('data-price'));
        const productCard = counter.closest('.product-card') || counter.closest('.product-page');
        const priceElement = productCard.querySelector('.product-price');
        const form = productCard.querySelector('.add-to-cart-form');
        const hiddenInput = form ? form.querySelector('.quantity-input') : null;
        const productId = counter.getAttribute('data-product-id');

        async function syncCart(quantity) {
            if (!productId) return;
            const response = await fetch(`/cart/update/${productId}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ quantity })
            });

            const data = await response.json();
            updateCartCount(data.count);
            if (data.total !== undefined) {
                const totalEl = document.getElementById('cart-total');
                if (totalEl) totalEl.textContent = data.total;
            }
        }

        async function updatePrice() {
            const quantity = parseInt(valueElement.textContent) || 1;
            priceElement.textContent = (basePrice * quantity) + ' ₽';
            if (hiddenInput) hiddenInput.value = quantity;

            const isCart = productCard.classList.contains('cart-item');
            const isAdded = productCard.querySelector('.product-added');

            if (isCart || isAdded) {
                await syncCart(quantity);
            }
        }

        
        minusBtn?.addEventListener('click', async () => {
            const current = parseInt(valueElement.textContent);
            if (current > 1) {
                valueElement.textContent = current - 1;
                await updatePrice();
            }
        });

        plusBtn?.addEventListener('click', async () => {
            const current = parseInt(valueElement.textContent);
            valueElement.textContent = current + 1;
            await updatePrice();
        });
    });

    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });

            if (response.status === 401) {
                window.location.href = '/login';
                return;
            }

            if (response.ok) {
                const btn = form.querySelector('.product-buy');
                if (btn) btn.outerHTML = '<span class="product-added">Добавлено</span>';

                const data = await response.json();
                updateCartCount(data.count);
            }
        });
    });
    const deliveryTabs = document.querySelectorAll('.delivery-tab');
    const deliveryMethodInput = document.getElementById('delivery_method');
    const addressInput = document.getElementById('address');

    if (deliveryTabs.length && deliveryMethodInput && addressInput) {
        deliveryTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                deliveryTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');

                const method = tab.getAttribute('data-delivery');
                deliveryMethodInput.value = method;

                if (method === 'delivery') {
                    addressInput.style.display = 'block';
                    addressInput.disabled = false;
                    addressInput.required = true;
                } else {
                    addressInput.style.display = 'none';
                    addressInput.disabled = true;
                    addressInput.required = false;
                    addressInput.value = '';
                }
            });
        });
    }
});

const guestsCounter = document.querySelector('.booking-guests .guests-counter');
if (guestsCounter) {
    const minus = guestsCounter.querySelector('.quantity-minus');
    const plus = guestsCounter.querySelector('.quantity-plus');
    const value = guestsCounter.querySelector('.quantity-value');
    const input = document.getElementById('guests-input');

    function updateTotal() {
        const format = document.querySelector('input[name="format_id"]:checked');
        const price = format ? parseFloat(format.dataset.price) : 0;
        const guests = parseInt(value.textContent) || 1;
        document.getElementById('booking-total').textContent = price * guests;
    }

    minus.addEventListener('click', () => {
        const current = parseInt(value.textContent);
        if (current > 1) {
            value.textContent = current - 1;
            input.value = current - 1;
            updateTotal();
        }
    });

    plus.addEventListener('click', () => {
        const current = parseInt(value.textContent);
        if (current < 6) {
            value.textContent = current + 1;
            input.value = current + 1;
            updateTotal();
        }
    });

    document.querySelectorAll('input[name="format_id"]').forEach(radio => {
        radio.addEventListener('change', updateTotal);
    });
}

const dateSelect = document.getElementById('booking-date');
const timeSelect = document.getElementById('booking-time');

if (dateSelect && timeSelect) {
    dateSelect.addEventListener('change', async () => {
        const date = dateSelect.value;
        timeSelect.disabled = true;
        timeSelect.innerHTML = '<option value="">Загрузка...</option>';

        const response = await fetch(`/booking/times?date=${date}`);
        const times = await response.json();

        timeSelect.innerHTML = times.length
            ? '<option value="">Выберите время</option>' + times.map(t => `<option value="${t}">${t}</option>`).join('')
            : '<option value="">Нет свободного времени</option>';

        timeSelect.disabled = false;
    });
}