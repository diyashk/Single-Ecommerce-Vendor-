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
                display: ['DM Serif Display', 'Georgia', 'serif'],
                heading: ['Space Grotesk', ...defaultTheme.fontFamily.sans],
                serif: ['DM Serif Display', 'Georgia', 'serif'],
            },
            colors: {
                dark: {
                    DEFAULT: 'rgb(var(--color-dark) / <alpha-value>)',
                    50: 'rgb(var(--color-dark-50) / <alpha-value>)',
                    100: 'rgb(var(--color-dark-100) / <alpha-value>)',
                    200: 'rgb(var(--color-dark-200) / <alpha-value>)',
                    300: 'rgb(var(--color-dark-300) / <alpha-value>)',
                    400: 'rgb(var(--color-dark-400) / <alpha-value>)',
                    500: 'rgb(var(--color-dark-500) / <alpha-value>)',
                    600: 'rgb(var(--color-dark-600) / <alpha-value>)',
                    700: 'rgb(var(--color-dark-700) / <alpha-value>)',
                    800: 'rgb(var(--color-dark-800) / <alpha-value>)',
                    900: 'rgb(var(--color-dark-900) / <alpha-value>)',
                },
                gold: {
                    DEFAULT: 'rgb(var(--color-gold) / <alpha-value>)',
                    light: 'rgb(var(--color-gold-light) / <alpha-value>)',
                    50: 'rgb(var(--color-gold-50) / <alpha-value>)',
                    100: 'rgb(var(--color-gold-100) / <alpha-value>)',
                    200: 'rgb(var(--color-gold-200) / <alpha-value>)',
                    300: 'rgb(var(--color-gold-300) / <alpha-value>)',
                    400: 'rgb(var(--color-gold-400) / <alpha-value>)',
                    500: 'rgb(var(--color-gold-500) / <alpha-value>)',
                    600: 'rgb(var(--color-gold-600) / <alpha-value>)',
                    700: 'rgb(var(--color-gold-700) / <alpha-value>)',
                    800: 'rgb(var(--color-gold-800) / <alpha-value>)',
                    900: 'rgb(var(--color-gold-900) / <alpha-value>)',
                },
                ivory: 'rgb(var(--color-ivory) / <alpha-value>)',
                beige: 'rgb(var(--color-beige) / <alpha-value>)',
                charcoal: {
                    DEFAULT: 'rgb(var(--color-charcoal) / <alpha-value>)',
                    light: 'rgb(var(--color-charcoal-light) / <alpha-value>)',
                    50: 'rgb(var(--color-charcoal-50) / <alpha-value>)',
                    100: 'rgb(var(--color-charcoal-100) / <alpha-value>)',
                    200: 'rgb(var(--color-charcoal-200) / <alpha-value>)',
                    300: 'rgb(var(--color-charcoal-300) / <alpha-value>)',
                    400: 'rgb(var(--color-charcoal-400) / <alpha-value>)',
                    500: 'rgb(var(--color-charcoal-500) / <alpha-value>)',
                    600: 'rgb(var(--color-charcoal-600) / <alpha-value>)',
                    700: 'rgb(var(--color-charcoal-700) / <alpha-value>)',
                    800: 'rgb(var(--color-charcoal-800) / <alpha-value>)',
                    900: 'rgb(var(--color-charcoal-900) / <alpha-value>)',
                },
                cream: 'rgb(var(--color-cream) / <alpha-value>)',
                border: 'rgb(var(--color-border) / <alpha-value>)',
            },
            borderRadius: {
                'card': '14px',
                'btn': '10px',
                'input': '10px',
            },
            boxShadow: {
                'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.3), 0 10px 20px -2px rgba(0, 0, 0, 0.2)',
                'card': '0 1px 3px rgba(0,0,0,0.3), 0 4px 12px rgba(0,0,0,0.2)',
                'card-hover': '0 4px 20px -4px rgba(0,0,0,0.5), 0 8px 25px -4px rgba(0,0,0,0.3)',
                'elevated': '0 8px 30px -8px rgba(0,0,0,0.5)',
                'gold': '0 4px 20px -4px rgba(198,161,91,0.3)',
            },
            animation: {
                'fade-in': 'fadeIn 0.3s ease-out',
                'slide-up': 'slideUp 0.3s ease-out',
                'slide-down': 'slideDown 0.3s ease-out',
                'slide-right': 'slideRight 0.3s ease-out',
                'scale-in': 'scaleIn 0.2s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideDown: {
                    '0%': { opacity: '0', transform: 'translateY(-10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideRight: {
                    '0%': { opacity: '0', transform: 'translateX(-10px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                scaleIn: {
                    '0%': { opacity: '0', transform: 'scale(0.95)' },
                    '100%': { opacity: '1', transform: 'scale(1)' },
                },
            },
        },
    },

    plugins: [forms],
};
