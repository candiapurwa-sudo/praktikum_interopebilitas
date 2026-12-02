window.TaniState = {
    token: localStorage.getItem('tn_token') || null,
    user: JSON.parse(localStorage.getItem('tn_user') || 'null'),
    abilities: JSON.parse(localStorage.getItem('tn_abilities') || '[]'),
    category: '',
    subcategory: '',
    flashSaleOnly: false,
    authMode: 'login',
    products: [],
    cart: { data: [], total_items: 0, grand_total: 0 },
    selectedCartIds: new Set(),
    orderStatusFilter: '',
    orders: [],
    wishlistIds: new Set(),
    wishlistItems: [],
    sellerFilter: null,
    addresses: [],
    appliedVoucher: null,
    activeChatPeerId: null,
};

window.rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
window.escapeHtml = str => String(str ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
window.defaultAvatar = 'data:image/svg+xml;utf8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><rect width="80" height="80" fill="#1b4332"/><circle cx="40" cy="30" r="14" fill="#d9f99d"/><path d="M16 70 C16 52 64 52 64 70" fill="#d9f99d"/></svg>');
window.defaultProdImg = '/images/products/traktor-mini.jpg';

window.showAlert = function (msg, type = 'success') {
    const box = document.getElementById('alertBox');
    if (!box) return;
    box.className = `alert alert-${type} show`;
    box.textContent = msg;
    setTimeout(() => box.classList.remove('show'), 4800);
};

window.api = async function (path, options = {}) {
    const isForm = options.body instanceof FormData;
    const headers = { 'Accept': 'application/json', ...(options.headers || {}) };
    if (!isForm && !headers['Content-Type']) headers['Content-Type'] = 'application/json';
    if (TaniState.token) headers['Authorization'] = `Bearer ${TaniState.token}`;
    const res = await fetch(path, { ...options, headers });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
        throw new Error(firstErr || data.message || `HTTP ${res.status}`);
    }
    return data;
};

window.closeModal = id => document.getElementById(id)?.classList.remove('open');
window.openAuthModal = () => document.getElementById('authModal')?.classList.add('open');

window.playShellEntrance = function () {
    const shell = document.getElementById('liquidShell');
    if (!shell) return;
    shell.style.animation = 'none';
    shell.offsetHeight;
    shell.style.animation = 'shellSlideUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both';
};

window.syncAuthUI = function () {
    const loggedIn = Boolean(TaniState.token && TaniState.user);
    const role = TaniState.user?.role;
    const statusEl = document.getElementById('authStatus');
    if (loggedIn) {
        const av = TaniState.user.avatar || defaultAvatar;
        const kycBadge = TaniState.user.kyc_status === 'verified' ? ' ✓' : '';
        statusEl.style.cursor = 'pointer';
        statusEl.innerHTML = `<img src="${escapeHtml(av)}" class="avatar-mini" alt=""> ${escapeHtml(TaniState.user.name)}${kycBadge}`;
    } else {
        statusEl.style.cursor = 'default';
        statusEl.textContent = 'Mode Tamu (Read-Only)';
    }

    document.querySelectorAll('.role-switcher button').forEach(b => {
        b.classList.toggle('active', loggedIn && b.dataset.role === role);
    });

    document.getElementById('btnLogin').style.display = loggedIn ? 'none' : 'inline-flex';
    document.getElementById('btnLogout').style.display = loggedIn ? 'inline-flex' : 'none';
    document.getElementById('btnWishlist').style.display = loggedIn ? 'inline-flex' : 'none';
    document.getElementById('btnChat').style.display = loggedIn ? 'inline-flex' : 'none';
    document.getElementById('btnCart').style.display = loggedIn ? 'inline-flex' : 'none';
    document.getElementById('btnAddProduct').style.display = loggedIn && TaniState.abilities.includes('products:create') ? 'inline-flex' : 'none';
    document.getElementById('btnReports').style.display = loggedIn && ['petani', 'admin'].includes(role) ? 'inline-flex' : 'none';
    document.getElementById('btnAdmin').style.display = loggedIn && role === 'admin' ? 'inline-flex' : 'none';
    document.getElementById('btnOrders').style.display = loggedIn && TaniState.abilities.includes('orders:read') ? 'inline-flex' : 'none';

    if (loggedIn) {
        if (typeof loadCart === 'function') loadCart();
        if (typeof loadWishlist === 'function') loadWishlist();
        if (typeof loadAddresses === 'function') loadAddresses();
    }
};

window.switchDemoRole = function (role) {
    if (TaniState.token && TaniState.user?.role === role) {
        return showAlert(`Anda sudah login sebagai ${TaniState.user.name}.`);
    }
    const presets = {
        pembeli: { email: 'pembeli@tani.id', mode: 'buyer', label: 'Pembeli' },
        petani: { email: 'petani@tani.id', mode: 'manage', label: 'Admin (Petani)' },
        admin: { email: 'admin@tani.id', mode: 'manage', label: 'Super Admin' },
    };
    const p = presets[role] || presets.pembeli;
    switchAuthTab('login');
    document.getElementById('authEmail').value = p.email;
    document.getElementById('authPassword').value = '';
    document.getElementById('authMode').value = p.mode;
    openAuthModal();
    showAlert(`Silakan masukkan password untuk login sebagai ${p.label}.`);
};

