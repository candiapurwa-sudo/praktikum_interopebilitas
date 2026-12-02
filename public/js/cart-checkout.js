window.loadCart = async function () {
    if (!TaniState.token) return;
    try {
        const res = await api('/api/cart');
        const oldIds = new Set((TaniState.cart.data || []).map(i => i.id));
        TaniState.cart = res;
        const nextSelected = new Set();
        (res.data || []).forEach(i => {
            if (TaniState.selectedCartIds.has(i.id) || !oldIds.has(i.id)) nextSelected.add(i.id);
        });
        TaniState.selectedCartIds = nextSelected;
        document.getElementById('cartCount').textContent = res.total_items || 0;
        renderCartModal();
    } catch (_) {}
};

window.addToCart = async function (productId) {
    try {
        await api('/api/cart', { method: 'POST', body: JSON.stringify({ product_id: productId, quantity: 1 }) });
        await loadCart();
        showAlert('Produk ditambahkan ke keranjang!');
    } catch (err) { showAlert(err.message, 'error'); }
};

window.openCartModal = function () {
    loadCart();
    document.getElementById('cartModal').classList.add('open');
};

window.toggleCartItem = function (id, checked) {
    if (checked) TaniState.selectedCartIds.add(id);
    else TaniState.selectedCartIds.delete(id);
    renderCartModal();
};

window.toggleAllCartItems = function (checked) {
    TaniState.selectedCartIds = checked ? new Set((TaniState.cart.data || []).map(i => i.id)) : new Set();
    renderCartModal();
};

window.renderCartModal = function () {
    const list = document.getElementById('cartItemsList');
    const totalBar = document.getElementById('cartTotalBar');
    const items = TaniState.cart.data || [];

    if (!items.length) {
        list.innerHTML = '<p style="color:var(--muted);">Keranjang Anda masih kosong.</p>';
        totalBar.innerHTML = '';
        document.getElementById('checkoutForm').style.display = 'none';
        return;
    }

    const allChecked = items.every(i => TaniState.selectedCartIds.has(i.id));
    const selectedItems = items.filter(i => TaniState.selectedCartIds.has(i.id));
    const selectedQty = selectedItems.reduce((s, i) => s + i.quantity, 0);
    const selectedTotal = selectedItems.reduce((s, i) => s + i.subtotal, 0);

    // Group by seller store name
    const groups = {};
    items.forEach(item => {
        const store = item.product?.seller?.store_name || item.product?.seller?.name || 'Toko TaniNiaga';
        if (!groups[store]) groups[store] = [];
        groups[store].push(item);
    });

    document.getElementById('checkoutForm').style.display = 'block';
    list.innerHTML = `
        <label class="check-inline" style="margin-bottom:8px; font-weight:700;">
            <input type="checkbox" ${allChecked ? 'checked' : ''} onchange="toggleAllCartItems(this.checked)">
            Pilih Semua (${items.length} produk)
        </label>
    ` + Object.entries(groups).map(([store, groupItems]) => `
        <div style="margin-bottom:10px; padding:8px; border-radius:18px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.14);">
            <div style="font-size:0.78rem; font-weight:700; margin-bottom:6px; color:var(--gold);">🏪 ${escapeHtml(store)}</div>
            ${groupItems.map(item => `
                <div class="cart-item-row">
                    <input type="checkbox" style="width:auto;cursor:pointer;" ${TaniState.selectedCartIds.has(item.id) ? 'checked' : ''} onchange="toggleCartItem(${item.id}, this.checked)">
                    <img src="${escapeHtml(item.product?.image || defaultProdImg)}" alt="" style="cursor:pointer;" onclick="closeModal('cartModal'); openDetailModal(${item.product_id})">
                    <div style="flex:1;">
                        <div style="font-weight:600;font-size:0.88rem;cursor:pointer;" onclick="closeModal('cartModal'); openDetailModal(${item.product_id})">${escapeHtml(item.product?.name || '-')}</div>
                        <div style="font-size:0.78rem;color:var(--muted);">
                            ${rupiah(item.unit_price)} × ${item.quantity} = <strong>${rupiah(item.subtotal)}</strong>
                            ${item.unit_price < item.base_price ? `<span class="badge badge-verified">Grosir!</span>` : ''}
                        </div>
                        ${item.is_stock_insufficient ? `<div style="font-size:0.74rem;color:#fca5a5;">⚠ Stok tersisa ${item.available_stock}</div>` : ''}
                    </div>
                    <button type="button" class="btn btn-sm" onclick="updateCartQty(${item.id}, ${item.quantity - 1})">-</button>
                    <button type="button" class="btn btn-sm" onclick="updateCartQty(${item.id}, ${item.quantity + 1})">+</button>
                    <button type="button" class="btn btn-danger btn-sm" onclick="removeCartItem(${item.id})">✕</button>
                </div>
            `).join('')}
        </div>
    `).join('');

    totalBar.innerHTML = `<span>Total Dipilih (${selectedQty} item)</span><span>${rupiah(selectedTotal)}</span>`;
};

