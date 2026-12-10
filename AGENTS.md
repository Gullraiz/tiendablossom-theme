# Tienda Blossom — Agent Rules & Project Context

## Mandatory Rules
1. **Language:** Always and only respond in **English** to the user.
2. **Design System (Follow Mood Board Religiously):**
   - **Colors:** Currant Aubergine `#3B1E30`, Muted Lilac `#C4B2C8`, Honey Amber Gold `#D49E52`, Pale Ecru `#F6F3EE`, Obsidian Charcoal `#1E191D`.
   - **Typography:** `Cormorant Garamond` (serif display) + `Great Vibes` (cursive navbar logo & mixed heading accents) + `Plus Jakarta Sans` (body & UI).
   - **Navbar:** Must remain single-line on desktop (`white-space: nowrap`), support multi-level submenus (`.sub-menu`), and never overflow horizontally on mobile (`320px–430px`).
   - **Footer Credit:** Always keep `Made with ❤️ by Glensite` in `footer.php`.
3. **E-Commerce & Conversion Rules:**
   - **No forced login at start:** Always keep Guest Checkout enabled (`inc/checkout-cro.php`), with minimal checkout fields and 1-Click Express Buy Now.
   - **100% Custom Editable:** Keep all copy, colors, images, slides, and contact details editable via **Appearance → Customize → Tienda Blossom — Storefront & Branding** (`inc/customizer.php`).
   - **Google E-Commerce SEO:** Keep initial-HTML JSON-LD (`Product`, `BreadcrumbList`, `Organization`, `WebSite`) and canonical/meta tags in `inc/seo.php`.
4. **Full Context:** Read `HANDOFF_CONTEXT.md` in this repository before making changes.
