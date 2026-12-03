window.moveFilterSlider = function (activeBtn) {
    const slider = document.getElementById('filterSlider');
    if (!activeBtn || !slider) return;
    slider.style.width = `${activeBtn.offsetWidth}px`;
    slider.style.transform = `translateX(${activeBtn.offsetLeft - 5}px)`;
};

window.setCategory = function (btn, cat) {
    TaniState.category = cat;
    TaniState.subcategory = '';
    TaniState.flashSaleOnly = false;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    if (btn) btn.classList.add('active');
    moveFilterSlider(btn);
    document.getElementById('filterSubcategory').value = '';
    loadProducts();
};

window.selectMegaCategory = function (cat, sub, btn) {
    TaniState.category = cat;
    TaniState.subcategory = sub;
    TaniState.flashSaleOnly = false;
    document.getElementById('filterSubcategory').value = sub;
    document.querySelectorAll('.mega-pill').forEach(el => el.classList.remove('active'));
    if (btn) btn.classList.add('active');
    loadProducts();
};

window.toggleFlashSale = function () {
    TaniState.flashSaleOnly = !TaniState.flashSaleOnly;
    loadProducts();
};

window.resetDetailFilters = function () {
    TaniState.subcategory = '';
    TaniState.flashSaleOnly = false;
    ['filterSubcategory', 'filterProvince', 'filterCondition', 'filterShipping', 'filterMinPrice', 'filterMaxPrice', 'filterRating', 'searchInput'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });
    document.getElementById('filterSort').value = 'latest';
    document.getElementById('filterInStock').checked = false;
    loadProducts();
};

let suggestTimer;
window.handleSearchInput = function (val) {
    clearTimeout(suggestTimer);
    suggestTimer = setTimeout(async () => {
        const box = document.getElementById('autocompleteBox');
        if (box) {
            try {
                const res = await api(`/api/catalog/suggest?q=${encodeURIComponent(val)}`);
                const list = [...new Set([...(res.suggestions || []), ...(val ? [] : (res.popular || []))])];
                box.innerHTML = list.map(s => `<div class="autocomplete-item" onclick="pickSuggestion('${escapeHtml(s)}')">${escapeHtml(s)}</div>`).join('');
                box.classList.toggle('open', list.length > 0 && document.activeElement === document.getElementById('searchInput'));
            } catch (_) {}
        }
        TaniState.currentPage = 1;
        loadProducts(false);
    }, 200);
};

window.pickSuggestion = function (text) {
    document.getElementById('searchInput').value = text;
    document.getElementById('autocompleteBox').classList.remove('open');
    TaniState.currentPage = 1;
    loadProducts(false);
};

window.getCatalogMutations = function () {
    try { return JSON.parse(localStorage.getItem('taniniaga_catalog_mutations') || '{}'); } catch (_) { return {}; }
};

window.saveCatalogMutation = function (id, patch) {
    const muts = getCatalogMutations();
    muts[id] = { ...(muts[id] || {}), ...patch };
    localStorage.setItem('taniniaga_catalog_mutations', JSON.stringify(muts));
};

