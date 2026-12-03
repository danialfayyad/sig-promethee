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
                mint: '#F3F9F7',
                paper: '#FFFFFF',
                ink: {
                    DEFAULT: '#0F2C2C',
                    soft: '#3F5F5B',
                },
                teal: {
                    DEFAULT: '#0D8C7E',
                    dark: '#076358',
                    light: '#CFEAE5',
                },
                coral: '#E8604A',
                amber: '#E8A23D',
                leaf: '#2FAE66',
                sky: '#4E8FD1',
                line: '#E1EEEB',
            },
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['"Space Grotesk"', 'Inter', ...defaultTheme.fontFamily.sans],
                'mono-data': ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
        },
    },

    plugins: [forms],
};
