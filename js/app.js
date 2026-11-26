import {
  BRAND_CONFIG,
  CATEGORIES,
  DEFAULT_PRODUCTS,
  ADDONS,
  PORTFOLIO_ITEMS,
  DEFAULT_ORDERS,
} from "./data.js";

const STORAGE_PRODUCTS_KEY = "nk_products_v1";
const STORAGE_ORDERS_KEY = "nk_orders_v1";

const state = {
  mode: "storefront",
  adminTab: "orders",
  activeCategory: "all",
  searchQuery: "",
  advisor: {
    room: "masjid",
    size: "sedang",
    budget: "nyaman",
  },
  products: loadFromStorage(STORAGE_PRODUCTS_KEY, DEFAULT_PRODUCTS),
  orders: loadFromStorage(STORAGE_ORDERS_KEY, DEFAULT_ORDERS),
  calc: {
    productId: null,
    sizeMode: "standard",
    standardIndex: 0,
    customWidth: 2.0,
    customLength: 3.0,
    qty: 1,
    selectedAddons: new Set(["obras"]),
  },
};

function loadFromStorage(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return structuredClone(fallback);
    const parsed = JSON.parse(raw);
    return Array.isArray(parsed) && parsed.length > 0 ? parsed : structuredClone(fallback);
  } catch {
    return structuredClone(fallback);
  }
}

function saveToStorage(key, value) {
  try {
    localStorage.setItem(key, JSON.stringify(value));
  } catch {
    // Ignore storage quota errors in restricted browsing modes
  }
}

function formatRupiah(amount) {
  return "Rp " + Math.round(Number(amount) || 0).toLocaleString("id-ID");
}

function formatArea(sqm) {
  return sqm.toFixed(2).replace(".", ",");
}

