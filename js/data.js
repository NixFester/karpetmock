// ============================================================================
// Nusantara Karpet — Konfigurasi Brand, Katalog, Add-on & Data Demo
// Ubah BRAND_CONFIG di bawah ini untuk menyesuaikan nama toko & nomor WA klien.
// ============================================================================

export const BRAND_CONFIG = {
  name: "Nusantara Karpet",
  tagline: "Galeri Karpet Masjid, Permadani, Kantor & Custom Meteran",
  whatsapp: "6281234567890", // Format internasional tanpa '+' (contoh: 62812...)
  whatsappDisplay: "0812-3456-7890",
  city: "Jabodetabek & Kirim Seluruh Indonesia",
  showroomAddress: "Jl. Raya Kemang Interior No. 88, Jakarta Selatan (Contoh Alamat)",
  showroomHours: "Senin – Sabtu, 08.30 – 17.30 WIB",
};

export const CATEGORIES = [
  { id: "all", label: "Semua Koleksi" },
  { id: "masjid", label: "Karpet Masjid" },
  { id: "ruang-tamu", label: "Permadani & Rumah" },
  { id: "kantor", label: "Kantor / Tile" },
  { id: "custom", label: "Klasik & Meteran" },
];

export const DEFAULT_PRODUCTS = [
  {
    id: "masjid-emerald",
    name: "Karpet Masjid Turki Al-Madinah (Hijau)",
    category: "masjid",
    categoryLabel: "Karpet Masjid",
    badge: "Terlaris Masjid",
    image: "./assets/prod-masjid-emerald.webp",
    pricePerSqm: 425000,
    thickness: "Tebal 15 mm",
    material: "Polypropylene Heatset Turki",
    origin: "Impor Turki • Anti Kempes",
    stockStatus: "Tersedia",
    description:
      "Karpet masjid empuk bernuansa hijau zamrud dengan garis saf geometris emas yang jelas. Nyaman untuk sujud lama, padat, dan tidak mudah rontok.",
    standardSizes: [
      { label: "Roll 1,2 × 6 m (7,2 m²)", widthM: 1.2, lengthM: 6 },
      { label: "Roll 1,2 × 12 m (14,4 m²)", widthM: 1.2, lengthM: 12 },
      { label: "2 Roll (28,8 m²)", widthM: 2.4, lengthM: 12 },
    ],
    advisorTags: {
      rooms: ["masjid"],
      sizes: ["sedang", "besar"],
      budgets: ["nyaman", "premium"],
    },
  },
  {
    id: "masjid-maroon",
    name: "Karpet Masjid Turki Al-Haram (Marun)",
    category: "masjid",
    categoryLabel: "Karpet Masjid",
    badge: "Motif Mihrab",
    image: "./assets/prod-masjid-maroon.webp",
    pricePerSqm: 445000,
    thickness: "Tebal 15 mm",
    material: "Polypropylene Heatset Turki",
    origin: "Impor Turki • Garis Saf Jelas",
    stockStatus: "Tersedia",
    description:
      "Karpet masjid warna merah marun elegan dengan motif lengkung mihrab dan border bintang krem-emas. Cocok untuk masjid raya dan musholla kantor.",
    standardSizes: [
      { label: "Roll 1,2 × 6 m (7,2 m²)", widthM: 1.2, lengthM: 6 },
      { label: "Roll 1,2 × 12 m (14,4 m²)", widthM: 1.2, lengthM: 12 },
      { label: "2 Roll (28,8 m²)", widthM: 2.4, lengthM: 12 },
    ],
    advisorTags: {
      rooms: ["masjid"],
      sizes: ["sedang", "besar"],
      budgets: ["nyaman", "premium"],
    },
  },
  {
    id: "permadani-moderno",
    name: "Permadani Moderno Geometris Abu-Emas",
    category: "ruang-tamu",
    categoryLabel: "Permadani & Rumah",
    badge: "Favorit Ruang Tamu",
    image: "./assets/prod-ruang-tamu-minimalis.webp",
    pricePerSqm: 265000,
    thickness: "Tebal 10 mm",
    material: "Tenun Heatset Anti-Debu",
    origin: "Obras Keliling Rapi",
    stockStatus: "Tersedia",
    description:
      "Permadani modern motif geometris abu-abu, krem gading, dan aksen garis emas halus. Ringan dibersihkan dengan vacuum dan pas di lantai granit.",
    standardSizes: [
      { label: "160 × 210 cm (3,36 m²)", widthM: 1.6, lengthM: 2.1 },
      { label: "200 × 290 cm (5,8 m²)", widthM: 2.0, lengthM: 2.9 },
      { label: "230 × 310 cm (7,13 m²)", widthM: 2.3, lengthM: 3.1 },
    ],
    advisorTags: {
      rooms: ["rumah"],
      sizes: ["kecil", "sedang"],
      budgets: ["ekonomis", "nyaman"],
    },
  },
  {
    id: "karpet-bulu-mocca",
    name: "Karpet Bulu Lembut Mocca Premium",
    category: "ruang-tamu",
    categoryLabel: "Permadani & Rumah",
    badge: "Empuk Ruang Keluarga",
    image: "./assets/prod-ruang-tamu-bulu.webp",
    pricePerSqm: 225000,
    thickness: "Tebal 25 mm",
    material: "Soft Plush Bulu Halus",
    origin: "Jahitan Pinggir Tebal",
    stockStatus: "Tersedia",
    description:
      "Karpet bulu lembut warna mocca hangat dengan pinggiran jahit pita cokelat tua. Sangat empuk untuk ruang keluarga, kamar tidur, dan area santai anak.",
    standardSizes: [
      { label: "150 × 200 cm (3 m²)", widthM: 1.5, lengthM: 2.0 },
      { label: "200 × 300 cm (6 m²)", widthM: 2.0, lengthM: 3.0 },
    ],
    advisorTags: {
      rooms: ["rumah"],
      sizes: ["kecil", "sedang"],
      budgets: ["ekonomis", "nyaman"],
    },
  },
  {
    id: "tile-charcoal",
    name: "Carpet Tile Kantor Charcoal 50×50",
    category: "kantor",
    categoryLabel: "Kantor / Tile",
    badge: "Modular 50×50 cm",
    image: "./assets/prod-kantor-charcoal.webp",
    pricePerSqm: 210000,
    thickness: "Tebal 6 mm",
    material: "Loop Pile • PVC Backing",
    origin: "Tahan Roda Kursi Kantor",
    stockStatus: "Tersedia",
    description:
      "Karpet tile kantor warna arang & abu-abu motif garis rapi ukuran 50×50 cm per lembar. Praktis diganti satuan jika terkena noda kopi.",
    standardSizes: [
      { label: "1 Dus / 20 Lembar (5 m²)", widthM: 2.0, lengthM: 2.5 },
      { label: "4 Dus / 80 Lembar (20 m²)", widthM: 4.0, lengthM: 5.0 },
      { label: "10 Dus / 200 Lembar (50 m²)", widthM: 5.0, lengthM: 10.0 },
    ],
    advisorTags: {
      rooms: ["kantor"],
      sizes: ["sedang", "besar"],
      budgets: ["ekonomis", "nyaman"],
    },
  },
  {
    id: "tile-navy",
    name: "Carpet Tile Executive Navy 50×50",
    category: "kantor",
    categoryLabel: "Kantor / Tile",
    badge: "Heavy Duty",
    image: "./assets/prod-kantor-navy.webp",
    pricePerSqm: 235000,
    thickness: "Tebal 6,5 mm",
    material: "Nylon Loop Pile Komersial",
    origin: "Peredam Suara Ruang Rapat",
    stockStatus: "Tersedia",
    description:
      "Kombinasi biru navy gelap dan abu sejuk untuk ruang rapat, direksi, dan coworking. Meredam gema langkah kaki dan tahan lalu lintas tinggi.",
    standardSizes: [
      { label: "1 Dus / 20 Lembar (5 m²)", widthM: 2.0, lengthM: 2.5 },
      { label: "4 Dus / 80 Lembar (20 m²)", widthM: 4.0, lengthM: 5.0 },
      { label: "10 Dus / 200 Lembar (50 m²)", widthM: 5.0, lengthM: 10.0 },
    ],
    advisorTags: {
      rooms: ["kantor"],
      sizes: ["sedang", "besar"],
      budgets: ["nyaman", "premium"],
    },
  },
  {
    id: "permadani-persia",
    name: "Permadani Klasik Persia Marun-Emas",
    category: "custom",
    categoryLabel: "Klasik & Meteran",
    badge: "Klasik & Rumbai",
    image: "./assets/prod-custom-persia.webp",
    pricePerSqm: 315000,
    thickness: "Tebal 12 mm",
    material: "Tenun Rapat Motif Medali",
    origin: "Rumbai Katun Rapi",
    stockStatus: "Tersedia",
    description:
      "Permadani klasik khas rumah Indonesia dengan medali tengah krem gading, dasar marun, dan border floral biru dongker. Memberi kesan mewah seketika.",
    standardSizes: [
      { label: "160 × 230 cm (3,68 m²)", widthM: 1.6, lengthM: 2.3 },
      { label: "200 × 300 cm (6 m²)", widthM: 2.0, lengthM: 3.0 },
      { label: "240 × 340 cm (8,16 m²)", widthM: 2.4, lengthM: 3.4 },
    ],
    advisorTags: {
      rooms: ["rumah", "custom"],
      sizes: ["kecil", "sedang"],
      budgets: ["nyaman", "premium"],
    },
  },
  {
    id: "roll-ballroom",
    name: "Karpet Roll Meteran Ballroom & Aula",
    category: "custom",
    categoryLabel: "Klasik & Meteran",
    badge: "Potong Custom Meteran",
    image: "./assets/prod-custom-hotel.webp",
    pricePerSqm: 285000,
    thickness: "Tebal 11 mm",
    material: "Cut-Pile Komersial Padat",
    origin: "Lebar Roll hingga 4 Meter",
    stockStatus: "Pre-Order",
    description:
      "Karpet roll lebar khusus aula, ballroom hotel, koridor, dan panggung acara. Motif diamond cokelat-burgundy & emas, bisa dipotong sesuai denah ruangan.",
    standardSizes: [
      { label: "Roll 2 × 5 m (10 m²)", widthM: 2.0, lengthM: 5.0 },
      { label: "Roll 4 × 5 m (20 m²)", widthM: 4.0, lengthM: 5.0 },
      { label: "Roll 4 × 10 m (40 m²)", widthM: 4.0, lengthM: 10.0 },
    ],
    advisorTags: {
      rooms: ["custom", "kantor"],
      sizes: ["sedang", "besar"],
      budgets: ["premium"],
    },
  },
];

