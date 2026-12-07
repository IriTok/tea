import './bootstrap';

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