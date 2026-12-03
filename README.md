# TaniNiaga — B2B & B2C Agricultural Marketplace & REST API

**TaniNiaga** adalah platform e-commerce agrikultur skala B2B & B2C berbasis **Laravel 13** + **Sanctum RBAC** dengan antarmuka **Crystal Liquid Glass**, katalog multi-sektor hingga **2.016 produk** (Pertanian, Perkebunan, Buah-Buahan Segar, serta Benih Sayur & Bibit Buah), **Real-Time Harvest Shelf-Life Tracker**, **Escrow Ledger**, dan **Adaptive Logistics**.

---

## Tangkapan Layar Antarmuka

### Storefront, Promo Ticker, Hero Carousel & Filter Bar
![Storefront TaniNiaga](docs/screenshots/taniniaga-storefront.jpg)

### Burger Menu Akun & Workspace
![Burger Menu TaniNiaga](docs/screenshots/taniniaga-menu.jpg)

### Katalog Multi-Sektor & Kartu Produk 4:3
![Katalog TaniNiaga](docs/screenshots/taniniaga-catalog.jpg)

---

## Fitur Utama

1. **Multi-Role RBAC (Laravel Sanctum):**
   - **Pembeli (`pembeli`):** Jelajah 2.000+ katalog, filter lanjutan, nego harga RFQ via Live Chat, Smart Cart per toko, checkout Escrow + QRIS, lacak pesanan, ulasan, dan ajukan komplain/dispute.
   - **Penjual / Petani (`petani`):** Seller Center dengan **Real-Time Harvest Shelf-Life & Expiration Tracker** (countdown 1 detik untuk Zona Aman, Waspada, Kritis `< 72 jam`, serta aksi 1-klik *Flash Sale -25%*), kelola produk & harga grosir bertingkat, grafik pendapatan, ekspor CSV, dan penarikan saldo.
   - **Super Admin (`admin`):** Verifikasi KYC penjual, moderasi produk, resolusi sengketa (*Dispute Escrow Center*), persetujuan pencairan dana, dan **Escrow Ledger**.
2. **Katalog 2.000+ Produk & Paginasi 60fps:**
   - 16 produk DB SQLite + 2.000 produk prosedural across 4 generator (`catalogSeeder.js`, `plantationSeeder.js`, `fruitCatalogSeeder.js`, `seedAndSaplingSeeder.js`) dengan `resolveProductImage()`, paginasi `24 / 48 / 96` item per halaman, dan pencarian debounce `200ms`.
3. **RESTful API & Pengujian Otomatis:**
   - Endpoint terproteksi di `routes/api.php` (`/api/catalog`, `/api/products`, `/api/cart`, `/api/orders`, `/api/chats`, `/api/seller/reports`, `/api/admin/dashboard`, `/api/webhooks/payment`).
   - Terverifikasi dengan **59 Pest tests (227 assertions)**.

---

## Panduan Instalasi

```bash
git clone https://github.com/candiapurwa-sudo/praktikum_interopebilitas.git
cd praktikum_interopebilitas
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

### Akun Demo (Password: `password123`)
| Peran | Email |
| :--- | :--- |
| **Pembeli** | `pembeli@tani.id` |
| **Petani / Penjual** | `petani@tani.id` |
| **Super Admin** | `admin@tani.id` |

Dokumentasi lengkap praktikum tersedia di [laporanpraktikum.md](laporanpraktikum.md).
