/** @type {import('tailwindcss').Config} */
const colors = require("tailwindcss/colors");
const defaultTheme = require("tailwindcss/defaultTheme");

function withOpacityValue(variable) {
    return ({ opacityValue }) => {
        if (opacityValue === undefined) {
            return `rgb(var(${variable}))`;
        }
        return `rgb(var(${variable}) / ${opacityValue})`;
    };
}

export default {
    content: [
        "./resources/**/*.blade.php",
        "./app/Filament/**/*.php",
        "./resources/views/filament/**/*.blade.php",
        "./vendor/filament/**/*.blade.php",
    ],
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "app-bg": "#f6f7fb",
                "surface-card": "#ffffff",
                surface: "#ffffff",
                "surface-bright": "#ffffff",
                "surface-variant": "#e7eaf2",
                "surface-container": "#eef1f7",
                "surface-container-low": "#f5f6fa",
                "surface-container-lowest": "#fbfcfe",
                "surface-container-high": "#e8ebf3",
                "surface-container-highest": "#dfe4ee",
                "on-surface": "#172033",
                "on-surface-variant": "#48536a",
                "text-secondary": "#69758c",
                primary: "#3157d5",
                "primary-container": "#3157d5",
                "on-primary": "#ffffff",
                "on-primary-container": "#ffffff",
                "primary-fixed": "#e8edff",
                "primary-fixed-variant": "#cbd6ff",
                "on-primary-fixed-variant": "#263f9c",
                "on-primary-fixed": "#17285f",
                secondary: "#13a88b",
                "secondary-container": "#d9f7ef",
                "secondary-fixed": "#c9f2e8",
                "on-secondary": "#ffffff",
                "on-secondary-container": "#075c4d",
                "on-secondary-fixed": "#073f36",
                "on-secondary-fixed-variant": "#126d5b",
                tertiary: "#7b61d1",
                "tertiary-container": "#eee9ff",
                "tertiary-fixed": "#eee9ff",
                "on-tertiary-container": "#39277c",
                "on-tertiary-fixed": "#241753",
                "on-tertiary-fixed-variant": "#5742a1",
                error: "#c83d53",
                "on-error": "#ffffff",
                "error-container": "#ffeaed",
                "semantic-success": "#16856b",
                "semantic-warning": "#c47a16",
                "semantic-danger": "#c83d53",
                "border-subtle": "#e4e8f0",
                outline: "#8993a8",
                "outline-variant": "#d4d9e4",
                "inverse-surface": "#222b3e",
                "on-inverse-surface": "#f6f7fb",
                "inverse-on-surface": "#f6f7fb",
                "surface-dim": "#e9ecf3",
                "on-error-container": "#7c1f30",
            },
            spacing: {
                "space-xs": "0.5rem",
                "space-sm": "0.75rem",
                "space-md": "1rem",
                "space-lg": "1.5rem",
                "space-xl": "2rem",
                "space-2xl": "3rem",
                "space-3xl": "4rem",
                "space-4xl": "5rem",
                margin: "1.25rem",
                "margin-desktop": "2rem",
            },
            fontFamily: {
                body: ["Inter", ...defaultTheme.fontFamily.sans],
                "body-base": ["Inter", ...defaultTheme.fontFamily.sans],
                "body-lg": ["Inter", ...defaultTheme.fontFamily.sans],
                "body-medium": ["Inter", ...defaultTheme.fontFamily.sans],
                caption: ["Inter", ...defaultTheme.fontFamily.sans],
                "caption-bold": ["Inter", ...defaultTheme.fontFamily.sans],
                "label-md": ["Inter", ...defaultTheme.fontFamily.sans],
                display: ["Plus Jakarta Sans", ...defaultTheme.fontFamily.sans],
                "headline-page": ["Plus Jakarta Sans", ...defaultTheme.fontFamily.sans],
                "headline-card": ["Plus Jakarta Sans", ...defaultTheme.fontFamily.sans],
                "headline-card-sm": ["Plus Jakarta Sans", ...defaultTheme.fontFamily.sans],
                headline: ["Plus Jakarta Sans", ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                display: ["clamp(2.5rem, 5vw, 4.5rem)", { lineHeight: "1.05", letterSpacing: "-0.04em", fontWeight: "700" }],
                "headline-page": ["2rem", { lineHeight: "1.2", letterSpacing: "-0.025em", fontWeight: "700" }],
                "headline-card": ["1.125rem", { lineHeight: "1.35", fontWeight: "700" }],
                "headline-card-sm": ["0.95rem", { lineHeight: "1.4", fontWeight: "600" }],
                "body-lg": ["1.125rem", { lineHeight: "1.7" }],
                "body-base": ["0.9375rem", { lineHeight: "1.55" }],
                "body-medium": ["0.875rem", { lineHeight: "1.45", fontWeight: "600" }],
                caption: ["0.75rem", { lineHeight: "1.45" }],
                "caption-bold": ["0.75rem", { lineHeight: "1.45", fontWeight: "700" }],
                "label-md": ["0.8125rem", { lineHeight: "1.4", fontWeight: "600" }],
            },
            borderRadius: {
                lg: "0.75rem",
                xl: "1rem",
                "2xl": "1.25rem",
            },
            boxShadow: {
                sm: "0 2px 8px rgb(27 39 72 / 0.06)",
                md: "0 12px 30px rgb(27 39 72 / 0.09)",
                lg: "0 20px 50px rgb(27 39 72 / 0.12)",
            },
        },
    },
    plugins: [
        require("@tailwindcss/forms"),
        require("@tailwindcss/typography"),
    ],
}