window.loadProducts = async function (forceApi = true) {
    const sub = document.getElementById('filterSubcategory')?.value || TaniState.subcategory;
    const prov = document.getElementById('filterProvince')?.value;
    const cond = document.getElementById('filterCondition')?.value;
    const ship = document.getElementById('filterShipping')?.value;
    const minP = Number(document.getElementById('filterMinPrice')?.value || 0);
    const maxP = Number(document.getElementById('filterMaxPrice')?.value || 0);
    const minR = Number(document.getElementById('filterRating')?.value || 0);
    const sort = document.getElementById('filterSort')?.value || 'latest';
    const inStock = document.getElementById('filterInStock')?.checked;
    const search = (document.getElementById('searchInput')?.value || '').trim().toLowerCase();

    try {
        if (forceApi || !TaniState.apiProducts) {
            const endpoint = TaniState.token && TaniState.abilities.includes('products:read')
                ? '/api/products'
                : '/api/catalog';
            const res = await api(endpoint);
            TaniState.apiProducts = res.data || [];
        }
        if (!TaniState.proceduralProducts && typeof generateProceduralCatalog === 'function') {
            const agro = generateProceduralCatalog();
            const plantation = typeof generatePlantationCatalog === 'function' ? generatePlantationCatalog() : [];
            const fruits = typeof generateFruitCatalog === 'function' ? generateFruitCatalog() : [];
            const seeds = typeof generateSeedAndSaplingCatalog === 'function' ? generateSeedAndSaplingCatalog() : [];
            TaniState.proceduralProducts = [...agro, ...plantation, ...fruits, ...seeds];
        }

        const muts = getCatalogMutations();
        const nowMs = Date.now();
        const merged = [...(TaniState.apiProducts || []), ...(TaniState.proceduralProducts || [])]
            .map(p => (muts[p.id] ? { ...p, ...muts[p.id] } : p))
            .filter(p => !p.deleted && (!p.expiry_date || new Date(p.expiry_date).getTime() > nowMs));

        TaniState.allCatalogProducts = merged;

        let filtered = merged.filter(p => {
            if (TaniState.category && p.category !== TaniState.category) return false;
            if (sub && p.subcategory !== sub) return false;
            if (prov && p.province !== prov) return false;
            if (cond && p.condition !== cond) return false;
            if (ship && p.shipping_type !== ship) return false;
            if (minP > 0 && p.price < minP) return false;
            if (maxP > 0 && p.price > maxP) return false;
            if (minR > 0 && (p.average_rating || 0) < minR) return false;
            if (inStock && p.stock <= 0) return false;
            if (TaniState.flashSaleOnly && !p.is_flash_sale) return false;
            if (TaniState.sellerFilter && Number(p.seller?.id || p.user_id) !== Number(TaniState.sellerFilter.id)) return false;
            if (search && !`${p.name} ${p.description || ''} ${p.sku || ''} ${p.location || ''}`.toLowerCase().includes(search)) return false;
            return true;
        });

        filtered.sort((a, b) => {
            if (sort === 'price_asc') return a.price - b.price;
            if (sort === 'price_desc') return b.price - a.price;
            if (sort === 'stock_desc') return b.stock - a.stock;
            return b.id - a.id;
        });

        TaniState.filteredProducts = filtered;
        TaniState.pageSize = TaniState.pageSize || 24;
        const totalPages = Math.max(1, Math.ceil(filtered.length / TaniState.pageSize));
        TaniState.currentPage = Math.min(Math.max(1, TaniState.currentPage || 1), totalPages);
        const start = (TaniState.currentPage - 1) * TaniState.pageSize;
        TaniState.products = filtered.slice(start, start + TaniState.pageSize);

        renderProducts();
        renderCatalogPagination();

        if (!TaniState.latestArrivals?.length) {
            TaniState.latestArrivals = [...merged].sort((a, b) => b.id - a.id).slice(0, 6);
            renderNewArrivalShowcase();
        }
    } catch (e) {
        showAlert(e.message, 'error');
    }
};

window.setPageSize = function (size) {
    TaniState.pageSize = Number(size) || 24;
    TaniState.currentPage = 1;
    loadProducts(false);
};

window.goToCatalogPage = function (page) {
    TaniState.currentPage = page;
    loadProducts(false);
    document.getElementById('productGrid')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

window.renderCatalogPagination = function () {
    const el = document.getElementById('catalogPagination');
    if (!el) return;
    const total = (TaniState.filteredProducts || []).length;
    const size = TaniState.pageSize || 24;
    const page = TaniState.currentPage || 1;
    const totalPages = Math.max(1, Math.ceil(total / size));
    const start = total ? (page - 1) * size + 1 : 0;
    const end = Math.min(total, page * size);

    const pages = [];
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || Math.abs(i - page) <= 2) {
            pages.push(i);
        } else if (pages[pages.length - 1] !== '...') {
            pages.push('...');
        }
    }

    el.innerHTML = `
        <div class="tabular" style="font-size:0.82rem; color:var(--muted);">Menampilkan <strong>${start}–${end}</strong> dari <strong>${total}</strong> produk</div>
        <div class="pagination-pages">
            <button type="button" class="btn btn-sm" ${page <= 1 ? 'disabled' : ''} onclick="goToCatalogPage(${page - 1})">‹</button>
            ${pages.map(p => p === '...' ? '<span style="color:var(--muted);padding:0 4px;">...</span>' : `<button type="button" class="btn btn-sm ${p === page ? 'active-page' : ''}" onclick="goToCatalogPage(${p})">${p}</button>`).join('')}
            <button type="button" class="btn btn-sm" ${page >= totalPages ? 'disabled' : ''} onclick="goToCatalogPage(${page + 1})">›</button>
        </div>
        <div style="display:flex;align-items:center;gap:6px;font-size:0.8rem;">
            <span style="color:var(--muted);">Per halaman:</span>
            <select style="width:auto;padding:4px 8px;" onchange="setPageSize(this.value)">
                <option value="24" ${size === 24 ? 'selected' : ''}>24</option>
                <option value="48" ${size === 48 ? 'selected' : ''}>48</option>
                <option value="96" ${size === 96 ? 'selected' : ''}>96</option>
            </select>
        </div>
    `;
};

