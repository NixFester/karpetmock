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
    const val = Number(sqm) || 0;
    const decimals = val > 0 && val < 0.1 ? 4 : 2;
    return val.toFixed(decimals).replace('.', ',');
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatDigitsId(digits) {
    if (!digits) return '';
    const normalized = digits.replace(/^0+(?=\d)/, '');
    return normalized.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function formatNumberId(val) {
    if (val === null || val === undefined || val === '') return '';
    const num = Math.max(0, Math.round(Number(val) || 0));
    return formatDigitsId(String(num));
}

function parseRupiahInput(value) {
    if (typeof value === 'number') return Number.isFinite(value) ? value : 0;
    const str = String(value ?? '').trim();
    if (!str) return 0;
    const withoutZeroCents = str.replace(/,0{1,2}\s*$/, '');
    const digits = withoutZeroCents.replace(/\D/g, '');
    return digits ? Number(digits) : 0;
}

function attachRupiahInput(input) {
    if (!input || input.dataset.rupiahBound === '1') return;
    input.dataset.rupiahBound = '1';

    const setCursorByDigitCount = (formatted, digitCount) => {
        if (document.activeElement !== input || typeof input.setSelectionRange !== 'function') return;
        let newPos = formatted.length;
        if (digitCount <= 0) {
            newPos = 0;
        } else {
            let seen = 0;
            for (let i = 0; i < formatted.length; i++) {
                if (/\d/.test(formatted[i])) {
                    seen++;
                    if (seen === digitCount) {
                        newPos = i + 1;
                        break;
                    }
                }
            }
        }
        input.setSelectionRange(newPos, newPos);
    };

    const applyFormatted = (raw, digitsBeforeCursor) => {
        const withoutZeroCents = raw.replace(/,0{1,2}\s*$/, '');
        const digits = withoutZeroCents.replace(/\D/g, '');
        const formatted = formatDigitsId(digits);

        if (input.value !== formatted) {
            input.value = formatted;
            setCursorByDigitCount(formatted, digitsBeforeCursor);
            return true;
        }
        return false;
    };

    const formatCurrent = () => {
        const raw = input.value;
        const cursorPos = input.selectionStart ?? raw.length;
        const rawBeforeCursor = raw.slice(0, cursorPos).replace(/,0{1,2}\s*$/, '');
        const digitsBeforeCursor = rawBeforeCursor.replace(/\D/g, '').length;
        applyFormatted(raw, digitsBeforeCursor);
    };

    const allowedKeys = new Set([
        'Backspace',
        'Delete',
        'Tab',
        'Enter',
        'Escape',
        'ArrowLeft',
        'ArrowRight',
        'ArrowUp',
        'ArrowDown',
        'Home',
        'End',
    ]);

    input.addEventListener('keydown', (e) => {
        if (e.ctrlKey || e.metaKey || e.altKey) return;

        const pos = input.selectionStart;
        const end = input.selectionEnd;
        const raw = input.value;

        if (e.key === 'Backspace' && pos !== null && pos === end && pos > 0 && raw[pos - 1] === '.') {
            e.preventDefault();
            const cutStart = Math.max(0, pos - 2);
            const nextRaw = raw.slice(0, cutStart) + raw.slice(pos);
            const digitsBefore = raw.slice(0, cutStart).replace(/\D/g, '').length;
            applyFormatted(nextRaw, digitsBefore);
            input.dispatchEvent(new Event('input', { bubbles: true }));
            return;
        }

        if (e.key === 'Delete' && pos !== null && pos === end && raw[pos] === '.') {
            e.preventDefault();
            const nextRaw = raw.slice(0, pos) + raw.slice(pos + 2);
            const digitsBefore = raw.slice(0, pos).replace(/\D/g, '').length;
            applyFormatted(nextRaw, digitsBefore);
            input.dispatchEvent(new Event('input', { bubbles: true }));
            return;
        }

        if (allowedKeys.has(e.key)) return;

        if (e.key.length === 1 && !/^\d$/.test(e.key)) {
            e.preventDefault();
        }
    });

    input.addEventListener('beforeinput', (e) => {
        if (e.inputType === 'insertText' && e.data && /\D/.test(e.data)) {
            e.preventDefault();
        }
    });

    if (input.value && /^\s*(?:(?:rp\.?|idr)\s*)?\d[\d.,\s]*$/i.test(input.value)) {
        const digits = input.value.replace(/,0{1,2}\s*$/, '').replace(/\D/g, '');
        if (digits) input.value = formatDigitsId(digits);
    }

    input.addEventListener('input', formatCurrent);
}

function initRupiahInputs() {
    document.querySelectorAll('[data-rupiah-input]').forEach((input) => attachRupiahInput(input));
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

    function getUnitLabel(p) {
        if (p && p.unit_label) return p.unit_label;
        return p && p.unit_type === 'pcs' ? 'pcs' : 'm²';
    }

    function getCalcMode(p) {
        if (p && p.calc_mode) return p.calc_mode;
        if (p && p.unit_type === 'pcs') return 'fixed';
        if (p && p.unit_type === 'meter_lari') return 'length';
        return 'area';
    }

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

            const hasPrice = card.getAttribute('data-has-price') !== '0';
            if (!hasPrice) {
                return;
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
                const hasPrice = Boolean(p.has_price ?? (Number(p.price_retail) > 0 || Number(p.price_reseller) > 0));
                const price = state.buyerType === 'reseller' ? p.price_reseller : p.price_retail;
                const unit = getUnitLabel(p);
                const fallbackWaMsg = `Halo Admin *Marhaba Karpet* (Binaan Al-Barkat),\nSaya ingin tanya harga & stok produk *${p.name}*${p.sku ? ` (SKU: ${p.sku})` : ''}.`;
                const waUrl = p.wa_inquiry_url || `https://wa.me/${waNumber}?text=${encodeURIComponent(fallbackWaMsg)}`;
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
                                ${hasPrice
                                    ? `<div class="text-sm font-extrabold text-[#050A24]">${formatRupiah(price)} <span class="text-xs font-normal text-slate-500">/ ${unit}</span></div>`
                                    : `<div class="text-sm font-extrabold text-[#050A24]">Hubungi Admin</div>`
                                }
                                <div class="text-[11px] text-emerald-700 font-semibold">Free Ongkir Indonesia</div>
                            </div>
                            ${hasPrice
                                ? `<button type="button" data-open-calc="${p.id}" class="rounded-xl bg-[#050A24] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#0000FE] transition cursor-pointer">
                                    Hitung & Pesan
                                </button>`
                                : `<a href="${escapeHtml(waUrl)}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-[#168A45] px-3.5 py-2 text-xs font-bold text-white hover:bg-[#116E36] transition">
                                    Tanya Harga via WA
                                </a>`
                            }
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
        if (!p) return { base: 0, addons: 0, total: 0, width: 0, area: 0, length: 0, unitPrice: 0, dimText: '', totalCutText: '' };

        const unitPrice = state.calc.buyerType === 'reseller' ? Number(p.price_reseller) : Number(p.price_retail);
        const qty = Math.max(1, Number(state.calc.qty) || 1);
        const sizes = Array.isArray(p.standard_sizes_json) ? p.standard_sizes_json : [];
        const calcMode = getCalcMode(p);
        const unitLabel = getUnitLabel(p);

        let width = 0;
        let area = 0;
        let length = 0;
        let perimeter = 0;
        let dimText = '';
        let totalCutText = '';
        let base = 0;

        if (calcMode === 'fixed') {
            const chosen = sizes[state.calc.standardIndex] || sizes[0] || null;
            const w = chosen && chosen.width_m ? Number(chosen.width_m) : 0;
            const l = chosen && chosen.length_m ? Number(chosen.length_m) : 0;
            width = w;
            if (p.unit_step_m) {
                const totalCutM = Math.round(Number(p.unit_step_m) * qty * 100) / 100;
                const totalCutCm = Math.round(totalCutM * 100);
                length = totalCutM;
                area = w && totalCutM ? Math.round(w * totalCutM * 100) / 100 : 0;
                perimeter = w && totalCutM ? 2 * (w + totalCutM) : 0;
                totalCutText = `${String(totalCutM).replace('.', ',')} m (${totalCutCm} cm)`;
            } else {
                area = w && l ? Math.round(w * l * 100) / 100 : 0;
                length = l;
                perimeter = w && l ? 2 * (w + l) : 0;
            }
            dimText = (chosen && chosen.label) ? chosen.label : `Standar (1 ${unitLabel})`;
            base = Math.round(unitPrice * qty);
        } else if (calcMode === 'length') {
            if (state.calc.sizeMode === 'custom') {
                const w = Math.max(0.05, Number(state.calc.customWidth) || 1.2);
                const l = Math.max(0.05, Number(state.calc.customLength) || 6.0);
                width = w;
                area = Math.round(w * l * 10000) / 10000;
                length = l;
                perimeter = 2 * (w + l);
                const lCm = Math.round(l * 100);
                dimText = l < 1
                    ? `Custom ${w} × ${l} m (${lCm} cm / ${formatArea(l)} m lari)`
                    : `Custom ${w} × ${l} m (${formatArea(l)} m lari)`;
                base = Math.round(l * unitPrice * qty);
            } else {
                const chosen = sizes[state.calc.standardIndex] || sizes[0] || { label: 'Roll 1,2 × 6 m (6 m lari)', width_m: 1.2, length_m: 6.0 };
                const w = Number(chosen.width_m || 1.2);
                const l = Number(chosen.length_m || 6.0);
                width = w;
                area = Math.round(w * l * 100) / 100;
                length = l;
                perimeter = 2 * (w + l);
                dimText = chosen.label || `${w} × ${l} m (${l} m lari)`;
                base = Math.round(l * unitPrice * qty);
            }
        } else if (state.calc.sizeMode === 'custom') {
            const w = Math.max(0.05, Number(state.calc.customWidth) || 1.2);
            const l = Math.max(0.05, Number(state.calc.customLength) || 6.0);
            width = w;
            area = Math.round(w * l * 10000) / 10000;
            length = l;
            perimeter = 2 * (w + l);
            dimText = `Custom ${w} × ${l} m (${formatArea(area)} m²)`;
            base = Math.round(area * unitPrice * qty);
        } else {
            const chosen = sizes[state.calc.standardIndex] || sizes[0] || { label: 'Roll 1,2 × 6 m (7,2 m²)', width_m: 1.2, length_m: 6.0 };
            const w = Number(chosen.width_m || 1.2);
            const l = Number(chosen.length_m || 6.0);
            width = w;
            area = Math.round(w * l * 100) / 100;
            length = l;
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
            width,
            area,
            length,
            unitPrice,
            dimText,
            totalCutText,
        };
    }

    function updateCalcUI() {
        const p = state.calc.product;
        if (!p || !calcForm) return;

        const calcMode = getCalcMode(p);
        const isFixed = calcMode === 'fixed';
        const isLength = calcMode === 'length';
        const unitLabel = getUnitLabel(p);
        const sizes = Array.isArray(p.standard_sizes_json) ? p.standard_sizes_json : [];

        const modeGroup = document.getElementById('calc-size-mode-wrap');
        const stdWrap = document.getElementById('calc-standard-wrap');
        const customWrap = document.getElementById('calc-custom-wrap');
        const stdPillsWrap = document.getElementById('calc-standard-pills');

        if (modeGroup) modeGroup.classList.toggle('hidden', isFixed);
        if (stdWrap) stdWrap.classList.toggle('hidden', (!isFixed && state.calc.sizeMode !== 'standard') || (isFixed && sizes.length === 0));
        if (customWrap) customWrap.classList.toggle('hidden', isFixed || state.calc.sizeMode !== 'custom');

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
            const modeVal = btn.getAttribute('data-calc-size-mode');
            const active = modeVal === state.calc.sizeMode;
            if (modeVal === 'custom') {
                btn.textContent = isLength ? 'Ukuran Custom (m lari)' : 'Ukuran Custom (m²)';
            }
            btn.classList.toggle('bg-[#050A24]', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('border-[#050A24]', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('text-slate-700', !active);
            btn.classList.toggle('border-slate-200', !active);
        });

        if (stdPillsWrap) {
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

        setEl('calc-unit-price-readout', formatRupiah(res.unitPrice) + ' / ' + unitLabel);
        setEl(
            'calc-custom-area-readout',
            isLength
                    ? `Ukuran: ${Math.round(res.width * 100)} × ${Math.round(res.length * 100)} cm • Panjang: ${formatArea(res.length)} m lari`
                    : `Ukuran: ${Math.round(res.width * 100)} × ${Math.round(res.length * 100)} cm • Luas terhitung: ${formatArea(res.area)} m²`
        );
        setEl('calc-qty-label', isFixed ? `Jumlah (${unitLabel})` : 'Jumlah (Roll / Pcs)');
        setEl(
            'calc-summary-dim',
            res.totalCutText ? `${res.dimText} × ${state.calc.qty} (= ${res.totalCutText})` : `${res.dimText} × ${state.calc.qty}`
        );
        setEl('calc-summary-base', formatRupiah(res.base));
        setEl('calc-summary-addons', formatRupiah(res.addons));
        setEl('calc-summary-total', formatRupiah(res.total));
        animateTotalPulse(document.getElementById('calc-summary-total'));
    }

    function openCalculator(productId) {
        const p = products.find((item) => Number(item.id) === Number(productId));
        if (!p || !calcForm) return;
        const hasPrice = Boolean(p.has_price ?? (Number(p.price_retail) > 0 || Number(p.price_reseller) > 0));
        if (!hasPrice) return;

        state.calc.product = p;
        state.calc.buyerType = state.buyerType;
        state.calc.sizeMode = 'standard';
        state.calc.standardIndex = 0;
        state.calc.qty = 1;
        if (getCalcMode(p) === 'length') {
            state.calc.customWidth = 1.2;
            state.calc.customLength = 6.0;
        } else {
            state.calc.customWidth = 2.0;
            state.calc.customLength = 3.0;
        }

        const customWidthInput = document.getElementById('calc-custom-width');
        if (customWidthInput) customWidthInput.value = String(state.calc.customWidth);
        const customLengthInput = document.getElementById('calc-custom-length');
        if (customLengthInput) customLengthInput.value = String(state.calc.customLength);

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

        const presetBtn = e.target.closest('[data-custom-length-preset]');
        if (presetBtn) {
            const presetVal = Number(presetBtn.getAttribute('data-custom-length-preset')) || 0.5;
            state.calc.customLength = presetVal;
            const customLengthInput = document.getElementById('calc-custom-length');
            if (customLengthInput) customLengthInput.value = String(presetVal);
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
        const parsed = parseFloat(e.target.value);
        if (!Number.isNaN(parsed) && parsed > 0) {
            state.calc.customWidth = Math.max(0.05, parsed);
            updateCalcUI();
        }
    });
    document.getElementById('calc-custom-length')?.addEventListener('input', (e) => {
        const parsed = parseFloat(e.target.value);
        if (!Number.isNaN(parsed) && parsed > 0) {
            state.calc.customLength = Math.max(0.05, parsed);
            updateCalcUI();
        }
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
                size_mode: getCalcMode(state.calc.product) === 'fixed' ? 'standard' : state.calc.sizeMode,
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
            const price = Math.max(0, parseRupiahInput(row.querySelector('[data-row-price]')?.value));
            const lineTotal = qty * price;
            subtotal += lineTotal;
            const lineEl = row.querySelector('[data-row-total]');
            if (lineEl) lineEl.textContent = formatRupiah(lineTotal);
        });

        const discount = Math.min(subtotal, Math.max(0, parseRupiahInput(discountInput?.value)));
        const total = Math.max(0, subtotal - discount);
        const dp = Math.min(total, Math.max(0, parseRupiahInput(dpInput?.value)));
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
                        `<option value="${p.id}" ${Number(prefill.product_id) === Number(p.id) ? 'selected' : ''}>${escapeHtml(p.name)} (${escapeHtml(p.sku)})${p.unit_label ? ' — / ' + escapeHtml(p.unit_label) : ''}</option>`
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
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-2.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
                        <input type="text" inputmode="numeric" autocomplete="off" data-rupiah-input name="items[${idx}][unit_price]" data-row-price required value="${formatNumberId(prefill.unit_price ?? 0)}" class="w-full rounded-lg border border-slate-300 bg-white pl-8 pr-3 py-2 text-sm" />
                    </div>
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
                else if (!dimEl.value && picked.unit_label) dimEl.value = `1 ${picked.unit_label}`;
                const isReseller = buyerSelect?.value === 'reseller';
                priceEl.value = formatNumberId(isReseller ? picked.price_reseller : picked.price_retail);
                recalcTotals();
            }
        });

        row.querySelector('[data-remove-row]').addEventListener('click', () => {
            if (container.querySelectorAll('[data-manual-row]').length <= 1) return;
            row.remove();
            recalcTotals();
        });

        attachRupiahInput(priceEl);
        row.querySelector('[data-row-qty]').addEventListener('input', recalcTotals);
        priceEl.addEventListener('input', recalcTotals);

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

function bootApp() {
    initStorefront();
    initRupiahInputs();
    initManualNotaBuilder();
    initAnimations();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootApp);
} else {
    bootApp();
}
