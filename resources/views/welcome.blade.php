<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaniNiaga — Jual Beli Alat & Hasil Pertanian</title>
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.14);
            --glass-border: rgba(255, 255, 255, 0.35);
            --glass-highlight: rgba(255, 255, 255, 0.55);
            --text: #ffffff;
            --muted: rgba(255, 255, 255, 0.82);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            color: var(--text);
            line-height: 1.5;
            background: #0a180e;
            padding: 24px 16px 48px;
            overflow-x: hidden;
        }
        .bg-3d {
            position: fixed;
            inset: -44px;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(180deg, rgba(10, 24, 14, 0.24) 0%, rgba(10, 24, 14, 0.44) 100%),
                url('/images/terrace-bg.jpg') center / cover no-repeat;
            transform: perspective(1100px) scale(1.06);
            transform-style: preserve-3d;
            will-change: transform;
        }

        /* 1 Kotak Besar Liquid Glass */
        @keyframes shellSlideUp {
            from { opacity: 0; transform: translateY(48px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .liquid-shell {
            position: relative;
            isolation: isolate;
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px 28px 32px;
            border-radius: 44px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            border: 1px solid rgba(255, 255, 255, 0.32);
            box-shadow:
                0 24px 60px rgba(0, 0, 0, 0.40),
                inset 2px 2px 0px -2px rgba(255, 255, 255, 0.75),
                inset -2px -2px 0px -2px rgba(255, 255, 255, 0.35),
                inset 0 0 22px rgba(255, 255, 255, 0.10);
            overflow: hidden;
            animation: shellSlideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: height 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .liquid-shell::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            border-radius: inherit;
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            filter: url(#container-glass);
            -webkit-filter: url(#container-glass);
            pointer-events: none;
        }
        .liquid-shell::after,
        .filter-dock::after,
        .card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1.5px;
            background: linear-gradient(
                135deg,
                rgba(255, 95, 145, 0.75) 0%,
                rgba(255, 205, 75, 0.62) 6%,
                rgba(90, 255, 195, 0.56) 12%,
                rgba(80, 195, 255, 0.52) 18%,
                rgba(255, 255, 255, 0.14) 28%,
                rgba(255, 255, 255, 0.10) 72%,
                rgba(195, 115, 255, 0.52) 82%,
                rgba(80, 195, 255, 0.56) 88%,
                rgba(255, 205, 75, 0.62) 94%,
                rgba(255, 95, 145, 0.75) 100%
            );
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            opacity: 0.85;
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 18px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            flex-wrap: wrap;
        }
        .brand {
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.02em;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }
        .brand span.sub {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
            display: block;
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        /* Liquid Glass Buttons & Pills (Video Art Style) */
        .btn {
            position: relative;
            isolation: isolate;
            border: 1px solid rgba(255, 255, 255, 0.36);
            background: rgb(255 255 255 / 16%);
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            color: #fff;
            padding: 8px 14px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 0.84rem;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
            box-shadow:
                inset 2px 2px 0px -2px rgba(255, 255, 255, 0.72),
                inset -2px -2px 0px -2px rgba(255, 255, 255, 0.32),
                0 6px 16px rgba(0, 0, 0, 0.18);
            transition: transform 0.15s ease, background 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn:hover { background: rgba(255, 255, 255, 0.28); transform: translateY(-1px); }
        .btn:active { transform: scale(0.96); }
        .btn-primary { background: rgba(34, 197, 94, 0.38); border-color: rgba(134, 239, 172, 0.65); }
        .btn-primary:hover { background: rgba(34, 197, 94, 0.55); }
        .btn-accent { background: rgba(245, 158, 11, 0.45); border-color: rgba(253, 224, 71, 0.65); }
        .btn-accent:hover { background: rgba(245, 158, 11, 0.62); }
        .btn-danger { background: rgba(239, 68, 68, 0.38); border-color: rgba(252, 165, 165, 0.6); }
        .btn-danger:hover { background: rgba(239, 68, 68, 0.55); }
        .btn-sm { padding: 5px 11px; font-size: 0.78rem; }

        .pill {
            font-size: 0.78rem;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.32);
            color: #fff;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .avatar-mini {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid rgba(255,255,255,0.6);
            background: rgba(255,255,255,0.2);
        }

        /* Toolbar & Sliding Segmented Liquid Glass Filter */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .filter-dock {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 5px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.06));
            backdrop-filter: blur(2.5px) saturate(140%);
            -webkit-backdrop-filter: blur(2.5px) saturate(140%);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.45), 0 8px 24px rgba(0, 0, 0, 0.18);
        }
        .filter-slider {
            position: absolute;
            top: 5px;
            left: 5px;
            height: calc(100% - 10px);
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.42), rgba(255, 255, 255, 0.22));
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2), inset 0 1px 2px rgba(255, 255, 255, 0.8);
            transition: transform 0.36s cubic-bezier(0.34, 1.45, 0.64, 1), width 0.36s cubic-bezier(0.34, 1.45, 0.64, 1);
            z-index: 0;
            pointer-events: none;
        }
        .filter-tab {
            position: relative;
            z-index: 1;
            border: none;
            background: transparent;
            color: rgba(255, 255, 255, 0.85);
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
            transition: color 0.2s ease, transform 0.15s ease;
            white-space: nowrap;
        }
        .filter-tab:active { transform: scale(0.95); }
        .filter-tab.active { color: #ffffff; text-shadow: 0 1px 4px rgba(0, 0, 0, 0.45); }

        .search-box {
            display: flex;
            gap: 8px;
            flex: 1;
            max-width: 340px;
        }
        .search-box input {
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            padding: 8px 16px;
            backdrop-filter: blur(2px);
        }
        .search-box input::placeholder { color: rgba(255, 255, 255, 0.72); }

        /* Detail Filter Bar */
        .detail-filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
            gap: 8px;
            padding: 10px 14px;
            margin-bottom: 20px;
            border-radius: 24px;
            background: rgba(12, 16, 14, 0.34);
            backdrop-filter: blur(2px);
            border: 1px solid rgba(255, 255, 255, 0.22);
            align-items: center;
        }
        .detail-filters select,
        .detail-filters input {
            padding: 6px 10px;
            font-size: 0.82rem;
            border-radius: 12px;
            background: rgba(15, 28, 18, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
        }
        .check-inline {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: var(--muted);
            cursor: pointer;
        }
        .check-inline input { width: auto; }

        input, select, textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 14px;
            font-size: 0.9rem;
            font-family: inherit;
            background: rgba(15, 28, 18, 0.45);
            color: #fff;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: rgba(255, 255, 255, 0.75); }

        /* Product Cards — Black Liquid Glass + Product Image */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(295px, 1fr));
            gap: 18px;
        }
        @keyframes cardSlideIn {
            from { opacity: 0; transform: translateY(14px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .card {
            position: relative;
            isolation: isolate;
            background: linear-gradient(145deg, rgba(10, 14, 12, 0.44), rgba(6, 9, 8, 0.28));
            backdrop-filter: blur(0px) saturate(165%) contrast(106%);
            -webkit-backdrop-filter: blur(0px) saturate(165%) contrast(106%);
            border: 1px solid rgba(255, 255, 255, 0.26);
            border-radius: 30px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            cursor: pointer;
            box-shadow:
                0 16px 36px rgba(0, 0, 0, 0.40),
                inset 2px 2px 0px -2px rgba(255, 255, 255, 0.70),
                inset -2px -2px 0px -2px rgba(255, 255, 255, 0.28),
                inset 0 0 18px rgba(255, 255, 255, 0.06);
            animation: cardSlideIn 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background 0.2s ease, box-shadow 0.2s ease;
        }
        .card::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: -1;
            border-radius: inherit;
            pointer-events: none;
            backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            filter: url(#container-glass);
            -webkit-filter: url(#container-glass);
            background: linear-gradient(125deg, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 35%, rgba(255, 255, 255, 0.06) 100%);
        }
        .card:hover {
            transform: translateY(-4px);
            background: linear-gradient(145deg, rgba(16, 22, 18, 0.62), rgba(8, 12, 10, 0.44));
        }
        .card:active { transform: scale(0.975); }
        .card-img-wrap {
            width: 100%;
            height: 150px;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(0, 0, 0, 0.25);
        }
        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }
        .card:hover .card-img { transform: scale(1.04); }

        .card-top { display: flex; justify-content: space-between; align-items: center; gap: 6px; flex-wrap: wrap; }
        .badge {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            backdrop-filter: blur(1.5px);
        }
        .badge-alat { background: rgba(14, 165, 233, 0.38); border: 1px solid rgba(125, 211, 252, 0.6); color: #fff; }
        .badge-hasil { background: rgba(34, 197, 94, 0.38); border: 1px solid rgba(134, 239, 172, 0.6); color: #fff; }
        .badge-cond { background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.35); color: #fff; }
        .card h3 { font-size: 1.04rem; line-height: 1.3; text-shadow: 0 1px 4px rgba(0, 0, 0, 0.35); }
        .desc { font-size: 0.84rem; color: var(--muted); flex: 1; }
        .price { font-size: 1.15rem; font-weight: 800; color: #fde68a; }
        .meta { font-size: 0.78rem; color: var(--muted); display: flex; justify-content: space-between; gap: 8px; }
        .card-actions { display: flex; gap: 6px; margin-top: 4px; flex-wrap: wrap; }

        .alert {
            padding: 11px 16px;
            border-radius: 20px;
            margin-bottom: 16px;
            font-size: 0.88rem;
            display: none;
            backdrop-filter: blur(3px);
            font-weight: 600;
        }
        .alert.show { display: block; }
        .alert-success { background: rgba(34, 197, 94, 0.35); color: #fff; border: 1px solid rgba(134, 239, 172, 0.6); }
        .alert-error { background: rgba(239, 68, 68, 0.4); color: #fff; border: 1px solid rgba(252, 165, 165, 0.65); }

        /* Modals — Liquid Glass */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(6, 14, 8, 0.48);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 50;
        }
        .modal-backdrop.open { display: flex; }
        .modal {
            background: linear-gradient(145deg, rgba(24, 44, 28, 0.86), rgba(14, 28, 18, 0.82));
            backdrop-filter: blur(8px) saturate(150%);
            -webkit-backdrop-filter: blur(8px) saturate(150%);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            max-width: 520px;
            width: 100%;
            padding: 22px;
            max-height: 90vh;
            overflow-y: auto;
            color: #fff;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.35);
        }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 4px; color: var(--muted); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

        .profile-avatar-preview {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.65);
            background: rgba(255,255,255,0.14);
        }
        .cart-item-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            margin-bottom: 8px;
        }
        .cart-item-row img {
            width: 56px;
            height: 46px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }
        .pay-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.22);
            cursor: pointer;
            transition: 0.15s ease;
        }
        .pay-option:hover { background: rgba(255, 255, 255, 0.14); }
        .pay-option input { width: auto; }
        .qris-box {
            margin-top: 10px;
            padding: 14px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.94);
            color: #111827;
            text-align: center;
        }
        .order-tracker {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
            margin-top: 5px;
        }
        .track-step {
            font-size: 0.68rem;
            padding: 2px 7px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .track-step.done {
            background: rgba(34, 197, 94, 0.32);
            color: #dcfce7;
            border-color: rgba(134, 239, 172, 0.55);
            font-weight: 700;
        }
        .track-step.current {
            background: rgba(245, 158, 11, 0.45);
            color: #fef3c7;
            border-color: rgba(253, 224, 71, 0.7);
            font-weight: 700;
        }
        .star-picker {
            display: flex;
            gap: 6px;
            margin: 6px 0 10px;
        }
        .star-btn {
            font-size: 1.5rem;
            background: transparent;
            border: none;
            cursor: pointer;
            opacity: 0.35;
            transition: transform 0.12s ease, opacity 0.12s ease;
        }
        .star-btn.active { opacity: 1; transform: scale(1.1); }

        .orders-panel {
            margin-top: 24px;
            background: rgba(12, 16, 14, 0.42);
            backdrop-filter: blur(2px);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            padding: 18px;
            display: none;
        }
        .orders-panel.show { display: block; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.86rem; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid rgba(255, 255, 255, 0.18); }
        th { color: var(--muted); font-weight: 600; }

        @media (max-width: 640px) {
            .liquid-shell { padding: 18px 14px 24px; border-radius: 30px; }
            .filter-dock { width: 100%; justify-content: space-between; }
            .filter-tab { padding: 7px 10px; font-size: 0.78rem; }
        }
    </style>
</head>
<body>
<div class="bg-3d" id="bg3d" aria-hidden="true"></div>
<svg width="0" height="0" style="position:absolute; pointer-events:none;" aria-hidden="true">
    <defs>
        <filter id="container-glass" x="0%" y="0%" width="100%" height="100%">
            <feTurbulence type="fractalNoise" baseFrequency="0.008 0.008" numOctaves="2" seed="92" result="noise"/>
            <feGaussianBlur in="noise" stdDeviation="2" result="blurred"/>
            <feDisplacementMap in="SourceGraphic" in2="blurred" scale="24" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
    </defs>
</svg>

<div class="liquid-shell" id="liquidShell">
    <header class="nav">
        <div class="brand">
            🌾 TaniNiaga
            <span class="sub">Marketplace Alat & Hasil Pertanian</span>
        </div>
        <div class="nav-actions">
            <span id="authStatus" class="pill" style="cursor:default;" onclick="if(state.token) openProfileModal()" title="Klik untuk melihat/edit profil">Mode Tamu (Read-Only)</span>
            <button id="btnWishlist" class="btn" style="display:none" onclick="openWishlistModal()">❤️ Favorit (<span id="wishCount">0</span>)</button>
            <button id="btnCart" class="btn btn-accent" style="display:none" onclick="openCartModal()">🛒 Keranjang (<span id="cartCount">0</span>)</button>
            <button id="btnAddProduct" class="btn btn-primary" style="display:none" onclick="openProductModal()">+ Jual Produk</button>
            <button id="btnReports" class="btn" style="display:none" onclick="openReportsModal()">📊 Laporan &amp; Saldo</button>
            <button id="btnOrders" class="btn" style="display:none" onclick="toggleOrders()">Riwayat Transaksi</button>
            <button id="btnLogin" class="btn btn-primary" onclick="openAuthModal()">Masuk / Daftar</button>
            <button id="btnLogout" class="btn btn-danger" style="display:none" onclick="logout()">Keluar</button>
        </div>
    </header>

    <div id="alertBox" class="alert"></div>

    <div class="toolbar">
        <div class="filter-dock" id="filterDock">
            <div class="filter-slider" id="filterSlider"></div>
            <button class="filter-tab active" data-cat="" onclick="setCategory(this, '')">Semua Produk</button>
            <button class="filter-tab" data-cat="alat_pertanian" onclick="setCategory(this, 'alat_pertanian')">🚜 Alat Pertanian</button>
            <button class="filter-tab" data-cat="hasil_pertanian" onclick="setCategory(this, 'hasil_pertanian')">🌾 Hasil Pertanian</button>
        </div>
        <div class="search-box">
            <input id="searchInput" type="text" placeholder="Cari traktor, beras, lokasi..." onkeydown="if(event.key==='Enter') loadProducts()">
            <button class="btn" onclick="loadProducts()">Cari</button>
        </div>
    </div>

    <!-- Detail Filter Bar -->
    <div class="detail-filters">
        <select id="filterSubcategory" onchange="loadProducts()">
            <option value="">Semua Subkategori</option>
        </select>
        <select id="filterCondition" onchange="loadProducts()">
            <option value="">Semua Kondisi</option>
            <option value="baru">Baru</option>
            <option value="bekas">Bekas</option>
            <option value="segar">Segar</option>
            <option value="olahan">Olahan</option>
        </select>
        <input id="filterMinPrice" type="number" min="0" placeholder="Harga Min (Rp)" onchange="loadProducts()">
        <input id="filterMaxPrice" type="number" min="0" placeholder="Harga Max (Rp)" onchange="loadProducts()">
        <select id="filterSort" onchange="loadProducts()">
            <option value="latest">Urutkan: Terbaru</option>
            <option value="price_asc">Harga Termurah</option>
            <option value="price_desc">Harga Termahal</option>
            <option value="stock_desc">Stok Terbanyak</option>
        </select>
        <label class="check-inline">
            <input type="checkbox" id="filterInStock" onchange="loadProducts()"> Stok Tersedia
        </label>
        <button class="btn btn-sm" onclick="resetDetailFilters()">Reset Filter</button>
    </div>

    <div id="storeBanner" style="display:none; margin-bottom:14px; padding:10px 16px; border-radius:20px; background:rgba(34,197,94,0.22); border:1px solid rgba(134,239,172,0.5); justify-content:space-between; align-items:center;">
        <span id="storeBannerText" style="font-weight:700;"></span>
        <button class="btn btn-sm" onclick="clearSellerFilter()">Lihat Semua Toko</button>
    </div>

    <div id="productGrid" class="grid"></div>
</div>

<!-- Riwayat Transaksi Modal -->
<div id="ordersModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('ordersModal')">
    <div class="modal" style="max-width:960px;">
        <div class="modal-header">
            <h3>📜 Riwayat Transaksi &amp; Lacak Pesanan</h3>
            <div style="display:flex; gap:8px;">
                <button class="btn btn-sm" onclick="loadOrders()">↻ Refresh</button>
                <button class="btn btn-sm" onclick="closeModal('ordersModal')">✕</button>
            </div>
        </div>
        <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:12px;" id="orderFilterTabs">
            <button class="btn btn-sm btn-primary" data-status="" onclick="setOrderFilter(this, '')">Semua</button>
            <button class="btn btn-sm" data-status="pending" onclick="setOrderFilter(this, 'pending')">⏳ Belum Dibayar</button>
            <button class="btn btn-sm" data-status="paid" onclick="setOrderFilter(this, 'paid')">📦 Diproses</button>
            <button class="btn btn-sm" data-status="shipped" onclick="setOrderFilter(this, 'shipped')">🚚 Dikirim</button>
            <button class="btn btn-sm" data-status="completed" onclick="setOrderFilter(this, 'completed')">✅ Sudah Tiba</button>
            <button class="btn btn-sm" data-status="cancelled" onclick="setOrderFilter(this, 'cancelled')">✕ Dibatalkan</button>
        </div>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Pembeli</th>
                        <th>Total</th>
                        <th>Tracking &amp; Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="ordersBody"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Wishlist Modal -->
<div id="wishlistModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('wishlistModal')">
    <div class="modal">
        <div class="modal-header">
            <h3>❤️ Produk Favorit (Wishlist)</h3>
            <button class="btn btn-sm" onclick="closeModal('wishlistModal')">✕</button>
        </div>
        <div id="wishlistList"></div>
    </div>
</div>

<!-- Review Modal -->
<div id="reviewModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('reviewModal')">
    <div class="modal">
        <div class="modal-header">
            <h3>⭐ Beri Ulasan Produk</h3>
            <button class="btn btn-sm" onclick="closeModal('reviewModal')">✕</button>
        </div>
        <form onsubmit="submitReview(event)">
            <input type="hidden" id="revOrderId">
            <p id="revProdName" style="font-weight:700; margin-bottom:8px;"></p>
            <div class="form-group">
                <label>Rating Kepuasan</label>
                <div class="star-picker" id="starPicker">
                    <button type="button" class="star-btn active" onclick="setRating(1)">⭐</button>
                    <button type="button" class="star-btn active" onclick="setRating(2)">⭐</button>
                    <button type="button" class="star-btn active" onclick="setRating(3)">⭐</button>
                    <button type="button" class="star-btn active" onclick="setRating(4)">⭐</button>
                    <button type="button" class="star-btn active" onclick="setRating(5)">⭐</button>
                </div>
                <input type="hidden" id="revRating" value="5">
            </div>
            <div class="form-group">
                <label>Ulasan Anda</label>
                <textarea id="revComment" rows="3" placeholder="Bagaimana kualitas alat atau hasil panen ini?"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Kirim Ulasan</button>
        </form>
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('detailModal')">
    <div class="modal">
        <div class="modal-header">
            <h3 id="detailTitle">Detail Produk</h3>
            <button class="btn btn-sm" onclick="closeModal('detailModal')">✕</button>
        </div>
        <div id="detailBody" style="display:flex; flex-direction:column; gap:10px;"></div>
    </div>
</div>

<!-- Auth Modal -->
<div id="authModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('authModal')">
    <div class="modal">
        <div class="modal-header">
            <h3 id="authTitle">Masuk ke TaniNiaga</h3>
            <button class="btn btn-sm" onclick="closeModal('authModal')">✕</button>
        </div>
        <div style="display:flex; gap:8px; margin-bottom:12px;">
            <button class="btn btn-sm btn-primary" id="tabLogin" onclick="switchAuthTab('login')">Login</button>
            <button class="btn btn-sm" id="tabRegister" onclick="switchAuthTab('register')">Register</button>
        </div>
        <div id="demoQuick" style="margin-bottom: 12px; font-size: 0.8rem; color: var(--muted);">
            Akun demo (password: <code>password123</code>):
            <div style="display:flex; gap:6px; margin-top:6px; flex-wrap:wrap;">
                <button type="button" class="btn btn-sm" onclick="fillDemo('petani@tani.id','manage')">Petani (Manage)</button>
                <button type="button" class="btn btn-sm" onclick="fillDemo('pembeli@tani.id','buyer')">Pembeli (Buyer)</button>
                <button type="button" class="btn btn-sm" onclick="fillDemo('admin@tani.id','manage')">Admin</button>
            </div>
        </div>
        <form id="authForm" onsubmit="submitAuth(event)">
            <div id="registerFields" style="display:none;">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="authName" placeholder="Contoh: Pak Slamet">
                </div>
                <div class="form-group">
                    <label>Peran (Role)</label>
                    <select id="authRole">
                        <option value="petani">Petani / Penjual Alat</option>
                        <option value="pembeli">Pembeli</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" id="authEmail" required placeholder="email@contoh.id">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="authPassword" required placeholder="Minimal 8 karakter">
            </div>
            <div id="confirmField" class="form-group" style="display:none;">
                <label>Konfirmasi Password</label>
                <input type="password" id="authPasswordConfirm" placeholder="Ulangi password">
            </div>
            <div id="modeField" class="form-group">
                <label>Mode Token Abilities (Otorisasi)</label>
                <select id="authMode">
                    <option value="manage">manage (CRUD Produk + Order)</option>
                    <option value="buyer">buyer (Baca Produk + Buat Order)</option>
                    <option value="read">read (Hanya Baca)</option>
                    <option value="edit">edit (Baca + Ubah Produk)</option>
                    <option value="delete">delete (Baca + Hapus Produk)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Kirim</button>
        </form>
    </div>
</div>

<!-- Profile Modal -->
<div id="profileModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('profileModal')">
    <div class="modal">
        <div class="modal-header">
            <h3>Profil Pengguna</h3>
            <button class="btn btn-sm" onclick="closeModal('profileModal')">✕</button>
        </div>
        <form onsubmit="submitProfile(event)">
            <div style="display:flex; align-items:center; gap:14px; margin-bottom:14px;">
                <img id="profAvatarPreview" class="profile-avatar-preview" src="" alt="Foto Profil">
                <div style="flex:1;">
                    <label style="font-size:0.8rem; color:var(--muted); display:block; margin-bottom:4px;">Ganti Foto Profil (JPG/PNG/WEBP)</label>
                    <input type="file" id="profAvatarFile" accept="image/*" onchange="previewAvatar(event)">
                </div>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" id="profName" required>
            </div>
            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" id="profPhone" placeholder="0812-xxxx-xxxx">
            </div>
            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea id="profAddress" rows="2" placeholder="Jl. Raya Pertanian No. 12..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Profil</button>
        </form>
    </div>
</div>

<!-- Product Modal -->
<div id="productModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('productModal')">
    <div class="modal">
        <div class="modal-header">
            <h3 id="productModalTitle">Tambah Produk</h3>
            <button class="btn btn-sm" onclick="closeModal('productModal')">✕</button>
        </div>
        <form onsubmit="submitProduct(event)">
            <input type="hidden" id="prodId">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" id="prodName" required placeholder="Contoh: Traktor Mini / Beras Organik">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Kategori</label>
                    <select id="prodCategory">
                        <option value="alat_pertanian">Alat Pertanian</option>
                        <option value="hasil_pertanian">Hasil Pertanian</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Subkategori</label>
                    <select id="prodSubcategory">
                        <option value="traktor">Traktor</option>
                        <option value="sprayer">Sprayer</option>
                        <option value="mesin_panen">Mesin Panen</option>
                        <option value="perkakas">Perkakas</option>
                        <option value="padi_beras">Padi & Beras</option>
                        <option value="palawija">Palawija</option>
                        <option value="sayuran">Sayuran</option>
                        <option value="perkebunan">Perkebunan</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Kondisi</label>
                    <select id="prodCondition">
                        <option value="baru">Baru</option>
                        <option value="bekas">Bekas</option>
                        <option value="segar">Segar</option>
                        <option value="olahan">Olahan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" id="prodUnit" required placeholder="unit / kg / karung">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Harga Jual (Rp)</label>
                    <input type="number" id="prodPrice" required min="100">
                </div>
                <div class="form-group">
                    <label>Harga Coret / Asli (Opsional)</label>
                    <input type="number" id="prodOriginalPrice" min="100" placeholder="Jika ada diskon">
                </div>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" id="prodStock" required min="0">
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" id="prodLocation" placeholder="Kota / Kabupaten">
            </div>
            <div class="form-group">
                <label>Upload Gambar Produk (Opsional)</label>
                <input type="file" id="prodImageFile" accept="image/*">
            </div>
            <div class="form-group">
                <label>Atau URL Gambar</label>
                <input type="text" id="prodImageUrl" placeholder="/images/products/traktor-mini.svg">
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="prodDesc" rows="2" placeholder="Spesifikasi alat atau kualitas hasil panen..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Simpan Produk</button>
        </form>
    </div>
</div>

<!-- Cart Modal (Step 1) -->
<div id="cartModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('cartModal')">
    <div class="modal">
        <div class="modal-header">
            <h3>🛒 Keranjang Belanja</h3>
            <button class="btn btn-sm" onclick="closeModal('cartModal')">✕</button>
        </div>
        <div id="cartItemsList" style="margin-bottom:14px;"></div>
        <div id="cartTotalBar" style="display:flex; justify-content:space-between; font-weight:800; font-size:1.05rem; margin-bottom:14px; color:#fde68a;"></div>
        <div id="checkoutForm">
            <button type="button" class="btn btn-accent" style="width:100%; justify-content:center;" onclick="goToPayment()">Checkout Sekarang →</button>
        </div>
    </div>
</div>

<!-- Payment Modal (Step 2: Alamat Tujuan + QRIS / COD) -->
<div id="paymentModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('paymentModal')">
    <div class="modal">
        <div class="modal-header">
            <h3>💳 Menu Pembayaran</h3>
            <button class="btn btn-sm" onclick="closeModal('paymentModal')">✕</button>
        </div>
        <form onsubmit="submitPayment(event)">
            <div id="paymentSummary" style="font-size:0.85rem; color:var(--muted); margin-bottom:12px; padding:10px 12px; border-radius:16px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.18);"></div>

            <div class="form-group">
                <label>Pastikan Alamat Tujuan Pengiriman</label>
                <textarea id="payAddress" required rows="2" placeholder="Masukkan alamat lengkap tujuan pengiriman..."></textarea>
                <label class="check-inline" style="margin-top:6px;">
                    <input type="checkbox" id="confirmAddressCheck" required>
                    Saya pastikan alamat tujuan di atas sudah benar
                </label>
            </div>

            <div class="form-group">
                <label>Pilih Metode Pembayaran</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <label class="pay-option">
                        <input type="radio" name="payMethod" value="qris" checked onchange="togglePayView()">
                        <div>
                            <div style="font-weight:700; font-size:0.88rem;">📱 QRIS</div>
                            <div style="font-size:0.74rem; color:var(--muted);">Scan QR Instan</div>
                        </div>
                    </label>
                    <label class="pay-option">
                        <input type="radio" name="payMethod" value="cod" onchange="togglePayView()">
                        <div>
                            <div style="font-weight:700; font-size:0.88rem;">🚚 COD</div>
                            <div style="font-size:0.74rem; color:var(--muted);">Bayar di Tempat</div>
                        </div>
                    </label>
                </div>

                <div id="qrisPreview" class="qris-box">
                    <div style="font-weight:800; font-size:0.85rem; margin-bottom:6px;">QRIS TaniNiaga</div>
                    <svg width="130" height="130" viewBox="0 0 130 130" style="margin:0 auto; display:block;" aria-label="QRIS Code">
                        <rect width="130" height="130" fill="#ffffff"/>
                        <rect x="8" y="8" width="32" height="32" fill="none" stroke="#111" stroke-width="5"/>
                        <rect x="16" y="16" width="16" height="16" fill="#111"/>
                        <rect x="90" y="8" width="32" height="32" fill="none" stroke="#111" stroke-width="5"/>
                        <rect x="98" y="16" width="16" height="16" fill="#111"/>
                        <rect x="8" y="90" width="32" height="32" fill="none" stroke="#111" stroke-width="5"/>
                        <rect x="16" y="98" width="16" height="16" fill="#111"/>
                        <path d="M50 12h8v8h-8zM66 12h12v8H66zM50 28h16v8H50zM72 28h8v12h-8zM12 50h16v8H12zM36 50h12v12H36zM56 52h16v16H56zM80 50h12v8H80zM100 50h18v12h-18zM12 68h12v12H12zM48 76h12v8H48zM70 72h16v16H70zM96 74h22v10H96zM50 96h14v10H50zM74 96h12v18H74zM96 94h22v24H96z" fill="#111"/>
                    </svg>
                    <div id="qrisAmount" style="font-weight:700; font-size:0.85rem; margin-top:6px; color:#15803d;"></div>
                </div>
                <div id="codPreview" style="display:none; margin-top:10px; padding:10px 12px; border-radius:14px; background:rgba(245,158,11,0.18); border:1px solid rgba(253,224,71,0.4); font-size:0.82rem;">
                    💵 Pembayaran dilakukan secara tunai langsung kepada kurir saat pesanan tiba di alamat tujuan Anda.
                </div>
            </div>

            <div style="display:flex; gap:8px;">
                <button type="button" class="btn" style="flex:1; justify-content:center;" onclick="closeModal('paymentModal'); openCartModal();">← Kembali</button>
                <button type="submit" class="btn btn-accent" style="flex:2; justify-content:center;">Bayar &amp; Buat Pesanan</button>
            </div>
        </form>
    </div>
</div>

<!-- Seller Reports & Withdrawal Modal -->
<div id="reportsModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('reportsModal')">
    <div class="modal" style="max-width:600px;">
        <div class="modal-header">
            <h3>📊 Laporan Penjualan &amp; Penarikan Dana</h3>
            <button class="btn btn-sm" onclick="closeModal('reportsModal')">✕</button>
        </div>
        <div id="reportStats" style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:14px;"></div>
        <div style="display:flex; gap:8px; margin-bottom:14px;">
            <button type="button" class="btn btn-primary btn-sm" onclick="downloadCsvReport()">⬇ Ekspor Laporan CSV</button>
        </div>
        <form onsubmit="submitWithdrawal(event)" style="padding-top:10px; border-top:1px solid rgba(255,255,255,0.18);">
            <div style="font-weight:700; font-size:0.9rem; margin-bottom:8px;">Ajukan Penarikan Saldo</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Jumlah (Rp)</label>
                    <input type="number" id="wdAmount" min="10000" required placeholder="Minimal 10.000">
                </div>
                <div class="form-group">
                    <label>Nama Bank / E-Wallet</label>
                    <input type="text" id="wdBank" required placeholder="BRI / BCA / Mandiri">
                </div>
            </div>
            <div class="form-group">
                <label>No. Rekening</label>
                <input type="text" id="wdAccount" required placeholder="1234567890">
            </div>
            <button type="submit" class="btn btn-accent" style="width:100%; justify-content:center;">Ajukan Penarikan</button>
        </form>
        <div id="wdList" style="margin-top:14px; font-size:0.82rem;"></div>
    </div>
</div>

<script>
const SUBCATEGORIES = {
    '': [
        { v: 'traktor', l: 'Traktor' },
        { v: 'sprayer', l: 'Sprayer' },
        { v: 'mesin_panen', l: 'Mesin Panen' },
        { v: 'perkakas', l: 'Perkakas' },
        { v: 'padi_beras', l: 'Padi & Beras' },
        { v: 'palawija', l: 'Palawija' },
        { v: 'sayuran', l: 'Sayuran' },
        { v: 'perkebunan', l: 'Perkebunan' },
    ],
    'alat_pertanian': [
        { v: 'traktor', l: 'Traktor' },
        { v: 'sprayer', l: 'Sprayer' },
        { v: 'mesin_panen', l: 'Mesin Panen' },
        { v: 'perkakas', l: 'Perkakas' },
    ],
    'hasil_pertanian': [
        { v: 'padi_beras', l: 'Padi & Beras' },
        { v: 'palawija', l: 'Palawija' },
        { v: 'sayuran', l: 'Sayuran' },
        { v: 'perkebunan', l: 'Perkebunan' },
    ]
};

const state = {
    token: localStorage.getItem('tn_token') || null,
    user: JSON.parse(localStorage.getItem('tn_user') || 'null'),
    abilities: JSON.parse(localStorage.getItem('tn_abilities') || '[]'),
    category: '',
    authMode: 'login',
    products: [],
    cart: { data: [], total_items: 0, grand_total: 0 },
    selectedCartIds: new Set(),
    orderStatusFilter: '',
    orders: [],
    wishlistIds: new Set(),
    wishlistItems: [],
    sellerFilter: null,
};

const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
const defaultAvatar = 'data:image/svg+xml;utf8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><rect width="80" height="80" fill="#1b4332"/><circle cx="40" cy="30" r="14" fill="#d9f99d"/><path d="M16 70 C16 52 64 52 64 70" fill="#d9f99d"/></svg>');
const defaultProdImg = '/images/products/traktor-mini.jpg';

function playShellEntrance() {
    const shell = document.getElementById('liquidShell');
    if (!shell) return;
    shell.style.animation = 'none';
    shell.offsetHeight;
    shell.style.animation = 'shellSlideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both';
}

function moveFilterSlider(activeBtn) {
    const slider = document.getElementById('filterSlider');
    if (!activeBtn || !slider) return;
    slider.style.width = `${activeBtn.offsetWidth}px`;
    slider.style.transform = `translateX(${activeBtn.offsetLeft - 5}px)`;
}

function populateSubcategories() {
    const sel = document.getElementById('filterSubcategory');
    const current = sel.value;
    const opts = SUBCATEGORIES[state.category] || SUBCATEGORIES[''];
    sel.innerHTML = '<option value="">Semua Subkategori</option>' +
        opts.map(o => `<option value="${o.v}">${o.l}</option>`).join('');
    if (opts.some(o => o.v === current)) sel.value = current;
}

function resetDetailFilters() {
    document.getElementById('filterSubcategory').value = '';
    document.getElementById('filterCondition').value = '';
    document.getElementById('filterMinPrice').value = '';
    document.getElementById('filterMaxPrice').value = '';
    document.getElementById('filterSort').value = 'latest';
    document.getElementById('filterInStock').checked = false;
    document.getElementById('searchInput').value = '';
    loadProducts();
}

function showAlert(msg, type = 'success') {
    const box = document.getElementById('alertBox');
    box.className = `alert alert-${type} show`;
    box.textContent = msg;
    setTimeout(() => box.classList.remove('show'), 5000);
}

async function api(path, options = {}) {
    const isForm = options.body instanceof FormData;
    const headers = { 'Accept': 'application/json', ...(options.headers || {}) };
    if (!isForm && !headers['Content-Type']) headers['Content-Type'] = 'application/json';
    if (state.token) headers['Authorization'] = `Bearer ${state.token}`;
    const res = await fetch(path, { ...options, headers });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
        throw new Error(firstErr || data.message || `HTTP ${res.status}`);
    }
    return data;
}

function syncAuthUI() {
    const loggedIn = Boolean(state.token && state.user);
    const statusEl = document.getElementById('authStatus');
    if (loggedIn) {
        const av = state.user.avatar || defaultAvatar;
        statusEl.style.cursor = 'pointer';
        statusEl.innerHTML = `<img src="${escapeHtml(av)}" class="avatar-mini" alt=""> ${escapeHtml(state.user.name)} (${escapeHtml(state.user.role)})`;
    } else {
        statusEl.style.cursor = 'default';
        statusEl.textContent = 'Mode Tamu (Read-Only)';
    }
    document.getElementById('btnLogin').style.display = loggedIn ? 'none' : 'inline-flex';
    document.getElementById('btnLogout').style.display = loggedIn ? 'inline-flex' : 'none';
    document.getElementById('btnWishlist').style.display = loggedIn ? 'inline-flex' : 'none';
    document.getElementById('btnCart').style.display = loggedIn ? 'inline-flex' : 'none';
    document.getElementById('btnAddProduct').style.display =
        loggedIn && state.abilities.includes('products:create') ? 'inline-flex' : 'none';
    document.getElementById('btnReports').style.display =
        loggedIn && ['petani', 'admin'].includes(state.user?.role) ? 'inline-flex' : 'none';
    document.getElementById('btnOrders').style.display =
        loggedIn && state.abilities.includes('orders:read') ? 'inline-flex' : 'none';
    if (loggedIn) {
        loadCart();
        loadWishlist();
    }
}

async function loadProducts() {
    const params = new URLSearchParams();
    if (state.category) params.set('category', state.category);
    const sub = document.getElementById('filterSubcategory').value;
    const cond = document.getElementById('filterCondition').value;
    const minP = document.getElementById('filterMinPrice').value;
    const maxP = document.getElementById('filterMaxPrice').value;
    const sort = document.getElementById('filterSort').value;
    const inStock = document.getElementById('filterInStock').checked;
    const search = document.getElementById('searchInput').value.trim();

    if (sub) params.set('subcategory', sub);
    if (cond) params.set('condition', cond);
    if (minP) params.set('min_price', minP);
    if (maxP) params.set('max_price', maxP);
    if (sort) params.set('sort', sort);
    if (inStock) params.set('in_stock', '1');
    if (search) params.set('search', search);
    if (state.sellerFilter) params.set('seller_id', state.sellerFilter.id);

    const endpoint = state.token && state.abilities.includes('products:read')
        ? `/api/products?${params}`
        : `/api/catalog?${params}`;

    try {
        const res = await api(endpoint);
        state.products = res.data || [];
        renderProducts();
    } catch (e) {
        showAlert(e.message, 'error');
    }
}

function renderProducts() {
    const shell = document.getElementById('liquidShell');
    const grid = document.getElementById('productGrid');
    const prevHeight = shell ? shell.offsetHeight : null;

    if (!state.products.length) {
        grid.innerHTML = '<div class="card"><p class="desc">Tidak ada produk yang cocok dengan filter ini.</p></div>';
    } else {
        grid.innerHTML = state.products.map((p, idx) => {
            const isAlat = p.category === 'alat_pertanian';
            const canManage = state.user && (state.user.role === 'admin' || state.user.id === p.user_id);
            const canEdit = canManage && state.abilities.includes('products:update');
            const canDelete = canManage && state.abilities.includes('products:delete');
            const canBuy = Boolean(state.token) && p.stock > 0;
            const imgSrc = p.image || defaultProdImg;

            const isWish = state.wishlistIds.has(p.id);
            const hasDisc = p.discount_percent > 0 && p.original_price > p.price;

            return `
            <article class="card" style="animation-delay:${Math.min(idx * 35, 210)}ms" onclick="openDetailModal(${p.id})">
                <div class="card-img-wrap">
                    <img class="card-img" src="${escapeHtml(imgSrc)}" alt="${escapeHtml(p.name)}">
                </div>
                <div class="card-top">
                    <span class="badge ${isAlat ? 'badge-alat' : 'badge-hasil'}">${isAlat ? 'Alat Pertanian' : 'Hasil Pertanian'}</span>
                    <div style="display:flex; gap:4px;">
                        ${hasDisc ? `<span class="badge btn-danger">-${p.discount_percent}%</span>` : ''}
                        ${p.subcategory ? `<span class="badge badge-cond">${escapeHtml(p.subcategory.replace('_',' '))}</span>` : ''}
                        ${p.condition ? `<span class="badge badge-cond">${escapeHtml(p.condition)}</span>` : ''}
                    </div>
                </div>
                <h3>${escapeHtml(p.name)}</h3>
                <p class="desc">${escapeHtml(p.description || '-')}</p>
                <div class="price">
                    ${rupiah(p.price)} <small style="font-weight:400;color:var(--muted);">/ ${escapeHtml(p.unit)}</small>
                    ${hasDisc ? `<div style="font-size:0.76rem; color:rgba(255,255,255,0.55); text-decoration:line-through; font-weight:500;">${rupiah(p.original_price)}</div>` : ''}
                </div>
                <div class="meta">
                    <span>Stok: <strong>${p.stock}</strong> ${escapeHtml(p.unit)} • Terjual ${p.sold_count || 0}</span>
                    <span>📍 ${escapeHtml(p.location || 'Indonesia')}</span>
                </div>
                <div class="meta">
                    <span style="cursor:pointer; text-decoration:underline dotted rgba(255,255,255,0.45);" onclick="event.stopPropagation(); filterBySeller(${p.seller?.id}, '${escapeHtml(p.seller?.name || '')}')" title="Lihat etalase penjual">🏪 ${escapeHtml(p.seller?.name || '-')}</span>
                    <span>${p.reviews_count ? `⭐ ${p.average_rating} (${p.reviews_count})` : 'Belum ada ulasan'}</span>
                </div>
                <div class="card-actions" onclick="event.stopPropagation()">
                    ${canBuy ? `<button class="btn btn-accent btn-sm" onclick="addToCart(${p.id})">+ Keranjang</button>` : ''}
                    ${state.token ? `<button class="btn btn-sm" onclick="toggleWishlist(${p.id})" title="Simpan ke Favorit">${isWish ? '❤️' : '🤍'}</button>` : ''}
                    ${canEdit ? `<button class="btn btn-sm" onclick="openProductModal(${p.id})">Edit</button>` : ''}
                    ${canDelete ? `<button class="btn btn-danger btn-sm" onclick="deleteProduct(${p.id})">Hapus</button>` : ''}
                </div>
            </article>`;
        }).join('');
    }

    if (shell && prevHeight) {
        shell.style.height = 'auto';
        const nextHeight = shell.offsetHeight;
        if (Math.abs(nextHeight - prevHeight) > 4) {
            shell.style.height = `${prevHeight}px`;
            shell.offsetHeight;
            shell.style.height = `${nextHeight}px`;
            clearTimeout(shell._heightTimer);
            shell._heightTimer = setTimeout(() => { shell.style.height = 'auto'; }, 470);
        }
    }
}

async function openDetailModal(id) {
    let p = state.products.find(x => x.id === id);
    if (!p && state.token) {
        try {
            const res = await api(`/api/products/${id}`);
            p = res.data;
        } catch (_) {}
    }
    if (!p) {
        showAlert('Detail produk sudah tidak tersedia.', 'error');
        return;
    }
    const isAlat = p.category === 'alat_pertanian';
    const canManage = state.user && (state.user.role === 'admin' || state.user.id === p.user_id);
    const canEdit = canManage && state.abilities.includes('products:update');
    const canDelete = canManage && state.abilities.includes('products:delete');
    const canBuy = Boolean(state.token) && p.stock > 0;

    document.getElementById('detailTitle').textContent = p.name;
    document.getElementById('detailBody').innerHTML = `
        <div class="card-img-wrap" style="height:190px;">
            <img class="card-img" src="${escapeHtml(p.image || defaultProdImg)}" alt="${escapeHtml(p.name)}">
        </div>
        <div class="card-top">
            <span class="badge ${isAlat ? 'badge-alat' : 'badge-hasil'}">${isAlat ? 'Alat Pertanian' : 'Hasil Pertanian'}</span>
            ${p.condition ? `<span class="badge badge-cond">${escapeHtml(p.condition)}</span>` : ''}
        </div>
        <p style="color:var(--muted);">${escapeHtml(p.description || 'Tidak ada deskripsi tambahan.')}</p>
        <div class="price">${rupiah(p.price)} <small style="font-weight:400;color:var(--muted);">/ ${escapeHtml(p.unit)}</small></div>
        <div class="meta"><span>Stok tersedia: <strong>${p.stock} ${escapeHtml(p.unit)}</strong></span><span>📍 ${escapeHtml(p.location || 'Indonesia')}</span></div>
        <div class="meta"><span>Penjual: ${escapeHtml(p.seller?.name || '-')}</span><span>${escapeHtml(p.date || '')}</span></div>
        <div class="card-actions" style="margin-top:8px;">
            ${canBuy ? `<button class="btn btn-accent" onclick="addToCart(${p.id}); closeModal('detailModal')">+ Tambah ke Keranjang</button>` : ''}
            ${canEdit ? `<button class="btn" onclick="closeModal('detailModal'); openProductModal(${p.id})">Edit</button>` : ''}
            ${canDelete ? `<button class="btn btn-danger" onclick="closeModal('detailModal'); deleteProduct(${p.id})">Hapus</button>` : ''}
            ${!state.token ? `<button class="btn btn-primary" onclick="closeModal('detailModal'); openAuthModal()">Masuk untuk Membeli</button>` : ''}
        </div>
        <div id="detailReviews" style="margin-top:10px; padding-top:10px; border-top:1px solid rgba(255,255,255,0.18); font-size:0.84rem;">Memuat ulasan...</div>
        <div id="detailQuestions" style="margin-top:10px; padding-top:10px; border-top:1px solid rgba(255,255,255,0.18); font-size:0.84rem;">Memuat diskusi...</div>
    `;
    document.getElementById('detailModal').classList.add('open');

    try {
        const [rev, qRes] = await Promise.all([
            api(`/api/products/${p.id}/reviews`),
            api(`/api/products/${p.id}/questions`),
        ]);
        const list = rev.data || [];
        document.getElementById('detailReviews').innerHTML = list.length
            ? `<div style="font-weight:700; margin-bottom:6px;">⭐ ${rev.average_rating} / 5 (${rev.reviews_count} ulasan)</div>` +
              list.map(r => `<div style="padding:6px 0; border-bottom:1px solid rgba(255,255,255,0.1);"><strong>${escapeHtml(r.user?.name || 'Pembeli')}</strong> • ${'⭐'.repeat(r.rating)}<div style="color:var(--muted);">${escapeHtml(r.comment || '')}</div></div>`).join('')
            : '<span style="color:var(--muted);">Belum ada ulasan untuk produk ini.</span>';

        const qList = qRes.data || [];
        document.getElementById('detailQuestions').innerHTML =
            `<div style="font-weight:700; margin-bottom:6px;">💬 Diskusi &amp; Tanya Penjual (${qList.length})</div>` +
            (qList.length
                ? qList.map(q => `<div style="padding:6px 0; border-bottom:1px solid rgba(255,255,255,0.1);"><strong>${escapeHtml(q.user?.name || '-')}</strong> <small style="color:var(--muted);">(${escapeHtml(q.user?.role || '')})</small><div>${escapeHtml(q.message)}</div></div>`).join('')
                : '<div style="color:var(--muted); margin-bottom:6px;">Belum ada pertanyaan.</div>') +
            (state.token ? `<form onsubmit="submitQuestion(event, ${p.id})" style="display:flex; gap:6px; margin-top:8px;"><input id="qInput" type="text" required placeholder="Tanya stok, kondisi, atau pengiriman..."><button class="btn btn-sm btn-primary">Kirim</button></form>` : '');
    } catch (_) {
        document.getElementById('detailReviews').innerHTML = '';
        document.getElementById('detailQuestions').innerHTML = '';
    }
}

function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
}

