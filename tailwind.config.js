import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Class strategy is required for the Alpine dark-mode store.
    // Tailwind v4 users: remove this and add
    //   @custom-variant dark (&:where(.dark, .dark *));
    // to resources/css/app.css instead.
    darkMode: 'class',

    content: [
        './app/**/*.php',
        './config/theme.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Mirror of config/theme.php colour keys — handy for ad-hoc usage.
                brand: {
                    primary:   'rgb(var(--brand-primary) / <alpha-value>)',
                    secondary: 'rgb(var(--brand-secondary) / <alpha-value>)',
                },
            },
        },
    },

    plugins: [forms],
};