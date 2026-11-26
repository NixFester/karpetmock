# Project Scope Clarification Plan

**Source Reference:** `prequiste.jpeg`  
**Purpose:** Lock down technical scope, third-party costs, billing boundaries, and maintenance terms before development starts so there are no surprise features, unpaid ad spend, or unlimited-revision traps.

---

## 1. Quotation Breakdown & Ambiguities

### Item 1: Website e-Commerce Laravel & AI, Redirect to WhatsApp, Billing Output Fixed Price, Admin Panel, 3-Month Free Revisions/Fixes, UI-UX Optimal
- **"& AI" Feature (Clarified):** Refers to **AI-assisted development** and **simple smart UX on the storefront** (such as a guided carpet chooser + structured WhatsApp consultation/order helper)—**not** a custom paid external AI API running on the website. Still confirm explicitly in writing that no external paid AI APIs (Vision/LLM tokens) are included unless quoted separately.
- **Redirect to WhatsApp + Fixed-Price Billing Output:** Clarify whether checkout is purely **manual payment via WhatsApp** (`wa.me/...` pre-filled with product, size/variant, quantity, and fixed calculated total) plus a saved transaction record + fixed-price invoice/nota output (web view/PDF), or if an automated payment gateway (Midtrans/Xendit) is expected.
- **Admin Panel (CMS):** Confirm exact modules needed (e.g., product & pricing/dimension management, banners/content, transaction/invoice log, export/reporting).
- **UI-UX Optimal:** Subjective term. Require design/wireframe approval (sign-off) before coding, with mobile-first priority for WhatsApp checkout.
- **3-Month Free Revisions & Fixes (Scope-Creep Trap):** Separate **bug fixes** (covered for 3 months on agreed features) from **revisions/new features** (cap revision rounds during build, exclude new features/redesigns after launch).

### Item 2: Hosting & Domain
- **Duration & Renewal:** Confirm initial coverage (typically 1 year) and that annual renewal is billed to the client.
- **Server Specs:** Laravel + any AI or image-processing features may not run well on basic shared hosting (confirm VPS vs shared hosting, SSH/queue support, and storage needs).
- **Account Ownership:** Clarify whose account registers and holds the domain and hosting credentials.

### Item 3: SEO Optimal Terindex Google *(quoted as "Trindex")*
- **What It Actually Means:** "Trindex" = **Terindex** (indexed on Google).
- **Where & How It Is Done:**
  - Technical & on-page SEO in Laravel: clean slug URLs, `<title>`, `<meta description>`, Open Graph tags, proper heading hierarchy (`H1`/`H2`), image `alt` tags, `robots.txt`, and `sitemap.xml`.
  - **Google Search Console (GSC):** `https://search.google.com/search-console` — domain verification (DNS TXT record) + sitemap submission + indexing requests. *(Optional: Google Analytics 4 and Google Business Profile).*
- **Cost Breakdown:**
  - **Google Indexing Fee:** **Rp 0 (Free)** — Google never charges to index a site.
  - **Developer Setup Fee:** One-time technical setup charge (typically Rp 300,000 – Rp 1,500,000 in ID market).
- **Critical Boundary:** **Terindex Google ≠ Page 1 / Rank #1 guarantee.** Indexing means Google lists the website pages in its index; competitive keyword ranking requires ongoing monthly SEO content/backlinks, which is a separate service.

### Item 4: Add-on Billing Sponsorship Campaign *(quoted as "Campagne")*
- **What It Likely Means:** Paid ads ("Sponsored" campaigns on Meta/Instagram/Facebook, Google Search, or TikTok)—or less commonly, an internal sponsored/promo banner feature.
- **Where & Typical Cost (Indonesia):**

| Platform | Dashboard | Payment Methods (ID) | Realistic Starter Ad Spend | Typical Dev / Agency Fee |
| :--- | :--- | :--- | :--- | :--- |
| **Meta Ads (IG/FB)** | `adsmanager.facebook.com` | Bank Transfer / VA, GoPay, OVO, DANA, Card | Rp 50,000 – 150,000 / day (~Rp 1.5jt – 4.5jt / month) | Pixel setup: Rp 300k – 1jt one-time<br>Management: Rp 500k – 2jt/mo (or 10–20% spend) |
| **Google Search Ads** | `ads.google.com` | Card or Manual Bank Transfer (Prepaid) | Rp 50,000 – 150,000 / day (~Rp 1.5jt – 4.5jt / month) | Tag setup: Rp 300k – 1jt one-time<br>Management: Rp 500k – 2jt/mo |
| **TikTok Ads** | `ads.tiktok.com` | Prepaid / Card | Similar daily minimum/starter range | Depends on video creative scope |

- **Tax Note:** Meta and Google add **11% PPN (VAT)** in Indonesia on ad billing.
- **Billing Protection Rule:** Never put your personal auto-charge credit card on a client's ad account. Run ads under the **client's own ad account & payment method** (with you invited as advertiser/admin), or collect **100% of prepaid ad budget + 11% PPN upfront** before launching any campaign.

---

## 2. Clarification Checklist (For Meeting / Chat)

### A. "AI" Scope & Catalog Requirements
- [x] **Clarified:** "& AI" means AI-assisted development + simple smart UX (guided carpet chooser / structured WhatsApp helper), **not** an external paid AI API on the live website.
- [ ] Confirm with client that simple smart WhatsApp helper / guided chooser satisfies their expectation (any future external Vision/LLM AI API would be a separate add-on).
- [ ] Confirm core e-commerce catalog requirements (custom carpet sizing/pricing formula, variants, categories).

