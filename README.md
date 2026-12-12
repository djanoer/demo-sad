# Sumber Air Dewa — Custom WordPress Demo Theme

Custom, dependency-free WordPress one-page demo theme for **PT Sumber Air Dewa** (Tabanan, Bali) showcasing both core beverage lines — **AMDK** (Bottled Mineral Water) and **SUADE** (Wine, Beer & Spirits, 21+ age-gated) — along with admin-editable Products, Gallery, and Promo/News sections.

> **Demo Notice:** This theme is built for a client sales pitch on staging (`https://demo-sad.daveid.tech`). All demo products, gallery items, and promos are clearly labeled **DEMO / CONTOH** with **no prices** and **no online store/checkout**.

## Features & PRD Coverage

- **7 One-Page Sections in Order (FR-01):** Hero, Brand Story, Products (AMDK + SUADE), Gallery, Promo & News, Credibility (verified facts only), and Contact.
- **Authentic Brand Identity (FR-02, FR-14):** Uses the verified logo (`assets/logo-sad2.png`, 1188×1632) in header, hero, and footer with design tokens extracted directly from the logo:
  - Cream background: `#FEFBF3`
  - Warm sand tint: `#F3EAD5`
  - Antique gold accent: `#CAAD62`
  - Slate navy text/brand: `#365168`
- **Light / Dark Theme Toggle (FR-19):** Defaults to Light (cream). Dark mode uses deep navy (`#1B2B3A` / `#23374A`), cream text (`#FEFBF3`), and gold accents (`#CAAD62` / `#DFC580`). All 28 checked foreground/background token pairs exceed **4.5:1 WCAG AA contrast**.
- **Bilingual Toggle ID / EN (FR-06):** Defaults to Indonesian (`id`). Instant switching across 100% of UI strings, section copy, form placeholders, select options, lightbox captions, and status messages.
- **21+ Age Gate for SUADE (FR-05):** SUADE craft beverage entries stay hidden in the DOM (both on the homepage and on direct SUADE detail URLs) until the visitor confirms age 21+. Visitors selecting "Under 21" remain blocked from SUADE and are guided back to AMDK.
- **Admin-Editable Content (FR-07, FR-08, FR-12, FR-16):**
  - Custom Post Types: `Products (Demo)` (`sad_product`), `Gallery (Demo)` (`sad_gallery`), `Promo & News` (`sad_promo`).
  - Automatic idempotent demo seeding on theme activation (`after_switch_theme`), plus a manual **Appearance → SAD Demo Guide** screen to restore missing sample entries.
  - Dedicated single product detail template (`single-sad_product.php`), always marked `DEMO / CONTOH` with no price.
- **Contact & Verified Location (FR-10, FR-13, FR-17):** Verified Tabanan address, OpenStreetMap embed at `-8.510322, 115.07106`, verified LinkedIn link (`id.linkedin.com/company/sumberairdewa`), clearly marked placeholder email/WhatsApp, and AJAX contact form with nonce, honeypot, and explicit bilingual success/failure responses (preserving user input on failure).

## Directory Structure

```text
.
├── style.css                       # WordPress theme header
├── functions.php                   # Theme module loader
├── header.php                      # Sticky header, real logo, ID/EN & theme toggles
├── footer.php                      # Footer with real logo, notices & lightbox modal
├── front-page.php                  # One-page 7-section assembly
├── index.php                       # Fallback rendering front-page
├── single-sad_product.php          # Dedicated product detail page (21+ gated for SUADE)
├── single-sad_promo.php            # Dedicated promo/news detail page
├── 404.php                         # Bilingual 404 template
├── content/
│   └── demo-content.php            # Structured bilingual demo data (easy to swap later)
├── inc/
│   ├── config.php                  # Named constants, verified facts, map coordinates
│   ├── i18n.php                    # Bilingual dictionary & rendering helpers
│   ├── helpers.php                 # CPT queries with structured demo fallbacks
│   ├── setup.php                   # Theme supports, enqueues & early boot script
│   ├── post-types.php              # CPT registrations & bilingual WP Admin metaboxes
│   ├── demo-seeder.php             # Auto-seeder on activation & Appearance guide page
│   └── contact-handler.php         # Nonce-verified AJAX contact handler
├── template-parts/
│   ├── section-hero.php
│   ├── section-story.php
│   ├── section-products.php
│   ├── section-gallery.php
│   ├── section-promo.php
│   ├── section-credibility.php
│   └── section-contact.php
└── assets/
    ├── logo-sad2.png               # Verified real company logo
    ├── css/
    │   ├── tokens.css              # Extracted logo palette & light/dark CSS variables
    │   └── main.css                # Responsive layout (desktop down to 360 px)
    ├── js/
    │   └── main.js                 # Toggles, 21+ age gate, lightbox, contact form
    └── images/demo/                # Brand-matched SVG demo visuals (15 files)
```

## Staging Installation & Handover Checklist

1. Install WordPress on `https://demo-sad.daveid.tech` (separate cPanel/Softaculous step).
2. Upload or clone this repository into `wp-content/themes/sumber-air-dewa/`.
3. In WordPress Admin, go to **Appearance → Themes** and activate **Sumber Air Dewa Demo**.
   - Activation automatically seeds the 7 demo products (3 AMDK + 4 SUADE), 6 gallery items, and 2 promo/news entries, and flushes permalinks.
4. **Staging Search Engine Noindex (FR-15 — Required Setting):**
   - Go to **Settings → Reading** and check **"Discourage search engines from indexing this site"**, then click **Save Changes**.
   - Confirm via **Appearance → SAD Demo Guide** (which checks `blog_public` status without hardcoding a workaround).
5. **Contact Form Destination (FR-13):**
   - By default, demo contact form submissions route to WordPress's configured `admin_email` placeholder (or custom option `sad_demo_contact_email`). Replace only after official client contact details (OQ-03) are confirmed.
6. **Client Admin Walkthrough (FR-12 / TC-13):**
   - Add a Product: **Products (Demo) → Add Product** (choose AMDK or SUADE 21+, upload Featured Image, Publish).
   - Add a Gallery Image: **Gallery (Demo) → Add Image** (upload Featured Image, enter ID/EN captions, Publish).
   - Add a Promo / News Item: **Promo & News → Add Promo / News** (enter title/body, upload Featured Image, Publish).

## Open Questions (Do Not Replace Until Client Confirms)

- **OQ-01:** Official product list, packaging variants, wine varietals, and pricing.
- **OQ-02:** Official sales channels and named distribution/hospitality partners.
- **OQ-03:** Official client decision-maker contact (name, role, official email & WhatsApp).