export const ADDONS = [
  {
    id: "obras",
    name: "Obras Keliling Rapi (Finishing Pinggir)",
    pricingType: "perimeter",
    rate: 25000,
    rateLabel: "Rp 25.000 / meter keliling",
  },
  {
    id: "antislip",
    name: "Lapisan Antislip Bawah (Tidak Licin di Granit)",
    pricingType: "area",
    rate: 40000,
    rateLabel: "Rp 40.000 / m²",
  },
  {
    id: "pasang",
    name: "Jasa Ukur & Pemasangan di Lokasi",
    pricingType: "area",
    rate: 35000,
    rateLabel: "Rp 35.000 / m²",
  },
];

export const PORTFOLIO_ITEMS = [
  {
    title: "Masjid Al-Ikhlas, Bekasi",
    category: "Karpet Masjid Turki Al-Madinah",
    image: "./assets/showcase-masjid.webp",
    summary:
      "Pemasangan 144 m² karpet masjid hijau zamrud lengkap dengan sambungan saf lurus dan pemotongan pilar presisi.",
  },
  {
    title: "Rumah Keluarga, Bintaro",
    category: "Permadani Moderno Abu-Emas",
    image: "./assets/showcase-ruang-tamu.webp",
    summary:
      "Penataan ruang tamu lantai granit 60×60 dengan permadani ukuran 200×290 cm plus lapisan antislip.",
  },
  {
    title: "Ruang Rapat Kantor, Jakarta Selatan",
    category: "Carpet Tile Navy & Charcoal 50×50",
    image: "./assets/showcase-kantor.webp",
    summary:
      "Pemasangan 85 m² carpet tile pola papan catur dalam 1 hari kerja agar ruang rapat kedap suara dan rapi.",
  },
];

