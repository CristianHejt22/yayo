/**
 * Detector & Selector de Color desde Imagen - BOTINES ALTA GAMA
 * Analiza imágenes locales o remotas (vía proxy same-origin), extrae paleta dominante
 * y permite elegir píxeles exactos con clic sobre la foto o EyeDropper nativo.
 */
(function (global) {
    'use strict';

    const PALETTE_CACHE = new Map();

    function resolveReadableUrl(rawUrl) {
        const clean = String(rawUrl || '').trim();
        if (!clean) return '';
        if (clean.startsWith('data:') || clean.startsWith('blob:')) return clean;
        if (clean.startsWith('?c=Home&a=media_proxy')) return clean;
        if (/^https?:\/\//i.test(clean)) {
            try {
                const parsed = new URL(clean, window.location.href);
                if (parsed.origin !== window.location.origin) {
                    return `?c=Home&a=media_proxy&url=${encodeURIComponent(clean)}`;
                }
                return parsed.href;
            } catch (e) {
                return `?c=Home&a=media_proxy&url=${encodeURIComponent(clean)}`;
            }
        }
        return clean;
    }

    function clampByte(n) {
        return Math.max(0, Math.min(255, Math.round(Number(n) || 0)));
    }

    function rgbToHex(r, g, b) {
        return '#' + [r, g, b].map((c) => clampByte(c).toString(16).padStart(2, '0')).join('').toUpperCase();
    }

    function hexToRgb(hex) {
        const clean = String(hex || '').replace('#', '').trim();
        if (clean.length === 3) {
            return {
                r: parseInt(clean[0] + clean[0], 16) || 0,
                g: parseInt(clean[1] + clean[1], 16) || 0,
                b: parseInt(clean[2] + clean[2], 16) || 0,
            };
        }
        if (clean.length !== 6) return { r: 245, g: 166, b: 35 };
        return {
            r: parseInt(clean.slice(0, 2), 16) || 0,
            g: parseInt(clean.slice(2, 4), 16) || 0,
            b: parseInt(clean.slice(4, 6), 16) || 0,
        };
    }

    function hexToRgba(hex, alpha) {
        const { r, g, b } = hexToRgb(hex);
        const a = Math.max(0, Math.min(1, Number(alpha ?? 1)));
        return `rgba(${r}, ${g}, ${b}, ${a})`;
    }

    function colorDistance(c1, c2) {
        const dr = c1.r - c2.r;
        const dg = c1.g - c2.g;
        const db = c1.b - c2.b;
        return Math.sqrt(dr * dr + dg * dg + db * db);
    }

    function getLuminance(hex) {
        const { r, g, b } = hexToRgb(hex);
        const norm = [r, g, b].map((v) => {
            const s = v / 255;
            return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
        });
        return 0.2126 * norm[0] + 0.7152 * norm[1] + 0.0722 * norm[2];
    }

    function getContrastText(hex) {
        return getLuminance(hex) > 0.48 ? '#050505' : '#FFFFFF';
    }

    function rgbToHsl(r, g, b) {
        const rn = r / 255;
        const gn = g / 255;
        const bn = b / 255;
        const max = Math.max(rn, gn, bn);
        const min = Math.min(rn, gn, bn);
        const l = (max + min) / 2;
        if (max === min) return { h: 0, s: 0, l: l * 100 };
        const d = max - min;
        const s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
        let h;
        if (max === rn) h = (gn - bn) / d + (gn < bn ? 6 : 0);
        else if (max === gn) h = (bn - rn) / d + 2;
        else h = (rn - gn) / d + 4;
        return { h: (h / 6) * 360, s: s * 100, l: l * 100 };
    }

    function classifyColorNameEs(r, g, b) {
        const { h, s, l } = rgbToHsl(r, g, b);
        if (l <= 13) return 'Negro';
        if ((l >= 91 && s <= 22) || l >= 96) return 'Blanco';
        if (s <= 14) {
            if (l < 34) return 'Gris Oscuro';
            if (l < 62) return 'Gris';
            if (l < 80) return 'Gris Claro';
            return 'Plateado';
        }
        if (h < 12 || h >= 342) {
            if (l < 30) return 'Bordó';
            if (l < 44) return 'Rojo Oscuro';
            if (l > 70) return 'Rosa';
            if (l >= 58 && s >= 70) return 'Rojo Coral';
            return 'Rojo';
        }
        if (h < 34) {
            if (l < 33) return 'Marrón';
            if (s >= 50 && l >= 44) return 'Naranja';
            return 'Terracota';
        }
        if (h < 54) {
            if (l < 40) return 'Mostaza';
            if (s >= 40 && l <= 66) return 'Dorado';
            return 'Amarillo';
        }
        if (h < 76) {
            if (s >= 65 && l >= 44) return 'Verde Volt';
            return 'Lima';
        }
        if (h < 155) {
            if (h < 105 && s >= 68 && l >= 44) return 'Verde Volt';
            if (l < 30) return 'Verde Oscuro';
            if (l > 68) return 'Verde Menta';
            return 'Verde';
        }
        if (h < 192) {
            return l >= 54 ? 'Turquesa' : 'Cian';
        }
        if (h < 224) {
            if (l < 28) return 'Azul Marino';
            if (l > 55) return 'Celeste';
            return 'Azul Francia';
        }
        if (h < 258) {
            if (l < 30) return 'Azul Marino';
            if (l > 64) return 'Celeste';
            return 'Azul';
        }
        if (h < 294) {
            if (l < 34) return 'Violeta Oscuro';
            if (l > 66) return 'Lila';
            return 'Violeta';
        }
        if (l < 35) return 'Magenta';
        if (l > 64) return 'Rosa';
        return 'Fucsia';
    }

    function buildColorInfo(r, g, b, extra = {}) {
        const cr = clampByte(r);
        const cg = clampByte(g);
        const cb = clampByte(b);
        return {
            r: cr,
            g: cg,
            b: cb,
            hex: rgbToHex(cr, cg, cb),
            nameEs: classifyColorNameEs(cr, cg, cb),
            ...extra,
        };
    }

    function loadReadableImage(source) {
        return new Promise((resolve, reject) => {
            if (!source) return reject(new Error('Sin imagen'));
            if (source instanceof File || source instanceof Blob) {
                const objUrl = URL.createObjectURL(source);
                const img = new Image();
                img.onload = () => resolve({ img, revoke: () => URL.revokeObjectURL(objUrl) });
                img.onerror = () => {
                    URL.revokeObjectURL(objUrl);
                    reject(new Error('No se pudo leer el archivo de imagen'));
                };
                img.src = objUrl;
                return;
            }
            const resolvedUrl = resolveReadableUrl(String(source));
            const img = new Image();
            if (!resolvedUrl.startsWith('data:') && !resolvedUrl.startsWith('blob:')) {
                img.crossOrigin = 'anonymous';
            }
            img.onload = () => resolve({ img, revoke: null });
            img.onerror = () => reject(new Error('No se pudo cargar la imagen para detectar colores'));
            img.src = resolvedUrl;
        });
    }

    async function extractPalette(source, options = {}) {
        const maxColors = Math.max(2, Math.min(10, Number(options.maxColors || 6)));
        const cacheKey = typeof source === 'string' ? `${source}::${maxColors}` : '';
        if (cacheKey && PALETTE_CACHE.has(cacheKey)) {
            return PALETTE_CACHE.get(cacheKey);
        }

        const { img, revoke } = await loadReadableImage(source);
        try {
            const size = 96;
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            ctx.drawImage(img, 0, 0, size, size);
            const data = ctx.getImageData(0, 0, size, size).data;

            // Detecta si los bordes comparten un fondo uniforme (ej. estudio blanco o negro puro)
            const cornerIdx = [
                0,
                (size - 1) * 4,
                ((size - 1) * size) * 4,
                ((size * size) - 1) * 4,
            ];
            let bgSamples = [];
            cornerIdx.forEach((idx) => {
                if (data[idx + 3] >= 180) {
                    bgSamples.push({ r: data[idx], g: data[idx + 1], b: data[idx + 2] });
                }
            });
            let uniformBg = null;
            if (bgSamples.length === 4) {
                const avgBg = {
                    r: bgSamples.reduce((a, b) => a + b.r, 0) / 4,
                    g: bgSamples.reduce((a, b) => a + b.g, 0) / 4,
                    b: bgSamples.reduce((a, b) => a + b.b, 0) / 4,
                };
                if (bgSamples.every((s) => colorDistance(s, avgBg) < 28)) {
                    uniformBg = avgBg;
                }
            }

            const buckets = new Map();
            const qStep = 18;
            let totalWeight = 0;

            for (let y = 0; y < size; y++) {
                for (let x = 0; x < size; x++) {
                    const i = (y * size + x) * 4;
                    const a = data[i + 3];
                    if (a < 160) continue;
                    const r = data[i];
                    const g = data[i + 1];
                    const b = data[i + 2];

                    // Reduce peso del fondo uniforme exterior si hay otro contenido en el centro
                    const inCenter = x >= size * 0.14 && x <= size * 0.86 && y >= size * 0.14 && y <= size * 0.86;
                    let bgPenalty = 1;
                    if (uniformBg && colorDistance({ r, g, b }, uniformBg) < 22) {
                        bgPenalty = inCenter ? 0.18 : 0.04;
                    }

                    const { s, l } = rgbToHsl(r, g, b);
                    const centerBoost = inCenter ? 1.45 : 0.9;
                    const vividBoost = s > 28 && l > 14 && l < 88 ? 1.85 : (l < 14 || l > 88 ? 0.85 : 1.0);
                    const weight = bgPenalty * centerBoost * vividBoost;

                    const qr = Math.round(r / qStep) * qStep;
                    const qg = Math.round(g / qStep) * qStep;
                    const qb = Math.round(b / qStep) * qStep;
                    const key = `${qr},${qg},${qb}`;

                    let entry = buckets.get(key);
                    if (!entry) {
                        entry = { rSum: 0, gSum: 0, bSum: 0, count: 0, score: 0 };
                        buckets.set(key, entry);
                    }
                    entry.rSum += r * weight;
                    entry.gSum += g * weight;
                    entry.bSum += b * weight;
                    entry.count += weight;
                    entry.score += weight;
                    totalWeight += weight;
                }
            }

            const sorted = Array.from(buckets.values())
                .map((b) => ({
                    r: b.rSum / b.count,
                    g: b.gSum / b.count,
                    b: b.bSum / b.count,
                    score: b.score,
                }))
                .sort((a, b) => b.score - a.score);

            const picked = [];
            for (const cand of sorted) {
                if (picked.every((p) => colorDistance(p, cand) >= 54)) {
                    picked.push(buildColorInfo(cand.r, cand.g, cand.b, {
                        pct: totalWeight > 0 ? Math.max(1, Math.round((cand.score / totalWeight) * 100)) : 0,
                    }));
                }
                if (picked.length >= maxColors) break;
            }

            if (cacheKey) PALETTE_CACHE.set(cacheKey, picked);
            return picked;
        } finally {
            if (typeof revoke === 'function') revoke();
        }
    }

    async function drawPickerCanvas(canvas, source) {
        if (!canvas || !source) return false;
        const { img, revoke } = await loadReadableImage(source);
        try {
            const w = canvas.width || 240;
            const h = canvas.height || 160;
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            ctx.clearRect(0, 0, w, h);

            // Fondo tablero sutil en CSS para evitar muestrear fondo vacío en PNG transparentes
            canvas.style.backgroundImage = 'linear-gradient(45deg, #111116 25%, transparent 25%), linear-gradient(-45deg, #111116 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #111116 75%), linear-gradient(-45deg, transparent 75%, #111116 75%)';
            canvas.style.backgroundSize = '14px 14px';
            canvas.style.backgroundPosition = '0 0, 0 7px, 7px -7px, -7px 0px';
            canvas.style.backgroundColor = '#07070A';

            const iw = img.naturalWidth || img.width || 1;
            const ih = img.naturalHeight || img.height || 1;
            const pad = 8;
            const scale = Math.min((w - pad * 2) / iw, (h - pad * 2) / ih);
            const dw = iw * scale;
            const dh = ih * scale;
            const dx = (w - dw) / 2;
            const dy = (h - dh) / 2;
            ctx.drawImage(img, dx, dy, dw, dh);
            canvas._bagDrawMeta = { dx, dy, dw, dh };
            return true;
        } finally {
            if (typeof revoke === 'function') revoke();
        }
    }

    function sampleCanvasAtEvent(canvas, evt) {
        if (!canvas || !evt) return null;
        const rect = canvas.getBoundingClientRect();
        if (!rect.width || !rect.height) return null;
        const cx = Math.max(0, Math.min(canvas.width - 1, Math.floor(((evt.clientX - rect.left) / rect.width) * canvas.width)));
        const cy = Math.max(0, Math.min(canvas.height - 1, Math.floor(((evt.clientY - rect.top) / rect.height) * canvas.height)));
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        // Promedia un kernel 3x3 alrededor del punto clicado para evitar ruido de JPEG
        const x0 = Math.max(0, cx - 1);
        const y0 = Math.max(0, cy - 1);
        const kw = Math.min(3, canvas.width - x0);
        const kh = Math.min(3, canvas.height - y0);
        const px = ctx.getImageData(x0, y0, kw, kh).data;
        let r = 0, g = 0, b = 0, count = 0;
        for (let i = 0; i < px.length; i += 4) {
            if (px[i + 3] < 40) continue;
            r += px[i];
            g += px[i + 1];
            b += px[i + 2];
            count++;
        }
        if (!count) return null;
        return buildColorInfo(r / count, g / count, b / count);
    }

    async function pickWithEyeDropper() {
        if (typeof window.EyeDropper !== 'function') return null;
        const ed = new window.EyeDropper();
        const res = await ed.open();
        if (!res || !res.sRGBHex) return null;
        const { r, g, b } = hexToRgb(res.sRGBHex);
        return buildColorInfo(r, g, b);
    }

    function findClosestCatalogColor(hex, catalogColors, maxDistance = 24) {
        if (!Array.isArray(catalogColors) || !catalogColors.length) return null;
        const target = hexToRgb(hex);
        let best = null;
        let bestDist = Infinity;
        for (const item of catalogColors) {
            const cHex = item.hex_color || item.hex || '';
            if (!cHex) continue;
            const d = colorDistance(target, hexToRgb(cHex));
            if (d < bestDist) {
                bestDist = d;
                best = item;
            }
        }
        return bestDist <= maxDistance ? best : null;
    }

    function normalizeHexInput(raw) {
        let v = String(raw || '').trim();
        if (!v) return '';
        if (!v.startsWith('#')) v = '#' + v;
        if (/^#[0-9a-fA-F]{3}$/.test(v)) {
            v = '#' + v[1] + v[1] + v[2] + v[2] + v[3] + v[3];
        }
        return /^#[0-9a-fA-F]{6}$/.test(v) ? v.toUpperCase() : '';
    }

    function syncHexControls(textEl, pickerEl, normalizeText = false) {
        if (!textEl || !pickerEl) return;
        const valid = normalizeHexInput(textEl.value);
        if (valid) {
            pickerEl.value = valid.toLowerCase();
            textEl.classList.remove('border-red-500');
            if (normalizeText) textEl.value = valid;
        } else if (textEl.value.trim() !== '') {
            textEl.classList.add('border-red-500');
        } else {
            textEl.classList.remove('border-red-500');
        }
    }

    function renderPaletteButtons(containerEl, palette, onPick) {
        if (!containerEl) return;
        if (!palette || !palette.length) {
            containerEl.innerHTML = '<span class="text-[10px] text-zinc-500">Sin colores detectados aún.</span>';
            return;
        }
        const nameCounts = new Map();
        palette.forEach((c) => nameCounts.set(c.nameEs, (nameCounts.get(c.nameEs) || 0) + 1));

        containerEl.innerHTML = '';
        palette.forEach((col) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'inline-flex items-center gap-1.5 px-2 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-semibold text-zinc-200 transition';
            btn.title = `${col.nameEs} (${col.hex})`;
            const dot = document.createElement('span');
            dot.className = 'w-3.5 h-3.5 rounded-full border border-white/25 shrink-0';
            dot.style.backgroundColor = col.hex;
            const lbl = document.createElement('span');
            lbl.textContent = (nameCounts.get(col.nameEs) > 1) ? `${col.nameEs} · ${col.hex}` : col.nameEs;
            btn.appendChild(dot);
            btn.appendChild(lbl);
            btn.addEventListener('click', () => {
                if (typeof onPick === 'function') onPick(col);
            });
            containerEl.appendChild(btn);
        });
    }

    global.BagColorDetector = {
        resolveReadableUrl,
        rgbToHex,
        hexToRgb,
        hexToRgba,
        getContrastText,
        normalizeHexInput,
        syncHexControls,
        classifyColorNameEs,
        extractPalette,
        drawPickerCanvas,
        sampleCanvasAtEvent,
        pickWithEyeDropper,
        findClosestCatalogColor,
        renderPaletteButtons,
    };
})(window);