function escapeHtml(value) {
  return String(value ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function buildWaUrl(text) {
  return `https://wa.me/${BRAND_CONFIG.whatsapp}?text=${encodeURIComponent(text)}`;
}

let toastTimer = null;
function showToast(message) {
  const el = document.getElementById("toast");
  el.textContent = message;
  el.classList.remove("hidden");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.add("hidden"), 2800);
}

// ============================================================================
// STOREFRONT RENDERING
// ============================================================================
function setText(id, value) {
  const el = document.getElementById(id);
  if (el) el.textContent = value;
}

function setHref(id, value) {
  const el = document.getElementById(id);
  if (el) el.href = value;
}

function renderBrandInfo() {
  setText("header-brand-name", BRAND_CONFIG.name);
  setText("header-brand-city", BRAND_CONFIG.city);
  setText("footer-brand-name", BRAND_CONFIG.name);
  setText("footer-tagline", BRAND_CONFIG.tagline);
  setText("nota-brand-name", BRAND_CONFIG.name);
  setText("nota-brand-city", BRAND_CONFIG.city);
  setText("showroom-address-text", `Alamat Showroom: ${BRAND_CONFIG.showroomAddress}`);
  setText("showroom-hours-text", `Jam Buka: ${BRAND_CONFIG.showroomHours}`);

  const generalWa = buildWaUrl(
    `Halo Admin ${BRAND_CONFIG.name}, saya ingin tanya stok karpet & konsultasi ukuran ruangan.`
  );
  setHref("showroom-wa-btn", generalWa);
  setHref("footer-wa-btn", generalWa);
}

function renderCategories() {
  const container = document.getElementById("category-pills");
  container.innerHTML = CATEGORIES.map(
    (cat) => `
      <button
        type="button"
        class="pill-btn ${state.activeCategory === cat.id ? "active" : ""}"
        data-category="${escapeHtml(cat.id)}"
        role="tab"
        aria-selected="${state.activeCategory === cat.id}"
      >
        ${escapeHtml(cat.label)}
      </button>
    `
  ).join("");
}

function renderProducts() {
  const grid = document.getElementById("product-grid");
  const query = state.searchQuery.trim().toLowerCase();

  const filtered = state.products.filter((item) => {
    const matchCategory =
      state.activeCategory === "all" || item.category === state.activeCategory;
    const searchable =
      `${item.name} ${item.categoryLabel} ${item.material} ${item.description}`.toLowerCase();
    const matchSearch = !query || searchable.includes(query);
    return matchCategory && matchSearch;
  });

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div class="empty-state">
        <strong>Karpet tidak ditemukan.</strong>
        <p>Coba kata kunci lain atau pilih kategori "Semua Koleksi".</p>
      </div>
    `;
    return;
  }

  grid.innerHTML = filtered
    .map((p) => {
      const stockClass =
        p.stockStatus === "Pre-Order"
          ? "is-preorder"
          : p.stockStatus === "Habis"
          ? "is-empty"
          : "";

      return `
        <article class="product-card">
          <div class="product-media">
            <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" loading="lazy" />
            <span class="badge">${escapeHtml(p.badge)}</span>
            <span class="stock-pill ${stockClass}">${escapeHtml(p.stockStatus)}</span>
          </div>
          <div class="product-body">
            <span class="product-cat">${escapeHtml(p.categoryLabel)}</span>
            <h3 class="product-title">${escapeHtml(p.name)}</h3>
            <p class="product-specs">${escapeHtml(p.thickness)} • ${escapeHtml(p.material)}</p>
            <div class="product-footer">
              <div class="price-line">
                <strong>${formatRupiah(p.pricePerSqm)}</strong>
                <span>/ m²</span>
              </div>
              <button
                type="button"
                class="btn btn-primary btn-sm btn-block open-calc-btn"
                data-product-id="${escapeHtml(p.id)}"
                ${p.stockStatus === "Habis" ? "disabled" : ""}
              >
                ${p.stockStatus === "Habis" ? "Stok Sedang Habis" : "Hitung Harga & Pesan"}
              </button>
            </div>
          </div>
        </article>
      `;
    })
    .join("");
}

function renderPortfolio() {
  const grid = document.getElementById("portfolio-grid");
  grid.innerHTML = PORTFOLIO_ITEMS.map(
    (item) => `
      <article class="portfolio-card">
        <img src="${escapeHtml(item.image)}" alt="${escapeHtml(item.title)}" loading="lazy" />
        <div class="portfolio-body">
          <span class="badge">${escapeHtml(item.category)}</span>
          <h3>${escapeHtml(item.title)}</h3>
          <p>${escapeHtml(item.summary)}</p>
        </div>
      </article>
    `
  ).join("");
}

// ============================================================================
// BANTU PILIH KARPET (ZERO-API GUIDED CHOOSER)
// ============================================================================
const ROOM_LABELS = {
  masjid: "Masjid / Musholla",
  rumah: "Ruang Tamu / Keluarga",
  kantor: "Kantor / Ruang Rapat",
  custom: "Aula / Hotel / Acara",
};

const SIZE_LABELS = {
  kecil: "Kecil (< 6 m²)",
  sedang: "Sedang (6 – 20 m²)",
  besar: "Luas (> 20 m²)",
};

const BUDGET_LABELS = {
  ekonomis: "Harga Ekonomis",
  nyaman: "Nyaman & Tebal",
  premium: "Kualitas Premium",
};

function renderAdvisor() {
  const { room, size, budget } = state.advisor;
  const available = state.products.filter((p) => p.stockStatus !== "Habis");

  const scored = available
    .map((p) => {
      let score = 0;
      if (p.advisorTags?.rooms?.includes(room)) score += 5;
      if (p.advisorTags?.sizes?.includes(size)) score += 2;
      if (p.advisorTags?.budgets?.includes(budget)) score += 2;
      return { product: p, score };
    })
    .sort((a, b) => b.score - a.score)
    .slice(0, 2)
    .map((x) => x.product);

  document.getElementById("advisor-summary-text").textContent =
    `${ROOM_LABELS[room]} • Luas ${SIZE_LABELS[size]} • ${BUDGET_LABELS[budget]}`;

  const recNames = scored.map((p) => p.name).join(" / ");
  const waConsultText = [
    `Halo Admin ${BRAND_CONFIG.name}, saya butuh rekomendasi karpet:`,
    `- Kebutuhan ruangan: ${ROOM_LABELS[room]}`,
    `- Perkiraan luas: ${SIZE_LABELS[size]}`,
    `- Prioritas pilihan: ${BUDGET_LABELS[budget]}`,
    `- Produk yang dilihat di katalog: ${recNames}`,
    `Mohon info ketersediaan stok & jadwal kirimnya. Terima kasih.`,
  ].join("\n");

  document.getElementById("advisor-wa-btn").href = buildWaUrl(waConsultText);

  document.getElementById("advisor-cards").innerHTML = scored
    .map(
      (p) => `
      <div class="advisor-card">
        <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" loading="lazy" />
        <div class="advisor-card-info">
          <h4>${escapeHtml(p.name)}</h4>
          <p>${escapeHtml(p.thickness)} • ${formatRupiah(p.pricePerSqm)} / m²</p>
          <button
            type="button"
            class="btn btn-outline btn-sm open-calc-btn"
            data-product-id="${escapeHtml(p.id)}"
          >
            Hitung Harga Fix
          </button>
        </div>
      </div>
    `
    )
    .join("");
}

// ============================================================================
// KALKULATOR HARGA FIX & NOTA PESANAN
// ============================================================================
function getActiveProduct() {
  return state.products.find((p) => p.id === state.calc.productId);
}

function calculateQuote() {
  const product = getActiveProduct();
  if (!product) return null;

  let widthM = 1;
  let lengthM = 1;
  let sizeLabel = "";

  if (state.calc.sizeMode === "standard") {
    const preset = product.standardSizes[state.calc.standardIndex] || product.standardSizes[0];
    widthM = preset.widthM;
    lengthM = preset.lengthM;
    sizeLabel = preset.label;
  } else {
    widthM = Math.max(0.5, Number(state.calc.customWidth) || 1);
    lengthM = Math.max(0.5, Number(state.calc.customLength) || 1);
    sizeLabel = `Custom ${widthM.toFixed(1).replace(".", ",")} × ${lengthM
      .toFixed(1)
      .replace(".", ",")} m (${formatArea(widthM * lengthM)} m²)`;
  }

  const areaPerUnit = Number((widthM * lengthM).toFixed(2));
  const perimeterPerUnit = Number((2 * (widthM + lengthM)).toFixed(2));
  const qty = Math.max(1, parseInt(state.calc.qty, 10) || 1);

  const baseSubtotal = Math.round(areaPerUnit * product.pricePerSqm * qty);

  let addonsSubtotal = 0;
  const addonsList = [];

  ADDONS.forEach((addon) => {
    if (state.calc.selectedAddons.has(addon.id)) {
      const cost =
        addon.pricingType === "perimeter"
          ? Math.round(perimeterPerUnit * addon.rate * qty)
          : Math.round(areaPerUnit * addon.rate * qty);
      addonsSubtotal += cost;
      addonsList.push(`${addon.name} (${formatRupiah(cost)})`);
    }
  });

  const totalFixed = baseSubtotal + addonsSubtotal;

  return {
    product,
    widthM,
    lengthM,
    areaPerUnit,
    totalAreaSqm: Number((areaPerUnit * qty).toFixed(2)),
    qty,
    sizeLabel,
    baseSubtotal,
    addonsSubtotal,
    addonsList,
    totalFixed,
  };
}

function openCalculatorModal(productId) {
  const product = state.products.find((p) => p.id === productId);
  if (!product) return;

  state.calc.productId = productId;
  state.calc.sizeMode = "standard";
  state.calc.standardIndex = 0;
  state.calc.customWidth = product.standardSizes[0]?.widthM || 2.0;
  state.calc.customLength = product.standardSizes[0]?.lengthM || 3.0;
  state.calc.qty = 1;
  state.calc.selectedAddons = new Set(["obras"]);

  document.getElementById("calc-product-img").src = product.image;
  document.getElementById("calc-product-img").alt = product.name;
  document.getElementById("calc-product-badge").textContent = product.badge;
  document.getElementById("calc-product-name").textContent = product.name;
  document.getElementById("calc-product-desc").textContent = product.description;
  document.getElementById("calc-spec-thickness").textContent = product.thickness;
  document.getElementById("calc-spec-material").textContent = product.material;
  document.getElementById("calc-spec-origin").textContent = product.origin;
  document.getElementById("calc-spec-price").textContent = `${formatRupiah(
    product.pricePerSqm
  )} / m²`;

  document.getElementById("custom-width").value = state.calc.customWidth;
  document.getElementById("custom-length").value = state.calc.customLength;
  document.getElementById("calc-qty").value = 1;

  syncSizeModeUi();
  renderStandardSizePills(product);
  renderAddonCheckboxes();
  updateCalculatorSummary();

  document.getElementById("calculator-modal").classList.remove("hidden");
  document.body.style.overflow = "hidden";
}

function syncSizeModeUi() {
  const isStd = state.calc.sizeMode === "standard";
  document.getElementById("mode-standard-btn").classList.toggle("active", isStd);
  document.getElementById("mode-custom-btn").classList.toggle("active", !isStd);
  document.getElementById("standard-size-group").classList.toggle("hidden", !isStd);
  document.getElementById("custom-size-group").classList.toggle("hidden", isStd);
}

function renderStandardSizePills(product) {
  const wrap = document.getElementById("standard-size-pills");
  wrap.innerHTML = product.standardSizes
    .map(
      (s, idx) => `
      <button
        type="button"
        class="size-pill ${state.calc.standardIndex === idx ? "active" : ""}"
        data-size-index="${idx}"
      >
        ${escapeHtml(s.label)}
      </button>
    `
    )
    .join("");
}

function renderAddonCheckboxes() {
  const wrap = document.getElementById("calc-addons-list");
  wrap.innerHTML = ADDONS.map(
    (addon) => `
      <label class="addon-item">
        <input
          type="checkbox"
          data-addon-id="${escapeHtml(addon.id)}"
          ${state.calc.selectedAddons.has(addon.id) ? "checked" : ""}
        />
        <div>
          <strong>${escapeHtml(addon.name)}</strong>
          <small>${escapeHtml(addon.rateLabel)}</small>
        </div>
      </label>
    `
  ).join("");
}

function updateCalculatorSummary() {
  const quote = calculateQuote();
  if (!quote) return;

  document.getElementById("custom-area-readout").textContent =
    `Luas terhitung: ${formatArea(quote.areaPerUnit)} m² per unit`;
  document.getElementById("summary-area-label").textContent =
    `${formatArea(quote.totalAreaSqm)} m² × ${quote.qty}`;
  document.getElementById("summary-base-price").textContent = formatRupiah(quote.baseSubtotal);
  document.getElementById("summary-addons-price").textContent = formatRupiah(
    quote.addonsSubtotal
  );
  document.getElementById("summary-total-price").textContent = formatRupiah(quote.totalFixed);
}

function closeCalculatorModal() {
  document.getElementById("calculator-modal").classList.add("hidden");
  if (document.getElementById("nota-modal").classList.contains("hidden")) {
    document.body.style.overflow = "";
  }
}

function createOrderFromCalculator(event) {
  event.preventDefault();
  const quote = calculateQuote();
  if (!quote) return;

  const buyerName = document.getElementById("buyer-name").value.trim() || "Pembeli Langsung";
  const buyerCity = document.getElementById("buyer-city").value.trim() || "Indonesia";

  const now = new Date();
  const datePart = [
    now.getFullYear(),
    String(now.getMonth() + 1).padStart(2, "0"),
    String(now.getDate()).padStart(2, "0"),
  ].join("");
  const seq = String(state.orders.length + 1).padStart(2, "0");
  const orderId = `INV-KRP-${datePart}-${seq}`;

  const timestamp = now.toLocaleString("id-ID", {
    day: "2-digit",
    month: "short",
    year: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  }) + " WIB";

  const newOrder = {
    id: orderId,
    createdAt: timestamp,
    customerName: buyerName,
    customerCity: buyerCity,
    productId: quote.product.id,
    productName: quote.product.name,
    dimensionText: quote.sizeLabel,
    areaSqm: quote.totalAreaSqm,
    qty: quote.qty,
    addonsText: quote.addonsList,
    baseSubtotal: quote.baseSubtotal,
    addonsSubtotal: quote.addonsSubtotal,
    totalFixed: quote.totalFixed,
    status: "Baru",
  };

  state.orders.unshift(newOrder);
  saveToStorage(STORAGE_ORDERS_KEY, state.orders);

  closeCalculatorModal();
  openNotaModal(newOrder, true);
  if (state.mode === "admin") {
    renderAdminDashboard();
  }
}

function openNotaModal(order, isNewlyCreated = false) {
  document.getElementById("nota-order-id").textContent = order.id;
  document.getElementById("nota-timestamp").textContent = order.createdAt;
  document.getElementById("nota-customer-name").textContent = order.customerName;
  document.getElementById("nota-customer-city").textContent = order.customerCity;
  document.getElementById("nota-product-name").textContent = order.productName;
  document.getElementById("nota-dimensions").textContent =
    `${order.dimensionText} • Jumlah: ${order.qty} unit (Total ${formatArea(order.areaSqm)} m²)`;
  document.getElementById("nota-base-amount").textContent = formatRupiah(order.baseSubtotal);

  const addonsRow = document.getElementById("nota-addons-row");
  if (order.addonsText && order.addonsText.length > 0) {
    addonsRow.classList.remove("hidden");
    document.getElementById("nota-addons-text").textContent = order.addonsText.join(", ");
    document.getElementById("nota-addons-amount").textContent = formatRupiah(
      order.addonsSubtotal
    );
  } else {
    addonsRow.classList.add("hidden");
  }

  document.getElementById("nota-total-amount").textContent = formatRupiah(order.totalFixed);
  document.getElementById("nota-saved-notice").classList.toggle("hidden", !isNewlyCreated);

  const waLines = [
    `Halo Admin ${BRAND_CONFIG.name}, saya ingin konfirmasi pesanan karpet berikut:`,
    ``,
    `No. Nota: ${order.id}`,
    `Pemesan: ${order.customerName} (${order.customerCity})`,
    `Produk: ${order.productName}`,
    `Ukuran: ${order.dimensionText}`,
    `Jumlah: ${order.qty} unit (Total ${formatArea(order.areaSqm)} m²)`,
    `Tambahan: ${
      order.addonsText && order.addonsText.length > 0 ? order.addonsText.join(", ") : "Tidak ada"
    }`,
    `Total Harga Fix: ${formatRupiah(order.totalFixed)}`,
    ``,
    `Mohon informasi ketersediaan stok & jadwal kirimnya. Terima kasih.`,
  ].join("\n");

  document.getElementById("nota-wa-link").href = buildWaUrl(waLines);
  document.getElementById("nota-modal").classList.remove("hidden");
  document.body.style.overflow = "hidden";
}

function closeNotaModal() {
  document.getElementById("nota-modal").classList.add("hidden");
  document.body.style.overflow = "";
}

// ============================================================================
// MODE ADMIN PEMILIK (2 TAB OPERASIONAL)
// ============================================================================
function switchMode(nextMode) {
  state.mode = nextMode;
  const isAdmin = nextMode === "admin";

  document.getElementById("storefront-view").classList.toggle("hidden", isAdmin);
  document.getElementById("storefront-nav").classList.toggle("hidden", isAdmin);
  document.getElementById("admin-view").classList.toggle("hidden", !isAdmin);

  const toggleBtn = document.getElementById("toggle-mode-btn");
  toggleBtn.classList.toggle("is-active", isAdmin);
  toggleBtn.textContent = isAdmin ? "Lihat Toko Pembeli" : "Mode Admin (Demo)";

  if (isAdmin) {
    renderAdminDashboard();
  }
  window.scrollTo({ top: 0, behavior: "smooth" });
}

function renderAdminDashboard() {
  const totalOrders = state.orders.length;
  const waitingOrders = state.orders.filter((o) => o.status === "Baru").length;
  const doneOrders = state.orders.filter((o) => o.status === "Selesai").length;
  const activeProducts = state.products.filter((p) => p.stockStatus !== "Habis").length;

  document.getElementById("admin-stats").innerHTML = `
    <div class="stat-card"><span>Total Pesanan Masuk</span><strong>${totalOrders}</strong></div>
    <div class="stat-card"><span>Perlu Konfirmasi WA</span><strong>${waitingOrders}</strong></div>
    <div class="stat-card"><span>Pesanan Selesai</span><strong>${doneOrders}</strong></div>
    <div class="stat-card"><span>Produk Aktif di Toko</span><strong>${activeProducts}</strong></div>
  `;

  renderAdminOrders();
  renderAdminProducts();
}

function renderAdminOrders() {
  const wrap = document.getElementById("admin-orders-list");
  if (state.orders.length === 0) {
    wrap.innerHTML = `<div class="empty-state">Belum ada pesanan masuk.</div>`;
    return;
  }

  wrap.innerHTML = state.orders
    .map(
      (order) => `
      <article class="order-card">
        <div>
          <div class="order-meta">${escapeHtml(order.id)} • ${escapeHtml(order.createdAt)}</div>
          <h3>${escapeHtml(order.customerName)} (${escapeHtml(order.customerCity)})</h3>
          <p class="order-meta">
            ${escapeHtml(order.productName)} — ${escapeHtml(order.dimensionText)} × ${order.qty} unit
          </p>
        </div>
        <div>
          <span class="order-meta">Total Harga Fix</span>
          <div class="order-total"><strong>${formatRupiah(order.totalFixed)}</strong></div>
        </div>
        <div class="order-controls">
          <select class="order-status-select" data-order-id="${escapeHtml(order.id)}">
            <option value="Baru" ${order.status === "Baru" ? "selected" : ""}>Status: Baru</option>
            <option value="Dikonfirmasi WA" ${
              order.status === "Dikonfirmasi WA" ? "selected" : ""
            }>Status: Dikonfirmasi WA</option>
            <option value="Selesai" ${order.status === "Selesai" ? "selected" : ""}>Status: Selesai</option>
          </select>
          <button
            type="button"
            class="btn btn-outline btn-sm view-order-nota-btn"
            data-order-id="${escapeHtml(order.id)}"
          >
            Lihat Nota
          </button>
        </div>
      </article>
    `
    )
    .join("");
}

function renderAdminProducts() {
  const wrap = document.getElementById("admin-products-list");
  wrap.innerHTML = state.products
    .map(
      (p) => `
      <form class="admin-product-row" data-product-id="${escapeHtml(p.id)}">
        <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" />
        <div class="admin-product-fields">
          <div>
            <label>Nama Karpet</label>
            <input type="text" name="name" value="${escapeHtml(p.name)}" required />
          </div>
          <div>
            <label>Harga / m² (Rp)</label>
            <input type="number" name="pricePerSqm" min="10000" step="5000" value="${p.pricePerSqm}" required />
          </div>
          <div>
            <label>Ketebalan</label>
            <input type="text" name="thickness" value="${escapeHtml(p.thickness)}" required />
          </div>
          <div>
            <label>Status Stok</label>
            <select name="stockStatus">
              <option value="Tersedia" ${p.stockStatus === "Tersedia" ? "selected" : ""}>Tersedia</option>
              <option value="Pre-Order" ${p.stockStatus === "Pre-Order" ? "selected" : ""}>Pre-Order</option>
              <option value="Habis" ${p.stockStatus === "Habis" ? "selected" : ""}>Habis</option>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
      </form>
    `
    )
    .join("");
}

// ============================================================================
// EVENT LISTENERS & INIT
// ============================================================================
function bindEvents() {
  document.getElementById("toggle-mode-btn").addEventListener("click", () => {
    switchMode(state.mode === "storefront" ? "admin" : "storefront");
  });
  document.getElementById("back-to-store-btn").addEventListener("click", () => {
    switchMode("storefront");
  });
  document.getElementById("footer-admin-btn").addEventListener("click", () => {
    switchMode("admin");
  });
  document.getElementById("brand-home-link").addEventListener("click", () => {
    if (state.mode === "admin") switchMode("storefront");
  });

  document.getElementById("category-pills").addEventListener("click", (e) => {
    const btn = e.target.closest("[data-category]");
    if (!btn) return;
    state.activeCategory = btn.dataset.category;
    renderCategories();
    renderProducts();
  });

  document.getElementById("catalog-search").addEventListener("input", (e) => {
    state.searchQuery = e.target.value;
    renderProducts();
  });

  // Open calculator from catalog or advisor
  document.body.addEventListener("click", (e) => {
    const btn = e.target.closest(".open-calc-btn");
    if (!btn) return;
    openCalculatorModal(btn.dataset.productId);
  });

  // Advisor step buttons
  document.querySelectorAll(".choice-row").forEach((row) => {
    row.addEventListener("click", (e) => {
      const btn = e.target.closest(".choice-btn");
      if (!btn) return;
      const step = row.dataset.step;
      state.advisor[step] = btn.dataset.value;
      row.querySelectorAll(".choice-btn").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      renderAdvisor();
    });
  });

  // Calculator modal events
  document.getElementById("close-calc-modal").addEventListener("click", closeCalculatorModal);
  document.getElementById("calculator-modal").addEventListener("click", (e) => {
    if (e.target.id === "calculator-modal") closeCalculatorModal();
  });

  document.getElementById("mode-standard-btn").addEventListener("click", () => {
    state.calc.sizeMode = "standard";
    syncSizeModeUi();
    updateCalculatorSummary();
  });

  document.getElementById("mode-custom-btn").addEventListener("click", () => {
    state.calc.sizeMode = "custom";
    syncSizeModeUi();
    updateCalculatorSummary();
  });

  document.getElementById("standard-size-pills").addEventListener("click", (e) => {
    const btn = e.target.closest("[data-size-index]");
    if (!btn) return;
    state.calc.standardIndex = Number(btn.dataset.sizeIndex);
    renderStandardSizePills(getActiveProduct());
    updateCalculatorSummary();
  });

  document.getElementById("custom-width").addEventListener("input", (e) => {
    state.calc.customWidth = e.target.value;
    updateCalculatorSummary();
  });

  document.getElementById("custom-length").addEventListener("input", (e) => {
    state.calc.customLength = e.target.value;
    updateCalculatorSummary();
  });

  document.getElementById("calc-addons-list").addEventListener("change", (e) => {
    const cb = e.target.closest("[data-addon-id]");
    if (!cb) return;
    if (cb.checked) state.calc.selectedAddons.add(cb.dataset.addonId);
    else state.calc.selectedAddons.delete(cb.dataset.addonId);
    updateCalculatorSummary();
  });

  document.getElementById("qty-minus").addEventListener("click", () => {
    state.calc.qty = Math.max(1, Number(state.calc.qty) - 1);
    document.getElementById("calc-qty").value = state.calc.qty;
    updateCalculatorSummary();
  });

  document.getElementById("qty-plus").addEventListener("click", () => {
    state.calc.qty = Math.min(100, Number(state.calc.qty) + 1);
    document.getElementById("calc-qty").value = state.calc.qty;
    updateCalculatorSummary();
  });

  document.getElementById("calc-qty").addEventListener("input", (e) => {
    state.calc.qty = Math.max(1, parseInt(e.target.value, 10) || 1);
    updateCalculatorSummary();
  });

  document.getElementById("calc-form").addEventListener("submit", createOrderFromCalculator);

  // Nota modal events
  document.getElementById("close-nota-modal").addEventListener("click", closeNotaModal);
  document.getElementById("nota-modal").addEventListener("click", (e) => {
    if (e.target.id === "nota-modal") closeNotaModal();
  });
  document.getElementById("print-nota-btn").addEventListener("click", () => window.print());

  // Escape closes modals
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeCalculatorModal();
      closeNotaModal();
    }
  });

  // Admin tabs
  document.querySelectorAll("[data-admin-tab]").forEach((btn) => {
    btn.addEventListener("click", () => {
      state.adminTab = btn.dataset.adminTab;
      document
        .getElementById("tab-btn-orders")
        .classList.toggle("active", state.adminTab === "orders");
      document
        .getElementById("tab-btn-products")
        .classList.toggle("active", state.adminTab === "products");
      document
        .getElementById("admin-panel-orders")
        .classList.toggle("hidden", state.adminTab !== "orders");
      document
        .getElementById("admin-panel-products")
        .classList.toggle("hidden", state.adminTab !== "products");
    });
  });

  // Admin order status & Nota view
  document.getElementById("admin-orders-list").addEventListener("change", (e) => {
    const select = e.target.closest(".order-status-select");
    if (!select) return;
    const order = state.orders.find((o) => o.id === select.dataset.orderId);
    if (!order) return;
    order.status = select.value;
    saveToStorage(STORAGE_ORDERS_KEY, state.orders);
    renderAdminDashboard();
    showToast(`Status pesanan ${order.id} diubah ke "${order.status}".`);
  });

  document.getElementById("admin-orders-list").addEventListener("click", (e) => {
    const btn = e.target.closest(".view-order-nota-btn");
    if (!btn) return;
    const order = state.orders.find((o) => o.id === btn.dataset.orderId);
    if (order) openNotaModal(order, false);
  });

  // Admin product price/stock updates
  document.getElementById("admin-products-list").addEventListener("submit", (e) => {
    e.preventDefault();
    const form = e.target.closest(".admin-product-row");
    if (!form) return;
    const product = state.products.find((p) => p.id === form.dataset.productId);
    if (!product) return;

    const formData = new FormData(form);
    product.name = String(formData.get("name") || product.name).trim();
    product.pricePerSqm = Math.max(10000, Number(formData.get("pricePerSqm")) || product.pricePerSqm);
    product.thickness = String(formData.get("thickness") || product.thickness).trim();
    product.stockStatus = String(formData.get("stockStatus") || product.stockStatus);

    saveToStorage(STORAGE_PRODUCTS_KEY, state.products);
    renderProducts();
    renderAdvisor();
    renderAdminDashboard();
    showToast(`Harga & info "${product.name}" berhasil diperbarui.`);
  });

  // Reset Demo Data
  document.getElementById("reset-demo-btn").addEventListener("click", () => {
    state.products = structuredClone(DEFAULT_PRODUCTS);
    state.orders = structuredClone(DEFAULT_ORDERS);
    saveToStorage(STORAGE_PRODUCTS_KEY, state.products);
    saveToStorage(STORAGE_ORDERS_KEY, state.orders);
    renderProducts();
    renderAdvisor();
    renderAdminDashboard();
    showToast("Data demo dikembalikan ke pengaturan awal.");
  });
}

function init() {
  renderBrandInfo();
  renderCategories();
  renderProducts();
  renderAdvisor();
  renderPortfolio();
  bindEvents();
}

init();
