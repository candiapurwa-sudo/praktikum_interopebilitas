/**
 * Programmatic Agricultural Catalog Seeder Engine (500 Realistic Products)
 * Generates 500 deterministic, unique products across 25 Indonesian agro stores.
 */
window.generateProceduralCatalog = function () {
    const stores = [
        { id: 101, name: 'CV Tani Makmur Subang', province: 'Jawa Barat', city: 'Subang', rating: 4.9, verified: true },
        { id: 102, name: 'Gapoktan Sumber Rezeki', province: 'Jawa Barat', city: 'Karawang', rating: 4.8, verified: true },
        { id: 103, name: 'UD Agro Indramayu', province: 'Jawa Barat', city: 'Indramayu', rating: 4.7, verified: true },
        { id: 104, name: 'Koperasi Bawang Brebes', province: 'Jawa Tengah', city: 'Brebes', rating: 4.9, verified: true },
        { id: 105, name: 'Mitra Tani Kendal', province: 'Jawa Tengah', city: 'Kendal', rating: 4.6, verified: true },
        { id: 106, name: 'Surya Panen Banyuwangi', province: 'Jawa Timur', city: 'Banyuwangi', rating: 4.8, verified: true },
        { id: 107, name: 'Agro Jember Sejahtera', province: 'Jawa Timur', city: 'Jember', rating: 4.7, verified: true },
        { id: 108, name: 'Bintang Mesin Lamongan', province: 'Jawa Timur', city: 'Lamongan', rating: 4.9, verified: true },
        { id: 109, name: 'Hortikultura Malang Raya', province: 'Jawa Timur', city: 'Malang', rating: 4.8, verified: true },
        { id: 110, name: 'Lampung Tengah Agro', province: 'Lampung', city: 'Lampung Tengah', rating: 4.6, verified: true },
        { id: 111, name: 'Deli Serdang Agri', province: 'Sumatera Utara', city: 'Medan', rating: 4.7, verified: true },
        { id: 112, name: 'Celebes Tani Mandiri', province: 'Sulawesi Selatan', city: 'Makassar', rating: 4.8, verified: true },
        { id: 113, name: 'Lumbung Padi Pinrang', province: 'Sulawesi Selatan', city: 'Pinrang', rating: 4.9, verified: true },
        { id: 114, name: 'Karya Tani Garut', province: 'Jawa Barat', city: 'Garut', rating: 4.5, verified: false },
        { id: 115, name: 'Tani Maju Cianjur', province: 'Jawa Barat', city: 'Cianjur', rating: 4.9, verified: true },
        { id: 116, name: 'Sentra Palawija Grobogan', province: 'Jawa Tengah', city: 'Grobogan', rating: 4.7, verified: true },
        { id: 117, name: 'Dieng Agro Fresh', province: 'Jawa Tengah', city: 'Wonosobo', rating: 4.8, verified: true },
        { id: 118, name: 'Nganjuk Shallot Hub', province: 'Jawa Timur', city: 'Nganjuk', rating: 4.6, verified: true },
        { id: 119, name: 'Petro Agro Gresik', province: 'Jawa Timur', city: 'Gresik', rating: 4.9, verified: true },
        { id: 120, name: 'Sleman Kultivator', province: 'DI Yogyakarta', city: 'Sleman', rating: 4.7, verified: true },
        { id: 121, name: 'Ngawi Transplanter', province: 'Jawa Timur', city: 'Ngawi', rating: 4.6, verified: true },
        { id: 122, name: 'Gayo Highland Coffee', province: 'Aceh', city: 'Aceh Tengah', rating: 5.0, verified: true },
        { id: 123, name: 'Klaten Benih Unggul', province: 'Jawa Tengah', city: 'Klaten', rating: 4.8, verified: true },
        { id: 124, name: 'Sidoarjo Irigasi Teknik', province: 'Jawa Timur', city: 'Sidoarjo', rating: 4.5, verified: false },
        { id: 125, name: 'Bandung Drone Precision', province: 'Jawa Barat', city: 'Bandung', rating: 4.9, verified: true },
    ];

    const groups = [
        {
            count: 100,
            prefix: 'TN-ALT',
            category: 'alat_pertanian',
            subcategory: 'alat_berat',
            shipping: 'kargo_truk',
            unit: 'unit',
            names: ['Traktor Tangan 2W', 'Traktor Roda Empat 4W', 'Combine Harvester', 'Drone Penyemprot Agras', 'Mesin Perontok Padi Power Thresher', 'Rice Transplanter', 'Kultivator Mini', 'Mesin Penggiling Padi RMU', 'Mesin Pencacah Rumput Chopper'],
            brands: ['Quick G1000', 'Kubota', 'Yanmar', 'DJI Agras', 'Honda', 'Firman'],
            specs: ['8.5 HP Diesel', '12 HP Pro', '20L RTK', '4-Baris', '40 HP 4WD', '600 kg/jam'],
            images: ['/images/products/traktor-mini.jpg', '/images/products/combine-harvester.jpg', '/images/products/drone-pertanian.jpg', '/images/products/perontok-padi.jpg', '/images/products/transplanter-padi.jpg', '/images/products/cultivator-mini.jpg'],
            minPrice: 3500000,
            maxPrice: 285000000,
            conditions: ['baru', 'baru', 'baru', 'bekas'],
            weightRange: [35, 950],
        },
        {
            count: 60,
            prefix: 'TN-IRG',
            category: 'alat_pertanian',
            subcategory: 'irigasi',
            shipping: 'reguler_instan',
            unit: 'set',
            names: ['Pompa Air Diesel', 'Pompa Celup Submersible Surya', 'Selang Drip Irigasi Tetes', 'Sprinkler Putar Otomatis', 'Pipa HDPE Pertanian', 'Tandon Air Lipat Sawah'],
            brands: ['Honda GX160', 'Sanyo', 'Shimizu', 'Firman', 'TaniDrip', 'ProFlow'],
            specs: ['2 Inch', '3 Inch', '4 Inch', '6 Inch', '100 Meter', '1000 Liter'],
            images: ['/images/products/pompa-alkon.jpg', '/images/products/sprayer-elektrik.jpg'],
            minPrice: 45000,
            maxPrice: 12500000,
            conditions: ['baru'],
            weightRange: [2, 45],
        },
        {
            count: 100,
            prefix: 'TN-BNH',
            category: 'hasil_pertanian',
            subcategory: 'benih',
            shipping: 'reguler_instan',
            unit: 'pack',
            names: ['Benih Padi Inpari 32', 'Benih Padi Ciherang', 'Benih Padi Pandan Wangi', 'Benih Jagung Hibrida Bisi', 'Benih Jagung Pioneer', 'Benih Cabai Rawit F1', 'Benih Bawang Merah TSS', 'Bibit Alpukat Sambung Pucuk', 'Bibit Durian Musang King', 'Bibit Hidroponik Selada'],
            brands: ['Pertani', 'Cap Panah Merah', 'Bisi', 'Pioneer', 'NK Perkasa', 'Sang Hyang Seri'],
            specs: ['50gr (Kecambah 95%)', '500gr (Potensi 9 Ton/Ha)', '1kg Bersertifikat', '5kg Label Biru'],
            images: ['/images/products/benih-padi.jpg', '/images/products/beras-organik.jpg', '/images/products/jagung-pipil.jpg'],
            minPrice: 25000,
            maxPrice: 450000,
            conditions: ['baru'],
            weightRange: [1, 5],
        },
        {
            count: 90,
            prefix: 'TN-SPR',
            category: 'alat_pertanian',
            subcategory: 'pupuk_pestisida',
            shipping: 'reguler_instan',
            unit: 'kemasan',
            names: ['Pupuk NPK Mutiara 16-16-16', 'Pupuk Phonska Plus', 'Urea Non-Subsidi', 'Pupuk Organik Granul', 'Pupuk Hayati Cair POC', 'Asam Humat Murni', 'Insektisida Sistemik', 'Fungisida Protektif', 'ZPT Perangsang Akar', 'Mulsa Plastik Hitam Perak'],
            brands: ['Meroke', 'Petrokimia', 'Pupuk Kaltim', 'Syngenta', 'Bayer', 'TaniSubur'],
            specs: ['1 Liter', '5 Liter', '25 Kg Karung', '50 Kg Karung', 'Roll 500m'],
            images: ['/images/products/pupuk-npk.jpg', '/images/products/pupuk-hayati.jpg', '/images/products/sprayer-elektrik.jpg'],
            minPrice: 35000,
            maxPrice: 1200000,
            conditions: ['baru'],
            weightRange: [1, 50],
        },
        {
            count: 150,
            prefix: 'TN-PNM',
            category: 'hasil_pertanian',
            subcategory: 'hortikultura',
            shipping: 'reguler_instan',
            unit: 'kg',
            names: ['Beras Premium Pandan Wangi', 'Gabah Kering Giling GKG', 'Jagung Pipil Kering KA 14%', 'Cabai Merah Keriting', 'Cabai Rawit Merah', 'Bawang Merah Brebes', 'Bawang Putih Lokal', 'Kentang Dieng Grade A', 'Tomat Segar Dataran Tinggi', 'Kedelai Lokal Super', 'Kopi Arabika Green Bean', 'Kakao Kering Fermentasi'],
            brands: ['Panen Pagi', 'Grade A', 'Organik', 'Super Askip', 'Kualitas Ekspor', 'Petani Lokal'],
            specs: ['Kemasan 5kg', 'Karung 25kg', 'Karung 50kg', 'Partai 100kg'],
            images: ['/images/products/beras-organik.jpg', '/images/products/jagung-pipil.jpg', '/images/products/cabai-merah.jpg', '/images/products/bawang-merah.jpg', '/images/products/kopi-gayo.jpg'],
            minPrice: 6500,
            maxPrice: 125000,
            conditions: ['segar', 'segar', 'olahan'],
            weightRange: [1, 50],
            isPerishable: true,
        },
    ];

    const nowMs = Date.now();
    const list = [];
    let globalIdx = 1;

    groups.forEach(group => {
        for (let i = 0; i < group.count; i++) {
            const store = stores[(globalIdx + i) % stores.length];
            const name = group.names[i % group.names.length];
            const brand = group.brands[(i * 3 + globalIdx) % group.brands.length];
            const spec = group.specs[(i * 5 + globalIdx) % group.specs.length];
            const image = group.images[(i + globalIdx) % group.images.length];
            const condition = group.conditions[i % group.conditions.length];
            const ratio = ((i * 37 + globalIdx * 13) % 100) / 100;
            const rawPrice = Math.round((group.minPrice + (group.maxPrice - group.minPrice) * ratio) / 500) * 500;
            const isFlash = (globalIdx % 17 === 0);
            const originalPrice = isFlash ? Math.round(rawPrice * 1.18 / 500) * 500 : null;
            const sku = `${group.prefix}-${String(globalIdx).padStart(4, '0')}`;

            let subcat = group.subcategory;
            if (group.prefix === 'TN-ALT' && (name.includes('Harvester') || name.includes('Perontok') || name.includes('Transplanter'))) {
                subcat = 'mesin_panen';
            } else if (group.prefix === 'TN-ALT' && name.includes('Drone')) {
                subcat = 'irigasi';
            } else if (group.prefix === 'TN-PNM' && (name.includes('Beras') || name.includes('Gabah') || name.includes('Jagung') || name.includes('Kedelai'))) {
                subcat = 'beras_palawija';
            }

            let harvestDate = null;
            let shelfLifeDays = null;
            let expiryDate = null;
            let storageCondition = null;
            let batchCode = null;

            if (group.isPerishable) {
                const isDry = subcat === 'beras_palawija' || name.includes('Kopi') || name.includes('Kakao');
                shelfLifeDays = isDry ? 120 : (name.includes('Bawang') ? 30 : 7);
                storageCondition = isDry ? 'gudang_kering' : (i % 4 === 0 ? 'cold_storage' : 'suhu_ruang');

                // Distribute across Zona Aman (>7d), Zona Waspada (4-7d), and Zona Kritis (<72h)
                let remainingHours;
                if (i % 10 === 0) {
                    remainingHours = 18 + (i % 48); // Kritis < 72 jam
                } else if (i % 5 === 0) {
                    remainingHours = 96 + (i % 60); // Waspada 4-7 hari
                } else {
                    remainingHours = 216 + ((i * 19) % 1200); // Aman > 7 hari
                }
                const expMs = nowMs + remainingHours * 3600 * 1000;
                const harvMs = expMs - shelfLifeDays * 24 * 3600 * 1000;
                harvestDate = new Date(harvMs).toISOString();
                expiryDate = new Date(expMs).toISOString();
                batchCode = `BATCH-${group.prefix.slice(-3)}-${String(globalIdx).padStart(3, '0')}`;
            }

            list.push({
                id: 10000 + globalIdx,
                sku,
                user_id: store.id,
                name: `${name} ${brand} — ${spec}`,
                category: group.category,
                subcategory: subcat,
                description: `${name} kualitas ${brand} (${spec}) dari ${store.name}, ${store.city}. Siap kirim & bergaransi resmi TaniNiaga.`,
                price: rawPrice,
                original_price: originalPrice,
                discount_percent: originalPrice ? Math.round(((originalPrice - rawPrice) / originalPrice) * 100) : 0,
                stock: 3 + ((globalIdx * 7) % 140),
                sold_count: 5 + ((globalIdx * 11) % 320),
                unit: group.unit,
                condition,
                location: `${store.city}, ${store.province}`,
                province: store.province,
                shipping_type: group.shipping,
                weight_kg: group.weightRange[0] + (globalIdx % (group.weightRange[1] - group.weightRange[0] + 1)),
                variants: [spec, 'Paket Grosir'],
                wholesale_tiers: [
                    { min_qty: 5, price: Math.round(rawPrice * 0.94 / 500) * 500 },
                    { min_qty: 20, price: Math.round(rawPrice * 0.88 / 500) * 500 },
                ],
                is_flash_sale: isFlash,
                flash_sale_end: isFlash ? new Date(nowMs + 14 * 3600 * 1000).toISOString() : null,
                harvest_date: harvestDate,
                shelf_life_days: shelfLifeDays,
                expiry_date: expiryDate,
                storage_condition: storageCondition,
                batch_code: batchCode,
                image,
                average_rating: store.rating,
                reviews_count: 4 + (globalIdx % 42),
                seller: {
                    id: store.id,
                    name: store.name,
                    role: 'petani',
                    store_name: store.name,
                    store_verified: store.verified,
                },
                is_procedural: true,
            });
            globalIdx++;
        }
    });

    return list;
};
