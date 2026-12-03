/**
 * Programmatic Fresh Fruit Catalog Seeder (500 Unique Products)
 * SKUs: TN-BUH-1001 through TN-BUH-1500
 */
window.generateFruitCatalog = function () {
    const stores = [
        { id: 301, name: 'Sentra Buah Probolinggo', province: 'Jawa Timur', city: 'Probolinggo', rating: 4.9, verified: true },
        { id: 302, name: 'Kebun Indramayu Jaya', province: 'Jawa Barat', city: 'Indramayu', rating: 4.8, verified: true },
        { id: 303, name: 'Batu Highland Orchard', province: 'Jawa Timur', city: 'Batu', rating: 4.9, verified: true },
        { id: 304, name: 'Malang Agro Segar', province: 'Jawa Timur', city: 'Malang', rating: 4.8, verified: true },
        { id: 305, name: 'Banyuwangi Dragonfruit', province: 'Jawa Timur', city: 'Banyuwangi', rating: 4.9, verified: true },
        { id: 306, name: 'Lampung Tropical Cavendish', province: 'Lampung', city: 'Lampung Tengah', rating: 4.7, verified: true },
        { id: 307, name: 'Subang Nanas Madu', province: 'Jawa Barat', city: 'Subang', rating: 4.8, verified: true },
        { id: 308, name: 'Pontianak Citrus Hub', province: 'Kalimantan Barat', city: 'Pontianak', rating: 4.7, verified: true },
        { id: 309, name: 'Palu Durian Montong', province: 'Sulawesi Tengah', city: 'Palu', rating: 4.9, verified: true },
        { id: 310, name: 'Sleman Salak Pondoh', province: 'DI Yogyakarta', city: 'Sleman', rating: 4.8, verified: true },
        { id: 311, name: 'Ciwidey Berry Farm', province: 'Jawa Barat', city: 'Bandung', rating: 4.9, verified: true },
        { id: 312, name: 'Deli Markisa & Rambutan', province: 'Sumatera Utara', city: 'Medan', rating: 4.7, verified: true },
    ];

    const groups = [
        {
            count: 140,
            subcategory: 'buah_tropis',
            names: [
                'Mangga Harum Manis Probolinggo', 'Mangga Gedong Gincu Indramayu', 'Mangga Manalagi',
                'Durian Montong Palu', 'Durian Musang King Lokal', 'Durian Bawor Banyumas', 'Durian Petruk Jepara',
                'Manggis Ekspor Tasikmalaya', 'Rambutan Binjai', 'Rambutan Rapiah', 'Duku Palembang',
                'Kelengkeng Itoh', 'Kelengkeng Kristal', 'Kelengkeng Pingpong',
            ],
            shelfRange: [4, 12],
            images: ['/images/products/cabai-merah.jpg', '/images/products/bawang-merah.jpg', '/images/products/jagung-pipil.jpg'],
        },
        {
            count: 110,
            subcategory: 'pisang_pepaya_nanas',
            names: [
                'Pisang Cavendish Lampung', 'Pisang Raja Bulu', 'Pisang Kepok Kuning',
                'Pepaya California IPB-9', 'Nanas Madu Subang', 'Nanas Madu Pemalang', 'Nanas Honi',
            ],
            shelfRange: [5, 10],
            images: ['/images/products/jagung-pipil.jpg', '/images/products/beras-organik.jpg'],
        },
        {
            count: 120,
            subcategory: 'jeruk_melon_semangka',
            names: [
                'Jeruk Siam Pontianak', 'Jeruk Keprok Batu 55', 'Jeruk Nipis Segar', 'Lemon Lokal',
                'Melon Golden Apollo', 'Melon Rock Cantaloupe', 'Semangka Merah Non-Biji', 'Semangka Kuning Inul',
            ],
            shelfRange: [6, 14],
            images: ['/images/products/bawang-merah.jpg', '/images/products/cabai-merah.jpg'],
        },
        {
            count: 130,
            subcategory: 'buah_dataran_tinggi',
            names: [
                'Apel Malang Manalagi', 'Apel Malang Anna', 'Apel Rome Beauty',
                'Stroberi Ciwidey', 'Stroberi Batu', 'Alpukat Mentega', 'Alpukat Hass',
                'Buah Naga Merah Banyuwangi', 'Salak Pondoh Sleman', 'Jambu Kristal', 'Jambu Citra',
                'Markisa Medan', 'Sirsak Ratu',
            ],
            shelfRange: [3, 12],
            images: ['/images/products/cabai-merah.jpg', '/images/products/kopi-gayo.jpg', '/images/products/bawang-merah.jpg'],
        },
    ];

    const grades = ['Grade A Super Ekspor', 'Grade B Pasar Modern', 'Grade Curah Industri Jus'];
    const packs = [
        { label: '1 kg', kg: 1 },
        { label: '3 kg', kg: 3 },
        { label: '5 kg Keranjang', kg: 5 },
        { label: '10 kg Box Karton', kg: 10 },
        { label: '25 kg Peti Kayu', kg: 25 },
        { label: '30 kg Krat Plastik', kg: 30 },
    ];
    const ripeness = ['Petik Tua / Mengkal', 'Matang Pohon'];
    const nowMs = Date.now();
    const list = [];
    let seq = 1001;

    groups.forEach(group => {
        for (let i = 0; i < group.count; i++) {
            const store = stores[(seq + i) % stores.length];
            const fruit = group.names[i % group.names.length];
            const grade = grades[(i * 3 + seq) % grades.length];
            const pack = packs[(i * 5 + seq) % packs.length];
            const ripe = ripeness[(i + seq) % ripeness.length];
            const storageCondition = (i % 3 === 0) ? 'cold_storage' : 'suhu_ruang';
            const shelfLifeDays = group.shelfRange[0] + (seq % (group.shelfRange[1] - group.shelfRange[0] + 1));

            let remHours;
            if (i % 9 === 0) remHours = 16 + (i % 44);
            else if (i % 4 === 0) remHours = 102 + (i % 54);
            else remHours = 192 + (i % 144);
            const expMs = nowMs + remHours * 3600 * 1000;

            const basePerKg = 14000 + ((seq * 1300) % 72000);
            const rawPrice = Math.round((basePerKg * pack.kg * (grade.includes('Ekspor') ? 1.15 : 0.95)) / 500) * 500;
            const isFlash = (seq % 16 === 0);
            const originalPrice = isFlash ? Math.round(rawPrice * 1.18 / 500) * 500 : null;
            const shippingType = pack.kg >= 25 ? 'kargo_pendingin' : 'cold_chain';

            list.push({
                id: 30000 + seq,
                sku: `TN-BUH-${seq}`,
                user_id: store.id,
                name: `${fruit} ${grade} — ${pack.label}`,
                category: 'buah_buahan',
                subcategory: group.subcategory,
                description: `${fruit} (${ripe}, ${grade}), kemasan ${pack.label}. Panen kebun ${store.city}.`,
                price: rawPrice,
                original_price: originalPrice,
                discount_percent: originalPrice ? Math.round(((originalPrice - rawPrice) / originalPrice) * 100) : 0,
                stock: 8 + ((seq * 7) % 120),
                sold_count: 10 + ((seq * 13) % 280),
                unit: pack.label,
                condition: 'segar',
                location: `${store.city}, ${store.province}`,
                province: store.province,
                shipping_type: shippingType,
                weight_kg: pack.kg,
                variants: ['Matang Pohon', 'Petik Mengkal (Kirim Jauh)'],
                wholesale_tiers: [
                    { min_qty: 5, price: Math.round(rawPrice * 0.93 / 500) * 500 },
                    { min_qty: 20, price: Math.round(rawPrice * 0.87 / 500) * 500 },
                ],
                is_flash_sale: isFlash,
                flash_sale_end: isFlash ? new Date(nowMs + 12 * 3600 * 1000).toISOString() : null,
                harvest_date: new Date(expMs - shelfLifeDays * 86400000).toISOString(),
                shelf_life_days: shelfLifeDays,
                expiry_date: new Date(expMs).toISOString(),
                storage_condition: storageCondition,
                batch_code: `BUH-${seq}`,
                image: resolveProductImage({ name: fruit, subcategory: group.subcategory, category: 'buah_buahan' }),
                average_rating: store.rating,
                reviews_count: 5 + (seq % 45),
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
