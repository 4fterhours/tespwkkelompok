// Konfigurasi Tailwind (CDN) yang dipakai semua halaman.
// Harus dimuat SETELAH <script src="https://cdn.tailwindcss.com">.
tailwind.config = {
  darkMode: "class",
  theme: {
    extend: {
      colors: {
        "status-waiting-border": "#F0DDAF", "status-verified-bg": "#EAF1F7", "on-tertiary-fixed": "#1e1b17",
        "inverse-surface": "#303030", "secondary-container": "#fed5b3", "on-surface": "#1b1c1c",
        "surface-bright": "#fcf9f8", "surface-tint": "#78583f", "surface-container-high": "#eae7e7",
        "grid-line": "#EDE9E3", "surface-variant": "#e4e2e1", "on-secondary-fixed-variant": "#5c4128",
        "primary-fixed": "#ffdcc3", "on-tertiary": "#ffffff", "on-surface-variant": "#4f453d",
        "primary-fixed-dim": "#e8be9f", "on-error": "#ffffff", "status-processing-text": "#68518B",
        "status-completed-bg": "#E9F3EC", "text-secondary": "#69645E", "surface": "#FFFFFF",
        "on-background": "#1b1c1c", "status-error-border": "#EED4D1", "on-secondary-fixed": "#2b1703",
        "status-processing-border": "#E0D7EF", "on-tertiary-container": "#dbd5ce", "status-error-bg": "#F8EAE8",
        "border": "#E5E0D9", "on-error-container": "#93000a", "outline": "#81756c", "secondary": "#76583e",
        "text-muted": "#89837B", "surface-container-highest": "#e4e2e1", "on-primary-container": "#f9ceae",
        "canvas": "#F7F6F3", "on-primary-fixed": "#2c1604", "status-processing-bg": "#F1ECF8",
        "on-primary": "#ffffff", "status-completed-text": "#356B4D", "primary-container": "#76563d",
        "on-tertiary-fixed-variant": "#4a4641", "surface-container": "#f0eded", "status-completed-border": "#D3E6D9",
        "inverse-on-surface": "#f3f0ef", "on-secondary-container": "#795b40", "on-primary-fixed-variant": "#5e4029",
        "tertiary-container": "#605c57", "inverse-primary": "#e8be9f", "surface-container-lowest": "#ffffff",
        "tertiary-fixed": "#e8e1da", "surface-dim": "#dcd9d9", "status-waiting-text": "#8A5A13",
        "primary": "#5c3f28", "tertiary": "#484540", "surface-muted": "#F1EFEB", "status-error-text": "#A4433A",
        "status-verified-border": "#D4E2EF", "error": "#ba1a1a", "error-container": "#ffdad6",
        "status-verified-text": "#315E82", "background": "#fcf9f8", "secondary-fixed": "#ffdcc0",
        "on-secondary": "#ffffff", "outline-variant": "#d3c3ba", "secondary-fixed-dim": "#e6bf9e",
        "surface-container-low": "#f6f3f2", "status-waiting-bg": "#FBF1DD", "tertiary-fixed-dim": "#ccc5bf"
      },
      borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
      spacing: {
        "space-xl": "2rem", "margin": "1rem", "space-xs": "0.25rem", "gutter-desktop": "1.5rem",
        "gutter": "1rem", "margin-desktop": "2rem", "space-md": "1rem", "space-lg": "1.5rem", "space-sm": "0.5rem"
      },
      fontFamily: {
        "body-strong": ["Plus Jakarta Sans"], "display": ["Plus Jakarta Sans"], "body-md": ["Plus Jakarta Sans"],
        "display-mobile": ["Plus Jakarta Sans"], "label-md": ["Plus Jakarta Sans"], "label-sm": ["Plus Jakarta Sans"],
        "headline-sm": ["Plus Jakarta Sans"], "headline-lg": ["Plus Jakarta Sans"], "caption": ["Plus Jakarta Sans"]
      },
      fontSize: {
        "body-strong": ["14px", { lineHeight: "20px", fontWeight: "500" }],
        "display": ["28px", { lineHeight: "36px", letterSpacing: "-0.02em", fontWeight: "700" }],
        "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
        "display-mobile": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "700" }],
        "label-md": ["13px", { lineHeight: "18px", fontWeight: "600" }],
        "label-sm": ["12px", { lineHeight: "16px", fontWeight: "600" }],
        "headline-sm": ["16px", { lineHeight: "24px", fontWeight: "600" }],
        "headline-lg": ["20px", { lineHeight: "28px", letterSpacing: "-0.01em", fontWeight: "600" }],
        "caption": ["12px", { lineHeight: "16px", fontWeight: "400" }]
      }
    }
  }
};
