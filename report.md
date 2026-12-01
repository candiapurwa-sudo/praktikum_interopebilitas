# Laporan Praktikum API & Interoperabilitas Sistem

**Judul Project:** TaniNiaga — RESTful API & Marketplace Jual Beli Alat Pertanian dan Hasil Pertanian  
**Repository:** https://github.com/candiapurwa-sudo/praktikum_interopebilitas  
**Stack Teknologi:** PHP 8.4, Laravel 13, Laravel Sanctum, SQLite, Pest 4, HTML/CSS/Vanilla JS  

---

## 1. Pendahuluan & Tujuan

Praktikum ini bertujuan membangun layanan **RESTful API** yang aman, terstruktur, tervalidasi, dan teruji otomatis untuk domain **jual beli alat pertanian (`alat_pertanian`) dan hasil pertanian (`hasil_pertanian`)**, lengkap dengan antarmuka web sederhana sebagai *client* yang mengonsumsi API tersebut secara langsung.

---

## 2. Arsitektur & Desain Sistem

### 2.1 Arsitektur Request-Response

```mermaid
flowchart LR
    Client["Web UI (welcome.blade.php) / API Client"] -->|HTTP JSON + Bearer Token| Route["routes/api.php"]
    Route --> AuthMW["auth:sanctum"]
    AuthMW --> AbilMW["abilities:* (CheckAbilities)"]
    AbilMW --> Val["FormRequest Validation"]
    Val --> Ctrl["Controllers (Auth, Product, Order)"]
    Ctrl --> Logic["Support & Trait (ProductOwnership, OrderCalculator)"]
    Ctrl --> DB[("SQLite Database")]
```