window.renderProducts = function () {
    const grid = document.getElementById('productGrid');
    if (!TaniState.products.length) {
        grid.innerHTML = '<div class="card"><p class="desc">Tidak ada produk yang cocok dengan filter ini.</p></div>';
        return;
    }

    grid.innerHTML = TaniState.products.map(p => {
        const isAlat = p.category === 'alat_pertanian' || p.category === 'alat_perkebunan';
        const catMap = {
            alat_pertanian: 'Alat Tani',
            hasil_pertanian: 'Hasil Panen',
            alat_perkebunan: 'Alat Kebun',
            hasil_perkebunan: 'Hasil Kebun',
            buah_buahan: 'Buah Segar',
            benih_bibit: 'Benih & Bibit',
        };
        const catLabel = catMap[p.category] || 'Produk';
        const shipMap = {
            dump_fuso: `${TaniIcons.truck()} Dump/Fuso`,
            kargo_udara: 'Kargo Udara',
            kargo_truk: `${TaniIcons.truck()} Kargo`,
            cold_chain: `${TaniIcons.bolt()} Cold Chain`,
            kargo_pendingin: `${TaniIcons.truck()} Truk Pendingin`,
            peti_kayu_bibit: 'Peti Kayu Bibit',
        };
        const shipBadge = shipMap[p.shipping_type] || `${TaniIcons.bolt()} Instan`;
        const canManage = TaniState.user && (TaniState.user.role === 'admin' || TaniState.user.id === p.user_id);
        const canEdit = canManage && TaniState.abilities.includes('products:update');
        const canDelete = canManage && TaniState.abilities.includes('products:delete');
        const canBuy = Boolean(TaniState.token) && p.stock > 0;
        const isWish = TaniState.wishlistIds.has(p.id);
        const hasDisc = p.discount_percent > 0 && p.original_price > p.price;

        return `
        <article class="card" onclick="openDetailModal(${p.id})">
            <div class="card-img-wrap">
                <img class="card-img" src="${escapeHtml(p.image || resolveProductImage(p))}" onerror="onProductImgError(this, '${escapeHtml(p.category)}')" alt="${escapeHtml(p.name)}">
                ${canBuy ? `<button class="btn btn-primary btn-sm quick-add-btn" onclick="event.stopPropagation(); addToCart(${p.id})">+ Keranjang</button>` : ''}
            </div>
            <div class="card-top">
                <span class="badge ${isAlat ? 'badge-alat' : 'badge-hasil'}">${catLabel}</span>
                <div class="badge-group">
                    ${p.is_flash_sale ? `<span class="badge badge-amber">FLASH</span>` : ''}
                    ${hasDisc ? `<span class="badge btn-danger tabular">-${p.discount_percent}%</span>` : ''}
                    <span class="badge badge-cond badge-icon">${shipBadge}</span>
                </div>
            </div>
            <h3>${escapeHtml(p.name)}</h3>
            <p class="desc">${escapeHtml(p.description || '-')}</p>
            <div class="price tabular">
                ${rupiah(p.price)} <small class="unit-muted">/ ${escapeHtml(p.unit)}</small>
                ${hasDisc ? `<div class="orig-price-strike">${rupiah(p.original_price)}</div>` : ''}
            </div>
            <div class="meta tabular">
                <span>Stok: <strong>${p.stock}</strong> &bull; Terjual ${p.sold_count || 0}</span>
                <span class="badge-icon">${TaniIcons.pin()} ${escapeHtml(p.province || p.location || 'Indonesia')}</span>
            </div>
            <div class="meta">
                <span class="card-store-link" onclick="event.stopPropagation(); filterBySeller(${p.seller?.id}, '${escapeHtml(p.seller?.store_name || p.seller?.name || '')}')">
                    ${TaniIcons.store()} ${escapeHtml(p.seller?.store_name || p.seller?.name || '-')} ${p.seller?.store_verified ? '<span class="badge badge-verified">Official</span>' : ''}
                </span>
                <span class="tabular badge-icon">${TaniIcons.star()} ${p.reviews_count ? `${p.average_rating} (${p.reviews_count})` : 'Baru'}</span>
            </div>
            <div class="card-actions" onclick="event.stopPropagation()">
                ${canBuy ? `<button class="btn btn-primary btn-sm" onclick="addToCart(${p.id})">+ Keranjang</button>` : ''}
                ${TaniState.token && p.user_id !== TaniState.user?.id ? `<button class="btn btn-sm" onclick="openRfqModal(${p.id}, ${p.user_id}, '${escapeHtml(p.name)}')">Nego</button>` : ''}
                ${TaniState.token ? `<button class="btn btn-sm" onclick="toggleWishlist(${p.id})" aria-label="Favorit">${TaniIcons.heart(isWish)}</button>` : ''}
                ${canEdit ? `<button class="btn btn-sm" onclick="openProductModal(${p.id})">Edit</button>` : ''}
                ${canDelete ? `<button class="btn btn-danger btn-sm" onclick="deleteProduct(${p.id})">Hapus</button>` : ''}
            </div>
        </article>`;
    }).join('');
};

