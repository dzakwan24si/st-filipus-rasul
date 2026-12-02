import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                display: ['"Cormorant Garamond"', 'Georgia', 'serif'],
                sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            },
            colors: {
                ground: '#F7F4EE',
                surface: '#EFEAE0',
                ink: '#1F1B18',
                muted: '#5E564E',
                crimson: {
                    DEFAULT: '#7A1C24',
                    dark: '#5C1319',
                    soft: '#F3E7E8',
                },
                gold: {
                    DEFAULT: '#A87C32',
                    light: '#C9A255',
                    soft: '#F5EEDB',
                },
                line: '#DDD5C7',
            },
        },
    },
    plugins: [typography],
};
