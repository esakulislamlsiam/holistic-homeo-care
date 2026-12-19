/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./includes/**/*.php",
    "./config/**/*.php",
    "./assets/js/**/*.js",
    "./storage/*.json"
  ],
  safelist: [
    "bg-amber-100", "text-amber-900", "text-amber-800", "border-amber-300", "border-amber-200", "bg-amber-500",
    "bg-emerald-100", "text-emerald-900", "text-emerald-800", "border-emerald-300", "border-emerald-200", "bg-emerald-500", "animate-pulse",
    "bg-blue-100", "text-blue-800", "border-blue-200",
    "bg-red-100", "text-red-800", "border-red-200",
    "bg-white/90", "border-forest/20",
    "bg-mint", "text-forest", "bg-roseRing-soft", "text-roseRing", "bg-brandBlue-soft", "text-brandBlue", "bg-terracotta-soft", "text-terracotta"
  ],
  theme: {
    extend: {
      colors: {
        forest: {
          DEFAULT: "#2B8A4E",
          light: "#3A9F60",
          dark: "#18522E"
        },
        mint: {
          DEFAULT: "#EAF5EE",
          soft: "#F5FAF7",
          deep: "#C3E4CE"
        },
        terracotta: {
          DEFAULT: "#C85232",
          light: "#F49D80",
          dark: "#A33E22",
          soft: "#FDF1ED"
        },
        brandBlue: {
          DEFAULT: "#267BC0",
          light: "#74BDF7",
          dark: "#1B5A8E",
          soft: "#EDF6FC"
        },
        roseRing: {
          DEFAULT: "#B9434E",
          soft: "#FBEFF1"
        },
        amberGold: "#F49D80",
        crimsonAlert: "#B9434E",
        charcoal: "#1B2420"
      }
    }
  },
  plugins: []
};