window.openDetailModal = async function (id) {
    let p = TaniState.products.find(x => x.id === id) || TaniState.allCatalogProducts?.find(x => x.id === id);
    if (!p && TaniState.token) {
        try { p = (await api(`/api/products/${id}`)).data; } catch (_) {}
    }
    if (!p) return showAlert('Detail produk tidak ditemukan.', 'error');

    const variants = Array.isArray(p.variants) && p.variants.length ? p.variants : [];
    const tiers = Array.isArray(p.wholesale_tiers) && p.wholesale_tiers.length ? p.wholesale_tiers : [];
    const canBuy = Boolean(TaniState.token) && p.stock > 0;

    document.getElementById('detailTitle').textContent = p.name;
    document.getElementById('detailBody').innerHTML = `
        <div class="pdp-zoom-wrap" style="height:200px;">
            <img class="card-img" src="${escapeHtml(p.image || resolveProductImage(p))}" onerror="onProductImgError(this, '${escapeHtml(p.category)}')" alt="${escapeHtml(p.name)}">
        </div>
        <div class="card-top">
            <span class="badge ${p.category === 'alat_pertanian' ? 'badge-alat' : 'badge-hasil'}">${p.category === 'alat_pertanian' ? 'Alat Pertanian' : 'Hasil Pertanian'}</span>
            <span>${p.seller?.store_verified ? '<span class="badge badge-verified">✓ Toko Terverifikasi</span>' : ''}</span>
            <span class="badge badge-cond">${p.shipping_type === 'kargo_truk' ? '🚛 Kargo Truk (' + p.weight_kg + ' kg)' : '⚡ Reguler / Instan'}</span>
        </div>
        <div class="price">${rupiah(p.price)} <small style="font-weight:400;color:var(--muted);">/ ${escapeHtml(p.unit)}</small></div>
        ${variants.length ? `<div class="form-group"><label>Pilih Varian</label><select id="pdpVariant">${variants.map(v => `<option value="${escapeHtml(v)}">${escapeHtml(v)}</option>`).join('')}</select></div>` : ''}
        ${tiers.length ? `
            <div style="padding:10px 12px; border-radius:14px; background:rgba(34,197,94,0.14); border:1px solid rgba(134,239,172,0.35); font-size:0.8rem; display:flex; flex-direction:column; gap:6px;">
                <strong>🏷️ Harga Grosir Bertingkat &amp; Kalkulator:</strong>
                ${tiers.map(t => `<div>• Beli ≥ ${t.min_qty} ${escapeHtml(p.unit)} → <strong class="tabular">${rupiah(t.price)}</strong> / ${escapeHtml(p.unit)}</div>`).join('')}
                <div style="display:flex; align-items:center; gap:8px; margin-top:4px; flex-wrap:wrap;">
                    <label style="font-size:0.78rem; color:var(--muted);">Simulasi Qty:</label>
                    <input type="number" id="pdpCalcQty" min="1" value="1" style="width:86px; padding:5px 8px;" oninput="updateWholesalePreview(${p.id})">
                    <span id="pdpCalcResult" class="tabular" style="font-weight:700; color:#86EFAC;">${rupiah(p.price)} / ${escapeHtml(p.unit)} (Total: ${rupiah(p.price)})</span>
                </div>
            </div>` : ''}
        <p style="color:var(--muted); font-size:0.86rem;">${escapeHtml(p.description || '-')}</p>
        <div class="meta"><span>Stok: <strong>${p.stock}</strong> • Terjual ${p.sold_count || 0}</span><span>📍 ${escapeHtml(p.location || '-')} (${escapeHtml(p.province || '-')})</span></div>
        <div class="card-actions">
            ${canBuy ? `<button class="btn btn-accent" onclick="addToCart(${p.id}); closeModal('detailModal')">+ Keranjang</button>` : ''}
            ${canBuy ? `<button class="btn btn-primary" onclick="buyNow(${p.id})">⚡ Beli Langsung</button>` : ''}
            ${TaniState.token && p.user_id !== TaniState.user?.id ? `<button class="btn" onclick="openRfqModal(${p.id}, ${p.user_id}, '${escapeHtml(p.name)}')">💬 Nego / RFQ</button>` : ''}
            <button class="btn" onclick="navigator.clipboard?.writeText(location.href); showAlert('Link produk disalin!')">🔗 Bagikan</button>
        </div>
        <div id="detailReviews" style="margin-top:8px; padding-top:8px; border-top:1px solid rgba(255,255,255,0.16); font-size:0.82rem;">Memuat ulasan...</div>
        <div id="detailQuestions" style="margin-top:8px; padding-top:8px; border-top:1px solid rgba(255,255,255,0.16); font-size:0.82rem;">Memuat diskusi...</div>
    `;
    document.getElementById('detailModal').classList.add('open');

    if (p.is_procedural) {
        document.getElementById('detailReviews').innerHTML = `<div style="font-weight:700;margin-bottom:4px;">⭐ ${p.average_rating}/5 (${p.reviews_count} ulasan toko)</div><span style="color:var(--muted);">SKU: ${escapeHtml(p.sku || '-')} • Produk Katalog Mitra</span>`;
        document.getElementById('detailQuestions').innerHTML = '<span style="color:var(--muted);">Gunakan tombol Nego / RFQ untuk bertanya ke toko mitra.</span>';
        return;
    }

    try {
        const [rev, qRes] = await Promise.all([api(`/api/products/${p.id}/reviews`), api(`/api/products/${p.id}/questions`)]);
        const list = rev.data || [];
        document.getElementById('detailReviews').innerHTML = list.length
            ? `<div style="font-weight:700;margin-bottom:4px;">⭐ ${rev.average_rating}/5 (${rev.reviews_count} ulasan)</div>` + list.map(r => `<div style="padding:4px 0;"><strong>${escapeHtml(r.user?.name || '-')}</strong> ${'⭐'.repeat(r.rating)}<div style="color:var(--muted);">${escapeHtml(r.comment || '')}</div></div>`).join('')
            : '<span style="color:var(--muted);">Belum ada ulasan.</span>';

        const qList = qRes.data || [];
        document.getElementById('detailQuestions').innerHTML =
            `<div style="font-weight:700;margin-bottom:4px;">💬 Diskusi Produk (${qList.length})</div>` +
            qList.map(q => `<div style="padding:4px 0;"><strong>${escapeHtml(q.user?.name || '-')}:</strong> ${escapeHtml(q.message)}</div>`).join('') +
            (TaniState.token ? `<form onsubmit="submitQuestion(event, ${p.id})" style="display:flex;gap:6px;margin-top:6px;"><input id="qInput" type="text" required placeholder="Tanya penjual..."><button class="btn btn-sm btn-primary">Kirim</button></form>` : '');
    } catch (_) {}
};

