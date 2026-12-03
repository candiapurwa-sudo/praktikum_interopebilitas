/**
 * Interactive Magnifying Liquid Lens (60fps Lerp Physics + Image Loupe)
 * Supports desktop pointer tracking and mobile touch & drag inspection.
 */
(function () {
    const LENS_STORAGE_KEY = 'taniniaga_lens_enabled';
    let enabled = localStorage.getItem(LENS_STORAGE_KEY) !== 'off';
    let targetX = -300;
    let targetY = -300;
    let currentX = -300;
    let currentY = -300;
    let rafId = null;
    let isVisible = false;

    function updateToggleUI() {
        const btn = document.getElementById('lensToggleBtn');
        if (!btn) return;
        btn.textContent = enabled ? '🔍 Mode Lensa Cair: ON' : '🔍 Mode Lensa Cair: OFF';
        btn.classList.toggle('is-active', enabled);
    }

    window.toggleLiquidLens = function () {
        enabled = !enabled;
        localStorage.setItem(LENS_STORAGE_KEY, enabled ? 'on' : 'off');
        updateToggleUI();
        const lens = document.getElementById('liquidCursorLens');
        if (lens && !enabled) {
            isVisible = false;
            lens.classList.remove('is-visible', 'is-loupe');
        }
    };

    function syncLensContext(clientX, clientY, targetEl) {
        const lens = document.getElementById('liquidCursorLens');
        const labelEl = document.getElementById('lensMicroLabel');
        const magEl = document.getElementById('lensMagnifyLayer');
        if (!lens || !labelEl || !magEl) return;

        const imgEl = targetEl?.closest?.('.card-img-wrap, .pdp-zoom-wrap')?.querySelector('img')
            || (targetEl?.matches?.('.hero-slide-thumb, .card-img') ? targetEl : null);

        if (imgEl && imgEl.src) {
            const rect = imgEl.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                const relX = Math.max(0, Math.min(1, (clientX - rect.left) / rect.width));
                const relY = Math.max(0, Math.min(1, (clientY - rect.top) / rect.height));
                const zoom = 1.22;
                const lensHalf = 70;
                const bgW = rect.width * zoom;
                const bgH = rect.height * zoom;
                const bgX = lensHalf - relX * bgW;
                const bgY = lensHalf - relY * bgH;

                lens.classList.add('is-loupe');
                magEl.style.backgroundImage = `url("${imgEl.src}")`;
                magEl.style.backgroundSize = `${bgW}px ${bgH}px`;
                magEl.style.backgroundPosition = `${bgX}px ${bgY}px`;
                magEl.style.opacity = '1';
                labelEl.textContent = 'INSPEKSI DETAIL';
                return;
            }
        }

        lens.classList.remove('is-loupe');
        magEl.style.opacity = '0';

        if (targetEl?.closest?.('.price, table, td, th')) {
            labelEl.textContent = 'LIHAT HARGA';
        } else {
            labelEl.textContent = '';
        }
    }

    function tick() {
        const lens = document.getElementById('liquidCursorLens');
        if (lens && enabled && isVisible) {
            currentX += (targetX - currentX) * 0.18;
            currentY += (targetY - currentY) * 0.18;
            const half = lens.classList.contains('is-loupe') ? 70 : 40;
            lens.style.transform = `translate3d(${(currentX - half).toFixed(2)}px, ${(currentY - half).toFixed(2)}px, 0)`;
        }
        rafId = requestAnimationFrame(tick);
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateToggleUI();
        const lens = document.getElementById('liquidCursorLens');
        if (!lens) return;

        document.addEventListener('mousemove', e => {
            if (!enabled) return;
            targetX = e.clientX;
            targetY = e.clientY;
            if (!isVisible) {
                currentX = targetX;
                currentY = targetY;
                isVisible = true;
                lens.classList.add('is-visible');
            }
            syncLensContext(e.clientX, e.clientY, e.target);
        }, { passive: true });

        document.addEventListener('mouseleave', () => {
            isVisible = false;
            lens.classList.remove('is-visible');
        });

        // Adaptive Mobile Touch & Drag over Product Images
        document.addEventListener('touchstart', e => {
            if (!enabled || !e.touches.length) return;
            const t = e.touches[0];
            if (!t.target?.closest?.('.card-img-wrap, .pdp-zoom-wrap, .hero-slide-thumb')) return;
            targetX = currentX = t.clientX;
            targetY = currentY = t.clientY;
            isVisible = true;
            lens.classList.add('is-visible');
            syncLensContext(t.clientX, t.clientY, t.target);
        }, { passive: true });

        document.addEventListener('touchmove', e => {
            if (!enabled || !isVisible || !e.touches.length) return;
            const t = e.touches[0];
            targetX = t.clientX;
            targetY = t.clientY;
            syncLensContext(t.clientX, t.clientY, t.target);
        }, { passive: true });

        document.addEventListener('touchend', () => {
            if (!isVisible) return;
            isVisible = false;
            lens.classList.remove('is-visible', 'is-loupe');
        }, { passive: true });

        if (!rafId) rafId = requestAnimationFrame(tick);
    });
})();
