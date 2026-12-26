/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './resources/views/**/*.php',
        './app/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                // Biru laut: diambil dari warna lambang SMAN 23 Jakarta (#004EC3) dan navy-nya (#001A65)
                sea: {
                    50: '#EFF5FF',
                    100: '#DEE9FE',
                    200: '#C3D8FC',
                    300: '#93B7F7',
                    400: '#5B93F0',
                    500: '#1E63DE',
                    600: '#0B4BC0',
                    700: '#003DA0',
                    800: '#002F7D',
                    900: '#001A65',
                    950: '#071233',
                },
                // Aksen emas: kuning lambang sekolah (#FFDE00) diturunkan jadi aksen yang tidak menyilaukan
                gold: {
                    50: '#FFFCEB',
                    100: '#FFF7CC',
                    200: '#FDEE8F',
                    300: '#FFE85C',
                    400: '#FFDE00',
                    500: '#E8C400',
                    600: '#B89600',
                    700: '#8A6F00',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                card: '0 1px 2px rgba(7, 18, 51, 0.04), 0 12px 32px -12px rgba(7, 18, 51, 0.14)',
                lift: '0 2px 4px rgba(7, 18, 51, 0.06), 0 24px 48px -20px rgba(7, 18, 51, 0.28)',
            },
            borderRadius: {
                '4xl': '2rem',
            },
            keyframes: {
                'rise-in': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'rise-in': 'rise-in .45s cubic-bezier(.22,.9,.28,1) both',
            },
        },
    },
    plugins: [],
};