window.buyNow = async function (productId) {
    await addToCart(productId);
    closeModal('detailModal');
    openCartModal();
};

window.submitQuestion = async function (e, productId) {
    e.preventDefault();
    const input = document.getElementById('qInput');
    if (!input?.value.trim()) return;
    try {
        await api(`/api/products/${productId}/questions`, { method: 'POST', body: JSON.stringify({ message: input.value.trim() }) });
        openDetailModal(productId);
        showAlert('Pesan diskusi terkirim!');
    } catch (err) { showAlert(err.message, 'error'); }
};

window.loadWishlist = async function () {
    if (!TaniState.token) return;
    try {
        const res = await api('/api/wishlist');
        TaniState.wishlistItems = res.data || [];
        TaniState.wishlistIds = new Set(res.product_ids || []);
        document.getElementById('wishCount').textContent = TaniState.wishlistIds.size;
        renderProducts();
    } catch (_) {}
};

window.toggleWishlist = async function (productId) {
    try {
        const res = await api('/api/wishlist/toggle', { method: 'POST', body: JSON.stringify({ product_id: productId }) });
        await loadWishlist();
        showAlert(res.message);
    } catch (err) { showAlert(err.message, 'error'); }
};

window.openWishlistModal = function () {
    const list = document.getElementById('wishlistList');
    const items = TaniState.wishlistItems || [];
    list.innerHTML = items.length
        ? items.map(w => `<div class="cart-item-row"><img src="${escapeHtml(w.product?.image || defaultProdImg)}" alt=""><div style="flex:1;"><div style="font-weight:600;">${escapeHtml(w.product?.name || '-')}</div><div style="color:var(--gold);font-size:0.82rem;">${rupiah(w.product?.price || 0)}</div></div><button class="btn btn-accent btn-sm" onclick="addToCart(${w.product_id})">+ Keranjang</button><button class="btn btn-danger btn-sm" onclick="toggleWishlist(${w.product_id}).then(openWishlistModal)">✕</button></div>`).join('')
        : '<p style="color:var(--muted);">Belum ada produk favorit.</p>';
    document.getElementById('wishlistModal').classList.add('open');
};