window.updateCartQty = async function (id, qty) {
    if (qty < 1) return removeCartItem(id);
    try {
        await api(`/api/cart/${id}`, { method: 'PUT', body: JSON.stringify({ quantity: qty }) });
        await loadCart();
    } catch (err) { showAlert(err.message, 'error'); }
};

window.removeCartItem = async function (id) {
    try {
        await api(`/api/cart/${id}`, { method: 'DELETE' });
        await loadCart();
    } catch (err) { showAlert(err.message, 'error'); }
};

window.loadAddresses = async function () {
    if (!TaniState.token) return;
    try {
        TaniState.addresses = (await api('/api/addresses')).data || [];
    } catch (_) {}
};

window.goToPayment = async function () {
    const selectedIds = Array.from(TaniState.selectedCartIds);
    if (!selectedIds.length) return showAlert('Pilih minimal satu barang untuk di-checkout.', 'error');

    await loadAddresses();
    const addrSel = document.getElementById('payAddressSelect');
    if (addrSel) {
        addrSel.innerHTML = TaniState.addresses.length
            ? TaniState.addresses.map(a => `<option value="${a.id}" data-prov="${escapeHtml(a.province)}" data-addr="${escapeHtml(a.address)}">${escapeHtml(a.label)} — ${escapeHtml(a.address)} (${escapeHtml(a.province)})</option>`).join('') + '<option value="custom">+ Alamat Baru / Manual</option>'
            : '<option value="custom">+ Alamat Manual</option>';
        onAddressSelectChange();
    }

    TaniState.appliedVoucher = null;
    document.getElementById('payVoucherCode').value = '';
    document.getElementById('confirmAddressCheck').checked = false;
    closeModal('cartModal');
    togglePayView();
    await recalcCheckoutTotals();
    document.getElementById('paymentModal').classList.add('open');
};

window.onAddressSelectChange = function () {
    const sel = document.getElementById('payAddressSelect');
    const opt = sel.options[sel.selectedIndex];
    if (sel.value !== 'custom' && opt) {
        document.getElementById('payAddress').value = opt.dataset.addr || '';
        document.getElementById('payProvince').value = opt.dataset.prov || 'Jawa Barat';
    } else {
        document.getElementById('payAddress').value = TaniState.user?.address || '';
    }
    recalcCheckoutTotals();
};

window.applyVoucherCode = async function () {
    const code = document.getElementById('payVoucherCode').value.trim();
    if (!code) return;
    const items = (TaniState.cart.data || []).filter(i => TaniState.selectedCartIds.has(i.id));
    const subtotal = items.reduce((s, i) => s + i.subtotal, 0);
    try {
        const res = await api('/api/vouchers/validate', { method: 'POST', body: JSON.stringify({ code, subtotal }) });
        TaniState.appliedVoucher = res.data;
        showAlert(res.message);
        recalcCheckoutTotals();
    } catch (err) {
        TaniState.appliedVoucher = null;
        showAlert(err.message, 'error');
        recalcCheckoutTotals();
    }
};

