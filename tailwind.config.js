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
        'teatv': {
          'dark': '#030712',
          'darker': '#111827',
          'card': '#1F2937',
          'accent': '#DB2777',
          'accent-light': '#EC4899',
        }
      },
      fontFamily: {
        'sans': ['Inter', 'ui-sans-serif', 'system-ui'],
      },
      aspectRatio: {
        'poster': '2 / 3',
      },
    },
  },
  plugins: [],
}
