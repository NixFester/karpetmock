# GitHub Pages Interactive Web Mockup Plan

**Target User:** Non-technical Indonesian carpet shop owner (experienced directly on mobile via WhatsApp link)  
**Source Quotation:** `prequiste.jpeg`  
**Hosting Goal:** Free instant live preview on **GitHub Pages** (`https://<username>.github.io/<repo>/`) prior to Laravel backend implementation.

---

## 1. Objective & Scope Mapping (`prequiste.jpeg` → Interactive Demo)

Because GitHub Pages serves static files only (no PHP/MySQL), this mockup acts as a **fully interactive frontend prototype** in plain Bahasa Indonesia. Instead of explaining technical terms like *"Laravel"* or *"AI"*, the owner can tap through their future store, test price calculations, send a real WhatsApp order, and preview a simplified owner dashboard.

| Quotation Item (`prequiste.jpeg`) | What the Owner Experiences in the Mockup | Future Production Build (Laravel) |
| :--- | :--- | :--- |
| **Website e-Commerce Laravel** | Mobile-first carpet storefront with category tabs, search, specs, and product detail sheet | Laravel + Blade/Livewire or Inertia frontend |
| **& AI** | Simple zero-API **"Bantu Pilih Karpet & Konsultasi Cepat WhatsApp"** guided helper (plus AI-assisted development) | Rule-based smart chooser + structured WhatsApp assistant (zero external paid AI API needed) |
| **Redirect to WhatsApp** | Working `wa.me` checkout link pre-filled with carpet name, dimensions, add-ons, and fixed total | Dynamic `wa.me` generator + webhook/order log |
| **Billing Output to Transaction Fix Price** | Live size/m² price calculator → itemized **Nota Pesanan** (`INV-KRP-...`) + printable view saved to demo order log | PostgreSQL/MySQL `orders` & `order_items` + DomPDF invoice |
| **Admin Panel Manajemen Konten** | One-tap **"Mode Admin"** switch with plain-Indonesian order list, status toggle, and live price/product editor | Filament / Laravel Admin Panel with auth & roles |
| **SEO Optimal Terindex Google** *(quoted: "Trindex")* | *Excluded from static mockup preview* (add `<meta name="robots" content="noindex">` if keeping preview private) | `spatie/laravel-sitemap`, `robots.txt`, Google Search Console (production launch) |
| **Add-on Billing Sponsorship Campaign** *(quoted: "Campagne")* | *Excluded from static mockup preview* | Meta Pixel + Google Tag / GA4 + client-funded ad account (production launch) |

---

## 2. Tech Stack, File Structure & Security

### Architecture Choices
- **Stack:** Pure **HTML5 + Vanilla CSS3 + Modular ES6 JavaScript** (zero build step, zero `node_modules`, runs directly on GitHub Pages or by opening locally via a local server).
- **Relative Paths:** All asset and script paths use `./assets/...`, `./css/...`, and `./js/...` so it works cleanly under GitHub Pages project subpaths (e.g., `/karpet-mockup/`).
- **Demo Persistence:** Uses `localStorage` so when the owner creates a test order on the storefront, it immediately appears inside **Mode Admin → Pesanan Masuk**; price edits in Admin immediately reflect on the storefront. Includes a **"Reset Demo"** button to restore defaults.

### File Tree
```text
d:\kerja\karpet mockup\
├── .gitignore                 # MUST exclude .vscode/mcp.json & .env
├── README.md                  # GitHub Pages setup & 1-minute rebrand instructions
├── index.html                 # Single-page responsive storefront + interactive modals + admin view
├── css/
│   └── style.css              # Tactile showroom theme, responsive mobile-first layout, print nota styles
├── js/
│   ├── data.js                # Brand config (name, WA number), default carpet catalog, sample orders
│   └── app.js                 # Storefront rendering, m² calculator, AI demos, Nota/WA redirect, Admin CRUD
├── assets/                    # 13 WebP images generated via mindaku-image MCP
│   ├── hero-showroom.webp
│   ├── banner-showroom-rolls.webp
│   ├── prod-masjid-emerald.webp
│   ├── prod-masjid-maroon.webp
│   ├── prod-ruang-tamu-minimalis.webp
│   ├── prod-ruang-tamu-bulu.webp
│   ├── prod-kantor-charcoal.webp
│   ├── prod-kantor-navy.webp
│   ├── prod-custom-persia.webp
│   ├── prod-custom-hotel.webp
│   ├── showcase-masjid.webp
│   ├── showcase-ruang-tamu.webp
│   └── showcase-kantor.webp
├── clarification-plan.md
└── mockup-plan.md
```

