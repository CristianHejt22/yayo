// public/assets/js/social-plaque.js
// Motor de Placas Pro para Redes Sociales — BOTINES ALTA GAMA (Temas, Iluminación, Formatos & Compartir)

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
        obsidian: {
            key: 'obsidian',
            label: 'Obsidian Oro',
            bgStops: ['#050505', '#0D0D12', '#050505'],
            glowPrimary: 'rgba(245, 166, 35, 0.22)',
            glowSecondary: 'rgba(16, 185, 129, 0.11)',
            beamColor: 'rgba(245, 166, 35, 0.045)',
            cardBg: '#16161C',
            cardBorder: 'rgba(245, 166, 35, 0.26)',
            stageStops: ['#202029', '#0B0B0F', '#050505'],
            stageBorder: 'rgba(255,255,255,0.10)',
            stageGlow: 'rgba(245, 166, 35, 0.20)',
            titleColor: '#FFFFFF',
            subTextColor: '#D4D4D8',
            mutedColor: '#A1A1AA',
            accentColor: '#F5A623',
            accentBright: '#FFB800',
            priceBgStops: ['#081310', '#060809'],
            priceBorder: 'rgba(16, 185, 129, 0.48)',
            priceTextColor: '#FFFFFF',
            listPriceColor: '#71717A',
            ctaBg: '#F5A623',
            ctaBorder: '#FFB800',
            ctaText: '#050505',
            flashRibbon: null,
        },
        bahia: {
            key: 'bahia',
            label: 'Bahía Eléctrico',
            bgStops: ['#040711', '#0B1325', '#05060B'],
            glowPrimary: 'rgba(0, 158, 227, 0.26)',
            glowSecondary: 'rgba(245, 166, 35, 0.14)',
            beamColor: 'rgba(0, 158, 227, 0.055)',
            cardBg: '#0F1629',
            cardBorder: 'rgba(0, 158, 227, 0.34)',
            stageStops: ['#16223F', '#090F1E', '#05070E'],
            stageBorder: 'rgba(0, 158, 227, 0.24)',
            stageGlow: 'rgba(0, 158, 227, 0.24)',
            titleColor: '#FFFFFF',
            subTextColor: '#E2E8F0',
            mutedColor: '#94A3B8',
            accentColor: '#38BDF8',
            accentBright: '#FFB800',
            priceBgStops: ['#071923', '#060B14'],
            priceBorder: 'rgba(56, 189, 248, 0.45)',
            priceTextColor: '#FFFFFF',
            listPriceColor: '#64748B',
            ctaBg: '#FFB800',
            ctaBorder: '#FDE047',
            ctaText: '#050505',
            flashRibbon: null,
        },
        flash: {
            key: 'flash',
            label: 'Oferta Flash',
            bgStops: ['#0B0405', '#17080A', '#050505'],
            glowPrimary: 'rgba(239, 68, 68, 0.26)',
            glowSecondary: 'rgba(245, 166, 35, 0.16)',
            beamColor: 'rgba(239, 68, 68, 0.055)',
            cardBg: '#191215',
            cardBorder: 'rgba(239, 68, 68, 0.38)',
            stageStops: ['#28171B', '#0F090B', '#050505'],
            stageBorder: 'rgba(245, 166, 35, 0.25)',
            stageGlow: 'rgba(245, 166, 35, 0.22)',
            titleColor: '#FFFFFF',
            subTextColor: '#F4F4F5',
            mutedColor: '#D4D4D8',
            accentColor: '#FB923C',
            accentBright: '#FACC15',
            priceBgStops: ['#081A13', '#070908'],
            priceBorder: 'rgba(16, 185, 129, 0.65)',
            priceTextColor: '#FFFFFF',
            listPriceColor: '#A1A1AA',
            ctaBg: '#EF4444',
            ctaBorder: '#F87171',
            ctaText: '#FFFFFF',
            flashRibbon: '⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES',
        },
        clean: {
            key: 'clean',
            label: 'Editorial Blanco',
            bgStops: ['#0B0B0F', '#14141A', '#09090D'],
            glowPrimary: 'rgba(245, 166, 35, 0.18)',
            glowSecondary: 'rgba(255, 255, 255, 0.08)',
            beamColor: 'rgba(255, 255, 255, 0.035)',
            cardBg: '#F8FAFC',
            cardBorder: '#E2E8F0',
            stageStops: ['#FFFFFF', '#F1F5F9', '#E2E8F0'],
            stageBorder: '#CBD5E1',
            stageGlow: 'rgba(245, 166, 35, 0.12)',
            titleColor: '#09090B',
            subTextColor: '#334155',
            mutedColor: '#64748B',
            accentColor: '#D97706',
            accentBright: '#B45309',
            priceBgStops: ['#09090B', '#18181D'],
            priceBorder: '#F5A623',
            priceTextColor: '#FFFFFF',
            listPriceColor: '#94A3B8',
            ctaBg: '#09090B',
            ctaBorder: '#F5A623',
            ctaText: '#FFB800',
            flashRibbon: null,
        },
    };

    const imageCache = new Map();

    function formatARS(val) {
        return '$' + Math.round(Number(val) || 0).toLocaleString('es-AR');
    }

    function getTransferPrice(listPrice, cfg) {
        const pct = Number(cfg?.transferPct ?? 15);
        return Math.round((Number(listPrice) || 0) * (1 - pct / 100));
    }

    function getInstallmentPrice(listPrice, cfg) {
        const cuotas = Math.max(1, Number(cfg?.cuotas ?? 6));
        return Math.round((Number(listPrice) || 0) / cuotas);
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

    function roundRectPath(ctx, x, y, w, h, r) {
        const rad = Math.min(r, w / 2, h / 2);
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
        if (!words.length) return ['PRODUCTO OFICIAL'];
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

    function drawFittedImage(ctx, img, boxX, boxY, boxW, boxH, options = {}) {
        const {
            fit = 'contain',
            zoom = 1,
            pad = 0,
            radius = 0,
            frameRadius = 0,
            frameShadow = false,
            frameBorder = '',
        } = options;

        const targetX = boxX + pad;
        const targetY = boxY + pad;
        const targetW = Math.max(10, boxW - pad * 2);
        const targetH = Math.max(10, boxH - pad * 2);

        const iw = img.naturalWidth || img.width || targetW;
        const ih = img.naturalHeight || img.height || targetH;
        const baseScale = fit === 'cover'
            ? Math.max(targetW / iw, targetH / ih)
            : Math.min(targetW / iw, targetH / ih);

        const scale = baseScale * Math.max(0.5, Math.min(2.2, Number(zoom) || 1));
        const dw = iw * scale;
        const dh = ih * scale;
        const dx = targetX + (targetW - dw) / 2;
        const dy = targetY + (targetH - dh) / 2;

        ctx.save();
        if (radius > 0) {
            roundRectPath(ctx, boxX, boxY, boxW, boxH, radius);
            ctx.clip();
        } else {
            ctx.beginPath();
            ctx.rect(boxX, boxY, boxW, boxH);
            ctx.clip();
        }

        if (frameShadow && fit !== 'cover') {
            const fx = Math.max(boxX, dx);
            const fy = Math.max(boxY, dy);
            const fw = Math.min(boxX + boxW, dx + dw) - fx;
            const fh = Math.min(boxY + boxH, dy + dh) - fy;
            if (fw > 20 && fh > 20) {
                ctx.save();
                ctx.shadowColor = 'rgba(0, 0, 0, 0.55)';
                ctx.shadowBlur = 32;
                ctx.shadowOffsetY = 14;
                roundRectPath(ctx, fx, fy, fw, fh, frameRadius || 22);
                ctx.fillStyle = 'rgba(0, 0, 0, 0.01)';
                ctx.fill();
                ctx.restore();
            }
        }

        if (frameRadius > 0 && fit !== 'cover') {
            const cx = Math.max(boxX, dx);
            const cy = Math.max(boxY, dy);
            const cw = Math.min(boxX + boxW, dx + dw) - cx;
            const ch = Math.min(boxY + boxH, dy + dh) - cy;
            if (cw > 20 && ch > 20) {
                roundRectPath(ctx, cx, cy, cw, ch, Math.min(frameRadius, cw * 0.14, ch * 0.14));
                ctx.clip();
            }
        }

        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(img, dx, dy, dw, dh);

        if (frameBorder && fit !== 'cover') {
            const cx = Math.max(boxX, dx);
            const cy = Math.max(boxY, dy);
            const cw = Math.min(boxX + boxW, dx + dw) - cx;
            const ch = Math.min(boxY + boxH, dy + dh) - cy;
            if (cw > 20 && ch > 20) {
                roundRectPath(ctx, cx, cy, cw, ch, Math.min(frameRadius || 22, cw * 0.14, ch * 0.14));
                ctx.strokeStyle = frameBorder;
                ctx.lineWidth = 2;
                ctx.stroke();
            }
        }
        ctx.restore();
    }

    function drawPill(ctx, text, x, y, opts = {}) {
        const fontSize = opts.fontSize || 20;
        const padX = opts.padX || 20;
        const height = opts.height || Math.round(fontSize * 2.05);
        ctx.save();
        ctx.font = `800 ${fontSize}px Inter, system-ui, sans-serif`;
        const tw = ctx.measureText(text).width;
        const w = Math.min(opts.maxWidth || 900, tw + padX * 2);
        fillRoundRect(
            ctx,
            x,
            y,
            w,
            height,
            height / 2,
            opts.bg || 'rgba(5,5,5,0.88)',
            opts.border || 'rgba(255,255,255,0.16)',
            opts.lineWidth || 2
        );
        ctx.fillStyle = opts.color || '#FFFFFF';
        ctx.textBaseline = 'middle';
        ctx.textAlign = 'center';
        ctx.fillText(text, x + w / 2, y + height / 2 + 1, w - padX);
        ctx.restore();
        return w;
    }

    function drawBrandHeader(ctx, logoImg, cfg, theme, x, y, maxW, scaleFactor = 1, align = 'left') {
        const logoSize = Math.round(78 * scaleFactor);
        const titleSize = Math.round(34 * scaleFactor);
        const subSize = Math.round(13 * scaleFactor);
        const brandName = (cfg?.nombreTienda || 'BOTINES ALTA GAMA').toUpperCase();
        const words = brandName.split(/\s+/);
        const mainWord = words[0] || 'BOTINES';
        const subWords = words.slice(1).join(' ') || 'ALTA GAMA';

        ctx.save();
        let startX = x;
        if (align === 'center') {
            ctx.font = `italic 700 ${titleSize}px Oswald, Impact, sans-serif`;
            const textW = Math.max(ctx.measureText(mainWord).width, 140 * scaleFactor);
            const totalW = (logoImg ? logoSize + 18 * scaleFactor : 0) + textW;
            startX = x + (maxW - totalW) / 2;
        }

        if (logoImg) {
            const glow = ctx.createRadialGradient(
                startX + logoSize / 2,
                y + logoSize / 2,
                logoSize * 0.08,
                startX + logoSize / 2,
                y + logoSize / 2,
                logoSize * 0.72
            );
            glow.addColorStop(0, 'rgba(245, 166, 35, 0.34)');
            glow.addColorStop(1, 'rgba(245, 166, 35, 0)');
            ctx.fillStyle = glow;
            ctx.beginPath();
            ctx.arc(startX + logoSize / 2, y + logoSize / 2, logoSize * 0.72, 0, Math.PI * 2);
            ctx.fill();

            drawFittedImage(ctx, logoImg, startX, y, logoSize, logoSize, { fit: 'contain', pad: 2 });
            startX += logoSize + Math.round(16 * scaleFactor);
        }

        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        ctx.font = `italic 700 ${titleSize}px Oswald, Impact, sans-serif`;
        ctx.fillStyle = theme.titleColor;
        ctx.fillText(mainWord, startX, y + Math.round(6 * scaleFactor));

        ctx.font = `800 ${subSize}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = theme.accentColor;
        const spacedSub = subWords.split('').join(' ');
        ctx.fillText(spacedSub, startX + 2, y + Math.round(46 * scaleFactor));
        ctx.restore();
        return logoSize;
    }

    function drawImageStage(ctx, productImg, logoImg, product, cfg, theme, box, options) {
        const { x, y, w, h } = box;
        const scale = options.scale || 1;
        const pct = Math.round(Number(cfg?.transferPct ?? 15));
        const rawBadges = Array.isArray(product.badges)
            ? product.badges.map((b) => String(b || '').trim().toUpperCase()).filter(Boolean)
            : [];
        const nonHotBadge = rawBadges.find((b) => b !== 'HOT' && !b.includes('🔥'));
        const leftBadge = nonHotBadge || (!product.isOffer ? (rawBadges[0] || (product.type === 'ropa' ? 'ROPA PRO' : 'ALTA GAMA')) : '');
        const studioBg = options.fitMode !== 'cover' ? getStudioLightBgColor(productImg) : '';
        const isLightStudio = Boolean(studioBg);
        const activeBorder = isLightStudio && theme.key !== 'clean' ? 'rgba(255,255,255,0.22)' : theme.stageBorder;

        // Fondo de escenario: color sólido exacto en fotos de estudio blancas para fundir bordes sin costura
        let stageFill = studioBg;
        if (!stageFill) {
            const stageGrad = ctx.createRadialGradient(x + w / 2, y + h * 0.45, w * 0.06, x + w / 2, y + h * 0.5, w * 0.72);
            stageGrad.addColorStop(0, theme.stageStops[0]);
            stageGrad.addColorStop(0.58, theme.stageStops[1]);
            stageGrad.addColorStop(1, theme.stageStops[2]);
            stageFill = stageGrad;
        }
        fillRoundRect(ctx, x, y, w, h, 34 * scale, stageFill, activeBorder, 2);

        if (productImg) {
            const pad = options.fitMode === 'cover'
                ? 0
                : Math.round(Math.min(w, h) * (isLightStudio ? 0.065 : 0.045));
            drawFittedImage(ctx, productImg, x, y, w, h, {
                fit: options.fitMode === 'cover' ? 'cover' : 'contain',
                zoom: options.zoom || 1,
                pad,
                radius: 34 * scale,
                frameRadius: isLightStudio ? 0 : Math.round(24 * scale),
                frameShadow: !isLightStudio,
                frameBorder: isLightStudio ? '' : (theme.key === 'clean' ? 'rgba(15,23,42,0.12)' : 'rgba(255,255,255,0.14)'),
            });
        } else if (logoImg) {
            const fbSize = Math.min(w, h) * 0.46;
            drawFittedImage(ctx, logoImg, x + (w - fbSize) / 2, y + (h - fbSize) / 2, fbSize, fbSize, { fit: 'contain' });
        }

        // Resplandor ambiental sutil y sombra de piso solo en escenarios oscuros / PNG transparentes
        if (!isLightStudio) {
            const amb = ctx.createRadialGradient(x + w / 2, y + h * 0.50, 10, x + w / 2, y + h * 0.50, w * 0.46);
            amb.addColorStop(0, theme.stageGlow);
            amb.addColorStop(1, 'rgba(0, 0, 0, 0)');
            ctx.fillStyle = amb;
            ctx.beginPath();
            ctx.arc(x + w / 2, y + h * 0.50, w * 0.46, 0, Math.PI * 2);
            ctx.fill();

            if (options.fitMode !== 'cover') {
                ctx.save();
                ctx.translate(x + w / 2, y + h * 0.86);
                ctx.scale(1, 0.18);
                const floor = ctx.createRadialGradient(0, 0, 10, 0, 0, w * 0.30);
                floor.addColorStop(0, theme.key === 'clean' ? 'rgba(15,23,42,0.14)' : 'rgba(0,0,0,0.48)');
                floor.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.fillStyle = floor;
                ctx.beginPath();
                ctx.arc(0, 0, w * 0.30, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }
        }

        // Pastillas superiores compactas sin duplicar HOT
        const pillFont = Math.round(16 * scale);
        const pillH = Math.round(35 * scale);
        const curY = y + Math.round(18 * scale);
        let leftPillX = x + Math.round(18 * scale);

        if (leftBadge) {
            const badgeW = drawPill(ctx, leftBadge, leftPillX, curY, {
                fontSize: pillFont,
                height: pillH,
                padX: Math.round(16 * scale),
                bg: 'rgba(11,11,15,0.88)',
                border: 'rgba(255,255,255,0.22)',
                color: '#FFFFFF',
                maxWidth: w * 0.42,
            });
            leftPillX += badgeW + Math.round(8 * scale);
        }

        drawPill(ctx, `-${pct}% TRANSF.`, leftPillX, curY, {
            fontSize: pillFont,
            height: pillH,
            padX: Math.round(15 * scale),
            bg: '#10B981',
            border: '#059669',
            color: '#050505',
            maxWidth: w * 0.38,
        });

        if (product.isOffer) {
            const hotW = Math.round(108 * scale);
            drawPill(ctx, '🔥 HOT', x + w - hotW - Math.round(18 * scale), curY, {
                fontSize: pillFont,
                height: pillH,
                padX: Math.round(16 * scale),
                bg: '#F5A623',
                border: '#D97706',
                color: '#050505',
                maxWidth: hotW,
            });
        }

        // Marca de agua del logo encajada abajo a la derecha
        if (options.watermarkLogo && logoImg) {
            const wmSize = Math.round(56 * scale);
            const wmX = x + w - wmSize - Math.round(18 * scale);
            const wmY = y + h - wmSize - Math.round(18 * scale);
            fillRoundRect(ctx, wmX - 8, wmY - 8, wmSize + 16, wmSize + 16, 16 * scale, 'rgba(9,9,11,0.86)', 'rgba(245,166,35,0.52)', 1.5);
            drawFittedImage(ctx, logoImg, wmX, wmY, wmSize, wmSize, { fit: 'contain', pad: 2 });
        }

        // Etiqueta discreta inferior izquierda cuando ubicación activa
        if (options.showLocationBadge) {
            drawPill(ctx, '📍 BAHÍA BLANCA · TODO EL PAÍS', x + Math.round(18 * scale), y + h - Math.round(32 * scale) - Math.round(18 * scale), {
                fontSize: Math.round(13.5 * scale),
                height: Math.round(32 * scale),
                padX: Math.round(14 * scale),
                bg: 'rgba(9,9,11,0.86)',
                border: 'rgba(245,166,35,0.45)',
                color: '#FDE68A',
                maxWidth: w - Math.round(122 * scale),
            });
        }
    }

    const PRICE_BOX_BASE_H = 162;

    function drawPricingBox(ctx, product, cfg, theme, x, y, w, scale = 1, showPrice = true) {
        if (!showPrice) return 0;
        const pct = Math.round(Number(cfg?.transferPct ?? 15));
        const cuotas = Math.max(1, Number(cfg?.cuotas ?? 6));
        const listPrice = Number(product.listPrice || 0);
        const trPrice = getTransferPrice(listPrice, cfg);
        const cuotaVal = getInstallmentPrice(listPrice, cfg);
        const boxH = Math.round(PRICE_BOX_BASE_H * scale);
        const padX = Math.round(28 * scale);

        const pGrad = ctx.createLinearGradient(x, y, x + w, y + boxH);
        pGrad.addColorStop(0, theme.priceBgStops[0]);
        pGrad.addColorStop(1, theme.priceBgStops[1]);
        fillRoundRect(ctx, x, y, w, boxH, 26 * scale, pGrad, theme.priceBorder, 2);

        ctx.save();
        ctx.textBaseline = 'top';
        ctx.textAlign = 'left';

        ctx.font = `800 ${Math.round(16 * scale)}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = '#10B981';
        ctx.fillText(`TRANSFERENCIA BANCARIA (-${pct}% OFF)`, x + padX, y + Math.round(18 * scale));

        if (listPrice > 0) {
            ctx.font = `600 ${Math.round(21 * scale)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.listPriceColor;
            ctx.textAlign = 'right';
            const listTxt = `Lista ${formatARS(listPrice)}`;
            const listW = ctx.measureText(listTxt).width;
            const lxRight = x + w - padX;
            const ly = y + Math.round(17 * scale);
            ctx.fillText(listTxt, lxRight, ly);
            ctx.strokeStyle = theme.listPriceColor;
            ctx.lineWidth = Math.max(2, 2.1 * scale);
            ctx.beginPath();
            ctx.moveTo(lxRight - listW - 3, ly + Math.round(11 * scale));
            ctx.lineTo(lxRight + 3, ly + Math.round(11 * scale));
            ctx.stroke();
        }

        ctx.textAlign = 'left';
        let trFont = Math.round(60 * scale);
        const trText = formatARS(trPrice);
        ctx.font = `900 ${trFont}px Inter, system-ui, sans-serif`;
        const maxPriceW = w - padX * 2;
        while (trFont > Math.round(36 * scale) && ctx.measureText(trText).width > maxPriceW) {
            trFont -= 2;
            ctx.font = `900 ${trFont}px Inter, system-ui, sans-serif`;
        }
        ctx.fillStyle = theme.priceTextColor;
        ctx.fillText(trText, x + padX, y + Math.round(44 * scale));

        ctx.font = `700 ${Math.round(19.5 * scale)}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = '#FFB800';
        ctx.fillText(`💳 ${cuotas} cuotas sin interés de ${formatARS(cuotaVal)} · Envío todo el país`, x + padX, y + Math.round(118 * scale), maxPriceW);
        ctx.restore();
        return boxH;
    }

    function drawColorSwatches(ctx, product, colorsMap, theme, x, y, scale = 1, maxW = 700, selectedColor = '') {
        const colors = Array.isArray(product.colors) ? product.colors.slice(0, 6) : [];
        const sizes = Array.isArray(product.sizes) ? product.sizes.slice(0, 6) : [];
        if (!colors.length && !sizes.length) return 0;

        const r = Math.round(13 * scale);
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
                ctx.strokeStyle = isSelected ? theme.accentBright : theme.cardBorder;
                ctx.lineWidth = isSelected ? Math.max(3, 3.5 * scale) : Math.max(2, 2.2 * scale);
                ctx.stroke();
                ctx.restore();
                cx += r * 2 + Math.round(12 * scale);
            });
        } else {
            cx = x;
        }

        const labelParts = [];
        if (activeName && activeName !== 'Único') labelParts.push(`Color: ${activeName}`);
        if (sizes.length) labelParts.push(`Talles: ${sizes.join(' · ')}`);
        if (labelParts.length) {
            const textX = colors.length ? cx + Math.round(8 * scale) : x;
            const availW = Math.max(80, (x + maxW) - textX);
            ctx.save();
            ctx.font = `600 ${Math.round(18 * scale)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.mutedColor;
            ctx.textBaseline = 'middle';
            ctx.fillText(labelParts.join(' · '), textX, cy + 1, availW);
            ctx.restore();
        }
        return r * 2 + 4;
    }

    function drawBackground(ctx, w, h, theme) {
        const bg = ctx.createLinearGradient(0, 0, w, h);
        bg.addColorStop(0, theme.bgStops[0]);
        bg.addColorStop(0.55, theme.bgStops[1]);
        bg.addColorStop(1, theme.bgStops[2]);
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, w, h);

        // Franjas diagonales de luz de estadio sutiles
        ctx.save();
        ctx.fillStyle = theme.beamColor;
        for (let i = -1; i < 4; i++) {
            ctx.beginPath();
            const bx = (w * 0.28) * i;
            ctx.moveTo(bx, 0);
            ctx.lineTo(bx + w * 0.14, 0);
            ctx.lineTo(bx - w * 0.18, h);
            ctx.lineTo(bx - w * 0.32, h);
            ctx.closePath();
            ctx.fill();
        }
        ctx.restore();

        const g1 = ctx.createRadialGradient(w * 0.85, h * 0.12, 10, w * 0.85, h * 0.12, Math.max(w, h) * 0.58);
        g1.addColorStop(0, theme.glowPrimary);
        g1.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = g1;
        ctx.fillRect(0, 0, w, h);

        const g2 = ctx.createRadialGradient(w * 0.15, h * 0.88, 10, w * 0.15, h * 0.88, Math.max(w, h) * 0.48);
        g2.addColorStop(0, theme.glowSecondary);
        g2.addColorStop(1, 'rgba(0, 0, 0, 0)');
        ctx.fillStyle = g2;
        ctx.fillRect(0, 0, w, h);
    }

    function resolveThemeAccent(baseTheme, customAccentHex) {
        const raw = String(customAccentHex || '').trim();
        if (!/^#[0-9a-fA-F]{6}$/.test(raw)) return baseTheme;
        const clean = raw.toUpperCase();
        const r = parseInt(clean.slice(1, 3), 16);
        const g = parseInt(clean.slice(3, 5), 16);
        const b = parseInt(clean.slice(5, 7), 16);
        const norm = [r, g, b].map((v) => {
            const s = v / 255;
            return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
        });
        const lum = 0.2126 * norm[0] + 0.7152 * norm[1] + 0.0722 * norm[2];
        const ctaText = lum > 0.48 ? '#050505' : '#FFFFFF';
        const rgba = (a) => `rgba(${r}, ${g}, ${b}, ${a})`;
        return {
            ...baseTheme,
            accentColor: clean,
            accentBright: clean,
            glowPrimary: rgba(0.28),
            beamColor: rgba(0.06),
            cardBorder: rgba(0.42),
            stageBorder: rgba(0.35),
            stageGlow: rgba(0.28),
            priceBorder: rgba(0.58),
            ctaBg: clean,
            ctaBorder: rgba(0.92),
            ctaText,
        };
    }

    async function renderPlaque(canvas, params) {
        if (!canvas) return null;
        const {
            product = {},
            cfg = {},
            colorsMap = {},
            formatKey = 'story',
            themeKey = 'obsidian',
            customAccentHex = '',
            selectedColor = '',
            imageUrl = '',
            fitMode = 'contain',
            zoom = 1,
            ctaText = '',
            showLogo = true,
            showPrice = true,
            showSpecs = true,
            watermarkLogo = true,
            showLocationBadge = true,
            logoUrl = 'public/assets/img/panther-logo.png?v=3',
        } = params || {};

        const preset = PRESETS[formatKey] || PRESETS.story;
        const theme = resolveThemeAccent(THEMES[themeKey] || THEMES.obsidian, customAccentHex);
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

        drawBackground(ctx, W, H, theme);

        const socialUser = (cfg?.usuarioSocial || 'botines_altagama.ok').replace(/^@/, '');
        const resolvedCta = (ctaText && ctaText.trim()) || 'PEDÍ EL TUYO AHORA';
        const catTxt = ((product.category || (product.type === 'ropa' ? 'ROPA DEPORTIVA' : 'BOTINES')) + (product.marca ? ' · ' + product.marca : '')).toUpperCase();

        if (preset.key === 'landscape') {
            const pad = 48;
            const cardX = pad;
            const cardY = pad;
            const cardW = W - pad * 2;
            const cardH = H - pad * 2;

            fillRoundRect(ctx, cardX, cardY, cardW, cardH, 42, theme.cardBg, theme.cardBorder, 3);

            const stageW = 880;
            const stageH = cardH - 64;
            drawImageStage(ctx, prodImg, logoImg, product, cfg, theme, {
                x: cardX + 32,
                y: cardY + 32,
                w: stageW,
                h: stageH,
            }, { fitMode, zoom, scale: 1.06, watermarkLogo: showLogo && watermarkLogo, showLocationBadge });

            const rightX = cardX + 32 + stageW + 46;
            const rightW = cardX + cardW - rightX - 42;
            let ry = cardY + 40;

            if (showLogo) {
                drawBrandHeader(ctx, logoImg, cfg, theme, rightX, ry, rightW, 1.02, 'left');
                ctx.save();
                ctx.font = '700 18px Inter, system-ui, sans-serif';
                ctx.fillStyle = theme.mutedColor;
                ctx.textAlign = 'right';
                ctx.textBaseline = 'middle';
                ctx.fillText(`@${socialUser}`, rightX + rightW, ry + 40);
                ctx.restore();
                ry += 96;
            }

            const footerY = cardY + cardH - 100;
            const priceScaleL = 1.02;
            const priceBoxHL = showPrice ? Math.round(PRICE_BOX_BASE_H * priceScaleL) : 0;
            const priceY = showPrice ? (footerY - priceBoxHL - 20) : footerY;

            const rawTitle = (product.name || 'Botines Alta Gama').toUpperCase();
            const lTitleFont = rawTitle.length <= 14 ? 88 : (rawTitle.length <= 26 ? 70 : 56);
            const lLineStep = Math.round(lTitleFont * 1.10);
            ctx.font = `italic 700 ${lTitleFont}px Oswald, Impact, sans-serif`;
            const lines = wrapLines(ctx, rawTitle, rightW, 2);

            const lHasSw = (Array.isArray(product.colors) && product.colors.length) || (Array.isArray(product.sizes) && product.sizes.length);
            const lSwEstimate = lHasSw ? (Math.round(26 * 1.14) + 26) : 0;
            const lSpecList = (showSpecs && Array.isArray(product.specs) && product.specs.length) ? product.specs.slice(0, 3) : [];
            const lSpecStep = 38;
            const lBlockH = (theme.flashRibbon ? 44 : 0)
                + 38
                + (lines.length * lLineStep)
                + 14
                + lSwEstimate
                + (lSpecList.length ? (lSpecList.length * lSpecStep + 14) : 0);

            const midAvail = Math.max(0, (priceY - 20) - ry);
            ry += Math.max(0, Math.round((midAvail - lBlockH) * 0.42));

            if (theme.flashRibbon) {
                drawPill(ctx, theme.flashRibbon, rightX, ry, { fontSize: 15, height: 34, padX: 16, bg: '#EF4444', border: '#F87171', color: '#FFFFFF', maxWidth: rightW });
                ry += 44;
            }

            ctx.font = '800 21px Inter, system-ui, sans-serif';
            ctx.fillStyle = theme.accentColor;
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            ctx.fillText(catTxt, rightX, ry, rightW - 110);
            ctx.fillStyle = theme.accentBright;
            const ratingStr = `★ ${Number(product.rating || 5).toFixed(1)}`;
            ctx.fillText(ratingStr, rightX + rightW - ctx.measureText(ratingStr).width, ry);
            ry += 38;

            ctx.font = `italic 700 ${lTitleFont}px Oswald, Impact, sans-serif`;
            ctx.fillStyle = theme.titleColor;
            lines.forEach((ln) => {
                ctx.fillText(ln, rightX, ry);
                ry += lLineStep;
            });

            ry += 14;
            const swH = drawColorSwatches(ctx, product, colorsMap, theme, rightX, ry, 1.14, rightW, selectedColor);
            if (swH > 0) ry += swH + 22;

            if (lSpecList.length) {
                const availSpecH = Math.max(0, priceY - ry - 16);
                const maxShowSpecs = Math.min(lSpecList.length, Math.floor(availSpecH / lSpecStep));
                ctx.font = '600 23px Inter, system-ui, sans-serif';
                lSpecList.slice(0, maxShowSpecs).forEach((sp) => {
                    ctx.fillStyle = theme.accentColor;
                    ctx.fillText('•', rightX, ry);
                    ctx.fillStyle = theme.subTextColor;
                    ctx.fillText(sp, rightX + 24, ry, rightW - 26);
                    ry += lSpecStep;
                });
            }

            // Franja discreta de confianza cuando sobra aire antes del precio en 16:9
            if (priceY - ry >= 72) {
                const trustY = ry + Math.round((priceY - ry - 36) * 0.45);
                drawPill(ctx, '✓ STOCK INMEDIATO  ·  BAHÍA BLANCA  ·  ENVÍOS A TODO EL PAÍS', rightX, trustY, {
                    fontSize: 15,
                    height: 34,
                    padX: 16,
                    bg: theme.key === 'clean' ? 'rgba(15,23,42,0.06)' : 'rgba(255,255,255,0.05)',
                    border: theme.stageBorder,
                    color: theme.subTextColor,
                    maxWidth: rightW,
                });
            }

            if (showPrice) {
                drawPricingBox(ctx, product, cfg, theme, rightX, priceY, rightW, priceScaleL, true);
            }

            fillRoundRect(ctx, rightX, footerY, rightW, 68, 34, theme.ctaBg, theme.ctaBorder, 2);
            ctx.font = '800 22px Inter, system-ui, sans-serif';
            ctx.fillStyle = theme.ctaText;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(`${resolvedCta}  ·  @${socialUser}`, rightX + rightW / 2, footerY + 35, rightW - 36);
            ctx.textAlign = 'left';
        } else {
            const isStory = preset.key === 'story';
            const isPost = preset.key === 'post';
            const outerPadX = isPost ? 36 : 48;
            const safeTop = isStory ? 96 : (isPost ? 30 : 36);
            const safeBottom = isStory ? 110 : (isPost ? 30 : 36);

            const cardX = outerPadX;
            const cardY = safeTop;
            const cardW = W - outerPadX * 2;
            const cardH = H - safeTop - safeBottom;

            fillRoundRect(ctx, cardX, cardY, cardW, cardH, 44, theme.cardBg, theme.cardBorder, 3);

            const innerX = cardX + (isPost ? 36 : 42);
            const innerW = cardW - (isPost ? 72 : 84);
            let curY = cardY + (isPost ? 22 : 30);

            // Medir dinámicamente el bloque inferior para distribuir altura del escenario sin espacios muertos
            const headerScale = isPost ? 0.76 : (isStory ? 1.0 : 0.90);
            const headerH = showLogo ? Math.round(78 * headerScale) : 0;
            const afterHeaderGap = showLogo ? (isPost ? 12 : 18) : 0;
            const ribbonH = theme.flashRibbon ? (isPost ? 38 : 42) : 0;

            const rawTitle = (product.name || 'Botines Alta Gama').toUpperCase();
            const titleFont = isStory ? (rawTitle.length <= 14 ? 80 : 66) : (isPost ? (rawTitle.length <= 16 ? 48 : 42) : (rawTitle.length <= 16 ? 60 : 50));
            const lineStep = Math.round(titleFont * 1.12);
            ctx.font = `italic 700 ${titleFont}px Oswald, Impact, sans-serif`;
            const titleLines = wrapLines(ctx, rawTitle, innerW, 2);

            const catH = isPost ? 26 : 32;
            const swScale = isPost ? 0.88 : (isStory ? 1.1 : 1.0);
            const hasSwatches = (Array.isArray(product.colors) && product.colors.length) || (Array.isArray(product.sizes) && product.sizes.length);
            const swBlockH = hasSwatches ? (Math.round(26 * swScale) + 4 + (isPost ? 10 : 16)) : 0;

            const specRaw = (showSpecs && Array.isArray(product.specs) && product.specs.length) ? product.specs.slice(0, 3) : [];
            const useInlineSpecs = !isStory && specRaw.length > 0;
            const specFont = isPost ? 18 : (isStory ? 24 : 21);
            const specStep = isPost ? 24 : (isStory ? 34 : 28);
            let inlineSpecLines = [];
            if (useInlineSpecs) {
                ctx.font = `600 ${specFont}px Inter, system-ui, sans-serif`;
                const joined = specRaw.map((s) => `• ${s}`).join('   ');
                inlineSpecLines = wrapLines(ctx, joined, innerW, isPost ? 1 : 2);
            }
            const specsCount = useInlineSpecs ? inlineSpecLines.length : specRaw.length;
            const specsBlockH = specsCount ? (specsCount * specStep + (isPost ? 8 : 10)) : 0;

            const priceScale = isPost ? 0.78 : (isStory ? 1.04 : 0.92);
            const priceBoxH = showPrice ? Math.round(PRICE_BOX_BASE_H * priceScale) : 0;
            const priceGap = showPrice ? (isPost ? 12 : 18) : 0;
            const btnH = isPost ? 54 : (isStory ? 74 : 64);
            const bottomPad = isPost ? 22 : 30;
            const stageToCatGap = isPost ? 16 : 24;
            const titleAfterGap = isPost ? 8 : 14;
            const preBtnGap = isPost ? 12 : 18;

            const nonStageHeight = (curY - cardY)
                + headerH + afterHeaderGap + ribbonH
                + stageToCatGap
                + catH + (titleLines.length * lineStep) + titleAfterGap + swBlockH + specsBlockH
                + priceGap + priceBoxH
                + preBtnGap + btnH + bottomPad;

            const minStageH = isPost ? 400 : (isStory ? 680 : 480);
            const maxStageH = isPost ? 510 : (isStory ? 900 : 650);
            const stageH = Math.max(minStageH, Math.min(maxStageH, cardH - nonStageHeight));

            if (showLogo) {
                drawBrandHeader(ctx, logoImg, cfg, theme, innerX, curY, innerW, headerScale, 'left');
                ctx.save();
                ctx.font = `700 ${isPost ? 18 : 21}px Inter, system-ui, sans-serif`;
                ctx.fillStyle = theme.mutedColor;
                ctx.textBaseline = 'middle';
                ctx.textAlign = 'right';
                ctx.fillText(`@${socialUser}`, innerX + innerW, curY + headerH / 2);
                ctx.restore();
                curY += headerH + afterHeaderGap;
            }

            if (ribbonH > 0) {
                drawPill(ctx, theme.flashRibbon, innerX, curY, { fontSize: isPost ? 14 : 16, height: isPost ? 30 : 34, padX: 16, bg: '#EF4444', border: '#F87171', color: '#FFFFFF', maxWidth: innerW });
                curY += ribbonH;
            }

            drawImageStage(ctx, prodImg, logoImg, product, cfg, theme, {
                x: innerX,
                y: curY,
                w: innerW,
                h: stageH,
            }, {
                fitMode,
                zoom,
                scale: isPost ? 0.90 : (isStory ? 1.05 : 0.98),
                watermarkLogo: showLogo && watermarkLogo,
                showLocationBadge: showLocationBadge && !isPost,
            });
            curY += stageH + stageToCatGap;

            const btnY = cardY + cardH - btnH - bottomPad;
            const priceY = showPrice ? (btnY - priceBoxH - preBtnGap) : btnY;
            const infoAvailEnd = showPrice ? (priceY - 10) : (btnY - 10);

            ctx.save();
            ctx.font = `800 ${isPost ? 18 : 21}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.accentColor;
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            ctx.fillText(catTxt, innerX, curY, innerW - 120);
            ctx.fillStyle = theme.accentBright;
            ctx.textAlign = 'right';
            ctx.fillText(`★ ${Number(product.rating || 5).toFixed(1)}`, innerX + innerW, curY);
            ctx.restore();
            curY += catH;

            ctx.save();
            ctx.font = `italic 700 ${titleFont}px Oswald, Impact, sans-serif`;
            ctx.fillStyle = theme.titleColor;
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            titleLines.forEach((ln) => {
                ctx.fillText(ln, innerX, curY);
                curY += lineStep;
            });
            ctx.restore();
            curY += titleAfterGap;

            const swH = drawColorSwatches(ctx, product, colorsMap, theme, innerX, curY, swScale, innerW, selectedColor);
            if (swH > 0) curY += swH + (isPost ? 10 : 16);

            if (specsCount && curY + specStep <= infoAvailEnd) {
                ctx.save();
                ctx.font = `${useInlineSpecs ? 600 : 500} ${specFont}px Inter, system-ui, sans-serif`;
                ctx.textBaseline = 'top';
                if (useInlineSpecs) {
                    ctx.fillStyle = theme.subTextColor;
                    for (const ln of inlineSpecLines) {
                        if (curY + specStep > infoAvailEnd) break;
                        ctx.fillText(ln, innerX, curY, innerW);
                        curY += specStep;
                    }
                } else {
                    for (const sp of specRaw) {
                        if (curY + specStep > infoAvailEnd) break;
                        ctx.fillStyle = theme.accentColor;
                        ctx.fillText('•', innerX, curY);
                        ctx.fillStyle = theme.subTextColor;
                        ctx.fillText(sp, innerX + 24, curY, innerW - 26);
                        curY += specStep;
                    }
                }
                ctx.restore();
            }

            if (showPrice) {
                drawPricingBox(ctx, product, cfg, theme, innerX, priceY, innerW, priceScale, true);
            }

            fillRoundRect(ctx, innerX, btnY, innerW, btnH, btnH / 2, theme.ctaBg, theme.ctaBorder, 2);
            ctx.save();
            ctx.font = `800 ${isPost ? 19 : (isStory ? 24 : 21)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = theme.ctaText;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(resolvedCta, innerX + innerW / 2, btnY + btnH / 2 + 1, innerW - 40);
            ctx.restore();

            if (isStory) {
                ctx.save();
                ctx.font = '600 20px Inter, system-ui, sans-serif';
                ctx.fillStyle = '#A1A1AA';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';
                ctx.fillText(`BOTINES ALTA GAMA  ·  BAHÍA BLANCA  ·  @${socialUser}`, W / 2, cardY + cardH + 26);
                ctx.restore();
            }
        }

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

    function buildPlatformCaption(platform, product, cfg, productUrl) {
        const brand = cfg?.nombreTienda || 'BOTINES ALTA GAMA';
        const tr = formatARS(getTransferPrice(product?.listPrice || 0, cfg));
        const lista = formatARS(product?.listPrice || 0);
        const pct = Math.round(Number(cfg?.transferPct ?? 15));
        const cuotasN = Math.max(1, Number(cfg?.cuotas ?? 6));
        const cuota = formatARS(getInstallmentPrice(product?.listPrice || 0, cfg));
        const talles = (product?.sizes && product.sizes.length) ? product.sizes.join(' · ') : 'Consultar disponibilidad';
        const marcaTag = product?.marca ? (' #' + String(product.marca).replace(/[^a-zA-Z0-9]/g, '')) : '';
        const name = product?.name || 'Botines Alta Gama';

        if (platform === 'whatsapp') {
            return `🔥 *${name}* en *${brand}*\n💸 Transferencia (-${pct}% OFF): *${tr}*\n💳 ${cuotasN} cuotas sin interés de *${cuota}* (Lista ${lista})\n👟 Talles disponibles: ${talles}\n📍 Bahía Blanca y envíos a todo el país 🇦🇷\n👉 Miralo acá: ${productUrl}`;
        }
        if (platform === 'facebook') {
            return `⚽ ${name} — Nuevo ingreso en ${brand}\n✅ Transferencia: ${tr} (-${pct}% OFF) | ${cuotasN} cuotas s/i de ${cuota}\n👟 Talles: ${talles}\n📍 Bahía Blanca (entregas locales) y envíos en 24hs a toda Argentina.\n📲 Consultas y compra directa acá: ${productUrl}`;
        }
        if (platform === 'tiktok') {
            return `🔥 ¿Viste los ${name}? ${tr} por transferencia (-${pct}% OFF) o ${cuotasN} cuotas s/i de ${cuota} ⚽ Talles: ${talles} 👇 Link en bio y acá: ${productUrl}\n\n#Botines #FutbolBahiaBlanca #BotinesAltaGama${marcaTag}`;
        }
        // instagram / default
        return `🔥 ${name} disponibles en ${brand}!\n💸 Transferencia: ${tr} (-${pct}% OFF)\n💳 ${cuotasN} cuotas s/i de ${cuota} (Lista: ${lista})\n👟 Talles: ${talles}\n📍 Bahía Blanca · Envíos a todo el país\n👉 Pedilo acá: ${productUrl}\n\n#BotinesAltaGama #BotinesBahiaBlanca #FutbolArgentina${marcaTag}`;
    }

    function buildDefaultCaption(product, cfg, productUrl) {
        return buildPlatformCaption('instagram', product, cfg, productUrl);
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
        renderPlaque,
        downloadPlaque,
        copyPlaqueImage,
        buildDefaultCaption,
        buildPlatformCaption,
        shareToNetwork,
    };
})(window);
