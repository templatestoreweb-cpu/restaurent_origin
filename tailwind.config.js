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
            fontFamily: {
                serif: ['"Playfair Display"', 'Georgia', 'serif'],
                sans: ['"DM Sans"', 'system-ui', 'sans-serif'],
                display: ['"Cormorant Garamond"', 'serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
            },
            colors: {
                gold: {
                    50:  '#fdfaf0',
                    100: '#faf3d0',
                    200: '#f5e5a0',
                    300: '#edcf66',
                    400: '#e4b73b',
                    500: '#d4a017',
                    600: '#b8820f',
                    700: '#91620d',
                    800: '#764e11',
                    900: '#644214',
                    950: '#3a2207',
                },
                charcoal: {
                    50:  '#f6f6f6',
                    100: '#e7e7e7',
                    200: '#d1d1d1',
                    300: '#b0b0b0',
                    400: '#888888',
                    500: '#6d6d6d',
                    600: '#5d5d5d',
                    700: '#4f4f4f',
                    800: '#454545',
                    900: '#3d3d3d',
                    950: '#1a1a1a',
                },
                cream: {
                    50:  '#fefef9',
                    100: '#fdfcf0',
                    200: '#fbf6d6',
                    300: '#f7ecaa',
                    400: '#f1dc72',
                    500: '#e9c843',
                    600: '#d4ac28',
                    700: '#b08820',
                    800: '#8f6c1f',
                    900: '#77591e',
                    950: '#452f0e',
                },
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-out forwards',
                'fade-up': 'fadeUp 0.7s ease-out forwards',
                'fade-down': 'fadeDown 0.7s ease-out forwards',
                'slide-in-left': 'slideInLeft 0.7s ease-out forwards',
                'slide-in-right': 'slideInRight 0.7s ease-out forwards',
                'float': 'float 6s ease-in-out infinite',
                'shimmer': 'shimmer 2s linear infinite',
                'pulse-gold': 'pulseGold 2s ease-in-out infinite',
                'spin-slow': 'spin 8s linear infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                fadeUp: {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeDown: {
                    '0%': { opacity: '0', transform: 'translateY(-30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideInLeft: {
                    '0%': { opacity: '0', transform: 'translateX(-50px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                slideInRight: {
                    '0%': { opacity: '0', transform: 'translateX(50px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-20px)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
                pulseGold: {
                    '0%, 100%': { boxShadow: '0 0 0 0 rgba(212, 160, 23, 0.4)' },
                    '70%': { boxShadow: '0 0 0 15px rgba(212, 160, 23, 0)' },
                },
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'gold-gradient': 'linear-gradient(135deg, #d4a017, #f5e5a0, #d4a017)',
                'dark-gradient': 'linear-gradient(180deg, #1a1a1a 0%, #2d2d2d 100%)',
            },
            boxShadow: {
                'gold': '0 4px 30px rgba(212, 160, 23, 0.3)',
                'gold-lg': '0 8px 60px rgba(212, 160, 23, 0.4)',
                'dark': '0 4px 30px rgba(0, 0, 0, 0.5)',
                'glass': '0 8px 32px rgba(0, 0, 0, 0.15)',
            },
            backdropBlur: {
                xs: '2px',
            },
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '128': '32rem',
            },
            transitionDuration: {
                '400': '400ms',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
        require('@tailwindcss/aspect-ratio'),
    ],
};
