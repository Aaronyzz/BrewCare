/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
  ],
  theme: {
    extend: {
      colors: {
        espresso: { 400: '#9C8A7D', 500: '#7A685C', 600: '#6B5A4E', 700: '#4E3D33', 800: '#3A2A21', 900: '#2B1D16' },
        caramel: { 600: '#A55A1F', 700: '#8A4915' },
        sand: { 50: '#FAF7F3', 100: '#F3ECE4', 200: '#E6DACB', 300: '#D9C9BA' },
      },
      fontFamily: {
        sans: ['"Segoe UI"', 'system-ui', '-apple-system', 'Roboto', 'Arial', 'sans-serif'],
        display: ['Cambria', 'Georgia', '"Times New Roman"', 'serif'],
        mono: ['Consolas', 'ui-monospace', 'monospace'],
      },
    },
  },
  plugins: [require('@tailwindcss/forms')],
};
