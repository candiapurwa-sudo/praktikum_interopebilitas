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
            ]
        );

        $pembeli = User::firstOrCreate(
            ['email' => 'pembeli@tani.id'],
            [
                'name' => 'Ibu Sari (Pembeli)',
                'password' => Hash::make('password123'),
                'role' => 'pembeli',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@tani.id'],
            [
                'name' => 'Admin TaniNiaga',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        if (Product::count() === 0) {
            $items = [
                [
                    'user_id' => $petani->id,
                    'name' => 'Traktor Tangan Mini Quick G1000',
                    'category' => Product::CATEGORY_ALAT,
                    'description' => 'Traktor tangan diesel 8.5 HP siap pakai untuk lahan sawah maupun tegalan.',
                    'price' => 14500000,
                    'stock' => 4,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Subang, Jawa Barat',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Sprayer Elektrik 16 Liter',
                    'category' => Product::CATEGORY_ALAT,
                    'description' => 'Tangki semprot hama baterai lithium tahan hingga 6 jam pemakaian.',
                    'price' => 580000,
                    'stock' => 18,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Karawang, Jawa Barat',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Mesin Perontok Padi Power Thresher',
                    'category' => Product::CATEGORY_ALAT,
                    'description' => 'Kapasitas perontokan 600 kg/jam, rangka baja tebal dan hemat bahan bakar.',
                    'price' => 7200000,
                    'stock' => 3,
                    'unit' => 'unit',
                    'condition' => 'baru',
                    'location' => 'Lamongan, Jawa Timur',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Beras Pandan Wangi Organik',
                    'category' => Product::CATEGORY_HASIL,
                    'description' => 'Hasil panen petani lokal tanpa pestisida kimia, pulen dan harum alami.',
                    'price' => 18500,
                    'stock' => 250,
                    'unit' => 'kg',
                    'condition' => 'segar',
                    'location' => 'Cianjur, Jawa Barat',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Jagung Pipil Kering Kualitas Super',
                    'category' => Product::CATEGORY_HASIL,
                    'description' => 'Kadar air 14%, cocok untuk pakan ternak maupun industri pangan.',
                    'price' => 6500,
                    'stock' => 500,
                    'unit' => 'kg',
                    'condition' => 'olahan',
                    'location' => 'Grobogan, Jawa Tengah',
                ],
                [
                    'user_id' => $petani->id,
                    'name' => 'Cabai Merah Keriting Panen Pagi',
                    'category' => Product::CATEGORY_HASIL,
                    'description' => 'Dipetik langsung dari kebun dataran tinggi, segar dan tahan kirim.',
                    'price' => 42000,
                    'stock' => 75,
                    'unit' => 'kg',
                    'condition' => 'segar',
                    'location' => 'Garut, Jawa Barat',
                ],
            ];

            foreach ($items as $item) {
                Product::create($item);
            }
        }
    }
}
