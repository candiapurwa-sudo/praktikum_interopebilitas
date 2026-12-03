/**
 * Programmatic Vegetable Seeds & Fruit Saplings Seeder (500 Unique Products)
 * SKUs: TN-BNH-1501 through TN-BNH-2000
 * - 250 Benih Sayuran Hibrida F1 & Open Pollinated
 * - 250 Bibit Tanaman Buah Vegetatif / Okulasi / Grafting
 */
window.generateSeedAndSaplingCatalog = function () {
    const stores = [
        { id: 401, name: 'Penangkar Bibit Kediri', province: 'Jawa Timur', city: 'Kediri', rating: 4.9, verified: true },
        { id: 402, name: 'Magelang Nursery Center', province: 'Jawa Tengah', city: 'Magelang', rating: 4.8, verified: true },
        { id: 403, name: 'Sleman Bibit Unggul', province: 'DI Yogyakarta', city: 'Sleman', rating: 4.9, verified: true },
        { id: 404, name: 'Malang Benih Nusantara', province: 'Jawa Timur', city: 'Malang', rating: 4.8, verified: true },
        { id: 405, name: 'Batu Horti Seed', province: 'Jawa Timur', city: 'Batu', rating: 4.7, verified: true },
        { id: 406, name: 'Subang Penangkar Buah', province: 'Jawa Barat', city: 'Subang', rating: 4.8, verified: true },
        { id: 407, name: 'Indramayu Grafting Hub', province: 'Jawa Barat', city: 'Indramayu', rating: 4.7, verified: true },
        { id: 408, name: 'Lampung Agro Seed', province: 'Lampung', city: 'Metro', rating: 4.6, verified: true },
        { id: 409, name: 'Pontianak Bibit Tropis', province: 'Kalimantan Barat', city: 'Pontianak', rating: 4.8, verified: true },
        { id: 410, name: 'Palu Nursery Mandiri', province: 'Sulawesi Tengah', city: 'Palu', rating: 4.7, verified: true },
    ];

    const vegSeeds = [
        'Benih Cabai Rawit Setan Ori', 'Benih Cabai Merah Keriting F1', 'Benih Tomat Servo F1', 'Benih Tomat Tymoti Tahan Gemini',
        'Benih Terong Ungu Hibrida', 'Benih Mentimun Lalap', 'Benih Mentimun Jepang Kyuri', 'Benih Pare Hibrida',
        'Benih Gambas Oyong', 'Benih Labu Madu Butternut', 'Benih Semangka F1', 'Benih Melon Hibrida F1',
        'Benih Sawi Pakcoy', 'Benih Caisim', 'Benih Kangkung Darat Unggul', 'Benih Bayam Hijau & Merah',
        'Benih Selada Romaine Hidroponik', 'Benih Kubis Dataran Tinggi', 'Benih Brokoli & Kembang Kol',
        'Benih Wortel Kuroda', 'Benih Bawang Merah TSS', 'Benih Daun Bawang & Seledri',
    ];
    const seedBrands = ['Cap Panah Merah', 'Bisi Cap Kapal Terbang', 'Known-You Seed', 'Takii Seed', 'Permata Baru'];
    const seedPacks = [
        { label: '5 gram', mult: 1 },
        { label: '10 gram', mult: 1.7 },
        { label: '50 gram', mult: 4.5 },
        { label: '100 gram', mult: 7.5 },
        { label: '250 gram', mult: 14 },
        { label: '500 gram Aluminium Foil', mult: 24 },
        { label: '1 kg Kaleng', mult: 42 },
    ];

    const fruitSaplings = [
        'Bibit Durian Musang King', 'Bibit Durian Bawor', 'Bibit Durian Duri Hitam Ochee', 'Bibit Durian Montong',
        'Bibit Alpukat Aligator', 'Bibit Alpukat Miki', 'Bibit Alpukat Kendil', 'Bibit Alpukat Hass',
        'Bibit Mangga Mahatir', 'Bibit Mangga Kiojay', 'Bibit Mangga Irwin', 'Bibit Mangga Harum Manis',
        'Bibit Kelengkeng New Kristal', 'Bibit Kelengkeng Itoh', 'Bibit Kelengkeng Merah',
        'Bibit Jambu Air Citra', 'Bibit Jambu Madu Deli Hijau', 'Bibit Jambu Dalhari',
        'Bibit Jeruk Santang Madu', 'Bibit Jeruk Dekopon', 'Bibit Jeruk Pamelo',
        'Bibit Anggur Impor Jupiter', 'Bibit Anggur Ninel', 'Bibit Anggur Transfiguration',
        'Bibit Nangka Madu', 'Bibit Sawo Jumbo', 'Bibit Leci Kom', 'Bibit Kurma Kultur Jaringan',
    ];
    const methods = ['Okulasi', 'Sambung Pucuk / Grafting', 'Cangkok', 'Kultur Jaringan'];
    const heights = ['40-60 cm', '70-100 cm', '120-150 cm Tabulampot'];
    const media = ['Polybag Berakar Kuat', 'Planter Bag'];

    const nowMs = Date.now();
    const list = [];
    let seq = 1501;

    // 250 Benih Sayuran
    for (let i = 0; i < 250; i++) {
        const store = stores[(seq + i) % stores.length];
        const name = vegSeeds[i % vegSeeds.length];
        const brand = seedBrands[(i * 3 + seq) % seedBrands.length];
        const pack = seedPacks[(i * 5 + seq) % seedPacks.length];
        const germ = 85 + (seq % 12);
        const purity = (98 + ((seq % 18) / 10)).toFixed(1);
        const hst = 25 + ((seq * 7) % 60);
        const rawPrice = Math.round((22000 * pack.mult) / 500) * 500;
        const isFlash = (seq % 18 === 0);
        const originalPrice = isFlash ? Math.round(rawPrice * 1.15 / 500) * 500 : null;

        list.push({
            id: 40000 + seq,
            sku: `TN-BNH-${seq}`,
            user_id: store.id,
            name: `${name} (${brand}) — ${pack.label}`,
            category: 'benih_bibit',
            subcategory: 'benih_sayuran',
            description: `Daya kecambah ${germ}%, kemurnian ${purity}%, estimasi panen ${hst} HST. Kemasan ${pack.label}.`,
            price: rawPrice,
            original_price: originalPrice,
            discount_percent: originalPrice ? Math.round(((originalPrice - rawPrice) / originalPrice) * 100) : 0,
            stock: 15 + ((seq * 9) % 150),
            sold_count: 12 + ((seq * 11) % 310),
            unit: pack.label,
            condition: 'baru',
            location: `${store.city}, ${store.province}`,
            province: store.province,
            shipping_type: 'reguler_instan',
            weight_kg: 1,
            variants: [pack.label, 'Paket B2B Tani (10 Pack)'],
            wholesale_tiers: [
                { min_qty: 5, price: Math.round(rawPrice * 0.92 / 500) * 500 },
                { min_qty: 20, price: Math.round(rawPrice * 0.85 / 500) * 500 },
            ],
            is_flash_sale: isFlash,
            flash_sale_end: isFlash ? new Date(nowMs + 14 * 3600 * 1000).toISOString() : null,
            image: i % 2 === 0 ? '/images/products/benih-padi.jpg' : '/images/products/pupuk-hayati.jpg',
            average_rating: store.rating,
            reviews_count: 8 + (seq % 40),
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

    // 250 Bibit Buah Vegetatif
    for (let i = 0; i < 250; i++) {
        const store = stores[(seq + i) % stores.length];
        const name = fruitSaplings[i % fruitSaplings.length];
        const method = methods[(i * 3 + seq) % methods.length];
        const height = heights[(i * 2 + seq) % heights.length];
        const med = media[(i + seq) % media.length];
        const fruitYears = (1.5 + ((seq % 4) * 0.5)).toFixed(1);
        const rawPrice = Math.round((45000 + ((i % 3) * 65000) + ((seq % 7) * 15000)) / 500) * 500;
        const isFlash = (seq % 17 === 0);
        const originalPrice = isFlash ? Math.round(rawPrice * 1.16 / 500) * 500 : null;

        list.push({
            id: 40000 + seq,
            sku: `TN-BNH-${seq}`,
            user_id: store.id,
            name: `${name} (${method}) — ${height}`,
            category: 'benih_bibit',
            subcategory: 'bibit_buah',
            description: `Perbanyakan ${method}, tinggi ${height}, media ${med}, estimasi berbuah ${fruitYears} tahun.`,
            price: rawPrice,
            original_price: originalPrice,
            discount_percent: originalPrice ? Math.round(((originalPrice - rawPrice) / originalPrice) * 100) : 0,
            stock: 10 + ((seq * 6) % 90),
            sold_count: 6 + ((seq * 7) % 180),
            unit: 'batang',
            condition: 'baru',
            location: `${store.city}, ${store.province}`,
            province: store.province,
            shipping_type: 'peti_kayu_bibit',
            weight_kg: height.startsWith('120') ? 8 : 3,
            variants: [`${med} (${height})`, 'Packing Peti Kayu'],
            wholesale_tiers: [
                { min_qty: 10, price: Math.round(rawPrice * 0.90 / 500) * 500 },
                { min_qty: 50, price: Math.round(rawPrice * 0.82 / 500) * 500 },
            ],
            is_flash_sale: isFlash,
            flash_sale_end: isFlash ? new Date(nowMs + 14 * 3600 * 1000).toISOString() : null,
            image: i % 2 === 0 ? '/images/products/pupuk-hayati.jpg' : '/images/products/beras-organik.jpg',
            average_rating: store.rating,
            reviews_count: 5 + (seq % 35),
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

    return list;
};