window.filterBySeller = function (sellerId, sellerName) {
    if (!sellerId) return;
    TaniState.sellerFilter = { id: sellerId, name: sellerName };
    document.getElementById('storeBanner').style.display = 'flex';
    document.getElementById('storeBannerText').textContent = `🏪 Etalase Toko: ${sellerName}`;
    loadProducts();
};

window.clearSellerFilter = function () {
    TaniState.sellerFilter = null;
    document.getElementById('storeBanner').style.display = 'none';
    loadProducts();
};

window.toggleHarvestFields = function () {
    const isHasil = document.getElementById('prodCategory')?.value === 'hasil_pertanian';
    const box = document.getElementById('harvestShelfFields');
    if (box) box.style.display = isHasil ? 'block' : 'none';
};

window.setShelfPreset = function (days) {
    const el = document.getElementById('prodShelfLifeDays');
    if (el) el.value = days;
};

window.openProductModal = function (id = null) {
    const p = id ? (TaniState.products.find(x => x.id === id) || TaniState.allCatalogProducts?.find(x => x.id === id)) : null;
    document.getElementById('productModalTitle').textContent = p ? 'Edit Produk' : 'Tambah Produk';
    document.getElementById('prodId').value = p ? p.id : '';
    document.getElementById('prodName').value = p ? p.name : '';
    document.getElementById('prodCategory').value = p ? p.category : 'alat_pertanian';
    document.getElementById('prodSubcategory').value = p?.subcategory || 'alat_berat';
    document.getElementById('prodCondition').value = p?.condition || 'baru';
    document.getElementById('prodPrice').value = p ? p.price : '';
    document.getElementById('prodOriginalPrice').value = p?.original_price || '';
    document.getElementById('prodStock').value = p ? p.stock : '';
    document.getElementById('prodUnit').value = p ? p.unit : 'unit';
    document.getElementById('prodLocation').value = p?.location || '';
    document.getElementById('prodImageUrl').value = p?.image || '';
    document.getElementById('prodImageFile').value = '';
    document.getElementById('prodDesc').value = p?.description || '';

    const defaultNow = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16);
    const harvEl = document.getElementById('prodHarvestDate');
    if (harvEl) harvEl.value = p?.harvest_date ? new Date(p.harvest_date).toISOString().slice(0, 16) : defaultNow;
    const storEl = document.getElementById('prodStorageCondition');
    if (storEl) storEl.value = p?.storage_condition || 'suhu_ruang';
    const daysEl = document.getElementById('prodShelfLifeDays');
    if (daysEl) daysEl.value = p?.shelf_life_days || 7;
    const batchEl = document.getElementById('prodBatchCode');
    if (batchEl) batchEl.value = p?.batch_code || '';
    toggleHarvestFields();

    document.getElementById('productModal').classList.add('open');
};

