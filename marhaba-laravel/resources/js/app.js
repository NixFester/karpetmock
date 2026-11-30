import {
    initAnimations,
    animatePriceFlip,
    animateCardsReveal,
    animateModalOpen,
    animateTotalPulse,
    refreshScrollTriggers,
} from './animations';

function formatRupiah(amount) {
    return 'Rp ' + Math.round(Number(amount) || 0).toLocaleString('id-ID');
}

function formatArea(sqm) {
    return Number(sqm).toFixed(2).replace('.', ',');
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// ============================================================================
// STOREFRONT & PRODUCT DETAIL CALCULATOR + ADVISOR
// ============================================================================
function initStorefront() {
    const appDataEl = document.getElementById('marhaba-store-data');
    if (!appDataEl) return;

    const payload = JSON.parse(appDataEl.textContent || '{}');
    const products = payload.products || [];
    const addons = payload.addons || [];
    const waNumber = payload.whatsapp || '6281380794779';
    const orderUrl = payload.orderUrl || '/pesanan';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const state = {
        category: 'all',
        search: '',
        catalogExpanded: false,
        buyerType: 'retail', // 'retail' | 'reseller'
        advisor: {
            room: 'masjid',
            size: 'sedang',
            budget: 'nyaman',
        },
        calc: {
            product: null,
            buyerType: 'retail',
            sizeMode: 'standard',
            standardIndex: 0,
            customWidth: 2.0,
            customLength: 3.0,
            qty: 1,
            selectedAddons: new Set(addons.filter((a) => a.is_free_promo).map((a) => Number(a.id))),
        },
    };

    // ------------------------------------------------------------------------
    // 1. Price Mode Toggle (Ecer vs Reseller) + Search + Category Filter
    // ------------------------------------------------------------------------
    const productCards = Array.from(document.querySelectorAll('[data-product-card]'));
    const categoryPills = Array.from(document.querySelectorAll('[data-category-pill]'));
    const searchInput = document.getElementById('catalog-search');
    const emptyStateEl = document.getElementById('catalog-empty-state');
    const moreWrapEl = document.getElementById('catalog-more-wrap');
    const showMoreBtn = document.getElementById('catalog-show-more-btn');
    const buyerToggleBtns = Array.from(document.querySelectorAll('[data-global-buyer-mode]'));

    function getInitialLimit() {
        return window.innerWidth < 768 ? 4 : 8;
    }

    function syncCatalogCards() {
        const q = state.search.trim().toLowerCase();
        const limit = getInitialLimit();
        const matchedCards = [];

        productCards.forEach((card) => {
            const cat = card.getAttribute('data-category');
            const searchHaystack = (card.getAttribute('data-search') || '').toLowerCase();
            const matchCat = state.category === 'all' || cat === state.category;
            const matchSearch = !q || searchHaystack.includes(q);
            const matches = matchCat && matchSearch;

            if (matches) {
                matchedCards.push(card);
            } else {
                card.classList.add('hidden');
            }

            const activePrice = state.buyerType === 'reseller'
                ? Number(card.getAttribute('data-price-reseller'))
                : Number(card.getAttribute('data-price-retail'));
            const unitLabel = card.getAttribute('data-unit-label') || 'm²';
            const minQty = card.getAttribute('data-min-reseller') || '3';

            const priceEl = card.querySelector('[data-card-active-price]');
            const modeTagEl = card.querySelector('[data-card-mode-tag]');
            if (priceEl) {
                priceEl.textContent = formatRupiah(activePrice) + ' / ' + unitLabel;
            }
            if (modeTagEl) {
                if (state.buyerType === 'reseller') {
                    modeTagEl.textContent = `Harga Reseller (Min. ${minQty})`;
                    modeTagEl.classList.add('bg-[#FDF8EC]', 'text-[#8B6214]', 'border-[#EBD6A7]');
                    modeTagEl.classList.remove('bg-[#F0F4FF]', 'text-[#0D25C9]', 'border-[#DDE5FF]');
                } else {
                    modeTagEl.textContent = 'Harga Eceran / Satuan';
                    modeTagEl.classList.remove('bg-[#FDF8EC]', 'text-[#8B6214]', 'border-[#EBD6A7]');
                    modeTagEl.classList.add('bg-[#F0F4FF]', 'text-[#0D25C9]', 'border-[#DDE5FF]');
                }
            }
        });

        const showAll = Boolean(q) || state.catalogExpanded;
        matchedCards.forEach((card, index) => {
            const visible = showAll || index < limit;
            card.classList.toggle('hidden', !visible);
        });

        if (moreWrapEl && showMoreBtn) {
            const hasMore = !q && matchedCards.length > limit;
            moreWrapEl.classList.toggle('hidden', !hasMore);
            if (hasMore) {
                const remaining = matchedCards.length - limit;
                showMoreBtn.textContent = state.catalogExpanded
                    ? 'Tampilkan Lebih Sedikit'
                    : `Selengkapnya (+${remaining} Koleksi Lainnya)`;
            }
        }

        if (emptyStateEl) {
            emptyStateEl.classList.toggle('hidden', matchedCards.length > 0);
        }
    }

    if (showMoreBtn) {
        showMoreBtn.addEventListener('click', () => {
            const wasExpanded = state.catalogExpanded;
            const limit = getInitialLimit();
            state.catalogExpanded = !state.catalogExpanded;
            syncCatalogCards();

            if (!wasExpanded && state.catalogExpanded) {
                const visibleCards = productCards.filter((c) => !c.classList.contains('hidden'));
                animateCardsReveal(visibleCards.slice(limit));
            }
            refreshScrollTriggers();
        });
    }

    categoryPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            state.category = pill.getAttribute('data-category-pill') || 'all';
            state.catalogExpanded = false;
            categoryPills.forEach((btn) => {
                const active = btn === pill;
                btn.classList.toggle('bg-[#050A24]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('border-[#050A24]', active);
                btn.classList.toggle('bg-white', !active);
                btn.classList.toggle('text-slate-600', !active);
                btn.classList.toggle('border-slate-200', !active);
            });
            syncCatalogCards();
            const visibleCards = productCards.filter((c) => !c.classList.contains('hidden'));
            animateCardsReveal(visibleCards);
            refreshScrollTriggers();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            state.search = searchInput.value;
            syncCatalogCards();
            refreshScrollTriggers();
        });
    }

    buyerToggleBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.buyerType = btn.getAttribute('data-global-buyer-mode') === 'reseller' ? 'reseller' : 'retail';
            buyerToggleBtns.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('bg-[#050A24]', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('shadow-sm', active);
                b.classList.toggle('text-slate-600', !active);
            });
            syncCatalogCards();
            animatePriceFlip(document.querySelectorAll('[data-product-card]:not(.hidden) [data-card-active-price]'));
            renderAdvisor(true);
        });
    });

    // ------------------------------------------------------------------------
    // 2. Bantu Pilih Karpet (Zero-API 3-Tap Smart Helper)
    // ------------------------------------------------------------------------
    const advisorCardsEl = document.getElementById('advisor-cards');
    const advisorSummaryEl = document.getElementById('advisor-summary-text');
    const advisorWaBtn = document.getElementById('advisor-wa-btn');

    const ROOM_LABELS = {
        masjid: 'Masjid / Musholla',
        kantor: 'Kantor / Ruang Rapat',
        rumah: 'Ruang Tamu / Keluarga',
        reseller: 'Stok Reseller (Jual Lagi)',
    };
    const SIZE_LABELS = {
        kecil: 'Kecil (< 6 m² / Satuan)',
        sedang: 'Sedang (6 – 20 m²)',
        besar: 'Besar / Grosir (> 20 m²)',
    };
    const BUDGET_LABELS = {
        ekonomis: 'Harga Ekonomis / Grosir',
        nyaman: 'Nyaman & Tebal',
        premium: 'Kualitas Impor Premium',
    };

    function renderAdvisor(animate = false) {
        if (!advisorCardsEl) return;
        const { room, size, budget } = state.advisor;
        const available = products.filter((p) => p.stock_status !== 'Habis');

        const scored = available
            .map((p) => {
                const tags = p.advisor_tags_json || {};
                let score = 0;
                if ((tags.rooms || []).includes(room)) score += 5;
                if ((tags.sizes || []).includes(size)) score += 2;
                if ((tags.budgets || []).includes(budget)) score += 2;
                return { product: p, score };
            })
            .sort((a, b) => b.score - a.score)
            .slice(0, 3)
            .map((x) => x.product);

        if (advisorSummaryEl) {
            advisorSummaryEl.textContent = `${ROOM_LABELS[room]} • ${SIZE_LABELS[size]} • ${BUDGET_LABELS[budget]}`;
        }

        if (advisorWaBtn) {
            const topNames = scored.map((p) => p.name).join(', ');
            const msg = [
                'Halo Admin Marhaba Karpet (Binaan Al-Barkat),',
                'Saya butuh rekomendasi karpet / daftar harga dengan kebutuhan:',
                `- Kebutuhan: ${ROOM_LABELS[room]}`,
                `- Perkiraan Skala: ${SIZE_LABELS[size]}`,
                `- Prioritas: ${BUDGET_LABELS[budget]}`,
                `- Pilihan yang menarik di web: ${topNames}`,
                '',
                'Mohon info stok terbaru & program Free Ongkir ke lokasi saya.',
            ].join('\n');
            advisorWaBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
        }

        advisorCardsEl.innerHTML = scored
            .map((p) => {
                const price = state.buyerType === 'reseller' ? p.price_reseller : p.price_retail;
                const unit = p.unit_type === 'pcs' ? 'pcs' : 'm²';
                return `
                    <div class="card-modern flex flex-col justify-between rounded-2xl p-3.5">
                        <div class="flex items-start gap-3">
                            <img src="/${escapeHtml(p.image_path)}" alt="${escapeHtml(p.name)}" class="h-18 w-18 shrink-0 rounded-xl object-cover border border-slate-100" loading="lazy" />
                            <div class="min-w-0">
                                <span class="inline-block rounded-full bg-[#F0F4FF] px-2 py-0.5 text-[10px] font-bold text-[#0D25C9]">${escapeHtml(p.category_name || '')}</span>
                                <h4 class="mt-1 text-sm font-bold text-slate-900 line-clamp-2">${escapeHtml(p.name)}</h4>
                                <p class="mt-0.5 text-xs text-slate-500">${escapeHtml(p.thickness)} • ${escapeHtml(p.material)}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-2.5">
                            <div>
                                <div class="text-sm font-extrabold text-[#050A24]">${formatRupiah(price)} <span class="text-xs font-normal text-slate-500">/ ${unit}</span></div>
                                <div class="text-[11px] text-emerald-700 font-semibold">Free Ongkir Indonesia</div>
                            </div>
                            <button type="button" data-open-calc="${p.id}" class="rounded-xl bg-[#050A24] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#0000FE] transition cursor-pointer">
                                Hitung & Pesan
                            </button>
                        </div>
                    </div>
                `;
            })
            .join('');

        if (animate && advisorCardsEl.children.length > 0) {
            animateCardsReveal(advisorCardsEl.children);
        }
    }

    document.querySelectorAll('[data-advisor-step]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const step = btn.getAttribute('data-advisor-step');
            const val = btn.getAttribute('data-advisor-value');
            if (!step || !val) return;
            state.advisor[step] = val;

            document.querySelectorAll(`[data-advisor-step="${step}"]`).forEach((sibling) => {
                const active = sibling === btn;
                sibling.classList.toggle('bg-[#050A24]', active);
                sibling.classList.toggle('text-white', active);
                sibling.classList.toggle('border-[#050A24]', active);
                sibling.classList.toggle('bg-white', !active);
                sibling.classList.toggle('text-slate-700', !active);
                sibling.classList.toggle('border-slate-200', !active);
            });
            renderAdvisor(true);
        });
    });

    // ------------------------------------------------------------------------
    // 3. Calculator Modal / Bottom Sheet + Embedded Product Page Calculator
    // ------------------------------------------------------------------------
    const calcModal = document.getElementById('calc-modal');
    const calcForm = document.getElementById('calc-form');
    const notaModal = document.getElementById('nota-preview-modal');

    function computeCalcPreview() {
        const p = state.calc.product;
        if (!p) return { base: 0, addons: 0, total: 0, area: 0, unitPrice: 0, dimText: '' };

        const unitPrice = state.calc.buyerType === 'reseller' ? Number(p.price_reseller) : Number(p.price_retail);
        const qty = Math.max(1, Number(state.calc.qty) || 1);
        const sizes = Array.isArray(p.standard_sizes_json) ? p.standard_sizes_json : [];

        let area = 0;
        let perimeter = 0;
        let dimText = '';
        let base = 0;

        if (p.unit_type === 'pcs') {
            const chosen = sizes[state.calc.standardIndex] || sizes[0] || { label: '1 Helai Sajadah Tebal', width_m: 0.8, length_m: 1.2 };
            area = Number(chosen.width_m || 0.8) * Number(chosen.length_m || 1.2);
            perimeter = 2 * (Number(chosen.width_m || 0.8) + Number(chosen.length_m || 1.2));
            dimText = chosen.label || 'Standar';
            base = Math.round(unitPrice * qty);
        } else if (state.calc.sizeMode === 'custom') {
            const w = Math.max(0.5, Number(state.calc.customWidth) || 1.2);
            const l = Math.max(0.5, Number(state.calc.customLength) || 6.0);
            area = Math.round(w * l * 100) / 100;
            perimeter = 2 * (w + l);
            dimText = `Custom ${w} × ${l} m (${formatArea(area)} m²)`;
            base = Math.round(area * unitPrice * qty);
        } else {
            const chosen = sizes[state.calc.standardIndex] || sizes[0] || { label: 'Roll 1,2 × 6 m (7,2 m²)', width_m: 1.2, length_m: 6.0 };
            const w = Number(chosen.width_m || 1.2);
            const l = Number(chosen.length_m || 6.0);
            area = Math.round(w * l * 100) / 100;
            perimeter = 2 * (w + l);
            dimText = chosen.label;
            base = Math.round(area * unitPrice * qty);
        }

        let addonsTotal = 0;
        addons.forEach((a) => {
            if (!state.calc.selectedAddons.has(Number(a.id))) return;
            if (a.is_free_promo || Number(a.rate) === 0) return;
            if (a.pricing_type === 'perimeter') addonsTotal += Math.round(perimeter * Number(a.rate) * qty);
            else if (a.pricing_type === 'area') addonsTotal += Math.round((area || 1) * Number(a.rate) * qty);
            else addonsTotal += Number(a.rate);
        });

        return {
            base,
            addons: addonsTotal,
            total: base + addonsTotal,
            area,
            unitPrice,
            dimText,
        };
    }

    function updateCalcUI() {
        const p = state.calc.product;
        if (!p || !calcForm) return;

        const isPcs = p.unit_type === 'pcs';
        const modeGroup = document.getElementById('calc-size-mode-wrap');
        const stdWrap = document.getElementById('calc-standard-wrap');
        const customWrap = document.getElementById('calc-custom-wrap');
        const stdPillsWrap = document.getElementById('calc-standard-pills');

        if (modeGroup) modeGroup.classList.toggle('hidden', isPcs);
        if (stdWrap) stdWrap.classList.toggle('hidden', !isPcs && state.calc.sizeMode !== 'standard');
        if (customWrap) customWrap.classList.toggle('hidden', isPcs || state.calc.sizeMode !== 'custom');

        document.querySelectorAll('[data-calc-buyer]').forEach((btn) => {
            const active = btn.getAttribute('data-calc-buyer') === state.calc.buyerType;
            btn.classList.toggle('bg-[#050A24]', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('border-[#050A24]', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-slate-700', !active);
            btn.classList.toggle('border-slate-200', !active);
        });

        document.querySelectorAll('[data-calc-size-mode]').forEach((btn) => {
            const active = btn.getAttribute('data-calc-size-mode') === state.calc.sizeMode;
            btn.classList.toggle('bg-[#050A24]', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('border-[#050A24]', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-slate-700', !active);
            btn.classList.toggle('border-slate-200', !active);
        });

        if (stdPillsWrap) {
            const sizes = Array.isArray(p.standard_sizes_json) ? p.standard_sizes_json : [];
            stdPillsWrap.innerHTML = sizes
                .map((s, idx) => {
                    const active = idx === state.calc.standardIndex;
                    return `
                        <button type="button" data-std-idx="${idx}" class="rounded-xl border px-3 py-2 text-left text-xs font-semibold transition cursor-pointer ${active ? 'border-[#0000FE] bg-[#F0F4FF] text-[#050A24]' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300'}">
                            ${escapeHtml(s.label)}
                        </button>
                    `;
                })
                .join('');
        }

        const res = computeCalcPreview();
        const setEl = (id, text) => {
            const el = document.getElementById(id);
            if (el) el.textContent = text;
        };

        setEl('calc-unit-price-readout', formatRupiah(res.unitPrice) + ' / ' + (isPcs ? 'pcs' : 'm²'));
        setEl('calc-custom-area-readout', `Luas terhitung: ${formatArea(res.area)} m²`);
        setEl('calc-summary-dim', `${res.dimText} × ${state.calc.qty}`);
        setEl('calc-summary-base', formatRupiah(res.base));
        setEl('calc-summary-addons', formatRupiah(res.addons));
        setEl('calc-summary-total', formatRupiah(res.total));
        animateTotalPulse(document.getElementById('calc-summary-total'));
    }

    function openCalculator(productId) {
        const p = products.find((item) => Number(item.id) === Number(productId));
        if (!p || !calcForm) return;

        state.calc.product = p;
        state.calc.buyerType = state.buyerType;
        state.calc.sizeMode = 'standard';
        state.calc.standardIndex = 0;
        state.calc.qty = 1;

        const imgEl = document.getElementById('calc-product-img');
        if (imgEl) {
            imgEl.src = '/' + p.image_path;
            imgEl.alt = p.name;
        }
        const nameEl = document.getElementById('calc-product-name');
        if (nameEl) nameEl.textContent = p.name;

        const badgeEl = document.getElementById('calc-product-badge');
        if (badgeEl) badgeEl.textContent = p.badge || p.category_name || 'Marhaba Karpet';

        const specEl = document.getElementById('calc-product-specs');
        if (specEl) specEl.textContent = `${p.thickness} • ${p.material} • ${p.origin}`;

        const prodIdInput = document.getElementById('calc-product-id');
        if (prodIdInput) prodIdInput.value = p.id;

        const qtyInput = document.getElementById('calc-qty');
        if (qtyInput) qtyInput.value = '1';

        updateCalcUI();

        if (calcModal) {
            calcModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            animateModalOpen(calcModal);
        }
    }

    // If on single product detail page, auto-bind first/current product
    const embeddedProductId = calcForm?.getAttribute('data-embedded-product-id');
    if (embeddedProductId) {
        openCalculator(embeddedProductId);
    }

    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-open-calc]');
        if (openBtn) {
            openCalculator(openBtn.getAttribute('data-open-calc'));
            return;
        }

        const stdBtn = e.target.closest('[data-std-idx]');
        if (stdBtn) {
            state.calc.standardIndex = Number(stdBtn.getAttribute('data-std-idx')) || 0;
            updateCalcUI();
            return;
        }

        const buyerBtn = e.target.closest('[data-calc-buyer]');
        if (buyerBtn) {
            state.calc.buyerType = buyerBtn.getAttribute('data-calc-buyer') === 'reseller' ? 'reseller' : 'retail';
            updateCalcUI();
            return;
        }

        const modeBtn = e.target.closest('[data-calc-size-mode]');
        if (modeBtn) {
            state.calc.sizeMode = modeBtn.getAttribute('data-calc-size-mode') === 'custom' ? 'custom' : 'standard';
            updateCalcUI();
            return;
        }
    });

    document.getElementById('close-calc-modal')?.addEventListener('click', () => {
        calcModal?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    });

    calcModal?.addEventListener('click', (e) => {
        if (e.target === calcModal) {
            calcModal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });

    document.getElementById('calc-custom-width')?.addEventListener('input', (e) => {
        state.calc.customWidth = Number(e.target.value) || 0.5;
        updateCalcUI();
    });
    document.getElementById('calc-custom-length')?.addEventListener('input', (e) => {
        state.calc.customLength = Number(e.target.value) || 0.5;
        updateCalcUI();
    });
    document.getElementById('calc-qty')?.addEventListener('input', (e) => {
        state.calc.qty = Math.max(1, Number(e.target.value) || 1);
        updateCalcUI();
    });
    document.getElementById('calc-qty-minus')?.addEventListener('click', () => {
        state.calc.qty = Math.max(1, state.calc.qty - 1);
        const q = document.getElementById('calc-qty');
        if (q) q.value = String(state.calc.qty);
        updateCalcUI();
    });
    document.getElementById('calc-qty-plus')?.addEventListener('click', () => {
        state.calc.qty = Math.min(500, state.calc.qty + 1);
        const q = document.getElementById('calc-qty');
        if (q) q.value = String(state.calc.qty);
        updateCalcUI();
    });

    document.querySelectorAll('[data-calc-addon]').forEach((checkbox) => {
        checkbox.addEventListener('change', () => {
            const id = Number(checkbox.value);
            if (checkbox.checked) state.calc.selectedAddons.add(id);
            else state.calc.selectedAddons.delete(id);
            updateCalcUI();
        });
    });

    // Submit order via AJAX to Laravel POST /pesanan
    calcForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!state.calc.product) return;

        const submitBtn = document.getElementById('calc-submit-btn');
        const origText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Membuat Nota...';
        }

        try {
            const body = {
                product_id: state.calc.product.id,
                buyer_type: state.calc.buyerType,
                size_mode: state.calc.product.unit_type === 'pcs' ? 'standard' : state.calc.sizeMode,
                standard_index: state.calc.standardIndex,
                custom_width: state.calc.customWidth,
                custom_length: state.calc.customLength,
                qty: state.calc.qty,
                addon_ids: Array.from(state.calc.selectedAddons),
                customer_name: document.getElementById('calc-buyer-name')?.value || '',
                customer_phone: document.getElementById('calc-buyer-phone')?.value || '',
                customer_city: document.getElementById('calc-buyer-city')?.value || '',
            };

            const res = await fetch(orderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(body),
            });

            const data = await res.json();
            if (!res.ok || !data.ok) {
                alert(data.message || 'Gagal membuat nota. Mohon periksa input Anda.');
                return;
            }

            if (calcModal) calcModal.classList.add('hidden');

            if (notaModal) {
                const order = data.order;
                const item = order.items[0] || {};
                document.getElementById('nota-modal-invoice').textContent = order.invoice_number;
                document.getElementById('nota-modal-date').textContent = order.issued_at;
                document.getElementById('nota-modal-customer').textContent = order.customer_name;
                document.getElementById('nota-modal-city').textContent = order.customer_city || '-';
                document.getElementById('nota-modal-item').textContent = item.item_name || '';
                document.getElementById('nota-modal-dim').textContent = `${item.dimension_label || ''} × ${item.qty || 1}`;
                document.getElementById('nota-modal-total').textContent = order.total_formatted;
                document.getElementById('nota-modal-wa-link').href = data.whatsapp_url;
                document.getElementById('nota-modal-full-link').href = data.nota_url;
                notaModal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                animateModalOpen(notaModal);
            } else {
                window.location.href = data.nota_url;
            }
        } catch (err) {
            alert('Terjadi kesalahan koneksi saat menyimpan nota.');
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = origText;
            }
        }
    });

    document.getElementById('close-nota-preview-modal')?.addEventListener('click', () => {
        notaModal?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    });

    syncCatalogCards();
    renderAdvisor();
}

