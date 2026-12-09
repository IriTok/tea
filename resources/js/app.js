import './bootstrap';
import IMask from 'imask';

document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('phone');
    
    if (phoneInput) {
        const maskOptions = {
            mask: '+{7} (000) 000-00-00',
            lazy: true
        };
        IMask(phoneInput, maskOptions);
    }
});

const hamburger = document.querySelector('.menu_hamburger');
const menuContainer = document.querySelector('.menu');

if (hamburger && menuContainer) {
    hamburger.addEventListener('click', function(event) {
        event.stopPropagation();
        menuContainer.classList.toggle('menu_active');
    });

    document.addEventListener('click', function(event) {
        if (!menuContainer.contains(event.target)) {
            menuContainer.classList.remove('menu_active');
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const userBtn = document.querySelector('.user-dropdown-btn');
    const userWrapper = document.querySelector('.user-dropdown-wrapper');

    if (userBtn && userWrapper) {
        userBtn.addEventListener('click', function(e) {
            e.preventDefault();
            userWrapper.classList.toggle('show');
        });

        document.addEventListener('click', function(e) {
            if (!userWrapper.contains(e.target)) {
                userWrapper.classList.remove('show');
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const counters = document.querySelectorAll('.quantity-counter');

    counters.forEach(counter => {
        const minusBtn = counter.querySelector('.quantity-minus');
        const plusBtn = counter.querySelector('.quantity-plus');
        const valueElement = counter.querySelector('.quantity-value');
        
        const basePrice = parseFloat(counter.getAttribute('data-price'));
        const productCard = counter.closest('.product-card');
        const priceElement = productCard.querySelector('.product-price');

        function updatePrice() {
            let quantity = parseInt(valueElement.textContent);
            let total = basePrice * quantity;
            priceElement.textContent = total + ' ₽';
        }

        minusBtn.addEventListener('click', function() {
            let currentValue = parseInt(valueElement.textContent);
            if (currentValue > 1) {
                valueElement.textContent = currentValue - 1;
                updatePrice();
            }
        });

        plusBtn.addEventListener('click', function() {
            let currentValue = parseInt(valueElement.textContent);
            valueElement.textContent = currentValue + 1;
            updatePrice();
        });
    });
});