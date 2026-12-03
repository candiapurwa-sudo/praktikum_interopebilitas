window.toggleOrders = function () {
    document.getElementById('ordersModal').classList.add('open');
    loadOrders();
};

window.setOrderFilter = function (btn, status) {
    TaniState.orderStatusFilter = status;
    document.querySelectorAll('#orderFilterTabs .btn').forEach(b => b.classList.remove('btn-primary'));
    btn.classList.add('btn-primary');
    renderOrdersTable();
};

window.buildOrderTracker = function (status) {
    if (status === 'cancelled') return '<span class="badge btn-danger">Dibatalkan</span>';
    const steps = [
        { k: 'pending', l: 'Belum Dibayar' },
        { k: 'paid', l: 'Diproses' },
        { k: 'shipped', l: 'Dikirim' },
        { k: 'completed', l: 'Sudah Tiba' },
    ];
    const idx = steps.findIndex(s => s.k === status);
    return '<div class="order-tracker">' + steps.map((s, i) => `<span class="track-step ${i < idx ? 'done' : (i === idx ? 'current' : '')}">${s.l}</span>`).join('') + '</div>';
};

window.loadOrders = async function () {
    try {
        TaniState.orders = (await api('/api/orders')).data || [];
        renderOrdersTable();
    } catch (err) { showAlert(err.message, 'error'); }
};

window.renderOrdersTable = function () {
    const rows = TaniState.orderStatusFilter
        ? TaniState.orders.filter(o => o.status === TaniState.orderStatusFilter)
        : TaniState.orders;

    document.getElementById('ordersBody').innerHTML = rows.length
        ? rows.map(o => {
            const isBuyer = TaniState.user && TaniState.user.id === o.buyer_id;
            const isSellerOrAdmin = TaniState.user && (TaniState.user.role === 'admin' || TaniState.user.id === o.product?.user_id);
            const actions = [];
            if (isBuyer && o.status === 'pending' && o.payment?.reference_id) actions.push(`<button class="btn btn-sm btn-accent" onclick="simulateQrisPay('${escapeHtml(o.payment.reference_id)}')">Bayar QRIS</button>`);
            if (isBuyer && o.status === 'pending') actions.push(`<button class="btn btn-sm btn-danger" onclick="cancelOrder(${o.id})">Batalkan</button>`);
            if (isBuyer && o.status === 'shipped') actions.push(`<button class="btn btn-sm btn-primary" onclick="completeOrder(${o.id})">Sudah Tiba</button>`);
            if (isBuyer && ['shipped', 'completed'].includes(o.status) && !o.dispute) actions.push(`<button class="btn btn-sm btn-danger" onclick="openDisputeModal(${o.id})">Komplain</button>`);
            if (isBuyer && o.status === 'completed') {
                actions.push(o.review
                    ? `<span class="badge badge-cond">⭐ ${o.review.rating}/5</span>`
                    : `<button class="btn btn-sm btn-accent" onclick="openReviewModal(${o.id}, '${escapeHtml(o.product_name || o.product?.name || 'Produk')}')">⭐ Ulas</button>`);
            }
            if (isSellerOrAdmin && TaniState.abilities.includes('orders:update')) {
                if (o.status === 'pending') actions.push(`<button class="btn btn-sm btn-primary" onclick="markPaid(${o.id})">Proses</button>`);
                if (o.status === 'paid') actions.push(`<button class="btn btn-sm btn-accent" onclick="shipOrder(${o.id})">Kirim (+ Resi)</button>`);
            }
            const resiInfo = o.tracking_number ? `<div style="font-size:0.72rem;color:var(--muted);">📦 ${escapeHtml(o.courier || '')} • ${escapeHtml(o.tracking_number)}</div>` : '';
            const disputeInfo = o.dispute ? `<div style="font-size:0.72rem;color:#fca5a5;">⚖️ Komplain: ${escapeHtml(o.dispute.status)}</div>` : '';
            const dateStr = o.created_at ? new Date(o.created_at).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) : '-';
            return `
            <tr>
                <td>#${o.id}</td>
                <td style="font-size:0.74rem;color:var(--muted);">${escapeHtml(dateStr)}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:8px;cursor:pointer;" onclick="closeModal('ordersModal'); openDetailModal(${o.product_id})">
                        <img src="${escapeHtml(o.product?.image || defaultProdImg)}" alt="" style="width:34px;height:28px;border-radius:7px;object-fit:cover;flex-shrink:0;">
                        <div>
                            <div>${escapeHtml(o.product_name || o.product?.name || '-')}</div>
                            <small style="color:var(--muted);">${o.quantity}× • ${escapeHtml((o.payment_method || 'qris').toUpperCase())} • Escrow: ${escapeHtml(o.escrow_status || 'held')}</small>
                        </div>
                    </div>
                </td>
                <td>${escapeHtml(o.buyer?.name || '-')}</td>
                <td class="num"><strong>${rupiah(o.total_price)}</strong></td>
                <td class="center">${buildOrderTracker(o.status)}${resiInfo}${disputeInfo}</td>
                <td style="display:flex;gap:4px;flex-wrap:wrap;">${actions.length ? actions.join('') : '-'}</td>
            </tr>`;
        }).join('')
        : '<tr><td colspan="7">Belum ada riwayat transaksi.</td></tr>';
};

