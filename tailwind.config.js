import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    // Dark mode bật bằng class "dark" trên <html> (nút chuyển ở header, lưu localStorage)
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/View/**/*.php',
        './config/eduverse.php',
    ],

    theme: {
        container: {
            center: true,
            padding: { DEFAULT: '1rem', sm: '1.5rem', lg: '2rem' },
            screens: { '2xl': '1280px' },
        },
        extend: {
            fontFamily: {
                sans: ['"Be Vietnam Pro"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Màu chính: indigo
                primary: {
                    50: '#EEF2FF',
                    100: '#E0E7FF',
                    200: '#C7D2FE',
                    300: '#A5B4FC',
                    400: '#818CF8',
                    500: '#6366F1',
                    600: '#4F46E5',
                    700: '#4338CA',
                    800: '#3730A3',
                    900: '#312E81',
                    950: '#1E1B4B',
                },
                accent: { DEFAULT: '#F59E0B', light: '#FEF3C7' },
                success: { DEFAULT: '#10B981', light: '#D1FAE5' },
                danger: { DEFAULT: '#F43F5E', light: '#FFE4E6' },
                // Bảng màu nền / chữ / viền
                surface: {
                    DEFAULT: '#F8FAFC',
                    card: '#FFFFFF',
                    dark: '#0B1120',
                    'dark-card': '#111827',
                },
                ink: { DEFAULT: '#0F172A', muted: '#64748B' },
                line: { DEFAULT: '#E2E8F0', dark: '#1F2937' },
            },
            fontSize: {
                'display': ['3rem', { lineHeight: '3.5rem', fontWeight: '700' }],
            },
            backgroundImage: {
                'brand-gradient': 'linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%)',
                'brand-gradient-soft': 'linear-gradient(135deg, rgba(79,70,229,.08) 0%, rgba(124,58,237,.08) 100%)',
                // Nhận diện thống nhất cho mọi tính năng AI
                'ai-gradient': 'linear-gradient(135deg, #7C3AED 0%, #EC4899 100%)',
                'ai-gradient-soft': 'linear-gradient(135deg, rgba(124,58,237,.10) 0%, rgba(236,72,153,.10) 100%)',
            },
            boxShadow: {
                'soft': '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 1px 3px 0 rgb(15 23 42 / 0.06)',
                'card-hover': '0 20px 40px -12px rgb(79 70 229 / 0.25)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                shimmer: {
                    '100%': { transform: 'translateX(100%)' },
                },
            },
            animation: {
                'fade-up': 'fade-up .4s ease-out both',
                shimmer: 'shimmer 1.5s infinite',
            },
        },
    },

    plugins: [forms, typography],
};