### Security Guardrail (Critical Before `git push`)
- `.vscode/mcp.json` contains a live `MINDAKU_API_KEY`.
- `.gitignore` **must** exclude `.vscode/mcp.json`, `.vscode/`, `.env`, and OS temp files before initializing or pushing to a public GitHub repository.

---

## 3. Brand & Visual Direction (Anti-"AI Slop" Standards)

### Placeholder Brand Identity
- **Store Name:** **Nusantara Karpet** *(centralized in `js/data.js` so swapping to the client's actual brand name and WhatsApp number takes 30 seconds)*.
- **Tone:** Warm, trustworthy Indonesian carpet gallery—plain language, zero tech jargon, real material details (*Tebal 14 mm • Benang Polypropylene Heatset • Obras Keliling • Bisa Custom Ukuran*).

### Color Palette & Typography
- **Background Canvas:** `#FAF8F5` (Warm Linen / Stone)
- **Card Surface:** `#FFFFFF` with `1px solid #E8E2D8` hairline borders
- **Primary Brand Color:** `#1B4D3E` (Deep Emerald Forest — resonates with mosque & premium interiors)
- **Accent Color:** `#B8864B` (Warm Brass / Terracotta)
- **Primary Ink:** `#1F2421` | **Muted Ink:** `#5C645E`
- **Fonts (Google Fonts):** `Fraunces` or `Playfair Display` (editorial headings) + `Plus Jakarta Sans` (clean, legible Indonesian body text and `Rp` pricing).

### Strict Anti-Slop Rules
- **No** purple/blue neon gradients, floating glow blobs, or glassmorphism clutter.
- **No** `"✨ AI-Powered"` / `"Revolutionary"` hype copy—use practical Indonesian labels like *"Bantu Pilih Karpet"* and *"Konsultasi Cepat WhatsApp"*.
- **No** broken aspect ratios or text-heavy cards—every product card shows clean photography, material badge, price per m² or piece, and a clear *"Hitung & Pesan"* action.

---

## 4. Asset Generation Plan (`mindaku-image` MCP / `gpt-image-2.6`)

All **13 assets** were generated via `mindaku-image` (`generate_image`) in `webp` format into `d:\kerja\karpet mockup\assets\` using a **Two-Stage Consistency Pipeline** tailored for authentic Indonesian carpet showrooms and granite-tile interiors. (`prod-custom-hotel.webp` is also reused cleanly for the craftsmanship/obras roll card).

### Stage 1 — Catalog Products (8 Square — `1024×1024`)
| # | Filename | Category | Realized Visual Summary |
| :- | :--- | :--- | :--- |
| 1 | `prod-masjid-emerald.webp` | *Karpet Masjid* | Deep emerald green Turkish roll with interlocking warm gold geometric *saf* border on cream stone floor. |
| 2 | `prod-masjid-maroon.webp` | *Karpet Masjid* | Royal maroon burgundy Turkish roll with arched mihrab prayer lines and cream-gold star geometric *saf* border. |
| 3 | `prod-ruang-tamu-minimalis.webp` | *Permadani & Rumah* | Indonesian modern geometric permadani (warm grey, ivory cream, subtle gold curves, neat dark-grey obras border) on glossy 60×60 cream granite tiles. |
| 4 | `prod-ruang-tamu-bulu.webp` | *Permadani & Rumah* | Warm mocca plush *karpet bulu lembut* with stitched dark-brown edge next to carved teak sofa on glossy cream tiles. |
| 5 | `prod-kantor-charcoal.webp` | *Kantor / Tile* | Modular 50×50 cm charcoal and warm slate grey linear-ribbed commercial carpet tiles. |
| 6 | `prod-kantor-navy.webp` | *Kantor / Tile* | Modular 50×50 cm deep slate-navy and cool grey commercial office carpet tiles. |
| 7 | `prod-custom-persia.webp` | *Klasik & Meteran* | Classic Indonesian crimson-maroon, ivory, navy & antique gold Persian medallion permadani with cream cotton fringe on 60×60 cream granite tiles. |
| 8 | `prod-custom-hotel.webp` | *Klasik & Meteran* | Wide commercial dark burgundy-brown & gold diamond trellis roll meteran on polished granite floor (also used for craftsmanship/roll detail). |

### Stage 2 — Scene Assets Anchored to Stage 1 (5 Wide — `1536×1024`)
| # | Filename | Usage | Anchored To Stage 1 |
| :- | :--- | :--- | :--- |
| 9 | `hero-showroom.webp` | Hero Banner | `prod-ruang-tamu-minimalis.webp` in a sunlit Indonesian living room on 60×60 cream granite tiles. |
| 10 | `banner-showroom-rolls.webp` | Showroom & Trust Banner | Indonesian *Toko Karpet* displaying upright & stacked rolls matching all realized Stage 1 mosque, permadani, and ballroom motifs. |
| 11 | `showcase-masjid.webp` | *Hasil Pemasangan* (Masjid) | Bright Indonesian mosque hall wall-to-wall installation matching `prod-masjid-emerald.webp`. |
| 12 | `showcase-ruang-tamu.webp` | *Hasil Pemasangan* (Rumah) | Indonesian family living room matching `prod-ruang-tamu-minimalis.webp`. |
| 13 | `showcase-kantor.webp` | *Hasil Pemasangan* (Kantor) | Jakarta corporate meeting room matching `prod-kantor-charcoal.webp` & `prod-kantor-navy.webp`. |

> **Easy Handoff:** When the owner sends real photos later, dropping files with the same names into `assets/` replaces the demo imagery with zero code edits.

---

## 5. Feature & Screen-by-Screen Specification

### A. Storefront & Navigation
- **Sticky Header:** Brand logo/wordmark (*Nusantara Karpet*), search toggle, and a subtle pill button **`Mode Admin (Demo)`** to switch views.
- **Hero Section:** Compact editorial hero showing `hero-showroom.webp`, clear value proposition (*"Karpet Berkualitas, Ukuran Custom, Harga Jelas"*), and quick CTA buttons (*"Lihat Katalog"* & *"Bantu Pilih Karpet"*).
- **Category Filter & Search:** Instant filter pills (*Semua*, *Karpet Masjid*, *Ruang Tamu*, *Kantor / Tile*, *Custom Ukuran*) + live keyword search.

### B. Product Detail & Fixed-Price Calculator (*"Billing Output Fix Price"*)
Clicking any carpet opens a responsive drawer/modal containing:
- Product image, material specs (thickness, material, origin), and base price.
- **Size Mode Toggle:**
  - *Ukuran Standar:* Preset pills (e.g., `160 × 230 cm`, `200 × 300 cm`, `Roll 1.2 × 6 m`).
  - *Ukuran Custom (m²):* Inputs for `Panjang (m)` × `Lebar (m)` with automatic area (`m²`) calculation.
- **Optional Add-ons (Checkboxes):**
  - *Obras Keliling / Finishing* (flat or per-meter fee)
  - *Lapisan Antislip*
  - *Jasa Pasang di Lokasi*
- **Quantity Selector** & **Live Fixed-Price Breakdown** showing subtotal, add-ons, and **Total Harga Fix (Rp)**.

### C. Fixed-Price Nota & Real WhatsApp Redirect
Clicking **"Buat Nota & Pesan via WhatsApp"** opens the **Nota Pesanan** screen:
- Auto-generates an order ID (e.g., `INV-KRP-20261126-01`), timestamp, buyer name/WhatsApp input (optional in demo), itemized dimensions/add-ons, and final fixed Rp price.
- Saves the order immediately into `localStorage` so it appears inside **Mode Admin**.
- **Primary Button (`Kirim Pesanan ke WhatsApp`):** Opens `https://wa.me/<nomor>?text=...` pre-filled in clean Bahasa Indonesia:
  - Order ID, product name, dimensions, add-ons, quantity, and fixed total.
- **Secondary Button (`Cetak / Simpan Nota PDF`):** Triggers clean `@media print` receipt layout via `window.print()`.

### D. "Bantu Pilih Karpet & Konsultasi Cepat WhatsApp" (Zero-API Smart Helper) + Trust Showcase
Dedicated practical section directly on the storefront—zero external paid AI API required:
1. **3-Tap Guided Carpet Chooser (`Bantu Pilih Karpet`):**
   - Step 1: *Untuk ruangan apa?* (Masjid / Ruang Tamu / Kantor / Custom Event)
   - Step 2: *Perkiraan luas atau ukuran?* (Kecil < 6 m², Sedang 6–20 m², Besar > 20 m²)
   - Step 3: *Kisaran budget / prioritas?* (Ekonomis, Nyaman & Tebal, Premium Custom)
   - Outputs matched carpet cards with one-tap **"Hitung Harga"** plus a **"Kirim Konsultasi ke WhatsApp"** button pre-filled with their answers so the shop owner receives qualified leads instead of vague *"berapa harganya?"* chats.
2. **Trust, Portfolio & Craftsmanship Showcase (`Hasil Pemasangan` & `Kualitas Bahan`):**
   - **3-Card Installation Portfolio:** Displays `showcase-masjid.webp`, `showcase-ruang-tamu.webp`, and `showcase-kantor.webp` with real project context (mosque *saf* alignment, custom living room sizing, office modular tile installation).
   - **Craftsmanship & Showroom Section:** Pair `detail-obras-texture.webp` (*Ketebalan & Obras Keliling Rapi*) and `banner-showroom-rolls.webp` (*Stok Roll Siap Kirim & Survey Lokasi*) so the store feels grounded and trustworthy.

### E. Mode Admin Pemilik (Plain-Indonesian Back-Office)
Designed without technical jargon so the owner sees how easy self-management will be (focused strictly on store operations for the preview):
1. **Tab `Pesanan Masuk`:**
   - Displays pre-seeded sample orders + any live test orders just created on the storefront.
   - Simple status dropdown/badge per order: *Baru*, *Dikonfirmasi WA*, *Selesai*.
2. **Tab `Atur Produk & Harga`:**
   - Clean list of carpets with an inline **"Ubah Harga / Nama / Stok"** form. Saving immediately updates the storefront catalog (`localStorage`).
   - Includes a **`Reset Data Demo`** button.

---

## 6. Build Order & GitHub Pages Deployment Checklist

### Execution Sequence
1. **Security Setup:** Create `.gitignore` excluding `.vscode/mcp.json`, `.vscode/`, `.env`, `.DS_Store`, `Thumbs.db`.
2. **Generate Assets (`mindaku-image` — Two-Stage Pipeline):**
   - **Stage 1:** Generate the 8 catalog carpet WebP images (`1024×1024`) into `assets/` and visually inspect each one to note its exact realized motif, color, and weave.
   - **Stage 2:** Generate the 6 wide Hero, Showroom Rolls, Installed Portfolio, and Craftsmanship Detail WebP images (`1536×1024`) using prompts anchored directly to the Stage 1 carpet designs; visually inspect and regenerate any outlier.
3. **Build Static App:**
   - Create `index.html`, `css/style.css`, `js/data.js`, `js/app.js`, and `README.md`.
   - Use clean semantic HTML (`header`, `main`, `section`, `footer`) and responsive layout styling.
4. **Verify Locally:**
   - Serve locally and test on desktop + mobile viewport widths (`375px` and `1280px`).
   - Verify all 14 images load, custom `m²` price math is exact, WhatsApp URL encodes properly, Nota print view looks clean, and Admin edits persist + reset cleanly.
5. **Deploy to GitHub Pages:**
   - `git init` → verify `git status` does **not** include `.vscode/mcp.json` → commit & push to GitHub.
   - In GitHub repository **Settings → Pages → Build and deployment**, set **Source: Deploy from a branch**, **Branch: `main` / `(root)`**.
   - Share the live `https://<username>.github.io/<repo>/` URL with the client via WhatsApp.

### Production Handoff (After Owner Approves Mockup)
| Mockup Component | Production Laravel Equivalent |
| :--- | :--- |
| `js/data.js` (`localStorage`) | PostgreSQL / MySQL migrations & Eloquent models (`Product`, `Order`, `Addon`) |
| `Mode Admin` view | Filament PHP or custom Laravel Admin Panel with authentication |
| `Nota Pesanan` modal | Server-generated transaction ID + `barryvdh/laravel-dompdf` invoice download |
| `Bantu Pilih Karpet & WA` | Simple Laravel/JS rule-based filtering + structured WhatsApp helper (zero recurring AI API costs) |