function setCategory(btn, cat) {
    state.category = cat;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    moveFilterSlider(btn);
    populateSubcategories();
    loadProducts();
}

function openAuthModal() { document.getElementById('authModal').classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function switchAuthTab(mode) {
    state.authMode = mode;
    const isReg = mode === 'register';
    document.getElementById('authTitle').textContent = isReg ? 'Daftar Akun Baru' : 'Masuk ke TaniNiaga';
    document.getElementById('registerFields').style.display = isReg ? 'block' : 'none';
    document.getElementById('confirmField').style.display = isReg ? 'block' : 'none';
    document.getElementById('modeField').style.display = isReg ? 'none' : 'block';
    document.getElementById('demoQuick').style.display = isReg ? 'none' : 'block';
    document.getElementById('tabLogin').classList.toggle('btn-primary', !isReg);
    document.getElementById('tabRegister').classList.toggle('btn-primary', isReg);
}

function fillDemo(email, mode) {
    document.getElementById('authEmail').value = email;
    document.getElementById('authPassword').value = 'password123';
    document.getElementById('authMode').value = mode;
}

async function submitAuth(e) {
    e.preventDefault();
    try {
        if (state.authMode === 'register') {
            await api('/api/register', {
                method: 'POST',
                body: JSON.stringify({
                    name: document.getElementById('authName').value,
                    email: document.getElementById('authEmail').value,
                    password: document.getElementById('authPassword').value,
                    password_confirmation: document.getElementById('authPasswordConfirm').value,
                    role: document.getElementById('authRole').value,
                })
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
            })
        });
        state.token = res.token;
        state.user = res.user;
        state.abilities = res.abilities;
        localStorage.setItem('tn_token', res.token);
        localStorage.setItem('tn_user', JSON.stringify(res.user));
        localStorage.setItem('tn_abilities', JSON.stringify(res.abilities));
        closeModal('authModal');
        playShellEntrance();
        syncAuthUI();
        loadProducts();
        showAlert(`Selamat datang, ${res.user.name}!`);
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function logout() {
    try { await api('/api/logout', { method: 'POST' }); } catch (_) {}
    state.token = null;
    state.user = null;
    state.abilities = [];
    state.cart = { data: [], total_items: 0, grand_total: 0 };
    localStorage.removeItem('tn_token');
    localStorage.removeItem('tn_user');
    localStorage.removeItem('tn_abilities');
    closeModal('ordersModal');
    syncAuthUI();
    loadProducts();
    showAlert('Berhasil keluar.');
}

// Profile Modal & Update
function openProfileModal() {
    if (!state.user) return;
    document.getElementById('profName').value = state.user.name || '';
    document.getElementById('profPhone').value = state.user.phone || '';
    document.getElementById('profAddress').value = state.user.address || '';
    document.getElementById('profAvatarFile').value = '';
    document.getElementById('profAvatarPreview').src = state.user.avatar || defaultAvatar;
    document.getElementById('profileModal').classList.add('open');
}

function previewAvatar(e) {
    const file = e.target.files[0];
    if (file) document.getElementById('profAvatarPreview').src = URL.createObjectURL(file);
}

async function submitProfile(e) {
    e.preventDefault();
    const fd = new FormData();
    fd.append('name', document.getElementById('profName').value);
    fd.append('phone', document.getElementById('profPhone').value);
    fd.append('address', document.getElementById('profAddress').value);
    const file = document.getElementById('profAvatarFile').files[0];
    if (file) fd.append('avatar', file);

    try {
        const res = await api('/api/profile', { method: 'POST', body: fd });
        state.user = res.user;
        localStorage.setItem('tn_user', JSON.stringify(res.user));
        closeModal('profileModal');
        syncAuthUI();
        showAlert('Profil berhasil diperbarui!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

// Product Modal
function openProductModal(id = null) {
    const p = id ? state.products.find(x => x.id === id) : null;
    document.getElementById('productModalTitle').textContent = p ? 'Edit Produk' : 'Tambah Produk';
    document.getElementById('prodId').value = p ? p.id : '';
    document.getElementById('prodName').value = p ? p.name : '';
    document.getElementById('prodCategory').value = p ? p.category : 'alat_pertanian';
    document.getElementById('prodSubcategory').value = p?.subcategory || 'traktor';
    document.getElementById('prodCondition').value = p?.condition || 'baru';
    document.getElementById('prodPrice').value = p ? p.price : '';
    document.getElementById('prodOriginalPrice').value = p?.original_price || '';
    document.getElementById('prodStock').value = p ? p.stock : '';
    document.getElementById('prodUnit').value = p ? p.unit : 'unit';
    document.getElementById('prodLocation').value = p?.location || '';
    document.getElementById('prodImageUrl').value = p?.image || '';
    document.getElementById('prodImageFile').value = '';
    document.getElementById('prodDesc').value = p?.description || '';
    document.getElementById('productModal').classList.add('open');
}

async function submitProduct(e) {
    e.preventDefault();
    const id = document.getElementById('prodId').value;
    const fd = new FormData();
    fd.append('name', document.getElementById('prodName').value);
    fd.append('category', document.getElementById('prodCategory').value);
    fd.append('subcategory', document.getElementById('prodSubcategory').value);
    fd.append('condition', document.getElementById('prodCondition').value);
    fd.append('price', document.getElementById('prodPrice').value);
    const origP = document.getElementById('prodOriginalPrice').value;
    if (origP) fd.append('original_price', origP);
    fd.append('stock', document.getElementById('prodStock').value);
    fd.append('unit', document.getElementById('prodUnit').value);
    fd.append('location', document.getElementById('prodLocation').value);
    fd.append('description', document.getElementById('prodDesc').value);
    const imgUrl = document.getElementById('prodImageUrl').value.trim();
    if (imgUrl) fd.append('image', imgUrl);
    const imgFile = document.getElementById('prodImageFile').files[0];
    if (imgFile) fd.append('image_file', imgFile);

    try {
        await api(id ? `/api/products/${id}` : '/api/products', { method: 'POST', body: fd });
        closeModal('productModal');
        loadProducts();
        showAlert(id ? 'Produk berhasil diperbarui.' : 'Produk berhasil ditambahkan.');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function deleteProduct(id) {
    if (!confirm('Yakin ingin menghapus produk ini?')) return;
    try {
        await api(`/api/products/${id}`, { method: 'DELETE' });
        loadProducts();
        showAlert('Produk berhasil dihapus.');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

// Cart & Checkout
async function loadCart() {
    if (!state.token) return;
    try {
        const res = await api('/api/cart');
        const oldIds = new Set((state.cart.data || []).map(i => i.id));
        state.cart = res;
        // Pertahankan pilihan checkbox; item baru otomatis tercentang
        const nextSelected = new Set();
        (res.data || []).forEach(i => {
            if (state.selectedCartIds.has(i.id) || !oldIds.has(i.id)) {
                nextSelected.add(i.id);
            }
        });
        state.selectedCartIds = nextSelected;
        document.getElementById('cartCount').textContent = res.total_items || 0;
        renderCartModal();
    } catch (_) {}
}

async function addToCart(productId) {
    try {
        await api('/api/cart', {
            method: 'POST',
            body: JSON.stringify({ product_id: productId, quantity: 1 }),
        });
        await loadCart();
        showAlert('Produk ditambahkan ke keranjang!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

function openCartModal() {
    loadCart();
    document.getElementById('cartModal').classList.add('open');
}

function toggleCartItem(id, checked) {
    if (checked) state.selectedCartIds.add(id);
    else state.selectedCartIds.delete(id);
    renderCartModal();
}

function toggleAllCartItems(checked) {
    state.selectedCartIds = checked
        ? new Set((state.cart.data || []).map(i => i.id))
        : new Set();
    renderCartModal();
}

function renderCartModal() {
    const list = document.getElementById('cartItemsList');
    const totalBar = document.getElementById('cartTotalBar');
    const items = state.cart.data || [];

    if (!items.length) {
        list.innerHTML = '<p style="color:var(--muted);">Keranjang Anda masih kosong.</p>';
        totalBar.innerHTML = '';
        document.getElementById('checkoutForm').style.display = 'none';
        return;
    }

    const allChecked = items.every(i => state.selectedCartIds.has(i.id));
    const selectedItems = items.filter(i => state.selectedCartIds.has(i.id));
    const selectedQty = selectedItems.reduce((sum, i) => sum + i.quantity, 0);
    const selectedTotal = selectedItems.reduce((sum, i) => sum + i.subtotal, 0);

    document.getElementById('checkoutForm').style.display = 'block';
    list.innerHTML = `
        <label class="check-inline" style="margin-bottom:8px; font-weight:600;">
            <input type="checkbox" ${allChecked ? 'checked' : ''} onchange="toggleAllCartItems(this.checked)">
            Pilih Semua (${items.length} produk)
        </label>
    ` + items.map(item => `
        <div class="cart-item-row">
            <input type="checkbox" style="width:auto; cursor:pointer;"
                ${state.selectedCartIds.has(item.id) ? 'checked' : ''}
                onchange="toggleCartItem(${item.id}, this.checked)">
            <img src="${escapeHtml(item.product?.image || defaultProdImg)}" alt="" style="cursor:pointer;" onclick="closeModal('cartModal'); openDetailModal(${item.product_id})" title="Lihat detail produk">
            <div style="flex:1;">
                <div style="font-weight:600; font-size:0.9rem; cursor:pointer; text-decoration:underline dotted rgba(255,255,255,0.45);" onclick="closeModal('cartModal'); openDetailModal(${item.product_id})" title="Lihat detail produk">${escapeHtml(item.product?.name || '-')}</div>
                <div style="font-size:0.8rem; color:var(--muted);">${rupiah(item.product?.price || 0)} × ${item.quantity} = <strong>${rupiah(item.subtotal)}</strong></div>
                ${item.is_stock_insufficient ? `<div style="font-size:0.74rem; color:#fca5a5;">⚠ Stok tersisa ${item.available_stock}</div>` : ''}
            </div>
            <button type="button" class="btn btn-sm" onclick="updateCartQty(${item.id}, ${item.quantity - 1})">-</button>
            <button type="button" class="btn btn-sm" onclick="updateCartQty(${item.id}, ${item.quantity + 1})">+</button>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeCartItem(${item.id})">✕</button>
        </div>
    `).join('');

    totalBar.innerHTML = `<span>Total Dipilih (${selectedQty} item)</span><span>${rupiah(selectedTotal)}</span>`;
}

async function updateCartQty(id, qty) {
    if (qty < 1) return removeCartItem(id);
    try {
        await api(`/api/cart/${id}`, { method: 'PUT', body: JSON.stringify({ quantity: qty }) });
        await loadCart();
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function removeCartItem(id) {
    try {
        await api(`/api/cart/${id}`, { method: 'DELETE' });
        await loadCart();
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

function goToPayment() {
    const selectedIds = Array.from(state.selectedCartIds);
    if (!selectedIds.length) {
        showAlert('Pilih minimal satu barang di keranjang untuk di-checkout.', 'error');
        return;
    }
    const items = (state.cart.data || []).filter(i => state.selectedCartIds.has(i.id));
    const total = items.reduce((s, i) => s + i.subtotal, 0);

    document.getElementById('paymentSummary').innerHTML =
        items.map(i => `<div>• <span style="cursor:pointer; text-decoration:underline dotted rgba(255,255,255,0.5);" onclick="closeModal('paymentModal'); openDetailModal(${i.product_id})">${escapeHtml(i.product?.name || '-')}</span> (${i.quantity}×) — <strong>${rupiah(i.subtotal)}</strong></div>`).join('') +
        `<div style="margin-top:6px; padding-top:6px; border-top:1px solid rgba(255,255,255,0.2); color:#fde68a; font-weight:800;">Total Tagihan: ${rupiah(total)}</div>`;

    document.getElementById('qrisAmount').textContent = `Total Scan: ${rupiah(total)}`;
    document.getElementById('payAddress').value = state.user?.address || '';
    document.getElementById('confirmAddressCheck').checked = false;

    closeModal('cartModal');
    togglePayView();
    document.getElementById('paymentModal').classList.add('open');
}

function togglePayView() {
    const method = document.querySelector('input[name="payMethod"]:checked')?.value || 'qris';
    document.getElementById('qrisPreview').style.display = method === 'qris' ? 'block' : 'none';
    document.getElementById('codPreview').style.display = method === 'cod' ? 'block' : 'none';
}

async function submitPayment(e) {
    e.preventDefault();
    const selectedIds = Array.from(state.selectedCartIds);
    if (!selectedIds.length) {
        showAlert('Pilih minimal satu barang di keranjang untuk di-checkout.', 'error');
        return;
    }
    const method = document.querySelector('input[name="payMethod"]:checked')?.value || 'qris';
    try {
        const res = await api('/api/cart/checkout', {
            method: 'POST',
            body: JSON.stringify({
                cart_item_ids: selectedIds,
                shipping_address: document.getElementById('payAddress').value,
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
        if (document.getElementById('ordersModal').classList.contains('open')) loadOrders();
        showAlert(`Pesanan berhasil dibuat via ${method.toUpperCase()}!`);
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

function toggleOrders() {
    document.getElementById('ordersModal').classList.add('open');
    loadOrders();
}

function setOrderFilter(btn, status) {
    state.orderStatusFilter = status;
    document.querySelectorAll('#orderFilterTabs .btn').forEach(b => b.classList.remove('btn-primary'));
    btn.classList.add('btn-primary');
    renderOrdersTable();
}

function buildOrderTracker(status) {
    if (status === 'cancelled') {
        return '<span class="badge btn-danger">Dibatalkan</span>';
    }
    const steps = [
        { k: 'pending', l: 'Belum Dibayar' },
        { k: 'paid', l: 'Diproses' },
        { k: 'shipped', l: 'Dikirim' },
        { k: 'completed', l: 'Sudah Tiba' },
    ];
    const idx = steps.findIndex(s => s.k === status);
    return '<div class="order-tracker">' + steps.map((s, i) => {
        const cls = i < idx ? 'done' : (i === idx ? 'current' : '');
        return `<span class="track-step ${cls}">${s.l}</span>`;
    }).join('') + '</div>';
}

async function loadOrders() {
    try {
        const res = await api('/api/orders');
        state.orders = res.data || [];
        renderOrdersTable();
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

function renderOrdersTable() {
    const rows = state.orderStatusFilter
        ? state.orders.filter(o => o.status === state.orderStatusFilter)
        : state.orders;

    document.getElementById('ordersBody').innerHTML = rows.length
        ? rows.map(o => {
            const isBuyer = state.user && state.user.id === o.buyer_id;
            const isSellerOrAdmin = state.user && (state.user.role === 'admin' || state.user.id === o.product?.user_id);
            const actions = [];
            if (isBuyer && o.status === 'pending' && o.payment?.reference_id) {
                actions.push(`<button class="btn btn-sm btn-accent" onclick="simulateQrisPay('${escapeHtml(o.payment.reference_id)}')">Bayar QRIS</button>`);
            }
            if (isBuyer && o.status === 'pending') {
                actions.push(`<button class="btn btn-sm btn-danger" onclick="cancelOrder(${o.id})">Batalkan</button>`);
            }
            if (isBuyer && o.status === 'shipped') {
                actions.push(`<button class="btn btn-sm btn-primary" onclick="completeOrder(${o.id})">Sudah Tiba</button>`);
            }
            if (isBuyer && o.status === 'completed') {
                if (o.review) {
                    actions.push(`<span class="badge badge-cond">⭐ ${o.review.rating}/5</span>`);
                } else {
                    actions.push(`<button class="btn btn-sm btn-accent" onclick="openReviewModal(${o.id}, '${escapeHtml(o.product_name || o.product?.name || 'Produk')}')">⭐ Beri Ulasan</button>`);
                }
            }
            if (isSellerOrAdmin && state.abilities.includes('orders:update')) {
                if (o.status === 'pending') actions.push(`<button class="btn btn-sm btn-primary" onclick="markPaid(${o.id})">Proses Pesanan</button>`);
                if (o.status === 'paid') actions.push(`<button class="btn btn-sm btn-accent" onclick="shipOrder(${o.id})">Kirim (+ Resi)</button>`);
            }
            const resiInfo = o.tracking_number ? `<div style="font-size:0.74rem;color:var(--muted);margin-top:3px;">📦 ${escapeHtml(o.courier || '')} • ${escapeHtml(o.tracking_number)}</div>` : '';
            const dateStr = o.created_at ? new Date(o.created_at).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) : '-';
            const prodImg = o.product?.image || defaultProdImg;
            const prodName = o.product_name || o.product?.name || '-';
            const clickAttr = o.product_id ? `onclick="closeModal('ordersModal'); openDetailModal(${o.product_id})"` : '';
            return `
            <tr>
                <td>#${o.id}</td>
                <td style="font-size:0.76rem;color:var(--muted);">${escapeHtml(dateStr)}</td>
                <td>
                    <div style="display:flex; align-items:center; gap:8px; cursor:${o.product_id ? 'pointer' : 'default'};" ${clickAttr} title="Lihat detail produk">
                        <img src="${escapeHtml(prodImg)}" alt="" style="width:36px; height:30px; border-radius:8px; object-fit:cover; flex-shrink:0;">
                        <div>
                            <div style="text-decoration:${o.product_id ? 'underline dotted rgba(255,255,255,0.45)' : 'none'};">${escapeHtml(prodName)}</div>
                            <small style="color:var(--muted);">${o.quantity} ${escapeHtml(o.product?.unit || '')} • ${escapeHtml((o.payment_method || 'qris').toUpperCase())}</small>
                        </div>
                    </div>
                </td>
                <td>${escapeHtml(o.buyer?.name || '-')}</td>
                <td><strong>${rupiah(o.total_price)}</strong></td>
                <td>${buildOrderTracker(o.status)}${resiInfo}</td>
                <td style="display:flex; gap:4px; flex-wrap:wrap;">${actions.length ? actions.join('') : '-'}</td>
            </tr>`;
        }).join('')
        : '<tr><td colspan="7">Belum ada riwayat transaksi pada tahap ini.</td></tr>';
}

function openReviewModal(orderId, prodName) {
    document.getElementById('revOrderId').value = orderId;
    document.getElementById('revProdName').textContent = prodName;
    document.getElementById('revComment').value = '';
    setRating(5);
    document.getElementById('reviewModal').classList.add('open');
}

function setRating(n) {
    document.getElementById('revRating').value = n;
    document.querySelectorAll('#starPicker .star-btn').forEach((btn, i) => {
        btn.classList.toggle('active', i < n);
    });
}

async function loadWishlist() {
    if (!state.token) return;
    try {
        const res = await api('/api/wishlist');
        state.wishlistItems = res.data || [];
        state.wishlistIds = new Set(res.product_ids || []);
        document.getElementById('wishCount').textContent = state.wishlistIds.size;
        renderProducts();
    } catch (_) {}
}

async function toggleWishlist(productId) {
    try {
        const res = await api('/api/wishlist/toggle', {
            method: 'POST',
            body: JSON.stringify({ product_id: productId }),
        });
        await loadWishlist();
        showAlert(res.message);
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

function openWishlistModal() {
    const list = document.getElementById('wishlistList');
    const items = state.wishlistItems || [];
    list.innerHTML = items.length
        ? items.map(w => `
            <div class="cart-item-row">
                <img src="${escapeHtml(w.product?.image || defaultProdImg)}" alt="" style="cursor:pointer;" onclick="closeModal('wishlistModal'); openDetailModal(${w.product_id})">
                <div style="flex:1; cursor:pointer;" onclick="closeModal('wishlistModal'); openDetailModal(${w.product_id})">
                    <div style="font-weight:600; font-size:0.9rem;">${escapeHtml(w.product?.name || '-')}</div>
                    <div style="font-size:0.8rem; color:#fde68a;">${rupiah(w.product?.price || 0)}</div>
                </div>
                <button class="btn btn-accent btn-sm" onclick="addToCart(${w.product_id})">+ Keranjang</button>
                <button class="btn btn-danger btn-sm" onclick="toggleWishlist(${w.product_id}).then(openWishlistModal)">✕</button>
            </div>`).join('')
        : '<p style="color:var(--muted);">Belum ada produk favorit.</p>';
    document.getElementById('wishlistModal').classList.add('open');
}

function filterBySeller(sellerId, sellerName) {
    if (!sellerId) return;
    state.sellerFilter = { id: sellerId, name: sellerName };
    document.getElementById('storeBanner').style.display = 'flex';
    document.getElementById('storeBannerText').textContent = `🏪 Etalase Toko: ${sellerName}`;
    loadProducts();
}

function clearSellerFilter() {
    state.sellerFilter = null;
    document.getElementById('storeBanner').style.display = 'none';
    loadProducts();
}

async function submitQuestion(e, productId) {
    e.preventDefault();
    const input = document.getElementById('qInput');
    if (!input || !input.value.trim()) return;
    try {
        await api(`/api/products/${productId}/questions`, {
            method: 'POST',
            body: JSON.stringify({ message: input.value.trim() }),
        });
        openDetailModal(productId);
        showAlert('Pesan diskusi terkirim!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function submitReview(e) {
    e.preventDefault();
    const orderId = document.getElementById('revOrderId').value;
    try {
        await api(`/api/orders/${orderId}/review`, {
            method: 'POST',
            body: JSON.stringify({
                rating: Number(document.getElementById('revRating').value),
                comment: document.getElementById('revComment').value,
            }),
        });
        closeModal('reviewModal');
        await loadOrders();
        await loadProducts();
        showAlert('Ulasan berhasil dikirim!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function simulateQrisPay(ref) {
    try {
        await api('/api/webhooks/payment', {
            method: 'POST',
            body: JSON.stringify({ reference_id: ref, idempotency_key: `sim_${ref}_${Date.now()}`, status: 'paid' }),
        });
        loadOrders();
        showAlert('Pembayaran QRIS terverifikasi via webhook!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function cancelOrder(id) {
    if (!confirm('Batalkan pesanan ini? Stok produk akan dikembalikan.')) return;
    try {
        await api(`/api/orders/${id}/cancel`, { method: 'POST' });
        loadOrders();
        loadProducts();
        showAlert('Pesanan dibatalkan & stok dikembalikan.');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function completeOrder(id) {
    try {
        await api(`/api/orders/${id}/complete`, { method: 'POST' });
        loadOrders();
        showAlert('Pesanan selesai diterima!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function shipOrder(id) {
    const courier = prompt('Nama Kurir (contoh: JNE / J&T / Kargo Tani):', 'JNE Cargo');
    if (!courier) return;
    const tracking = prompt('Nomor Resi Pengiriman:', 'TN-' + Math.floor(100000 + Math.random() * 900000));
    if (!tracking) return;
    try {
        await api(`/api/orders/${id}/status`, {
            method: 'PATCH',
            body: JSON.stringify({ status: 'shipped', courier, tracking_number: tracking }),
        });
        loadOrders();
        showAlert('Pesanan dikirim dengan resi ' + tracking);
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function openReportsModal() {
    document.getElementById('reportsModal').classList.add('open');
    await loadReportsData();
}

async function loadReportsData() {
    try {
        const [rep, wd] = await Promise.all([api('/api/seller/reports'), api('/api/withdrawals')]);
        const d = rep.data;
        document.getElementById('reportStats').innerHTML = `
            <div class="pay-option"><div><div style="font-size:0.75rem;color:var(--muted);">Omzet Bruto</div><strong>${rupiah(d.gross_amount)}</strong></div></div>
            <div class="pay-option"><div><div style="font-size:0.75rem;color:var(--muted);">Komisi Platform</div><strong>${rupiah(d.platform_fee)}</strong></div></div>
            <div class="pay-option"><div><div style="font-size:0.75rem;color:var(--muted);">Pendapatan Bersih</div><strong>${rupiah(d.net_seller_amount)}</strong></div></div>
            <div class="pay-option"><div><div style="font-size:0.75rem;color:var(--muted);">Saldo Tersedia</div><strong style="color:#4ade80;">${rupiah(d.available_balance)}</strong></div></div>
        `;
        const rows = wd.data || [];
        document.getElementById('wdList').innerHTML = rows.length
            ? '<strong>Riwayat Penarikan:</strong>' + rows.map(w => `
                <div style="display:flex; justify-content:space-between; padding:6px 0; border-bottom:1px solid rgba(255,255,255,0.12);">
                    <span>${escapeHtml(w.bank_name)} (${escapeHtml(w.account_number)}) — <strong>${rupiah(w.amount)}</strong></span>
                    <span class="badge badge-cond">${w.status}</span>
                </div>`).join('')
            : '<span style="color:var(--muted);">Belum ada riwayat penarikan dana.</span>';
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function submitWithdrawal(e) {
    e.preventDefault();
    try {
        await api('/api/withdrawals', {
            method: 'POST',
            body: JSON.stringify({
                amount: Number(document.getElementById('wdAmount').value),
                bank_name: document.getElementById('wdBank').value,
                account_number: document.getElementById('wdAccount').value,
            }),
        });
        await loadReportsData();
        showAlert('Pengajuan penarikan dana berhasil dikirim!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

async function downloadCsvReport() {
    try {
        const res = await fetch('/api/seller/reports/export', {
            headers: { 'Authorization': `Bearer ${state.token}` },
        });
        const blob = await res.blob();
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'laporan-penjualan-taniniaga.csv';
        a.click();
        URL.revokeObjectURL(url);
    } catch (err) {
        showAlert('Gagal mengunduh CSV.', 'error');
    }
}

async function markPaid(id) {
    try {
        await api(`/api/orders/${id}/status`, { method: 'PATCH', body: JSON.stringify({ status: 'paid' }) });
        loadOrders();
        showAlert('Status pesanan diperbarui menjadi paid.');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

window.addEventListener('resize', () => {
    const active = document.querySelector('.filter-tab.active');
    if (active) moveFilterSlider(active);
});

syncAuthUI();
populateSubcategories();
moveFilterSlider(document.querySelector('.filter-tab.active'));
loadProducts();

// 3D Parallax Wallpaper mengikuti gerakan kursor
(() => {
    const bg = document.getElementById('bg3d');
    if (!bg) return;
    let targetX = 0, targetY = 0, currentX = 0, currentY = 0;

    window.addEventListener('mousemove', e => {
        targetX = (e.clientX / window.innerWidth - 0.5) * 2;
        targetY = (e.clientY / window.innerHeight - 0.5) * 2;
    });

    document.addEventListener('mouseleave', () => { targetX = 0; targetY = 0; });

    function animateBg() {
        currentX += (targetX - currentX) * 0.08;
        currentY += (targetY - currentY) * 0.08;
        const tx = (-currentX * 22).toFixed(2);
        const ty = (-currentY * 16).toFixed(2);
        const rx = (currentY * 3.5).toFixed(2);
        const ry = (-currentX * 4.5).toFixed(2);
        bg.style.transform = `perspective(1100px) translate3d(${tx}px, ${ty}px, 0) rotateX(${rx}deg) rotateY(${ry}deg) scale(1.06)`;
        requestAnimationFrame(animateBg);
    }
    requestAnimationFrame(animateBg);
})();

// Real-Time Fast Sync (BroadcastChannel <5ms + Non-Blocking Live Poll 800ms)
(() => {
    let lastVersion = '0';
    const bc = typeof BroadcastChannel !== 'undefined' ? new BroadcastChannel('taniniaga_realtime') : null;

    function applyRealtimeEvent(payload) {
        if (!payload || !payload.version || payload.version === lastVersion) return;
        lastVersion = payload.version;
        loadProducts();
        if (state.token) {
            loadCart();
            if (document.getElementById('ordersModal').classList.contains('open')) loadOrders();
        }
        if (payload.message) showAlert(`⚡ Real-time: ${payload.message}`);
    }

    if (bc) {
        bc.onmessage = e => applyRealtimeEvent(e.data);
    }

    async function checkRealtime() {
        try {
            const res = await fetch('/api/realtime/status', { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const json = await res.json();
                const rt = json.realtime;
                if (rt && rt.version && rt.version !== '0') {
                    if (lastVersion === '0') {
                        lastVersion = rt.version;
                    } else if (rt.version !== lastVersion) {
                        applyRealtimeEvent(rt);
                        if (bc) bc.postMessage(rt);
                    }
                }
            }
        } catch (_) {}
        setTimeout(checkRealtime, 800);
    }

    checkRealtime();
})();
</script>
</body>
</html>
