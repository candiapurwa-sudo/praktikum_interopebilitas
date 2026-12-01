# Laporan Praktikum Interoperabilitas — TaniNiaga API

**TaniNiaga** adalah RESTful API dan antarmuka web sederhana berbasis **Laravel 13** untuk platform **jual beli alat pertanian dan hasil pertanian**. Project ini mengimplementasikan 6 komponen utama praktikum interoperabilitas: **Authentikasi**, **Otorisasi**, **CRUD**, **Validation**, **Integration Testing**, dan **Unit Testing**.

---

## 1. Arsitektur & Diagram Sistem

### 1.1 Arsitektur Aplikasi

```mermaid
flowchart LR
    UI["Web UI (Blade + Liquid Glass JS)"] -->|HTTP JSON + Bearer Token| API["Laravel API Routes (/api/*)"]
    API --> AUTH["Sanctum Auth & Abilities Middleware"]
    AUTH --> REQ["Form Request Validation"]
    REQ --> CTRL["Controllers (Auth, Product, Order)"]
    CTRL --> SUP["Support & Trait (ProductOwnership, OrderCalculator)"]
    CTRL --> DB[("SQLite / Database")]
```

### 1.2 Entity Relationship Diagram (ERD)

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
        string role "petani | pembeli | admin"
    }

    PRODUCTS {
        bigint id PK
        bigint user_id FK
        string name
        string category "alat_pertanian | hasil_pertanian"
        text description
        bigint price
        int stock
        string unit
        string condition "baru | bekas | segar | olahan"
        string location
    }

    ORDERS {
        bigint id PK
        bigint buyer_id FK
        bigint product_id FK
        int quantity
        bigint total_price
        string status "pending | paid | shipped | completed | cancelled"
        string shipping_address
    }
```

### 1.3 Alur Authentikasi & Otorisasi

```mermaid
sequenceDiagram
    actor User
    participant Client as Web UI / API Client
    participant Auth as AuthController
    participant Sanctum as Sanctum Middleware
    participant Prod as ProductController

    User->>Client: Login (email, password, mode)
    Client->>Auth: POST /api/login
    Auth-->>Client: 200 OK { token_type: "Bearer", token, abilities }
    Client->>Prod: POST /api/products (Authorization: Bearer token)
    Prod->>Sanctum: Cek auth:sanctum & abilities:products:create
    alt Token valid & ability sesuai
        Sanctum-->>Prod: Lolos
        Prod-->>Client: 201 Created (Data produk tersimpan)
    else Token tidak ada / tidak valid
        Sanctum-->>Client: 401 Unauthorized
    else Ability tidak mencukupi
        Sanctum-->>Client: 403 Forbidden
    end
