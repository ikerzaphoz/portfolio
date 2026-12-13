/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './app/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
                mono: ['JetBrains Mono', 'Fira Code', 'monospace'],
            },
            colors: {
                accent: {
                    DEFAULT: '#6366f1',
                    hover: '#4f46e5',
                    muted: '#6366f120',
                },
            },
        },
    },
    plugins: [],
};
