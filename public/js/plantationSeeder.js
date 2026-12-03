/**
 * Programmatic Plantation Catalog Seeder Engine (500 Unique Products)
 * SKUs: TN-PKB-0501 through TN-PKB-1000
 * - 300 Komoditas Hasil Perkebunan & Agroindustri
 * - 200 Alat Berat, Mesin Pengolahan & Peralatan Panen Perkebunan
 */
window.generatePlantationCatalog = function () {
    const stores = [
        { id: 201, name: 'PT Agro Sawit Riau', province: 'Riau', city: 'Pekanbaru', rating: 4.9, verified: true },
        { id: 202, name: 'Koperasi Tani Jambi', province: 'Jambi', city: 'Muaro Jambi', rating: 4.8, verified: true },
        { id: 203, name: 'Perkebunan Deli Mandiri', province: 'Sumatera Utara', city: 'Medan', rating: 4.9, verified: true },
        { id: 204, name: 'Sriwijaya Karet & Sawit', province: 'Sumatera Selatan', city: 'Palembang', rating: 4.7, verified: true },
        { id: 205, name: 'Lampung Robusta Center', province: 'Lampung', city: 'Bandar Lampung', rating: 4.8, verified: true },
        { id: 206, name: 'Kalbar Agro Borneo', province: 'Kalimantan Barat', city: 'Pontianak', rating: 4.7, verified: true },
        { id: 207, name: 'Kalteng Palm & Rubber', province: 'Kalimantan Tengah', city: 'Sampit', rating: 4.6, verified: true },
        { id: 208, name: 'Kaltim BioMassa Kebun', province: 'Kalimantan Timur', city: 'Samarinda', rating: 4.8, verified: true },
        { id: 209, name: 'Sulteng Kakao Nusantara', province: 'Sulawesi Tengah', city: 'Palu', rating: 4.9, verified: true },
        { id: 210, name: 'Toraja Highland Roastery', province: 'Sulawesi Selatan', city: 'Tana Toraja', rating: 5.0, verified: true },
        { id: 211, name: 'Gayo Specialty Export', province: 'Aceh', city: 'Takengon', rating: 4.9, verified: true },
        { id: 212, name: 'Ijen Raung Estate', province: 'Jawa Timur', city: 'Banyuwangi', rating: 4.8, verified: true },
        { id: 213, name: 'Bangka Lada Putih Hub', province: 'Lampung', city: 'Metro', rating: 4.7, verified: true },
        { id: 214, name: 'Jember Tembakau Besuki', province: 'Jawa Timur', city: 'Jember', rating: 4.8, verified: true },
        { id: 215, name: 'Surya Alat Kebun Riau', province: 'Riau', city: 'Dumai', rating: 4.9, verified: true },
    ];

    const groups = [
        // 1. Komoditas Hasil Perkebunan (300)
        {
            count: 60,
            category: 'hasil_perkebunan',
            subcategory: 'sawit_karet',
            shipping: 'dump_fuso',
            unit: 'ton',
            names: ['TBS Sawit Varietas Tenera', 'TBS Sawit Varietas Dura', 'Inti Sawit (Palm Kernel)', 'Crude Palm Oil (CPO) Drum', 'Bungkil Inti Sawit (PKE)', 'Cangkang Sawit Biomassa'],
            grades: ['Grade A Ekspor', 'Sortasi Pabrik', 'Curah Partai Besar', 'Kalori Tinggi 4200 kcal'],
            images: ['/images/products/jagung-pipil.jpg', '/images/products/beras-organik.jpg'],
            minPrice: 950000,
            maxPrice: 13500000,
            weightRange: [200, 1000],
            perishableShort: true, // TBS < 48h ALB risk
        },
        {
            count: 70,
            category: 'hasil_perkebunan',
            subcategory: 'kopi_kakao',
            shipping: 'kargo_udara',
            unit: 'kg',
            names: ['Green Bean Kopi Arabika Gayo', 'Green Bean Kopi Arabika Toraja', 'Green Bean Kopi Arabika Kintamani', 'Green Bean Kopi Arabika Ijen', 'Green Bean Robusta Lampung', 'Green Bean Robusta Temanggung', 'Kopi Luwak Liar Asli', 'Biji Kakao Fermentasi Grade AA', 'Kakao Nib & Bubuk Murni'],
            grades: ['Specialty Moisture 11%', 'Grade 1 Ekspor Moisture 12%', 'Fermentasi Penuh', 'Natural Process'],
            images: ['/images/products/kopi-gayo.jpg', '/images/products/jagung-pipil.jpg'],
            minPrice: 48000,
            maxPrice: 450000,
            weightRange: [1, 50],
            moistureRange: [10, 13],
            dryShelfDays: 240,
        },
        {
            count: 40,
            category: 'hasil_perkebunan',
            subcategory: 'sawit_karet',
            shipping: 'dump_fuso',
            unit: 'kg',
            names: ['Lateks Cair Pekat DRC 60%', 'Bokar Slab Karet Rakyat', 'Bokar Lump Karet Bersih', 'Sheet Karet Asap (RSS 1)', 'Getah Pinus Murni', 'Damar Mata Kucing'],
            grades: ['Kadar Karet Kering Tinggi', 'Standar Pabrik Crumb', 'RSS Grade 1', 'Bersih Bebas Tatal'],
            images: ['/images/products/pupuk-hayati.jpg', '/images/products/pupuk-npk.jpg'],
            minPrice: 14000,
            maxPrice: 45000,
            weightRange: [25, 200],
            perishableShort: true,
        },
        {
            count: 45,
            category: 'hasil_perkebunan',
            subcategory: 'teh_tebu_tembakau',
            shipping: 'reguler_instan',
            unit: 'kg',
            names: ['Pucuk Teh Segar Petik Halus', 'Teh Hijau Curah Pabrik', 'Teh Hitam Orthodox Curah', 'Tebu Giling Segar Rendemen Tinggi', 'Molases Tetes Tebu Murni', 'Daun Tembakau Rajangan Virginia', 'Daun Tembakau Besuki & Kasturi'],
            grades: ['Petik Pagi Segar', 'Curah Industri 25kg', 'Aroma Khas Kering', 'Brix 82% Murni'],
            images: ['/images/products/pupuk-hayati.jpg', '/images/products/bawang-merah.jpg'],
            minPrice: 8000,
            maxPrice: 165000,
            weightRange: [5, 100],
            perishableShort: true,
        },
        {
            count: 85,
            category: 'hasil_perkebunan',
            subcategory: 'kelapa_rempah',
            shipping: 'kargo_udara',
            unit: 'kg',
            names: ['Kopra Putih Kadar Air 5%', 'Kopra Asap Kualitas Ekspor', 'Kelapa Bulat Tua Kupas', 'Cocopeat Blok Low EC', 'Cengkeh Kering Lalang', 'Lada Putih Muntok Asli', 'Lada Hitam Lampung', 'Pala & Fuli Kering', 'Vanili Polong Kering Gourmet', 'Kayu Manis Cassia AA', 'Kapulaga & Pinang Belah Kering'],
            grades: ['Gourmet Moisture 12%', 'Grade A Ekspor', 'Kering Matahari', 'Bebas Jamur'],
            images: ['/images/products/bawang-merah.jpg', '/images/products/cabai-merah.jpg', '/images/products/kopi-gayo.jpg'],
            minPrice: 12000,
            maxPrice: 1450000,
            weightRange: [1, 50],
            moistureRange: [5, 12],
            dryShelfDays: 300,
        },
        // 2. Alat Berat, Mesin & Peralatan Perkebunan (200)
        {
            count: 65,
            category: 'alat_perkebunan',
            subcategory: 'alat_panen_kebun',
            shipping: 'kargo_truk',
            unit: 'unit',
            names: ['Egrek Sawit Carbon Fiber Teleskopik', 'Egrek Sawit Aluminium 12m', 'Dodos Sawit Baja Per', 'Kampak & Gancu Sawit Heavy Duty', 'Angkong Gerobak Sawit Roda Mati', 'Pisau Sadap Karet Baja Asli', 'Mangkuk Sadap Lateks & Talang', 'Mini Dumper Motor Roda Tiga TBS'],
            grades: ['Teleskopik 10m-14m', 'Baja Per Tempa', 'Kapasitas 300 Kg', 'Anti Karat'],
            images: ['/images/products/traktor-mini.jpg', '/images/products/combine-harvester.jpg'],
            minPrice: 35000,
            maxPrice: 28500000,
            weightRange: [1, 320],
        },
        {
            count: 65,
            category: 'alat_perkebunan',
            subcategory: 'mesin_pascapanen',
            shipping: 'kargo_truk',
            unit: 'unit',
            names: ['Mesin Pulper Pengupas Kopi Basah', 'Mesin Huller Kopi Kering', 'Mesin Roaster Kopi Artisan', 'Box Fermentasi Kakao Kayu Ekspor', 'Mesin Pengupas Sabut Kelapa', 'Mesin Pemeras Santan Industri', 'Moisture Meter Biji Kopi & Kakao'],
            grades: ['Kapasitas 150 kg/jam', 'Roaster 5kg-30kg', 'Stainless Food Grade', 'Akurasi ±0.5%'],
            images: ['/images/products/perontok-padi.jpg', '/images/products/transplanter-padi.jpg'],
            minPrice: 1450000,
            maxPrice: 46000000,
            weightRange: [3, 280],
        },
        {
            count: 70,
            category: 'alat_perkebunan',
            subcategory: 'pemeliharaan_kebun',
            shipping: 'kargo_truk',
            unit: 'unit',
            names: ['Chainsaw Gergaji Mesin Penebang', 'Mesin Babat Rumput Brush Cutter', 'Alat Pemangkas Pucuk Teh (Tea Harvester)', 'Earth Auger Bor Tanah Lubang Tanam', 'Mist Blower Sprayer Kebun Jarak Jauh', 'Gunting Pangkas Dahan Tinggi'],
            grades: ['Bar 22 Inch', '4-Tak Hemat BBM', 'Jangkauan 16 Meter', 'Mata Bor 200mm'],
            images: ['/images/products/cultivator-mini.jpg', '/images/products/drone-pertanian.jpg', '/images/products/pompa-alkon.jpg'],
            minPrice: 185000,
            maxPrice: 9800000,
            weightRange: [2, 24],
        },
    ];

    const nowMs = Date.now();
    const list = [];
    let seq = 501;

    groups.forEach(group => {
        for (let i = 0; i < group.count; i++) {
            const store = stores[(seq + i) % stores.length];
            const name = group.names[i % group.names.length];
            const grade = group.grades[(i * 3 + seq) % group.grades.length];
            const ratio = ((i * 29 + seq * 17) % 100) / 100;
            const rawPrice = Math.round((group.minPrice + (group.maxPrice - group.minPrice) * ratio) / 500) * 500;
            const isFlash = (seq % 15 === 0);
            const originalPrice = isFlash ? Math.round(rawPrice * 1.15 / 500) * 500 : null;
            const sku = `TN-PKB-${String(seq).padStart(4, '0')}`;

            let harvestDate = null;
            let shelfLifeDays = null;
            let expiryDate = null;
            let storageCondition = null;
            let batchCode = null;
            let moistureContent = null;

            if (group.perishableShort) {
                const isTbsOrTea = name.includes('TBS') || name.includes('Pucuk Teh') || name.includes('Lateks');
                shelfLifeDays = isTbsOrTea ? 2 : 14;
                storageCondition = isTbsOrTea ? 'suhu_ruang' : 'gudang_kering';
                let remHours;
                if (i % 6 === 0) remHours = 12 + (i % 30); // Kritis < 48h
                else if (i % 4 === 0) remHours = 100 + (i % 48); // Waspada 4-7d
                else remHours = 192 + ((i * 11) % 240); // Aman
                const expMs = nowMs + remHours * 3600 * 1000;
                harvestDate = new Date(expMs - shelfLifeDays * 86400000).toISOString();
                expiryDate = new Date(expMs).toISOString();
                batchCode = `PKB-${String(seq).padStart(4, '0')}`;
            } else if (group.dryShelfDays) {
                shelfLifeDays = group.dryShelfDays;
                storageCondition = 'gudang_kering';
                moistureContent = group.moistureRange[0] + (seq % (group.moistureRange[1] - group.moistureRange[0] + 1));
                const expMs = nowMs + (140 + (i % 120)) * 86400000;
                harvestDate = new Date(expMs - shelfLifeDays * 86400000).toISOString();
                expiryDate = new Date(expMs).toISOString();
                batchCode = `PKB-${String(seq).padStart(4, '0')}`;
            }

            const isBulkTon = group.shipping === 'dump_fuso';
            list.push({
                id: 20000 + seq,
                sku,
                user_id: store.id,
                name: `${name} (${grade})`,
                category: group.category,
                subcategory: group.subcategory,
                description: `${name} — ${grade}${moistureContent ? `, Kadar Air ${moistureContent}%` : ''}. Pasokan langsung dari ${store.name}, ${store.city}.`,
                price: rawPrice,
                original_price: originalPrice,
                discount_percent: originalPrice ? Math.round(((originalPrice - rawPrice) / originalPrice) * 100) : 0,
                stock: 5 + ((seq * 5) % 180),
                sold_count: 4 + ((seq * 9) % 260),
                unit: group.unit,
                condition: group.category === 'alat_perkebunan' ? 'baru' : (group.perishableShort ? 'segar' : 'olahan'),
                location: `${store.city}, ${store.province}`,
                province: store.province,
                shipping_type: group.shipping,
                weight_kg: group.weightRange[0] + (seq % (group.weightRange[1] - group.weightRange[0] + 1)),
                variants: isBulkTon ? ['Partai 1 Ton', 'Armada Fuso 8 Ton', 'Kontainer 20ft'] : [grade, 'Paket Grosir Mitra'],
                wholesale_tiers: [
                    { min_qty: 5, price: Math.round(rawPrice * 0.94 / 500) * 500 },
                    { min_qty: 20, price: Math.round(rawPrice * 0.88 / 500) * 500 },
                ],
                is_flash_sale: isFlash,
                flash_sale_end: isFlash ? new Date(nowMs + 16 * 3600 * 1000).toISOString() : null,
                harvest_date: harvestDate,
                shelf_life_days: shelfLifeDays,
                expiry_date: expiryDate,
                storage_condition: storageCondition,
                batch_code: batchCode,
                moisture_content: moistureContent,
                image: resolveProductImage({ name, subcategory: group.subcategory, category: group.category }),
                average_rating: store.rating,
                reviews_count: 6 + (seq % 38),
                seller: {
                    id: store.id,
                    name: store.name,
                    role: 'petani',
                    store_name: store.name,
                    store_verified: store.verified,
                },
                is_procedural: true,
            });
            seq++;
        }
    });

    return list;
};