window.recalcCheckoutTotals = async function () {
    const selectedIds = Array.from(TaniState.selectedCartIds);
    const items = (TaniState.cart.data || []).filter(i => TaniState.selectedCartIds.has(i.id));
    const subtotal = items.reduce((s, i) => s + i.subtotal, 0);
    const province = document.getElementById('payProvince')?.value || 'Jawa Barat';
    const mode = document.getElementById('payLogisticsMode')?.value || 'standard';

    let log = { service: 'Kurir Standar', shipping_cost: 0, insurance_cost: 0, eta: '1-3 hari' };
    try {
        log = (await api('/api/cart/logistics', {
            method: 'POST',
            body: JSON.stringify({ cart_item_ids: selectedIds, destination_province: province, logistics_mode: mode }),
        })).data;
    } catch (_) {}

    const disc = TaniState.appliedVoucher?.discount_amount || 0;
    const grand = Math.max(0, subtotal + log.shipping_cost + log.insurance_cost - disc);

    document.getElementById('paymentSummary').innerHTML =
        items.map(i => `<div>• <span style="cursor:pointer;" onclick="closeModal('paymentModal'); openDetailModal(${i.product_id})">${escapeHtml(i.product?.name || '-')}</span> (${i.quantity}×) — <strong>${rupiah(i.subtotal)}</strong></div>`).join('') +
        `<div style="margin-top:6px;padding-top:6px;border-top:1px solid rgba(255,255,255,0.2);font-size:0.8rem;">
            <div>🚚 ${escapeHtml(log.service)} (${escapeHtml(log.eta)}): <strong>${rupiah(log.shipping_cost)}</strong></div>
            <div>🛡️ Asuransi Pengiriman: <strong>${rupiah(log.insurance_cost)}</strong></div>
            ${disc > 0 ? `<div style="color:#4ade80;">🎟️ Diskon Voucher (${escapeHtml(TaniState.appliedVoucher.code)}): <strong>-${rupiah(disc)}</strong></div>` : ''}
            <div style="margin-top:4px;color:var(--gold);font-weight:800;font-size:0.95rem;">Total Tagihan (Escrow): ${rupiah(grand)}</div>
        </div>`;

    document.getElementById('qrisAmount').textContent = `Total Scan QRIS: ${rupiah(grand)}`;
};

window.togglePayView = function () {
    const method = document.querySelector('input[name="payMethod"]:checked')?.value || 'qris';
    document.getElementById('qrisPreview').style.display = method === 'qris' ? 'block' : 'none';
    document.getElementById('codPreview').style.display = method === 'cod' ? 'block' : 'none';
    document.getElementById('vaPreview').style.display = method === 'va_bank' ? 'block' : 'none';
    document.getElementById('paylaterPreview').style.display = method === 'paylater_tani' ? 'block' : 'none';
};

window.submitPayment = async function (e) {
    e.preventDefault();
    const selectedIds = Array.from(TaniState.selectedCartIds);
    const method = document.querySelector('input[name="payMethod"]:checked')?.value || 'qris';
    try {
        const res = await api('/api/cart/checkout', {
            method: 'POST',
            body: JSON.stringify({
                cart_item_ids: selectedIds,
                shipping_address: document.getElementById('payAddress').value,
                destination_province: document.getElementById('payProvince').value,
                logistics_mode: document.getElementById('payLogisticsMode').value,
                voucher_code: TaniState.appliedVoucher?.code || null,
                payment_method: method,
            }),
        });
        if (method === 'qris' && Array.isArray(res.data)) {
            for (const ord of res.data) {
                await api('/api/payments/qris', { method: 'POST', body: JSON.stringify({ order_id: ord.id }) }).catch(() => {});
            }
        }
        closeModal('paymentModal');
        await loadCart();
        await loadProducts();
        showAlert(`Pesanan berhasil dibuat via ${method.toUpperCase()} (Dana dilindungi Escrow)!`);
    } catch (err) { showAlert(err.message, 'error'); }
};
