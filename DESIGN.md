# Design System

## Theme
**Premium Cooling Experience** - A luxury corporate design that evokes absolute comfort, clean air, and high-end technological innovation. It uses light, icy aesthetics combined with high-contrast, premium dark slate ink.

## Color Palette (OKLCH)
All colors are defined in OKLCH to ensure precise luminance and perceptual harmony.

```css
:root {
  /* Architectural Colors */
  --bg-primary: oklch(0.955 0.027 230.3);    /* Icy White/Soft Blue */
  --bg-surface: oklch(0.975 0.015 230.3);    /* Slightly lighter surface */
  --ink-primary: oklch(0.150 0.020 252.0);   /* Deep Navy Slate (contrast ≥ 7:1) */
  --ink-muted: oklch(0.400 0.020 252.0);     /* Muted body/secondary text */

  /* Brand Signaling */
  --color-primary: oklch(0.704 0.159 252.0);  /* Premium Blue (#4BA3FF) */
  --color-accent: oklch(0.861 0.075 242.7);   /* Sky Blue (#A7D8FF) */
  --color-ice: oklch(0.920 0.040 210.0);      /* Ice Cyan for highlighting */

  /* Materials & Overlays */
  --border-glass: rgba(255, 255, 255, 0.4);
  --bg-glass: rgba(255, 255, 255, 0.25);
  --shadow-premium: 0 8px 32px 0 rgba(75, 163, 255, 0.06);
}
```

## Typography
- **Primary Typeface**: `Instrument Sans` (pre-configured in Laravel environment) or `Inter`.
- **Headings (H1, H2, H3)**:
  - Tracking/Letter-spacing: `tracking-tight` (≥ -0.03em, avoiding overlapping letters).
  - Text wrapping: `text-wrap: balance` for clean, balanced layouts.
- **Body Text**:
  - Maximum line width: `65-75ch` to preserve readability.
  - Text wrapping: `text-wrap: pretty`.

## UI Components & Materials
- **Glassmorphism Panels**:
  - CSS rule: `backdrop-filter: blur(12px) saturate(180%);`
  - Border: `1px solid var(--border-glass)`
  - Border Radius: `max 16px` for cards (avoiding over-rounding).
  - Background: `var(--bg-glass)`
- **Interactive Elements**:
  - Primary CTA Buttons: Filled with `--color-primary`, text is white (per Helmholtz-Kohlrausch effect for mid-luminance colors).
  - Hover states: Smooth `ease-out-quint` transitions with slight scale/glow enhancements.