window.simulateQrisPay = async ref => {
    try {
        await api('/api/webhooks/payment', { method: 'POST', body: JSON.stringify({ reference_id: ref, idempotency_key: `sim_${ref}_${Date.now()}`, status: 'paid' }) });
        loadOrders();
        showAlert('Pembayaran QRIS terverifikasi!');
    } catch (err) { showAlert(err.message, 'error'); }
};

window.markPaid = async id => {
    try { await api(`/api/orders/${id}/status`, { method: 'PATCH', body: JSON.stringify({ status: 'paid' }) }); loadOrders(); showAlert('Pesanan diproses.'); }
    catch (err) { showAlert(err.message, 'error'); }
};

window.cancelOrder = async id => {
    if (!confirm('Batalkan pesanan ini? Stok akan dikembalikan.')) return;
    try { await api(`/api/orders/${id}/cancel`, { method: 'POST' }); loadOrders(); loadProducts(); showAlert('Pesanan dibatalkan.'); }
    catch (err) { showAlert(err.message, 'error'); }
};

window.completeOrder = async id => {
    try { await api(`/api/orders/${id}/complete`, { method: 'POST' }); loadOrders(); showAlert('Pesanan selesai & dana Escrow diteruskan ke penjual!'); }
    catch (err) { showAlert(err.message, 'error'); }
};

window.shipOrder = async id => {
    const courier = prompt('Nama Kurir:', 'Ekspedisi Kargo Truk Tani');
    if (!courier) return;
    const tracking = prompt('Nomor Resi:', 'TN-' + Math.floor(100000 + Math.random() * 900000));
    if (!tracking) return;
    try { await api(`/api/orders/${id}/status`, { method: 'PATCH', body: JSON.stringify({ status: 'shipped', courier, tracking_number: tracking }) }); loadOrders(); showAlert('Resi tersimpan!'); }
    catch (err) { showAlert(err.message, 'error'); }
};

// Dispute / Komplain
window.openDisputeModal = id => {
    document.getElementById('disputeOrderId').value = id;
    document.getElementById('disputeModal').classList.add('open');
};

window.submitDispute = async e => {
    e.preventDefault();
    const id = document.getElementById('disputeOrderId').value;
    try {
        await api(`/api/orders/${id}/dispute`, {
            method: 'POST',
            body: JSON.stringify({ reason: document.getElementById('disputeReason').value, description: document.getElementById('disputeDesc').value }),
        });
        closeModal('disputeModal');
        loadOrders();
        showAlert('Komplain dikirim ke Admin.');
    } catch (err) { showAlert(err.message, 'error'); }
};

// Review
window.openReviewModal = (id, name) => {
    document.getElementById('revOrderId').value = id;
    document.getElementById('revProdName').textContent = name;
    document.getElementById('revComment').value = '';
    setRating(5);
    document.getElementById('reviewModal').classList.add('open');
};

window.setRating = n => {
    document.getElementById('revRating').value = n;
    document.querySelectorAll('#starPicker .star-btn').forEach((b, i) => b.classList.toggle('active', i < n));
};

window.submitReview = async e => {
    e.preventDefault();
    try {
        await api(`/api/orders/${document.getElementById('revOrderId').value}/review`, {
            method: 'POST',
            body: JSON.stringify({ rating: Number(document.getElementById('revRating').value), comment: document.getElementById('revComment').value }),
        });
        closeModal('reviewModal');
        loadOrders();
        loadProducts();
        showAlert('Ulasan terkirim!');
    } catch (err) { showAlert(err.message, 'error'); }
};

// Live Chat & RFQ
window.openChatModal = async () => {
    document.getElementById('chatModal').classList.add('open');
    await loadChatPeers();
};

