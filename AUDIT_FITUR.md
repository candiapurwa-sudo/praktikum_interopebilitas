# Audit Fitur & Roadmap Pengembangan — TaniNiaga (Berdasarkan Materi Pertemuan 1–14)

Dokumen ini menganalisis kesesuaian materi praktikum **Pertemuan 1 s.d. 14** (dari folder `materi praktikum detail nya`) terhadap project **TaniNiaga — Marketplace Jual Beli Alat Pertanian & Hasil Pertanian**, serta merinci daftar fitur yang perlu Anda buat selanjutnya.

---

## 1. Pemetaan Materi Pertemuan 1–14 ke Project TaniNiaga

| Pertemuan | Topik Materi Asli | Kesesuaian untuk TaniNiaga | Status Saat Ini | Rekomendasi Aksi |
| :---: | :--- | :--- | :---: | :--- |
| **1** | Persiapan Tool & Lingkungan | Sangat Cocok (Laravel 13, PHP 8.4, Pest) | ✅ Selesai | Pertahankan |
| **2** | Fondasi Modular, Autentikasi & Layout | Sangat Cocok (Sanctum + Liquid Glass UI) | ✅ Selesai | Pertahankan |
| **3** | Basis Data, Migrasi, Model & Seeder | Sangat Cocok (`users`, `products`, `orders`, `cart_items`) | ✅ Selesai | Tambah kolom snapshot & ledger |
| **4** | Isolasi Multi-Tenant, Scope & Policy | Cocok (Isolasi Lapak Petani/Distributor) | 🟡 Parsial | Gunakan `Policy` & `Global/Local Scope` per penjual |
| **5** | Administrasi Tenant, Role & Skema Komisi | Cocok (Manajemen Penjual + Komisi Platform) | 🟡 Parsial | Tambah tabel/kolom komisi & verifikasi penjual |
| **6** | Meja QR Token & Sesi Pelanggan Anonim | Kurang Cocok (khusus kantin fisik) | ⚪ Opsional | Adaptasi menjadi **QR Code Lapak Petani** (opsional) |
| **7** | Katalog Menu, Modifier, Stok & Public Catalog | Sangat Cocok (Public `/api/catalog` + Filter Detail) | ✅ Selesai | Tambah toggle `is_active` / penanda stok habis otomatis |
| **8** | Keranjang di Redis & Revalidasi Harga/Stok | Sangat Cocok (Checkbox Keranjang + Revalidasi) | 🟡 Parsial | Tambah revalidasi perubahan harga/stok saat buka keranjang |
| **9** | Checkout Atomik, Order Induk, Snapshot & Pre-Order | Sangat Cocok (`DB::transaction` + `lockForUpdate`) | 🟡 Parsial | Tambah **Snapshot Harga/Nama**, **Auto-Restock**, & **Pre-Order Panen** |
| **10** | Payment Gateway Contract & QRIS Dinamis Sandbox | Sangat Cocok (QRIS & COD sudah ada di UI) | 🟡 Parsial | Buat `PaymentGatewayInterface` + QRIS Dinamis Sandbox & `expires_at` |
| **11** | Webhook Idempoten, Settlement, Split & Ledger | Sangat Cocok untuk transaksi nyata | ❌ Belum Ada | Buat Webhook Sandbox + Saldo/Ledger Penjual vs Komisi |
| **12** | KDS Realtime, Status Pesanan & Notifikasi | Sangat Cocok (`🟢 Live Real-Time` sudah jalan) | 🟡 Parsial | Tambah no. resi pengiriman (`tracking_number`) & tombol terima pesanan |
| **13** | Laporan, Rekonsiliasi, Ekspor & Withdrawal | Sangat Cocok untuk Petani & Admin | ❌ Belum Ada | Tambah laporan omzet, ekspor CSV, & penarikan dana (*withdrawal*) |
| **14** | Hardening, E2E Testing, Deployment & Demo | Sangat Cocok (39 Pest tests sudah lulus) | 🟡 Parsial | Tambah Rate Limiting, Pagination, & E2E Flow Test |

---

## 2. Daftar Fitur yang Harus Dibuat (Prioritas Audit)

### Prioritas Tinggi (P0 — Fondasi Integritas Transaksi)

1. **Snapshot Produk pada Tabel `orders` (Pertemuan 9)**
   - **Masalah saat ini:** Tabel `orders` hanya menyimpan `product_id` dan `total_price`. Jika penjual mengubah harga atau menghapus produk, detail histori pesanan ikut berubah.
   - **Yang harus dibuat:**
     - Migrasi tambah kolom `product_name` dan `unit_price` pada tabel `orders`.
     - Isi otomatis saat `CartController@checkout` dan `OrderController@store`.

