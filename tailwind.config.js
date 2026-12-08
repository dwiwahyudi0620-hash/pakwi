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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                cosmic: {
                    950: '#05080F',
                    900: '#070D1A',
                    850: '#0B1220',
                    800: '#0F1B33',
                    700: '#1B2A4A',
                    600: '#24365E',
                    500: '#2F4A7A',
                },
                accent: {
                    blue: '#2563EB',
                    cyan: '#06B6D4',
                    amber: '#F59E0B',
                },
            },
            boxShadow: {
                glow: '0 0 24px rgba(6, 182, 212, 0.25)',
                'glow-amber': '0 0 24px rgba(245, 158, 11, 0.25)',
            },
            animation: {
                'float-slow': 'floaty 7s ease-in-out infinite',
                'twinkle': 'twinkle 3.5s ease-in-out infinite',
            },
            keyframes: {
                floaty: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                twinkle: {
                    '0%, 100%': { opacity: '0.25' },
                    '50%': { opacity: '1' },
                },
            },
        },
    },

    plugins: [forms],
};
