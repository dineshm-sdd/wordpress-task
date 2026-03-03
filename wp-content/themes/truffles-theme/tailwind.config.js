/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./*.php",
        "./assets/js/**/*.js",
        "./assets/scss/**/*.scss"
    ],
    theme: {
        extend: {
            colors: {
                'truffle-dark': '#5A6066', // Primary Dark Grey
                'truffle-black': '#2C3033', // Footer/Deep Dark
                'truffle-gold': '#C5A059', // Accent Copper/Gold
                'truffle-light': '#F9F9F9', // Off-white
                'truffle-white': '#FFFFFF',
            },
            fontFamily: {
                'sans': ['Montserrat', 'sans-serif'],
                'serif': ['Playfair Display', 'serif'],
            },
            spacing: {
                'section': '100px',
            }
        },
    },
    plugins: [],
}
