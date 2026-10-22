/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    deep: '#6D28D9',
                    dark: '#4C1D95',
                    lavender: '#EDE9FE',
                    pink: '#FCE7F3',
                    bg: '#FAF9FC',
                    text: '#27213A',
                    muted: '#777184',
                    success: '#15803D',
                    warning: '#D97706',
                    error: '#DC2626',
                }
            },
            fontFamily: {
                sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                display: ['Playfair Display', 'serif'],
            }
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
    ],
};
