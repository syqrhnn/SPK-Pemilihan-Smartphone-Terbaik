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
                tech: {
                    primary: "#4F46E5",
                    secondary: "#7C3AED",
                    bg: "#F0F4FF",
                    dark: "#1E1B4B",
                    accent: "#06B6D4",
                    light: "#EEF2FF",
                    muted: "#6366F1",
                    border: "#C7D2FE",
                    surface: "#FFFFFF",
                },
            },
            fontFamily: {
                sans: ["Inter", "ui-sans-serif", "system-ui"],
            },
            boxShadow: {
                tech: "0 2px 15px -3px rgba(79, 70, 229, 0.15), 0 4px 6px -4px rgba(79, 70, 229, 0.1)",
                "tech-lg": "0 10px 25px -5px rgba(79, 70, 229, 0.2), 0 8px 10px -6px rgba(79, 70, 229, 0.1)",
                "tech-xl": "0 20px 40px -10px rgba(79, 70, 229, 0.25), 0 12px 16px -8px rgba(79, 70, 229, 0.15)",
                "tech-inner": "inset 0 2px 4px 0 rgba(79, 70, 229, 0.06)",
            },
            keyframes: {
                fadeIn: {
                    "0%": { opacity: "0" },
                    "100%": { opacity: "1" },
                },
                fadeInUp: {
                    "0%": { opacity: "0", transform: "translateY(10px)" },
                    "100%": { opacity: "1", transform: "translateY(0)" },
                },
                fadeInDown: {
                    "0%": { opacity: "0", transform: "translateY(-10px)" },
                    "100%": { opacity: "1", transform: "translateY(0)" },
                },
                slideInLeft: {
                    "0%": { opacity: "0", transform: "translateX(-20px)" },
                    "100%": { opacity: "1", transform: "translateX(0)" },
                },
                scaleIn: {
                    "0%": { opacity: "0", transform: "scale(0.95)" },
                    "100%": { opacity: "1", transform: "scale(1)" },
                },
                shimmer: {
                    "0%": { transform: "translateX(-100%)" },
                    "100%": { transform: "translateX(100%)" },
                },
            },
            animation: {
                "fade-in": "fadeIn 0.3s ease-out",
                "fade-in-up": "fadeInUp 0.4s ease-out",
                "fade-in-down": "fadeInDown 0.4s ease-out",
                "slide-in-left": "slideInLeft 0.3s ease-out",
                "scale-in": "scaleIn 0.2s ease-out",
                shimmer: "shimmer 2s infinite",
            },
            screens: {
                "3xl": "1920px",
            },
        },
    },
    plugins: [],
};