```

---

## 2. Implementasi 6 Komponen Wajib

### 2.1 Authentikasi
Authentikasi menggunakan **Laravel Sanctum** berbasis *Bearer Token* pada `app/Http/Controllers/Api/AuthController.php`.
- **Register** (`POST /api/register`): mendaftarkan pengguna baru dengan peran (`petani`, `pembeli`, atau `admin`) dan mengenkripsi password menggunakan `Hash::make()`.
- **Login** (`POST /api/login`): memverifikasi email & password, lalu menerbitkan *Personal Access Token* sesuai `mode` yang diminta.
- **Profile** (`GET /api/profile`): mengembalikan data pengguna yang sedang login beserta daftar *abilities* token aktif.
- **Logout** (`POST /api/logout`): mencabut (`delete()`) token yang sedang digunakan.

### 2.2 Otorisasi
Otorisasi diterapkan secara berlapis (*defense in depth*):
1. **Token Abilities (`abilities:...`)**: menggunakan middleware `Laravel\Sanctum\Http\Middleware\CheckAbilities` yang didaftarkan di `bootstrap/app.php`.
2. **Role & Resource Ownership**: menggunakan `App\Support\ProductOwnership::allows()` dan `App\Trait\EnsureProductOwnerTrait`. Hanya pemilik produk (`user_id === $user->id`) atau pengguna dengan peran `admin` yang diizinkan mengubah/menghapus produk maupun memperbarui status pesanan produknya.

| Mode Login | Role Umum | Token Abilities yang Diberikan | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| `read` | Tamu/Peninjau | `products:read`, `orders:read` | Hanya membaca katalog produk & riwayat pesanan |
| `buyer` | `pembeli` | `products:read`, `orders:read`, `orders:create` | Membaca produk dan membuat pesanan pembelian |
| `edit` | `petani` | `products:read`, `products:update` | Membaca dan memperbarui produk milik sendiri |
| `delete` | `petani` | `products:read`, `products:delete` | Membaca dan menghapus produk milik sendiri |
| `manage` | `petani` / `admin` | `products:read`, `products:create`, `products:update`, `products:delete`, `orders:read`, `orders:create`, `orders:update` | Akses penuh manajemen produk dan pesanan |

### 2.3 CRUD (Create, Read, Update, Delete)
Seluruh endpoint CRUD untuk tema **alat pertanian** (`alat_pertanian`) dan **hasil pertanian** (`hasil_pertanian`) tersedia pada `routes/api.php`:

| Method | Endpoint | Middleware | Controller | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | `AuthController@register` | Registrasi akun baru |
| `POST` | `/api/login` | Public | `AuthController@login` | Login & generate Bearer token |
| `POST` | `/api/logout` | `auth:sanctum` | `AuthController@logout` | Revoke token aktif |
| `GET` | `/api/profile` | `auth:sanctum` | `AuthController@profile` | Profil pengguna & abilities |
| `GET` | `/api/catalog` | Public | `ProductController@browse` | Pratinjau katalog publik untuk UI |
| `GET` | `/api/products` | `auth:sanctum`, `abilities:products:read` | `ProductController@browse` | Daftar produk + filter `category` & `search` |
| `GET` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:read` | `ProductController@read` | Detail satu produk |
| `POST` | `/api/products` | `auth:sanctum`, `abilities:products:create` | `ProductController@add` | Tambah alat/hasil pertanian baru |
| `PUT` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:update` | `ProductController@edit` | Ubah data produk (Owner/Admin) |
| `DELETE` | `/api/products/{id}` | `auth:sanctum`, `abilities:products:delete` | `ProductController@delete` | Hapus produk (Owner/Admin) |
| `GET` | `/api/orders` | `auth:sanctum`, `abilities:orders:read` | `OrderController@index` | Daftar pesanan pembeli/penjual/admin |
| `POST` | `/api/orders` | `auth:sanctum`, `abilities:orders:create` | `OrderController@store` | Buat pesanan & kurangi stok atomik |
| `PATCH` | `/api/orders/{id}/status` | `auth:sanctum`, `abilities:orders:update` | `OrderController@updateStatus` | Ubah status pesanan (Penjual/Admin) |

### 2.4 Validation
Validasi input dipisahkan ke dalam kelas **Form Request** agar controller tetap bersih dan konsisten mengembalikan HTTP `422 Unprocessable Entity` beserta pesan error terstruktur:

| Form Request | Field | Aturan Validasi |
| :--- | :--- | :--- |
| `StoreProductRequest` | `name` | `required \| string \| min:3 \| max:150` |
| `StoreProductRequest` | `category` | `required \| in:alat_pertanian,hasil_pertanian` |
| `StoreProductRequest` | `price` | `required \| integer \| min:100` |
| `StoreProductRequest` | `stock` | `required \| integer \| min:0` |
| `StoreProductRequest` | `unit` | `required \| string \| max:30` |
| `StoreProductRequest` | `condition` | `nullable \| in:baru,bekas,segar,olahan` |
| `UpdateProductRequest` | *(parsial)* | Aturan `sometimes \| required` untuk update parsial |
| `StoreOrderRequest` | `product_id` | `required \| integer \| exists:products,id` |
| `StoreOrderRequest` | `quantity` | `required \| integer \| min:1` + cek kecukupan stok |
| `StoreOrderRequest` | `shipping_address` | `required \| string \| min:5 \| max:255` |
| `UpdateOrderStatusRequest` | `status` | `required \| in:pending,paid,shipped,completed,cancelled` |

### 2.5 Integration Testing
Pengujian integrasi (*Feature Tests*) ditulis menggunakan **Pest** pada `tests/Feature/Api/` dengan `LazilyRefreshDatabase`:

| File Test | Cakupan Pengujian |
| :--- | :--- |
| `tests/Feature/Api/AuthTest.php` | Registrasi berhasil & gagal validasi (422), login dengan mode abilities, kredensial salah, akses `/api/profile` (401 vs 200), dan logout |
| `tests/Feature/Api/ProductCrudTest.php` | Proteksi `401 Unauthorized`, penolakan `403 Forbidden` tanpa ability atau bukan pemilik, CRUD lengkap, filter kategori, error validasi 422, dan hak akses `admin` |
| `tests/Feature/Api/OrderTest.php` | Pembuatan pesanan dengan kalkulasi `total_price` dan pengurangan stok otomatis, penolakan jika stok kurang (422), serta otorisasi ubah status pesanan |

### 2.6 Unit Testing
Pengujian unit (*Unit Tests*) menguji logika bisnis murni tanpa ketergantungan HTTP/database pada `tests/Unit/`:

| File Test | Kelas yang Diuji | Skenario |
| :--- | :--- | :--- |
| `tests/Unit/ProductOwnershipTest.php` | `App\Support\ProductOwnership` | Verifikasi pemilik produk, pengguna lain, pembeli, null owner, dan hak akses `admin` |
| `tests/Unit/OrderCalculatorTest.php` | `App\Support\OrderCalculator` | Perhitungan total harga pesanan, exception untuk harga negatif / jumlah <= 0, serta pengecekan kecukupan stok |

Hasil eksekusi `php artisan test`:
- **Total**: 32 passed (76 assertions).

---

## 3. Antarmuka Web Sederhana (UI)

Antarmuka web berada di `resources/views/welcome.blade.php` menggunakan desain **Liquid Glass** dengan latar belakang terasering sawah (`public/images/terrace-bg.jpg`), container kaca membulat, filter kategori dengan animasi *sliding* (`Semua Produk`, `Alat Pertanian`, `Hasil Pertanian`), serta kartu produk yang dapat diklik untuk melihat detail, membeli, menambah, mengubah, atau menghapus produk langsung melalui REST API.

---

## 4. Cara Menjalankan Project

```bash
# 1. Install dependensi PHP
composer install

# 2. Salin environment dan generate key
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi dan seeder akun + produk contoh
php artisan migrate:fresh --seed

# 4. Jalankan seluruh unit & integration test
php artisan test

# 5. Jalankan server lokal untuk membuka UI
php artisan serve
```

Akun demo bawaan seeder (password: `password123`):
- **Petani / Penjual**: `petani@tani.id`
- **Pembeli**: `pembeli@tani.id`
- **Admin**: `admin@tani.id`
