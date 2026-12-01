import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
        './app/helpers.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                // Titres : didone à fort contraste, dans l'esprit des maisons de couture
                display: ['"Bodoni Moda"', 'Didot', '"Bodoni MT"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // Palette de la marque : #0B1320 · #1F2A44 · #F2EFE8 · #C7B8A6 · #B46A55
                ink: '#0B1320',
                navy: '#1F2A44',
                cream: '#F2EFE8',
                taupe: '#C7B8A6',
                // Teinte claire du taupe, pour alterner les sections sans alourdir la page
                sand: '#E6DFD3',
                primary: '#0B1320',
                accent: {
                    light: '#C7B8A6',
                    DEFAULT: '#B46A55',
                    // Terracotta assombri : lisible en petit texte sur fond crème
                    dark: '#96503D',
                },
                sale: '#96503D',
                // Les classes gray-* existantes (pages non réécrites, admin) suivent la palette :
                // du crème au bleu nuit en passant par le taupe
                gray: {
                    50: '#F8F6F1',
                    100: '#F2EFE8',
                    200: '#E6DFD3',
                    300: '#C7B8A6',
                    400: '#9A948C',
                    500: '#6E6F76',
                    600: '#4B5266',
                    700: '#333D57',
                    800: '#1F2A44',
                    900: '#0B1320',
                    950: '#060B14',
                },
            },
            // Angles plus nets partout, sans retoucher chaque vue
            borderRadius: {
                DEFAULT: '2px',
                md: '3px',
                lg: '4px',
                xl: '6px',
                '2xl': '8px',
            },
            letterSpacing: {
                label: '0.18em',
            },
            boxShadow: {
                lift: '0 18px 40px -18px rgba(11, 19, 32, 0.28)',
            },
            keyframes: {
                marquee: {
                    from: { transform: 'translateX(0)' },
                    to: { transform: 'translateX(-50%)' },
                },
                'fade-up': {
                    from: { opacity: '0', transform: 'translateY(18px)' },
                    to: { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                marquee: 'marquee 38s linear infinite',
                'fade-up': 'fade-up 0.8s cubic-bezier(0.22, 1, 0.36, 1) both',
            },
        },
    },

    plugins: [forms],
};