### 2.2 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ PRODUCTS : "menjual (user_id)"
    USERS ||--o{ ORDERS : "membeli (buyer_id)"
    PRODUCTS ||--o{ ORDERS : "dipesan (product_id)"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
    }

    PRODUCTS {
        bigint id PK
        bigint user_id FK
        string name
        string category
        text description
        bigint price
        int stock
        string unit
        string condition
        string location
    }

    ORDERS {
        bigint id PK
        bigint buyer_id FK
        bigint product_id FK
        int quantity
        bigint total_price
        string status
        string shipping_address
    }
```

---

## 3. Pembahasan 6 Komponen Wajib

### 3.1 Authentikasi
Authentikasi diimplementasikan pada `app/Http/Controllers/Api/AuthController.php` menggunakan **Laravel Sanctum** (*stateless Bearer Token*):
- `POST /api/register`: Mendaftarkan akun baru (`petani`, `pembeli`, atau `admin`) dengan password yang di-hash menggunakan `Hash::make()`.
- `POST /api/login`: Memvalidasi email & password dengan `Hash::check()`, kemudian menerbitkan *Personal Access Token* beserta *abilities* sesuai `mode` (`read`, `edit`, `delete`, `buyer`, `manage`).
- `GET /api/profile`: Mengembalikan profil user aktif dan *abilities* tokennya.
- `POST /api/logout`: Menghapus token yang sedang digunakan (`currentAccessToken()->delete()`).

### 3.2 Otorisasi
Otorisasi diterapkan secara berlapis:
1. **Token Abilities (`abilities:...`)**: Middleware `CheckAbilities` memastikan token memiliki hak akses spesifik pada endpoint tertentu (misalnya `products:create`, `products:update`, `products:delete`, `orders:create`).
2. **Kepemilikan Resource & Peran**: `App\Support\ProductOwnership::allows()` dan `App\Trait\EnsureProductOwnerTrait` memverifikasi bahwa hanya pemilik produk (`user_id === $user->id`) atau pengguna dengan peran `admin` yang dapat mengubah/menghapus produk maupun mengubah status pesanan produknya.

| Mode Login | Abilities Token | Akses yang Diizinkan |
| :--- | :--- | :--- |
| `read` | `products:read`, `orders:read` | Hanya membaca katalog produk dan daftar pesanan |
| `buyer` | `products:read`, `orders:read`, `orders:create` | Membaca produk dan membuat pesanan |
| `edit` | `products:read`, `products:update` | Membaca dan mengubah produk milik sendiri |
| `delete` | `products:read`, `products:delete` | Membaca dan menghapus produk milik sendiri |
| `manage` | `products:*`, `orders:*` | Manajemen penuh produk & pesanan (sesuai kepemilikan/role) |

### 3.3 CRUD (Create, Read, Update, Delete)
Endpoint API di `routes/api.php` mencakup operasi CRUD penuh pada `ProductController` dan transaksi pada `OrderController`:

| Method | Endpoint | Middleware | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/catalog` | Public | Pratinjau katalog publik untuk UI |
| `GET` | `/api/products` | `auth:sanctum`, `abilities:products:read` | Daftar produk dengan filter `?category=` & `?search=` |
| `GET` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:read` | Detail satu produk |
| `POST` | `/api/products` | `auth:sanctum`, `abilities:products:create` | Tambah produk baru (`201 Created`) |
| `PUT` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:update` | Ubah produk (Owner / Admin) |
| `DELETE` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:delete` | Hapus produk (Owner / Admin) |
| `GET` | `/api/orders` | `auth:sanctum`, `abilities:orders:read` | Daftar pesanan |
| `POST` | `/api/orders` | `auth:sanctum`, `abilities:orders:create` | Buat pesanan atomik (`DB::transaction` + `lockForUpdate`) |
| `PATCH` | `/api/orders/{id}/status` | `auth:sanctum`, `abilities:orders:update` | Update status pesanan (Penjual / Admin) |

### 3.4 Validation
Validasi input ditangani oleh kelas `FormRequest` di `app/Http/Requests/`:

| FormRequest | Aturan Utama |
| :--- | :--- |
| `StoreProductRequest` | `name` (`required\|min:3\|max:150`), `category` (`in:alat_pertanian,hasil_pertanian`), `price` (`integer\|min:100`), `stock` (`integer\|min:0`), `unit` (`required\|max:30`), `condition` (`in:baru,bekas,segar,olahan`) |
| `UpdateProductRequest` | Aturan `sometimes\|required` untuk pembaruan parsial |
| `StoreOrderRequest` | `product_id` (`exists:products,id`), `quantity` (`integer\|min:1` + cek stok), `shipping_address` (`required\|min:5\|max:255`) |
| `UpdateOrderStatusRequest` | `status` (`required\|in:pending,paid,shipped,completed,cancelled`) |

### 3.5 Integration Testing & Unit Testing
Seluruh pengujian dijalankan dengan **Pest** (`php artisan test`):

| Jenis Pengujian | File Test | Cakupan |
| :--- | :--- | :--- |
| **Unit Testing** | `tests/Unit/ProductOwnershipTest.php` | Pengujian `ProductOwnership::allows()` untuk pemilik, bukan pemilik, pembeli, null owner, dan admin |
| **Unit Testing** | `tests/Unit/OrderCalculatorTest.php` | Pengujian `OrderCalculator::calculateTotal()` (termasuk `InvalidArgumentException`) dan `hasEnoughStock()` |
| **Integration Testing** | `tests/Feature/Api/AuthTest.php` | Register, validasi register `422`, login + abilities, kredensial salah, `/api/profile` (`401` vs `200`), dan logout |
| **Integration Testing** | `tests/Feature/Api/ProductCrudTest.php` | Proteksi `401`, penolakan `403` tanpa ability/ownership, CRUD produk, filter kategori, validasi `422`, dan akses admin |
| **Integration Testing** | `tests/Feature/Api/OrderTest.php` | Pembuatan pesanan + pengurangan stok, penolakan stok kurang `422`, dan otorisasi status pesanan |

**Hasil Pengujian (`php artisan test`):**
- **32 passed (76 assertions)**, 0 failed.

---

## 4. Antarmuka Web (UI) & Hasil Pengujian Visual

Antarmuka web di `resources/views/welcome.blade.php` menggunakan desain **Liquid Glass** dengan latar belakang 3D *cursor-tracking parallax* (`public/images/terrace-bg.jpg`), efek refraksi SVG (`#liquid-refract`), bias pelangi pada sudut kaca, kapsul filter *sliding*, serta animasi tinggi kontainer dinamis saat difilter.

| Filter: Semua Produk | Filter: Alat Pertanian | Filter: Hasil Pertanian |
| :---: | :---: | :---: |
| ![Semua Produk](docs/screenshots/filter-semua-produk.jpg) | ![Alat Pertanian](docs/screenshots/filter-alat-pertanian.jpg) | ![Hasil Pertanian](docs/screenshots/filter-hasil-pertanian.jpg) |

- **Gambar 1 — Semua Produk:** Indikator `#filterSlider` berada di tab *Semua Produk* dan memanggil `/api/catalog` (atau `/api/products`) tanpa filter kategori, menampilkan seluruh 6 produk dalam 2 baris kartu *black liquid glass* dengan efek refraksi dan bias pelangi di sudut kontainer.
- **Gambar 2 — Alat Pertanian:** Indikator `#filterSlider` meluncur ke tab *Alat Pertanian* dan mengirim query `?category=alat_pertanian`. Kontainer `#liquidShell` beranimasi menyusut menjadi 1 baris dan menampilkan 3 produk alat pertanian berlabel biru `ALAT PERTANIAN` (*Traktor Tangan Mini*, *Sprayer Elektrik*, *Mesin Perontok Padi*).
- **Gambar 3 — Hasil Pertanian:** Indikator `#filterSlider` meluncur ke tab *Hasil Pertanian* dan mengirim query `?category=hasil_pertanian`, menampilkan 3 produk hasil panen berlabel hijau `HASIL PERTANIAN` (*Beras Pandan Wangi*, *Jagung Pipil Kering*, *Cabai Merah Keriting*) dengan status kondisi `SEGAR` / `OLAHAN`.

---

## 5. Kesimpulan

Project **TaniNiaga** telah mengimplementasikan seluruh aspek interoperabilitas API yang dipersyaratkan—mulai dari autentikasi token Sanctum, otorisasi berbasis *abilities* dan kepemilikan, operasi CRUD dan transaksi stok atomik, validasi terstruktur melalui `FormRequest`, hingga pengujian otomatis (*Unit Testing* & *Integration Testing*) yang seluruhnya lulus (**32 passed, 76 assertions**).
