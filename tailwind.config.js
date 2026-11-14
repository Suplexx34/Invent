import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const forest = {
    50: '#F2F5F4',
    100: '#E6ECEA',
    200: '#CBD6D3',
    300: '#A1B6B0',
    400: '#78968D',
    500: '#4E756A',
    600: '#2F5D50',
    700: '#23473D',
    800: '#1C372F',
    900: '#142721',
};

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    green: { DEFAULT: forest[600], dark: forest[700] },
                    cream: '#E8D9B5',
                    bg: '#F8F6F2',
                    dark: '#1F2937',
                    brown: '#9C6B3F',
                },
                indigo: forest,
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Manrope', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};