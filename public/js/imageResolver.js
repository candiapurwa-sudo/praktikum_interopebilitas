/**
 * Deterministic Keyword & Subcategory Image Resolver Engine
 * Ensures 100% visual match between product name/category and local product photo.
 */
window.resolveCategoryFallback = function (category) {
    const fallbacks = {
        buah_buahan: '/images/products/mangga.jpg',
        benih_bibit: '/images/products/benih-sayur.jpg',
        hasil_perkebunan: '/images/products/kopi-gayo.jpg',
        alat_perkebunan: '/images/products/chainsaw.jpg',
        hasil_pertanian: '/images/products/beras-organik.jpg',
        alat_pertanian: '/images/products/traktor-mini.jpg',
    };
    return fallbacks[category] || '/images/products/traktor-mini.jpg';
};

window.onProductImgError = function (imgEl, category) {
    if (!imgEl || imgEl.dataset.fallbackApplied) return;
    imgEl.dataset.fallbackApplied = '1';
    imgEl.src = resolveCategoryFallback(category);
};

window.resolveProductImage = function (product) {
    const name = String(product?.name || '').toLowerCase();
    const sub = String(product?.subcategory || '').toLowerCase();
    const cat = String(product?.category || '').toLowerCase();

    // 1. Bibit vs Benih (must check before fruit names like "Bibit Durian" / "Benih Cabai")
    if (name.includes('bibit ') || sub === 'bibit_buah') {
        return '/images/products/bibit-polybag.jpg';
    }
    if (name.includes('benih padi') || name.includes('inpari') || name.includes('ciherang')) {
        return '/images/products/benih-padi.jpg';
    }
    if (name.includes('benih ') || sub === 'benih_sayuran' || sub === 'benih') {
        return '/images/products/benih-sayur.jpg';
    }

    // 2. Specific Fruits
    if (name.includes('durian')) return '/images/products/durian.jpg';
    if (name.includes('mangga')) return '/images/products/mangga.jpg';
    if (name.includes('pisang')) return '/images/products/pisang.jpg';
    if (name.includes('jeruk') || name.includes('lemon')) return '/images/products/jeruk.jpg';
    if (name.includes('semangka')) return '/images/products/semangka.jpg';
    if (name.includes('melon')) return '/images/products/melon.jpg';
    if (name.includes('alpukat')) return '/images/products/alpukat.jpg';
    if (name.includes('apel')) return '/images/products/apel.jpg';
    if (name.includes('stroberi')) return '/images/products/stroberi.jpg';
    if (name.includes('buah naga')) return '/images/products/buah-naga.jpg';
    if (name.includes('nanas')) return '/images/products/nanas.jpg';
    if (name.includes('pepaya')) return '/images/products/pepaya.jpg';
    if (name.includes('manggis')) return '/images/products/manggis.jpg';
    if (name.includes('rambutan')) return '/images/products/rambutan.jpg';
    if (name.includes('kelengkeng') || name.includes('duku')) return '/images/products/kelengkeng.jpg';
    if (name.includes('salak')) return '/images/products/salak.jpg';
    if (name.includes('jambu') || name.includes('markisa') || name.includes('sirsak')) return '/images/products/jambu.jpg';

    // 3. Plantation & Commodities
    if (name.includes('sawit') || name.includes('tbs') || name.includes('cpo') || name.includes('bungkil') || name.includes('cangkang')) {
        if (name.includes('egrek') || name.includes('dodos') || name.includes('kampak') || name.includes('gancu') || name.includes('angkong') || name.includes('dumper')) {
            return '/images/products/egrek-sawit.jpg';
        }
        return '/images/products/sawit-tbs.jpg';
    }
    if (name.includes('kopi') && !name.includes('pulper') && !name.includes('huller') && !name.includes('roaster') && !name.includes('moisture')) {
        return '/images/products/kopi-gayo.jpg';
    }
    if (name.includes('kakao') && !name.includes('box') && !name.includes('moisture')) {
        return '/images/products/kakao.jpg';
    }
    if (name.includes('lateks') || name.includes('bokar') || name.includes('karet') || name.includes('pinus') || name.includes('damar')) {
        if (name.includes('pisau') || name.includes('mangkuk')) return '/images/products/egrek-sawit.jpg';
        return '/images/products/karet-lateks.jpg';
    }
    if (name.includes('teh') || name.includes('tebu') || name.includes('molases') || name.includes('tembakau')) {
        if (name.includes('pemangkas') || name.includes('harvester')) return '/images/products/chainsaw.jpg';
        return '/images/products/teh-tebu.jpg';
    }
    if (name.includes('cengkeh') || name.includes('lada') || name.includes('pala') || name.includes('vanili') || name.includes('kayu manis') || name.includes('kapulaga') || name.includes('pinang') || name.includes('kopra') || (name.includes('kelapa') && !name.includes('mesin'))) {
        return '/images/products/rempah-kering.jpg';
    }
    if (name.includes('beras') || name.includes('gabah')) return '/images/products/beras-organik.jpg';
    if (name.includes('jagung')) return '/images/products/jagung-pipil.jpg';
    if (name.includes('cabai')) return '/images/products/cabai-merah.jpg';
    if (name.includes('bawang') || name.includes('kentang') || name.includes('tomat') || name.includes('kedelai')) {
        return '/images/products/bawang-merah.jpg';
    }

    // 4. Tools, Machinery & Saprotan
    if (name.includes('drone')) return '/images/products/drone-pertanian.jpg';
    if (name.includes('chainsaw') || name.includes('babat rumput') || name.includes('brush cutter') || name.includes('pemangkas')) {
        return '/images/products/chainsaw.jpg';
    }
    if (name.includes('egrek') || name.includes('dodos') || name.includes('kampak') || name.includes('sadap') || name.includes('angkong') || name.includes('dumper') || name.includes('gancu')) {
        return '/images/products/egrek-sawit.jpg';
    }
    if (name.includes('combine') || name.includes('harvester')) return '/images/products/combine-harvester.jpg';
    if (name.includes('transplanter')) return '/images/products/transplanter-padi.jpg';
    if (name.includes('perontok') || name.includes('thresher') || name.includes('pulper') || name.includes('huller') || name.includes('roaster') || name.includes('penggiling') || name.includes('pengupas') || name.includes('pemeras') || name.includes('fermentasi') || name.includes('moisture')) {
        return '/images/products/perontok-padi.jpg';
    }
    if (name.includes('kultivator') || name.includes('cultivator') || name.includes('earth auger') || name.includes('pencacah')) {
        return '/images/products/cultivator-mini.jpg';
    }
    if (name.includes('traktor')) return '/images/products/traktor-mini.jpg';
    if (name.includes('pompa') || name.includes('irigasi') || name.includes('selang') || name.includes('sprinkler') || name.includes('pipa') || name.includes('tandon')) {
        return '/images/products/pompa-alkon.jpg';
    }
    if (name.includes('sprayer') || name.includes('mist blower') || name.includes('gunting')) {
        return '/images/products/sprayer-elektrik.jpg';
    }
    if (name.includes('npk') || name.includes('urea') || name.includes('phonska') || name.includes('granul') || name.includes('mulsa') || name.includes('humat')) {
        return '/images/products/pupuk-npk.jpg';
    }
    if (name.includes('pupuk') || name.includes('hayati') || name.includes('poc') || name.includes('insektisida') || name.includes('fungisida') || name.includes('herbisida') || name.includes('zpt')) {
        return '/images/products/pupuk-hayati.jpg';
    }

    return resolveCategoryFallback(cat);
};
