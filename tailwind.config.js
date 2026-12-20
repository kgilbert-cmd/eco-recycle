import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                eco: {
                    dark: '#2E5339',   // Hijau Tua
                    sage: '#8BB882',   // Hijau Muda
                    cream: '#F3EDE0',  // Putih Tulang
                }
            },
            fontFamily: {
            // Ganti 'Nama Font Landing Page' dengan font aslimu (misal: 'Plus Jakarta Sans', 'Poppins', 'Inter', 'Playfair Display', dll.)
            sans: ['Nama Font Landing Page', ...defaultTheme.fontFamily.sans],
        },
        },
    },

    plugins: [forms],
};