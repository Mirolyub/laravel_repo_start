import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Enums/**/*.php',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                primary: 'rgb(var(--c-primary) / <alpha-value>)',
                accent: 'rgb(var(--c-accent) / <alpha-value>)',
                bg: 'rgb(var(--c-bg) / <alpha-value>)',
                surface: 'rgb(var(--c-surface) / <alpha-value>)',
                border: 'rgb(var(--c-border) / <alpha-value>)',
                ink: 'rgb(var(--c-ink) / <alpha-value>)',
                muted: 'rgb(var(--c-muted) / <alpha-value>)',
                success: 'rgb(var(--c-success) / <alpha-value>)',
                'success-bg': 'rgb(var(--c-success-bg) / <alpha-value>)',
                warning: 'rgb(var(--c-warning) / <alpha-value>)',
                'warning-bg': 'rgb(var(--c-warning-bg) / <alpha-value>)',
                danger: 'rgb(var(--c-danger) / <alpha-value>)',
                'danger-bg': 'rgb(var(--c-danger-bg) / <alpha-value>)',
                info: 'rgb(var(--c-info) / <alpha-value>)',
                'info-bg': 'rgb(var(--c-info-bg) / <alpha-value>)',
                neutral: 'rgb(var(--c-neutral) / <alpha-value>)',
                'neutral-bg': 'rgb(var(--c-neutral-bg) / <alpha-value>)',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Manrope', ...defaultTheme.fontFamily.sans],
                mono: ['ui-monospace', 'SFMono-Regular', 'monospace'],
            },
            fontSize: {
                '2xs': ['12px', { lineHeight: '16px' }],
                xs: ['13px', { lineHeight: '18px' }],
                sm: ['14px', { lineHeight: '20px' }],
                base: ['16px', { lineHeight: '24px' }],
                lg: ['18px', { lineHeight: '26px' }],
                xl: ['20px', { lineHeight: '28px' }],
                '2xl': ['24px', { lineHeight: '32px' }],
                '3xl': ['32px', { lineHeight: '40px' }],
                '4xl': ['48px', { lineHeight: '56px' }],
            },
            borderRadius: {
                field: '10px',
                card: '16px',
            },
            boxShadow: {
                card: '0 1px 2px 0 rgb(31 42 68 / 0.05), 0 1px 3px 0 rgb(31 42 68 / 0.06)',
                pop: '0 10px 15px -3px rgb(31 42 68 / 0.10), 0 4px 6px -4px rgb(31 42 68 / 0.10)',
            },
            maxWidth: {
                landing: '1200px',
                cabinet: '1280px',
            },
            spacing: {
                18: '4.5rem',
            },
        },
    },
    plugins: [
        forms({ strategy: 'class' }),
        typography,
    ],
    safelist: [
        // статусы — цветовые классы используются из PHP enum
        { pattern: /(bg|text|border)-(success|warning|danger|info|neutral|accent)(-bg)?/ },
    ],
};