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
                gold: '#C9A227',
                marble: '#F8FAFC',
                ice: '#EAF2FF',
                ink: '#0F172A',
                muted: '#475569',
            },
            fontFamily: {
                display: ['"Plus Jakarta Sans"', 'sans-serif'],
                body: ['Inter', 'sans-serif'],
                urdu: ['"Noto Nastaliq Urdu"', 'serif'],
            },
        },
    },
    plugins: [],
};
