# Laporan Praktikum Interoperabilitas — TaniNiaga API & Liquid Glass Marketplace

**TaniNiaga** adalah sistem RESTful API dan antarmuka web interaktif berbasis **Laravel 13** yang dirancang untuk ekosistem **jual beli alat pertanian (`alat_pertanian`) dan hasil pertanian (`hasil_pertanian`)**. Project ini dibangun untuk memenuhi seluruh standar praktikum interoperabilitas: **Authentikasi**, **Otorisasi**, **CRUD**, **Validation**, **Integration Testing**, dan **Unit Testing**, serta dilengkapi antarmuka web **Liquid Glass** dengan animasi *3D cursor-tracking parallax*.

---

## Daftar Isi
1. [Arsitektur Sistem & Alur Interoperabilitas](#1-arsitektur-sistem--alur-interoperabilitas)
2. [Skema Basis Data (ERD)](#2-skema-basis-data-erd)
3. [Implementasi 6 Pilar Wajib Praktikum](#3-implementasi-6-pilar-wajib-praktikum)
   - [3.1 Authentikasi (Laravel Sanctum)](#31-authentikasi-laravel-sanctum)
   - [3.2 Otorisasi Berlapis (Abilities + Role & Ownership)](#32-otorisasi-berlapis-abilities--role--ownership)
   - [3.3 CRUD & Transaksi Atomik](#33-crud--transaksi-atomik)
   - [3.4 Validation (Form Request Layer)](#34-validation-form-request-layer)
   - [3.5 Integration Testing (Feature Tests)](#35-integration-testing-feature-tests)
   - [3.6 Unit Testing (Pure Business Logic)](#36-unit-testing-pure-business-logic)
4. [Antarmuka Web Liquid Glass & Hasil Tangkapan Layar Filter](#4-antarmuka-web-liquid-glass--hasil-tangkapan-layar-filter)
5. [Panduan Instalasi & Eksekusi](#5-panduan-instalasi--eksekusi)

---

## 1. Arsitektur Sistem & Alur Interoperabilitas

Sistem memisahkan lapisan presentasi (**Blade + Vanilla JS Fetch Client**) dari lapisan logika bisnis dan persistensi (**Laravel RESTful API**). Setiap permintaan terproteksi melewati *pipeline* middleware berlapis sebelum menyentuh controller dan database.

```mermaid
flowchart TB
    subgraph Client["Lapisan Presentasi (Client / Web UI)"]
        UI["Liquid Glass UI (welcome.blade.php)"]
        BG["3D Parallax Wallpaper (.bg-3d)"]
        LS["LocalStorage (Token, User, Abilities)"]
    end

    subgraph Security["Lapisan Keamanan & Validasi"]
        CORS["JSON Exception Renderer (bootstrap/app.php)"]
        SANCTUM["Middleware auth:sanctum (Bearer Token)"]
        ABIL["Middleware abilities:* (CheckAbilities)"]
        VAL["Form Request Validation (422 JSON)"]
    end

    subgraph Domain["Lapisan Aplikasi & Domain"]
        AC["AuthController"]
        PC["ProductController + EnsureProductOwnerTrait"]
        OC["OrderController + DB::transaction(lockForUpdate)"]
        SUP1["App\\Support\\ProductOwnership"]
        SUP2["App\\Support\\OrderCalculator"]
    end

    subgraph Data["Lapisan Persistensi"]
        DB[("SQLite Database (users, products, orders, personal_access_tokens)")]
    end

    UI -->|HTTP JSON + Bearer Token| CORS
    CORS --> SANCTUM --> ABIL --> VAL
    VAL --> AC & PC & OC
    PC --> SUP1
    OC --> SUP1 & SUP2
    AC & PC & OC --> DB
```

### Alur Transaksi Pemesanan (Sequence Diagram)

Diagram berikut menggambarkan bagaimana interoperabilitas antar komponen bekerja saat pembeli membuat pesanan melalui `POST /api/orders`:

```mermaid
sequenceDiagram
    actor Pembeli
    participant UI as Liquid Glass UI
    participant MW as Sanctum + Abilities
    participant Req as StoreOrderRequest
    participant Ctrl as OrderController
    participant Calc as OrderCalculator
    participant DB as SQLite (Transaction)

    Pembeli->>UI: Klik "Beli" & isi jumlah + alamat
    UI->>MW: POST /api/orders (Bearer Token)
    MW->>MW: Verifikasi token & ability "orders:create"
    MW->>Req: Validasi product_id, quantity >= 1, shipping_address
    alt Input tidak valid
        Req-->>UI: 422 Unprocessable Entity (errors JSON)
    else Input valid
        Req->>Ctrl: Teruskan data tervalidasi
        Ctrl->>DB: BEGIN TRANSACTION + SELECT ... FOR UPDATE
        Ctrl->>Calc: hasEnoughStock(stock, quantity)
        alt Stok tidak cukup
            Calc-->>Ctrl: false
            Ctrl-->>UI: 422 ValidationException ("Stok tidak mencukupi")
        else Stok cukup
            Calc-->>Ctrl: true
            Ctrl->>Calc: calculateTotal(price, quantity)
            Ctrl->>DB: Decrement product.stock & Insert orders
            Ctrl->>DB: COMMIT
            Ctrl-->>UI: 201 Created + Order JSON
        end
    end
```

---

## 2. Skema Basis Data (ERD)

```mermaid
erDiagram
    USERS ||--o{ PRODUCTS : "memiliki / menjual (user_id)"
    USERS ||--o{ ORDERS : "memesan (buyer_id)"
    PRODUCTS ||--o{ ORDERS : "dipesan pada (product_id)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password "Hash Bcrypt"
        string role "petani | pembeli | admin"
        timestamps created_at_updated_at
    }

    PRODUCTS {
        bigint id PK
        bigint user_id FK "cascadeOnDelete"
        string name
        string category "alat_pertanian | hasil_pertanian"
        text description "nullable"
        bigint price "unsignedBigInteger (Rupiah)"
        int stock "unsignedInteger"
        string unit "unit | kg | karung | liter"
        string condition "baru | bekas | segar | olahan"
        string location "nullable"
        timestamps created_at_updated_at
    }

    ORDERS {
        bigint id PK
        bigint buyer_id FK "cascadeOnDelete"
        bigint product_id FK "cascadeOnDelete"
        int quantity "unsignedInteger"
        bigint total_price "unsignedBigInteger"
        string status "pending | paid | shipped | completed | cancelled"
        string shipping_address
        timestamps created_at_updated_at
    }
```

---

## 3. Implementasi 6 Pilar Wajib Praktikum

### 3.1 Authentikasi (Laravel Sanctum)
Authentikasi diimplementasikan secara *stateless* menggunakan **Bearer Token** dari `laravel/sanctum` pada `app/Http/Controllers/Api/AuthController.php`.

- **Registrasi (`POST /api/register`)**: memvalidasi keunikan email, konfirmasi password (`min:8`, `confirmed`), dan peran (`petani`, `pembeli`, `admin`), lalu menyimpan password ter-hash melalui `Hash::make()`.
- **Login (`POST /api/login`)**: memverifikasi kredensial dengan `Hash::check()`. Jika valid, sistem menerbitkan *Personal Access Token* dengan daftar *abilities* sesuai `mode` login.
- **Profil (`GET /api/profile`)**: mengembalikan identitas user terautentikasi beserta *abilities* token yang sedang aktif.
- **Logout (`POST /api/logout`)**: mencabut token aktif (`$request->user()->currentAccessToken()->delete()`).

<details>
<summary>Contoh Request & Response Login (`POST /api/login`)</summary>

**Request:**
```json
{
  "email": "petani@tani.id",
  "password": "password123",
  "mode": "manage"
}
```

**Response (`200 OK`):**
```json
{
  "token_type": "Bearer",
  "token": "1|xYzAbCdEfGhIjKlMnOpQrStUvWxYz...",
  "abilities": [
    "products:read",
    "products:create",
    "products:update",
    "products:delete",
    "orders:read",
    "orders:create",
    "orders:update"
  ],
  "user": {
    "id": 1,
    "name": "Pak Budi (Petani & Distributor)",
    "email": "petani@tani.id",
    "role": "petani"
  }
}
```
</details>

---

### 3.2 Otorisasi Berlapis (Abilities + Role & Ownership)
Otorisasi tidak hanya mengandalkan login, tetapi menerapkan **dua lapisan pemeriksaan**:

1. **Lapisan Token (`abilities:...`)**: Didaftarkan sebagai alias `'abilities' => CheckAbilities::class` di `bootstrap/app.php`. Token tanpa *ability* yang sesuai otomatis ditolak dengan `403 Forbidden`.
2. **Lapisan Kepemilikan & Peran (`ProductOwnership` & `EnsureProductOwnerTrait`)**:
   - `ProductController@edit` dan `ProductController@delete` memanggil `$this->ensureProductOwner($request, $product)`.
   - `OrderController@updateStatus` memanggil `ProductOwnership::allows($user->id, $order->product?->user_id, $user->role)`.
   - Hanya **pemilik produk** (`user_id === $user->id`) atau pengguna dengan **role `admin`** yang diizinkan memodifikasi resource.

#### Matriks Otorisasi (Token Mode × Abilities × Resource Ownership)

| Mode Token | Abilities yang Diberikan | Baca Katalog | Tambah Produk | Edit/Hapus Produk Sendiri | Edit/Hapus Produk Orang Lain | Buat Pesanan | Ubah Status Pesanan |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **Tamu (Tanpa Token)** | `-` | Publik (`/api/catalog`) | ❌ `401` | ❌ `401` | ❌ `401` | ❌ `401` | ❌ `401` |
| `read` | `products:read`, `orders:read` | ✅ | ❌ `403` | ❌ `403` | ❌ `403` | ❌ `403` | ❌ `403` |
| `buyer` | `products:read`, `orders:read`, `orders:create` | ✅ | ❌ `403` | ❌ `403` | ❌ `403` | ✅ | ❌ `403` |
| `edit` | `products:read`, `products:update` | ✅ | ❌ `403` | ✅ | ❌ `403` | ❌ `403` | ❌ `403` |
| `delete` | `products:read`, `products:delete` | ✅ | ❌ `403` | ✅ | ❌ `403` | ❌ `403` | ❌ `403` |
| `manage` (`petani`) | Semua `products:*` & `orders:*` | ✅ | ✅ | ✅ | ❌ `403` | ✅ | ✅ (Produk sendiri) |
| `manage` (`admin`) | Semua `products:*` & `orders:*` | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ (Semua produk) |

---

### 3.3 CRUD & Transaksi Atomik
Seluruh operasi **BREAD/CRUD** (Browse, Read, Edit, Add, Delete) tersedia untuk produk pertanian dan pesanan:

| Method | Endpoint | Middleware | Controller & Method | Fungsi Utama |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | `AuthController@register` | Mendaftarkan pengguna baru |
| `POST` | `/api/login` | Public | `AuthController@login` | Autentikasi & penerbitan Bearer token |
| `POST` | `/api/logout` | `auth:sanctum` | `AuthController@logout` | Mencabut token aktif |
| `GET` | `/api/profile` | `auth:sanctum` | `AuthController@profile` | Melihat profil & abilities aktif |
| `GET` | `/api/catalog` | Public | `ProductController@browse` | Katalog publik untuk tampilan awal UI |
| `GET` | `/api/products` | `auth:sanctum`, `abilities:products:read` | `ProductController@browse` | Daftar produk + query `?category=` & `?search=` |
| `GET` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:read` | `ProductController@read` | Detail satu produk beserta penjual |
| `POST` | `/api/products` | `auth:sanctum`, `abilities:products:create` | `ProductController@add` | Menambah produk alat/hasil pertanian (`201`) |
| `PUT` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:update` | `ProductController@edit` | Mengubah produk (Owner / Admin) |
| `DELETE` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:delete` | `ProductController@delete` | Menghapus produk (Owner / Admin) |
| `GET` | `/api/orders` | `auth:sanctum`, `abilities:orders:read` | `OrderController@index` | Daftar pesanan pembeli/penjual/admin |
| `POST` | `/api/orders` | `auth:sanctum`, `abilities:orders:create` | `OrderController@store` | Membuat pesanan atomik + kurangi stok |
| `PATCH` | `/api/orders/{id}/status` | `auth:sanctum`, `abilities:orders:update` | `OrderController@updateStatus` | Memperbarui status pesanan (Penjual / Admin) |

Pada `OrderController@store`, sistem menggunakan `DB::transaction()` dan `Product::lockForUpdate()` untuk mencegah *race condition* ketika dua pembeli memesan produk yang sama secara bersamaan.

---

### 3.4 Validation (Form Request Layer)
Setiap input divalidasi oleh kelas `FormRequest` khusus di `app/Http/Requests/` dengan pesan error kustom berbahasa Indonesia dan respons standar `422 Unprocessable Entity`.

| Kelas FormRequest | Field | Aturan Validasi | Tujuan Proteksi Data |
| :--- | :--- | :--- | :--- |
| `StoreProductRequest` | `name` | `required \| string \| min:3 \| max:150` | Mencegah nama produk kosong atau terlalu pendek |
| `StoreProductRequest` | `category` | `required \| in:alat_pertanian,hasil_pertanian` | Memastikan hanya 2 kategori domain yang diterima |
| `StoreProductRequest` | `price` | `required \| integer \| min:100` | Mencegah harga nol, negatif, atau desimal tidak valid |
| `StoreProductRequest` | `stock` | `required \| integer \| min:0` | Menjamin stok tidak bernilai negatif |
| `StoreProductRequest` | `unit` | `required \| string \| max:30` | Memastikan satuan jelas (`unit`, `kg`, `karung`) |
| `StoreProductRequest` | `condition` | `nullable \| in:baru,bekas,segar,olahan` | Menjaga konsistensi kondisi barang/panen |
| `UpdateProductRequest` | *(semua field)* | `sometimes \| required \| ...` | Mendukung update parsial tanpa kehilangan validasi |
| `StoreOrderRequest` | `product_id` | `required \| integer \| exists:products,id` | Menjamin produk yang dipesan benar-benar ada |
| `StoreOrderRequest` | `quantity` | `required \| integer \| min:1` | Minimal pembelian 1 + pengecekan sisa stok |
| `StoreOrderRequest` | `shipping_address` | `required \| string \| min:5 \| max:255` | Memastikan alamat pengiriman valid |
| `UpdateOrderStatusRequest` | `status` | `required \| in:pending,paid,shipped,completed,cancelled` | Membatasi transisi status pesanan yang sah |

---

### 3.5 Integration Testing (Feature Tests)
Pengujian integrasi menggunakan **Pest** dan `LazilyRefreshDatabase` di `tests/Feature/Api/` untuk memverifikasi seluruh siklus HTTP, autentikasi, otorisasi, validasi, hingga database.

| File Pengujian | Jumlah Test | Skenario yang Diuji |
| :--- | :---: | :--- |
| `tests/Feature/Api/AuthTest.php` | 5 | Registrasi sukses, validasi registrasi `422`, login + Bearer token + abilities, kredensial salah `422`, proteksi `/api/profile` (`401` vs `200`) & logout |
| `tests/Feature/Api/ProductCrudTest.php` | 7 | Penolakan tanpa token (`401`), penolakan tanpa ability `products:create` (`403`), tambah produk (`201`), validasi produk (`422`), filter `?category=`, otorisasi pemilik vs user lain (`403` vs `200`), dan hak akses `admin` |
| `tests/Feature/Api/OrderTest.php` | 3 | Pembuatan pesanan (`201`) + kalkulasi `total_price` + pengurangan stok, penolakan saat stok kurang (`422`), dan otorisasi ubah status pesanan |

---

### 3.6 Unit Testing (Pure Business Logic)
Pengujian unit mengisolasi logika bisnis murni di `app/Support/` tanpa ketergantungan HTTP maupun database:

| File Pengujian | Kelas Target | Skenario Dataset |
| :--- | :--- | :--- |
| `tests/Unit/ProductOwnershipTest.php` | `App\Support\ProductOwnership::allows()` | Pemilik produk (`true`), pengguna lain bukan admin (`false`), pembeli (`false`), admin mengelola semua produk (`true`), tanpa owner (`false`) |
| `tests/Unit/OrderCalculatorTest.php` | `App\Support\OrderCalculator` | Kalkulasi `calculateTotal()` untuk berbagai harga/jumlah, `InvalidArgumentException` untuk harga negatif / jumlah `<= 0`, serta `hasEnoughStock()` (cukup, pas, kurang, nol) |

#### Hasil Eksekusi Seluruh Pengujian (`php artisan test`)
- **Total Test**: `32 passed` (**76 assertions**, durasi ~1.7 detik, 0 failed).

---

## 4. Seni & Desain Antarmuka Web (*Liquid Glass Art*)

Antarmuka web pada `resources/views/welcome.blade.php` dibangun tanpa *build step* tambahan menggunakan HTML, CSS modern, dan Vanilla JavaScript `fetch` yang terhubung langsung ke endpoint `/api/*`.

### 4.1 Konsep Artistik *Liquid Glass*
Pendekatan visual **Liquid Glass** pada TaniNiaga terinspirasi dari fenomena optik nyata: bagaimana cahaya matahari menembus kaca bening maupun kaca gelap yang bersentuhan dengan air di depan lanskap alam (terasering sawah). Alih-alih menggunakan kartu solid datar atau *blur* buram yang menutupi latar belakang, desain ini membiarkan tekstur sawah tetap tajam dan hidup, sambil membiaskan tepian cahaya dan membentuk kedalaman ruang (*depth*).

```mermaid
flowchart LR
    L1["Layer 1: 3D Parallax Wallpaper (.bg-3d)"] --> L2["Layer 2: SVG Optical Refraction (#liquid-refract)"]
    L2 --> L3["Layer 3: Kotak Besar Liquid Glass (#liquidShell)"]
    L3 --> L4["Layer 4: Kapsul Filter Sliding (.filter-dock)"]
    L3 --> L5["Layer 5: Kartu Hitam Liquid Glass (.card)"]
    L5 --> L6["Layer 6: Dispersi Pelangi di Sudut (::after mask)"]
```

### 4.2 Anatomi Teknis *Liquid Glass Art*

| Komponen Visual | Teknik CSS / SVG / JS | Parameter Utama | Efek Artistik yang Dihasilkan |
| :--- | :--- | :--- | :--- |
| **3D Cursor-Tracking Wallpaper** | `.bg-3d` + `requestAnimationFrame` *lerp* (`0.08`) | `perspective(1100px)`, `translate3d`, `rotateX/Y`, `inset: -44px` | Latar terasering sawah bergerak halus mengikuti arah kursor sehingga terasa memiliki kedalaman 3 dimensi |
| **Efek Patah Cahaya (Refraksi)** | Inline SVG Filter `#liquid-refract` (`feTurbulence` + `feDisplacementMap`) | `baseFrequency="0.012 0.016"`, `scale="16"`, `blur(2px)` | Objek di balik kaca tampak sedikit membelok/patah layaknya pensil di dalam gelas berisi air, tanpa mengaburkan teks |
| **Smoked Black Liquid Glass** | `.card` *dark translucent gradient* + `::before` *sheen* | `rgba(12,16,14,0.48)` → `rgba(6,9,8,0.32)` + `border-radius: 30px` | Kontras tinggi untuk teks putih & harga emas di atas latar sawah yang terang |
| **Dispersi Pelangi di Sudut** | `::after` + `mask-composite: exclude` | `linear-gradient(135deg)` spektrum RGB hanya di `0–18%` & `82–100%` | Meniru pembiasan prismatik cahaya pada ujung-ujung sudut kaca yang terkena air |
| **Kapsul Filter Sliding** | `.filter-dock` + `#filterSlider` | `cubic-bezier(0.34, 1.45, 0.64, 1)` | Indikator kaca meluncur dengan efek *spring* saat berpindah antara *Semua Produk*, *Alat Pertanian*, dan *Hasil Pertanian* |
| **Koreografi Gerak Kontainer** | `@keyframes shellSlideUp` + `transition: height` | `translateY(48px) -> 0` (0.65s), `height` (0.45s) | Kotak besar muncul dari bawah ke atas saat buka/refresh/login, dan menyusut/memanjang halus saat jumlah kartu berubah akibat filter |

### Tangkapan Layar Filter Produk

#### 1. Filter: Semua Produk (Alat Pertanian & Hasil Pertanian)
![Filter Semua Produk](docs/screenshots/filter-semua-produk.jpg)

**Penjelasan Gambar 1:**
- **Status Filter & Indikator Sliding:** Kapsul filter aktif berada di posisi paling kiri (**Semua Produk**), sehingga `#filterSlider` bergeser ke tab pertama.
- **Endpoint yang Dipanggil:** `GET /api/catalog` (mode tamu) atau `GET /api/products` (setelah login) tanpa parameter `category`, menampilkan seluruh **6 produk** sekaligus (3 Alat Pertanian di baris atas dan 3 Hasil Pertanian di baris bawah).
- **Tampilan Liquid Glass:** Kotak besar `#liquidShell` memanjang penuh menampung 2 baris kartu *black liquid glass* dengan efek refraksi kaca (`#liquid-refract`), dispersi pelangi di sudut-sudut kontainer, serta latar belakang terasering sawah yang tetap terlihat jelas di balik kaca.

#### 2. Filter: Alat Pertanian
![Filter Alat Pertanian](docs/screenshots/filter-alat-pertanian.jpg)

**Penjelasan Gambar 2:**
- **Status Filter & Animasi Transisi:** Tab **🚜 Alat Pertanian** aktif dan `#filterSlider` meluncur ke posisi tengah. Kontainer besar `#liquidShell` otomatis menyusut (*height-slide animation*) dari 2 baris menjadi 1 baris agar proporsional dengan jumlah hasil.
- **Endpoint yang Dipanggil:** `GET /api/catalog?category=alat_pertanian` (atau `/api/products?category=alat_pertanian`), memfilter data sehingga hanya menampilkan produk kategori `alat_pertanian` (*Traktor Tangan Mini Quick G1000*, *Sprayer Elektrik 16 Liter*, dan *Mesin Perontok Padi Power Thresher*).
- **Informasi Kartu:** Setiap kartu menampilkan badge biru `ALAT PERTANIAN`, badge kondisi `BARU`, harga dalam Rupiah per `unit`, sisa stok, lokasi penjual, dan dapat diklik untuk membuka modal detail.

#### 3. Filter: Hasil Pertanian
![Filter Hasil Pertanian](docs/screenshots/filter-hasil-pertanian.jpg)

**Penjelasan Gambar 3:**
- **Status Filter & Animasi Transisi:** Tab **🌾 Hasil Pertanian** aktif dan `#filterSlider` meluncur ke posisi paling kanan dengan animasi *spring* yang halus.
- **Endpoint yang Dipanggil:** `GET /api/catalog?category=hasil_pertanian` (atau `/api/products?category=hasil_pertanian`), menampilkan hanya produk kategori `hasil_pertanian` (*Beras Pandan Wangi Organik*, *Jagung Pipil Kering Kualitas Super*, dan *Cabai Merah Keriting Panen Pagi*).
- **Informasi Kartu:** Setiap kartu menampilkan badge hijau `HASIL PERTANIAN`, badge kondisi panen (`SEGAR` atau `OLAHAN`), harga per `kg`, jumlah stok, lokasi kebun/daerah, serta siap dipesan oleh pembeli yang sudah login dengan ability `orders:create`.

#### 4. Storefront Enterprise: Running Ticker, Hero Carousel & Filter Lanjutan
![Storefront TaniNiaga](docs/screenshots/taniniaga-storefront.jpg)

**Penjelasan Gambar 4:**
- **Navigasi & Kategori Terpadu:** Sticky header dengan tombol **Masuk / Daftar** dan **Burger Menu**, diikuti 10 pill kategori (*Semua, Alat Berat, Mesin Panen, Irigasi, Pupuk & Pestisida, Benih, Beras & Palawija, Hortikultura, Hasil Perkebunan, Alat Perkebunan*).
- **Rightward Promo Ticker & Hero Carousel:** Pita pengumuman produk terbaru berjalan ke kanan (*infinite marquee*) dengan pause saat hover, serta Hero Carousel yang bergeser ke kanan setiap `4.5 detik` berdampingan dengan widget **Flash Sale Panen Raya**.
- **Filter Bar Lanjutan:** 6 dropdown filter (*Subkategori, Provinsi, Kondisi, Pengiriman, Rating, Urutkan*), input *Harga Min/Max*, pill *Stok Ready*, dan *Reset Filter* sejajar dalam satu baris fleksibel.

#### 5. Burger Menu Akun & Workspace (Pembeli / Petani / Admin)
![Burger Menu TaniNiaga](docs/screenshots/taniniaga-menu.jpg)

**Penjelasan Gambar 5:**
- Seluruh aksi akun (*Profil & KYC, Keranjang, Favorit, Chat & RFQ, Riwayat Pesanan, Seller Center, Super Admin, Keluar*) diringkas ke dalam dropdown **Burger Menu** bergaya *Dark Obsidian Crystal Glass* sehingga header tetap bersih dan kontras.

#### 6. Katalog Multi-Sektor 2.000+ Produk & Kartu 4:3
![Katalog TaniNiaga](docs/screenshots/taniniaga-catalog.jpg)

**Penjelasan Gambar 6:**
- Kartu produk rasio `4:3` menampilkan badge kategori, metode logistik (*Kargo, Dump/Fuso, Kargo Udara, Cold Chain, Peti Kayu Bibit*), harga `tabular-nums`, stok & jumlah terjual, toko terverifikasi (`OFFICIAL`), serta rating ulasan.

---

## 5. Panduan Instalasi & Eksekusi

```bash
# 1. Clone repository
git clone https://github.com/candiapurwa-sudo/praktikum_interopebilitas.git
cd praktikum_interopebilitas

# 2. Install dependensi PHP
composer install

# 3. Salin file environment dan generate application key
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi dan seeder (akun demo + 16 produk DB + 2.000 katalog prosedural)
php artisan migrate:fresh --seed

# 5. Jalankan seluruh unit test & integration test (59 tests, 227 assertions)
php artisan test

# 6. Jalankan server lokal untuk membuka Web UI
php artisan serve
```

### Akun Demo Bawaan Seeder
Password untuk seluruh akun demo: `password123`

| Peran | Email | Hak Akses Utama |
| :--- | :--- | :--- |
| **Petani / Penjual** | `petani@tani.id` | Tambah, ubah, dan hapus produk miliknya + kelola pesanan produknya |
| **Pembeli** | `pembeli@tani.id` | Melihat katalog dan membuat pesanan pembelian |
| **Admin** | `admin@tani.id` | Mengelola seluruh produk dan status pesanan |
