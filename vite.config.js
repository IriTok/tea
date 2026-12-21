import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/nav.css',
                'resources/css/footer.css',
                'resources/css/home.css',
                'resources/css/card.css',
                'resources/css/cart.css',
                'resources/css/booking.css',
                'resources/css/bookings.css',
                'resources/css/order.css',
                'resources/css/orders.css',
                'resources/css/product.css',
                'resources/css/profile.css',
                'resources/css/login.css',
                'resources/css/filter.css',
                'resources/css/faq.css',
                'resources/css/admin.css',
                'resources/js/app.js',],
            refresh: true,
        }),
    ],
    server: {
        host: 'tea',
        allowedHosts: ['tea'],
        
        watch: {
        ignored: ['**/storage/framework/views/**'],
    },}

    
});