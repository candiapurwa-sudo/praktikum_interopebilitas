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

<svg id="cursor-liquid-lens-engine" width="0" height="0" style="position:absolute; pointer-events:none;" aria-hidden="true">
    <defs>
        <filter id="magnifying-liquid-lens" x="-10%" y="-10%" width="120%" height="120%">
            <feImage result="lensMap" href="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 140 140'><defs><radialGradient id='g' cx='50%25' cy='50%25' r='50%25'><stop offset='0%25' stop-color='%23808000'/><stop offset='72%25' stop-color='%23b59000'/><stop offset='100%25' stop-color='%23ff2000'/></radialGradient></defs><circle cx='70' cy='70' r='70' fill='url(%23g)'/></svg>"/>
            <feDisplacementMap in="SourceGraphic" in2="lensMap" scale="32" xChannelSelector="R" yChannelSelector="G"/>
            <feGaussianBlur stdDeviation="0.4"/>
        </filter>
    </defs>
</svg>
<div id="liquidCursorLens" class="liquid-cursor-lens" aria-hidden="true">
    <div id="lensMagnifyLayer" class="lens-magnify-layer"></div>
    <div class="lens-crosshair"></div>
    <span id="lensMicroLabel" class="lens-micro-label"></span>
</div>

<div class="liquid-shell liquid-glass-surface" id="liquidShell">
    <header class="sticky-header liquid-glass-surface">
        <div class="utility-bar">
            <div class="utility-links">
                <span>🌾 TaniNiaga Enterprise B2B &amp; B2C</span>
                <span style="cursor:pointer;" onclick="showAlert('Pusat Bantuan: Hubungi support@taniniaga.id')">Pusat Bantuan</span>
                <span style="cursor:pointer;" onclick="showAlert('Aplikasi Mobile TaniNiaga segera hadir di Android & iOS')">Unduh Aplikasi</span>
            </div>
            <button type="button" id="lensToggleBtn" class="lens-toggle-btn" onclick="toggleLiquidLens()">🔍 Mode Lensa Cair: ON</button>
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
                <button id="btnLogin" class="btn btn-primary" onclick="openAuthModal()">Masuk / Daftar</button>
                <div class="burger-wrap" id="burgerMenuWrap">
                    <button type="button" class="btn burger-btn" id="burgerToggleBtn" onclick="toggleBurgerMenu(event)" aria-expanded="false" aria-label="Menu Akun &amp; Fitur">
                        <span>☰</span>
                        <span>Menu</span>
                    </button>
                    <div class="burger-dropdown" id="burgerDropdown" onclick="if(event.target.closest('button, .pill')) closeBurgerMenu()">
                        <span id="authStatus" class="pill" onclick="if(TaniState.token) openProfileModal()" title="Klik untuk Profil & KYC">Mode Tamu</span>
                        <button id="btnCart" class="btn btn-accent" style="display:none" onclick="openCartModal()">🛒 Keranjang (<span class="tabular" id="cartCount">0</span>)</button>
                        <button id="btnWishlist" class="btn" style="display:none" onclick="openWishlistModal()">❤️ Favorit (<span class="tabular" id="wishCount">0</span>)</button>
                        <button id="btnChat" class="btn" style="display:none" onclick="openChatModal()">💬 Chat &amp; RFQ</button>
                        <button id="btnOrders" class="btn" style="display:none" onclick="toggleOrders()">📜 Riwayat Pesanan</button>
                        <button id="btnAddProduct" class="btn btn-primary" style="display:none" onclick="openProductModal()">+ Jual Produk</button>
                        <button id="btnReports" class="btn" style="display:none" onclick="openReportsModal()">📊 Seller Center</button>
                        <button id="btnAdmin" class="btn btn-accent" style="display:none" onclick="openAdminModal()">🛡️ Super Admin</button>
                        <button id="btnLogout" class="btn btn-danger" style="display:none" onclick="logout()">Keluar</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div id="alertBox" class="alert"></div>

    <!-- Mega-Menu Kategori -->
    <nav class="mega-menu" aria-label="Kategori Pertanian">
        <button class="btn btn-sm mega-pill active" onclick="selectMegaCategory('', '', this)">Semua</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('alat_pertanian', 'alat_berat', this)">🚜 Alat Berat</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('alat_pertanian', 'mesin_panen', this)">🌾 Mesin Panen</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('alat_pertanian', 'irigasi', this)">💧 Irigasi</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('alat_pertanian', 'pupuk_pestisida', this)">🧪 Pupuk &amp; Pestisida</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('hasil_pertanian', 'benih', this)">🌱 Benih</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('hasil_pertanian', 'beras_palawija', this)">🍚 Beras &amp; Palawija</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('hasil_pertanian', 'hortikultura', this)">🌶️ Hortikultura</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('hasil_perkebunan', '', this)">🌴 Hasil Perkebunan</button>
        <button class="btn btn-sm mega-pill" onclick="selectMegaCategory('alat_perkebunan', '', this)">🪓 Alat Perkebunan</button>
    </nav>

    <!-- Continuous Rightward New Arrival Promo Ticker -->
    <div class="marquee-ticker" id="newArrivalTickerWrap" aria-label="Pengumuman Produk Terbaru">
        <div class="marquee-label">✨ NEW ARRIVAL</div>
        <div class="marquee-viewport">
            <div class="marquee-track" id="newArrivalTickerTrack"></div>
        </div>
    </div>

    <!-- Hero Promo & Flash Sale Panen Raya -->
    <section class="hero-grid">
        <div class="hero-card hero-carousel" id="heroArrivalCarousel" onmouseenter="pauseHeroCarousel()" onmouseleave="resumeHeroCarousel()">
            <div class="hero-slides-viewport" id="heroSlidesViewport">
                <div class="hero-slide is-active" style="padding:20px 24px;">
                    <span class="badge badge-new-arrival">✨ PRODUK TERBARU • NEW ARRIVAL</span>
                    <h2 style="margin-top:8px; font-size:1.35rem;">Belanja Traktor, Saprotan &amp; Panen Segar Langsung dari Distributor Resmi</h2>
                    <p style="font-size:0.84rem; color:var(--muted); margin-top:4px;">Dukungan harga grosir bertingkat, nego RFQ partai besar, dan logistik kargo truk ke seluruh Indonesia. Gunakan kode <strong style="color:#FDE68A;">PANENRAYA10</strong> untuk diskon 10%!</p>
                </div>
            </div>
            <div class="hero-carousel-controls">
                <div class="hero-dots" id="heroCarouselDots"></div>
                <div class="hero-arrows">
                    <button type="button" class="hero-arrow-btn" onclick="stepHeroSlide(-1)" aria-label="Slide Sebelumnya">‹</button>
                    <button type="button" class="hero-arrow-btn" onclick="stepHeroSlide(1)" aria-label="Slide Berikutnya">›</button>
                </div>
            </div>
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

    <!-- Advanced Filter Bar -->
    <div class="detail-filters liquid-glass-surface">
        <select id="filterSubcategory" onchange="loadProducts()">
            <option value="">Subkategori</option>
            <option value="alat_berat">Alat Berat</option>
            <option value="mesin_panen">Mesin Panen</option>
            <option value="irigasi">Irigasi</option>
            <option value="pupuk_pestisida">Pupuk &amp; Pestisida</option>
            <option value="benih">Benih</option>
            <option value="beras_palawija">Beras &amp; Palawija</option>
            <option value="hortikultura">Hortikultura</option>
            <option value="sawit_karet">Sawit &amp; Karet</option>
            <option value="kopi_kakao">Kopi &amp; Kakao</option>
            <option value="teh_tebu_tembakau">Teh, Tebu &amp; Tembakau</option>
            <option value="kelapa_rempah">Kelapa &amp; Rempah</option>
            <option value="alat_panen_kebun">Alat Panen Kebun</option>
            <option value="mesin_pascapanen">Mesin Pascapanen</option>
            <option value="pemeliharaan_kebun">Pemeliharaan Lahan</option>
        </select>
        <select id="filterProvince" onchange="loadProducts()">
            <option value="">Provinsi</option>
            <option value="Jawa Barat">Jawa Barat</option>
            <option value="Jawa Tengah">Jawa Tengah</option>
            <option value="Jawa Timur">Jawa Timur</option>
            <option value="DI Yogyakarta">DI Yogyakarta</option>
            <option value="Aceh">Aceh</option>
            <option value="Lampung">Lampung</option>
            <option value="Sumatera Utara">Sumatera Utara</option>
            <option value="Sumatera Selatan">Sumatera Selatan</option>
            <option value="Riau">Riau</option>
            <option value="Jambi">Jambi</option>
            <option value="Kalimantan Barat">Kalimantan Barat</option>
            <option value="Kalimantan Tengah">Kalimantan Tengah</option>
            <option value="Kalimantan Timur">Kalimantan Timur</option>
            <option value="Sulawesi Tengah">Sulawesi Tengah</option>
            <option value="Sulawesi Selatan">Sulawesi Selatan</option>
        </select>
        <select id="filterCondition" onchange="loadProducts()">
            <option value="">Kondisi</option>
            <option value="baru">Baru</option>
            <option value="bekas">Bekas Layak Pakai</option>
            <option value="segar">Segar (Grade A)</option>
            <option value="olahan">Olahan</option>
        </select>
        <select id="filterShipping" onchange="loadProducts()">
            <option value="">Pengiriman</option>
            <option value="kargo_truk">🚛 Kargo Truk</option>
            <option value="dump_fuso">🚛 Armada Dump / Fuso</option>
            <option value="kargo_udara">✈️ Kargo Udara Kedap Lembap</option>
            <option value="reguler_instan">⚡ Reguler / Instan</option>
        </select>
        <select id="filterRating" onchange="loadProducts()">
            <option value="">Rating</option>
            <option value="4">⭐ 4+ Bintang</option>
        </select>
        <input id="filterMinPrice" type="number" min="0" placeholder="Harga Min" onchange="loadProducts()">
        <input id="filterMaxPrice" type="number" min="0" placeholder="Harga Max" onchange="loadProducts()">
        <select id="filterSort" onchange="loadProducts()">
            <option value="latest">Urutkan: Terbaru</option>
            <option value="price_asc">Termurah</option>
            <option value="price_desc">Termahal</option>
            <option value="stock_desc">Stok Terbanyak</option>
        </select>
        <label class="check-inline filter-ready-pill"><input type="checkbox" id="filterInStock" onchange="loadProducts()"> Stok Ready</label>
        <button class="btn btn-danger btn-sm filter-reset-btn" onclick="resetDetailFilters()">Reset Filter</button>
    </div>

    <div id="storeBanner" style="display:none; margin-bottom:14px; padding:10px 16px; border-radius:20px; background:rgba(34,197,94,0.22); border:1px solid rgba(134,239,172,0.5); justify-content:space-between; align-items:center;">
        <span id="storeBannerText" style="font-weight:700;"></span>
        <button class="btn btn-sm" onclick="clearSellerFilter()">Lihat Semua Toko</button>
    </div>

    <div id="productGrid" class="grid"></div>
    <div id="catalogPagination" class="catalog-pagination"></div>
</div>

@include('partials.modals')

<script src="/js/api.js"></script>
<script src="/js/catalogSeeder.js"></script>
<script src="/js/plantationSeeder.js"></script>
<script src="/js/shelf_life.js"></script>
<script src="/js/liquid_lens.js"></script>
<script src="/js/storefront.js"></script>
<script src="/js/cart-checkout.js"></script>
<script src="/js/workspace.js"></script>
</body>
</html>
