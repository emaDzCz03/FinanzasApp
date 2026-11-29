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
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    DEFAULT: '#1f7a5a',
                    dark: '#18634a',
                    soft: '#e6f2ed',
                },
                sidebar: '#17211c',
                canvas: '#f5f5f3',
                ambar: '#c47f1e',
                rojo: '#b3372d',
                track: '#e4e8e5',
            },
        },
    },

    plugins: [forms],
};
