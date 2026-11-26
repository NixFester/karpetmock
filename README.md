# Nusantara Karpet — GitHub Pages Interactive Mockup

Prototype interaktif untuk preview toko karpet Indonesia (*Karpet Masjid, Permadani, Carpet Tile Kantor, dan Custom Meteran*) sebelum pengembangan backend Laravel.

## Fitur di Dalam Mockup
- **Katalog Karpet & Pencarian:** Filter per kategori dan pencarian instan.
- **Kalkulator Harga Fix (`m²` & Standar):** Hitung otomatis ukuran standar atau custom panjang × lebar, plus layanan *Obras Keliling*, *Lapisan Antislip*, dan *Jasa Pasang*.
- **Nota Harga Fix & Redirect WhatsApp:** Menghasilkan rincian nota (`INV-KRP-...`), tombol cetak PDF, dan link `wa.me` terisi otomatis.
- **Bantu Pilih Karpet (Zero-API):** Panduan 3 langkah untuk membantu pembeli memilih karpet yang cocok dan mengirim konsultasi terstruktur ke WhatsApp.
- **Mode Admin Pemilik (Demo):** Simulasi back-office sederhana untuk melihat pesanan masuk (tersimpan di `localStorage`) serta mengubah harga dan status stok secara langsung.

## Cara Custom Cepat (1 Menit)
1. Buka `js/data.js` dan ubah `BRAND_CONFIG` (nama toko, nomor WhatsApp format `628...`, alamat showroom, dan jam buka).
2. Jika sudah memiliki foto asli dari toko klien, ganti file di dalam folder `assets/` dengan nama file yang sama tanpa perlu mengubah kode HTML/JS.

## Cara Deploy ke GitHub Pages
1. Pastikan file `.gitignore` aktif dan **jangan pernah commit `.vscode/mcp.json`** (berisi API key lokal). Cek dengan `git status` sebelum push.
2. Push repository ini ke GitHub (branch `main`).
3. Buka repository di GitHub → **Settings → Pages**.
4. Pada **Build and deployment**, pilih **Source: Deploy from a branch**, lalu pilih **Branch: `main`** dan folder **`/ (root)`**, kemudian klik **Save**.
5. Tunggu 1–2 menit hingga link `https://<username>.github.io/<nama-repo>/` aktif dan siap dibagikan ke pemilik toko via WhatsApp.
