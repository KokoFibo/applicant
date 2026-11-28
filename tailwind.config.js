/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/legacy-src/**/*.{vue,js}',
    './resources/views/**/*.blade.php',
  ],
  theme: {
    extend: {
      colors: {
        seal: Object.fromEntries(
          [50, 100, 200, 300, 400, 500, 600, 700, 800, 900].map((n) => [n, `rgb(var(--seal-${n}) / <alpha-value>)`])
        ),
        graphite: {
          50: '#f5f6f7', 100: '#e9ebed', 200: '#d3d6da', 300: '#b0b5bc', 400: '#878e98',
          500: '#69707b', 600: '#535963', 700: '#444952', 800: '#2f3238', 900: '#1f2125',
        },
      },
      fontFamily: {
        sans: ['"Public Sans Variable"', 'ui-sans-serif', 'system-ui', 'Segoe UI', 'Roboto', 'sans-serif'],
        display: ['"Bricolage Grotesque Variable"', '"Public Sans Variable"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
