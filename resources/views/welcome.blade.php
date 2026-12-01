<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaniNiaga — Jual Beli Alat & Hasil Pertanian</title>
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.16);
            --glass-bg-hover: rgba(255, 255, 255, 0.24);
            --glass-border: rgba(255, 255, 255, 0.38);
            --glass-highlight: rgba(255, 255, 255, 0.55);
            --text: #ffffff;
            --muted: rgba(255, 255, 255, 0.82);
            --primary: #4ade80;
            --accent: #fbbf24;
            --danger: #f87171;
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
            from {
                opacity: 0;
                transform: translateY(48px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .liquid-shell {
            position: relative;
            max-width: 1180px;
            margin: 0 auto;
            padding: 24px 28px 32px;
            border-radius: 44px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.14), rgba(255, 255, 255, 0.05));
            backdrop-filter: url(#liquid-refract) blur(2px) saturate(145%);
            -webkit-backdrop-filter: blur(2px) saturate(145%);
            border: 1px solid rgba(255, 255, 255, 0.35);
            box-shadow:
                0 24px 60px rgba(0, 0, 0, 0.38),
                -2px 0 14px rgba(0, 225, 255, 0.14),
                2px 0 14px rgba(255, 90, 190, 0.14),
                inset 0 1px 2px rgba(255, 255, 255, 0.55),
                inset 0 -1px 2px rgba(255, 255, 255, 0.14);
            overflow: hidden;
            animation: shellSlideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: height 0.45s cubic-bezier(0.22, 1, 0.36, 1);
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
            margin-bottom: 20px;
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

        /* Liquid Glass Buttons & Pills */
        .btn {
            border: 1px solid var(--glass-border);
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            color: #fff;
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            font-size: 0.86rem;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 4px 12px rgba(0, 0, 0, 0.14);
            transition: transform 0.15s ease, background 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: translateY(-1px);
        }
        .btn:active { transform: scale(0.96); }
        .btn-primary {
            background: rgba(34, 197, 94, 0.38);
            border-color: rgba(134, 239, 172, 0.65);
        }
        .btn-primary:hover { background: rgba(34, 197, 94, 0.55); }
        .btn-accent {
            background: rgba(245, 158, 11, 0.45);
            border-color: rgba(253, 224, 71, 0.65);
        }
        .btn-accent:hover { background: rgba(245, 158, 11, 0.62); }
        .btn-danger {
            background: rgba(239, 68, 68, 0.38);
            border-color: rgba(252, 165, 165, 0.6);
        }
        .btn-danger:hover { background: rgba(239, 68, 68, 0.55); }
        .btn-sm { padding: 5px 12px; font-size: 0.78rem; }

        .pill {
            font-size: 0.78rem;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.32);
            color: #fff;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        /* Toolbar & Sliding Segmented Liquid Glass Filter */
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 22px;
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
        .filter-tab.active {
            color: #ffffff;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.45);
        }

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
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.75);
        }

        /* Product Cards — Black Liquid Glass + Efek Patah (Refraksi) & Clickable */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(295px, 1fr));
            gap: 18px;
        }
        @keyframes cardSlideIn {
            from {
                opacity: 0;
                transform: translateY(14px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .card {
            position: relative;
            background: linear-gradient(145deg, rgba(12, 16, 14, 0.48), rgba(6, 9, 8, 0.32));
            backdrop-filter: url(#liquid-refract) blur(2px) saturate(155%) contrast(105%);
            -webkit-backdrop-filter: blur(2px) saturate(155%) contrast(105%);
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 30px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            cursor: pointer;
            box-shadow:
                0 14px 34px rgba(0, 0, 0, 0.38),
                -2px 0 10px rgba(0, 225, 255, 0.13),
                2px 0 10px rgba(255, 95, 185, 0.13),
                inset 0 1px 1px rgba(255, 255, 255, 0.42),
                inset 0 -1px 2px rgba(255, 255, 255, 0.08),
                inset 0 0 18px rgba(255, 255, 255, 0.06);
            animation: cardSlideIn 0.36s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), background 0.2s ease, box-shadow 0.2s ease;
        }
        .card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: linear-gradient(125deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0) 35%, rgba(255, 255, 255, 0.05) 100%);
        }
        .card:hover {
            transform: translateY(-4px);
            background: linear-gradient(145deg, rgba(16, 22, 18, 0.62), rgba(8, 12, 10, 0.44));
            box-shadow:
                0 20px 42px rgba(0, 0, 0, 0.45),
                inset 0 1px 2px rgba(255, 255, 255, 0.58),
                inset 0 0 22px rgba(255, 255, 255, 0.09);
        }
        .card:active {
            transform: scale(0.975);
        }
        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            backdrop-filter: blur(1.5px);
        }
        .badge-alat { background: rgba(14, 165, 233, 0.38); border: 1px solid rgba(125, 211, 252, 0.6); color: #fff; }
        .badge-hasil { background: rgba(34, 197, 94, 0.38); border: 1px solid rgba(134, 239, 172, 0.6); color: #fff; }
        .badge-cond { background: rgba(255, 255, 255, 0.2); border: 1px solid rgba(255, 255, 255, 0.35); color: #fff; }
        .card h3 {
            font-size: 1.06rem;
            line-height: 1.3;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
        }
        .desc {
            font-size: 0.85rem;
            color: var(--muted);
            flex: 1;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
        }
        .price {
            font-size: 1.18rem;
            font-weight: 800;
            color: #fde68a;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.4);
        }
        .meta {
            font-size: 0.8rem;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }
        .card-actions { display: flex; gap: 8px; margin-top: 4px; flex-wrap: wrap; }

        .alert {
            padding: 11px 16px;
            border-radius: 20px;
            margin-bottom: 16px;
            font-size: 0.88rem;
            display: none;
            backdrop-filter: blur(8px);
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
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 50;
        }
        .modal-backdrop.open { display: flex; }
        .modal {
            background: linear-gradient(145deg, rgba(24, 44, 28, 0.82), rgba(14, 28, 18, 0.78));
            backdrop-filter: blur(14px) saturate(150%);
            -webkit-backdrop-filter: blur(14px) saturate(150%);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            max-width: 490px;
            width: 100%;
            padding: 22px;
            max-height: 90vh;
            overflow-y: auto;
            color: #fff;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.35);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }
        .form-group { margin-bottom: 12px; }
        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 4px;
            color: var(--muted);
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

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
<!-- SVG Filter untuk efek refraksi / patah cahaya pada Liquid Glass -->
<svg width="0" height="0" style="position:absolute; pointer-events:none;" aria-hidden="true">
    <defs>
        <filter id="liquid-refract" x="-10%" y="-10%" width="120%" height="120%">
            <feTurbulence type="fractalNoise" baseFrequency="0.012 0.016" numOctaves="2" seed="7" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="16" xChannelSelector="R" yChannelSelector="G"/>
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
            <span id="authStatus" class="pill">Mode Tamu (Read-Only)</span>
            <button id="btnAddProduct" class="btn btn-primary" style="display:none" onclick="openProductModal()">+ Jual Produk</button>
            <button id="btnOrders" class="btn" style="display:none" onclick="toggleOrders()">Pesanan Saya</button>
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

    <div id="productGrid" class="grid"></div>

    <section id="ordersPanel" class="orders-panel">
        <div class="card-top">
            <h3>Daftar Pesanan</h3>
            <button class="btn btn-sm" onclick="loadOrders()">Refresh</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Pembeli</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="ordersBody"></tbody>
        </table>
    </section>
</div>

<!-- Detail Modal (ketika kartu produk dipencet) -->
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
            <button type="submit" class="btn btn-primary" style="width:100%;">Kirim</button>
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
                    <label>Kondisi</label>
                    <select id="prodCondition">
                        <option value="baru">Baru</option>
                        <option value="bekas">Bekas</option>
                        <option value="segar">Segar</option>
                        <option value="olahan">Olahan</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" id="prodPrice" required min="100">
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" id="prodStock" required min="0">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" id="prodUnit" required placeholder="unit / kg / karung">
                </div>
                <div class="form-group">
                    <label>Lokasi</label>
                    <input type="text" id="prodLocation" placeholder="Kota / Kabupaten">
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea id="prodDesc" rows="3" placeholder="Spesifikasi alat atau kualitas hasil panen..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Produk</button>
        </form>
    </div>
</div>

<!-- Order Modal -->
<div id="orderModal" class="modal-backdrop" onclick="if(event.target===this) closeModal('orderModal')">
    <div class="modal">
        <div class="modal-header">
            <h3>Buat Pesanan</h3>
            <button class="btn btn-sm" onclick="closeModal('orderModal')">✕</button>
        </div>
        <form onsubmit="submitOrder(event)">
            <input type="hidden" id="orderProdId">
            <p id="orderProdInfo" style="margin-bottom:12px; font-weight:600;"></p>
            <div class="form-group">
                <label>Jumlah Beli</label>
                <input type="number" id="orderQty" required min="1" value="1">
            </div>
            <div class="form-group">
                <label>Alamat Pengiriman</label>
                <textarea id="orderAddress" required rows="2" placeholder="Jl. Raya Pertanian No. 12, Subang"></textarea>
            </div>
            <button type="submit" class="btn btn-accent" style="width:100%;">Konfirmasi Pesanan</button>
        </form>
    </div>
</div>

<script>
const state = {
    token: localStorage.getItem('tn_token') || null,
    user: JSON.parse(localStorage.getItem('tn_user') || 'null'),
    abilities: JSON.parse(localStorage.getItem('tn_abilities') || '[]'),
    category: '',
    authMode: 'login',
    products: [],
};

const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');

function playShellEntrance() {
    const shell = document.getElementById('liquidShell');
    if (!shell) return;
    shell.style.animation = 'none';
    shell.offsetHeight; // force reflow
    shell.style.animation = 'shellSlideUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both';
}

function moveFilterSlider(activeBtn) {
    const slider = document.getElementById('filterSlider');
    if (!activeBtn || !slider) return;
    slider.style.width = `${activeBtn.offsetWidth}px`;
    slider.style.transform = `translateX(${activeBtn.offsetLeft - 5}px)`;
}

function showAlert(msg, type = 'success') {
    const box = document.getElementById('alertBox');
    box.className = `alert alert-${type} show`;
    box.textContent = msg;
    setTimeout(() => box.classList.remove('show'), 5000);
}

async function api(path, options = {}) {
    const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json', ...(options.headers || {}) };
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
    document.getElementById('authStatus').textContent = loggedIn
        ? `${state.user.name} (${state.user.role})`
        : 'Mode Tamu (Read-Only)';
    document.getElementById('btnLogin').style.display = loggedIn ? 'none' : 'inline-block';
    document.getElementById('btnLogout').style.display = loggedIn ? 'inline-block' : 'none';
    document.getElementById('btnAddProduct').style.display =
        loggedIn && state.abilities.includes('products:create') ? 'inline-block' : 'none';
    document.getElementById('btnOrders').style.display =
        loggedIn && state.abilities.includes('orders:read') ? 'inline-block' : 'none';
}

async function loadProducts() {
    const params = new URLSearchParams();
    if (state.category) params.set('category', state.category);
    const search = document.getElementById('searchInput').value.trim();
    if (search) params.set('search', search);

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
        grid.innerHTML = '<div class="card"><p class="desc">Belum ada produk pada kategori ini.</p></div>';
    } else {
        grid.innerHTML = state.products.map((p, idx) => {
        const isAlat = p.category === 'alat_pertanian';
        const canManage = state.user && (state.user.role === 'admin' || state.user.id === p.user_id);
        const canEdit = canManage && state.abilities.includes('products:update');
        const canDelete = canManage && state.abilities.includes('products:delete');
        const canBuy = state.token && state.abilities.includes('orders:create') && p.stock > 0;

        return `
        <article class="card" style="animation-delay:${Math.min(idx * 35, 210)}ms" onclick="openDetailModal(${p.id})">
            <div class="card-top">
                <span class="badge ${isAlat ? 'badge-alat' : 'badge-hasil'}">${isAlat ? 'Alat Pertanian' : 'Hasil Pertanian'}</span>
                ${p.condition ? `<span class="badge badge-cond">${p.condition}</span>` : ''}
            </div>
            <h3>${escapeHtml(p.name)}</h3>
            <p class="desc">${escapeHtml(p.description || '-')}</p>
            <div class="price">${rupiah(p.price)} <small style="font-weight:400;color:var(--muted);">/ ${escapeHtml(p.unit)}</small></div>
            <div class="meta">
                <span>Stok: <strong>${p.stock}</strong> ${escapeHtml(p.unit)}</span>
                <span>📍 ${escapeHtml(p.location || 'Indonesia')}</span>
            </div>
            <div class="meta">
                <span>Penjual: ${escapeHtml(p.seller?.name || '-')}</span>
            </div>
            <div class="card-actions" onclick="event.stopPropagation()">
                ${canBuy ? `<button class="btn btn-accent btn-sm" onclick="openOrderModal(${p.id})">Beli</button>` : ''}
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
            shell.offsetHeight; // force reflow
            shell.style.height = `${nextHeight}px`;
            clearTimeout(shell._heightTimer);
            shell._heightTimer = setTimeout(() => {
                shell.style.height = 'auto';
            }, 470);
        }
    }
}

function openDetailModal(id) {
    const p = state.products.find(x => x.id === id);
    if (!p) return;
    const isAlat = p.category === 'alat_pertanian';
    const canManage = state.user && (state.user.role === 'admin' || state.user.id === p.user_id);
    const canEdit = canManage && state.abilities.includes('products:update');
    const canDelete = canManage && state.abilities.includes('products:delete');
    const canBuy = state.token && state.abilities.includes('orders:create') && p.stock > 0;

    document.getElementById('detailTitle').textContent = p.name;
    document.getElementById('detailBody').innerHTML = `
        <div class="card-top">
            <span class="badge ${isAlat ? 'badge-alat' : 'badge-hasil'}">${isAlat ? 'Alat Pertanian' : 'Hasil Pertanian'}</span>
            ${p.condition ? `<span class="badge badge-cond">${p.condition}</span>` : ''}
        </div>
        <p style="color:var(--muted);">${escapeHtml(p.description || 'Tidak ada deskripsi tambahan.')}</p>
        <div class="price">${rupiah(p.price)} <small style="font-weight:400;color:var(--muted);">/ ${escapeHtml(p.unit)}</small></div>
        <div class="meta"><span>Stok tersedia: <strong>${p.stock} ${escapeHtml(p.unit)}</strong></span><span>📍 ${escapeHtml(p.location || 'Indonesia')}</span></div>
        <div class="meta"><span>Penjual: ${escapeHtml(p.seller?.name || '-')}</span><span>${escapeHtml(p.date || '')}</span></div>
        <div class="card-actions" style="margin-top:8px;">
            ${canBuy ? `<button class="btn btn-accent" onclick="closeModal('detailModal'); openOrderModal(${p.id})">Beli Sekarang</button>` : ''}
            ${canEdit ? `<button class="btn" onclick="closeModal('detailModal'); openProductModal(${p.id})">Edit</button>` : ''}
            ${canDelete ? `<button class="btn btn-danger" onclick="closeModal('detailModal'); deleteProduct(${p.id})">Hapus</button>` : ''}
            ${!state.token ? `<button class="btn btn-primary" onclick="closeModal('detailModal'); openAuthModal()">Masuk untuk Membeli</button>` : ''}
        </div>
    `;
    document.getElementById('detailModal').classList.add('open');
}

function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
}

function setCategory(btn, cat) {
    state.category = cat;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    moveFilterSlider(btn);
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
    localStorage.removeItem('tn_token');
    localStorage.removeItem('tn_user');
    localStorage.removeItem('tn_abilities');
    document.getElementById('ordersPanel').classList.remove('show');
    syncAuthUI();
    loadProducts();
    showAlert('Berhasil keluar.');
}

function openProductModal(id = null) {
    const p = id ? state.products.find(x => x.id === id) : null;
    document.getElementById('productModalTitle').textContent = p ? 'Edit Produk' : 'Tambah Produk';
    document.getElementById('prodId').value = p ? p.id : '';
    document.getElementById('prodName').value = p ? p.name : '';
    document.getElementById('prodCategory').value = p ? p.category : 'alat_pertanian';
    document.getElementById('prodCondition').value = p?.condition || 'baru';
    document.getElementById('prodPrice').value = p ? p.price : '';
    document.getElementById('prodStock').value = p ? p.stock : '';
    document.getElementById('prodUnit').value = p ? p.unit : 'unit';
    document.getElementById('prodLocation').value = p?.location || '';
    document.getElementById('prodDesc').value = p?.description || '';
    document.getElementById('productModal').classList.add('open');
}

async function submitProduct(e) {
    e.preventDefault();
    const id = document.getElementById('prodId').value;
    const payload = {
        name: document.getElementById('prodName').value,
        category: document.getElementById('prodCategory').value,
        condition: document.getElementById('prodCondition').value,
        price: Number(document.getElementById('prodPrice').value),
        stock: Number(document.getElementById('prodStock').value),
        unit: document.getElementById('prodUnit').value,
        location: document.getElementById('prodLocation').value,
        description: document.getElementById('prodDesc').value,
    };
    try {
        await api(id ? `/api/products/${id}` : '/api/products', {
            method: id ? 'PUT' : 'POST',
            body: JSON.stringify(payload),
        });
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

function openOrderModal(id) {
    const p = state.products.find(x => x.id === id);
    if (!p) return;
    document.getElementById('orderProdId').value = p.id;
    document.getElementById('orderProdInfo').textContent = `${p.name} — ${rupiah(p.price)} / ${p.unit} (Stok: ${p.stock})`;
    document.getElementById('orderQty').max = p.stock;
    document.getElementById('orderQty').value = 1;
    document.getElementById('orderModal').classList.add('open');
}

async function submitOrder(e) {
    e.preventDefault();
    try {
        await api('/api/orders', {
            method: 'POST',
            body: JSON.stringify({
                product_id: Number(document.getElementById('orderProdId').value),
                quantity: Number(document.getElementById('orderQty').value),
                shipping_address: document.getElementById('orderAddress').value,
            }),
        });
        closeModal('orderModal');
        loadProducts();
        if (document.getElementById('ordersPanel').classList.contains('show')) loadOrders();
        showAlert('Pesanan berhasil dibuat!');
    } catch (err) {
        showAlert(err.message, 'error');
    }
}

function toggleOrders() {
    const panel = document.getElementById('ordersPanel');
    panel.classList.toggle('show');
    if (panel.classList.contains('show')) loadOrders();
}

async function loadOrders() {
    try {
        const res = await api('/api/orders');
        const rows = res.data || [];
        document.getElementById('ordersBody').innerHTML = rows.length
            ? rows.map(o => `
                <tr>
                    <td>#${o.id}</td>
                    <td>${escapeHtml(o.product?.name || '-')}</td>
                    <td>${escapeHtml(o.buyer?.name || '-')}</td>
                    <td>${o.quantity} ${escapeHtml(o.product?.unit || '')}</td>
                    <td>${rupiah(o.total_price)}</td>
                    <td><span class="badge badge-cond">${o.status}</span></td>
                    <td>
                        ${state.abilities.includes('orders:update') && o.status === 'pending'
                            ? `<button class="btn btn-sm btn-primary" onclick="markPaid(${o.id})">Tandai Dibayar</button>`
                            : '-'}
                    </td>
                </tr>`).join('')
            : '<tr><td colspan="7">Belum ada pesanan.</td></tr>';
    } catch (err) {
        showAlert(err.message, 'error');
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

    document.addEventListener('mouseleave', () => {
        targetX = 0;
        targetY = 0;
    });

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
</script>
</body>
</html>