window.openRfqModal = async (productId, sellerId, productName) => {
    if (!TaniState.token) return openAuthModal();
    document.getElementById('chatModal').classList.add('open');
    document.getElementById('chatProdId').value = productId;
    document.getElementById('chatRfqBanner').textContent = `📦 Nego / RFQ Produk: ${productName}`;
    document.getElementById('chatRfqBanner').style.display = 'block';
    await loadChatPeers();
    await openChatThread(sellerId);
};

window.loadChatPeers = async () => {
    try {
        const res = await api('/api/chats');
        const peers = res.data || [];
        document.getElementById('chatPeers').innerHTML = peers.length
            ? peers.map(p => `<button class="btn btn-sm ${TaniState.activeChatPeerId === p.peer.id ? 'btn-primary' : ''}" onclick="openChatThread(${p.peer.id})">💬 ${escapeHtml(p.peer.store_name || p.peer.name)} ${p.unread_count ? `(${p.unread_count})` : ''}</button>`).join('')
            : '<span style="color:var(--muted);font-size:0.8rem;">Belum ada obrolan. Klik "Nego / RFQ" di produk untuk memulai chat.</span>';
        if (!TaniState.activeChatPeerId && peers.length) openChatThread(peers[0].peer.id);
    } catch (_) {}
};

window.openChatThread = async peerId => {
    TaniState.activeChatPeerId = peerId;
    try {
        const msgs = (await api(`/api/chats/${peerId}`)).data || [];
        document.getElementById('chatMessages').innerHTML = msgs.map(m => {
            const isMe = m.sender_id === TaniState.user?.id;
            const offerCard = m.offer_price
                ? `<div style="margin-top:4px;padding:6px;border-radius:10px;background:rgba(0,0,0,0.3);font-size:0.78rem;">
                    🏷️ <strong>Penawaran RFQ:</strong> ${m.offer_qty || 1}× @ ${rupiah(m.offer_price)} (<em>${escapeHtml(m.offer_status)}</em>)
                    ${!isMe && m.offer_status === 'pending' ? `<div style="margin-top:4px;display:flex;gap:4px;"><button class="btn btn-sm btn-primary" onclick="respondRfq(${m.id},'accepted')">Terima</button><button class="btn btn-sm btn-danger" onclick="respondRfq(${m.id},'rejected')">Tolak</button></div>` : ''}
                  </div>` : '';
            return `<div class="chat-bubble ${isMe ? 'chat-me' : 'chat-peer'}"><small style="color:var(--muted);">${escapeHtml(m.sender?.name || '-')}</small><div>${escapeHtml(m.message)}</div>${offerCard}</div>`;
        }).join('');
    } catch (_) {}
};

window.sendChatMessage = async e => {
    e.preventDefault();
    if (!TaniState.activeChatPeerId) return showAlert('Pilih penerima obrolan terlebih dahulu.', 'error');
    const offerPrice = document.getElementById('chatOfferPrice').value;
    const offerQty = document.getElementById('chatOfferQty').value;
    const prodId = document.getElementById('chatProdId').value;
    try {
        await api('/api/chats', {
            method: 'POST',
            body: JSON.stringify({
                receiver_id: TaniState.activeChatPeerId,
                product_id: prodId ? Number(prodId) : null,
                message: document.getElementById('chatMsgInput').value,
                offer_price: offerPrice ? Number(offerPrice) : null,
                offer_qty: offerQty ? Number(offerQty) : null,
            }),
        });
        document.getElementById('chatMsgInput').value = '';
        document.getElementById('chatOfferPrice').value = '';
        document.getElementById('chatOfferQty').value = '';
        await openChatThread(TaniState.activeChatPeerId);
    } catch (err) { showAlert(err.message, 'error'); }
};

window.respondRfq = async (id, offer_status) => {
    try {
        await api(`/api/chats/${id}/offer`, { method: 'PATCH', body: JSON.stringify({ offer_status }) });
        await openChatThread(TaniState.activeChatPeerId);
        showAlert(`Penawaran ${offer_status}!`);
    } catch (err) { showAlert(err.message, 'error'); }
};

