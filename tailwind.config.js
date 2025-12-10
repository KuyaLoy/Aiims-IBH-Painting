/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.php",
    "./thankyou.php",
    "./src/**/*.php",
    "./includes/**/*.php",
    "./data/**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    extend: {
      // Custom color variables (use with var(--color-primary), etc.)
      colors: {
        primary: "var(--color-primary)",
        secondary: "var(--color-secondary)",
        text: "var(--color-text)",
        accent: "var(--color-accent)",
      },
      container: {
        center: true,
        padding: {
          DEFAULT: "clamp(1rem, 4vw, 2rem)", // Responsive padding
        },
        screens: {
          DEFAULT: "100%",
          xl: "1140px", // Default container max-width
        },
      },
    },
  },
  plugins: [],
  corePlugins: {
    preflight: false, // Disable Tailwind's base reset since you have your own
  },
  // Optimize for production
  future: {
    hoverOnlyWhenSupported: true,
  },
};
