# Rynar Hardware — Go-Live Guide

Everything you've built lives in two places, and both move together:

1. **Files** — `wp-content/` holds the theme (`themes/rynar-hardware`), the
   WhatsApp plugin (`plugins/hardware-whatsapp-quotes`) and all images
   (`uploads/`).
2. **Database** — all pages (Home, About, Collections, policies), products,
   categories, blog posts, menus and settings (WooCommerce, WhatsApp number).

Migrate both and the live site is identical to what you see on LocalWP.

## Recommended: All-in-One WP Migration (easiest)

1. **On LocalWP:** Plugins → Add New → install **All-in-One WP Migration** →
   Export → "File". It downloads a single `.wpress` file containing files + DB.
2. **On your host:** install WordPress fresh on your domain (most Kenyan hosts
   — Truehost, HostPinnacle, Safaricom, Kenya Website Experts — have one-click
   installers). Log in, install the same plugin, then Import → drag in the
   `.wpress` file.
3. It automatically rewrites `rynarhardware.local` to your real domain.
4. After import: log in with your **Local** admin credentials (they overwrite
   the fresh ones), go to Settings → Permalinks and click **Save** once.

Free tier covers imports up to ~512MB — this site is well under that.

## Alternative: Duplicator plugin

Same idea: build a package on Local, upload the installer + archive to your
host via cPanel/FTP, run the installer URL, done.

## Manual (if you're comfortable with cPanel)

1. Zip and upload `wp-content/` to the live site.
2. Export the DB from Local (Adminer/`wp db export`), import via phpMyAdmin.
3. Run a search-replace of `http://rynarhardware.local` → `https://yourdomain.com`
   (WP-CLI `wp search-replace` or the "Better Search Replace" plugin — do NOT
   use a plain SQL UPDATE, serialized data will break).
4. Update `wp-config.php` with the live DB credentials. Save permalinks once.

## Hosting requirements

- PHP **8.1+** with the `dom`, `gd`, `mysqli` extensions (standard on cPanel hosts)
- MySQL 5.7+ / MariaDB 10.3+
- An SSL certificate (free Let's Encrypt on most hosts) — set the site URL to
  `https://` in Settings → General after installing it

## Post-launch checklist

- [ ] Permalinks saved once (Settings → Permalinks → Save)
- [ ] Test the full quote flow on your phone: add to quote → cart → "Send Quote
      to WhatsApp" → message arrives at +254 794 256660
- [ ] Site icon shows in the browser tab
- [ ] WooCommerce → Settings → confirm store address and "Coming soon" is OFF
- [ ] Search Console: submit `https://yourdomain.com/wp-sitemap.xml`
- [ ] Set up daily backups on the host (or UpdraftPlus free)
- [ ] Delete unused default themes/plugins (Twenty*, Hello Dolly, Akismet if unused)

## What carries over automatically

Theme + design, WhatsApp plugin + its settings (number, greeting), all
products/categories/images, all pages, blog posts, menus, KES currency, the
checkout→cart redirect — everything. The only thing that changes is the domain
in links, which the migration plugin rewrites for you. WhatsApp links
(`wa.me/254794256660`) are absolute and unaffected.