// Seller Center & Admin Center
window.openReportsModal = async () => {
    document.getElementById('reportsModal').classList.add('open');
    if (typeof loadShelfLifeTracker === 'function') loadShelfLifeTracker();
    try {
        const [rep, wd] = await Promise.all([api('/api/seller/reports'), api('/api/withdrawals')]);
        const d = rep.data;
        document.getElementById('reportStats').innerHTML = `
            <div class="pay-option"><div><div style="font-size:0.74rem;color:var(--muted);">Omzet Bruto</div><strong>${rupiah(d.gross_amount)}</strong></div></div>
            <div class="pay-option"><div><div style="font-size:0.74rem;color:var(--muted);">Dana Ditahan (Escrow)</div><strong>${rupiah(d.held_escrow_amount)}</strong></div></div>
            <div class="pay-option"><div><div style="font-size:0.74rem;color:var(--muted);">Pendapatan Bersih</div><strong>${rupiah(d.net_seller_amount)}</strong></div></div>
            <div class="pay-option"><div><div style="font-size:0.74rem;color:var(--muted);">Saldo Dapat Ditarik</div><strong style="color:#4ade80;">${rupiah(d.available_balance)}</strong></div></div>
        `;
        const daily = d.daily_revenue || [];
        const maxRev = Math.max(1, ...daily.map(x => Number(x.total)));
        document.getElementById('sellerChart').innerHTML = daily.length
            ? daily.map(x => `<div style="flex:1;text-align:center;"><div style="height:${Math.max(12, Math.round((x.total / maxRev) * 70))}px;background:rgba(74,222,128,0.65);border-radius:6px 6px 0 0;"></div><small style="font-size:0.68rem;">${escapeHtml(x.day.slice(5))}</small></div>`).join('')
            : '<span style="color:var(--muted);font-size:0.8rem;">Grafik pendapatan akan muncul setelah ada transaksi selesai.</span>';

        const rows = wd.data || [];
        document.getElementById('wdList').innerHTML = rows.length
            ? '<strong>Riwayat Penarikan:</strong>' + rows.map(w => `<div style="display:flex;justify-content:space-between;padding:5px 0;"><span>${escapeHtml(w.bank_name)} (${escapeHtml(w.account_number)}) — <strong>${rupiah(w.amount)}</strong></span><span class="badge badge-cond">${w.status}</span></div>`).join('')
            : '<span style="color:var(--muted);">Belum ada penarikan dana.</span>';
    } catch (err) { showAlert(err.message, 'error'); }
};

window.submitWithdrawal = async e => {
    e.preventDefault();
    try {
        await api('/api/withdrawals', {
            method: 'POST',
            body: JSON.stringify({ amount: Number(document.getElementById('wdAmount').value), bank_name: document.getElementById('wdBank').value, account_number: document.getElementById('wdAccount').value }),
        });
        openReportsModal();
        showAlert('Pengajuan penarikan dana dikirim!');
    } catch (err) { showAlert(err.message, 'error'); }
};

window.downloadCsvReport = async () => {
    const res = await fetch('/api/seller/reports/export', { headers: { 'Authorization': `Bearer ${TaniState.token}` } });
    const blob = await res.blob();
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'laporan-penjualan-taniniaga.csv';
    a.click();
    URL.revokeObjectURL(url);
};

window.openAdminModal = async () => {
    document.getElementById('adminModal').classList.add('open');
    try {
        const res = await api('/api/admin/dashboard');
        document.getElementById('adminKycList').innerHTML = (res.kyc_requests || []).map(u => `
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.12);">
                <div><strong>${escapeHtml(u.store_name || u.name)}</strong> (${u.kyc_status})</div>
                <div style="display:flex;gap:4px;"><button class="btn btn-sm btn-primary" onclick="adminVerifyKyc(${u.id},'verified')">Verifikasi</button><button class="btn btn-sm btn-danger" onclick="adminVerifyKyc(${u.id},'rejected')">Tolak</button></div>
            </div>`).join('') || '<span style="color:var(--muted);">Tidak ada pengajuan KYC.</span>';

        document.getElementById('adminDisputeList').innerHTML = (res.disputes || []).map(d => `
            <div style="padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.12);">
                <div><strong>Order #${d.order_id}</strong> (${d.status}) — ${escapeHtml(d.reason)}</div>
                ${d.status === 'open' ? `<div style="margin-top:4px;display:flex;gap:4px;"><button class="btn btn-sm btn-danger" onclick="adminResolveDispute(${d.id},'resolved_refund')">Refund Pembeli</button><button class="btn btn-sm btn-primary" onclick="adminResolveDispute(${d.id},'resolved_release')">Teruskan ke Penjual</button></div>` : ''}
            </div>`).join('') || '<span style="color:var(--muted);">Tidak ada sengketa terbuka.</span>';

        document.getElementById('adminWdList').innerHTML = (res.withdrawals || []).map(w => `
            <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid rgba(255,255,255,0.12);">
                <div>${escapeHtml(w.seller?.name || '-')} — <strong>${rupiah(w.amount)}</strong> (${w.status})</div>
                ${w.status === 'pending' ? `<div style="display:flex;gap:4px;"><button class="btn btn-sm btn-primary" onclick="adminProcessWd(${w.id},'approved')">Setujui</button><button class="btn btn-sm btn-danger" onclick="adminProcessWd(${w.id},'rejected')">Tolak</button></div>` : ''}
            </div>`).join('') || '<span style="color:var(--muted);">Tidak ada pencairan dana.</span>';

        const heldBanner = `<div style="padding:8px 10px;border-radius:10px;background:rgba(245,158,11,0.16);border:1px solid rgba(245,158,11,0.4);margin-bottom:6px;">Dana Tertahan (Escrow Held): <strong class="tabular">${rupiah(res.escrow_held_total || 0)}</strong></div>`;
        const ledgerRows = (res.escrow_ledger || []).map(l => `
            <div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid rgba(255,255,255,0.12);" class="tabular">
                <div>Order #${l.order_id} • ${escapeHtml(l.seller?.store_name || l.seller?.name || '-')}</div>
                <div>Net: <strong>${rupiah(l.seller_net)}</strong> (Fee: ${rupiah(l.platform_fee)})</div>
            </div>`).join('') || '<span style="color:var(--muted);">Belum ada entri ledger escrow.</span>';
        document.getElementById('adminEscrowList').innerHTML = heldBanner + ledgerRows;
    } catch (err) { showAlert(err.message, 'error'); }
};