export const DEFAULT_ORDERS = [
  {
    id: "INV-KRP-20261125-01",
    createdAt: "25 Nov 2026, 10:15 WIB",
    customerName: "H. Ahmad Fauzi (DKM Al-Hidayah)",
    customerCity: "Depok, Jawa Barat",
    productId: "masjid-emerald",
    productName: "Karpet Masjid Turki Al-Madinah (Hijau)",
    dimensionText: "Roll 1,2 × 12 m (14,4 m²)",
    areaSqm: 14.4,
    qty: 3,
    addonsText: ["Obras Keliling Rapi", "Jasa Ukur & Pemasangan di Lokasi"],
    baseSubtotal: 18360000,
    addonsSubtotal: 3492000,
    totalFixed: 21852000,
    status: "Dikonfirmasi WA",
  },
  {
    id: "INV-KRP-20261125-02",
    createdAt: "25 Nov 2026, 14:40 WIB",
    customerName: "Ibu Rina Kartika",
    customerCity: "Tangerang Selatan",
    productId: "permadani-moderno",
    productName: "Permadani Moderno Geometris Abu-Emas",
    dimensionText: "200 × 290 cm (5,8 m²)",
    areaSqm: 5.8,
    qty: 1,
    addonsText: ["Lapisan Antislip Bawah"],
    baseSubtotal: 1537000,
    addonsSubtotal: 232000,
    totalFixed: 1769000,
    status: "Selesai",
  },
  {
    id: "INV-KRP-20261126-03",
    createdAt: "26 Nov 2026, 09:20 WIB",
    customerName: "PT Sinar Karya Mandiri",
    customerCity: "Kuningan, Jakarta Selatan",
    productId: "tile-navy",
    productName: "Carpet Tile Executive Navy 50×50",
    dimensionText: "4 Dus / 80 Lembar (20 m²)",
    areaSqm: 20,
    qty: 2,
    addonsText: ["Jasa Ukur & Pemasangan di Lokasi"],
    baseSubtotal: 9400000,
    addonsSubtotal: 1400000,
    totalFixed: 10800000,
    status: "Baru",
  },
];
