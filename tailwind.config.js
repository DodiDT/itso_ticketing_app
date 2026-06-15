import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Status Colors
                status: {
                    open: '#6B7280',      // Gray
                    assigned: '#3B82F6',  // Blue
                    on_progress: '#F59E0B', // Yellow
                    pending: '#F97316',   // Orange
                    resolved: '#10B981',  // Green
                },
                // Priority Colors
                priority: {
                    low: '#3B82F6',       // Blue
                    medium: '#F59E0B',    // Yellow
                    high: '#F97316',      // Orange
                    critical: '#EF4444',  // Red
                },
                // Custom Slate for Sidebar
                slate: {
                    700: '#334155',
                    800: '#1E293B',
                    900: '#0F172A',
                },
            },
        },
    },
    plugins: [forms],
};
