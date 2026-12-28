/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                gov: {
                    obsidian: '#050E1D',
                    deep: '#071528',
                    navy: '#0B1F3A',
                    slate: '#142B4D',
                    gold: '#B8964C',
                    goldLight: '#D8BC7A',
                    goldPale: '#F7F2E7',
                    surface: '#F4F5F7',
                    border: '#E2E7EF',
                    ink: '#121B28',
                    muted: '#556478',
                    alert: '#B91C1C',
                },
            },
            fontFamily: {
                sans: ['"IBM Plex Sans Arabic"', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                editorial: '0 18px 45px -18px rgba(7, 21, 40, 0.14)',
                'card-hover': '0 22px 44px -16px rgba(7, 21, 40, 0.18)',
                nav: '0 4px 24px -6px rgba(7, 21, 40, 0.08)',
            },
        },
    },
    plugins: [],
};
