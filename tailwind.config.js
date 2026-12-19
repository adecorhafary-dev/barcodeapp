/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                cream: {
                    50: '#FFF9F2',
                    100: '#F8EBDD',
                    200: '#EBD3BD',
                },
                coffee: {
                    500: '#87502F',
                    700: '#4A2B1B',
                    900: '#38251B',
                },
                muted: '#8B7667',
            },
            fontFamily: {
                serif: ['Playfair Display', 'serif'],
                sans: ['Poppins', 'sans-serif'],
            },
            boxShadow: {
                soft: '0 18px 45px rgba(74, 43, 27, 0.10)',
                card: '0 8px 24px rgba(74, 43, 27, 0.08)',
            },
        },
    },
    plugins: [],
};