// ============================================================================
// ADMIN: NOTA MANUAL DYNAMIC LINE BUILDER
// ============================================================================
function initManualNotaBuilder() {
    const builder = document.getElementById('manual-nota-builder');
    if (!builder) return;

    const products = JSON.parse(builder.getAttribute('data-products') || '[]');
    const initialItems = JSON.parse(builder.getAttribute('data-initial-items') || '[]');
    const container = document.getElementById('manual-items-container');
    const addBtn = document.getElementById('add-manual-item-btn');
    const buyerSelect = document.getElementById('manual-buyer-type');
    const discountInput = document.getElementById('manual-discount');
    const dpInput = document.getElementById('manual-dp');

    let rowIndex = 0;

    function recalcTotals() {
        let subtotal = 0;
        container.querySelectorAll('[data-manual-row]').forEach((row) => {
            const qty = Math.max(1, Number(row.querySelector('[data-row-qty]')?.value) || 1);
            const price = Math.max(0, Number(row.querySelector('[data-row-price]')?.value) || 0);
            const lineTotal = qty * price;
            subtotal += lineTotal;
            const lineEl = row.querySelector('[data-row-total]');
            if (lineEl) lineEl.textContent = formatRupiah(lineTotal);
        });

        const discount = Math.min(subtotal, Math.max(0, Number(discountInput?.value) || 0));
        const total = Math.max(0, subtotal - discount);
        const dp = Math.min(total, Math.max(0, Number(dpInput?.value) || 0));
        const sisa = Math.max(0, total - dp);

        document.getElementById('manual-subtotal-preview').textContent = formatRupiah(subtotal);
        document.getElementById('manual-total-preview').textContent = formatRupiah(total);
        document.getElementById('manual-sisa-preview').textContent = formatRupiah(sisa);
    }

    function createRow(prefill = {}) {
        const idx = rowIndex++;
        const row = document.createElement('div');
        row.setAttribute('data-manual-row', '1');
        row.className = 'rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5';

        const optionsHtml = ['<option value="">-- Barang Custom / Tulis Manual --</option>']
            .concat(
                products.map(
                    (p) =>
                        `<option value="${p.id}" ${Number(prefill.product_id) === Number(p.id) ? 'selected' : ''}>${escapeHtml(p.name)} (${escapeHtml(p.sku)})</option>`
                )
            )
            .join('');

        row.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold text-[#0A24B8]">Item #${idx + 1}</span>
                <button type="button" data-remove-row class="text-xs font-semibold text-red-600 hover:text-red-800 cursor-pointer">Hapus</button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Pilih Produk Katalog (Opsional)</label>
                    <select name="items[${idx}][product_id]" data-row-product class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                        ${optionsHtml}
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Barang di Nota *</label>
                    <input type="text" name="items[${idx}][item_name]" data-row-name required value="${escapeHtml(prefill.item_name || '')}" placeholder="Contoh: Karpet Masjid Roll 1,2x12m" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 items-end">
                <div class="col-span-2 md:col-span-1">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Ukuran / Keterangan</label>
                    <input type="text" name="items[${idx}][dimension_label]" data-row-dim value="${escapeHtml(prefill.dimension_label || '')}" placeholder="Misal: 14,4 m² / Roll" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Qty *</label>
                    <input type="number" name="items[${idx}][qty]" data-row-qty min="1" required value="${Number(prefill.qty || 1)}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Harga Satuan (Rp) *</label>
                    <input type="number" name="items[${idx}][unit_price]" data-row-price min="0" required value="${Number(prefill.unit_price || 0)}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm" />
                </div>
                <div class="text-right">
                    <div class="text-[11px] text-slate-500">Subtotal Baris</div>
                    <div data-row-total class="text-sm font-bold text-slate-900">Rp 0</div>
                </div>
            </div>
        `;

        const selectEl = row.querySelector('[data-row-product]');
        const nameEl = row.querySelector('[data-row-name]');
        const dimEl = row.querySelector('[data-row-dim]');
        const priceEl = row.querySelector('[data-row-price]');

        selectEl.addEventListener('change', () => {
            const picked = products.find((p) => Number(p.id) === Number(selectEl.value));
            if (picked) {
                nameEl.value = picked.name;
                const sizes = Array.isArray(picked.standard_sizes_json) ? picked.standard_sizes_json : [];
                if (sizes[0] && !dimEl.value) dimEl.value = sizes[0].label || '';
                const isReseller = buyerSelect?.value === 'reseller';
                priceEl.value = String(isReseller ? picked.price_reseller : picked.price_retail);
                recalcTotals();
            }
        });

        row.querySelector('[data-remove-row]').addEventListener('click', () => {
            if (container.querySelectorAll('[data-manual-row]').length <= 1) return;
            row.remove();
            recalcTotals();
        });

        row.querySelector('[data-row-qty]').addEventListener('input', recalcTotals);
        row.querySelector('[data-row-price]').addEventListener('input', recalcTotals);

        container.appendChild(row);
        recalcTotals();
    }

    addBtn?.addEventListener('click', () => createRow());
    discountInput?.addEventListener('input', recalcTotals);
    dpInput?.addEventListener('input', recalcTotals);

    if (initialItems.length > 0) {
        initialItems.forEach((item) => createRow(item));
    } else {
        createRow();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initStorefront();
    initManualNotaBuilder();
    initAnimations();
});