2. **Pembatalan Pesanan & Auto-Restock + Cegah Beli Produk Sendiri (Pertemuan 8 & 9)**
   - **Masalah saat ini:** Mengubah status ke `cancelled` belum mengembalikan stok produk, dan penjual masih bisa membeli produknya sendiri.
   - **Yang harus dibuat:**
     - Validasi di `CartController@store` & `OrderController@store`: tolak (`422`) jika `$product->user_id === $user->id`.
     - Saat status pesanan berubah menjadi `cancelled`, jalankan `DB::transaction` untuk `increment('stock', $order->quantity)`.
     - Endpoint `POST /api/orders/{id}/cancel` (khusus pembeli saat status `pending`) dan `POST /api/orders/{id}/complete` (konfirmasi barang diterima saat status `shipped`).

3. **Revalidasi Harga & Stok Keranjang (Pertemuan 8)**
   - **Yang harus dibuat:**
     - Pada `CartController@index`, deteksi jika ada item keranjang yang stoknya berkurang di bawah `quantity` atau produknya habis (`stock === 0`), lalu kirim flag peringatan (`is_stock_insufficient`) ke UI agar pembeli bisa menyesuaikan sebelum checkout.

---

### Prioritas Sedang (P1 — Pembayaran, Pengiriman & Isolasi Penjual)

4. **QRIS Dinamis Sandbox, Expiry & Webhook Idempoten (Pertemuan 10 & 11)**
   - **Yang harus dibuat:**
     - Tabel `payments` (`order_id`, `reference_id`, `method`, `amount`, `status`, `qris_payload`, `expires_at`, `paid_at`).
     - `PaymentGatewayInterface` + implementasi `SandboxQrisGateway`.
     - Endpoint `POST /api/webhooks/payment` dengan pengecekan **idempotency key** agar webhook ganda tidak memproses pembayaran dua kali, lalu otomatis mengubah status order `pending` → `paid`.

5. **Skema Komisi & Ledger Saldo Penjual (Pertemuan 5 & 11)**
   - **Yang harus dibuat:**
     - Aturan komisi platform (misalnya 3% untuk alat pertanian / 2% untuk hasil pertanian).
     - Tabel `ledger_entries` (mencatat `gross_amount`, `platform_fee`, `net_seller_amount`) saat pesanan berstatus `paid` / `completed`.

6. **Nomor Resi Pengiriman (`tracking_number`) & Pre-Order Panen (Pertemuan 9 & 12)**
   - **Yang harus dibuat:**
     - Kolom `tracking_number` dan `courier` pada `orders` saat penjual mengubah status menjadi `shipped`.
     - Opsional untuk tema pertanian: field `harvest_estimate_date` (estimasi tanggal panen) untuk produk **Pre-Order Hasil Pertanian**.

---

### Prioritas Lanjutan (P2 — Pelaporan & Hardening Produksi)

7. **Dashboard Penjualan, Ekspor CSV & Withdrawal Petani (Pertemuan 13)**
   - **Yang harus dibuat:**
     - `GET /api/seller/reports` (total omzet, jumlah pesanan sukses, produk terlaris).
     - `GET /api/seller/reports/export` (ekspor transaksi ke format `.csv`).
     - Tabel `withdrawals` + endpoint pengajuan pencairan dana oleh `petani` dan persetujuan oleh `admin`.

8. **Pagination & Rate Limiting / Hardening (Pertemuan 14)**
   - **Yang harus dibuat:**
     - Ubah `ProductController@browse` dan `OrderController@index` menggunakan `paginate(12)` agar ringan saat data membesar.
     - Tambahkan `throttle:api` / rate limit khusus pada `/api/login`, `/api/register`, dan `/api/cart/checkout`.

---

## 3. Checklist Pengerjaan Bertahap

- [ ] **Tahap 1 (Integritas Order):** Snapshot `product_name` & `unit_price`, larangan beli produk sendiri, auto-restock saat `cancelled`, tombol *Batalkan* & *Pesanan Diterima*.
- [ ] **Tahap 2 (Revalidasi & Resi):** Revalidasi stok di keranjang + input `courier` & `tracking_number` saat `shipped`.
- [ ] **Tahap 3 (Payment & Ledger):** Tabel `payments`, QRIS Dinamis Sandbox, Webhook Idempoten, dan `ledger_entries` (split komisi).
- [ ] **Tahap 4 (Laporan & Hardening):** Laporan penjualan petani, ekspor CSV, pengajuan *withdrawal*, pagination API, dan rate limiting.