window.adminVerifyKyc = async (id, status) => { await api(`/api/admin/kyc/${id}`, { method: 'PATCH', body: JSON.stringify({ status }) }); openAdminModal(); showAlert('KYC diperbarui.'); };
window.adminResolveDispute = async (id, status) => { await api(`/api/admin/disputes/${id}`, { method: 'PATCH', body: JSON.stringify({ status, resolution_note: 'Diputuskan oleh Super Admin' }) }); openAdminModal(); showAlert('Sengketa diselesaikan.'); };
window.adminProcessWd = async (id, status) => { await api(`/api/withdrawals/${id}`, { method: 'PATCH', body: JSON.stringify({ status }) }); openAdminModal(); showAlert('Withdrawal diproses.'); };

// Init: Flash Sale Countdown, 3D Parallax, Real-time Sync
document.addEventListener('DOMContentLoaded', () => {
    syncAuthUI();
    moveFilterSlider(document.querySelector('.filter-tab.active'));
    loadProducts();

    const headerEl = document.querySelector('.sticky-header');
    if (headerEl) {
        window.addEventListener('scroll', () => {
            headerEl.classList.toggle('is-scrolled', window.scrollY > 20);
        }, { passive: true });
    }

    setInterval(() => {
        const el = document.getElementById('flashCountdown');
        if (!el) return;
        const now = new Date();
        const end = new Date();
        end.setHours(23, 59, 59, 999);
        const diff = Math.max(0, Math.floor((end - now) / 1000));
        const h = String(Math.floor(diff / 3600)).padStart(2, '0');
        const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
        const s = String(diff % 60).padStart(2, '0');
        el.textContent = `${h}:${m}:${s}`;
    }, 1000);

    const bg = document.getElementById('bg3d');
    if (bg) {
        let tx = 0, ty = 0, cx = 0, cy = 0;
        window.addEventListener('mousemove', e => { tx = (e.clientX / window.innerWidth - 0.5) * 2; ty = (e.clientY / window.innerHeight - 0.5) * 2; });
        const tick = () => {
            cx += (tx - cx) * 0.08;
            cy += (ty - cy) * 0.08;
            bg.style.transform = `perspective(1100px) translate3d(${(-cx * 22).toFixed(2)}px, ${(-cy * 16).toFixed(2)}px, 0) rotateX(${(cy * 3.5).toFixed(2)}deg) rotateY(${(-cx * 4.5).toFixed(2)}deg) scale(1.06)`;
            requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    let lastVer = '0';
    const poll = async () => {
        try {
            const res = await fetch('/api/realtime/status', { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const rt = (await res.json()).realtime;
                if (rt?.version && rt.version !== '0') {
                    if (lastVer === '0') lastVer = rt.version;
                    else if (rt.version !== lastVer) {
                        lastVer = rt.version;
                        loadProducts();
                        if (TaniState.token) loadCart();
                        if (rt.message) showAlert(`⚡ ${rt.message}`);
                    }
                }
            }
        } catch (_) {}
        setTimeout(poll, 900);
    };
    poll();
});
