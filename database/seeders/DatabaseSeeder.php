<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $petani = User::firstOrCreate(
            ['email' => 'petani@tani.id'],
            [
                'name' => 'Pak Budi (Petani & Distributor)',
                'password' => Hash::make('password123'),
                'role' => 'petani',
                'phone' => '0812-3456-7890',
                'address' => 'Jl. Raya Subang No. 45, Jawa Barat',
            ]
        );

        User::firstOrCreate(
            ['email' => 'pembeli@tani.id'],
            [
                'name' => 'Ibu Sari (Pembeli)',
                'password' => Hash::make('password123'),
                'role' => 'pembeli',
                'phone' => '0813-9876-5432',
                'address' => 'Jl. Merdeka No. 10, Bandung',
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
            ]
        );

        if (Product::count() === 0) {
            $items = [
                [
                    'user_id' => $petani->id,
                    'name' => 'Traktor Tangan Mini Quick G1000',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'traktor',
                    'description' => 'Traktor tangan diesel 8.5 HP siap pakai untuk lahan sawah maupun tegalan.',
                    'price' => 14500000,
                    'original_price' => 15800000,
                    'stock' => 4,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Subang, Jawa Barat',
                    'image' => '/images/products/traktor-mini.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Sprayer Elektrik 16 Liter',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'sprayer',
                    'description' => 'Tangki semprot hama baterai lithium tahan hingga 6 jam pemakaian.',
                    'price' => 580000,
                    'stock' => 18,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Karawang, Jawa Barat',
                    'image' => '/images/products/sprayer-elektrik.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Mesin Perontok Padi Power Thresher',
                    'category' => Product::CATEGORY_ALAT,
                    'subcategory' => 'mesin_panen',
                    'description' => 'Kapasitas perontokan 600 kg/jam, rangka baja tebal dan hemat bahan bakar.',
                    'price' => 7200000,
                    'stock' => 3,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Lamongan, Jawa Timur',
                    'image' => '/images/products/perontok-padi.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Beras Pandan Wangi Organik',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'padi_beras',
                    'description' => 'Hasil panen petani lokal tanpa pestisida kimia, pulen dan harum alami.',
                    'price' => 18500,
                    'original_price' => 21000,
                    'stock' => 250,
                    'unit' => 'kg',
                    'condition' => 'segar',
                    'location' => 'Cianjur, Jawa Barat',
                    'image' => '/images/products/beras-organik.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Jagung Pipil Kering Kualitas Super',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'palawija',
                    'description' => 'Kadar air 14%, cocok untuk pakan ternak maupun industri pangan.',
                    'price' => 6500,
                    'stock' => 500,
                    'unit' => 'kg',
                    'condition' => 'olahan',
                    'location' => 'Grobogan, Jawa Tengah',
                    'image' => '/images/products/jagung-pipil.jpg',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Cabai Merah Keriting Panen Pagi',
                    'category' => Product::CATEGORY_HASIL,
                    'subcategory' => 'sayuran',
                    'description' => 'Dipetik langsung dari kebun dataran tinggi, segar dan tahan kirim.',
                    'price' => 42000,
                    'stock' => 75,
                    'unit' => 'kg',
                    'condition' => 'segar',
                    'location' => 'Garut, Jawa Barat',
                    'image' => '/images/products/cabai-merah.jpg',
                ],
            ];

            foreach ($items as $item) {
                Product::create($item);
            }
        }
    }
}
