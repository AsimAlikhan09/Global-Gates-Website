/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/DataTables/**/*.php',
        './app/Http/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                navy: '#0B1F4B',
                royal: '#1D4ED8',
                sky: '#38BDF8',
                'sky-soft': '#7DD3FC',
                gold: '#C9A227',
                'gold-soft': '#E3C567',
                marble: '#F8FAFC',
                ice: '#EAF2FF',
                ink: '#0F172A',
                muted: '#475569',
                line: '#E2E8F0',
            },
            fontFamily: {
                display: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                body: ['Inter', 'sans-serif'],
                urdu: ['"Noto Nastaliq Urdu"', 'serif'],
            },
            fontSize: {
                eyebrow: ['0.75rem', { lineHeight: '1rem', letterSpacing: '0.14em', fontWeight: '700' }],
                small: ['0.875rem', { lineHeight: '1.375rem' }],
                'body-lg': ['1.125rem', { lineHeight: '1.875rem' }],
                h3: ['1.25rem', { lineHeight: '1.75rem', fontWeight: '700' }],
                h2: ['1.875rem', { lineHeight: '2.25rem', fontWeight: '700' }],
            },
            spacing: {
                18: '4.5rem',
                22: '5.5rem',
            },
            borderRadius: {
                DEFAULT: '0.625rem',
                lg: '0.875rem',
                xl: '1.125rem',
                '2xl': '1.375rem',
                ticket: '1.125rem',
            },
            boxShadow: {
                e1: '0 0 0 1px rgba(11,31,75,0.06)',
                e2: '0 1px 2px rgba(11,31,75,0.06), 0 8px 24px -12px rgba(11,31,75,0.18)',
                e3: '0 2px 4px rgba(11,31,75,0.08), 0 18px 40px -18px rgba(11,31,75,0.26)',
                stamp: 'inset 0 0 0 3px rgba(201,162,39,0.35), inset 0 0 0 1px rgba(201,162,39,0.7)',
            },
        },
    },
    plugins: [],
};
