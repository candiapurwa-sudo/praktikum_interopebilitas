<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaniNiaga — Marketplace B2B &amp; B2C Alat &amp; Hasil Pertanian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/taniniaga.css">
</head>
<body>
<div class="bg-3d" id="bg3d" aria-hidden="true"></div>
<svg id="liquid-refraction-engine" width="0" height="0" style="position:absolute; pointer-events:none;" aria-hidden="true">
    <defs>
        <filter id="liquid-glass-refraction" x="-5%" y="-5%" width="110%" height="110%">
            <feTurbulence type="fractalNoise" baseFrequency="0.008 0.012" numOctaves="2" seed="92" result="noise"/>
            <feGaussianBlur in="noise" stdDeviation="1.5" result="blurred"/>
            <feDisplacementMap in="SourceGraphic" in2="blurred" scale="18" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
    </defs>
</svg>

<div class="liquid-shell liquid-glass-surface" id="liquidShell">
    <header class="sticky-header liquid-glass-surface">
        <div class="utility-bar">
            <div class="utility-links">
                <span>🌾 TaniNiaga Enterprise B2B &amp; B2C</span>
                <span style="cursor:pointer;" onclick="showAlert('Pusat Bantuan: Hubungi support@taniniaga.id')">Pusat Bantuan</span>
                <span style="cursor:pointer;" onclick="showAlert('Aplikasi Mobile TaniNiaga segera hadir di Android & iOS')">Unduh Aplikasi</span>
            </div>
            <div class="role-switcher" title="Pilih Role untuk Login">
                <button data-role="pembeli" onclick="switchDemoRole('pembeli')">Pembeli</button>
                <button data-role="petani" onclick="switchDemoRole('petani')">Admin (Petani)</button>
                <button data-role="admin" onclick="switchDemoRole('admin')">Super Admin</button>
            </div>
        </div>

        <div class="main-nav">
            <div class="brand">
                🌾 TaniNiaga
                <span class="sub">Alat Berat, Saprotan &amp; Komoditas Panen Segar</span>
            </div>

            <div class="search-wrap">
                <div class="search-box">
                    <input id="searchInput" type="text" placeholder="Cari traktor, beras, pupuk, lokasi..." oninput="handleSearchInput(this.value)" onfocus="handleSearchInput(this.value)" onkeydown="if(event.key==='Enter') loadProducts()">
                    <button class="btn btn-primary" onclick="loadProducts()">Cari</button>
                </div>
                <div id="autocompleteBox" class="autocomplete-box liquid-glass-surface"></div>
            </div>

            <div class="nav-actions">
                <span id="authStatus" class="pill" onclick="if(TaniState.token) openProfileModal()" title="Klik untuk Profil & KYC">Mode Tamu</span>
                <button id="btnWishlist" class="btn" style="display:none" onclick="openWishlistModal()">❤️ <span class="tabular" id="wishCount">0</span></button>
                <button id="btnChat" class="btn" style="display:none" onclick="openChatModal()">💬 Chat</button>
                <button id="btnCart" class="btn btn-accent" style="display:none" onclick="openCartModal()">🛒 <span class="tabular" id="cartCount">0</span></button>
                <button id="btnAddProduct" class="btn btn-primary" style="display:none" onclick="openProductModal()">+ Jual</button>
                <button id="btnReports" class="btn" style="display:none" onclick="openReportsModal()">📊 Seller</button>
                <button id="btnAdmin" class="btn btn-accent" style="display:none" onclick="openAdminModal()">🛡️ Admin</button>
                <button id="btnOrders" class="btn" style="display:none" onclick="toggleOrders()">Riwayat</button>
                <button id="btnLogin" class="btn btn-primary" onclick="openAuthModal()">Masuk / Daftar</button>
                <button id="btnLogout" class="btn btn-danger" style="display:none" onclick="logout()">Keluar</button>
            </div>
        </div>
    </header>

    <div id="alertBox" class="alert"></div>

    <!-- Mega-Menu Kategori -->
    <nav class="mega-menu" aria-label="Kategori Pertanian">
        <button class="btn btn-sm" onclick="selectMegaCategory('', '')">Semua</button>
        <button class="btn btn-sm" onclick="selectMegaCategory('alat_pertanian', 'alat_berat')">🚜 Alat Berat</button>
        <button class="btn btn-sm" onclick="selectMegaCategory('alat_pertanian', 'mesin_panen')">🌾 Mesin Panen</button>
        <button class="btn btn-sm" onclick="selectMegaCategory('alat_pertanian', 'irigasi')">💧 Irigasi</button>
        <button class="btn btn-sm" onclick="selectMegaCategory('alat_pertanian', 'pupuk_pestisida')">🧪 Pupuk &amp; Pestisida</button>
        <button class="btn btn-sm" onclick="selectMegaCategory('hasil_pertanian', 'benih')">🌱 Benih</button>
        <button class="btn btn-sm" onclick="selectMegaCategory('hasil_pertanian', 'beras_palawija')">🍚 Beras &amp; Palawija</button>
        <button class="btn btn-sm" onclick="selectMegaCategory('hasil_pertanian', 'hortikultura')">🌶️ Hortikultura</button>
    </nav>

    <!-- Hero Promo & Flash Sale Panen Raya -->
    <section class="hero-grid">
        <div class="hero-card liquid-glass-surface">
            <span class="badge badge-verified">✓ Platform B2B &amp; B2C Agrikultur Terintegrasi Escrow</span>
            <h2 style="margin-top:8px; font-size:1.35rem;">Belanja Traktor, Saprotan &amp; Panen Segar Langsung dari Distributor Resmi</h2>
            <p style="font-size:0.84rem; color:var(--muted); margin-top:4px;">Dukungan harga grosir bertingkat, nego RFQ partai besar, dan logistik kargo truk ke seluruh Indonesia. Gunakan kode <strong style="color:#FDE68A;">PANENRAYA10</strong> untuk diskon 10%!</p>
        </div>
        <div class="flash-card liquid-glass-surface">
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <strong>⚡ FLASH SALE PANEN RAYA</strong>
                <span class="countdown-pill tabular" id="flashCountdown">00:00:00</span>
            </div>
            <p style="font-size:0.82rem; color:var(--muted); margin:8px 0 12px;">Diskon spesial alat pertanian &amp; hasil panen Grade A hari ini.</p>
            <button class="btn btn-accent btn-sm" onclick="toggleFlashSale()">🔥 Filter Produk Flash Sale</button>
        </div>
    </section>

    <!-- Toolbar + Sliding Filter -->
    <div class="toolbar">
        <div class="filter-dock liquid-glass-surface" id="filterDock">
            <div class="filter-slider" id="filterSlider"></div>
            <button class="filter-tab active" data-cat="" onclick="setCategory(this, '')">Semua Produk</button>
            <button class="filter-tab" data-cat="alat_pertanian" onclick="setCategory(this, 'alat_pertanian')">🚜 Alat &amp; Saprotan</button>
            <button class="filter-tab" data-cat="hasil_pertanian" onclick="setCategory(this, 'hasil_pertanian')">🌾 Hasil Panen</button>
        </div>
    </div>

    <!-- Advanced Filter Bar -->
    <div class="detail-filters liquid-glass-surface">
        <select id="filterSubcategory" onchange="loadProducts()">
            <option value="">Semua Subkategori</option>
            <option value="alat_berat">Alat Berat</option>
            <option value="mesin_panen">Mesin Panen</option>
            <option value="irigasi">Irigasi</option>
            <option value="pupuk_pestisida">Pupuk &amp; Pestisida</option>
            <option value="benih">Benih</option>
            <option value="beras_palawija">Beras &amp; Palawija</option>
            <option value="hortikultura">Hortikultura</option>
        </select>
        <select id="filterProvince" onchange="loadProducts()">
            <option value="">Semua Provinsi</option>
            <option value="Jawa Barat">Jawa Barat</option>
            <option value="Jawa Tengah">Jawa Tengah</option>
            <option value="Jawa Timur">Jawa Timur</option>
            <option value="DI Yogyakarta">DI Yogyakarta</option>
            <option value="Aceh">Aceh</option>
        </select>
        <select id="filterCondition" onchange="loadProducts()">
            <option value="">Semua Kondisi</option>
            <option value="baru">Baru</option>
            <option value="bekas">Bekas Layak Pakai</option>
            <option value="segar">Segar (Grade A)</option>
            <option value="olahan">Olahan</option>
        </select>
        <select id="filterShipping" onchange="loadProducts()">
            <option value="">Semua Pengiriman</option>
            <option value="kargo_truk">🚛 Kargo Truk</option>
            <option value="reguler_instan">⚡ Reguler / Instan</option>
        </select>
        <select id="filterRating" onchange="loadProducts()">
            <option value="">Semua Rating</option>
            <option value="4">⭐ 4+ Bintang</option>
        </select>
        <input id="filterMinPrice" type="number" min="0" placeholder="Harga Min" onchange="loadProducts()">
        <input id="filterMaxPrice" type="number" min="0" placeholder="Harga Max" onchange="loadProducts()">
        <select id="filterSort" onchange="loadProducts()">
            <option value="latest">Terbaru</option>
            <option value="price_asc">Termurah</option>
            <option value="price_desc">Termahal</option>
            <option value="stock_desc">Stok Terbanyak</option>
        </select>
        <label class="check-inline"><input type="checkbox" id="filterInStock" onchange="loadProducts()"> Ready</label>
        <button class="btn btn-danger btn-sm" style="width:100%;" onclick="resetDetailFilters()">Reset Filter</button>
    </div>

    <div id="storeBanner" style="display:none; margin-bottom:14px; padding:10px 16px; border-radius:20px; background:rgba(34,197,94,0.22); border:1px solid rgba(134,239,172,0.5); justify-content:space-between; align-items:center;">
        <span id="storeBannerText" style="font-weight:700;"></span>
        <button class="btn btn-sm" onclick="clearSellerFilter()">Lihat Semua Toko</button>
    </div>

    <div id="productGrid" class="grid"></div>
</div>

@include('partials.modals')

<script src="/js/api.js"></script>
<script src="/js/storefront.js"></script>
<script src="/js/cart-checkout.js"></script>
<script src="/js/workspace.js"></script>
</body>
</html>
