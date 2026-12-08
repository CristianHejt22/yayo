// public/assets/js/social-plaque.js
// Motor de Placas Pro para Redes Sociales — BOTINES ALTA GAMA (Degradés, Encaje Original en Recuadro & Zoom Manual)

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
        og_dark: {
            key: 'og_dark',
            label: 'Portada URL Oscura',
            ratio: '1:1',
            width: 1080,
            height: 1080,
            hint: '1:1 Oscuro Auto-Enfoque · Logo lateral derecho superior · Compartir URL',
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
            label: 'Turquesa → Fucsia',
            isLight: false,
            useGradientWash: true,
            bgStops: ['#07090F', '#111622', '#0A0710'],
            rayLeftHex: '#00F0D4',
            rayRightHex: '#FF2E8B',
            beamColor: 'rgba(255, 255, 255, 0.025)',
            titleColor: '#FFFFFF',
            subTextColor: '#E4E4E7',
            mutedColor: '#B4B9C4',
            categoryColor: '#F5A623',
            accentColor: '#00F0D4',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(255, 255, 255, 0.09)',
            badgeBorder: 'rgba(255, 255, 255, 0.18)',
            badgeText: '#F4F4F5',
            transferPillBg: '#2BB673',
            transferPillBorder: '#34D399',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(255, 255, 255, 0.10)',
            priceGlassMid: 'rgba(24, 28, 38, 0.72)',
            priceGlassBot: 'rgba(9, 11, 17, 0.90)',
            priceBorder: 'rgba(255, 255, 255, 0.24)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#9CA3AF',
            ctaBg: '#00D9C0',
            ctaBgEnd: '#FF2E8B',
            ctaBorder: 'rgba(255, 255, 255, 0.35)',
            ctaGlow: 'rgba(255, 46, 139, 0.42)',
            ctaText: '#FFFFFF',
            flashRibbon: '⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES',
            ribbonBg: '#DC2626',
            ribbonBorder: '#FB7185',
            ribbonText: '#FFFFFF',
        },
        obsidian: {
            key: 'obsidian',
            label: 'Obsidian → Oro',
            isLight: false,
            useGradientWash: true,
            bgStops: ['#070709', '#16120B', '#060608'],
            rayLeftHex: '#FBBF24',
            rayRightHex: '#EA580C',
            beamColor: 'rgba(245, 166, 35, 0.03)',
            titleColor: '#FFFFFF',
            subTextColor: '#E4E4E7',
            mutedColor: '#B4B9C4',
            categoryColor: '#F5A623',
            accentColor: '#F5A623',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(255, 255, 255, 0.08)',
            badgeBorder: 'rgba(245, 166, 35, 0.32)',
            badgeText: '#F4F4F5',
            transferPillBg: '#10B981',
            transferPillBorder: '#34D399',
            transferPillText: '#05150D',
            priceGlassTop: 'rgba(255, 255, 255, 0.10)',
            priceGlassMid: 'rgba(26, 24, 28, 0.75)',
            priceGlassBot: 'rgba(9, 10, 14, 0.90)',
            priceBorder: 'rgba(245, 166, 35, 0.38)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FFB800',
            listPriceColor: '#A1A1AA',
            ctaBg: '#FFB800',
            ctaBgEnd: '#EA580C',
            ctaBorder: 'rgba(253, 224, 71, 0.65)',
            ctaGlow: 'rgba(245, 166, 35, 0.42)',
            ctaText: '#050505',
            flashRibbon: null,
            ribbonBg: '#C81E3A',
            ribbonBorder: '#FB7185',
            ribbonText: '#FFFFFF',
        },
        bahia: {
            key: 'bahia',
            label: 'Bahía → Cian',
            isLight: false,
            useGradientWash: true,
            bgStops: ['#040713', '#0B1A34', '#050A18'],
            rayLeftHex: '#00E5FF',
            rayRightHex: '#2563EB',
            beamColor: 'rgba(56, 189, 248, 0.035)',
            titleColor: '#FFFFFF',
            subTextColor: '#E2E8F0',
            mutedColor: '#94A3B8',
            categoryColor: '#38BDF8',
            accentColor: '#00E5FF',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(56, 189, 248, 0.12)',
            badgeBorder: 'rgba(56, 189, 248, 0.34)',
            badgeText: '#F8FAFC',
            transferPillBg: '#2BB673',
            transferPillBorder: '#34D399',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(255, 255, 255, 0.10)',
            priceGlassMid: 'rgba(14, 25, 48, 0.74)',
            priceGlassBot: 'rgba(6, 11, 22, 0.90)',
            priceBorder: 'rgba(56, 189, 248, 0.38)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#94A3B8',
            ctaBg: '#00D2FF',
            ctaBgEnd: '#2563EB',
            ctaBorder: 'rgba(125, 211, 252, 0.55)',
            ctaGlow: 'rgba(37, 99, 235, 0.44)',
            ctaText: '#FFFFFF',
            flashRibbon: null,
            ribbonBg: '#0284C7',
            ribbonBorder: '#38BDF8',
            ribbonText: '#FFFFFF',
        },
        emerald: {
            key: 'emerald',
            label: 'Esmeralda → Cian',
            isLight: false,
            useGradientWash: true,
            bgStops: ['#040D0A', '#0A221B', '#04090B'],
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
            badgeBorder: 'rgba(52, 211, 153, 0.32)',
            badgeText: '#ECFDF5',
            transferPillBg: '#10B981',
            transferPillBorder: '#6EE7B7',
            transferPillText: '#04150E',
            priceGlassTop: 'rgba(255, 255, 255, 0.10)',
            priceGlassMid: 'rgba(10, 29, 24, 0.74)',
            priceGlassBot: 'rgba(5, 12, 10, 0.90)',
            priceBorder: 'rgba(52, 211, 153, 0.36)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#94A3B8',
            ctaBg: '#10B981',
            ctaBgEnd: '#06B6D4',
            ctaBorder: 'rgba(110, 231, 183, 0.55)',
            ctaGlow: 'rgba(16, 185, 129, 0.42)',
            ctaText: '#04120B',
            flashRibbon: null,
            ribbonBg: '#059669',
            ribbonBorder: '#34D399',
            ribbonText: '#FFFFFF',
        },
        flash: {
            key: 'flash',
            label: 'Carmesí → Naranja',
            isLight: false,
            useGradientWash: true,
            bgStops: ['#0D0406', '#210A10', '#0D0604'],
            rayLeftHex: '#EF4444',
            rayRightHex: '#F59E0B',
            beamColor: 'rgba(239, 68, 68, 0.038)',
            titleColor: '#FFFFFF',
            subTextColor: '#F4F4F5',
            mutedColor: '#B4B9C4',
            categoryColor: '#FBBF24',
            accentColor: '#FB923C',
            accentBright: '#FACC15',
            badgeBg: 'rgba(255, 255, 255, 0.09)',
            badgeBorder: 'rgba(248, 113, 113, 0.36)',
            badgeText: '#FFFFFF',
            transferPillBg: '#2BB673',
            transferPillBorder: '#34D399',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(255, 255, 255, 0.10)',
            priceGlassMid: 'rgba(32, 14, 18, 0.74)',
            priceGlassBot: 'rgba(12, 7, 9, 0.90)',
            priceBorder: 'rgba(248, 113, 113, 0.38)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#A1A1AA',
            ctaBg: '#E11D48',
            ctaBgEnd: '#F97316',
            ctaBorder: 'rgba(253, 164, 175, 0.55)',
            ctaGlow: 'rgba(239, 68, 68, 0.48)',
            ctaText: '#FFFFFF',
            flashRibbon: '⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES',
            ribbonBg: '#DC2626',
            ribbonBorder: '#FCA5A5',
            ribbonText: '#FFFFFF',
        },
        violet: {
            key: 'violet',
            label: 'Violeta → Neón',
            isLight: false,
            useGradientWash: true,
            bgStops: ['#080612', '#170E2E', '#0D0614'],
            rayLeftHex: '#8B5CF6',
            rayRightHex: '#EC4899',
            beamColor: 'rgba(167, 139, 250, 0.032)',
            titleColor: '#FFFFFF',
            subTextColor: '#F4F4F5',
            mutedColor: '#B4B9C4',
            categoryColor: '#C084FC',
            accentColor: '#A855F7',
            accentBright: '#FBBF24',
            badgeBg: 'rgba(168, 85, 247, 0.15)',
            badgeBorder: 'rgba(192, 132, 252, 0.35)',
            badgeText: '#FAF5FF',
            transferPillBg: '#2BB673',
            transferPillBorder: '#34D399',
            transferPillText: '#04120B',
            priceGlassTop: 'rgba(255, 255, 255, 0.10)',
            priceGlassMid: 'rgba(26, 18, 46, 0.74)',
            priceGlassBot: 'rgba(10, 7, 18, 0.90)',
            priceBorder: 'rgba(192, 132, 252, 0.36)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#A1A1AA',
            ctaBg: '#8B5CF6',
            ctaBgEnd: '#EC4899',
            ctaBorder: 'rgba(244, 114, 182, 0.55)',
            ctaGlow: 'rgba(236, 72, 153, 0.44)',
            ctaText: '#FFFFFF',
            flashRibbon: null,
            ribbonBg: '#DB2777',
            ribbonBorder: '#F9A8D4',
            ribbonText: '#FFFFFF',
        },
        clean: {
            key: 'clean',
            label: 'Blanco Pro',
            isLight: true,
            useGradientWash: false,
            bgStops: ['#F8FAFC', '#EEF2F6', '#CBD5E1'],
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
            priceGlassTop: 'rgba(15, 23, 42, 0.95)',
            priceGlassMid: 'rgba(15, 23, 42, 0.97)',
            priceGlassBot: 'rgba(9, 9, 11, 0.99)',
            priceBorder: 'rgba(245, 166, 35, 0.55)',
            priceAccent: '#34D399',
            priceTextColor: '#FFFFFF',
            priceCuotaColor: '#FBBF24',
            listPriceColor: '#94A3B8',
            ctaBg: '#09090B',
            ctaBgEnd: '#334155',
            ctaBorder: '#F5A623',
            ctaGlow: 'rgba(15, 23, 42, 0.22)',
            ctaText: '#FFB800',
            flashRibbon: null,
            ribbonBg: '#DC2626',
            ribbonBorder: '#F87171',
            ribbonText: '#FFFFFF',
        },
    };

    const CATEGORY_PRESETS = {
        cesped: {
            key: 'cesped',
            label: 'CÉSPED NATURAL FG',
            short: 'CÉSPED NATURAL',
            icon: '⚽',
            hex: '#F5A623',
            hexEnd: '#EA580C',
        },
        papi: {
            key: 'papi',
            label: 'PAPI FÚTBOL · SINTÉTICO',
            short: 'PAPI FÚTBOL',
            icon: '🏟️',
            hex: '#10B981',
            hexEnd: '#059669',
        },
        futsal: {
            key: 'futsal',
            label: 'FUTSAL INDOOR',
            short: 'FUTSAL',
            icon: '👟',
            hex: '#38BDF8',
            hexEnd: '#2563EB',
        },
        mixto: {
            key: 'mixto',
            label: 'TAPÓN MIXTO SG',
            short: 'MIXTO SG',
            icon: '🔩',
            hex: '#F97316',
            hexEnd: '#DC2626',
        },
        mujer: {
            key: 'mujer',
            label: 'LÍNEA FEMENINA',
            short: 'MUJER',
            icon: '✨',
            hex: '#F472B6',
            hexEnd: '#DB2777',
        },
        ropa: {
            key: 'ropa',
            label: 'INDUMENTARIA PRO',
            short: 'ROPA DEPORTIVA',
            icon: '👕',
            hex: '#A855F7',
            hexEnd: '#7C3AED',
        },
        ninos: {
            key: 'ninos',
            label: 'LÍNEA KIDS / NIÑOS',
            short: 'NIÑOS',
            icon: '⚡',
            hex: '#06B6D4',
            hexEnd: '#0284C7',
        },
    };

    const OFFER_COLOR_PRESETS = [
        { hex: '#EF4444', label: 'Rojo Flash' },
        { hex: '#FF2E8B', label: 'Fucsia Neón' },
        { hex: '#F97316', label: 'Naranja Fuego' },
        { hex: '#F5A623', label: 'Dorado VIP' },
        { hex: '#10B981', label: 'Verde Promo' },
        { hex: '#8B5CF6', label: 'Violeta Pro' },
    ];

    const imageCache = new Map();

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

    function normalizeHex(hex, fallback = '#F5A623') {
        const raw = String(hex || '').trim().replace('#', '');
        if (!/^[0-9a-fA-F]{6}$/.test(raw)) return fallback;
        return `#${raw.toUpperCase()}`;
    }

    function shadeHex(hex, delta) {
        const rgb = hexToRgb(hex);
        if (!rgb) return normalizeHex(hex);
        const clamp = (n) => Math.max(0, Math.min(255, Math.round(n)));
        const r = clamp(rgb.r + delta);
        const g = clamp(rgb.g + delta);
        const b = clamp(rgb.b + delta);
        return '#' + [r, g, b].map((v) => v.toString(16).padStart(2, '0')).join('').toUpperCase();
    }

    function contrastTextForHex(hex) {
        const rgb = hexToRgb(hex);
        if (!rgb) return '#FFFFFF';
        const lum = colorLuminance(rgb);
        return lum > 0.40 ? '#07090F' : '#FFFFFF';
    }

    function formatOfferDeadline(raw) {
        const val = String(raw || '').trim();
        if (!val) return '';
        const isoMatch = val.match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (isoMatch) {
            return `${isoMatch[3]}/${isoMatch[2]}/${isoMatch[1]}`;
        }
        return val.toUpperCase();
    }

    function blendHex(baseHex, tintHex, ratio = 0.15) {
        const a = hexToRgb(baseHex);
        const b = hexToRgb(tintHex);
        if (!a || !b) return normalizeHex(baseHex);
        const t = Math.max(0, Math.min(1, Number(ratio) || 0));
        const r = Math.round(a.r + (b.r - a.r) * t);
        const g = Math.round(a.g + (b.g - a.g) * t);
        const bl = Math.round(a.b + (b.b - a.b) * t);
        return '#' + [r, g, bl].map((v) => v.toString(16).padStart(2, '0')).join('').toUpperCase();
    }

    function slugifyCategoryKey(raw) {
        return String(raw || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function resolveCategoryMeta(product, categoryKey = 'auto', customLabel = '', customColorHex = '', customSecondaryHex = '', savedSettings = null) {
        const requestedKey = String(categoryKey || 'auto').trim().toLowerCase();
        const savedItems = (savedSettings && savedSettings.items && typeof savedSettings.items === 'object')
            ? savedSettings.items
            : null;
        const savedList = savedItems ? Object.values(savedItems) : [];

        let matched = null;
        if (requestedKey && requestedKey !== 'auto') {
            if (savedItems && savedItems[requestedKey]) {
                matched = savedItems[requestedKey];
            } else {
                const reqSlug = slugifyCategoryKey(requestedKey);
                matched = savedList.find((it) => slugifyCategoryKey(it.slug || it.key) === reqSlug || slugifyCategoryKey(it.name) === reqSlug)
                    || CATEGORY_PRESETS[requestedKey]
                    || null;
            }
        }

        if (!matched) {
            const pCatId = Number(product?.categoryId || 0);
            const pCatSlug = slugifyCategoryKey(product?.category || '');
            if (pCatId > 0 && savedList.length) {
                matched = savedList.find((it) => Number(it.categoryId || 0) === pCatId) || null;
            }
            if (!matched && pCatSlug && savedList.length) {
                matched = savedList.find((it) => slugifyCategoryKey(it.slug || it.key) === pCatSlug || slugifyCategoryKey(it.name) === pCatSlug) || null;
            }
        }

        if (!matched) {
            const rawCat = String(product?.category || '').toLowerCase();
            const rawType = String(product?.type || '').toLowerCase();
            let baseKey = 'cesped';
            if (rawCat.includes('papi') || rawCat.includes('sint')) {
                baseKey = 'papi';
            } else if (rawCat.includes('futsal') || rawCat.includes('indoor') || rawCat.includes('salón') || rawCat.includes('salon')) {
                baseKey = 'futsal';
            } else if (rawCat.includes('mixto') || rawCat.includes('blando') || /\bsg\b/.test(rawCat)) {
                baseKey = 'mixto';
            } else if (rawCat.includes('mujer') || rawCat.includes('femen')) {
                baseKey = 'mujer';
            } else if (rawCat.includes('niñ') || rawCat.includes('nin') || rawCat.includes('kid')) {
                baseKey = 'ninos';
            } else if (rawType === 'ropa' || rawCat.includes('ropa') || rawCat.includes('indument') || rawCat.includes('camiset') || rawCat.includes('conjunt') || rawCat.includes('short') || rawCat.includes('media')) {
                baseKey = 'ropa';
            }
            const basePreset = CATEGORY_PRESETS[baseKey] || CATEGORY_PRESETS.cesped;
            const savedBase = (savedItems && savedItems[baseKey]) ? savedItems[baseKey] : null;
            const fallbackLabel = String(product?.category || '').trim().toUpperCase();
            matched = {
                ...basePreset,
                ...(savedBase || {}),
                label: (savedBase && savedBase.label)
                    ? savedBase.label
                    : (fallbackLabel && baseKey === 'cesped' && !fallbackLabel.includes('CÉSPED') && !fallbackLabel.includes('CESPED') ? fallbackLabel : basePreset.label),
            };
        }

        const hasCustomPrimary = Boolean(hexToRgb(customColorHex));
        const hasCustomSecondary = Boolean(hexToRgb(customSecondaryHex));
        const cleanHex = hasCustomPrimary ? normalizeHex(customColorHex, matched.hex || '#F5A623') : normalizeHex(matched.hex, '#F5A623');
        const cleanEnd = hasCustomSecondary
            ? normalizeHex(customSecondaryHex, cleanHex)
            : (hasCustomPrimary ? shadeHex(cleanHex, -28) : normalizeHex(matched.hexEnd || matched.hex, shadeHex(cleanHex, -28)));

        const customLblTrim = String(customLabel || '').trim();
        const baseLbl = String(matched.label || matched.name || 'CÉSPED NATURAL FG').trim().toUpperCase();
        const finalLabel = customLblTrim ? customLblTrim.toUpperCase() : baseLbl;
        const shortLbl = customLblTrim
            ? finalLabel
            : String(matched.short || matched.name || finalLabel).trim().toUpperCase();

        return {
            key: matched.key || matched.slug || 'cesped',
            categoryId: Number(matched.categoryId || 0),
            label: finalLabel,
            short: shortLbl,
            icon: matched.icon || '⚽',
            hex: cleanHex,
            hexEnd: cleanEnd,
            textColor: contrastTextForHex(cleanHex),
        };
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

    function getStudioLightBgColor(img) {
        if (!img) return '';
        try {
            const c = document.createElement('canvas');
            c.width = 32;
            c.height = 32;
            const tctx = c.getContext('2d');
            tctx.drawImage(img, 0, 0, 32, 32);
            const pts = [
                [0, 0], [31, 0], [0, 31], [31, 31],
                [15, 0], [16, 0], [0, 15], [31, 15],
            ];
            let count = 0;
            let sr = 0, sg = 0, sb = 0;
            for (const [px, py] of pts) {
                const d = tctx.getImageData(px, py, 1, 1).data;
                if (d[3] >= 225 && d[0] >= 232 && d[1] >= 232 && d[2] >= 232) {
                    sr += d[0];
                    sg += d[1];
                    sb += d[2];
                    count++;
                }
            }
            if (count < 6) return '';
            const r = Math.round(sr / count);
            const g = Math.round(sg / count);
            const b = Math.round(sb / count);
            if (r >= 250 && g >= 250 && b >= 250) return '#FFFFFF';
            return `rgb(${r}, ${g}, ${b})`;
        } catch (e) {
            return '';
        }
    }

    const subjectBoundsCache = typeof WeakMap === 'function' ? new WeakMap() : null;

    function analyzeImageSubjectBounds(img) {
        const fallback = {
            minX: 0, minY: 0, maxX: 1, maxY: 1,
            cx: 0.5, cy: 0.5, subW: 1, subH: 1,
            autoZoom: 1, autoOffsetX: 0, autoOffsetY: 0, hasSubject: false,
        };
        if (!img) return fallback;
        if (subjectBoundsCache && subjectBoundsCache.has(img)) {
            return subjectBoundsCache.get(img);
        }
        try {
            const N = 64;
            const c = document.createElement('canvas');
            c.width = N;
            c.height = N;
            const tctx = c.getContext('2d');
            tctx.drawImage(img, 0, 0, N, N);
            const data = tctx.getImageData(0, 0, N, N).data;

            const corners = [
                [0, 0], [N - 1, 0], [0, N - 1], [N - 1, N - 1],
            ].map(([cx, cy]) => {
                const idx = (cy * N + cx) * 4;
                return { r: data[idx], g: data[idx + 1], b: data[idx + 2], a: data[idx + 3] };
            });

            const transpCorners = corners.filter((p) => p.a < 28).length;
            let useTransparent = transpCorners >= 3;
            let useUniformBg = false;
            let bgR = 255, bgG = 255, bgB = 255;

            if (!useTransparent) {
                const opaque = corners.filter((p) => p.a >= 200);
                if (opaque.length >= 3) {
                    bgR = Math.round(opaque.reduce((s, p) => s + p.r, 0) / opaque.length);
                    bgG = Math.round(opaque.reduce((s, p) => s + p.g, 0) / opaque.length);
                    bgB = Math.round(opaque.reduce((s, p) => s + p.b, 0) / opaque.length);
                    const matching = opaque.filter((p) =>
                        Math.abs(p.r - bgR) <= 32 && Math.abs(p.g - bgG) <= 32 && Math.abs(p.b - bgB) <= 32
                    ).length;
                    useUniformBg = matching >= 3;
                }
            }

            if (!useTransparent && !useUniformBg) {
                if (subjectBoundsCache) subjectBoundsCache.set(img, fallback);
                return fallback;
            }

            let minPxX = N, minPxY = N, maxPxX = -1, maxPxY = -1;
            for (let y = 0; y < N; y++) {
                for (let x = 0; x < N; x++) {
                    const idx = (y * N + x) * 4;
                    const a = data[idx + 3];
                    const isSub = useTransparent
                        ? a >= 32
                        : (a >= 32 && (Math.abs(data[idx] - bgR) + Math.abs(data[idx + 1] - bgG) + Math.abs(data[idx + 2] - bgB) > 44));
                    if (isSub) {
                        if (x < minPxX) minPxX = x;
                        if (y < minPxY) minPxY = y;
                        if (x > maxPxX) maxPxX = x;
                        if (y > maxPxY) maxPxY = y;
                    }
                }
            }

            if (maxPxX <= minPxX || maxPxY <= minPxY) {
                if (subjectBoundsCache) subjectBoundsCache.set(img, fallback);
                return fallback;
            }

            const minX = Math.max(0, minPxX / N);
            const minY = Math.max(0, minPxY / N);
            const maxX = Math.min(1, (maxPxX + 1) / N);
            const maxY = Math.min(1, (maxPxY + 1) / N);
            const subW = Math.max(0.18, maxX - minX);
            const subH = Math.max(0.18, maxY - minY);
            const cx = (minX + maxX) / 2;
            const cy = (minY + maxY) / 2;
            const autoZoom = Math.max(1.0, Math.min(1.68, 0.84 / Math.max(subW, subH)));
            const autoOffsetX = Math.max(-35, Math.min(35, Math.round((0.5 - cx) * 100 * 0.72)));
            const autoOffsetY = Math.max(-35, Math.min(35, Math.round((0.5 - cy) * 100 * 0.72)));

            const res = {
                minX, minY, maxX, maxY, cx, cy, subW, subH,
                autoZoom, autoOffsetX, autoOffsetY, hasSubject: true,
            };
            if (subjectBoundsCache) subjectBoundsCache.set(img, res);
            return res;
        } catch (e) {
            return fallback;
        }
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
        let fillStyle = opts.bg || 'rgba(255,255,255,0.08)';
        if (opts.bgEnd && opts.bg) {
            const pGrad = ctx.createLinearGradient(x, y, x + w, y + height);
            pGrad.addColorStop(0, opts.bg);
            pGrad.addColorStop(1, opts.bgEnd);
            fillStyle = pGrad;
        }
        fillRoundRect(
            ctx,
            x,
            y,
            w,
            height,
            height / 2,
            fillStyle,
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

        // Degradé diagonal base
        const baseBg = ctx.createLinearGradient(0, 0, W, H);
        baseBg.addColorStop(0, theme.bgStops[0]);
        baseBg.addColorStop(0.50, theme.bgStops[1]);
        baseBg.addColorStop(1, theme.bgStops[2]);
        ctx.fillStyle = baseBg;
        ctx.fillRect(0, 0, W, H);

        // Lavado degradé ambiental suave (Color 1 -> Color 2)
        if (theme.useGradientWash !== false) {
            const wash = ctx.createLinearGradient(0, 0, W, H);
            wash.addColorStop(0, hexRgba(theme.rayLeftHex, theme.isLight ? 0.14 : 0.24));
            wash.addColorStop(0.50, 'rgba(0, 0, 0, 0)');
            wash.addColorStop(1, hexRgba(theme.rayRightHex, theme.isLight ? 0.14 : 0.26));
            ctx.fillStyle = wash;
            ctx.fillRect(0, 0, W, H);
        }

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

        // Resplandor degradé radial detrás del recuadro del producto
        ctx.save();
        if (!theme.isLight) ctx.globalCompositeOperation = 'screen';
        const radSize = Math.max(W, H) * 0.62;

        const leftGlow = ctx.createRadialGradient(cx - W * 0.14, cy - H * 0.06, 16, cx - W * 0.12, cy - H * 0.04, radSize * 0.72);
        leftGlow.addColorStop(0, hexRgba(theme.rayLeftHex, theme.isLight ? 0.16 : 0.34));
        leftGlow.addColorStop(0.45, hexRgba(theme.rayLeftHex, theme.isLight ? 0.06 : 0.12));
        leftGlow.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = leftGlow;
        ctx.fillRect(0, 0, W, H);

        const rightGlow = ctx.createRadialGradient(cx + W * 0.14, cy + H * 0.06, 16, cx + W * 0.12, cy + H * 0.04, radSize * 0.72);
        rightGlow.addColorStop(0, hexRgba(theme.rayRightHex, theme.isLight ? 0.16 : 0.34));
        rightGlow.addColorStop(0.45, hexRgba(theme.rayRightHex, theme.isLight ? 0.06 : 0.12));
        rightGlow.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = rightGlow;
        ctx.fillRect(0, 0, W, H);
        ctx.restore();

        // Viñeta suave en bordes superior e inferior para legibilidad del header, precio y CTA
        const topFade = ctx.createLinearGradient(0, 0, 0, H * 0.20);
        topFade.addColorStop(0, theme.isLight ? 'rgba(248,250,252,0.82)' : 'rgba(6,7,10,0.78)');
        topFade.addColorStop(1, 'rgba(0,0,0,0)');
        ctx.fillStyle = topFade;
        ctx.fillRect(0, 0, W, H * 0.20);

        const botFade = ctx.createLinearGradient(0, H * 0.66, 0, H);
        botFade.addColorStop(0, 'rgba(0,0,0,0)');
        botFade.addColorStop(0.60, theme.isLight ? 'rgba(226,232,240,0.68)' : 'rgba(7,8,12,0.72)');
        botFade.addColorStop(1, theme.isLight ? 'rgba(226,232,240,0.92)' : 'rgba(5,6,9,0.92)');
        ctx.fillStyle = botFade;
        ctx.fillRect(0, H * 0.66, W, H * 0.34);
    }

    function drawBrandHeader(ctx, logoImg, cfg, theme, x, y, maxW, scaleFactor = 1, socialUser = 'botines_altagama.ok') {
        const logoSize = Math.round(92 * scaleFactor);
        const titleSize = Math.round(40 * scaleFactor);
        const subSize = Math.round(14.5 * scaleFactor);
        const brandName = (cfg?.nombreTienda || 'BOTINES ALTA GAMA').toUpperCase();
        const words = brandName.split(/\s+/);
        const mainWord = words[0] || 'BOTINES';
        const subWords = words.slice(1).join(' ') || 'ALTA GAMA';

        ctx.save();
        let startX = x;

        if (logoImg) {
            const cx = startX + logoSize / 2;
            const cy = y + logoSize / 2;
            const radius = logoSize / 2;

            // Resplandor ambiental exterior para despegar el escudo del fondo
            const outerHalo = ctx.createRadialGradient(cx, cy, radius * 0.55, cx, cy, radius * 1.48);
            outerHalo.addColorStop(0, hexRgba(theme.accentColor, theme.isLight ? 0.22 : 0.44));
            outerHalo.addColorStop(0.55, hexRgba(theme.accentBright || '#F5A623', theme.isLight ? 0.12 : 0.22));
            outerHalo.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = outerHalo;
            ctx.beginPath();
            ctx.arc(cx, cy, radius * 1.48, 0, Math.PI * 2);
            ctx.fill();

            // Medallón luminoso metálico para máximo contraste de la pantera negra
            ctx.save();
            ctx.shadowColor = theme.isLight ? 'rgba(15, 23, 42, 0.25)' : 'rgba(0, 0, 0, 0.72)';
            ctx.shadowBlur = Math.round(18 * scaleFactor);
            ctx.shadowOffsetY = Math.round(5 * scaleFactor);

            const plateGrad = ctx.createRadialGradient(cx, cy - radius * 0.12, radius * 0.08, cx, cy, radius);
            plateGrad.addColorStop(0, '#FFFDF5');
            plateGrad.addColorStop(0.62, '#E2E8F0');
            plateGrad.addColorStop(0.88, '#CBD5E1');
            plateGrad.addColorStop(1, '#94A3B8');
            ctx.fillStyle = plateGrad;
            ctx.beginPath();
            ctx.arc(cx, cy, radius - 1.5, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();

            // Imagen de pantera centrada con recorte circular suave y nitidez alta
            ctx.save();
            ctx.beginPath();
            ctx.arc(cx, cy, radius - Math.max(3, 3.5 * scaleFactor), 0, Math.PI * 2);
            ctx.clip();
            const padLogo = Math.round(logoSize * 0.12);
            ctx.shadowColor = 'rgba(0, 0, 0, 0.24)';
            ctx.shadowBlur = Math.round(6 * scaleFactor);
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(logoImg, startX + padLogo, y + padLogo, logoSize - padLogo * 2, logoSize - padLogo * 2);
            ctx.restore();

            // Aro metálico exterior en oro / acento del tema
            ctx.save();
            const ringGrad = ctx.createLinearGradient(startX, y, startX + logoSize, y + logoSize);
            ringGrad.addColorStop(0, theme.isLight ? '#0F172A' : '#FDE68A');
            ringGrad.addColorStop(0.5, theme.accentBright || '#F5A623');
            ringGrad.addColorStop(1, theme.accentColor || '#00F0D4');
            ctx.strokeStyle = ringGrad;
            ctx.lineWidth = Math.max(2.2, 2.8 * scaleFactor);
            ctx.beginPath();
            ctx.arc(cx, cy, radius - 1.5, 0, Math.PI * 2);
            ctx.stroke();
            ctx.restore();

            startX += logoSize + Math.round(16 * scaleFactor);
        }

        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        ctx.font = `italic 700 ${titleSize}px Oswald, Impact, sans-serif`;
        ctx.fillStyle = theme.titleColor;
        ctx.fillText(mainWord, startX, y + Math.round(logoSize * 0.11));

        ctx.font = `800 ${subSize}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.isLight ? (theme.categoryColor || '#B45309') : (theme.accentBright || '#FBBF24');
        const spacedSub = subWords.split('').join(' ');
        ctx.fillText(spacedSub, startX + 2, y + Math.round(logoSize * 0.61));

        if (socialUser) {
            ctx.font = `700 ${Math.round(20.5 * scaleFactor)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.isLight ? '#334155' : 'rgba(241, 245, 249, 0.90)';
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';
            ctx.fillText(`@${socialUser}`, x + maxW, y + logoSize / 2);
        }
        ctx.restore();
        return logoSize;
    }

    function drawBrandHeaderTopRight(ctx, logoImg, cfg, theme, x, y, maxW, scaleFactor = 1, socialUser = 'botines_altagama.ok') {
        const logoSize = Math.round(88 * scaleFactor);
        const titleSize = Math.round(37 * scaleFactor);
        const subSize = Math.round(13.5 * scaleFactor);
        const brandName = (cfg?.nombreTienda || 'BOTINES ALTA GAMA').toUpperCase();
        const words = brandName.split(/\s+/);
        const mainWord = words[0] || 'BOTINES';
        const subWords = words.slice(1).join(' ') || 'ALTA GAMA';

        ctx.save();
        const rightEdge = x + maxW;
        let textRightX = rightEdge;

        if (logoImg) {
            const logoX = rightEdge - logoSize;
            const cx = logoX + logoSize / 2;
            const cy = y + logoSize / 2;
            const radius = logoSize / 2;

            const outerHalo = ctx.createRadialGradient(cx, cy, radius * 0.55, cx, cy, radius * 1.48);
            outerHalo.addColorStop(0, hexRgba(theme.accentColor || '#F5A623', 0.44));
            outerHalo.addColorStop(0.55, hexRgba(theme.accentBright || '#FBBF24', 0.22));
            outerHalo.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = outerHalo;
            ctx.beginPath();
            ctx.arc(cx, cy, radius * 1.48, 0, Math.PI * 2);
            ctx.fill();

            ctx.save();
            ctx.shadowColor = 'rgba(0, 0, 0, 0.72)';
            ctx.shadowBlur = Math.round(18 * scaleFactor);
            ctx.shadowOffsetY = Math.round(5 * scaleFactor);
            const plateGrad = ctx.createRadialGradient(cx, cy - radius * 0.12, radius * 0.08, cx, cy, radius);
            plateGrad.addColorStop(0, '#FFFDF5');
            plateGrad.addColorStop(0.62, '#E2E8F0');
            plateGrad.addColorStop(0.88, '#CBD5E1');
            plateGrad.addColorStop(1, '#94A3B8');
            ctx.fillStyle = plateGrad;
            ctx.beginPath();
            ctx.arc(cx, cy, radius - 1.5, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();

            ctx.save();
            ctx.beginPath();
            ctx.arc(cx, cy, radius - Math.max(3, 3.5 * scaleFactor), 0, Math.PI * 2);
            ctx.clip();
            const padLogo = Math.round(logoSize * 0.12);
            ctx.shadowColor = 'rgba(0, 0, 0, 0.24)';
            ctx.shadowBlur = Math.round(6 * scaleFactor);
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(logoImg, logoX + padLogo, y + padLogo, logoSize - padLogo * 2, logoSize - padLogo * 2);
            ctx.restore();

            ctx.save();
            const ringGrad = ctx.createLinearGradient(logoX, y, logoX + logoSize, y + logoSize);
            ringGrad.addColorStop(0, '#FDE68A');
            ringGrad.addColorStop(0.5, theme.accentBright || '#F5A623');
            ringGrad.addColorStop(1, theme.accentColor || '#FBBF24');
            ctx.strokeStyle = ringGrad;
            ctx.lineWidth = Math.max(2.2, 2.8 * scaleFactor);
            ctx.beginPath();
            ctx.arc(cx, cy, radius - 1.5, 0, Math.PI * 2);
            ctx.stroke();
            ctx.restore();

            textRightX = logoX - Math.round(14 * scaleFactor);
        }

        ctx.textAlign = 'right';
        ctx.textBaseline = 'top';
        ctx.font = `italic 700 ${titleSize}px Oswald, Impact, sans-serif`;
        ctx.fillStyle = theme.titleColor || '#FFFFFF';
        ctx.fillText(mainWord, textRightX, y + Math.round(logoSize * 0.08));

        ctx.font = `800 ${subSize}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.accentBright || '#FBBF24';
        ctx.fillText(subWords.split('').join(' '), textRightX, y + Math.round(logoSize * 0.56));

        if (socialUser) {
            ctx.font = `600 ${Math.round(14 * scaleFactor)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = 'rgba(203, 213, 225, 0.78)';
            ctx.fillText(`@${socialUser}`, textRightX, y + Math.round(logoSize * 0.79));
        }
        ctx.restore();
        return logoSize;
    }

    function drawProductHero(ctx, prodImg, logoImg, theme, box, options = {}) {
        const { x, y, w, h } = box;
        const scale = options.scale || 1;
        const fitMode = options.fitMode === 'cover' ? 'cover' : 'contain';
        const minZoom = fitMode === 'cover' ? 1.0 : 0.60;
        const zoom = Math.max(minZoom, Math.min(2.20, Number(options.zoom) || 1));
        const offsetX = Math.max(-45, Math.min(45, Number(options.offsetX) || 0));
        const offsetY = Math.max(-45, Math.min(45, Number(options.offsetY) || 0));
        const autoFocus = Boolean(options.autoFocus);
        const darkFrame = Boolean(options.darkFrame);
        const frameR = Math.round(32 * scale);

        const studioBg = (fitMode !== 'cover' && prodImg) ? getStudioLightBgColor(prodImg) : '';
        const bounds = (autoFocus && prodImg) ? analyzeImageSubjectBounds(prodImg) : null;

        // Fondo y sombra del recuadro de imagen
        ctx.save();
        ctx.shadowColor = 'rgba(0, 0, 0, 0.58)';
        ctx.shadowBlur = Math.round(36 * scale);
        ctx.shadowOffsetY = Math.round(14 * scale);

        let stageFill = studioBg;
        if (!stageFill) {
            const boxGrad = ctx.createLinearGradient(x, y, x + w, y + h);
            boxGrad.addColorStop(0, (!darkFrame && theme.isLight) ? '#FFFFFF' : '#181B24');
            boxGrad.addColorStop(1, (!darkFrame && theme.isLight) ? '#F1F5F9' : '#0B0D12');
            stageFill = boxGrad;
        }
        fillRoundRect(ctx, x, y, w, h, frameR, stageFill, null, 0);
        ctx.restore();

        // Dibujo de la imagen ajustada y enfocada dentro del recuadro
        ctx.save();
        roundRectPath(ctx, x, y, w, h, frameR);
        ctx.clip();

        if (prodImg) {
            const iw = prodImg.naturalWidth || prodImg.width || 600;
            const ih = prodImg.naturalHeight || prodImg.height || 600;
            const pad = (fitMode === 'cover' || !studioBg) ? 0 : Math.round(Math.min(w, h) * 0.042);
            const targetW = Math.max(20, w - pad * 2);
            const targetH = Math.max(20, h - pad * 2);

            let baseScale = fitMode === 'cover'
                ? Math.max(w / iw, h / ih)
                : Math.min(targetW / iw, targetH / ih);

            let subCenterX = 0.5;
            let subCenterY = 0.5;
            if (bounds && bounds.hasSubject) {
                subCenterX = bounds.cx;
                subCenterY = bounds.cy;
                if (fitMode !== 'cover') {
                    const subFitScale = Math.min(
                        (targetW * 0.86) / (bounds.subW * iw),
                        (targetH * 0.86) / (bounds.subH * ih)
                    );
                    baseScale = Math.max(baseScale, Math.min(baseScale * 1.72, subFitScale));
                }
            }

            const finalScale = baseScale * zoom;
            const dw = fitMode === 'cover' ? Math.max(w, iw * finalScale) : (iw * finalScale);
            const dh = fitMode === 'cover' ? Math.max(h, ih * finalScale) : (ih * finalScale);

            const boxCx = x + w / 2 + (offsetX / 100) * w * 0.65;
            const boxCy = y + h / 2 + (offsetY / 100) * h * 0.65;
            let drawX = boxCx - subCenterX * dw;
            let drawY = boxCy - subCenterY * dh;
            if (fitMode === 'cover') {
                drawX = Math.min(x, Math.max(x + w - dw, drawX));
                drawY = Math.min(y, Math.max(y + h - dh, drawY));
            }

            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(prodImg, drawX, drawY, dw, dh);
        } else if (logoImg) {
            const fb = Math.min(w, h) * 0.42;
            ctx.globalAlpha = 0.85;
            ctx.drawImage(logoImg, x + (w - fb) / 2, y + (h - fb) / 2, fb, fb);
        }

        if (darkFrame) {
            // Viñeta oscura perimetral sutil para integrar bordes del recuadro en placas oscuras
            const edgeShade = ctx.createRadialGradient(
                x + w / 2, y + h / 2, Math.min(w, h) * 0.34,
                x + w / 2, y + h / 2, Math.max(w, h) * 0.72
            );
            edgeShade.addColorStop(0, 'rgba(0,0,0,0)');
            edgeShade.addColorStop(1, 'rgba(6, 8, 13, 0.24)');
            ctx.fillStyle = edgeShade;
            ctx.fillRect(x, y, w, h);
        }
        ctx.restore();

        // Borde degradé alrededor del recuadro de imagen
        ctx.save();
        roundRectPath(ctx, x, y, w, h, frameR);
        const borderGrad = ctx.createLinearGradient(x, y, x + w, y + h);
        borderGrad.addColorStop(0, hexRgba(theme.rayLeftHex, theme.isLight ? 0.55 : 0.72));
        borderGrad.addColorStop(1, hexRgba(theme.rayRightHex, theme.isLight ? 0.55 : 0.72));
        ctx.strokeStyle = borderGrad;
        ctx.lineWidth = Math.max(2, 2.6 * scale);
        ctx.stroke();
        ctx.restore();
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

        const grad = ctx.createLinearGradient(x, y, x + w, y + h);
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

    function drawTopBadgesRows(ctx, product, pricing, theme, x, y, maxW, scale = 1, opts = {}) {
        const promoText = typeof opts === 'string' ? opts : (opts?.promoText || '');
        const offerMode = typeof opts === 'object' ? opts?.offerMode : undefined;
        const offerDeadline = typeof opts === 'object' ? (opts?.offerDeadline || '') : '';
        const offerColorHex = typeof opts === 'object' ? (opts?.offerColorHex || '') : '';
        const catMeta = typeof opts === 'object' ? (opts?.catMeta || null) : null;
        const showCategoryBadge = typeof opts === 'object' ? Boolean(opts?.showCategoryBadge) : false;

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

        const cleanPromo = String(promoText || '').trim();
        const cleanDeadline = formatOfferDeadline(offerDeadline);
        const isOfferActive = offerMode === true
            || (offerMode !== false && Boolean(product.isOffer || cleanDeadline || cleanPromo))
            || Boolean(cleanDeadline || cleanPromo);

        let activeRibbon = '';
        if (isOfferActive) {
            if (cleanPromo) {
                activeRibbon = (cleanDeadline && !cleanPromo.toUpperCase().includes('TERMINA'))
                    ? `${cleanPromo.toUpperCase()} · TERMINA EL ${cleanDeadline}`
                    : cleanPromo.toUpperCase();
            } else if (cleanDeadline) {
                activeRibbon = `🔥 OFERTA · TERMINA EL ${cleanDeadline}`;
            } else {
                activeRibbon = theme.flashRibbon || '🔥 OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES';
            }
        }

        let curY = y;
        if (activeRibbon) {
            const ribbonHex = hexToRgb(offerColorHex) ? normalizeHex(offerColorHex) : (theme.ribbonBg || '#EF4444');
            drawPill(ctx, activeRibbon, x, curY, {
                fontSize: Math.round(16 * scale),
                height: Math.round(37 * scale),
                padX: Math.round(18 * scale),
                weight: 900,
                bg: ribbonHex,
                bgEnd: shadeHex(ribbonHex, -28),
                border: shadeHex(ribbonHex, 45),
                color: contrastTextForHex(ribbonHex),
                glow: hexRgba(ribbonHex, 0.42),
                maxWidth: maxW,
            });
            curY += Math.round(46 * scale);
        }

        let px = x;
        const pFont = Math.round(15.5 * scale);
        const pH = Math.round(36 * scale);

        if (showCategoryBadge && catMeta) {
            const catPillText = `${catMeta.icon ? catMeta.icon + ' ' : ''}${catMeta.label}`;
            const wCat = drawPill(ctx, catPillText, px, curY, {
                fontSize: pFont,
                height: pH,
                padX: Math.round(17 * scale),
                weight: 900,
                bg: catMeta.hex,
                bgEnd: catMeta.hexEnd,
                border: shadeHex(catMeta.hex, 46),
                color: catMeta.textColor || '#07090F',
                glow: hexRgba(catMeta.hex, 0.34),
                maxWidth: pct > 0 ? maxW * 0.62 : maxW * 0.92,
            });
            px += wCat + Math.round(10 * scale);
        } else {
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
        }

        if (pct > 0 && px < x + maxW - Math.round(90 * scale)) {
            drawPill(ctx, `-${pct}% TRANSF.`, px, curY, {
                fontSize: pFont,
                height: pH,
                padX: Math.round(16 * scale),
                bg: theme.transferPillBg,
                border: theme.transferPillBorder,
                color: theme.transferPillText,
                glow: hexRgba(theme.transferPillBg, 0.28),
                maxWidth: Math.max(120, (x + maxW) - px),
            });
        }
        return (curY + pH) - y;
    }

    function colorLuminance(rgb) {
        if (!rgb) return 0;
        const norm = [rgb.r, rgb.g, rgb.b].map((v) => {
            const s = v / 255;
            return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
        });
        return 0.2126 * norm[0] + 0.7152 * norm[1] + 0.0722 * norm[2];
    }

    function resolveThemeAccent(baseTheme, customAccentHex, customSecondaryHex) {
        const primary = hexToRgb(customAccentHex);
        const secondary = hexToRgb(customSecondaryHex);
        if (!primary && !secondary) return baseTheme;

        const out = { ...baseTheme, useGradientWash: true };
        const cleanPrimary = primary ? ('#' + String(customAccentHex).trim().replace('#', '').toUpperCase()) : baseTheme.rayLeftHex;
        const cleanSecondary = secondary ? ('#' + String(customSecondaryHex).trim().replace('#', '').toUpperCase()) : cleanPrimary;

        out.rayLeftHex = cleanPrimary;
        out.rayRightHex = cleanSecondary;
        out.accentColor = cleanPrimary;
        out.accentBright = primary ? cleanPrimary : baseTheme.accentBright;
        out.categoryColor = cleanPrimary;
        out.ctaBg = cleanPrimary;
        out.ctaBgEnd = cleanSecondary;
        out.ctaBorder = hexRgba(cleanSecondary, 0.75);
        out.ctaGlow = hexRgba(cleanSecondary, 0.42);
        out.priceBorder = hexRgba(cleanPrimary, 0.44);

        const lum1 = colorLuminance(hexToRgb(cleanPrimary));
        const lum2 = colorLuminance(hexToRgb(cleanSecondary));
        out.ctaText = ((lum1 + lum2) / 2) > 0.50 ? '#050505' : '#FFFFFF';
        return out;
    }

    async function renderPlaque(canvas, params) {
        if (!canvas) return null;
        const renderSeq = (canvas.__pantherRenderSeq = (canvas.__pantherRenderSeq || 0) + 1);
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
            zoom = 1,
            offsetX = 0,
            offsetY = 0,
            autoFocus = undefined,
            promoText = '',
            ctaText = '',
            showLogo = true,
            showPrice = true,
            showSpecs = false,
            showLocationBadge = true,
            showCategoryBadge = undefined,
            categoryKey = 'auto',
            categoryLabel = '',
            categoryColorHex = '',
            categorySecondaryHex = '',
            tintPlaqueByCategory = undefined,
            manualGradientOverride = false,
            plaqueCategorySettings = null,
            offerMode = undefined,
            offerDeadline = '',
            offerColorHex = '',
            overrideListPrice = null,
            overrideTransferPct = null,
            overrideCuotas = null,
            logoUrl = 'public/assets/img/panther-logo.png?v=3',
        } = params || {};

        const preset = PRESETS[formatKey] || PRESETS.story;
        const baseTheme = THEMES[themeKey] || THEMES.neon;
        const pricing = resolveEffectivePricing(product, cfg, {
            overrideListPrice,
            overrideTransferPct,
            overrideCuotas,
        });

        // Diferenciador de categorías por color de placa: ESTRICTAMENTE para Feed 4:5 (portrait) y 1:1 (post)
        const isFeedFormat = preset.key === 'portrait' || preset.key === 'post';
        const activeShowCategory = isFeedFormat && (showCategoryBadge !== false);
        const catMeta = resolveCategoryMeta(
            product,
            categoryKey,
            categoryLabel,
            categoryColorHex,
            categorySecondaryHex,
            plaqueCategorySettings
        );
        const defaultTintFromSaved = (plaqueCategorySettings && typeof plaqueCategorySettings.tintFeedPlaques === 'boolean')
            ? plaqueCategorySettings.tintFeedPlaques
            : true;
        const shouldTintFeedPlaque = activeShowCategory
            && !manualGradientOverride
            && (typeof tintPlaqueByCategory === 'boolean' ? tintPlaqueByCategory : defaultTintFromSaved);

        let theme;
        if (preset.key === 'og_dark') {
            theme = {
                ...THEMES.obsidian,
                key: 'og_dark',
                isLight: false,
                useGradientWash: true,
                bgStops: ['#05070B', '#0F131D', '#040508'],
                rayLeftHex: '#F5A623',
                rayRightHex: '#1E293B',
                beamColor: 'rgba(255, 255, 255, 0.022)',
                categoryColor: catMeta.hex || '#F5A623',
                accentColor: '#F5A623',
                accentBright: '#FBBF24',
                priceGlassTop: 'rgba(255, 255, 255, 0.08)',
                priceGlassMid: 'rgba(15, 19, 29, 0.82)',
                priceGlassBot: 'rgba(5, 7, 11, 0.94)',
                priceBorder: 'rgba(245, 166, 35, 0.34)',
            };
        } else if (shouldTintFeedPlaque) {
            theme = resolveThemeAccent(baseTheme, catMeta.hex, catMeta.hexEnd);
            if (!baseTheme.isLight) {
                theme.bgStops = [
                    blendHex('#07090F', catMeta.hex, 0.14),
                    blendHex('#0E121B', catMeta.hexEnd, 0.18),
                    blendHex('#06080D', catMeta.hex, 0.11),
                ];
            } else {
                theme.bgStops = [
                    '#F8FAFC',
                    blendHex('#F1F5F9', catMeta.hex, 0.08),
                    blendHex('#CBD5E1', catMeta.hexEnd, 0.12),
                ];
            }
            theme.categoryColor = catMeta.hex;
        } else {
            theme = resolveThemeAccent(baseTheme, customAccentHex, customSecondaryHex);
        }

        const cleanDeadline = formatOfferDeadline(offerDeadline);
        const isOfferActive = offerMode === true
            || (offerMode !== false && Boolean(product.isOffer || cleanDeadline || String(promoText || '').trim()))
            || Boolean(cleanDeadline || String(promoText || '').trim());
        const resolvedOfferColor = hexToRgb(offerColorHex) ? normalizeHex(offerColorHex) : (theme.ribbonBg || '#EF4444');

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
        if (canvas.__pantherRenderSeq !== renderSeq) {
            return canvas;
        }

        const focalCenter = preset.key === 'landscape'
            ? { x: W * 0.27, y: H * 0.50 }
            : (preset.key === 'story' ? { x: W * 0.50, y: H * 0.375 } : { x: W * 0.50, y: H * 0.38 });

        drawBackground(ctx, W, H, theme, focalCenter);

        // Barra identificadora superior para Feed 4:5 / 1:1, Portada URL Oscura o modo Oferta
        if (preset.key === 'og_dark' || activeShowCategory || isOfferActive) {
            const barH = preset.key === 'story' ? 8 : 6;
            const barLeft = preset.key === 'og_dark' ? '#F5A623' : (activeShowCategory ? catMeta.hex : resolvedOfferColor);
            const barRight = preset.key === 'og_dark' ? '#B45309' : (activeShowCategory ? catMeta.hexEnd : shadeHex(resolvedOfferColor, -28));
            const barGrad = ctx.createLinearGradient(0, 0, W, 0);
            barGrad.addColorStop(0, barLeft);
            barGrad.addColorStop(1, barRight);
            ctx.fillStyle = barGrad;
            ctx.fillRect(0, 0, W, barH);
        }

        const socialUser = (cfg?.usuarioSocial || 'botines_altagama.ok').replace(/^@/, '');
        const resolvedCta = (ctaText && ctaText.trim()) || 'PEDÍ EL TUYO AHORA';
        const brandPart = product.marca ? (' · ' + product.marca) : '';
        const catTxt = activeShowCategory
            ? `${catMeta.short}${brandPart}`.toUpperCase()
            : ((product.category || (product.type === 'ropa' ? 'ROPA DEPORTIVA' : 'CÉSPED NATURAL')) + brandPart).toUpperCase();
        const catTitleColor = activeShowCategory
            ? catMeta.hex
            : (theme.categoryColor || theme.accentColor);

        const badgeOpts = {
            promoText,
            offerMode: isOfferActive,
            offerDeadline,
            offerColorHex: resolvedOfferColor,
            catMeta,
            showCategoryBadge: activeShowCategory,
        };

        const footerLoc = showLocationBadge ? 'BAHÍA BLANCA  ·  ' : '';
        const footerLine = `BOTINES ALTA GAMA  ·  ${footerLoc}@${socialUser}`;

        // Placa 1:1 Oscura Auto-Enfoque con Logo Web en Lateral Derecho Superior (Compartir URL / Portada)
        if (preset.key === 'og_dark') {
            const padX = 50;
            const innerW = W - padX * 2;
            const safeTop = 34;

            if (showLogo) {
                drawBrandHeaderTopRight(ctx, logoImg, cfg, theme, padX, safeTop, innerW, 0.88, socialUser);
            }
            drawTopBadgesRows(ctx, product, pricing, theme, padX, safeTop + 4, Math.round(innerW * 0.50), 0.78, {
                ...badgeOpts,
                catMeta,
                showCategoryBadge: true,
            });

            const footerY = H - 30 - 16;
            const priceScaleOg = 0.74;
            const priceBoxH = showPrice ? Math.round(PRICE_BOX_BASE_H * priceScaleOg) : 0;
            const priceY = showPrice ? (footerY - 16 - priceBoxH) : footerY - 10;

            const ogRawTitle = (product.name || 'Botines Alta Gama').toUpperCase();
            const ogTitleFont = ogRawTitle.length <= 16 ? 50 : (ogRawTitle.length <= 28 ? 42 : 34);
            const ogLineStep = Math.round(ogTitleFont * 1.08);
            ctx.font = `italic 700 ${ogTitleFont}px Oswald, Impact, sans-serif`;
            const ogLines = wrapLines(ctx, ogRawTitle, innerW, 2);

            const ogCatSize = 18;
            const ogIdH = ogCatSize + 6 + ogLines.length * ogLineStep;
            const ogIdY = priceY - 16 - ogIdH;

            const ogStageY = safeTop + 98;
            const ogStageH = Math.max(360, ogIdY - 14 - ogStageY);

            drawProductHero(ctx, prodImg, logoImg, theme, {
                x: padX,
                y: ogStageY,
                w: innerW,
                h: ogStageH,
            }, {
                fitMode,
                zoom,
                offsetX,
                offsetY,
                autoFocus: autoFocus !== false,
                darkFrame: true,
                scale: 0.94,
            });

            let oty = ogIdY;
            ctx.save();
            ctx.font = `800 ${ogCatSize}px Inter, system-ui, sans-serif`;
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            const ogDotSize = 13;
            fillRoundRect(ctx, padX, oty + 3, ogDotSize, ogDotSize, 4, catMeta.hex, null, 0);
            ctx.fillStyle = catMeta.hex;
            ctx.fillText(`${catMeta.short}${brandPart}`.toUpperCase(), padX + ogDotSize + 9, oty, innerW - 130);
            ctx.fillStyle = theme.accentBright;
            ctx.textAlign = 'right';
            ctx.fillText(`★ ${Number(product.rating || 5).toFixed(1)}`, padX + innerW, oty);
            ctx.restore();
            oty += ogCatSize + 6;

            ctx.save();
            ctx.font = `italic 700 ${ogTitleFont}px Oswald, Impact, sans-serif`;
            ctx.fillStyle = theme.titleColor;
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            ogLines.forEach((ln) => {
                ctx.fillText(ln, padX, oty);
                oty += ogLineStep;
            });
            ctx.restore();

            if (showPrice) {
                drawPricingBox(ctx, pricing, theme, padX, priceY, innerW, priceScaleOg, true);
            }

            ctx.save();
            ctx.font = '600 15px Inter, system-ui, sans-serif';
            ctx.fillStyle = theme.mutedColor;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'top';
            ctx.fillText(`${footerLine}  ·  ENVÍOS TODO EL PAÍS`, W / 2, footerY, innerW);
            ctx.restore();
            return canvas;
        }

        if (preset.key === 'landscape') {
            const padX = 64;
            const safeTop = 46;
            const safeBot = 62;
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
                zoom,
                offsetX,
                offsetY,
                autoFocus: Boolean(autoFocus),
                scale: 1.05,
            });

            let ry = safeTop;
            if (showLogo) {
                const lh = drawBrandHeader(ctx, logoImg, cfg, theme, rightX, ry, rightW, 0.92, socialUser);
                ry += lh + 20;
            }

            const badgesH = drawTopBadgesRows(ctx, product, pricing, theme, rightX, ry, rightW, 0.90, badgeOpts);
            ry += badgesH + 20;

            const footerY = H - safeBot - 20;
            const ctaH = 70;
            const ctaY = footerY - 22 - ctaH;
            const priceScaleL = 0.92;
            const priceBoxH = showPrice ? Math.round(PRICE_BOX_BASE_H * priceScaleL) : 0;
            const priceY = showPrice ? (ctaY - 20 - priceBoxH) : ctaY;

            const rawTitle = (product.name || 'Botines Alta Gama').toUpperCase();
            const lTitleFont = rawTitle.length <= 12 ? 86 : (rawTitle.length <= 24 ? 70 : 54);
            const lLineStep = Math.round(lTitleFont * 1.08);
            ctx.font = `italic 700 ${lTitleFont}px Oswald, Impact, sans-serif`;
            const lines = wrapLines(ctx, rawTitle, rightW, 2);

            const specList = (showSpecs && Array.isArray(product.specs) && product.specs.length) ? product.specs.slice(0, 2) : [];
            const availMid = Math.max(0, (priceY - 18) - ry);
            const blockH = 34 + lines.length * lLineStep + (specList.length ? 36 : 0);
            ry += Math.max(0, Math.round((availMid - blockH) * 0.45));

            ctx.save();
            ctx.font = '800 20px Inter, system-ui, sans-serif';
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            let catDrawX = rightX;
            if (activeShowCategory) {
                fillRoundRect(ctx, rightX, ry + 3, 14, 14, 4, catMeta.hex, null, 0);
                catDrawX += 22;
            }
            ctx.fillStyle = catTitleColor;
            ctx.fillText(catTxt, catDrawX, ry, rightW - (activeShowCategory ? 132 : 110));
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
        const safeTop = isStory ? 136 : (isPost ? 40 : 50);
        const safeBottom = isStory ? 160 : (isPost ? 38 : 50);

        let curY = safeTop;
        const headerScale = isPost ? 0.88 : (isStory ? 1.02 : 0.94);
        if (showLogo) {
            const lh = drawBrandHeader(ctx, logoImg, cfg, theme, padX, curY, innerW, headerScale, socialUser);
            curY += lh + (isPost ? 12 : (isStory ? 22 : 14));
        }

        const pillScale = isPost ? 0.80 : (isStory ? 1.0 : 0.88);
        const badgesH = drawTopBadgesRows(ctx, product, pricing, theme, padX, curY, innerW, pillScale, badgeOpts);
        curY += badgesH + (isPost ? 10 : (isStory ? 14 : 12));

        // Calcular anclaje exacto desde abajo para respetar Zonas Seguras (>= 160px abajo en 9:16)
        const footerFont = isPost ? 15.5 : (isStory ? 19.5 : 17.5);
        const footerY = H - safeBottom - footerFont - 4;
        const footerToCtaGap = isPost ? 12 : (isStory ? 26 : 16);
        const ctaH = isPost ? 60 : (isStory ? 84 : 68);
        const ctaY = footerY - footerToCtaGap - ctaH;

        const priceScale = isPost ? 0.75 : (isStory ? 1.0 : 0.85);
        const priceBoxH = showPrice ? Math.round(PRICE_BOX_BASE_H * priceScale) : 0;
        const priceToCtaGap = showPrice ? (isPost ? 12 : (isStory ? 24 : 16)) : 0;
        const priceY = showPrice ? (ctaY - priceToCtaGap - priceBoxH) : ctaY;

        const rawTitle = (product.name || 'Botines Alta Gama').toUpperCase();
        const titleFont = isStory
            ? (rawTitle.length <= 13 ? 88 : (rawTitle.length <= 24 ? 72 : 58))
            : (isPost
                ? (rawTitle.length <= 14 ? 52 : (rawTitle.length <= 24 ? 44 : 36))
                : (rawTitle.length <= 14 ? 66 : (rawTitle.length <= 24 ? 54 : 44)));
        const lineStep = Math.round(titleFont * 1.08);
        ctx.font = `italic 700 ${titleFont}px Oswald, Impact, sans-serif`;
        const titleLines = wrapLines(ctx, rawTitle, innerW, 2);

        const catSize = isPost ? 18 : (isStory ? 22 : 20);
        const catToTitleGap = isPost ? 6 : 10;
        const swEstimate = showSpecs ? (isPost ? 32 : 42) : 0;
        const specRaw = (showSpecs && Array.isArray(product.specs) && product.specs.length) ? product.specs.slice(0, 2) : [];
        const specTextH = (showSpecs && specRaw.length) ? (isPost ? 22 : 28) : 0;
        const idBlockToPriceGap = showSpecs ? (isPost ? 14 : (isStory ? 28 : 18)) : (isPost ? 16 : (isStory ? 44 : 24));

        const idBlockH = catSize + catToTitleGap + (titleLines.length * lineStep) + (showSpecs ? (12 + swEstimate + specTextH) : 0);
        const idStartY = priceY - idBlockToPriceGap - idBlockH;

        const stageGapTop = isPost ? 6 : 10;
        const stageGapBot = isPost ? 12 : (isStory ? 24 : 14);
        const stageY = curY + stageGapTop;
        const stageH = Math.max(isPost ? 260 : 360, idStartY - stageGapBot - stageY);

        drawProductHero(ctx, prodImg, logoImg, theme, {
            x: padX - (isPost ? 10 : 18),
            y: stageY,
            w: innerW + (isPost ? 20 : 36),
            h: stageH,
        }, {
            fitMode,
            zoom,
            offsetX,
            offsetY,
            autoFocus: Boolean(autoFocus),
            scale: isPost ? 0.85 : (isStory ? 1.05 : 0.94),
        });

        let ty = idStartY;
        ctx.save();
        ctx.font = `800 ${catSize}px Inter, system-ui, sans-serif`;
        ctx.textBaseline = 'top';
        ctx.textAlign = 'left';
        let titleCatX = padX;
        if (activeShowCategory) {
            const dotSize = Math.round(catSize * 0.72);
            fillRoundRect(ctx, padX, ty + Math.round((catSize - dotSize) / 2), dotSize, dotSize, 4, catMeta.hex, null, 0);
            titleCatX += dotSize + 9;
        }
        ctx.fillStyle = catTitleColor;
        ctx.fillText(catTxt, titleCatX, ty, innerW - (activeShowCategory ? 138 : 115));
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
        const deadline = formatOfferDeadline(overrides?.offerDeadline || '');
        const offerActive = overrides?.offerMode === true || Boolean(deadline);
        const deadlineLineWa = (offerActive && deadline) ? `\n⏰ Oferta válida hasta el *${deadline}*` : '';
        const deadlineLine = (offerActive && deadline) ? `\n⏰ Oferta válida hasta el ${deadline}` : '';

        if (platform === 'whatsapp') {
            return `🔥 *${name}* en *${brand}*\n💸 Transferencia (-${pct}% OFF): *${tr}*\n💳 ${cuotasN} cuotas sin interés de *${cuota}* (Lista ${lista})${deadlineLineWa}\n👟 Talles disponibles: ${talles}\n📍 Bahía Blanca y envíos a todo el país 🇦🇷\n👉 Miralo acá: ${productUrl}`;
        }
        if (platform === 'facebook') {
            return `⚽ ${name} — Nuevo ingreso en ${brand}\n✅ Transferencia: ${tr} (-${pct}% OFF) | ${cuotasN} cuotas s/i de ${cuota}${deadlineLine}\n👟 Talles: ${talles}\n📍 Bahía Blanca (entregas locales) y envíos en 24hs a toda Argentina.\n📲 Seguinos @${socialUser} · Compra directa: ${productUrl}`;
        }
        if (platform === 'tiktok') {
            return `🔥 ¿Viste los ${name}? ${tr} por transferencia (-${pct}% OFF) o ${cuotasN} cuotas s/i de ${cuota}${deadline ? ' · Hasta ' + deadline : ''} ⚽ Talles: ${talles} 👇 @${socialUser} ${productUrl}\n\n#Botines #FutbolBahiaBlanca #BotinesAltaGama${marcaTag}`;
        }
        return `🔥 ${name} disponibles en ${brand}!\n💸 Transferencia: ${tr} (-${pct}% OFF)\n💳 ${cuotasN} cuotas s/i de ${cuota} (Lista: ${lista})${deadlineLine}\n👟 Talles: ${talles}\n📍 Bahía Blanca · Envíos a todo el país\n📲 IG: @${socialUser} · Pedilo acá: ${productUrl}\n\n#BotinesAltaGama #BotinesBahiaBlanca #FutbolArgentina${marcaTag}`;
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
        CATEGORY_PRESETS,
        OFFER_COLOR_PRESETS,
        shadeHex,
        slugifyCategoryKey,
        analyzeImageSubjectBounds,
        resolveCategoryMeta,
        resolveEffectivePricing,
        renderPlaque,
        downloadPlaque,
        copyPlaqueImage,
        buildDefaultCaption,
        buildPlatformCaption,
        shareToNetwork,
    };
})(window);
