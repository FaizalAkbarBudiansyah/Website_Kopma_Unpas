/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        kopma: {
          red: '#C0272D',
          darkred: '#9B1B20',
        }
      }
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}