window.switchAuthTab = function (mode) {
    TaniState.authMode = mode;
    const isReg = mode === 'register';
    const isOtp = mode === 'otp';
    document.getElementById('authTitle').textContent = isReg ? 'Daftar Akun Baru' : (isOtp ? 'Lupa Password / Verifikasi OTP' : 'Masuk ke TaniNiaga');
    document.getElementById('registerFields').style.display = isReg ? 'block' : 'none';
    document.getElementById('confirmField').style.display = isReg ? 'block' : 'none';
    document.getElementById('passwordField').style.display = isOtp ? 'none' : 'block';
    document.getElementById('otpFields').style.display = isOtp ? 'block' : 'none';
    document.getElementById('modeField').style.display = (!isReg && !isOtp) ? 'block' : 'none';
    document.getElementById('demoQuick').style.display = (!isReg && !isOtp) ? 'block' : 'none';
};

window.fillDemo = function (email, mode) {
    document.getElementById('authEmail').value = email;
    document.getElementById('authPassword').value = 'password123';
    document.getElementById('authMode').value = mode;
};

window.requestSandboxOtp = async function () {
    const email = document.getElementById('authEmail').value;
    if (!email) return showAlert('Masukkan email terlebih dahulu.', 'error');
    try {
        const res = await api('/api/forgot-password', { method: 'POST', body: JSON.stringify({ email }) });
        document.getElementById('authOtp').value = res.sandbox_otp;
        showAlert(`OTP Sandbox dikirim: ${res.sandbox_otp}`);
    } catch (err) {
        showAlert(err.message, 'error');
    }
};

window.submitAuth = async function (e) {
    e.preventDefault();
    try {
        if (TaniState.authMode === 'otp') {
            await api('/api/verify-otp', {
                method: 'POST',
                body: JSON.stringify({
                    email: document.getElementById('authEmail').value,
                    otp_code: document.getElementById('authOtp').value,
                    new_password: document.getElementById('authNewPassword').value || undefined,
                }),
            });
            showAlert('Verifikasi OTP & reset password berhasil! Silakan login.');
            switchAuthTab('login');
            return;
        }
        if (TaniState.authMode === 'register') {
            await api('/api/register', {
                method: 'POST',
                body: JSON.stringify({
                    name: document.getElementById('authName').value,
                    email: document.getElementById('authEmail').value,
                    password: document.getElementById('authPassword').value,
                    password_confirmation: document.getElementById('authPasswordConfirm').value,
                    role: document.getElementById('authRole').value,
                }),
            });
            showAlert('Registrasi berhasil! Silakan login.');
            switchAuthTab('login');
            return;
        }
        const res = await api('/api/login', {
            method: 'POST',
            body: JSON.stringify({
                email: document.getElementById('authEmail').value,
                password: document.getElementById('authPassword').value,
                mode: document.getElementById('authMode').value,
            }),
        });
        TaniState.token = res.token;
        TaniState.user = res.user;
        TaniState.abilities = res.abilities;
        localStorage.setItem('tn_token', res.token);
        localStorage.setItem('tn_user', JSON.stringify(res.user));
        localStorage.setItem('tn_abilities', JSON.stringify(res.abilities));
        closeModal('authModal');
        playShellEntrance();
        syncAuthUI();
        if (typeof loadProducts === 'function') loadProducts();
        showAlert(`Selamat datang, ${res.user.name}!`);
    } catch (err) {
        showAlert(err.message, 'error');
    }
};

window.logout = async function () {
    try { await api('/api/logout', { method: 'POST' }); } catch (_) {}
    TaniState.token = null;
    TaniState.user = null;
    TaniState.abilities = [];
    localStorage.removeItem('tn_token');
    localStorage.removeItem('tn_user');
    localStorage.removeItem('tn_abilities');
    closeModal('ordersModal');
    syncAuthUI();
    if (typeof loadProducts === 'function') loadProducts();
    showAlert('Berhasil keluar.');
};

window.openProfileModal = function () {
    if (!TaniState.user) return;
    document.getElementById('profName').value = TaniState.user.name || '';
    document.getElementById('profPhone').value = TaniState.user.phone || '';
    document.getElementById('profAddress').value = TaniState.user.address || '';
    document.getElementById('profAvatarPreview').src = TaniState.user.avatar || defaultAvatar;
    document.getElementById('kycStatusLabel').textContent = `Status KYC: ${(TaniState.user.kyc_status || 'unverified').toUpperCase()} • Limit PayLater: ${rupiah(TaniState.user.paylater_limit || 0)}`;
    document.getElementById('kycStoreName').value = TaniState.user.store_name || '';
    document.getElementById('profileModal').classList.add('open');
};

window.previewAvatar = function (e) {
    const file = e.target.files[0];
    if (file) document.getElementById('profAvatarPreview').src = URL.createObjectURL(file);
};

window.submitProfile = async function (e) {
    e.preventDefault();
    const fd = new FormData();
    fd.append('name', document.getElementById('profName').value);
    fd.append('phone', document.getElementById('profPhone').value);
    fd.append('address', document.getElementById('profAddress').value);
    const file = document.getElementById('profAvatarFile').files[0];
    if (file) fd.append('avatar', file);
    try {
        const res = await api('/api/profile', { method: 'POST', body: fd });
        TaniState.user = res.user;
        localStorage.setItem('tn_user', JSON.stringify(res.user));
        closeModal('profileModal');
        syncAuthUI();
        showAlert('Profil berhasil diperbarui!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
};

window.submitKyc = async function (e) {
    e.preventDefault();
    try {
        const res = await api('/api/profile/kyc', {
            method: 'POST',
            body: JSON.stringify({
                store_name: document.getElementById('kycStoreName').value,
                kyc_document: document.getElementById('kycDoc').value,
            }),
        });
        TaniState.user = res.user;
        localStorage.setItem('tn_user', JSON.stringify(res.user));
        showAlert(res.message);
        openProfileModal();
    } catch (err) {
        showAlert(err.message, 'error');
    }
};