> **Decision:** _Simple smart UX (guided chooser + structured WhatsApp helper), zero external AI API._

### B. Checkout, WhatsApp Redirect & Fixed-Price Billing
- [ ] Confirm payment flow: WhatsApp manual confirmation only, or automated payment gateway (Midtrans/Xendit)?
- [ ] Define "Billing output to transaction fix price": auto-calculated total based on product/size/qty → saved as a transaction record in DB + downloadable/printable invoice/nota?
- [ ] Confirm what pre-filled details should appear in the `wa.me` redirect message.

> **Decision:** _TBD_

### C. Admin Panel & UI/UX Sign-Off
- [ ] List required admin panel modules (products, fixed-price calculator rules, transactions, banners/CMS pages, admin roles).
- [ ] Agree on a UI/UX mockup/wireframe approval step before frontend/backend build begins.

> **Decision:** _TBD_

### D. Hosting & Domain
- [ ] Confirm domain name availability and hosting duration (1 year initial vs client-paid renewal).
- [ ] Confirm server tier (VPS vs shared hosting) matches Laravel + AI/image-processing requirements.
- [ ] Confirm whose account owns the domain registrar and hosting panel.

> **Decision:** _TBD_

### E. SEO ("SEO Optimal Terindex Google")
- [ ] Confirm scope is limited to **on-page/technical SEO + Google Search Console indexing** (`sitemap.xml`, `robots.txt`, meta tags, GSC verification).
- [ ] Confirm client understands **indexed does not guarantee Page 1 / Rank #1** for competitive keywords, and ongoing monthly SEO is out of scope.
- [ ] Check if Google Analytics 4 (GA4) and Google Business Profile setup are also needed.

> **Decision:** _TBD_

### F. Ads / Sponsorship Campaign ("Add on Billing Sponsorship Campagne")
- [ ] Clarify whether Item 4 means **tracking pixel installation only**, **full paid ads campaign management**, or **ad budget included**.
- [ ] Confirm target platforms (Meta IG/FB Ads, Google Ads, TikTok Ads).
- [ ] Separate **Ad Spend** (plus 11% PPN) from **Setup/Management Fee**.
- [ ] Confirm who provides ad creatives (product photos, mockup visuals, video, ad copy).
- [ ] Confirm billing setup: client's own ad account/payment method (recommended) or 100% prepaid transfer upfront.

> **Decision:** _TBD_

### G. 3-Month Free Revisions & Warranty
- [ ] Define **bug fixes** (errors/broken functionality on agreed features) = free for 3 months post-launch.
- [ ] Cap **UI/content revisions** during development (e.g., max 2–3 revision rounds per milestone).
- [ ] Explicitly state that **new features, new pages, or major redesigns** after sign-off are billed as an add-on.

> **Decision:** _TBD_

---

## 3. Ready-to-Send Message Template (Bahasa Indonesia)

```text
Halo Pak/Bu, terima kasih untuk detail penawarannya. Sebelum kami mulai pengerjaan agar semuanya clear dan tidak ada miskomunikasi di tengah jalan, izin konfirmasi beberapa poin berikut ya:

1. Alur Konsultasi & Bantu Pilih Karpet ("Smart / AI Helper"):
   Untuk fitur pintar di website, kami siapkan fitur "Bantu Pilih Karpet" + pesan WhatsApp otomatis yang rapi sesuai kebutuhan ukuran & ruangan pembeli (tanpa perlu biaya langganan AI tambahan per bulan). Apakah alur seperti di mockup sudah sesuai?

2. Alur Checkout & Billing Fixed Price:
   Untuk alur transaksi, apakah pembayarannya full manual via redirect WhatsApp (dengan output nota/invoice harga fix + tercatat di histori transaksi admin panel), atau perlu integrasi payment gateway otomatis seperti Midtrans/Xendit?

3. Hosting & Domain:
   Mohon konfirmasi masa aktif awal (umumnya 1 tahun) dan kepemilikan akun domain/hosting nantinya atas nama klien atau agensi. Jika memakai fitur pemrosesan gambar/AI, disarankan pakai VPS agar stabil.

4. SEO Optimal Terindex Google:
   Ruang lingkupnya adalah setup on-page & technical SEO (meta tags, clean URL, sitemap.xml, robots.txt) serta verifikasi & submit ke Google Search Console agar website terindeks Google. Perlu dicatat bahwa "terindeks Google" berarti halaman muncul di index Google, bukan garansi ranking #1/halaman 1 untuk keyword kompetitif (untuk itu perlu optimasi SEO bulanan terpisah).

5. Add-on Billing Sponsorship Campaign:
   Apakah item ini maksudnya jasa pasang Pixel/Tracking saja (Meta Pixel / Google Tag), atau termasuk jasa kelola iklan (Meta Ads / Google Ads)? Mohon dipastikan juga apakah nominalnya sudah termasuk saldo iklan (ad spend + PPN 11%) atau jasa setup saja, serta siapa yang menyiapkan materi iklan (foto/video/copy). Untuk pembayaran saldo iklan, nantinya menggunakan akun & metode bayar klien langsung (atau sistem prepaid/top-up di muka).

6. Garansi Revisi & Perbaikan 3 Bulan:
   Garansi 3 bulan setelah launch mencakup perbaikan bug/error pada fitur yang sudah disepakati dan penyesuaian minor. Penambahan fitur baru atau perubahan desain besar di luar scope awal akan dihitung sebagai add-on terpisah.

Jika poin-poin di atas sudah sesuai, mohon konfirmasinya agar bisa kami lanjutkan ke tahap berikutnya. Terima kasih!
```