window.submitProduct = async function (e) {
    e.preventDefault();
    const id = document.getElementById('prodId').value;
    const category = document.getElementById('prodCategory').value;
    const fd = new FormData();
    if (id) fd.append('_method', 'PUT');
    fd.append('name', document.getElementById('prodName').value);
    fd.append('category', category);
    fd.append('subcategory', document.getElementById('prodSubcategory').value);
    fd.append('condition', document.getElementById('prodCondition').value);
    fd.append('price', document.getElementById('prodPrice').value);
    const origP = document.getElementById('prodOriginalPrice').value;
    if (origP) fd.append('original_price', origP);
    fd.append('stock', document.getElementById('prodStock').value);
    fd.append('unit', document.getElementById('prodUnit').value);
    fd.append('location', document.getElementById('prodLocation').value);
    fd.append('description', document.getElementById('prodDesc').value);
    if (category === 'hasil_pertanian') {
        const hd = document.getElementById('prodHarvestDate')?.value;
        const sd = document.getElementById('prodShelfLifeDays')?.value;
        const sc = document.getElementById('prodStorageCondition')?.value;
        const bc = document.getElementById('prodBatchCode')?.value.trim();
        if (hd) fd.append('harvest_date', hd);
        if (sd) fd.append('shelf_life_days', sd);
        if (sc) fd.append('storage_condition', sc);
        if (bc) fd.append('batch_code', bc);
    }
    const imgUrl = document.getElementById('prodImageUrl').value.trim();
    if (imgUrl) fd.append('image', imgUrl);
    const imgFile = document.getElementById('prodImageFile').files[0];
    if (imgFile) fd.append('image_file', imgFile);
    try {
        await api(id ? `/api/products/${id}` : '/api/products', { method: 'POST', body: fd });
        closeModal('productModal');
        await loadProducts(true);
        await refreshNewArrivals();
        showAlert(id ? 'Produk diperbarui.' : 'Produk ditambahkan.');
    } catch (err) { showAlert(err.message, 'error'); }
};

window.deleteProduct = async function (id) {
    if (!confirm('Hapus produk ini?')) return;
    try {
        await api(`/api/products/${id}`, { method: 'DELETE' });
        await loadProducts();
        await refreshNewArrivals();
        showAlert('Produk dihapus.');
    } catch (err) { showAlert(err.message, 'error'); }
};

window.updateWholesalePreview = function (productId) {
    const p = TaniState.products.find(x => x.id === productId) || TaniState.allCatalogProducts?.find(x => x.id === productId);
    const qtyEl = document.getElementById('pdpCalcQty');
    const outEl = document.getElementById('pdpCalcResult');
    if (!p || !qtyEl || !outEl) return;

    const qty = Math.max(1, parseInt(qtyEl.value || '1', 10));
    let unitPrice = p.price;
    const tiers = Array.isArray(p.wholesale_tiers) ? p.wholesale_tiers : [];
    tiers.forEach(t => {
        if (qty >= Number(t.min_qty) && Number(t.price) < unitPrice) {
            unitPrice = Number(t.price);
        }
    });
    outEl.textContent = `${rupiah(unitPrice)} / ${p.unit} (Total: ${rupiah(unitPrice * qty)})`;
};

const heroCarouselState = { index: 0, timer: null, paused: false, count: 0 };

window.refreshNewArrivals = async function () {
    const endpoint = TaniState.token && TaniState.abilities.includes('products:read')
        ? '/api/products?sort=latest'
        : '/api/catalog?sort=latest';
    try {
        const res = await api(endpoint);
        TaniState.latestArrivals = (res.data || []).sort((a, b) => b.id - a.id).slice(0, 6);
        renderNewArrivalShowcase();
    } catch (_) {}
};

