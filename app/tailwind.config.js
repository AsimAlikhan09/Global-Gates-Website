/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/DataTables/**/*.php',
        './app/Http/**/*.php',
        './preview/**/*.html',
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
            keyframes: {
                'route-draw': {
                    from: { strokeDashoffset: '1' },
                    to: { strokeDashoffset: '0' },
                },
                'stamp-in': {
                    '0%': { opacity: '0', transform: 'scale(1.6) rotate(-8deg)' },
                    '60%': { opacity: '1', transform: 'scale(0.94) rotate(-3deg)' },
                    '100%': { opacity: '1', transform: 'scale(1) rotate(-3deg)' },
                },
                'flap-in': {
                    '0%': { opacity: '0', transform: 'translateY(6px) rotateX(-70deg)' },
                    '100%': { opacity: '1', transform: 'translateY(0) rotateX(0)' },
                },
                'pin-pulse': {
                    '0%, 100%': { opacity: '0.35', transform: 'scale(1)' },
                    '50%': { opacity: '0.1', transform: 'scale(2.1)' },
                },
                'fade-up': {
                    from: { opacity: '0', transform: 'translateY(16px)' },
                    to: { opacity: '1', transform: 'none' },
                },
            },
            animation: {
                'route-draw': 'route-draw 1.6s cubic-bezier(.22,.61,.36,1) forwards',
                'stamp-in': 'stamp-in .5s cubic-bezier(.22,.61,.36,1) forwards',
                'flap-in': 'flap-in .42s cubic-bezier(.22,.61,.36,1) both',
                'pin-pulse': 'pin-pulse 2.4s ease-in-out infinite',
                'fade-up': 'fade-up .5s cubic-bezier(.22,.61,.36,1) both',
            },
        },
    },
    plugins: [],
};
