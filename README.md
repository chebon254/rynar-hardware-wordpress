# Rynar Hardware Theme

Custom WooCommerce block theme for Rynar Hardware. Royal-blue ecommerce design
with an editable homepage, classic Woo shop/product/cart templates, and
WhatsApp quote checkout (via the Hardware WhatsApp Quotes plugin).

## How to edit

- **Homepage** — Pages → Home. Every section (hero, tiles, products, banners,
  CTA) is a normal block: click any text or image and change it. To add a
  section, open the block inserter → Patterns → **Rynar Hardware**.
- **Header / Footer** — Appearance → Editor → Patterns → Template Parts.
- **Shop / product / cart layout** — Appearance → Editor → Templates. The
  product and shop templates use the WooCommerce Classic Template block; their
  look is controlled by `assets/css/theme.css`.
- **Colours & fonts** — `theme.json` (palette, Oswald headings / Jost body),
  or Appearance → Editor → Styles.
- **Products & categories** — normal WooCommerce screens.

## WhatsApp number

The placeholder number is **254700000000**. Replace it in:

1. WooCommerce → WhatsApp Quotes (drives cart + product enquiry buttons)
2. Pages → Home (hero "Get a Quote", supply banner, quote CTA buttons)
3. Appearance → Editor → Template Parts → Footer ("WhatsApp Us" button)
4. Pages → Contact

## Icons

UI icons are Font Awesome Free SVGs served from `assets/css/icons.css` as
colour-inheriting CSS masks — no emoji, no external CDN. Use them anywhere
(paragraphs, buttons) with:

```html
<span class="rynar-i rynar-i-whatsapp"></span>
```

Available names: whatsapp, location-dot, phone, envelope, clock, truck-fast,
tag, circle-check, headset, bullseye, rocket, scale-balanced, handshake, bolt,
lightbulb, helmet-safety, shower, plug, screwdriver-wrench, comments,
paper-plane. To add more, download the SVG from Font Awesome Free and append
a `.rynar-i-<name>` rule in `icons.css` following the existing pattern.

## Image slots and sizes

See `IMAGE-GUIDE.md` in this folder (also given to you separately).
