import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
                // Dark Primary Colors
                'dark-primary': '#020617', // slate-950 - ultra dark background
                'dark-secondary': '#0F172A', // slate-900 - dark cards
                'dark-tertiary': '#1E293B', // slate-800 - lighter dark

                // Accent Colors - Cyan
                'accent-cyan': '#06B6D4', // cyan-500
                'accent-cyan-light': '#22D3EE', // cyan-400
                'accent-cyan-dark': '#0891B2', // cyan-600

                // Accent Colors - Magenta/Purple
                'accent-magenta': '#D946EF', // fuchsia-500
                'accent-purple': '#A855F7', // purple-500
                'accent-purple-dark': '#7C3AED', // violet-600

                // Accent Colors - Red (subtle)
                'accent-red': '#EF4444', // red-500
                'accent-red-dark': '#DC2626', // red-600
                'accent-red-light': '#F87171', // red-400

                // Accent Colors - Blue (subtle)
                'accent-blue': '#3B82F6', // blue-500
                'accent-blue-dark': '#2563EB', // blue-600
                'accent-blue-light': '#60A5FA', // blue-400

                // Original brand colors (updated)
                'brand': '#06B6D4', // cyan-500
                'brand-strong': '#0891B2', // cyan-600
                'brand-medium': '#22D3EE', // cyan-400

                'success': '#10B981', // green-500
                'success-strong': '#059669', // green-600
                'success-medium': '#34D399', // green-400

                'danger': '#EF4444', // red-500
                'danger-strong': '#DC2626', // red-600
                'danger-medium': '#F87171', // red-400

                'warning': '#F59E0B', // amber-500
                'warning-strong': '#D97706', // amber-600
                'warning-medium': '#FBBF24', // amber-400

                // Text colors
                'text-primary': '#FFFFFF',
                'text-secondary': '#E2E8F0', // slate-200
                'text-tertiary': '#94A3B8', // slate-400

                // Neutral colors (darker)
                'dark': '#0F172A', // slate-900
                'dark-strong': '#020617', // slate-950
                'body': '#1E293B', // slate-800
                'heading': '#FFFFFF',
                'neutral-primary-soft': '#334155', // slate-700
                'neutral-secondary-medium': '#475569', // slate-600
                'neutral-tertiary-medium': '#64748B', // slate-500
                'neutral-tertiary-soft': '#94A3B8', // slate-400
                'neutral-tertiary': '#CBD5E1', // slate-300
                'default': '#475569', // slate-600
                'default-medium': '#64748B', // slate-500

                // Light mode colors
                'light-primary': '#FFFFFF', // white background
                'light-secondary': '#F8FAFC', // slate-50 - light cards
                'light-tertiary': '#F1F5F9', // slate-100 - lighter elements
                'light-border': '#E2E8F0', // slate-200 - borders
                'light-text-primary': '#0F172A', // slate-900 - primary text
                'light-text-secondary': '#475569', // slate-600 - secondary text
                'light-text-tertiary': '#64748B', // slate-500 - tertiary text
            },
            backgroundImage: {
                'gradient-primary': 'linear-gradient(135deg, #06B6D4 0%, #D946EF 100%)',
                'gradient-dark': 'linear-gradient(135deg, #0F172A 0%, #1E293B 100%)',
                'gradient-accent': 'linear-gradient(135deg, #06B6D4 0%, #3B82F6 50%, #D946EF 100%)',
                'gradient-red-blue': 'linear-gradient(135deg, #EF4444 0%, #3B82F6 100%)',
            },
            boxShadow: {
                'glow-cyan': '0 0 20px rgba(6, 182, 212, 0.5)',
                'glow-magenta': '0 0 20px rgba(217, 70, 239, 0.5)',
                'glow-red': '0 0 20px rgba(239, 68, 68, 0.5)',
                'glow-blue': '0 0 20px rgba(59, 130, 246, 0.5)',
                'dark-lg': '0 10px 40px rgba(0, 0, 0, 0.5)',
                'dark-xl': '0 20px 60px rgba(0, 0, 0, 0.7)',
            },
            borderRadius: {
                'base': '0.5rem', // 8px
            },
        },
    },

    plugins: [forms],
};