window.renderNewArrivalShowcase = function () {
    const arrivals = TaniState.latestArrivals || [];
    if (!arrivals.length) return;

    const tickerTrack = document.getElementById('newArrivalTickerTrack');
    if (tickerTrack) {
        const loopItems = [...arrivals, ...arrivals];
        tickerTrack.innerHTML = loopItems.map(p => `
            <button type="button" class="marquee-item" onclick="openDetailModal(${p.id})">
                <img src="${escapeHtml(p.image || resolveProductImage(p))}" onerror="onProductImgError(this, '${escapeHtml(p.category)}')" alt="${escapeHtml(p.name)}">
                <span>${escapeHtml(p.name)}</span>
                <strong class="tabular" style="color:#86EFAC;">${rupiah(p.price)}</strong>
                <span class="marquee-item-tag">BARU</span>
            </button>
        `).join('');
    }

    const slides = arrivals.slice(0, 4);
    heroCarouselState.count = slides.length;
    heroCarouselState.index = 0;

    const viewport = document.getElementById('heroSlidesViewport');
    const dots = document.getElementById('heroCarouselDots');
    if (!viewport || !dots) return;

    viewport.innerHTML = slides.map((p, idx) => `
        <div class="hero-slide ${idx === 0 ? 'is-active' : ''}" data-slide-idx="${idx}">
            <div style="min-width:0;">
                <span class="badge-new-arrival">PRODUK TERBARU</span>
                <h2 class="hero-slide-title">${escapeHtml(p.name)}</h2>
                <p class="hero-slide-desc">${escapeHtml(p.description || '-')}</p>
                <div class="hero-slide-cta">
                    <span class="tabular hero-slide-price">${rupiah(p.price)} <small class="unit-muted">/ ${escapeHtml(p.unit)}</small></span>
                    <button type="button" class="btn btn-primary btn-sm" onclick="openDetailModal(${p.id})">Lihat Produk Baru &rarr;</button>
                </div>
            </div>
            <img class="hero-slide-thumb" src="${escapeHtml(p.image || resolveProductImage(p))}" onerror="onProductImgError(this, '${escapeHtml(p.category)}')" alt="${escapeHtml(p.name)}" onclick="openDetailModal(${p.id})">
        </div>
    `).join('');

    dots.innerHTML = slides.map((_, idx) => `
        <button type="button" class="hero-dot ${idx === 0 ? 'active' : ''}" onclick="goToHeroSlide(${idx})" aria-label="Slide ${idx + 1}"></button>
    `).join('');

    startHeroCarouselTimer();
};

function startHeroCarouselTimer() {
    clearInterval(heroCarouselState.timer);
    if (heroCarouselState.count <= 1) return;
    heroCarouselState.timer = setInterval(() => {
        if (!heroCarouselState.paused) stepHeroSlide(1);
    }, 4500);
}

window.pauseHeroCarousel = function () { heroCarouselState.paused = true; };
window.resumeHeroCarousel = function () { heroCarouselState.paused = false; };

window.stepHeroSlide = function (delta) {
    if (heroCarouselState.count <= 1) return;
    const nextIdx = (heroCarouselState.index + delta + heroCarouselState.count) % heroCarouselState.count;
    goToHeroSlide(nextIdx, delta >= 0);
};

window.goToHeroSlide = function (nextIdx, rightward = true) {
    const slides = document.querySelectorAll('#heroSlidesViewport .hero-slide');
    const dots = document.querySelectorAll('#heroCarouselDots .hero-dot');
    if (!slides.length || nextIdx === heroCarouselState.index) return;

    const prevSlide = slides[heroCarouselState.index];
    const nextSlide = slides[nextIdx];

    slides.forEach(s => s.classList.remove('is-exit-right'));

    nextSlide.style.transition = 'none';
    nextSlide.style.transform = rightward ? 'translate3d(-100%, 0, 0)' : 'translate3d(100%, 0, 0)';
    nextSlide.classList.remove('is-active');
    void nextSlide.offsetWidth;

    nextSlide.style.transition = '';
    nextSlide.style.transform = '';
    if (prevSlide) {
        prevSlide.classList.remove('is-active');
        if (rightward) prevSlide.classList.add('is-exit-right');
    }
    nextSlide.classList.add('is-active');

    dots.forEach((d, idx) => d.classList.toggle('active', idx === nextIdx));
    heroCarouselState.index = nextIdx;
    startHeroCarouselTimer();
};
