/**
 * Real-Time Harvest Shelf-Life & Expiration Tracker Engine
 * 1-second precision ticker with 4-zone risk classification and 1-click mitigation.
 */
(function () {
    let expiryInterval = null;
    let activeZoneFilter = 'all';
    let trackedBatches = [];

    window.classifyShelfLife = function (p, nowMs = Date.now()) {
        if (!p.expiry_date) return null;
        const expMs = new Date(p.expiry_date).getTime();
        const harvMs = p.harvest_date ? new Date(p.harvest_date).getTime() : (expMs - (p.shelf_life_days || 7) * 86400000);
        const remainingMs = expMs - nowMs;
        const totalMs = Math.max(1, expMs - harvMs);
        const healthPct = Math.max(0, Math.min(100, Math.round((remainingMs / totalMs) * 100)));

        let zone = 'safe';
        let label = 'AMAN';
        let color = '#10B981';
        if (remainingMs <= 0) {
            zone = 'expired';
            label = 'EXPIRED';
            color = '#991B1B';
        } else if (remainingMs <= 72 * 3600 * 1000) {
            zone = 'critical';
            label = 'KRITIS < 72 JAM';
            color = '#EF4444';
        } else if (remainingMs <= 7 * 24 * 3600 * 1000) {
            zone = 'warning';
            label = 'WASPADA';
            color = '#F59E0B';
        }

        return { expMs, harvMs, remainingMs, healthPct, zone, label, color };
    };

    window.formatShelfCountdown = function (remainingMs) {
        if (remainingMs <= 0) return 'KEDALUWARSA';
        const totalSec = Math.floor(remainingMs / 1000);
        const days = Math.floor(totalSec / 86400);
        const hours = Math.floor((totalSec % 86400) / 3600);
        const mins = Math.floor((totalSec % 3600) / 60);
        const secs = totalSec % 60;
        const pad = n => String(n).padStart(2, '0');

        if (remainingMs > 72 * 3600 * 1000) {
            return `Sisa ${days} Hari ${hours} Jam`;
        }
        return `${pad(days)} Hari : ${pad(hours)} Jam : ${pad(mins)} Menit : ${pad(secs)} Detik`;
    };

    window.useRealTimeExpiry = function () {
        clearInterval(expiryInterval);
        expiryInterval = setInterval(() => {
            const modal = document.getElementById('reportsModal');
            if (!modal || !modal.classList.contains('open')) return;

            const nowMs = Date.now();
            trackedBatches.forEach(p => {
                const info = classifyShelfLife(p, nowMs);
                if (!info) return;
                const cdEl = document.querySelector(`[data-expiry-cd="${p.id}"]`);
                const barEl = document.querySelector(`[data-expiry-bar="${p.id}"]`);
                if (cdEl) {
                    cdEl.textContent = formatShelfCountdown(info.remainingMs);
                    cdEl.classList.toggle('pulse-critical', info.zone === 'critical');
                }
                if (barEl) {
                    barEl.style.width = `${info.healthPct}%`;
                    barEl.style.background = info.color;
                }
            });
        }, 1000);
    };

    window.setShelfZoneFilter = function (zone) {
        activeZoneFilter = zone;
        renderShelfLifeTracker();
    };

    window.loadShelfLifeTracker = async function () {
        let items = [];
        try {
            const sellerId = TaniState.user?.id || '';
            const res = await api(`/api/products?include_expired=1&category=hasil_pertanian${sellerId && TaniState.user?.role !== 'admin' ? `&seller_id=${sellerId}` : ''}`);
            items = (res.data || []).filter(p => p.expiry_date);
        } catch (_) {}

        if (!items.length && Array.isArray(TaniState.allCatalogProducts)) {
            items = TaniState.allCatalogProducts.filter(p => ['hasil_pertanian', 'hasil_perkebunan', 'buah_buahan'].includes(p.category) && p.expiry_date).slice(0, 16);
        }
        trackedBatches = items;
        renderShelfLifeTracker();
        useRealTimeExpiry();
    };

    window.renderShelfLifeTracker = function () {
        const alertEl = document.getElementById('shelfAlertBanner');
        const kpiEl = document.getElementById('shelfKpiGrid');
        const bodyEl = document.getElementById('shelfTrackerBody');
        if (!alertEl || !kpiEl || !bodyEl) return;

        const nowMs = Date.now();
        const classified = trackedBatches.map(p => ({ p, info: classifyShelfLife(p, nowMs) })).filter(x => x.info);

        const safeList = classified.filter(x => x.info.zone === 'safe');
        const warnList = classified.filter(x => x.info.zone === 'warning');
        const critList = classified.filter(x => x.info.zone === 'critical');
        const expList = classified.filter(x => x.info.zone === 'expired');

        const safeKg = safeList.reduce((s, x) => s + Number(x.p.stock || 0), 0);
        const critValue = critList.reduce((s, x) => s + Number(x.p.price || 0) * Number(x.p.stock || 0), 0);

        if (critList.length > 0) {
            alertEl.style.display = 'flex';
            alertEl.innerHTML = `
                <div>
                    <strong>PERINGATAN KRITIS (&lt; 72 JAM): ${critList.length} Batch Hasil Panen Mendekati Kedaluwarsa</strong>
                    <div style="font-size:0.78rem; color:#FECACA;">Potensi kerugian pascapanen jika tidak segera terjual: <strong class="tabular">${rupiah(critValue)}</strong></div>
                </div>
                <button type="button" class="btn btn-sm btn-danger" onclick="setShelfZoneFilter('critical')">Filter Kritis (${critList.length})</button>
            `;
        } else {
            alertEl.style.display = 'none';
        }

        kpiEl.innerHTML = `
            <div class="shelf-kpi-card" onclick="setShelfZoneFilter('safe')">
                <div class="shelf-kpi-label">Batch Segar (Aman)</div>
                <div class="shelf-kpi-val tabular" style="color:#10B981;">${safeList.length} SKU</div>
                <div class="shelf-kpi-sub tabular">${safeKg} unit/kg prima</div>
            </div>
            <div class="shelf-kpi-card" onclick="setShelfZoneFilter('warning')">
                <div class="shelf-kpi-label">Mendekati EXP (4–7 Hari)</div>
                <div class="shelf-kpi-val tabular" style="color:#F59E0B;">${warnList.length} Batch</div>
                <div class="shelf-kpi-sub">Segera promosikan</div>
            </div>
            <div class="shelf-kpi-card shelf-kpi-critical" onclick="setShelfZoneFilter('critical')">
                <div class="shelf-kpi-label">Kritis &lt; 72 Jam</div>
                <div class="shelf-kpi-val tabular" style="color:#FCA5A5;">${critList.length} Batch</div>
                <button type="button" class="btn btn-sm btn-danger" style="margin-top:4px;padding:2px 8px;font-size:0.68rem;">Lihat Semua</button>
            </div>
            <div class="shelf-kpi-card" onclick="setShelfZoneFilter('all')">
                <div class="shelf-kpi-label">Potensi Nilai Selamatkan</div>
                <div class="shelf-kpi-val tabular" style="color:#FDE68A;">${rupiah(critValue)}</div>
                <div class="shelf-kpi-sub">Klik untuk semua (${classified.length})</div>
            </div>
        `;

        const visible = activeZoneFilter === 'all'
            ? classified
            : classified.filter(x => x.info.zone === activeZoneFilter);

        if (!visible.length) {
            bodyEl.innerHTML = `<tr><td colspan="6" style="text-align:center;color:var(--muted);">Tidak ada batch pada filter zona ini.</td></tr>`;
            return;
        }

        const fmtDate = iso => iso ? new Date(iso).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';

        bodyEl.innerHTML = visible.map(({ p, info }) => `
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <img src="${escapeHtml(p.image || defaultProdImg)}" alt="" style="width:36px;height:36px;border-radius:8px;object-fit:cover;">
                        <div>
                            <div style="font-weight:700;font-size:0.8rem;">${escapeHtml(p.name)}</div>
                            <div style="font-size:0.7rem;color:var(--muted);">${escapeHtml(p.batch_code || 'BATCH-AUTO')} • ${escapeHtml(p.location || '-')}</div>
                        </div>
                    </div>
                </td>
                <td class="tabular"><strong>${p.stock}</strong> ${escapeHtml(p.unit)}</td>
                <td class="tabular" style="font-size:0.74rem;">
                    <div>Panen: ${fmtDate(p.harvest_date)}</div>
                    <div style="color:#FDE68A;">EXP: ${fmtDate(p.expiry_date)}</div>
                </td>
                <td style="min-width:190px;">
                    <div data-expiry-cd="${p.id}" class="tabular ${info.zone === 'critical' ? 'pulse-critical' : ''}" style="font-size:0.74rem;font-weight:700;margin-bottom:4px;">${formatShelfCountdown(info.remainingMs)}</div>
                    <div class="shelf-health-track"><div data-expiry-bar="${p.id}" class="shelf-health-fill" style="width:${info.healthPct}%;background:${info.color};"></div></div>
                </td>
                <td class="center"><span class="badge" style="background:${info.color}33;border:1px solid ${info.color};color:#fff;">${info.label}</span></td>
                <td>
                    <div style="display:flex;gap:4px;flex-wrap:wrap;">
                        ${info.zone !== 'expired' ? `<button type="button" class="btn btn-sm btn-accent" onclick="activateShelfFlashSale(${p.id})">Flash Sale (-25%)</button>` : ''}
                        ${info.zone !== 'expired' ? `<button type="button" class="btn btn-sm" onclick="broadcastToPengepul(${p.id})">Broadcast</button>` : ''}
                        <button type="button" class="btn btn-sm btn-danger" onclick="withdrawExpiredProduct(${p.id})">Tarik</button>
                    </div>
                </td>
            </tr>
        `).join('');
    };

    window.activateShelfFlashSale = async function (id) {
        const p = trackedBatches.find(x => x.id === id) || TaniState.allCatalogProducts?.find(x => x.id === id);
        if (!p) return;
        const discounted = Math.max(1000, Math.round(p.price * 0.75 / 500) * 500);
        const orig = p.original_price || p.price;
        const endIso = new Date(Date.now() + 24 * 3600 * 1000).toISOString();

        if (!p.is_procedural) {
            const fd = new FormData();
            fd.append('_method', 'PUT');
            fd.append('price', discounted);
            fd.append('original_price', orig);
            fd.append('is_flash_sale', '1');
            fd.append('flash_sale_end', endIso);
            try {
                await api(`/api/products/${id}`, { method: 'POST', body: fd });
            } catch (err) {
                return showAlert(err.message, 'error');
            }
        }
        saveCatalogMutation(id, { price: discounted, original_price: orig, is_flash_sale: true, flash_sale_end: endIso });
        await loadProducts();
        await loadShelfLifeTracker();
        showAlert(`⚡ Flash Sale -25% aktif untuk ${p.name}!`);
    };

    window.broadcastToPengepul = function (id) {
        const p = trackedBatches.find(x => x.id === id) || TaniState.allCatalogProducts?.find(x => x.id === id);
        if (!p) return;
        closeModal('reportsModal');
        if (typeof openChatModal === 'function') {
            openChatModal();
            setTimeout(() => {
                const msg = document.getElementById('chatMsgInput');
                const priceEl = document.getElementById('chatOfferPrice');
                const prodEl = document.getElementById('chatProdId');
                if (msg) msg.value = `[PENAWARAN PANEN SEGAR] ${p.name} (${p.batch_code || 'Batch Baru'}) tersedia ${p.stock} ${p.unit} dengan diskon khusus pengepul!`;
                if (priceEl) priceEl.value = Math.round(p.price * 0.8);
                if (prodEl) prodEl.value = p.is_procedural ? '' : p.id;
            }, 250);
        }
    };

    window.withdrawExpiredProduct = async function (id) {
        const p = trackedBatches.find(x => x.id === id);
        if (!confirm(`Tarik ${p?.name || 'produk'} dari etalase pembeli?`)) return;
        if (p && !p.is_procedural) {
            try { await api(`/api/products/${id}`, { method: 'DELETE' }); } catch (err) { return showAlert(err.message, 'error'); }
        }
        saveCatalogMutation(id, { deleted: true });
        await loadProducts();
        await loadShelfLifeTracker();
        showAlert('Produk berhasil ditarik dari etalase.');
    };
})();
