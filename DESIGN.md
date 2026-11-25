# Design direction: SHOE storefront

Source: Figma screens in `design/`. Dials: ENERGY 1 / RHYTHM 2 / MOTION 1.

Reading this as: sneaker e-commerce storefront for Indonesian shoppers, clean monochrome base with one green accent, product photography as the color.

## Palette
- Ink: `#000000` (logo, headings, body text)
- Surface: `#FFFFFF` (page), `#F4F4F4` (muted panels)
- Accent: `#097642` (primary buttons, prices, active nav). This is the only accent.
- Muted text: `#6B6B6B` (secondary text, must reach 4.5:1 on white)

## Type
- Montserrat (from Figma), weights 400 to 800. Self-hosted: `css/montserrat.css` with files in `css/fonts/` (from `@fontsource/montserrat`, listed in the root `package.json`). Fallback: `Arial, sans-serif`.
- Scale: headings 28 to 40px bold, body 16px, captions 13px.

## Shape and depth
- Radius 12px on cards and inputs, 999px on the primary button only.
- One soft shadow for product cards; no glow, no glass.

## Motion
- MOTION 1: fades only. Splash fades in, holds, fades out. No loops.
- Honor `prefers-reduced-motion` (skip the fades).

## Splash
- Implemented in `splash.php`: white screen, centered `SHOE` logo (`img/shoe-logo.svg`, exported from Figma to `design/assets/Logo.svg`).
- Shown once per browser session, before `login.php` and `register.php` (those pages redirect to it when the session has not seen it yet).
- Auto-advances after 2 seconds. "Lewati" (skip) goes straight to the page.

## Copy rules
- Home text follows the Figma screens word for word (owner decision).
- Claims the app does not back yet, to be confirmed by the owner (keep or drop): "coupons & up to 40% off", "Up to 40% off", "Buy 1 get 1 free apparel", "Winter Collection -50% 0FF", "Repair Service" (not a shoe-shop service as written). Coupons are not implemented in the cart.
- No statistics, testimonials, or fake names.
- Contact details: sample text only (see `web/includes/footer.php`).

## Open items (owner decisions)
- Coupons and vouchers: the Figma shows them, the app does not implement them.
- Order history, order details, profile, settings, and order success screens exist in Figma but not in the app.
- Login uses a third-party product photo in Figma. Confirm usage rights or replace it.
