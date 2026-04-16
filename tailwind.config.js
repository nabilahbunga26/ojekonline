import defaultTheme from 'tailwindcss/defaultTheme';
const { addDynamicIconSelectors } = require('@iconify/tailwind');
const { iconsPlugin, dynamicIconsPlugin } = require('@egoist/tailwindcss-icons')

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './node_modules/tw-elements/js/**/*.js',
    ],
    safelist: [
        // Safelist all color variations you're using
        {
          pattern: /(bg|text|border|from|to|hover:bg|hover:text)-(slate|gray|zinc|neutral|stone|red|orange|amber|yellow|lime|green|emerald|teal|cyan|sky|blue|indigo|violet|purple|fuchsia|pink|rose)-(50|100|200|300|400|500|600|700|800|900)/,
          variants: ['hover'], // Explicitly include hover variant
        },
      ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', 'sans-serif'],
                display: ['Playfair Display', 'serif'],
              },
        },
    },
    plugins: [
      require('@tailwindcss/aspect-ratio'),
      require('daisyui'),
      require("tw-elements/plugin.cjs"),
      addDynamicIconSelectors(),
      iconsPlugin(), dynamicIconsPlugin()

    ],
};
