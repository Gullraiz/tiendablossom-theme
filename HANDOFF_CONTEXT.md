# Tienda Blossom — Full Conversation & Project Handoff Context

> This file summarizes all business research, design guidelines, technical decisions, and next steps from the initial cloud build (`v1.0.0` → `v3.1.1`) so the local Desktop Antigravity agent can continue seamlessly and visually inspect `http://localhost:10004`.

---

## 1. Client & Business Portfolio
- **Business Name:** **BLOSSOM / Tienda Blossom 🌸** (*"Couture Accessories & Fine Perfumes"*)
- **Owner / Face of Brand:** **Tania Arias**
- **Market & Languages:** **Bilingual (Spanish & English — ES / EN)**
- **Contact & Socials:**
  - **Phone / WhatsApp:** `+504 3288-1558` (`50432881558` — from TikTok bio `Cel. 3288-1558`)
  - **TikTok:** https://www.tiktok.com/@ariascarolina559 *(4,233 Followers, 61.1K Likes; Bio: "Tienda Blossom 🌸 es un lugar para encontrar ropa y accesorios en tendencia y también lugares bonitos que visitar. Cel. 3288-1558")*
  - **Facebook:** https://www.facebook.com/share/14ZfaoixTV3/
  - **Previous Landing Page:** https://tiendablossom.carrd.co/
  - **Previous Jewelry Catalog Link:** https://app.arlessa.com/s/joyeriahn/
- **Product Pillars:**
  1. **Joyería y Accesorios (Fine Jewelry & Accessories):** 18k gold layered necklaces, pearl drop hoop earrings, crystal bracelets, watches, sunglasses.
  2. **Viste con Actitud (Silk & Linen Apparel):** Dresses, knit sweaters, crop tops, handbags, footwear.
  3. **Cuidado Corporal y Fragancias (Signature Scents):** Fine perfumes, whipped body care, scented candles.
- **Payment Gateway:** **Stripe** (confirmed available; via WooCommerce Stripe Payment Gateway).

---

## 2. Local Environment Details
- **Local Tool:** LocalWP on Windows
- **Local Site URL:** `http://localhost:10004`
- **Theme Path:** `app/public/wp-content/themes/tiendablossom-theme`
- **GitHub Repo:** `https://github.com/Gullraiz/tiendablossom-theme` (`main` branch)
- **Installed Plugins:** WooCommerce, Git Updater

---

## 3. Approved Brand & Mood Board Guidelines (v3.1.1)
- **5-Color Luxury Palette (`style.css` & `inc/customizer.php`):**
  - `--tb-aubergine: #3B1E30` (Currant Aubergine — announcement bar, primary CTAs, `BAG (0)` pill, editorial band, footer)
  - `--tb-lilac: #C4B2C8` (Muted Lilac — soft silk highlights & hover borders)
  - `--tb-gold: #D49E52` (Honey Amber Gold — botanical emblem, borders, cursive accents, stars)
  - `--tb-ecru: #F6F3EE` (Pale Ecru — main woven silk linen background)
  - `--tb-charcoal: #1E191D` (Obsidian Charcoal — body text, `Add to Bag` pills)
- **Typography (`functions.php`):**
  - `Cormorant Garamond` — editorial uppercase serif headings
  - `Great Vibes` — cursive navbar logo (`Tienda Blossom`) and mixed heading accents (*"in full bloom"*, *"curated"*, *"arrivals"*)
  - `Plus Jakarta Sans` — clean, generously sized body & UI font
- **Key UX & Visual Elements:**
  - **Header (`header.php`):** Announcement bar with `ES / EN • LIVE CHAT`, cursive logo + botanical star SVG, single-row desktop nav with `.sub-menu` dropdowns, search pill, `BAG (0)` pill (triggers Slide-out Quick Bag Drawer), and mobile hamburger drawer with submenu `+ / −` accordions.
  - **Homepage (`front-page.php`):** 3-slide animated Hero Slider (Ken Burns zoom + staggered text animations + dual CTAs), Trust Ribbon, 3 Arched Collection Cards (`border-radius: 220px 220px 20px 20px`), Featured Products Grid, Currant Aubergine Editorial Band, and Velvet Footer with `Made with ❤️ by Glensite`.
  - **Mobile Polish (`v3.1.1`):** `overflow-x: clip`, compact announcement bar, fits logo + bag + hamburger cleanly inside `320px–430px`, and compact `48px` circular WhatsApp icon in bottom-right.

---

## 4. Architecture & File Map
- `style.css` — Complete Mood Board v3.1.1 design system + WooCommerce + mobile styles
- `functions.php` — Theme setup, ES/EN switcher (`tb_t()`), Google Fonts, AJAX cart fragments, multi-angle fallback product galleries
- `inc/customizer.php` — 100% Customizer editable controls (**Appearance → Customize → Tienda Blossom — Storefront & Branding**)
- `inc/seo.php` — Google Search Central compliant JSON-LD (`Product`, `BreadcrumbList`, `Organization`, `WebSite`), canonicals, OG/Twitter tags
- `inc/checkout-cro.php` — Guest checkout enforcement, streamlined checkout fields (Name, Email, WhatsApp/Phone, Address), 1-Click `Buy Now` express checkout redirect, Slide-out Quick Bag Drawer
- `woocommerce/archive-product.php` — Shop & category archive template with crawlable category filter pills & empty-state importer link
- `woocommerce/single-product.php` — High-converting PDP with sticky multi-image gallery, hover zoom, fullscreen lightbox, stock urgency pill, quantity stepper, trust stack, animated accordions, Related Products, and sticky mobile Add-to-Cart bar
- `page-about.php`, `page-contact.php`, `page-policies.php` — Bilingual store page templates
- `assets/js/theme.js` — Hero Slider, mobile drawer + submenus, Quick Bag Drawer, scroll-reveal animations, PDP gallery/lightbox, quantity stepper, sticky mobile bar
- `assets/images/` — `hero-slide-1.jpg`, `hero-slide-2.jpg`, `hero-slide-3.jpg`, `cat-jewelry.jpg`, `cat-fashion.jpg`, `cat-fragrance.jpg`, `prod-jewelry-detail.jpg`, `prod-fashion-detail.jpg`, `prod-fragrance-detail.jpg`
- `sample-data/tiendablossom-products.csv` — 12 dummy products across all 3 categories

---

## 5. Recommended Next Steps for Local Antigravity
1. **Visual Browser Audit on `http://localhost:10004`:**
   - Open desktop (`1440px`) and mobile (`375px`) in the browser and inspect Homepage, Shop (`/shop/`), Single Product Page, Quick Bag Drawer, Cart, and Checkout.
   - Fix any visual spacing, contrast, or WooCommerce block/classic template quirks observed live.
2. **Verify WooCommerce Setup:**
   - Confirm all 12 products from `sample-data/tiendablossom-products.csv` are published and Shop/Cart/Checkout pages are assigned in **WooCommerce → Settings**.
   - Install & test **WooCommerce Stripe Payment Gateway** in **Test Mode**.
3. **Final Client Content Swap:**
   - Replace dummy products/images with Tania Arias's real product photos, prices, variants, and TikTok media when provided.
