<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\LedgerEntry;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Voucher;
use App\Support\CommissionCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $petani = User::firstOrCreate(
            ['email' => 'petani@tani.id'],
            [
                'name' => 'Pak Budi (Distributor & Petani)',
                'password' => Hash::make('password123'),
                'role' => 'petani',
                'phone' => '0812-3456-7890',
                'address' => 'Jl. Raya Subang No. 45, Jawa Barat',
                'store_name' => 'AgroTani Nusantara Official',
                'store_verified' => true,
                'kyc_status' => 'verified',
                'paylater_limit' => 50000000,
                'email_verified_at' => now(),
            ]
        );

        $poktan = User::firstOrCreate(
            ['email' => 'poktan@tani.id'],
            [
                'name' => 'Kelompok Tani Harapan Jaya',
                'password' => Hash::make('password123'),
                'role' => 'petani',
                'phone' => '0812-8888-7766',
                'address' => 'Desa Ciherang, Cianjur, Jawa Barat',
                'store_name' => 'Poktan Harapan Jaya',
                'store_verified' => true,
                'kyc_status' => 'verified',
                'paylater_limit' => 25000000,
                'email_verified_at' => now(),
            ]
        );

        $pembeli = User::firstOrCreate(
            ['email' => 'pembeli@tani.id'],
            [
                'name' => 'Ibu Sari (Pembeli)',
                'password' => Hash::make('password123'),
                'role' => 'pembeli',
                'phone' => '0813-9876-5432',
                'address' => 'Jl. Merdeka No. 10, Bandung',
                'kyc_status' => 'verified',
                'paylater_limit' => 25000000,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@tani.id'],
            [
                'name' => 'Admin TaniNiaga',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '0800-111-2222',
                'address' => 'Kantor Pusat TaniNiaga, Jakarta',
                'kyc_status' => 'verified',
                'email_verified_at' => now(),
            ]
        );

        if (UserAddress::count() === 0) {
            UserAddress::create([
                'user_id' => $pembeli->id,
                'label' => 'Rumah Bandung',
                'recipient_name' => 'Ibu Sari',
                'phone' => '0813-9876-5432',
                'province' => 'Jawa Barat',
                'address' => 'Jl. Merdeka No. 10, Bandung',
                'latitude' => -6.917464,
                'longitude' => 107.619123,
                'is_default' => true,
            ]);
            UserAddress::create([
                'user_id' => $pembeli->id,
                'label' => 'Gudang Pengepul Garut',
                'recipient_name' => 'Pak Anton (Gudang)',
                'phone' => '0812-2233-4455',
                'province' => 'Jawa Barat',
                'address' => 'Jl. Raya Garut-Tasik Km. 12, Garut',
                'latitude' => -7.227906,
                'longitude' => 107.908699,
                'is_default' => false,
            ]);
        }

        if (Voucher::count() === 0) {
            Voucher::create([
                'code' => 'PANENRAYA10',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'min_purchase' => 100000,
                'max_discount' => 250000,
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ]);
            Voucher::create([
                'code' => 'TANIGROSIR50',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'min_purchase' => 500000,
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ]);
        }

        if (Product::count() === 0) {
            $flashEnd = now()->addHours(18);
            $items = [
                [
                    'user_id' => $petani->id,
                    'name' => 'Traktor Tangan Mini Quick G1000 Boxer',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'alat_berat',
                    'description' => 'Traktor tangan diesel 8.5 HP siap pakai untuk lahan sawah maupun tegalan, dilengkapi roda besi & bajak singkal.',
                    'price' => 14500000,
                    'original_price' => 15800000,
                    'stock' => 4,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Subang, Jawa Barat',
                    'province' => 'Jawa Barat',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 185,
                    'variants' => ['8.5 HP Standard', '10.5 HP Pro + Rotary'],
                    'wholesale_tiers' => [['min_qty' => 2, 'price' => 13900000], ['min_qty' => 4, 'price' => 13400000]],
                    'is_flash_sale' => true,
                    'flash_sale_end' => $flashEnd,
                    'image' => '/images/products/traktor-mini.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Mesin Perontok Padi Power Thresher',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'mesin_panen',
                    'description' => 'Kapasitas perontokan 600 kg/jam, rangka baja tebal, hemat bahan bakar, gabah bersih hingga 98%.',
                    'price' => 7200000,
                    'original_price' => 7900000,
                    'stock' => 5,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Lamongan, Jawa Timur',
                    'province' => 'Jawa Timur',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 120,
                    'variants' => ['Diesel 7 HP', 'Bensin 6.5 HP'],
                    'wholesale_tiers' => [['min_qty' => 3, 'price' => 6850000]],
                    'image' => '/images/products/perontok-padi.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Sprayer Elektrik 16 Liter Baterai Lithium',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'irigasi',
                    'description' => 'Tangki semprot hama baterai lithium tahan hingga 6 jam pemakaian, nozel kuningan 4 mode.',
                    'price' => 580000,
                    'original_price' => 650000,
                    'stock' => 24,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Karawang, Jawa Barat',
                    'province' => 'Jawa Barat',
                    'shipping_type' => 'reguler_instan',
                    'weight_kg' => 5,
                    'variants' => ['16L Lithium', '20L Dual Pump'],
                    'wholesale_tiers' => [['min_qty' => 5, 'price' => 540000], ['min_qty' => 10, 'price' => 510000]],
                    'is_flash_sale' => true,
                    'flash_sale_end' => $flashEnd,
                    'image' => '/images/products/sprayer-elektrik.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Pompa Air Irigasi Alkon 3 Inch Honda GX160',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'irigasi',
                    'description' => 'Pompa hisap sawah debit tinggi 1.100 L/menit, cocok untuk pengairan musim kemarau.',
                    'price' => 3450000,
                    'stock' => 9,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Indramayu, Jawa Barat',
                    'province' => 'Jawa Barat',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 28,
                    'variants' => ['2 Inch', '3 Inch'],
                    'wholesale_tiers' => [['min_qty' => 3, 'price' => 3250000]],
                    'image' => '/images/products/sprayer-elektrik.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Cultivator Mini Penggembur Tanah Lahan Kering',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'alat_berat',
                    'description' => 'Mesin penggembur tanah kebun & hortikultura, lebar garap 60 cm, ringan dan lincah.',
                    'price' => 6800000,
                    'stock' => 6,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Sleman, DI Yogyakarta',
                    'province' => 'DI Yogyakarta',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 65,
                    'variants' => ['Lebar 60cm', 'Lebar 80cm'],
                    'image' => '/images/products/traktor-mini.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Mesin Tanam Padi Transplanter 4 Baris',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'mesin_panen',
                    'description' => 'Mempercepat tanam bibit padi hingga 1 hektar dalam 4 jam, jarak tanam presisi.',
                    'price' => 19500000,
                    'original_price' => 21000000,
                    'stock' => 2,
                    'unit' => 'unit',
                    'condition' => 'bekas',
                    'location' => 'Ngawi, Jawa Timur',
                    'province' => 'Jawa Timur',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 170,
                    'image' => '/images/products/perontok-padi.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Pupuk NPK Mutiara 16-16-16 Karung 50 Kg',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'pupuk_pestisida',
                    'description' => 'Pupuk majemuk seimbang untuk fase vegetatif dan generatif semua tanaman pangan.',
                    'price' => 780000,
                    'stock' => 60,
                    'unit' => 'karung',
                    'condition' => 'baru',
                    'location' => 'Gresik, Jawa Timur',
                    'province' => 'Jawa Timur',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 50,
                    'variants' => ['Karung 25kg', 'Karung 50kg'],
                    'wholesale_tiers' => [['min_qty' => 10, 'price' => 740000], ['min_qty' => 25, 'price' => 710000]],
                    'image' => '/images/products/beras-organik.jpg',
                ],
                [
                    'user_id' => $poktan->id,
                    'name' => 'Benih Padi Unggul Inpari 32 Bersertifikat',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'benih',
                    'description' => 'Benih padi tahan hama wereng dan hawar daun, potensi hasil hingga 8.4 ton/ha.',
                    'price' => 72000,
                    'original_price' => 85000,
                    'stock' => 120,
                    'unit' => 'pack 5kg',
                    'condition' => 'baru',
                    'location' => 'Subang, Jawa Barat',
                    'province' => 'Jawa Barat',
                    'shipping_type' => 'reguler_instan',
                    'weight_kg' => 5,
                    'variants' => ['Pack 5kg', 'Karung 25kg'],
                    'wholesale_tiers' => [['min_qty' => 10, 'price' => 68000], ['min_qty' => 20, 'price' => 65000]],
                    'is_flash_sale' => true,
                    'flash_sale_end' => $flashEnd,
                    'image' => '/images/products/beras-organik.jpg',
                ],
                [
                    'user_id' => $poktan->id,
                    'name' => 'Beras Pandan Wangi Organik Grade A',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'beras_palawija',
                    'description' => 'Hasil panen petani lokal tanpa pestisida kimia, pulen, dan harum alami khas Cianjur.',
                    'price' => 18500,
                    'original_price' => 21000,
                    'stock' => 300,
                    'unit' => 'kg',
                    'condition' => 'segar',
                    'location' => 'Cianjur, Jawa Barat',
                    'province' => 'Jawa Barat',
                    'shipping_type' => 'reguler_instan',
                    'weight_kg' => 1,
                    'variants' => ['Kemasan 5kg', 'Karung 25kg', 'Karung 50kg'],
                    'wholesale_tiers' => [['min_qty' => 25, 'price' => 17500], ['min_qty' => 100, 'price' => 16500]],
                    'is_flash_sale' => true,
                    'flash_sale_end' => $flashEnd,
                    'image' => '/images/products/beras-organik.jpg',
                ],
                [
                    'user_id' => $poktan->id,
                    'name' => 'Jagung Pipil Kering Kualitas Super Kadar Air 14%',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'beras_palawija',
                    'description' => 'Jagung pipil kuning bersih kadar air 14%, cocok untuk pakan ternak maupun industri pangan.',
                    'price' => 6500,
                    'stock' => 800,
                    'unit' => 'kg',
                    'condition' => 'olahan',
                    'location' => 'Grobogan, Jawa Tengah',
                    'province' => 'Jawa Tengah',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 1,
                    'variants' => ['Karung 50kg', 'Partai 1 Ton'],
                    'wholesale_tiers' => [['min_qty' => 100, 'price' => 6100], ['min_qty' => 500, 'price' => 5800]],
                    'image' => '/images/products/jagung-pipil.jpg',
                ],
                [
                    'user_id' => $poktan->id,
                    'name' => 'Cabai Merah Keriting Panen Pagi Grade A',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'hortikultura',
                    'description' => 'Dipetik langsung dari kebun dataran tinggi Garut, segar, warna cerah, dan tahan kirim.',
                    'price' => 42000,
                    'original_price' => 48000,
                    'stock' => 95,
                    'unit' => 'kg',
                    'condition' => 'segar',
                    'location' => 'Garut, Jawa Barat',
                    'province' => 'Jawa Barat',
                    'shipping_type' => 'reguler_instan',
                    'weight_kg' => 1,
                    'variants' => ['Grade A', 'Grade B Olahan'],
                    'wholesale_tiers' => [['min_qty' => 10, 'price' => 39500], ['min_qty' => 50, 'price' => 37000]],
                    'image' => '/images/products/cabai-merah.jpg',
                ],
                [
                    'user_id' => $poktan->id,
                    'name' => 'Bawang Merah Brebes Kering Askip Super',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'hortikultura',
                    'description' => 'Umbi besar merata, aroma tajam, sudah melalui proses pengeringan sinar matahari 7 hari.',
                    'price' => 34000,
                    'stock' => 200,
                    'unit' => 'kg',
                    'condition' => 'segar',
                    'location' => 'Brebes, Jawa Tengah',
                    'province' => 'Jawa Tengah',
                    'shipping_type' => 'reguler_instan',
                    'weight_kg' => 1,
                    'variants' => ['Pack 5kg', 'Karung 25kg'],
                    'wholesale_tiers' => [['min_qty' => 25, 'price' => 31500]],
                    'image' => '/images/products/cabai-merah.jpg',
                ],
                [
                    'user_id' => $poktan->id,
                    'name' => 'Pupuk Hayati Cair Trichoderma 1 Liter',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'pupuk_pestisida',
                    'description' => 'Agen hayati pencegah layu fusarium pada cabai, tomat, dan padi.',
                    'price' => 65000,
                    'stock' => 85,
                    'unit' => 'botol',
                    'condition' => 'baru',
                    'location' => 'Malang, Jawa Timur',
                    'province' => 'Jawa Timur',
                    'shipping_type' => 'reguler_instan',
                    'weight_kg' => 1,
                    'wholesale_tiers' => [['min_qty' => 12, 'price' => 58000]],
                    'image' => '/images/products/sprayer-elektrik.jpg',
                ],
                [
                    'user_id' => $poktan->id,
                    'name' => 'Kopi Arabika Gayo Green Bean Specialty',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'hortikultura',
                    'description' => 'Biji kopi mentah proses semi-washed kadar air 12%, siap sangrai untuk roastery.',
                    'price' => 98000,
                    'original_price' => 112000,
                    'stock' => 150,
                    'unit' => 'kg',
                    'condition' => 'olahan',
                    'location' => 'Aceh Tengah, Aceh',
                    'province' => 'Aceh',
                    'shipping_type' => 'kargo_truk',
                    'weight_kg' => 1,
                    'variants' => ['Semi-Washed', 'Natural Process'],
                    'wholesale_tiers' => [['min_qty' => 25, 'price' => 92000], ['min_qty' => 100, 'price' => 86000]],
                    'image' => '/images/products/jagung-pipil.jpg',
                ],
            ];

            $createdProducts = [];
            foreach ($items as $item) {
                $createdProducts[] = Product::create($item);
            }

            // Seed dummy completed orders + reviews + ledger entries + chat RFQ
            $ord1 = Order::create([
                'buyer_id' => $pembeli->id,
                'product_id' => $createdProducts[8]->id,
                'product_name' => $createdProducts[8]->name,
                'unit_price' => 18500,
                'variant_selected' => 'Karung 25kg',
                'quantity' => 10,
                'total_price' => 185000,
                'shipping_cost' => 42000,
                'insurance_cost' => 1000,
                'status' => 'completed',
                'escrow_status' => 'released',
                'shipping_address' => 'Jl. Merdeka No. 10, Bandung',
                'recipient_phone' => '0813-9876-5432',
                'payment_method' => 'qris',
                'courier' => 'Kurir Reguler Tani',
                'tracking_number' => 'TN-202601',
                'completed_at' => now()->subDays(1),
            ]);

            $split1 = CommissionCalculator::split($ord1->total_price, Product::CATEGORY_HASIL);
            LedgerEntry::create([
                'order_id' => $ord1->id,
                'seller_id' => $poktan->id,
                ...$split1,
            ]);

            Review::create([
                'order_id' => $ord1->id,
                'product_id' => $createdProducts[8]->id,
                'user_id' => $pembeli->id,
                'rating' => 5,
                'comment' => 'Berasnya sangat wangi, pulen, dan pengiriman cepat sampai Bandung!',
            ]);

            $ord2 = Order::create([
                'buyer_id' => $pembeli->id,
                'product_id' => $createdProducts[0]->id,
                'product_name' => $createdProducts[0]->name,
                'unit_price' => 14500000,
                'variant_selected' => '8.5 HP Standard',
                'quantity' => 1,
                'total_price' => 14500000,
                'shipping_cost' => 582500,
                'insurance_cost' => 72500,
                'status' => 'shipped',
                'escrow_status' => 'held',
                'shipping_address' => 'Jl. Raya Garut-Tasik Km. 12, Garut',
                'recipient_phone' => '0812-2233-4455',
                'payment_method' => 'va_bank',
                'courier' => 'Ekspedisi Kargo Truk Tani',
                'tracking_number' => 'TRK-884210',
            ]);

            Review::create([
                'order_id' => $ord2->id,
                'product_id' => $createdProducts[2]->id,
                'user_id' => $pembeli->id,
                'rating' => 5,
                'comment' => 'Sprayer elektrik baterai awet, sangat membantu penyemprotan kebun.',
            ]);

            ChatMessage::create([
                'sender_id' => $pembeli->id,
                'receiver_id' => $petani->id,
                'product_id' => $createdProducts[0]->id,
                'offer_price' => 13800000,
                'offer_qty' => 2,
                'offer_status' => 'pending',
                'message' => 'Halo Pak Budi, kalau saya ambil 2 unit Traktor G1000 bisa harga nego Rp 13.800.000/unit?',
            ]);
        }
    }
}
