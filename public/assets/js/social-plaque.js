// public/assets/js/social-plaque.js
// Motor de Placas Pro para Redes Sociales — BOTINES ALTA GAMA (Estadio Neón, Recorte IA Local, Formatos & Compartir)

(function (global) {
    'use strict';

    const PRESETS = {
        story: {
            key: 'story',
            label: 'Historia / Reel',
            ratio: '9:16',
            width: 1080,
            height: 1920,
            hint: 'Instagram Stories, Reels, TikTok, WhatsApp Estado',
        },
        portrait: {
            key: 'portrait',
            label: 'Post Vertical IG',
            ratio: '4:5',
            width: 1080,
            height: 1350,
            hint: 'Feed Instagram Vertical (máx. alcance)',
        },
        post: {
            key: 'post',
            label: 'Post Cuadrado',
            ratio: '1:1',
            width: 1080,
            height: 1080,
            hint: 'Instagram Feed, Facebook, Catálogo WhatsApp',
        },
        landscape: {
            key: 'landscape',
            label: 'Banner / Portada',
            ratio: '16:9',
            width: 1920,
            height: 1080,
            hint: 'Facebook, X (Twitter), Portada Web, YouTube',
        },
    };

    const THEMES = {
        neon: {
            key: 'neon',
            label: 'Turquesa & Fucsia',
            isLight: false,
            useBurstRays: true,
            bgStops: ['#08090C', '#12151C', '#07080B'],
            rayLeftHex: '#00F0D4',
            rayRightHex: '#FF2E8B',
            beamColor: 'rgba(255, 255, 255, 0.025)',
            titleColor: '#FFFFFF',
            subTextColor: '#E4E4E7',
            mutedColor: '#9CA3AF',
            categoryColor: '#D4A34A',
            accentColor: '#F5A623',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(255, 255, 255, 0.08)',
            badgeBorder: 'rgba(255, 255, 255, 0.16)',
            badgeText: '#F4F4F5',
            transferPillBg: '#2BB673',
            transferPillBorder: '#34D399',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(255, 255, 255, 0.09)',
            priceGlassMid: 'rgba(28, 32, 40, 0.68)',
            priceGlassBot: 'rgba(10, 12, 17, 0.88)',
            priceBorder: 'rgba(255, 255, 255, 0.24)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#EAB308',
            listPriceColor: '#9CA3AF',
            ctaBg: '#E11D48',
            ctaBgEnd: '#B91C2E',
            ctaBorder: '#FB7185',
            ctaGlow: 'rgba(225, 29, 72, 0.45)',
            ctaText: '#FFFFFF',
            flashRibbon: '⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES',
            ribbonBg: '#C81E3A',
            ribbonBorder: '#FB7185',
            ribbonText: '#FFFFFF',
        },
        obsidian: {
            key: 'obsidian',
            label: 'Obsidian Oro',
            isLight: false,
            useBurstRays: true,
            bgStops: ['#060608', '#111218', '#050507'],
            rayLeftHex: '#F5A623',
            rayRightHex: '#EA580C',
            beamColor: 'rgba(245, 166, 35, 0.032)',
            titleColor: '#FFFFFF',
            subTextColor: '#E4E4E7',
            mutedColor: '#A1A1AA',
            categoryColor: '#F5A623',
            accentColor: '#F5A623',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(255, 255, 255, 0.08)',
            badgeBorder: 'rgba(245, 166, 35, 0.28)',
            badgeText: '#F4F4F5',
            transferPillBg: '#10B981',
            transferPillBorder: '#34D399',
            transferPillText: '#05150D',
            priceGlassTop: 'rgba(255, 255, 255, 0.09)',
            priceGlassMid: 'rgba(24, 24, 30, 0.72)',
            priceGlassBot: 'rgba(9, 10, 14, 0.88)',
            priceBorder: 'rgba(245, 166, 35, 0.34)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FFB800',
            listPriceColor: '#A1A1AA',
            ctaBg: '#F5A623',
            ctaBgEnd: '#D97706',
            ctaBorder: '#FDE047',
            ctaGlow: 'rgba(245, 166, 35, 0.42)',
            ctaText: '#050505',
            flashRibbon: null,
            ribbonBg: '#C81E3A',
            ribbonBorder: '#FB7185',
            ribbonText: '#FFFFFF',
        },
        bahia: {
            key: 'bahia',
            label: 'Bahía Eléctrico',
            isLight: false,
            useBurstRays: true,
            bgStops: ['#040711', '#0B152A', '#04060D'],
            rayLeftHex: '#00D2FF',
            rayRightHex: '#3B82F6',
            beamColor: 'rgba(56, 189, 248, 0.035)',
            titleColor: '#FFFFFF',
            subTextColor: '#E2E8F0',
            mutedColor: '#94A3B8',
            categoryColor: '#38BDF8',
            accentColor: '#38BDF8',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(56, 189, 248, 0.12)',
            badgeBorder: 'rgba(56, 189, 248, 0.32)',
            badgeText: '#F8FAFC',
            transferPillBg: '#2BB673',
            transferPillBorder: '#34D399',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(255, 255, 255, 0.09)',
            priceGlassMid: 'rgba(15, 26, 48, 0.72)',
            priceGlassBot: 'rgba(7, 11, 22, 0.88)',
            priceBorder: 'rgba(56, 189, 248, 0.34)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#94A3B8',
            ctaBg: '#FFB800',
            ctaBgEnd: '#EAB308',
            ctaBorder: '#FEF08A',
            ctaGlow: 'rgba(255, 184, 0, 0.40)',
            ctaText: '#050505',
            flashRibbon: null,
            ribbonBg: '#0284C7',
            ribbonBorder: '#38BDF8',
            ribbonText: '#FFFFFF',
        },
        emerald: {
            key: 'emerald',
            label: 'Esmeralda Pro',
            isLight: false,
            useBurstRays: true,
            bgStops: ['#050C0A', '#0B1D17', '#040807'],
            rayLeftHex: '#10B981',
            rayRightHex: '#06B6D4',
            beamColor: 'rgba(16, 185, 129, 0.032)',
            titleColor: '#FFFFFF',
            subTextColor: '#E4E4E7',
            mutedColor: '#94A3B8',
            categoryColor: '#34D399',
            accentColor: '#10B981',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(16, 185, 129, 0.12)',
            badgeBorder: 'rgba(52, 211, 153, 0.30)',
            badgeText: '#ECFDF5',
            transferPillBg: '#10B981',
            transferPillBorder: '#6EE7B7',
            transferPillText: '#04150E',
            priceGlassTop: 'rgba(255, 255, 255, 0.09)',
            priceGlassMid: 'rgba(10, 29, 23, 0.72)',
            priceGlassBot: 'rgba(5, 12, 10, 0.88)',
            priceBorder: 'rgba(52, 211, 153, 0.34)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#94A3B8',
            ctaBg: '#10B981',
            ctaBgEnd: '#059669',
            ctaBorder: '#6EE7B7',
            ctaGlow: 'rgba(16, 185, 129, 0.42)',
            ctaText: '#04120B',
            flashRibbon: null,
            ribbonBg: '#059669',
            ribbonBorder: '#34D399',
            ribbonText: '#FFFFFF',
        },
        flash: {
            key: 'flash',
            label: 'Oferta Flash',
            isLight: false,
            useBurstRays: true,
            bgStops: ['#0B0406', '#1A0A0E', '#070406'],
            rayLeftHex: '#EF4444',
            rayRightHex: '#F59E0B',
            beamColor: 'rgba(239, 68, 68, 0.038)',
            titleColor: '#FFFFFF',
            subTextColor: '#F4F4F5',
            mutedColor: '#A1A1AA',
            categoryColor: '#FBBF24',
            accentColor: '#FB923C',
            accentBright: '#FACC15',
            badgeBg: 'rgba(255, 255, 255, 0.09)',
            badgeBorder: 'rgba(248, 113, 113, 0.32)',
            badgeText: '#FFFFFF',
            transferPillBg: '#2BB673',
            transferPillBorder: '#34D399',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(255, 255, 255, 0.09)',
            priceGlassMid: 'rgba(32, 14, 18, 0.72)',
            priceGlassBot: 'rgba(12, 7, 9, 0.88)',
            priceBorder: 'rgba(248, 113, 113, 0.35)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#A1A1AA',
            ctaBg: '#EF4444',
            ctaBgEnd: '#DC2626',
            ctaBorder: '#FCA5A5',
            ctaGlow: 'rgba(239, 68, 68, 0.48)',
            ctaText: '#FFFFFF',
            flashRibbon: '⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES',
            ribbonBg: '#DC2626',
            ribbonBorder: '#FCA5A5',
            ribbonText: '#FFFFFF',
        },
        clean: {
            key: 'clean',
            label: 'Editorial Blanco',
            isLight: true,
            useBurstRays: false,
            bgStops: ['#F8FAFC', '#EEF2F6', '#E2E8F0'],
            rayLeftHex: '#F5A623',
            rayRightHex: '#0EA5E9',
            beamColor: 'rgba(15, 23, 42, 0.025)',
            titleColor: '#09090B',
            subTextColor: '#334155',
            mutedColor: '#64748B',
            categoryColor: '#D97706',
            accentColor: '#D97706',
            accentBright: '#B45309',
            badgeBg: 'rgba(15, 23, 42, 0.07)',
            badgeBorder: 'rgba(15, 23, 42, 0.16)',
            badgeText: '#0F172A',
            transferPillBg: '#10B981',
            transferPillBorder: '#059669',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(15, 23, 42, 0.94)',
            priceGlassMid: 'rgba(15, 23, 42, 0.96)',
            priceGlassBot: 'rgba(9, 9, 11, 0.98)',
            priceBorder: 'rgba(245, 166, 35, 0.55)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#94A3B8',
            ctaBg: '#09090B',
            ctaBgEnd: '#1E293B',
            ctaBorder: '#F5A623',
            ctaGlow: 'rgba(15, 23, 42, 0.22)',
            ctaText: '#FFB800',
            flashRibbon: null,
            ribbonBg: '#DC2626',
            ribbonBorder: '#F87171',
            ribbonText: '#FFFFFF',
        },
    };

    const imageCache = new Map();
    const cutoutCache = new Map();

    function formatARS(val) {
        return '$' + Math.round(Number(val) || 0).toLocaleString('es-AR');
    }

    function resolveEffectivePricing(product, cfg, overrides = {}) {
        const rawList = Number(overrides.overrideListPrice);
        const listPrice = (Number.isFinite(rawList) && rawList > 0)
            ? rawList
            : Math.max(0, Number(product?.listPrice || 0));

        const rawPct = overrides.overrideTransferPct !== undefined && overrides.overrideTransferPct !== null && overrides.overrideTransferPct !== ''
            ? Number(overrides.overrideTransferPct)
            : Number(cfg?.transferPct ?? 15);
        const transferPct = Number.isFinite(rawPct) ? Math.max(0, Math.min(90, rawPct)) : 15;

        const rawCuotas = overrides.overrideCuotas !== undefined && overrides.overrideCuotas !== null && overrides.overrideCuotas !== ''
            ? Number(overrides.overrideCuotas)
            : Number(cfg?.cuotas ?? 6);
        const cuotas = Number.isFinite(rawCuotas) ? Math.max(1, Math.round(rawCuotas)) : 6;

        const transferPrice = Math.round(listPrice * (1 - transferPct / 100));
        const cuotaVal = Math.round(listPrice / cuotas);

        return { listPrice, transferPct, cuotas, transferPrice, cuotaVal };
    }

    function hexToRgb(hex) {
        const raw = String(hex || '').trim().replace('#', '');
        if (!/^[0-9a-fA-F]{6}$/.test(raw)) return null;
        return {
            r: parseInt(raw.slice(0, 2), 16),
            g: parseInt(raw.slice(2, 4), 16),
            b: parseInt(raw.slice(4, 6), 16),
        };
    }

    function hexRgba(hex, alpha, fallback = 'rgba(255,255,255,0.2)') {
        const rgb = hexToRgb(hex);
        if (!rgb) return fallback;
        return `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, ${alpha})`;
    }

    function isSameOriginUrl(url) {
        if (!url || /^data:/i.test(url)) return true;
        if (!/^https?:/i.test(url)) return true;
        try {
            return new URL(url, window.location.href).origin === window.location.origin;
        } catch (e) {
            return false;
        }
    }

    function loadSingleImage(src, useAnonymous) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            if (useAnonymous) {
                img.crossOrigin = 'anonymous';
            }
            img.onload = () => resolve(img);
            img.onerror = () => reject(new Error('Image load failed: ' + src));
            img.src = src;
        });
    }

    async function loadCanvasImage(url) {
        if (!url) return null;
        if (imageCache.has(url)) {
            return imageCache.get(url);
        }

        const isExternalHttp = /^https?:\/\//i.test(url) && !isSameOriginUrl(url);
        if (isExternalHttp) {
            const proxied = `?c=Home&a=media_proxy&url=${encodeURIComponent(url)}`;
            try {
                const img = await loadSingleImage(proxied, false);
                imageCache.set(url, img);
                return img;
            } catch (proxyErr) {
                try {
                    const img = await loadSingleImage(url, true);
                    imageCache.set(url, img);
                    return img;
                } catch (directErr) {
                    return null;
                }
            }
        }

        try {
            const img = await loadSingleImage(url, false);
            imageCache.set(url, img);
            return img;
        } catch (err) {
            return null;
        }
    }

    function cropCanvasByAlpha(srcCanvas, alphaMin = 14) {
        try {
            const w = srcCanvas.width;
            const h = srcCanvas.height;
            const ctx = srcCanvas.getContext('2d');
            const data = ctx.getImageData(0, 0, w, h).data;
            let minX = w, minY = h, maxX = -1, maxY = -1;
            let opaqueCount = 0;

            for (let y = 0; y < h; y++) {
                const rowOff = y * w * 4;
                for (let x = 0; x < w; x++) {
                    const a = data[rowOff + x * 4 + 3];
                    if (a > alphaMin) {
                        opaqueCount++;
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                    }
                }
            }

            if (maxX <= minX || maxY <= minY || opaqueCount < 120) {
                return { canvas: srcCanvas, opaqueFraction: 1 };
            }

            const pad = 6;
            const sx = Math.max(0, minX - pad);
            const sy = Math.max(0, minY - pad);
            const sw = Math.min(w - sx, (maxX - minX + 1) + pad * 2);
            const sh = Math.min(h - sy, (maxY - minY + 1) + pad * 2);

            const out = document.createElement('canvas');
            out.width = sw;
            out.height = sh;
            out.getContext('2d').drawImage(srcCanvas, sx, sy, sw, sh, 0, 0, sw, sh);
            return { canvas: out, opaqueFraction: opaqueCount / (w * h) };
        } catch (e) {
            return { canvas: srcCanvas, opaqueFraction: 1 };
        }
    }

    function applySoftVignetteCanvas(img, maxDim = 920) {
        const iw = img.naturalWidth || img.width || 600;
        const ih = img.naturalHeight || img.height || 600;
        const scale = Math.min(1, maxDim / Math.max(iw, ih));
        const w = Math.max(40, Math.round(iw * scale));
        const h = Math.max(40, Math.round(ih * scale));

        const c = document.createElement('canvas');
        c.width = w;
        c.height = h;
        const ctx = c.getContext('2d');
        ctx.drawImage(img, 0, 0, w, h);

        ctx.save();
        ctx.globalCompositeOperation = 'destination-in';
        ctx.translate(w / 2, h / 2);
        const rx = w * 0.49;
        const ry = h * 0.47;
        ctx.scale(1, ry / rx);
        const grad = ctx.createRadialGradient(0, 0, rx * 0.46, 0, 0, rx * 0.99);
        grad.addColorStop(0, 'rgba(0,0,0,1)');
        grad.addColorStop(0.68, 'rgba(0,0,0,0.95)');
        grad.addColorStop(0.88, 'rgba(0,0,0,0.38)');
        grad.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = grad;
        ctx.beginPath();
        ctx.arc(0, 0, rx, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        return c;
    }

    function prepareProductCutout(img, bgMode = 'auto', cacheKeyBase = '') {
        if (!img) return null;
        const mode = bgMode || 'auto';
        const key = `${cacheKeyBase || img.src || 'img'}::${mode}`;
        if (cutoutCache.has(key)) {
            return cutoutCache.get(key);
        }

        const saveCache = (entry) => {
            if (cacheKeyBase || img.src) {
                if (cutoutCache.size > 24) {
                    const firstKey = cutoutCache.keys().next().value;
                    cutoutCache.delete(firstKey);
                }
                cutoutCache.set(key, entry);
            }
            return entry;
        };

        if (mode === 'none') {
            return saveCache({ drawable: img, isCutout: false, isMasked: false });
        }

        if (mode === 'vignette') {
            const masked = applySoftVignetteCanvas(img, 920);
            return saveCache({ drawable: masked, isCutout: false, isMasked: true });
        }

        const iw = img.naturalWidth || img.width || 600;
        const ih = img.naturalHeight || img.height || 600;
        const maxDim = 920;
        const scale = Math.min(1, maxDim / Math.max(iw, ih));
        const w = Math.max(40, Math.round(iw * scale));
        const h = Math.max(40, Math.round(ih * scale));

        const work = document.createElement('canvas');
        work.width = w;
        work.height = h;
        const wctx = work.getContext('2d');
        wctx.drawImage(img, 0, 0, w, h);

        let imgData;
        try {
            imgData = wctx.getImageData(0, 0, w, h);
        } catch (secErr) {
            return saveCache({ drawable: img, isCutout: false, isMasked: false, tainted: true });
        }

        const data = imgData.data;
        const borderSamples = [];
        let borderTransCount = 0;

        for (let i = 0; i < 24; i++) {
            const x = Math.min(w - 1, Math.floor((i / 23) * (w - 1)));
            for (const y of [0, h - 1]) {
                const idx = (y * w + x) * 4;
                if (data[idx + 3] < 200) borderTransCount++;
                borderSamples.push([data[idx], data[idx + 1], data[idx + 2], data[idx + 3]]);
            }
        }
        for (let i = 1; i < 23; i++) {
            const y = Math.min(h - 1, Math.floor((i / 23) * (h - 1)));
            for (const x of [0, w - 1]) {
                const idx = (y * w + x) * 4;
                if (data[idx + 3] < 200) borderTransCount++;
                borderSamples.push([data[idx], data[idx + 1], data[idx + 2], data[idx + 3]]);
            }
        }

        // Imagen que ya trae fondo transparente PNG -> recortar márgenes vacíos para máximo protagonismo
        if (borderTransCount >= Math.floor(borderSamples.length * 0.16)) {
            const cropped = cropCanvasByAlpha(work, 14);
            return saveCache({ drawable: cropped.canvas, isCutout: true, isMasked: false });
        }

        const rs = borderSamples.map((s) => s[0]).sort((a, b) => a - b);
        const gs = borderSamples.map((s) => s[1]).sort((a, b) => a - b);
        const bs = borderSamples.map((s) => s[2]).sort((a, b) => a - b);
        const mid = Math.floor(borderSamples.length / 2);
        const bgR = rs[mid];
        const bgG = gs[mid];
        const bgB = bs[mid];

        let uniformCount = 0;
        for (const [r, g, b] of borderSamples) {
            const d = Math.hypot(r - bgR, g - bgG, b - bgB);
            if (d <= 44) uniformCount++;
        }
        const uniformRatio = uniformCount / Math.max(1, borderSamples.length);
        const bgLuma = 0.299 * bgR + 0.587 * bgG + 0.114 * bgB;

        // Si en modo 'auto' la foto es de ambiente/mano/pasto (bordes no uniformes), aplicar viñeta suave
        if (mode === 'auto' && (uniformRatio < 0.62 || bgLuma < 175)) {
            const masked = applySoftVignetteCanvas(img, 920);
            return saveCache({ drawable: masked, isCutout: false, isMasked: true });
        }

        // Flood fill BFS desde todos los bordes para eliminar fondo sólido/estudio sin afectar detalles interiores
        const total = w * h;
        const visited = new Uint8Array(total);
        const distMap = new Float32Array(total);
        const queue = new Int32Array(total);
        let qHead = 0;
        let qTail = 0;

        const isPureWhiteBg = bgLuma >= 238;
        const tInner = mode === 'cutout' ? (isPureWhiteBg ? 12 : 18) : (isPureWhiteBg ? 10 : 16);
        const tOuter = mode === 'cutout' ? (isPureWhiteBg ? 26 : 40) : (isPureWhiteBg ? 22 : 34);
        const stepLimit = isPureWhiteBg ? 18 : 26;

        const seed = (p) => {
            if (visited[p]) return;
            const i4 = p * 4;
            const d = Math.hypot(data[i4] - bgR, data[i4 + 1] - bgG, data[i4 + 2] - bgB);
            if (d <= tOuter) {
                visited[p] = 1;
                distMap[p] = d;
                queue[qTail++] = p;
            }
        };

        for (let x = 0; x < w; x++) {
            seed(x);
            seed((h - 1) * w + x);
        }
        for (let y = 1; y < h - 1; y++) {
            seed(y * w);
            seed(y * w + (w - 1));
        }

        while (qHead < qTail) {
            const cur = queue[qHead++];
            const cx = cur % w;
            const cy = (cur - cx) / w;
            const ci4 = cur * 4;
            const cr = data[ci4], cg = data[ci4 + 1], cb = data[ci4 + 2];

            const tryNb = (nx, ny) => {
                if (nx < 0 || nx >= w || ny < 0 || ny >= h) return;
                const np = ny * w + nx;
                if (visited[np]) return;
                const ni4 = np * 4;
                const r = data[ni4], g = data[ni4 + 1], b = data[ni4 + 2];
                const dBg = Math.hypot(r - bgR, g - bgG, b - bgB);
                const dStep = Math.hypot(r - cr, g - cg, b - cb);
                if (dBg <= tOuter && dStep <= stepLimit) {
                    visited[np] = 1;
                    distMap[np] = dBg;
                    queue[qTail++] = np;
                }
            };

            tryNb(cx - 1, cy);
            tryNb(cx + 1, cy);
            tryNb(cx, cy - 1);
            tryNb(cx, cy + 1);
        }

        let clearedCount = 0;
        for (let p = 0; p < total; p++) {
            if (!visited[p]) continue;
            const d = distMap[p];
            const i4 = p * 4;
            if (d <= tInner) {
                data[i4 + 3] = 0;
                clearedCount++;
            } else {
                const factor = Math.max(0, Math.min(1, (d - tInner) / Math.max(1, tOuter - tInner)));
                const softAlpha = Math.round(data[i4 + 3] * factor * factor);
                data[i4 + 3] = softAlpha;
                if (softAlpha < 20) clearedCount++;
            }
        }

        // Si un calzado totalmente blanco se fusionó con un fondo blanco > 89%, revertir seguro a viñeta
        const remainingRatio = 1 - (clearedCount / total);
        if (remainingRatio < 0.085) {
            const masked = applySoftVignetteCanvas(img, 920);
            return saveCache({ drawable: masked, isCutout: false, isMasked: true });
        }

        // Suavizado rápido de borde alfa (descontaminación 1px entre píxel eliminado y calzado)
        const alphaCopy = new Uint8ClampedArray(total);
        for (let p = 0; p < total; p++) alphaCopy[p] = data[p * 4 + 3];
        for (let y = 1; y < h - 1; y++) {
            for (let x = 1; x < w - 1; x++) {
                const p = y * w + x;
                const a = alphaCopy[p];
                if (a > 0 && a < 255) {
                    const avg = (
                        alphaCopy[p - 1] + alphaCopy[p + 1] +
                        alphaCopy[p - w] + alphaCopy[p + w] + a * 2
                    ) / 6;
                    data[p * 4 + 3] = Math.round(avg);
                }
            }
        }

        wctx.putImageData(imgData, 0, 0);
        const cropped = cropCanvasByAlpha(work, 18);
        return saveCache({ drawable: cropped.canvas, isCutout: true, isMasked: false });
    }

    function roundRectPath(ctx, x, y, w, h, r) {
        const rad = Math.max(0, Math.min(r, w / 2, h / 2));
        ctx.beginPath();
        ctx.moveTo(x + rad, y);
        ctx.arcTo(x + w, y, x + w, y + h, rad);
        ctx.arcTo(x + w, y + h, x, y + h, rad);
        ctx.arcTo(x, y + h, x, y, rad);
        ctx.arcTo(x, y, x + w, y, rad);
        ctx.closePath();
    }

    function fillRoundRect(ctx, x, y, w, h, r, fillStyle, strokeStyle, lineWidth) {
        roundRectPath(ctx, x, y, w, h, r);
        if (fillStyle) {
            ctx.fillStyle = fillStyle;
            ctx.fill();
        }
        if (strokeStyle) {
            ctx.strokeStyle = strokeStyle;
            ctx.lineWidth = lineWidth || 2;
            ctx.stroke();
        }
    }

    function wrapLines(ctx, text, maxWidth, maxLines) {
        const words = String(text || '').trim().split(/\s+/).filter(Boolean);
        if (!words.length) return ['BOTINES ALTA GAMA'];
        const lines = [];
        let cur = '';
        for (const w of words) {
            const test = cur ? cur + ' ' + w : w;
            if (ctx.measureText(test).width <= maxWidth) {
                cur = test;
            } else {
                if (cur) lines.push(cur);
                cur = w;
                if (lines.length === maxLines) break;
            }
        }
        if (cur && lines.length < maxLines) {
            lines.push(cur);
        }
        if (lines.length === maxLines && words.join(' ').length > lines.join(' ').length) {
            let last = lines[maxLines - 1];
            while (last.length > 3 && ctx.measureText(last + '...').width > maxWidth) {
                last = last.slice(0, -1);
            }
            lines[maxLines - 1] = last.trim() + '...';
        }
        return lines;
    }

    function drawPill(ctx, text, x, y, opts = {}) {
        const fontSize = opts.fontSize || 18;
        const padX = opts.padX || 18;
        const height = opts.height || Math.round(fontSize * 2.1);
        ctx.save();
        ctx.font = `${opts.weight || 800} ${fontSize}px Inter, system-ui, sans-serif`;
        const tw = ctx.measureText(text).width;
        const w = Math.min(opts.maxWidth || 920, tw + padX * 2);

        if (opts.glow) {
            ctx.shadowColor = opts.glow;
            ctx.shadowBlur = 18;
            ctx.shadowOffsetY = 4;
        }
        fillRoundRect(
            ctx,
            x,
            y,
            w,
            height,
            height / 2,
            opts.bg || 'rgba(255,255,255,0.08)',
            opts.border || 'rgba(255,255,255,0.18)',
            opts.lineWidth || 1.5
        );
        ctx.shadowBlur = 0;
        ctx.shadowOffsetY = 0;

        ctx.fillStyle = opts.color || '#FFFFFF';
        ctx.textBaseline = 'middle';
        ctx.textAlign = 'center';
        ctx.fillText(text, x + w / 2, y + height / 2 + 1, w - padX * 1.2);
        ctx.restore();
        return w;
    }

    function drawBackground(ctx, W, H, theme, focalCenter) {
        const cx = focalCenter?.x ?? W * 0.5;
        const cy = focalCenter?.y ?? H * 0.40;

        const baseBg = ctx.createRadialGradient(cx, cy, Math.min(W, H) * 0.05, cx, cy, Math.max(W, H) * 0.85);
        baseBg.addColorStop(0, theme.bgStops[1]);
        baseBg.addColorStop(0.55, theme.bgStops[0]);
        baseBg.addColorStop(1, theme.bgStops[2]);
        ctx.fillStyle = baseBg;
        ctx.fillRect(0, 0, W, H);

        // Franjas arquitectónicas sutiles de estadio
        ctx.save();
        ctx.fillStyle = theme.beamColor;
        for (let i = -1; i < 4; i++) {
            ctx.beginPath();
            const bx = (W * 0.30) * i;
            ctx.moveTo(bx, 0);
            ctx.lineTo(bx + W * 0.14, 0);
            ctx.lineTo(bx - W * 0.22, H);
            ctx.lineTo(bx - W * 0.36, H);
            ctx.closePath();
            ctx.fill();
        }
        ctx.restore();

        if (theme.useBurstRays) {
            const burstR = Math.max(W, H) * 0.56;

            // Resplandor ambiental dual detrás del calzado
            ctx.save();
            ctx.globalCompositeOperation = 'screen';

            const leftSpot = ctx.createRadialGradient(cx - W * 0.09, cy - H * 0.03, 12, cx - W * 0.07, cy - H * 0.02, burstR * 0.72);
            leftSpot.addColorStop(0, hexRgba(theme.rayLeftHex, 0.36));
            leftSpot.addColorStop(0.45, hexRgba(theme.rayLeftHex, 0.14));
            leftSpot.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = leftSpot;
            ctx.fillRect(0, 0, W, H);

            const rightSpot = ctx.createRadialGradient(cx + W * 0.10, cy + H * 0.03, 12, cx + W * 0.08, cy + H * 0.02, burstR * 0.72);
            rightSpot.addColorStop(0, hexRgba(theme.rayRightHex, 0.38));
            rightSpot.addColorStop(0.45, hexRgba(theme.rayRightHex, 0.15));
            rightSpot.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = rightSpot;
            ctx.fillRect(0, 0, W, H);

            // Haces radiales geométricos (Burst)
            const rayCount = 22;
            for (let i = 0; i < rayCount; i++) {
                const angle = (i / rayCount) * Math.PI * 2 + (i % 2 === 0 ? 0.06 : -0.04);
                const spread = (0.045 + ((i * 7) % 5) * 0.018);
                const len = burstR * (0.62 + ((i * 13) % 7) * 0.05);
                const isRightSide = Math.cos(angle - 0.35) >= 0;
                const hex = isRightSide ? theme.rayRightHex : theme.rayLeftHex;
                const baseAlpha = 0.09 + ((i * 5) % 4) * 0.038;

                const gx = cx + Math.cos(angle) * len;
                const gy = cy + Math.sin(angle) * len;
                const rGrad = ctx.createLinearGradient(cx, cy, gx, gy);
                rGrad.addColorStop(0, hexRgba(hex, baseAlpha * 1.45));
                rGrad.addColorStop(0.55, hexRgba(hex, baseAlpha * 0.55));
                rGrad.addColorStop(1, 'rgba(0,0,0,0)');

                ctx.fillStyle = rGrad;
                ctx.beginPath();
                ctx.moveTo(cx, cy);
                ctx.lineTo(cx + Math.cos(angle - spread) * len, cy + Math.sin(angle - spread) * len);
                ctx.lineTo(cx + Math.cos(angle + spread) * len, cy + Math.sin(angle + spread) * len);
                ctx.closePath();
                ctx.fill();
            }

            // Destellos finos / líneas diagonales crisp alrededor del burst
            for (let s = 0; s < 8; s++) {
                const ang = (s / 8) * Math.PI * 2 + 0.38;
                const distEnd = burstR * (0.58 + (s % 3) * 0.11);
                const hex = (s % 2 === 0) ? theme.rayLeftHex : theme.rayRightHex;
                const lGrad = ctx.createLinearGradient(cx, cy, cx + Math.cos(ang) * distEnd, cy + Math.sin(ang) * distEnd);
                lGrad.addColorStop(0, hexRgba(hex, 0.42));
                lGrad.addColorStop(0.65, hexRgba(hex, 0.12));
                lGrad.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.strokeStyle = lGrad;
                ctx.lineWidth = s % 2 === 0 ? 2.4 : 1.5;
                ctx.beginPath();
                ctx.moveTo(cx + Math.cos(ang) * 40, cy + Math.sin(ang) * 40);
                ctx.lineTo(cx + Math.cos(ang) * distEnd, cy + Math.sin(ang) * distEnd);
                ctx.stroke();
            }

            // Partículas / chispas discretas alrededor del calzado (determinísticas)
            let seed = 4219;
            const nextRand = () => {
                seed = (seed * 16807) % 2147483647;
                return (seed - 1) / 2147483646;
            };
            for (let p = 0; p < 58; p++) {
                const ang = nextRand() * Math.PI * 2;
                const rad = (0.14 + Math.pow(nextRand(), 0.72) * 0.48) * Math.min(W, H);
                const px = cx + Math.cos(ang) * rad * 1.15;
                const py = cy + Math.sin(ang) * rad * 0.92;
                const r = 1.1 + nextRand() * 2.4;
                const colorHex = p % 3 === 0 ? '#FFFFFF' : (Math.cos(ang - 0.3) > 0 ? theme.rayRightHex : theme.rayLeftHex);
                const alpha = (0.28 + nextRand() * 0.55) * (1 - rad / (Math.min(W, H) * 0.68));
                if (alpha > 0.06) {
                    ctx.fillStyle = colorHex === '#FFFFFF' ? `rgba(255,255,255,${alpha.toFixed(2)})` : hexRgba(colorHex, alpha);
                    ctx.beginPath();
                    ctx.arc(px, py, r, 0, Math.PI * 2);
                    ctx.fill();
                }
            }
            ctx.restore();
        }

        // Viñeta oscura en bordes superior e inferior para 100% legibilidad del header y el bloque de precio/CTA
        const topFade = ctx.createLinearGradient(0, 0, 0, H * 0.22);
        topFade.addColorStop(0, theme.isLight ? 'rgba(248,250,252,0.85)' : 'rgba(6,7,10,0.84)');
        topFade.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = topFade;
        ctx.fillRect(0, 0, W, H * 0.22);

        const botFade = ctx.createLinearGradient(0, H * 0.62, 0, H);
        botFade.addColorStop(0, 'rgba(0,0,0,0)');
        botFade.addColorStop(0.55, theme.isLight ? 'rgba(226,232,240,0.72)' : 'rgba(7,8,12,0.78)');
        botFade.addColorStop(1, theme.isLight ? 'rgba(226,232,240,0.95)' : 'rgba(5,6,9,0.96)');
        ctx.fillStyle = botFade;
        ctx.fillRect(0, H * 0.62, W, H * 0.38);
    }

    function drawBrandHeader(ctx, logoImg, cfg, theme, x, y, maxW, scaleFactor = 1, socialUser = 'botines_altagama.ok') {
        const logoSize = Math.round(74 * scaleFactor);
        const titleSize = Math.round(37 * scaleFactor);
        const subSize = Math.round(13.5 * scaleFactor);
        const brandName = (cfg?.nombreTienda || 'BOTINES ALTA GAMA').toUpperCase();
        const words = brandName.split(/\s+/);
        const mainWord = words[0] || 'BOTINES';
        const subWords = words.slice(1).join(' ') || 'ALTA GAMA';

        ctx.save();
        let startX = x;

        if (logoImg) {
            const glow = ctx.createRadialGradient(
                startX + logoSize / 2,
                y + logoSize / 2,
                logoSize * 0.08,
                startX + logoSize / 2,
                y + logoSize / 2,
                logoSize * 0.72
            );
            glow.addColorStop(0, hexRgba(theme.accentColor, 0.34));
            glow.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = glow;
            ctx.beginPath();
            ctx.arc(startX + logoSize / 2, y + logoSize / 2, logoSize * 0.72, 0, Math.PI * 2);
            ctx.fill();

            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(logoImg, startX + 2, y + 2, logoSize - 4, logoSize - 4);
            startX += logoSize + Math.round(16 * scaleFactor);
        }

        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        ctx.font = `italic 700 ${titleSize}px Oswald, Impact, sans-serif`;
        ctx.fillStyle = theme.titleColor;
        ctx.fillText(mainWord, startX, y + Math.round(4 * scaleFactor));

        ctx.font = `800 ${subSize}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.categoryColor || theme.accentColor;
        const spacedSub = subWords.split('').join(' ');
        ctx.fillText(spacedSub, startX + 2, y + Math.round(46 * scaleFactor));

        if (socialUser) {
            ctx.font = `600 ${Math.round(20 * scaleFactor)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.mutedColor;
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';
            ctx.fillText(`@${socialUser}`, x + maxW, y + logoSize / 2);
        }
        ctx.restore();
        return logoSize;
    }

    function drawProductHero(ctx, prodImg, logoImg, theme, box, options = {}) {
        const { x, y, w, h } = box;
        const scale = options.scale || 1;
        const fitMode = options.fitMode === 'cover' ? 'cover' : 'contain';
        const bgMode = options.bgMode || 'auto';
        const zoom = Math.max(0.55, Math.min(1.85, Number(options.zoom) || 1));
        const offsetX = Math.max(-40, Math.min(40, Number(options.offsetX) || 0));
        const offsetY = Math.max(-40, Math.min(40, Number(options.offsetY) || 0));
        const rotDeg = Number(options.rotationDeg) || 0;
        const rotRad = (rotDeg * Math.PI) / 180;

        const cx = x + w / 2 + (offsetX / 100) * w * 0.55;
        const cy = y + h / 2 + (offsetY / 100) * h * 0.55;

        if (!prodImg) {
            if (logoImg) {
                const fb = Math.min(w, h) * 0.42;
                ctx.save();
                ctx.globalAlpha = 0.85;
                ctx.drawImage(logoImg, x + (w - fb) / 2, y + (h - fb) / 2, fb, fb);
                ctx.restore();
            }
            return;
        }

        const prepared = prepareProductCutout(prodImg, fitMode === 'cover' ? 'none' : bgMode, options.imageUrl || '');
        const drawable = prepared?.drawable || prodImg;
        const dwOrig = drawable.naturalWidth || drawable.width || 600;
        const dhOrig = drawable.naturalHeight || drawable.height || 600;

        if (fitMode === 'cover') {
            // Cover limpio con bordes suaves fundidos al fondo oscuro (sin recuadro blanco duro)
            const frameR = Math.round(30 * scale);
            const coverScale = Math.max(w / dwOrig, h / dhOrig) * zoom;
            const dw = dwOrig * coverScale;
            const dh = dhOrig * coverScale;

            ctx.save();
            roundRectPath(ctx, x, y, w, h, frameR);
            ctx.clip();
            ctx.translate(cx, cy);
            if (rotRad) ctx.rotate(rotRad);
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(drawable, -dw / 2, -dh / 2, dw, dh);
            ctx.restore();

            ctx.save();
            roundRectPath(ctx, x, y, w, h, frameR);
            ctx.strokeStyle = theme.isLight ? 'rgba(15,23,42,0.14)' : 'rgba(255,255,255,0.16)';
            ctx.lineWidth = 2;
            ctx.stroke();
            ctx.restore();
            return;
        }

        // Fit Contain Pro: flotante libre sobre rayos de estadio, escalado a sus límites reales
        const padW = w * 0.04;
        const padH = h * 0.05;
        const targetW = w - padW * 2;
        const targetH = h - padH * 2;
        const absCos = Math.abs(Math.cos(rotRad));
        const absSin = Math.abs(Math.sin(rotRad));
        const rotFactorW = absCos + absSin * (dhOrig / dwOrig);
        const rotFactorH = absCos + absSin * (dwOrig / dhOrig);
        const baseScale = Math.min(targetW / (dwOrig * rotFactorW), targetH / (dhOrig * rotFactorH));
        const finalScale = baseScale * zoom;

        const dw = dwOrig * finalScale;
        const dh = dhOrig * finalScale;

        // Sombra de contacto realista debajo del calzado
        ctx.save();
        ctx.translate(cx, Math.min(y + h - 14 * scale, cy + dh * 0.44 + 26 * scale));
        ctx.scale(1, 0.17);
        const shadowR = Math.max(dw * 0.44, 150 * scale);
        const floorShadow = ctx.createRadialGradient(0, 0, shadowR * 0.08, 0, 0, shadowR);
        floorShadow.addColorStop(0, theme.isLight ? 'rgba(15,23,42,0.26)' : 'rgba(0,0,0,0.72)');
        floorShadow.addColorStop(0.55, theme.isLight ? 'rgba(15,23,42,0.10)' : 'rgba(0,0,0,0.34)');
        floorShadow.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = floorShadow;
        ctx.beginPath();
        ctx.arc(0, 0, shadowR, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        // Resplandor neón detrás de la silueta del calzado
        ctx.save();
        ctx.translate(cx, cy);
        if (rotRad) ctx.rotate(rotRad);
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';

        if (prepared?.isCutout || prepared?.isMasked) {
            ctx.save();
            ctx.shadowColor = hexRgba(theme.rayRightHex || theme.accentColor, 0.46);
            ctx.shadowBlur = Math.round(42 * scale);
            ctx.shadowOffsetX = Math.round(6 * scale);
            ctx.shadowOffsetY = Math.round(4 * scale);
            ctx.drawImage(drawable, -dw / 2, -dh / 2, dw, dh);
            ctx.restore();

            ctx.save();
            ctx.shadowColor = 'rgba(0, 0, 0, 0.65)';
            ctx.shadowBlur = Math.round(32 * scale);
            ctx.shadowOffsetY = Math.round(20 * scale);
            ctx.drawImage(drawable, -dw / 2, -dh / 2, dw, dh);
            ctx.restore();
        } else {
            // Foto rectangular original (bgMode === 'none' o tainted): marco elegante con sombra
            const rad = Math.round(24 * scale);
            ctx.save();
            ctx.shadowColor = 'rgba(0,0,0,0.62)';
            ctx.shadowBlur = Math.round(34 * scale);
            ctx.shadowOffsetY = Math.round(16 * scale);
            roundRectPath(ctx, -dw / 2, -dh / 2, dw, dh, rad);
            ctx.fillStyle = 'rgba(0,0,0,0.01)';
            ctx.fill();
            ctx.restore();

            roundRectPath(ctx, -dw / 2, -dh / 2, dw, dh, rad);
            ctx.clip();
            ctx.drawImage(drawable, -dw / 2, -dh / 2, dw, dh);
        }
        ctx.restore();

        // Marca de agua esquina solo si se habilita explícitamente (por defecto oculta para limpieza visual)
        if (options.watermarkLogo && logoImg) {
            const wmSize = Math.round(50 * scale);
            const wmX = x + w - wmSize - Math.round(12 * scale);
            const wmY = y + h - wmSize - Math.round(12 * scale);
            ctx.save();
            ctx.globalAlpha = 0.72;
            ctx.drawImage(logoImg, wmX, wmY, wmSize, wmSize);
            ctx.restore();
        }
    }

    const PRICE_BOX_BASE_H = 192;

    function drawPricingBox(ctx, pricing, theme, x, y, w, scale = 1, showPrice = true) {
        if (!showPrice) return 0;
        const { listPrice, transferPct, cuotas, transferPrice, cuotaVal } = pricing;
        const boxH = Math.round(PRICE_BOX_BASE_H * scale);
        const padX = Math.round(34 * scale);
        const rad = Math.round(28 * scale);

        ctx.save();
        // Fondo Glassmorphism translúcido + reflejo diagonal elegante
        ctx.shadowColor = 'rgba(0, 0, 0, 0.45)';
        ctx.shadowBlur = Math.round(26 * scale);
        ctx.shadowOffsetY = Math.round(12 * scale);

        const glassGrad = ctx.createLinearGradient(x, y, x + w, y + boxH);
        glassGrad.addColorStop(0, theme.priceGlassTop);
        glassGrad.addColorStop(0.45, theme.priceGlassMid);
        glassGrad.addColorStop(1, theme.priceGlassBot);
        fillRoundRect(ctx, x, y, w, boxH, rad, glassGrad, null, 0);
        ctx.shadowBlur = 0;
        ctx.shadowOffsetY = 0;

        // Reflejo diagonal cristalino dentro de la tarjeta
        ctx.save();
        roundRectPath(ctx, x, y, w, boxH, rad);
        ctx.clip();

        const sheenGrad = ctx.createLinearGradient(x, y, x + w * 0.85, y + boxH);
        sheenGrad.addColorStop(0, 'rgba(255, 255, 255, 0.11)');
        sheenGrad.addColorStop(0.55, 'rgba(255, 255, 255, 0.03)');
        sheenGrad.addColorStop(1, 'rgba(255, 255, 255, 0)');
        ctx.fillStyle = sheenGrad;
        ctx.beginPath();
        ctx.moveTo(x, y);
        ctx.lineTo(x + w * 0.72, y);
        ctx.lineTo(x + w * 0.44, y + boxH);
        ctx.lineTo(x, y + boxH);
        ctx.closePath();
        ctx.fill();

        // Línea de brillo superior (specular rim)
        const topHighlight = ctx.createLinearGradient(x, y, x + w, y);
        topHighlight.addColorStop(0, 'rgba(255, 255, 255, 0.08)');
        topHighlight.addColorStop(0.5, 'rgba(255, 255, 255, 0.42)');
        topHighlight.addColorStop(1, 'rgba(255, 255, 255, 0.08)');
        ctx.fillStyle = topHighlight;
        ctx.fillRect(x + rad * 0.5, y, w - rad, 2);
        ctx.restore();

        // Borde fino glass
        roundRectPath(ctx, x, y, w, boxH, rad);
        ctx.strokeStyle = theme.priceBorder;
        ctx.lineWidth = Math.max(1.5, 1.8 * scale);
        ctx.stroke();

        // Textos internos
        ctx.textBaseline = 'top';
        ctx.textAlign = 'left';
        ctx.font = `800 ${Math.round(17.5 * scale)}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.priceAccent || '#34D399';
        ctx.fillText(`TRANSFERENCIA BANCARIA (-${Math.round(transferPct)}% OFF)`, x + padX, y + Math.round(24 * scale));

        if (listPrice > 0) {
            ctx.font = `600 ${Math.round(21.5 * scale)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.listPriceColor;
            ctx.textAlign = 'right';
            const listTxt = `Lista ${formatARS(listPrice)}`;
            const listW = ctx.measureText(listTxt).width;
            const lxRight = x + w - padX;
            const ly = y + Math.round(22 * scale);
            ctx.fillText(listTxt, lxRight, ly);

            ctx.strokeStyle = theme.listPriceColor;
            ctx.lineWidth = Math.max(2, 2.2 * scale);
            ctx.beginPath();
            ctx.moveTo(lxRight - listW - 3, ly + Math.round(11 * scale));
            ctx.lineTo(lxRight + 3, ly + Math.round(11 * scale));
            ctx.stroke();
        }

        ctx.textAlign = 'left';
        let trFont = Math.round(74 * scale);
        const trText = formatARS(transferPrice);
        ctx.font = `900 ${trFont}px Inter, system-ui, sans-serif`;
        const maxPriceW = w - padX * 2;
        while (trFont > Math.round(42 * scale) && ctx.measureText(trText).width > maxPriceW) {
            trFont -= 2;
            ctx.font = `900 ${trFont}px Inter, system-ui, sans-serif`;
        }
        ctx.fillStyle = theme.priceTextColor;
        ctx.fillText(trText, x + padX, y + Math.round(52 * scale));

        ctx.font = `700 ${Math.round(20 * scale)}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.priceCuotaColor || '#EAB308';
        ctx.fillText(
            `💳 ${cuotas} cuotas sin interés de ${formatARS(cuotaVal)} · Envío todo el país`,
            x + padX,
            y + Math.round(140 * scale),
            maxPriceW
        );
        ctx.restore();
        return boxH;
    }

    function drawCtaButton(ctx, label, x, y, w, h, theme, scale = 1) {
        ctx.save();
        ctx.shadowColor = theme.ctaGlow || 'rgba(0,0,0,0.45)';
        ctx.shadowBlur = Math.round(30 * scale);
        ctx.shadowOffsetY = Math.round(8 * scale);

        const grad = ctx.createLinearGradient(x, y, x, y + h);
        grad.addColorStop(0, theme.ctaBg);
        grad.addColorStop(1, theme.ctaBgEnd || theme.ctaBg);
        fillRoundRect(ctx, x, y, w, h, h / 2, grad, theme.ctaBorder, Math.max(1.5, 2 * scale));
        ctx.shadowBlur = 0;
        ctx.shadowOffsetY = 0;

        // Sutil brillo superior interior del botón
        ctx.save();
        roundRectPath(ctx, x + 2, y + 2, w - 4, h * 0.45, h / 2);
        const topSheen = ctx.createLinearGradient(0, y, 0, y + h * 0.45);
        topSheen.addColorStop(0, 'rgba(255,255,255,0.22)');
        topSheen.addColorStop(1, 'rgba(255,255,255,0)');
        ctx.fillStyle = topSheen;
        ctx.fill();
        ctx.restore();

        ctx.font = `800 ${Math.round(24 * scale)}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.ctaText;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(label, x + w / 2, y + h / 2 + 1, w - 44);
        ctx.restore();
    }

    function drawColorSwatches(ctx, product, colorsMap, theme, x, y, scale = 1, maxW = 700, selectedColor = '') {
        const colors = Array.isArray(product.colors) ? product.colors.slice(0, 6) : [];
        const sizes = Array.isArray(product.sizes) ? product.sizes.slice(0, 6) : [];
        if (!colors.length && !sizes.length) return 0;

        const r = Math.round(11 * scale);
        let cx = x + r;
        const cy = y + r;
        const activeName = (selectedColor && colors.includes(selectedColor)) ? selectedColor : (colors[0] || '');
        if (colors.length) {
            colors.forEach((cName) => {
                const isSelected = activeName === cName;
                const drawR = isSelected ? r + Math.round(2 * scale) : r;
                ctx.save();
                ctx.beginPath();
                ctx.arc(cx, cy, drawR, 0, Math.PI * 2);
                ctx.fillStyle = (colorsMap && colorsMap[cName]) || '#26262C';
                ctx.fill();
                ctx.strokeStyle = isSelected ? theme.accentBright : 'rgba(255,255,255,0.28)';
                ctx.lineWidth = isSelected ? Math.max(2.5, 3 * scale) : Math.max(1.5, 2 * scale);
                ctx.stroke();
                ctx.restore();
                cx += r * 2 + Math.round(10 * scale);
            });
        } else {
            cx = x;
        }

        const labelParts = [];
        if (activeName && activeName !== 'Único') labelParts.push(`Color: ${activeName}`);
        if (sizes.length) labelParts.push(`Talles: ${sizes.join(' · ')}`);
        if (labelParts.length) {
            const textX = colors.length ? cx + Math.round(6 * scale) : x;
            const availW = Math.max(80, (x + maxW) - textX);
            ctx.save();
            ctx.font = `600 ${Math.round(17 * scale)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.mutedColor;
            ctx.textBaseline = 'middle';
            ctx.fillText(labelParts.join(' · '), textX, cy + 1, availW);
            ctx.restore();
        }
        return r * 2 + 4;
    }

    function drawTopBadgesRows(ctx, product, pricing, theme, x, y, maxW, scale = 1, promoText = '') {
        const pct = Math.round(pricing.transferPct);
        const rawBadges = Array.isArray(product.badges)
            ? product.badges.map((b) => String(b || '').trim().toUpperCase()).filter(Boolean)
            : [];
        const rawTags = Array.isArray(product.tags)
            ? product.tags.map((t) => String(t || '').trim().toUpperCase()).filter(Boolean)
            : [];
        const primarySpec = rawTags.find((t) => t !== 'HOT')
            || rawBadges.find((b) => b !== 'HOT' && !b.includes('🔥'))
            || (product.type === 'ropa' ? 'ROPA PRO' : 'FG ELITE');

        const activeRibbon = (promoText && promoText.trim())
            ? promoText.trim().toUpperCase()
            : (theme.flashRibbon || (product.isOffer ? '⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES' : ''));

        let curY = y;
        if (activeRibbon) {
            drawPill(ctx, activeRibbon, x, curY, {
                fontSize: Math.round(16 * scale),
                height: Math.round(37 * scale),
                padX: Math.round(18 * scale),
                bg: theme.ribbonBg || '#C81E3A',
                border: theme.ribbonBorder || '#FB7185',
                color: theme.ribbonText || '#FFFFFF',
                glow: hexRgba(theme.ribbonBg || '#C81E3A', 0.35),
                maxWidth: maxW,
            });
            curY += Math.round(48 * scale);
        }

        let px = x;
        const pFont = Math.round(15.5 * scale);
        const pH = Math.round(36 * scale);

        const w1 = drawPill(ctx, primarySpec, px, curY, {
            fontSize: pFont,
            height: pH,
            padX: Math.round(16 * scale),
            bg: theme.badgeBg,
            border: theme.badgeBorder,
            color: theme.badgeText,
            maxWidth: maxW * 0.48,
        });
        px += w1 + Math.round(10 * scale);

        if (pct > 0) {
            drawPill(ctx, `-${pct}% TRANSF.`, px, curY, {
                fontSize: pFont,
                height: pH,
                padX: Math.round(16 * scale),
                bg: theme.transferPillBg,
                border: theme.transferPillBorder,
                color: theme.transferPillText,
                glow: hexRgba(theme.transferPillBg, 0.28),
                maxWidth: maxW * 0.42,
            });
        }
        return (curY + pH) - y;
    }

    function resolveThemeAccent(baseTheme, customAccentHex, customSecondaryHex) {
        const primary = hexToRgb(customAccentHex);
        const secondary = hexToRgb(customSecondaryHex);
        if (!primary && !secondary) return baseTheme;

        const out = { ...baseTheme, useBurstRays: true };
        if (primary) {
            const clean = '#' + String(customAccentHex).trim().replace('#', '').toUpperCase();
            const norm = [primary.r, primary.g, primary.b].map((v) => {
                const s = v / 255;
                return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
            });
            const lum = 0.2126 * norm[0] + 0.7152 * norm[1] + 0.0722 * norm[2];
            out.rayLeftHex = clean;
            out.accentColor = clean;
            out.accentBright = clean;
            out.categoryColor = clean;
            out.ctaBg = clean;
            out.ctaBgEnd = clean;
            out.ctaBorder = hexRgba(clean, 0.92);
            out.ctaGlow = hexRgba(clean, 0.44);
            out.ctaText = lum > 0.50 ? '#050505' : '#FFFFFF';
            out.priceBorder = hexRgba(clean, 0.42);
        }
        if (secondary) {
            out.rayRightHex = '#' + String(customSecondaryHex).trim().replace('#', '').toUpperCase();
        } else if (primary) {
            out.rayRightHex = out.rayLeftHex;
        }
        return out;
    }

    async function renderPlaque(canvas, params) {
        if (!canvas) return null;
        const {
            product = {},
            cfg = {},
            colorsMap = {},
            formatKey = 'story',
            themeKey = 'neon',
            customAccentHex = '',
            customSecondaryHex = '',
            selectedColor = '',
            imageUrl = '',
            fitMode = 'contain',
            bgMode = 'auto',
            zoom = 1,
            offsetX = 0,
            offsetY = 0,
            rotationDeg = null,
            promoText = '',
            ctaText = '',
            showLogo = true,
            showPrice = true,
            showSpecs = false,
            watermarkLogo = false,
            showLocationBadge = true,
            overrideListPrice = null,
            overrideTransferPct = null,
            overrideCuotas = null,
            logoUrl = 'public/assets/img/panther-logo.png?v=3',
        } = params || {};

        const preset = PRESETS[formatKey] || PRESETS.story;
        const theme = resolveThemeAccent(THEMES[themeKey] || THEMES.neon, customAccentHex, customSecondaryHex);
        const pricing = resolveEffectivePricing(product, cfg, {
            overrideListPrice,
            overrideTransferPct,
            overrideCuotas,
        });

        canvas.width = preset.width;
        canvas.height = preset.height;
        const ctx = canvas.getContext('2d');
        const W = preset.width;
        const H = preset.height;

        if (document.fonts && document.fonts.ready) {
            try {
                await Promise.race([
                    document.fonts.ready,
                    new Promise((resolve) => setTimeout(resolve, 450)),
                ]);
            } catch (e) {}
        }

        const chosenImg = imageUrl || (product.images && product.images[0]) || '';
        const [logoImg, prodImg] = await Promise.all([
            loadCanvasImage(logoUrl),
            loadCanvasImage(chosenImg),
        ]);

        const focalCenter = preset.key === 'landscape'
            ? { x: W * 0.27, y: H * 0.50 }
            : (preset.key === 'story' ? { x: W * 0.50, y: H * 0.375 } : { x: W * 0.50, y: H * 0.36 });

        drawBackground(ctx, W, H, theme, focalCenter);

        const socialUser = (cfg?.usuarioSocial || 'botines_altagama.ok').replace(/^@/, '');
        const resolvedCta = (ctaText && ctaText.trim()) || 'PEDÍ EL TUYO AHORA';
        const brandPart = product.marca ? (' · ' + product.marca) : '';
        const catTxt = ((product.category || (product.type === 'ropa' ? 'ROPA DEPORTIVA' : 'CÉSPED NATURAL')) + brandPart).toUpperCase();
        const effectiveRot = (rotationDeg !== null && rotationDeg !== undefined && rotationDeg !== '')
            ? Number(rotationDeg)
            : ((product.type !== 'ropa' && fitMode !== 'cover') ? -7 : 0);

        const footerLoc = showLocationBadge ? 'BAHÍA BLANCA  ·  ' : '';
        const footerLine = `BOTINES ALTA GAMA  ·  ${footerLoc}@${socialUser}`;

        if (preset.key === 'landscape') {
            const padX = 64;
            const safeTop = 52;
            const safeBot = 68;
            const leftW = 870;
            const rightX = padX + leftW + 48;
            const rightW = W - rightX - padX;

            drawProductHero(ctx, prodImg, logoImg, theme, {
                x: padX,
                y: safeTop + 18,
                w: leftW,
                h: H - safeTop - safeBot - 32,
            }, {
                fitMode,
                bgMode,
                zoom,
                offsetX,
                offsetY,
                rotationDeg: effectiveRot,
                imageUrl: chosenImg,
                scale: 1.05,
                watermarkLogo: showLogo && watermarkLogo,
            });

            let ry = safeTop;
            if (showLogo) {
                const lh = drawBrandHeader(ctx, logoImg, cfg, theme, rightX, ry, rightW, 0.96, socialUser);
                ry += lh + 24;
            }

            const badgesH = drawTopBadgesRows(ctx, product, pricing, theme, rightX, ry, rightW, 0.94, promoText);
            ry += badgesH + 24;

            const footerY = H - safeBot - 20;
            const ctaH = 72;
            const ctaY = footerY - 24 - ctaH;
            const priceScaleL = 0.94;
            const priceBoxH = showPrice ? Math.round(PRICE_BOX_BASE_H * priceScaleL) : 0;
            const priceY = showPrice ? (ctaY - 22 - priceBoxH) : ctaY;

            const rawTitle = (product.name || 'Botines Alta Gama').toUpperCase();
            const lTitleFont = rawTitle.length <= 12 ? 90 : (rawTitle.length <= 24 ? 72 : 56);
            const lLineStep = Math.round(lTitleFont * 1.08);
            ctx.font = `italic 700 ${lTitleFont}px Oswald, Impact, sans-serif`;
            const lines = wrapLines(ctx, rawTitle, rightW, 2);

            const specList = (showSpecs && Array.isArray(product.specs) && product.specs.length) ? product.specs.slice(0, 2) : [];
            const availMid = Math.max(0, (priceY - 18) - ry);
            const blockH = 34 + lines.length * lLineStep + (specList.length ? 36 : 0);
            ry += Math.max(0, Math.round((availMid - blockH) * 0.45));

            ctx.save();
            ctx.font = '800 20px Inter, system-ui, sans-serif';
            ctx.fillStyle = theme.categoryColor || theme.accentColor;
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            ctx.fillText(catTxt, rightX, ry, rightW - 110);
            ctx.fillStyle = theme.accentBright;
            ctx.textAlign = 'right';
            ctx.fillText(`★ ${Number(product.rating || 5).toFixed(1)}`, rightX + rightW, ry);
            ctx.restore();
            ry += 34;

            ctx.save();
            ctx.font = `italic 700 ${lTitleFont}px Oswald, Impact, sans-serif`;
            ctx.fillStyle = theme.titleColor;
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            lines.forEach((ln) => {
                ctx.fillText(ln, rightX, ry);
                ry += lLineStep;
            });
            ctx.restore();
            ry += 14;

            if (showSpecs) {
                const swH = drawColorSwatches(ctx, product, colorsMap, theme, rightX, ry, 1.0, rightW, selectedColor);
                if (swH > 0) ry += swH + 14;
                if (specList.length && ry + 26 < priceY - 10) {
                    ctx.save();
                    ctx.font = '600 18.5px Inter, system-ui, sans-serif';
                    ctx.fillStyle = theme.subTextColor;
                    ctx.textBaseline = 'top';
                    ctx.fillText(specList.map((s) => `• ${s}`).join('   '), rightX, ry, rightW);
                    ctx.restore();
                }
            }

            if (showPrice) {
                drawPricingBox(ctx, pricing, theme, rightX, priceY, rightW, priceScaleL, true);
            }
            drawCtaButton(ctx, resolvedCta, rightX, ctaY, rightW, ctaH, theme, 0.94);

            ctx.save();
            ctx.font = '600 17px Inter, system-ui, sans-serif';
            ctx.fillStyle = theme.mutedColor;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'top';
            ctx.fillText(footerLine, rightX + rightW / 2, footerY, rightW - 20);
            ctx.restore();
            return canvas;
        }

        // Formatos Verticales & Cuadrado (9:16 Story, 4:5 Portrait, 1:1 Post) — Full-Bleed Estadio
        const isStory = preset.key === 'story';
        const isPost = preset.key === 'post';
        const padX = isPost ? 48 : 62;
        const innerW = W - padX * 2;
        const safeTop = isStory ? 140 : (isPost ? 40 : 54);
        const safeBottom = isStory ? 160 : (isPost ? 40 : 54);

        let curY = safeTop;
        const headerScale = isPost ? 0.80 : (isStory ? 1.0 : 0.88);
        if (showLogo) {
            const lh = drawBrandHeader(ctx, logoImg, cfg, theme, padX, curY, innerW, headerScale, socialUser);
            curY += lh + (isPost ? 14 : (isStory ? 22 : 16));
        }

        const pillScale = isPost ? 0.80 : (isStory ? 1.0 : 0.88);
        const badgesH = drawTopBadgesRows(ctx, product, pricing, theme, padX, curY, innerW, pillScale, promoText);
        curY += badgesH + (isPost ? 10 : (isStory ? 14 : 12));

        // Calcular anclaje exacto desde abajo para respetar Zonas Seguras (>= 160px abajo en 9:16)
        const footerFont = isPost ? 15.5 : (isStory ? 19.5 : 17.5);
        const footerY = H - safeBottom - footerFont - 4;
        const footerToCtaGap = isPost ? 14 : (isStory ? 26 : 18);
        const ctaH = isPost ? 62 : (isStory ? 84 : 70);
        const ctaY = footerY - footerToCtaGap - ctaH;

        const priceScale = isPost ? 0.77 : (isStory ? 1.0 : 0.86);
        const priceBoxH = showPrice ? Math.round(PRICE_BOX_BASE_H * priceScale) : 0;
        const priceToCtaGap = showPrice ? (isPost ? 14 : (isStory ? 24 : 18)) : 0;
        const priceY = showPrice ? (ctaY - priceToCtaGap - priceBoxH) : ctaY;

        const rawTitle = (product.name || 'Botines Alta Gama').toUpperCase();
        const titleFont = isStory
            ? (rawTitle.length <= 13 ? 88 : (rawTitle.length <= 24 ? 72 : 58))
            : (isPost
                ? (rawTitle.length <= 14 ? 54 : (rawTitle.length <= 24 ? 46 : 38))
                : (rawTitle.length <= 14 ? 68 : (rawTitle.length <= 24 ? 56 : 46)));
        const lineStep = Math.round(titleFont * 1.08);
        ctx.font = `italic 700 ${titleFont}px Oswald, Impact, sans-serif`;
        const titleLines = wrapLines(ctx, rawTitle, innerW, 2);

        const catSize = isPost ? 18 : (isStory ? 22 : 20);
        const catToTitleGap = isPost ? 6 : 10;
        const swEstimate = showSpecs ? (isPost ? 32 : 42) : 0;
        const specRaw = (showSpecs && Array.isArray(product.specs) && product.specs.length) ? product.specs.slice(0, 2) : [];
        const specTextH = (showSpecs && specRaw.length) ? (isPost ? 22 : 28) : 0;
        const idBlockToPriceGap = showSpecs ? (isPost ? 16 : (isStory ? 28 : 20)) : (isPost ? 20 : (isStory ? 44 : 28));

        const idBlockH = catSize + catToTitleGap + (titleLines.length * lineStep) + (showSpecs ? (12 + swEstimate + specTextH) : 0);
        const idStartY = priceY - idBlockToPriceGap - idBlockH;

        const stageGapTop = isPost ? 6 : 10;
        const stageGapBot = isPost ? 12 : (isStory ? 24 : 16);
        const stageY = curY + stageGapTop;
        const stageH = Math.max(isPost ? 280 : 380, idStartY - stageGapBot - stageY);

        drawProductHero(ctx, prodImg, logoImg, theme, {
            x: padX - (isPost ? 10 : 18),
            y: stageY,
            w: innerW + (isPost ? 20 : 36),
            h: stageH,
        }, {
            fitMode,
            bgMode,
            zoom,
            offsetX,
            offsetY,
            rotationDeg: effectiveRot,
            imageUrl: chosenImg,
            scale: isPost ? 0.85 : (isStory ? 1.05 : 0.94),
            watermarkLogo: showLogo && watermarkLogo,
        });

        let ty = idStartY;
        ctx.save();
        ctx.font = `800 ${catSize}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.categoryColor || theme.accentColor;
        ctx.textBaseline = 'top';
        ctx.textAlign = 'left';
        ctx.fillText(catTxt, padX, ty, innerW - 115);
        ctx.fillStyle = theme.accentBright;
        ctx.textAlign = 'right';
        ctx.fillText(`★ ${Number(product.rating || 5).toFixed(1)}`, padX + innerW, ty);
        ctx.restore();
        ty += catSize + catToTitleGap;

        ctx.save();
        ctx.font = `italic 700 ${titleFont}px Oswald, Impact, sans-serif`;
        ctx.fillStyle = theme.titleColor;
        ctx.textBaseline = 'top';
        ctx.textAlign = 'left';
        titleLines.forEach((ln) => {
            ctx.fillText(ln, padX, ty);
            ty += lineStep;
        });
        ctx.restore();

        if (showSpecs) {
            ty += 12;
            const swH = drawColorSwatches(ctx, product, colorsMap, theme, padX, ty, isPost ? 0.86 : 1.0, innerW, selectedColor);
            if (swH > 0) ty += swH + 10;
            if (specRaw.length && ty + 24 < priceY - 8) {
                ctx.save();
                ctx.font = `600 ${isPost ? 15.5 : 18}px Inter, system-ui, sans-serif`;
                ctx.fillStyle = theme.subTextColor;
                ctx.textBaseline = 'top';
                ctx.textAlign = 'left';
                ctx.fillText(specRaw.map((s) => `• ${s}`).join('   '), padX, ty, innerW);
                ctx.restore();
            }
        }

        if (showPrice) {
            drawPricingBox(ctx, pricing, theme, padX, priceY, innerW, priceScale, true);
        }

        drawCtaButton(ctx, resolvedCta, padX, ctaY, innerW, ctaH, theme, isPost ? 0.84 : (isStory ? 1.0 : 0.90));

        ctx.save();
        ctx.font = `600 ${footerFont}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.mutedColor;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'top';
        ctx.fillText(footerLine, W / 2, footerY);
        ctx.restore();

        return canvas;
    }

    function canvasToBlob(canvas, mimeType = 'image/png', quality = 0.92) {
        return new Promise((resolve, reject) => {
            canvas.toBlob((blob) => {
                if (blob) resolve(blob);
                else reject(new Error('No se pudo exportar la placa'));
            }, mimeType, quality);
        });
    }

    function makeFileName(product, formatKey, mimeType = 'image/png') {
        const slug = String(product?.name || 'botines-alta-gama')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .slice(0, 40) || 'producto';
        const preset = PRESETS[formatKey] || PRESETS.story;
        const ext = mimeType === 'image/jpeg' ? 'jpg' : (mimeType === 'image/webp' ? 'webp' : 'png');
        return `placa-${slug}-${preset.width}x${preset.height}.${ext}`;
    }

    async function downloadPlaque(canvas, product, formatKey, mimeType = 'image/png', quality = 0.92) {
        const blob = await canvasToBlob(canvas, mimeType, quality);
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = makeFileName(product, formatKey, mimeType);
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 4000);
        return blob;
    }

    async function copyPlaqueImage(canvas) {
        if (!navigator.clipboard || typeof ClipboardItem === 'undefined') {
            return false;
        }
        try {
            const blob = await canvasToBlob(canvas, 'image/png', 1.0);
            await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
            return true;
        } catch (e) {
            return false;
        }
    }

    function buildPlatformCaption(platform, product, cfg, productUrl, overrides = {}) {
        const brand = cfg?.nombreTienda || 'BOTINES ALTA GAMA';
        const socialUser = (cfg?.usuarioSocial || 'botines_altagama.ok').replace(/^@/, '');
        const pricing = resolveEffectivePricing(product, cfg, overrides);
        const tr = formatARS(pricing.transferPrice);
        const lista = formatARS(pricing.listPrice);
        const pct = Math.round(pricing.transferPct);
        const cuotasN = pricing.cuotas;
        const cuota = formatARS(pricing.cuotaVal);
        const talles = (product?.sizes && product.sizes.length) ? product.sizes.join(' · ') : 'Consultar disponibilidad';
        const marcaTag = product?.marca ? (' #' + String(product.marca).replace(/[^a-zA-Z0-9]/g, '')) : '';
        const name = product?.name || 'Botines Alta Gama';

        if (platform === 'whatsapp') {
            return `🔥 *${name}* en *${brand}*\n💸 Transferencia (-${pct}% OFF): *${tr}*\n💳 ${cuotasN} cuotas sin interés de *${cuota}* (Lista ${lista})\n👟 Talles disponibles: ${talles}\n📍 Bahía Blanca y envíos a todo el país 🇦🇷\n👉 Miralo acá: ${productUrl}`;
        }
        if (platform === 'facebook') {
            return `⚽ ${name} — Nuevo ingreso en ${brand}\n✅ Transferencia: ${tr} (-${pct}% OFF) | ${cuotasN} cuotas s/i de ${cuota}\n👟 Talles: ${talles}\n📍 Bahía Blanca (entregas locales) y envíos en 24hs a toda Argentina.\n📲 Seguinos @${socialUser} · Compra directa: ${productUrl}`;
        }
        if (platform === 'tiktok') {
            return `🔥 ¿Viste los ${name}? ${tr} por transferencia (-${pct}% OFF) o ${cuotasN} cuotas s/i de ${cuota} ⚽ Talles: ${talles} 👇 @${socialUser} ${productUrl}\n\n#Botines #FutbolBahiaBlanca #BotinesAltaGama${marcaTag}`;
        }
        return `🔥 ${name} disponibles en ${brand}!\n💸 Transferencia: ${tr} (-${pct}% OFF)\n💳 ${cuotasN} cuotas s/i de ${cuota} (Lista: ${lista})\n👟 Talles: ${talles}\n📍 Bahía Blanca · Envíos a todo el país\n📲 IG: @${socialUser} · Pedilo acá: ${productUrl}\n\n#BotinesAltaGama #BotinesBahiaBlanca #FutbolArgentina${marcaTag}`;
    }

    function buildDefaultCaption(product, cfg, productUrl, overrides = {}) {
        return buildPlatformCaption('instagram', product, cfg, productUrl, overrides);
    }

    async function shareToNetwork({ network, canvas, product, cfg, caption, productUrl, formatKey, onStatus }) {
        const notify = (msg) => { if (typeof onStatus === 'function') onStatus(msg); };
        const fileName = makeFileName(product, formatKey, 'image/png');

        let pngFile = null;
        try {
            const blob = await canvasToBlob(canvas, 'image/png', 1.0);
            pngFile = new File([blob], fileName, { type: 'image/png' });
        } catch (e) {
            notify('No se pudo generar la imagen PNG.');
            return;
        }

        const copyCaptionSilent = async () => {
            try { await navigator.clipboard.writeText(caption); return true; } catch (e) { return false; }
        };

        const canShareFiles = Boolean(navigator.share && navigator.canShare && navigator.canShare({ files: [pngFile] }));

        if (network === 'native') {
            if (canShareFiles) {
                try {
                    await navigator.share({ title: product?.name || 'BOTINES ALTA GAMA', text: caption, url: productUrl, files: [pngFile] });
                    notify('Placa y enlace compartidos desde el dispositivo.');
                    return;
                } catch (e) {
                    if (e && e.name === 'AbortError') return;
                }
            } else if (navigator.share) {
                try {
                    await navigator.share({ title: product?.name || 'BOTINES ALTA GAMA', text: caption, url: productUrl });
                    return;
                } catch (e) {
                    if (e && e.name === 'AbortError') return;
                }
            }
            await downloadPlaque(canvas, product, formatKey, 'image/jpeg', 0.9);
            await copyCaptionSilent();
            notify('Placa liviana descargada y texto con link copiado al portapapeles.');
            return;
        }

        if (network === 'instagram' || network === 'tiktok') {
            const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
            if (isMobile && canShareFiles) {
                try {
                    await navigator.share({ title: product?.name || 'BOTINES ALTA GAMA', text: caption, files: [pngFile] });
                    notify('Seleccioná Instagram / Historias / Reels en la hoja de compartir.');
                    return;
                } catch (e) {
                    if (e && e.name === 'AbortError') return;
                }
            }
            await downloadPlaque(canvas, product, formatKey, 'image/png', 1.0);
            await copyCaptionSilent();
            window.open(network === 'tiktok' ? 'https://www.tiktok.com/upload' : 'https://www.instagram.com/', '_blank');
            notify(network === 'tiktok'
                ? 'Placa 9:16 descargada y texto copiado. Subila directo en TikTok.'
                : 'Placa HD descargada y descripción copiada. Subila en tu Historia, Reel o Post de Instagram.');
            return;
        }

        if (network === 'whatsapp') {
            const copiedImg = await copyPlaqueImage(canvas);
            window.open(`https://wa.me/?text=${encodeURIComponent(caption)}`, '_blank');
            notify(copiedImg
                ? 'WhatsApp abierto e imagen copiada (Ctrl+V para enviarla junto al link con vista previa).'
                : 'WhatsApp abierto con el mensaje y el enlace con previsualización del producto.');
            return;
        }

        if (network === 'facebook') {
            await copyCaptionSilent();
            const copiedImg = await copyPlaqueImage(canvas);
            if (!copiedImg) {
                await downloadPlaque(canvas, product, formatKey, 'image/png', 1.0);
            }
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(productUrl)}&quote=${encodeURIComponent(caption)}`, '_blank');
            notify(copiedImg
                ? 'Facebook abierto con previsualización de enlace e imagen copiada.'
                : 'Facebook abierto con previsualización y placa descargada.');
            return;
        }

        if (network === 'x') {
            const copiedImg = await copyPlaqueImage(canvas);
            const tweetText = caption.split('\n').slice(0, 3).join('\n');
            window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(productUrl)}&text=${encodeURIComponent(tweetText)}`, '_blank');
            notify(copiedImg
                ? 'X abierto con enlace e imagen copiada al portapapeles (Ctrl+V).'
                : 'X abierto con la publicación y vista previa.');
            return;
        }

        if (network === 'telegram') {
            window.open(`https://t.me/share/url?url=${encodeURIComponent(productUrl)}&text=${encodeURIComponent(caption)}`, '_blank');
            notify('Telegram abierto con vista previa del producto.');
        }
    }

    global.PantherPlaqueEngine = {
        PRESETS,
        THEMES,
        resolveEffectivePricing,
        renderPlaque,
        downloadPlaque,
        copyPlaqueImage,
        buildDefaultCaption,
        buildPlatformCaption,
        shareToNetwork,
    };
})(window);
