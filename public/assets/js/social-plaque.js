// public/assets/js/social-plaque.js
// Generador de placas para redes sociales estilo BOTINES ALTA GAMA (Obsidian & Amber Gold)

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
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(img, dx, dy, dw, dh);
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

    function drawBrandHeader(ctx, logoImg, cfg, x, y, maxW, scaleFactor = 1, align = 'left') {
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
        ctx.fillStyle = '#FFFFFF';
        ctx.fillText(mainWord, startX, y + Math.round(6 * scaleFactor));

        ctx.font = `800 ${subSize}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = '#F5A623';
        const spacedSub = subWords.split('').join(' ');
        ctx.fillText(spacedSub, startX + 2, y + Math.round(46 * scaleFactor));
        ctx.restore();
        return logoSize;
    }

    function drawImageStage(ctx, productImg, logoImg, product, cfg, box, options) {
        const { x, y, w, h } = box;
        const scale = options.scale || 1;
        const pct = Math.round(Number(cfg?.transferPct ?? 15));
        const badgeTxt = ((product.badges && product.badges[0]) || (product.type === 'ropa' ? 'ROPA PRO' : 'ALTA GAMA')).toUpperCase();

        // Fondo oscuro de escenario de producto
        const stageGrad = ctx.createRadialGradient(x + w / 2, y + h * 0.48, w * 0.05, x + w / 2, y + h * 0.5, w * 0.7);
        stageGrad.addColorStop(0, '#1C1C23');
        stageGrad.addColorStop(0.55, '#0B0B0E');
        stageGrad.addColorStop(1, '#050505');
        fillRoundRect(ctx, x, y, w, h, 34 * scale, stageGrad, 'rgba(255,255,255,0.08)', 2);

        // Resplandor sutil dorado atrás del botín/prenda
        const amb = ctx.createRadialGradient(x + w / 2, y + h * 0.52, 10, x + w / 2, y + h * 0.52, w * 0.45);
        amb.addColorStop(0, 'rgba(245, 166, 35, 0.16)');
        amb.addColorStop(1, 'rgba(245, 166, 35, 0)');
        ctx.fillStyle = amb;
        ctx.beginPath();
        ctx.arc(x + w / 2, y + h * 0.52, w * 0.45, 0, Math.PI * 2);
        ctx.fill();

        if (productImg) {
            const pad = options.fitMode === 'cover' ? 0 : Math.round(Math.min(w, h) * 0.065);
            drawFittedImage(ctx, productImg, x, y, w, h, {
                fit: options.fitMode === 'cover' ? 'cover' : 'contain',
                zoom: options.zoom || 1,
                pad,
                radius: 34 * scale,
            });
        } else if (logoImg) {
            const fbSize = Math.min(w, h) * 0.46;
            drawFittedImage(ctx, logoImg, x + (w - fbSize) / 2, y + (h - fbSize) / 2, fbSize, fbSize, { fit: 'contain' });
        }

        // Pastillas superiores estilo tarjeta tienda
        const pillFont = Math.round(18 * scale);
        const pillH = Math.round(38 * scale);
        let curY = y + Math.round(22 * scale);
        const curX = x + Math.round(22 * scale);

        drawPill(ctx, badgeTxt, curX, curY, {
            fontSize: pillFont,
            height: pillH,
            padX: Math.round(18 * scale),
            bg: 'rgba(5,5,5,0.88)',
            border: 'rgba(255,255,255,0.18)',
            color: '#FFFFFF',
        });

        curY += pillH + Math.round(10 * scale);
        drawPill(ctx, `-${pct}% TRANSF.`, curX, curY, {
            fontSize: pillFont,
            height: pillH,
            padX: Math.round(18 * scale),
            bg: '#10B981',
            border: '#10B981',
            color: '#050505',
        });

        if (product.isOffer) {
            drawPill(ctx, 'HOT', x + w - Math.round(110 * scale), y + Math.round(22 * scale), {
                fontSize: pillFont,
                height: pillH,
                padX: Math.round(18 * scale),
                bg: '#F5A623',
                border: '#FFB800',
                color: '#050505',
            });
        }

        // Marca de agua del logo encajada discretamente abajo a la derecha dentro del escenario si se activa
        if (options.watermarkLogo && logoImg) {
            const wmSize = Math.round(68 * scale);
            const wmX = x + w - wmSize - Math.round(18 * scale);
            const wmY = y + h - wmSize - Math.round(18 * scale);
            fillRoundRect(ctx, wmX - 8, wmY - 8, wmSize + 16, wmSize + 16, 18 * scale, 'rgba(5,5,5,0.72)', 'rgba(245,166,35,0.35)', 1.5);
            drawFittedImage(ctx, logoImg, wmX, wmY, wmSize, wmSize, { fit: 'contain', pad: 2 });
        }
    }

    function drawPricingBox(ctx, product, cfg, x, y, w, scale = 1, showPrice = true) {
        if (!showPrice) return 0;
        const pct = Math.round(Number(cfg?.transferPct ?? 15));
        const cuotas = Math.max(1, Number(cfg?.cuotas ?? 6));
        const listPrice = Number(product.listPrice || 0);
        const trPrice = getTransferPrice(listPrice, cfg);
        const cuotaVal = getInstallmentPrice(listPrice, cfg);
        const boxH = Math.round(168 * scale);

        const pGrad = ctx.createLinearGradient(x, y, x + w, y + boxH);
        pGrad.addColorStop(0, '#090C0B');
        pGrad.addColorStop(1, '#070709');
        fillRoundRect(ctx, x, y, w, boxH, 26 * scale, pGrad, 'rgba(16, 185, 129, 0.42)', 2);

        ctx.save();
        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';

        // Etiqueta transferencia
        ctx.font = `800 ${Math.round(16 * scale)}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = '#10B981';
        ctx.fillText(`TRANSFERENCIA (-${pct}% OFF)`, x + Math.round(26 * scale), y + Math.round(22 * scale));

        // Precio transferencia grande
        ctx.font = `700 ${Math.round(58 * scale)}px Syne, Oswald, sans-serif`;
        ctx.fillStyle = '#FFFFFF';
        const trText = formatARS(trPrice);
        ctx.fillText(trText, x + Math.round(26 * scale), y + Math.round(46 * scale));
        const trWidth = ctx.measureText(trText).width;

        // Tachado precio lista
        if (listPrice > 0) {
            ctx.font = `600 ${Math.round(24 * scale)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = '#71717A';
            const listTxt = formatARS(listPrice);
            const lx = Math.min(x + w - Math.round(26 * scale) - ctx.measureText(listTxt).width, x + Math.round(42 * scale) + trWidth);
            const ly = y + Math.round(70 * scale);
            ctx.fillText(listTxt, lx, ly);
            ctx.strokeStyle = '#71717A';
            ctx.lineWidth = Math.max(2, 2.5 * scale);
            ctx.beginPath();
            ctx.moveTo(lx - 4, ly + Math.round(14 * scale));
            ctx.lineTo(lx + ctx.measureText(listTxt).width + 4, ly + Math.round(14 * scale));
            ctx.stroke();
        }

        // Cuotas sin interés
        ctx.font = `700 ${Math.round(19 * scale)}px Inter, system-ui, sans-serif`;
        ctx.fillStyle = '#FFB800';
        ctx.fillText(`💳 ${cuotas} cuotas sin interés de ${formatARS(cuotaVal)} · Envío todo el país`, x + Math.round(26 * scale), y + Math.round(120 * scale), w - Math.round(52 * scale));
        ctx.restore();
        return boxH;
    }

    function drawColorSwatches(ctx, product, colorsMap, x, y, scale = 1, maxW = 700) {
        const colors = Array.isArray(product.colors) ? product.colors.slice(0, 6) : [];
        const sizes = Array.isArray(product.sizes) ? product.sizes.slice(0, 6) : [];
        if (!colors.length && !sizes.length) return 0;

        const r = Math.round(13 * scale);
        let cx = x + r;
        const cy = y + r;
        if (colors.length) {
            colors.forEach((cName, idx) => {
                ctx.save();
                ctx.beginPath();
                ctx.arc(cx, cy, r, 0, Math.PI * 2);
                ctx.fillStyle = (colorsMap && colorsMap[cName]) || '#26262C';
                ctx.fill();
                ctx.strokeStyle = idx === 0 ? '#F5A623' : 'rgba(255,255,255,0.35)';
                ctx.lineWidth = Math.max(2, 2.5 * scale);
                ctx.stroke();
                ctx.restore();
                cx += r * 2 + Math.round(10 * scale);
            });
        } else {
            cx = x;
        }

        if (sizes.length) {
            const textX = colors.length ? cx + Math.round(8 * scale) : x;
            const availW = Math.max(80, (x + maxW) - textX);
            ctx.save();
            ctx.font = `600 ${Math.round(18 * scale)}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = '#A1A1AA';
            ctx.textBaseline = 'middle';
            ctx.fillText(`Talles: ${sizes.join(' · ')}`, textX, cy + 1, availW);
            ctx.restore();
        }
        return r * 2;
    }

    function drawBackground(ctx, w, h) {
        const bg = ctx.createLinearGradient(0, 0, w, h);
        bg.addColorStop(0, '#050505');
        bg.addColorStop(0.55, '#0D0D11');
        bg.addColorStop(1, '#050505');
        ctx.fillStyle = bg;
        ctx.fillRect(0, 0, w, h);

        // Glow ámbar esquina superior y base
        const g1 = ctx.createRadialGradient(w * 0.85, h * 0.12, 10, w * 0.85, h * 0.12, Math.max(w, h) * 0.55);
        g1.addColorStop(0, 'rgba(245, 166, 35, 0.16)');
        g1.addColorStop(1, 'rgba(245, 166, 35, 0)');
        ctx.fillStyle = g1;
        ctx.fillRect(0, 0, w, h);

        const g2 = ctx.createRadialGradient(w * 0.15, h * 0.88, 10, w * 0.15, h * 0.88, Math.max(w, h) * 0.45);
        g2.addColorStop(0, 'rgba(16, 185, 129, 0.09)');
        g2.addColorStop(1, 'rgba(16, 185, 129, 0)');
        ctx.fillStyle = g2;
        ctx.fillRect(0, 0, w, h);
    }

    async function renderPlaque(canvas, params) {
        if (!canvas) return null;
        const {
            product = {},
            cfg = {},
            colorsMap = {},
            formatKey = 'story',
            imageUrl = '',
            fitMode = 'contain',
            zoom = 1,
            ctaText = '',
            showLogo = true,
            showPrice = true,
            showSpecs = true,
            watermarkLogo = true,
            logoUrl = 'public/assets/img/panther-logo.png?v=3',
        } = params || {};

        const preset = PRESETS[formatKey] || PRESETS.story;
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

        drawBackground(ctx, W, H);

        const socialUser = (cfg?.usuarioSocial || 'botines.altagama').replace(/^@/, '');
        const resolvedCta = (ctaText && ctaText.trim()) || 'PEDÍ EL TUYO AHORA';
        const catTxt = ((product.category || (product.type === 'ropa' ? 'ROPA DEPORTIVA' : 'BOTINES')) + (product.marca ? ' · ' + product.marca : '')).toUpperCase();

        if (preset.key === 'landscape') {
            // ================= 16:9 BANNER HORIZONTAL (1920x1080) =================
            const pad = 54;
            const cardX = pad;
            const cardY = pad;
            const cardW = W - pad * 2;
            const cardH = H - pad * 2;

            fillRoundRect(ctx, cardX, cardY, cardW, cardH, 44, '#18181D', '#26262C', 3);

            const stageW = 860;
            const stageH = cardH - 72;
            drawImageStage(ctx, prodImg, logoImg, product, cfg, {
                x: cardX + 36,
                y: cardY + 36,
                w: stageW,
                h: stageH,
            }, { fitMode, zoom, scale: 1.05, watermarkLogo: showLogo && watermarkLogo });

            const rightX = cardX + 36 + stageW + 52;
            const rightW = cardX + cardW - rightX - 44;
            let ry = cardY + 46;

            if (showLogo) {
                drawBrandHeader(ctx, logoImg, cfg, rightX, ry, rightW, 1.02, 'left');
                ry += 108;
            }

            ctx.font = '800 20px Inter, system-ui, sans-serif';
            ctx.fillStyle = '#F5A623';
            ctx.textBaseline = 'top';
            ctx.fillText(catTxt, rightX, ry);
            ctx.fillStyle = '#FFB800';
            const ratingStr = `★ ${Number(product.rating || 5).toFixed(1)}`;
            ctx.fillText(ratingStr, rightX + rightW - ctx.measureText(ratingStr).width, ry);
            ry += 38;

            ctx.font = 'italic 700 64px Oswald, Impact, sans-serif';
            ctx.fillStyle = '#FFFFFF';
            const lines = wrapLines(ctx, (product.name || 'Botines Alta Gama').toUpperCase(), rightW, 2);
            lines.forEach((ln) => {
                ctx.fillText(ln, rightX, ry);
                ry += 72;
            });

            ry += 12;
            const swH = drawColorSwatches(ctx, product, colorsMap, rightX, ry, 1.05, rightW);
            if (swH > 0) ry += swH + 22;

            if (showSpecs && Array.isArray(product.specs) && product.specs.length) {
                ctx.font = '500 22px Inter, system-ui, sans-serif';
                product.specs.slice(0, 3).forEach((sp) => {
                    ctx.fillStyle = '#F5A623';
                    ctx.fillText('•', rightX, ry);
                    ctx.fillStyle = '#D4D4D8';
                    ctx.fillText(sp, rightX + 22, ry, rightW - 24);
                    ry += 34;
                });
                ry += 10;
            }

            const footerY = cardY + cardH - 102;
            const priceY = Math.max(ry + 8, footerY - 190);
            drawPricingBox(ctx, product, cfg, rightX, priceY, rightW, 0.96, showPrice);

            fillRoundRect(ctx, rightX, footerY, rightW, 66, 33, '#F5A623', '#FFB800', 2);
            ctx.font = '800 22px Inter, system-ui, sans-serif';
            ctx.fillStyle = '#050505';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(`${resolvedCta}  ·  @${socialUser}`, rightX + rightW / 2, footerY + 34);
            ctx.textAlign = 'left';
        } else {
            // ================= 9:16 (STORY/REEL), 4:5 (PORTRAIT), 1:1 (POST) =================
            const isStory = preset.key === 'story';
            const isPost = preset.key === 'post';
            const outerPadX = 56;
            const safeTop = isStory ? 120 : 42;
            const safeBottom = isStory ? 115 : 42;

            const cardX = outerPadX;
            const cardY = safeTop;
            const cardW = W - outerPadX * 2;
            const cardH = H - safeTop - safeBottom;

            fillRoundRect(ctx, cardX, cardY, cardW, cardH, 46, '#18181D', '#26262C', 3);

            const innerX = cardX + 42;
            const innerW = cardW - 84;
            let curY = cardY + (isPost ? 30 : 38);

            // Cabecera Logo de la Página + @usuario
            if (showLogo) {
                const headerH = drawBrandHeader(ctx, logoImg, cfg, innerX, curY, innerW, isPost ? 0.86 : 1.0, 'left');
                ctx.save();
                ctx.font = `700 ${isPost ? 18 : 20}px Inter, system-ui, sans-serif`;
                ctx.fillStyle = '#A1A1AA';
                ctx.textBaseline = 'middle';
                ctx.textAlign = 'right';
                ctx.fillText(`@${socialUser}`, innerX + innerW, curY + headerH / 2);
                ctx.restore();
                curY += headerH + (isPost ? 22 : 28);
            }

            // Altura dinámica para el escenario de foto según proporción y visibilidad del precio
            const priceScale = isPost ? 0.78 : (isStory ? 1.05 : 0.92);
            const priceExtraSpace = showPrice ? 0 : Math.round(148 * priceScale);
            const stageH = (isStory ? 750 : (isPost ? 420 : 530)) + priceExtraSpace;
            drawImageStage(ctx, prodImg, logoImg, product, cfg, {
                x: innerX,
                y: curY,
                w: innerW,
                h: stageH,
            }, {
                fitMode,
                zoom,
                scale: isPost ? 0.9 : 1.02,
                watermarkLogo: showLogo && watermarkLogo,
            });
            curY += stageH + (isPost ? 22 : 30);

            // Categoría & rating
            ctx.save();
            ctx.font = `800 ${isPost ? 17 : 20}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = '#F5A623';
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            ctx.fillText(catTxt, innerX, curY, innerW - 120);
            ctx.fillStyle = '#FFB800';
            ctx.textAlign = 'right';
            ctx.fillText(`★ ${Number(product.rating || 5).toFixed(1)}`, innerX + innerW, curY);
            ctx.restore();
            curY += isPost ? 28 : 34;

            // Título principal estilo Oswald italic
            const titleFont = isStory ? 62 : (isPost ? 42 : 52);
            const lineStep = isStory ? 70 : (isPost ? 48 : 58);
            ctx.save();
            ctx.font = `italic 700 ${titleFont}px Oswald, Impact, sans-serif`;
            ctx.fillStyle = '#FFFFFF';
            ctx.textBaseline = 'top';
            ctx.textAlign = 'left';
            const titleLines = wrapLines(ctx, (product.name || 'Botines Alta Gama').toUpperCase(), innerW, 2);
            titleLines.forEach((ln) => {
                ctx.fillText(ln, innerX, curY);
                curY += lineStep;
            });
            ctx.restore();
            curY += isPost ? 8 : 14;

            // Colores & Talles
            const swH = drawColorSwatches(ctx, product, colorsMap, innerX, curY, isPost ? 0.85 : 1.0, innerW);
            if (swH > 0) curY += swH + (isPost ? 14 : 22);

            // Especificaciones en Story y Portrait
            if (!isPost && showSpecs && Array.isArray(product.specs) && product.specs.length) {
                const specsMax = isStory ? 3 : 2;
                ctx.save();
                ctx.font = `500 ${isStory ? 22 : 20}px Inter, system-ui, sans-serif`;
                ctx.textBaseline = 'top';
                product.specs.slice(0, specsMax).forEach((sp) => {
                    ctx.fillStyle = '#F5A623';
                    ctx.fillText('•', innerX, curY);
                    ctx.fillStyle = '#D4D4D8';
                    ctx.fillText(sp, innerX + 24, curY, innerW - 26);
                    curY += isStory ? 34 : 30;
                });
                ctx.restore();
            }

            // Footer CTA fijo abajo + Pricing box justo arriba
            const btnH = isPost ? 56 : 70;
            const btnY = cardY + cardH - btnH - (isPost ? 24 : 34);
            const priceBoxH = Math.round(168 * priceScale);
            const priceY = btnY - priceBoxH - (isPost ? 16 : 24);

            drawPricingBox(ctx, product, cfg, innerX, priceY, innerW, priceScale, showPrice);

            fillRoundRect(ctx, innerX, btnY, innerW, btnH, btnH / 2, '#F5A623', '#FFB800', 2);
            ctx.save();
            ctx.font = `800 ${isPost ? 18 : 22}px Inter, system-ui, sans-serif`;
            ctx.fillStyle = '#050505';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(resolvedCta, innerX + innerW / 2, btnY + btnH / 2 + 1, innerW - 40);
            ctx.restore();

            if (isStory) {
                ctx.save();
                ctx.font = '600 20px Inter, system-ui, sans-serif';
                ctx.fillStyle = '#71717A';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';
                ctx.fillText(`BOTINES ALTA GAMA  ·  @${socialUser}`, W / 2, cardY + cardH + 28);
                ctx.restore();
            }
        }

        return canvas;
    }

    function canvasToBlob(canvas) {
        return new Promise((resolve, reject) => {
            canvas.toBlob((blob) => {
                if (blob) resolve(blob);
                else reject(new Error('No se pudo exportar la placa PNG'));
            }, 'image/png', 1.0);
        });
    }

    function makeFileName(product, formatKey) {
        const slug = String(product?.name || 'botines-alta-gama')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .slice(0, 40) || 'producto';
        const preset = PRESETS[formatKey] || PRESETS.story;
        return `placa-${slug}-${preset.width}x${preset.height}.png`;
    }

    async function downloadPlaque(canvas, product, formatKey) {
        const blob = await canvasToBlob(canvas);
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = makeFileName(product, formatKey);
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
            const blob = await canvasToBlob(canvas);
            await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })]);
            return true;
        } catch (e) {
            return false;
        }
    }

    function buildDefaultCaption(product, cfg, productUrl) {
        const brand = cfg?.nombreTienda || 'BOTINES ALTA GAMA';
        const tr = formatARS(getTransferPrice(product?.listPrice || 0, cfg));
        const lista = formatARS(product?.listPrice || 0);
        const cuotasN = Math.max(1, Number(cfg?.cuotas ?? 6));
        const cuota = formatARS(getInstallmentPrice(product?.listPrice || 0, cfg));
        const talles = (product?.sizes && product.sizes.length) ? `\n👟 Talles: ${product.sizes.join(' · ')}` : '';
        return `🔥 ${product?.name || 'Nueva llegada'} en ${brand}!\n💸 Transferencia: ${tr} (-${Math.round(Number(cfg?.transferPct ?? 15))}% OFF)\n💳 ${cuotasN} cuotas s/i de ${cuota} (Lista: ${lista})${talles}\n👉 Pedilo acá: ${productUrl}\n\n#BotinesAltaGama #Futbol #Botines`;
    }

    async function shareToNetwork({ network, canvas, product, cfg, caption, productUrl, formatKey, onStatus }) {
        const notify = (msg) => { if (typeof onStatus === 'function') onStatus(msg); };
        const fileName = makeFileName(product, formatKey);

        let pngFile = null;
        try {
            const blob = await canvasToBlob(canvas);
            pngFile = new File([blob], fileName, { type: 'image/png' });
        } catch (e) {
            notify('No se pudo generar la imagen PNG.');
            return;
        }

        const copyCaptionSilent = async () => {
            try { await navigator.clipboard.writeText(caption); return true; } catch (e) { return false; }
        };

        // 1. Intentar Web Share nativo con imagen para "native" o en móviles para IG / WA / FB
        const canShareFiles = Boolean(navigator.share && navigator.canShare && navigator.canShare({ files: [pngFile] }));

        if (network === 'native') {
            if (canShareFiles) {
                try {
                    await navigator.share({ title: product?.name || 'BOTINES ALTA GAMA', text: caption, files: [pngFile] });
                    notify('Placa compartida desde el dispositivo.');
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
            await downloadPlaque(canvas, product, formatKey);
            await copyCaptionSilent();
            notify('Placa PNG descargada y texto copiado para compartir.');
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
            await downloadPlaque(canvas, product, formatKey);
            await copyCaptionSilent();
            window.open(network === 'tiktok' ? 'https://www.tiktok.com/upload' : 'https://www.instagram.com/', '_blank');
            notify(network === 'tiktok'
                ? 'Placa 9:16 descargada y texto copiado. Subila directo en TikTok.'
                : 'Placa PNG descargada y descripción copiada. Subila en tu Historia, Reel o Post de Instagram.');
            return;
        }

        if (network === 'whatsapp') {
            const copiedImg = await copyPlaqueImage(canvas);
            window.open(`https://wa.me/?text=${encodeURIComponent(caption)}`, '_blank');
            notify(copiedImg
                ? 'WhatsApp abierto e imagen copiada al portapapeles (pegá con Ctrl+V).'
                : 'WhatsApp abierto con el mensaje y enlace del producto.');
            return;
        }

        if (network === 'facebook') {
            await copyCaptionSilent();
            const copiedImg = await copyPlaqueImage(canvas);
            if (!copiedImg) {
                await downloadPlaque(canvas, product, formatKey);
            }
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(productUrl)}&quote=${encodeURIComponent(caption)}`, '_blank');
            notify(copiedImg
                ? 'Facebook abierto e imagen copiada al portapapeles.'
                : 'Facebook abierto y placa PNG descargada para adjuntar.');
            return;
        }

        if (network === 'x') {
            const copiedImg = await copyPlaqueImage(canvas);
            const shortTxt = caption.split('\n').slice(0, 4).join('\n');
            window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(shortTxt)}`, '_blank');
            notify(copiedImg
                ? 'X abierto e imagen copiada al portapapeles (pegá con Ctrl+V).'
                : 'X abierto con la publicación.');
            return;
        }

        if (network === 'telegram') {
            window.open(`https://t.me/share/url?url=${encodeURIComponent(productUrl)}&text=${encodeURIComponent(caption)}`, '_blank');
            notify('Telegram abierto para compartir.');
        }
    }

    global.PantherPlaqueEngine = {
        PRESETS,
        renderPlaque,
        downloadPlaque,
        copyPlaqueImage,
        buildDefaultCaption,
        shareToNetwork,
    };
})(window);
