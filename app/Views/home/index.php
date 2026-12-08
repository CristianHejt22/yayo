<?php
$nombreTienda = $config['nombre_tienda'] ?? 'BOTINES ALTA GAMA';
$subtitulo    = $config['subtitulo_tienda'] ?? 'Botines & Ropa Deportiva Oficial';
$waPhone      = preg_replace('/[^0-9]/', '', (string)($config['whatsapp_numero'] ?? '54923992528515')) ?: '54923992528515';
$emailContacto= $config['email_contacto'] ?? 'ventas@botinesaltagama.com';
$usuarioSocial= ltrim((string)($config['usuario_social'] ?? 'botines_altagama.ok'), '@') ?: 'botines_altagama.ok';
$igUrl        = 'https://www.instagram.com/' . $usuarioSocial . '/';
$waUrl        = 'https://wa.me/' . $waPhone;
$transferPct  = (float)($config['descuento_transferencia_pct'] ?? 15);
$cuotasN      = max(1, (int)($config['cuotas_sin_interes'] ?? 6));
$freeShip     = (float)($config['envio_gratis_desde'] ?? 150000);
$shipBase     = (float)($config['envio_costo_base'] ?? 8500);
$shipPref     = (float)($config['envio_costo_preferencial'] ?? 6500);
$prefijosPref = $config['envio_prefijos_preferenciales'] ?? '1,8';
$alias        = $config['transferencia_alias'] ?? 'BOTINES.ALTAGAMA.MP';
$cvu          = $config['transferencia_cvu'] ?? '0000003100084920174621';
$titular      = $config['transferencia_titular'] ?? 'Botines Alta Gama';
$footerText   = $config['footer_texto'] ?? '© 2026 BOTINES ALTA GAMA · Argentina';

$botinesCats = array_values(array_filter($categorias, static fn($c) => $c['tipo'] === 'botines'));
$ropaCats    = array_values(array_filter($categorias, static fn($c) => $c['tipo'] === 'ropa'));
?>
<?php
$seoTitle    = $seoMeta['title'] ?? ($nombreTienda . ' | ' . $subtitulo);
$seoDesc     = $seoMeta['description'] ?? ($subtitulo . ' en Bahía Blanca y todo el país.');
$seoKeywords = $seoMeta['keywords'] ?? 'botines bahia blanca, botines nike bahia blanca, botines adidas bahia blanca';
$seoCanon    = $seoMeta['canonical'] ?? baseUrl('');
$ogType      = $seoMeta['ogType'] ?? 'website';
$ogTitle     = $seoMeta['ogTitle'] ?? $seoTitle;
$ogDesc      = $seoMeta['ogDesc'] ?? $seoDesc;
$ogImage     = $seoMeta['ogImage'] ?? baseUrl('public/assets/img/panther-logo.png?v=3');
$ogWidth     = $seoMeta['ogImageWidth'] ?? '';
$ogHeight    = $seoMeta['ogImageHeight'] ?? '';
$jsonLd      = $seoMeta['jsonLd'] ?? null;
?>
<!DOCTYPE html>
<html lang="es" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($seoTitle) ?></title>
    <meta name="description" content="<?= e($seoDesc) ?>">
    <meta name="keywords" content="<?= e($seoKeywords) ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="geo.region" content="AR-B">
    <meta name="geo.placename" content="Bahía Blanca, Buenos Aires, Argentina">
    <meta name="geo.position" content="-38.7183;-62.2663">
    <meta name="ICBM" content="-38.7183, -62.2663">
    <link rel="canonical" href="<?= e($seoCanon) ?>">
    <link rel="icon" type="image/png" href="public/assets/img/panther-logo.png?v=3">

    <!-- Open Graph / WhatsApp / Facebook / Telegram -->
    <meta property="og:locale" content="es_AR">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e($nombreTienda) ?>">
    <meta property="og:title" content="<?= e($ogTitle) ?>">
    <meta property="og:description" content="<?= e($ogDesc) ?>">
    <meta property="og:url" content="<?= e($seoCanon) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <?php if ($ogWidth !== '' && $ogHeight !== ''): ?>
        <meta property="og:image:width" content="<?= e($ogWidth) ?>">
        <meta property="og:image:height" content="<?= e($ogHeight) ?>">
    <?php endif; ?>
    <meta property="og:image:alt" content="<?= e($ogTitle) ?>">
    <?php if (!empty($seoMeta['isProduct']) && !empty($seoMeta['priceAmount'])): ?>
        <meta property="product:price:amount" content="<?= e($seoMeta['priceAmount']) ?>">
        <meta property="product:price:currency" content="ARS">
    <?php endif; ?>

    <!-- Twitter / X Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($ogTitle) ?>">
    <meta name="twitter:description" content="<?= e($ogDesc) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <?php if (!empty($jsonLd)): ?>
        <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php endif; ?>

    <!-- Google Fonts: Syne, Oswald & Inter -->
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Oswald:ital,wght@0,600;0,700;1,700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Syne', 'sans-serif'],
                        brand: ['Oswald', 'sans-serif'],
                    },
                    colors: {
                        pureBlack: '#050505',
                        pantherDark: '#111114',
                        pantherCard: '#18181D',
                        pantherSurface: '#222229',
                        pantherBorder: '#26262C',
                        amberGold: '#F5A623',
                        amberBright: '#FFB800',
                        amberDeep: '#D97706',
                        mpBlue: '#009EE3',
                        emeraldDeal: '#10B981',
                        waGreen: '#25D366',
                    },
                    animation: {
                        'marquee': 'marquee 28s linear infinite',
                        'kenburns': 'kenburns 9s ease-in-out infinite alternate',
                        'pulse-gold': 'pulseGold 2.4s ease-in-out infinite',
                        'heart-pop': 'heartPop 0.8s ease-out forwards',
                        'float-slow': 'floatSlow 4.5s ease-in-out infinite',
                        'wa-pulse': 'waPulse 2.2s infinite',
                    },
                    keyframes: {
                        marquee: { '0%': { transform: 'translateX(0%)' }, '100%': { transform: 'translateX(-50%)' } },
                        kenburns: { '0%': { transform: 'scale(1) translate(0, 0)' }, '100%': { transform: 'scale(1.12) translate(-1.5%, -1.5%)' } },
                        pulseGold: { '0%, 100%': { opacity: '0.45', transform: 'scale(0.95)' }, '50%': { opacity: '0.85', transform: 'scale(1.06)' } },
                        heartPop: { '0%': { opacity: '0', transform: 'scale(0.3)' }, '30%': { opacity: '1', transform: 'scale(1.25)' }, '70%': { opacity: '1', transform: 'scale(1)' }, '100%': { opacity: '0', transform: 'scale(1.4) translateY(-20px)' } },
                        floatSlow: { '0%, 100%': { transform: 'translateY(0px) rotate(-1.5deg)' }, '50%': { transform: 'translateY(-10px) rotate(1deg)' } },
                        waPulse: { '0%': { boxShadow: '0 0 0 0 rgba(37, 211, 102, 0.65)' }, '70%': { boxShadow: '0 0 0 16px rgba(37, 211, 102, 0)' }, '100%': { boxShadow: '0 0 0 0 rgba(37, 211, 102, 0)' } }
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #050505; color: #FFFFFF; overflow-x: hidden; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #050505; }
        ::-webkit-scrollbar-thumb { background: #26262C; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #F5A623; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .glass-nav { background: rgba(5, 5, 5, 0.9); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
        .glass-card { background: rgba(24, 24, 29, 0.88); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); }

        #splash-screen { transition: opacity 0.6s ease, visibility 0.6s ease; }
        #splash-screen.splash-hidden { opacity: 0; visibility: hidden; pointer-events: none; }

        .nav-dropdown-panel { opacity: 0; visibility: hidden; transform: translateY(8px); transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease; }
        .nav-group:hover .nav-dropdown-panel, .nav-group:focus-within .nav-dropdown-panel { opacity: 1; visibility: visible; transform: translateY(0); }

        .product-card { transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.3s ease, box-shadow 0.3s ease; }
        .product-card:hover { transform: translateY(-4px); border-color: rgba(245, 166, 35, 0.55); box-shadow: 0 18px 36px -16px rgba(0, 0, 0, 0.95), 0 0 20px -8px rgba(245, 166, 35, 0.22); }
        .product-card:hover .product-img { transform: scale(1.06); }
        .product-img { transition: transform 0.55s cubic-bezier(0.16, 1, 0.3, 1); }

        .reel-card:hover .reel-bg-img { animation: kenburns 7s ease-in-out infinite alternate; }
        .reel-modal-playing { animation: kenburns 8s ease-in-out infinite alternate; }
        @keyframes eqBar { 0%, 100% { height: 25%; } 50% { height: 100%; } }
        .eq-bar-1 { animation: eqBar 0.55s ease-in-out infinite; }
        .eq-bar-2 { animation: eqBar 0.42s ease-in-out 0.15s infinite; }
        .eq-bar-3 { animation: eqBar 0.65s ease-in-out 0.3s infinite; }

        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

        input[type="range"] { -webkit-appearance: none; appearance: none; background: #26262C; height: 4px; border-radius: 9999px; outline: none; }
        input[type="range"]::-webkit-slider-thumb { -webkit-appearance: none; appearance: none; width: 16px; height: 16px; border-radius: 50%; background: #FFB800; cursor: pointer; border: 2px solid #050505; box-shadow: 0 0 10px rgba(255, 184, 0, 0.65); }

        .zoom-container { position: relative; overflow: hidden; cursor: crosshair; touch-action: manipulation; }
        .zoom-image { transition: transform 0.14s ease-out; will-change: transform, transform-origin; }
        .marquee-wrapper:hover .animate-marquee { animation-play-state: paused; }

        .hero-fade { animation: heroFadeIn 0.45s cubic-bezier(0.16, 1, 0.3, 1); }
        @keyframes heroFadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        @media print {
            body * { visibility: hidden; }
            #ticket-printable, #ticket-printable * { visibility: visible; }
            #ticket-printable { position: fixed; inset: 0; background: #050505; color: #fff; padding: 24px; }
        }
    </style>
</head>
<body class="font-sans antialiased selection:bg-amberGold selection:text-pureBlack">

    <!-- ==================== 1. SPLASH SCREEN DE BIENVENIDA ==================== -->
    <?php if (!empty($config['splash_activo'])): ?>
    <div id="splash-screen" class="fixed inset-0 z-[120] bg-black flex flex-col items-center justify-center px-6 text-center">
        <div class="relative flex flex-col items-center max-w-md w-full">
            <div class="absolute -top-10 w-64 h-64 rounded-full bg-amberGold/25 blur-3xl animate-pulse-gold pointer-events-none"></div>
            <div id="splash-logo-slot" class="relative z-10 mb-5"></div>
            <p class="relative z-10 text-[11px] font-bold uppercase tracking-[0.28em] text-amberBright mb-2">
                <?= e($config['splash_titulo'] ?? 'BIENVENIDO A BOTINES ALTA GAMA') ?>
            </p>
            <p class="relative z-10 text-xs sm:text-sm text-zinc-300 leading-relaxed mb-6 max-w-sm">
                <?= e($config['splash_subtitulo'] ?? '') ?>
            </p>
            <div class="relative z-10 w-full max-w-xs h-1.5 bg-pantherSurface rounded-full overflow-hidden mb-3 border border-pantherBorder">
                <div id="splash-progress-bar" class="h-full bg-gradient-to-r from-amberDeep via-amberGold to-amberBright transition-all duration-100" style="width: 0%"></div>
            </div>
            <p id="splash-percent" class="relative z-10 text-[10px] font-semibold tracking-[0.22em] text-zinc-500 uppercase mb-6">CARGANDO TIENDA... 0%</p>
            <button onclick="dismissSplash()" class="relative z-10 px-7 py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.2em] transition shadow-[0_0_28px_rgba(245,166,35,0.4)]">
                INGRESAR A LA TIENDA
            </button>
        </div>
    </div>
    <?php endif; ?>

    <!-- ==================== 2. BARRA SUPERIOR DE ANUNCIOS ==================== -->
    <div class="fixed top-0 left-0 right-0 z-50 bg-pantherDark border-b border-pantherBorder py-2 overflow-hidden marquee-wrapper">
        <?php if (!empty($topAnuncios)): ?>
        <div class="flex w-max animate-marquee">
            <?php for ($rep = 0; $rep < 2; $rep++): ?>
            <div class="flex items-center gap-10 px-5 text-[10px] sm:text-[11px] font-semibold tracking-[0.16em] uppercase text-zinc-200">
                <?php foreach ($topAnuncios as $ann): ?>
                    <span><?= e($ann['icono_emoji']) ?> <?= e($ann['texto']) ?></span>
                    <span class="text-amberGold">•</span>
                <?php endforeach; ?>
            </div>
            <?php endfor; ?>
        </div>
        <?php else: ?>
        <div class="text-center text-[10px] sm:text-[11px] font-semibold tracking-[0.18em] uppercase text-zinc-300 px-4">
            <?= e($nombreTienda) ?> · <?= (int)$cuotasN ?> Cuotas Sin Interés · <?= number_format($transferPct, 0) ?>% OFF Transferencia
        </div>
        <?php endif; ?>
    </div>

    <!-- ==================== 3. HEADER FIJO CON MENÚS, SUBMENÚS E ICONOS ==================== -->
    <header class="fixed top-[33px] left-0 right-0 z-40 glass-nav border-b border-pantherBorder">
        <div class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2 sm:gap-3">

                <!-- Izquierda: Hamburguesa (Móvil) + Logo -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <button onclick="openMobileMenu()" class="lg:hidden p-2 rounded-xl bg-pantherCard border border-pantherBorder text-zinc-200 hover:border-amberGold transition" aria-label="Abrir Menú">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                    </button>
                    <a href="#top" id="header-logo-slot" class="flex items-center gap-2 group shrink-0"></a>
                </div>

                <!-- Centro: MENÚ PRINCIPAL DESKTOP -->
                <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-zinc-300">
                    <!-- 1. Botines -->
                    <div class="relative nav-group">
                        <button onclick="navigateToCatalog({type: 'botines'})" class="px-2.5 py-2 rounded-lg hover:text-amberBright hover:bg-pantherCard/60 transition flex items-center gap-1">
                            Botines
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="nav-dropdown-panel absolute left-0 top-full pt-2 w-64 z-50">
                            <div class="bg-pantherDark border border-pantherBorder rounded-2xl p-2 shadow-2xl">
                                <p class="px-3 py-1.5 text-[9px] font-bold tracking-[0.22em] text-amberGold uppercase">Botines por Superficie</p>
                                <button onclick="navigateToCatalog({type: 'botines'})" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-amberBright font-semibold transition">Ver todos los Botines</button>
                                <?php foreach ($botinesCats as $bc): ?>
                                    <button onclick="navigateToCatalog({type: 'botines', category: <?= e(json_encode($bc['nombre'])) ?>})" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-zinc-200 hover:text-amberBright transition"><?= e($bc['nombre']) ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Ropa Deportiva -->
                    <div class="relative nav-group">
                        <button onclick="navigateToCatalog({type: 'ropa'})" class="px-2.5 py-2 rounded-lg hover:text-amberBright hover:bg-pantherCard/60 transition flex items-center gap-1">
                            Ropa Deportiva
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="nav-dropdown-panel absolute left-0 top-full pt-2 w-64 z-50">
                            <div class="bg-pantherDark border border-pantherBorder rounded-2xl p-2 shadow-2xl">
                                <p class="px-3 py-1.5 text-[9px] font-bold tracking-[0.22em] text-amberGold uppercase">Indumentaria Pro</p>
                                <button onclick="navigateToCatalog({type: 'ropa'})" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-amberBright font-semibold transition">Toda la Ropa Deportiva</button>
                                <?php foreach ($ropaCats as $rc): ?>
                                    <button onclick="navigateToCatalog({type: 'ropa', category: <?= e(json_encode($rc['nombre'])) ?>})" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-zinc-200 hover:text-amberBright transition"><?= e($rc['nombre']) ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Reels 9:16 -->
                    <button onclick="navigateToReels('Todos')" class="px-2.5 py-2 rounded-lg hover:text-amberBright hover:bg-pantherCard/60 transition flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amberBright animate-pulse"></span>
                        Reels 9:16
                    </button>

                    <!-- 4. Ayuda al Cliente -->
                    <div class="relative nav-group">
                        <button onclick="openFAQModal()" class="px-2.5 py-2 rounded-lg hover:text-amberBright hover:bg-pantherCard/60 transition flex items-center gap-1">
                            Ayuda al Cliente
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div class="nav-dropdown-panel absolute left-0 top-full pt-2 w-64 z-50">
                            <div class="bg-pantherDark border border-pantherBorder rounded-2xl p-2 shadow-2xl">
                                <p class="px-3 py-1.5 text-[9px] font-bold tracking-[0.22em] text-amberGold uppercase">Herramientas & Soporte</p>
                                <button onclick="openDualSizeGuide('botines')" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-zinc-200 hover:text-amberBright transition">📏 Guía de Talles (Calzado / Ropa)</button>
                                <button onclick="openTrackingModal()" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-zinc-200 hover:text-amberBright transition">📦 Seguir mi Pedido</button>
                                <button onclick="openCompareModal()" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-zinc-200 hover:text-amberBright transition">⚖️ Comparador de Productos</button>
                                <button onclick="openFAQModal()" class="w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-zinc-200 hover:text-amberBright transition">❓ Preguntas Frecuentes & Cambios</button>
                                <a href="#info-clientes" class="block w-full text-left px-3 py-2 rounded-xl hover:bg-pantherCard text-xs text-zinc-200 hover:text-amberBright transition">📘 Envíos, Pagos y Garantía</a>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Ofertas HOT -->
                    <button onclick="navigateToCatalog({offersOnly: true})" class="px-2.5 py-2 rounded-lg hover:text-amberBright hover:bg-pantherCard/60 transition flex items-center gap-1.5">
                        Ofertas
                        <span class="px-1.5 py-0.5 rounded bg-amberGold text-pureBlack text-[9px] font-extrabold tracking-wider">HOT</span>
                    </button>
                </nav>

                <!-- Acciones Derecha -->
                <div class="flex items-center gap-1 sm:gap-1.5">
                    <button onclick="focusCatalogSearch()" class="p-2 rounded-full text-zinc-300 hover:text-amberBright hover:bg-pantherCard transition" title="Buscar" aria-label="Buscar">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </button>

                    <button onclick="openTrackingModal()" class="hidden sm:flex p-2 rounded-full text-zinc-300 hover:text-amberBright hover:bg-pantherCard transition" title="Seguir mi Pedido" aria-label="Seguir Pedido">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                    </button>

                    <button onclick="openCompareModal()" class="relative p-2 rounded-full text-zinc-300 hover:text-amberBright hover:bg-pantherCard transition" title="Comparador" aria-label="Comparador">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M7 12h10M10 18h4"/></svg>
                        <span id="compare-badge" class="hidden absolute -top-0.5 -right-0.5 min-w-[16px] h-[16px] px-1 rounded-full bg-amberBright text-pureBlack text-[9px] font-bold flex items-center justify-center">0</span>
                    </button>

                    <button onclick="toggleWishlistOnly()" class="relative p-2 rounded-full text-zinc-300 hover:text-amberBright hover:bg-pantherCard transition" title="Favoritos" aria-label="Favoritos">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        <span id="wishlist-badge" class="hidden absolute -top-0.5 -right-0.5 min-w-[16px] h-[16px] px-1 rounded-full bg-amberGold text-pureBlack text-[9px] font-bold flex items-center justify-center">0</span>
                    </button>

                    <button onclick="openCart()" class="relative flex items-center gap-1.5 px-2.5 sm:px-3.5 py-2 rounded-full bg-pantherCard hover:bg-pantherSurface border border-pantherBorder hover:border-amberGold/70 text-white transition" aria-label="Carrito">
                        <svg class="w-4 h-4 text-amberBright" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        <span class="hidden md:inline text-xs font-semibold tracking-wider uppercase">Carrito</span>
                        <span id="cart-badge" class="min-w-[18px] h-[18px] px-1 rounded-full bg-amberGold text-pureBlack text-[10px] font-bold flex items-center justify-center">0</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- ==================== MENÚ MÓVIL DRAWER LATERAL CON ACORDEONES ==================== -->
    <div id="mobile-menu-backdrop" onclick="closeMobileMenu()" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 lg:hidden"></div>
    <aside id="mobile-menu-drawer" class="fixed inset-y-0 left-0 z-50 w-[300px] max-w-[86vw] bg-pureBlack border-r border-pantherBorder flex flex-col transform -translate-x-full transition-transform duration-300 lg:hidden">
        <div class="p-4 border-b border-pantherBorder flex items-center justify-between">
            <div id="mobile-drawer-logo" class="flex items-center gap-2"></div>
            <button onclick="closeMobileMenu()" class="p-2 rounded-full text-zinc-400 hover:text-white">✕</button>
        </div>

        <div class="p-4 border-b border-pantherBorder">
            <input type="text" id="mobile-menu-search" placeholder="Buscar botines, camisetas, buzos..." oninput="syncMobileSearch(this.value)" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-amberGold">
        </div>

        <div class="flex-1 overflow-y-auto p-3 space-y-1.5 text-xs">
            <div class="rounded-xl bg-pantherDark/80 border border-pantherBorder/60 overflow-hidden">
                <button onclick="toggleAccordion('acc-botines')" class="w-full flex items-center justify-between px-3.5 py-2.5 font-semibold uppercase tracking-wider text-white">
                    <span>Botines</span>
                    <svg id="icon-acc-botines" class="w-4 h-4 text-amberGold transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div id="acc-botines" class="hidden px-2 pb-2 space-y-1">
                    <button onclick="closeMobileMenu(); navigateToCatalog({type: 'botines'})" class="w-full text-left px-3 py-2 rounded-lg text-amberBright font-semibold hover:bg-pantherCard">Todos los Botines</button>
                    <?php foreach ($botinesCats as $bc): ?>
                        <button onclick="closeMobileMenu(); navigateToCatalog({type: 'botines', category: <?= e(json_encode($bc['nombre'])) ?>})" class="w-full text-left px-3 py-2 rounded-lg text-zinc-300 hover:bg-pantherCard"><?= e($bc['nombre']) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="rounded-xl bg-pantherDark/80 border border-pantherBorder/60 overflow-hidden">
                <button onclick="toggleAccordion('acc-ropa')" class="w-full flex items-center justify-between px-3.5 py-2.5 font-semibold uppercase tracking-wider text-white">
                    <span>Ropa Deportiva</span>
                    <svg id="icon-acc-ropa" class="w-4 h-4 text-amberGold transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div id="acc-ropa" class="hidden px-2 pb-2 space-y-1">
                    <button onclick="closeMobileMenu(); navigateToCatalog({type: 'ropa'})" class="w-full text-left px-3 py-2 rounded-lg text-amberBright font-semibold hover:bg-pantherCard">Toda la Ropa Deportiva</button>
                    <?php foreach ($ropaCats as $rc): ?>
                        <button onclick="closeMobileMenu(); navigateToCatalog({type: 'ropa', category: <?= e(json_encode($rc['nombre'])) ?>})" class="w-full text-left px-3 py-2 rounded-lg text-zinc-300 hover:bg-pantherCard"><?= e($rc['nombre']) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <button onclick="closeMobileMenu(); navigateToReels('Todos')" class="w-full text-left px-3.5 py-2.5 rounded-xl bg-pantherDark/80 border border-pantherBorder/60 text-white font-semibold uppercase tracking-wider flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-amberBright animate-pulse"></span> Reels 9:16
            </button>

            <div class="rounded-xl bg-pantherDark/80 border border-pantherBorder/60 overflow-hidden">
                <button onclick="toggleAccordion('acc-ayuda')" class="w-full flex items-center justify-between px-3.5 py-2.5 font-semibold uppercase tracking-wider text-white">
                    <span>Ayuda al Cliente</span>
                    <svg id="icon-acc-ayuda" class="w-4 h-4 text-amberGold transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
                <div id="acc-ayuda" class="hidden px-2 pb-2 space-y-1">
                    <button onclick="closeMobileMenu(); openDualSizeGuide('botines')" class="w-full text-left px-3 py-2 rounded-lg text-zinc-300 hover:bg-pantherCard">📏 Guía de Talles Dual</button>
                    <button onclick="closeMobileMenu(); openTrackingModal()" class="w-full text-left px-3 py-2 rounded-lg text-zinc-300 hover:bg-pantherCard">📦 Seguir mi Pedido</button>
                    <button onclick="closeMobileMenu(); openCompareModal()" class="w-full text-left px-3 py-2 rounded-lg text-zinc-300 hover:bg-pantherCard">⚖️ Comparador</button>
                    <button onclick="closeMobileMenu(); openFAQModal()" class="w-full text-left px-3 py-2 rounded-lg text-zinc-300 hover:bg-pantherCard">❓ FAQ & Cambios</button>
                    <a href="#info-clientes" onclick="closeMobileMenu()" class="block w-full text-left px-3 py-2 rounded-lg text-zinc-300 hover:bg-pantherCard">📘 Envíos, Pagos y Garantía</a>
                </div>
            </div>

            <button onclick="closeMobileMenu(); navigateToCatalog({offersOnly: true})" class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-amberGold/15 border border-amberGold/40 text-amberBright font-bold uppercase tracking-wider">
                <span>Ofertas HOT</span>
                <span class="px-1.5 py-0.5 rounded bg-amberGold text-pureBlack text-[9px]">HOT</span>
            </button>

            <a href="?c=Admin&a=index" class="block w-full text-center px-3.5 py-2.5 rounded-xl bg-pantherCard border border-pantherBorder text-zinc-400 font-semibold uppercase tracking-wider mt-4">Panel Admin</a>
        </div>
    </aside>

    <!-- ==================== 4. SLIDER PRINCIPAL DE ALTO IMPACTO ==================== -->
    <section id="top" class="relative pt-28 sm:pt-32 pb-0 overflow-hidden bg-pureBlack">
        <div id="hero-slider-wrapper" onmouseenter="pauseHeroSlider()" onmouseleave="resumeHeroSlider()" class="relative max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-3 sm:pt-5 pb-7">
            <div class="relative rounded-3xl overflow-hidden border border-pantherBorder bg-pantherDark shadow-[0_25px_70px_-20px_rgba(0,0,0,0.95)]">
                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_rgba(245,166,35,0.22),_transparent_58%)] pointer-events-none"></div>
                <div class="absolute top-0 left-0 right-0 h-1 bg-pantherSurface z-30">
                    <div id="hero-progress-bar" class="h-full bg-gradient-to-r from-amberDeep via-amberGold to-amberBright transition-all duration-100" style="width: 0%"></div>
                </div>

                <div id="hero-slide-content" class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-center p-4 sm:p-6 lg:p-8"></div>

                <button id="hero-prev-btn" onclick="prevHeroSlide()" aria-label="Anterior" class="hidden absolute left-3 lg:left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-pureBlack/75 backdrop-blur-md border border-pantherBorder hover:border-amberGold hover:bg-amberGold hover:text-pureBlack text-white items-center justify-center transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button id="hero-next-btn" onclick="nextHeroSlide()" aria-label="Siguiente" class="hidden absolute right-3 lg:right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-pureBlack/75 backdrop-blur-md border border-pantherBorder hover:border-amberGold hover:bg-amberGold hover:text-pureBlack text-white items-center justify-center transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                </button>

                <div id="hero-tabs-bar" class="relative z-20 border-t border-pantherBorder bg-pureBlack/75 backdrop-blur-md px-3 sm:px-5 py-2.5">
                    <div id="hero-category-tabs" class="flex items-stretch gap-1.5 sm:gap-2 overflow-x-auto no-scrollbar"></div>
                </div>
            </div>
        </div>

        <!-- Cinta Marquesina Animada -->
        <?php if (!empty($heroMarquee)): ?>
        <div class="border-y border-pantherBorder bg-pantherCard/90 py-2.5 overflow-hidden marquee-wrapper">
            <div class="flex w-max animate-marquee">
                <?php for ($rep = 0; $rep < 2; $rep++): ?>
                <div class="flex items-center gap-10 px-6 text-[11px] font-bold tracking-[0.22em] uppercase text-zinc-200">
                    <?php foreach ($heroMarquee as $hm): ?>
                        <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-<?= e($hm['color_punto']) ?>"></span><?= e($hm['texto']) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endfor; ?>
            </div>
        </div>
        <?php endif; ?>
    </section>

    <!-- ==================== 4B. SLIDERS ORDENADOS POR CATEGORÍA & VITRINA ROTATIVA ==================== -->
    <section id="category-sliders-section" class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-8 pb-4 border-b border-pantherBorder/60">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-4">
            <div>
                <div class="inline-flex flex-wrap items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold tracking-[0.2em] uppercase">SLIDERS DE 6 PRODUCTOS</span>
                    <span id="showcase-rotate-pill" class="px-2 py-0.5 rounded-full bg-emeraldDeal/15 border border-emeraldDeal/40 text-emeraldDeal text-[10px] font-bold uppercase tracking-wider">🔄 Rotación Automática</span>
                </div>
                <h2 class="font-brand font-bold italic text-2xl sm:text-4xl text-white tracking-wide uppercase">EXPLORÁ POR CATEGORÍA</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="button" onclick="rotateShowcaseOrder()" class="px-3.5 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-[11px] font-bold uppercase tracking-wider text-amberBright transition">
                    ↻ Rotar Productos
                </button>
                <button type="button" id="showcase-autoplay-btn" onclick="toggleShowcaseAutoplay()" class="px-3.5 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-[11px] font-bold uppercase tracking-wider text-zinc-200 transition">
                    ⏸ Pausar Rotación
                </button>
            </div>
        </div>

        <div id="showcase-cat-pills" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-3 mb-5"></div>
        <div id="category-sliders-list" class="space-y-8"></div>
    </section>

    <!-- ==================== 5. SECCIÓN REELS EN ACCIÓN 9:16 ==================== -->
    <section id="reels-section" class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-7 pb-7">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-5">
            <div>
                <div class="inline-flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 rounded bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold tracking-[0.2em] uppercase">9:16 FULLSCREEN</span>
                    <span class="text-[11px] text-zinc-400 uppercase tracking-widest">Tocá para abrir en pantalla completa</span>
                </div>
                <h2 class="font-brand font-bold italic text-2xl sm:text-4xl text-white tracking-wide uppercase">REELS EN ACCIÓN 9:16</h2>
            </div>

            <div class="flex items-center justify-between gap-3">
                <div id="reel-filter-tabs" class="flex gap-1.5 overflow-x-auto no-scrollbar pb-1"></div>
                <div class="hidden sm:flex items-center gap-1.5 shrink-0">
                    <button onclick="scrollReels(-320)" class="p-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-zinc-300 hover:text-white transition" aria-label="Anterior">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                    <button onclick="scrollReels(320)" class="p-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-zinc-300 hover:text-white transition" aria-label="Siguiente">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div id="reels-carousel" class="flex gap-3.5 sm:gap-5 overflow-x-auto snap-x snap-mandatory no-scrollbar pb-3 -mx-3 px-3 sm:mx-0 sm:px-0"></div>
    </section>

    <!-- ==================== 6. CATÁLOGO AMPLIADO (BOTINES + ROPA DEPORTIVA) ==================== -->
    <main id="catalogo" class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 py-8 sm:py-10">

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-3 sm:gap-4 mb-4">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.26em] uppercase text-amberGold mb-1">Catálogo Oficial Minorista</p>
                <h2 class="font-brand font-bold italic text-2xl sm:text-4xl text-white tracking-wide uppercase">BOTINES & ROPA DEPORTIVA</h2>
            </div>
            <div class="flex gap-2 overflow-x-auto no-scrollbar pb-1 max-w-full" id="quick-type-tabs"></div>
        </div>

        <!-- Filtros visibles rápidos por Categoría / Superficie (Desktop + Móvil) -->
        <div class="flex items-center gap-2 overflow-x-auto sm:flex-wrap no-scrollbar pb-2 mb-3 max-w-full" id="quick-category-pills"></div>

        <!-- Buscador visible directo en móvil / tablet -->
        <div class="lg:hidden mb-3">
            <div class="relative">
                <svg class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                <input type="text" id="catalog-inline-search" oninput="syncCatalogSearch(this.value)" placeholder="Buscar botín, marca, categoría..." class="w-full bg-pantherCard border border-pantherBorder rounded-xl pl-10 pr-9 py-2.5 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-amberGold">
                <button type="button" id="catalog-inline-search-clear" onclick="syncCatalogSearch('')" aria-label="Limpiar búsqueda" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-pureBlack border border-pantherBorder text-zinc-300 text-[11px] items-center justify-center">✕</button>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2.5 pb-4 mb-4 border-b border-pantherBorder">
            <div class="flex items-center flex-wrap gap-2">
                <button type="button" onclick="openMobileFilters()" class="lg:hidden flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-semibold uppercase tracking-wider text-white transition">
                    <svg class="w-4 h-4 text-amberBright" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/></svg>
                    <span>Filtros</span>
                    <span id="mobile-filter-badge" class="hidden px-1.5 py-0.5 rounded-full bg-amberGold text-pureBlack text-[10px] font-extrabold leading-none">0</span>
                </button>
                <span class="text-xs sm:text-sm text-zinc-400"><strong id="results-count" class="text-white">0</strong> productos</span>
                <button id="wishlist-filter-indicator" onclick="toggleWishlistOnly()" class="hidden items-center gap-1 px-2.5 py-1 rounded-full bg-amberGold/15 border border-amberGold/40 text-amberBright text-[11px] font-medium">
                    Solo Favoritos ×
                </button>
                <button type="button" id="toolbar-clear-filters-btn" onclick="clearAllFilters()" class="hidden items-center gap-1 px-2.5 py-1 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-[11px] font-semibold text-zinc-300 hover:text-amberBright transition">
                    ↺ Limpiar
                </button>
            </div>

            <div class="flex items-center gap-2">
                <div class="hidden lg:flex items-center bg-pantherCard p-1 rounded-xl border border-pantherBorder">
                    <button id="grid-4-btn" onclick="setDesktopGrid(4)" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider transition">4 Col</button>
                    <button id="grid-2-btn" onclick="setDesktopGrid(2)" class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-wider transition">Amplia</button>
                </div>

                <select id="sort-select" class="bg-pantherCard border border-pantherBorder text-white text-xs font-medium rounded-xl px-3 py-2 focus:outline-none focus:border-amberGold cursor-pointer">
                    <option value="featured">Destacados</option>
                    <option value="price-asc">Menor precio</option>
                    <option value="price-desc">Mayor precio</option>
                    <option value="rating">Mejor valorados</option>
                </select>
            </div>
        </div>

        <div id="active-filters-bar" class="hidden flex-wrap items-center gap-2 mb-5"></div>

        <div class="flex flex-col lg:flex-row gap-6">
            <div id="filter-backdrop" onclick="closeMobileFilters()" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-40 lg:hidden"></div>
            <aside id="filter-sidebar" class="fixed lg:static inset-y-0 left-0 z-50 lg:z-auto w-[285px] lg:w-[240px] shrink-0 bg-pureBlack lg:bg-transparent border-r lg:border-r-0 border-pantherBorder p-5 lg:p-0 overflow-y-auto transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
                <div class="flex items-center justify-between lg:hidden pb-4 mb-5 border-b border-pantherBorder">
                    <span class="font-brand font-bold italic text-lg text-white">FILTROS</span>
                    <button onclick="closeMobileFilters()" class="p-1.5 text-zinc-400 hover:text-white">✕</button>
                </div>

                <div class="space-y-5 lg:sticky lg:top-24 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto lg:pr-1">
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-400 mb-2">Buscar</label>
                        <input type="text" id="filter-search" placeholder="Modelo, marca, categoría..." class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3.5 py-2 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-amberGold">
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-400 mb-2">Categoría / Superficie</label>
                        <select id="filter-category" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold"></select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-400">Precio Máx.</label>
                            <span id="price-range-value" class="text-xs font-bold text-amberBright">$300.000</span>
                        </div>
                        <input type="range" id="filter-price" min="10000" max="300000" step="5000" value="300000" class="w-full">
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-400 mb-2">Talles Calzado (AR)</label>
                        <div id="filter-shoe-sizes" class="grid grid-cols-4 gap-1.5"></div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-400 mb-2">Talles Ropa</label>
                        <div id="filter-cloth-sizes" class="grid grid-cols-3 gap-1.5"></div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-400 mb-2">Color</label>
                        <div id="filter-colors" class="grid grid-cols-2 gap-1.5"></div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-[0.2em] text-zinc-400 mb-2">Tecnología</label>
                        <div id="filter-tags" class="space-y-1.5"></div>
                    </div>

                    <div class="sticky bottom-0 bg-pureBlack/95 lg:bg-transparent pt-3 pb-1 lg:p-0 border-t lg:border-t-0 border-pantherBorder grid grid-cols-2 lg:grid-cols-1 gap-2">
                        <button type="button" id="mobile-apply-filters-btn" onclick="closeMobileFilters()" class="lg:hidden py-2.5 rounded-xl bg-amberGold text-pureBlack font-bold text-[11px] uppercase tracking-wider">Ver <span id="mobile-drawer-results-count">0</span></button>
                        <button type="button" onclick="clearAllFilters()" class="w-full py-2.5 rounded-xl border border-pantherBorder hover:border-amberGold/60 text-[11px] font-semibold uppercase tracking-[0.16em] text-zinc-300 hover:text-white hover:bg-pantherCard transition">
                            Limpiar Filtros
                        </button>
                    </div>
                </div>
            </aside>

            <section class="flex-1 min-w-0">
                <div id="products-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5"></div>
                <div id="empty-state" class="hidden py-16 text-center bg-pantherCard/60 rounded-2xl border border-pantherBorder px-4">
                    <h3 class="font-brand font-bold italic text-xl text-white mb-2 uppercase" id="empty-state-title">SIN RESULTADOS</h3>
                    <p class="text-xs text-zinc-400 mb-5" id="empty-state-sub">No encontramos productos disponibles con esos filtros.</p>
                    <button onclick="clearAllFilters()" class="px-5 py-2.5 rounded-full bg-amberGold text-pureBlack font-bold text-xs uppercase tracking-widest">Ver Todo</button>
                </div>
            </section>
        </div>
    </main>

    <!-- ==================== SECCIÓN DINÁMICA: VISTOS RECIENTEMENTE ==================== -->
    <section id="recently-viewed-section" class="hidden max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 py-6 border-t border-pantherBorder/60">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-brand font-bold italic text-xl sm:text-2xl text-white uppercase">VISTOS RECIENTEMENTE</h3>
            <button onclick="clearRecentlyViewed()" class="text-[11px] text-zinc-400 hover:text-amberBright underline">Limpiar historial</button>
        </div>
        <div id="recently-viewed-grid" class="flex gap-3 overflow-x-auto no-scrollbar pb-2"></div>
    </section>

    <!-- ==================== 7. REEL 9:16 PANTALLA COMPLETA ==================== -->
    <div id="reel-modal" class="hidden fixed inset-0 z-[100] w-screen h-[100dvh] bg-black flex items-center justify-center overflow-hidden">
        <div class="absolute top-3 right-3 sm:top-5 sm:right-5 z-40 flex items-center gap-2">
            <button onclick="toggleNativeFullscreen()" id="reel-fs-btn" class="p-2.5 rounded-full bg-black/65 backdrop-blur-md border border-white/20 text-white hover:border-amberGold transition" title="Pantalla Completa Nativa" aria-label="Pantalla Completa">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
            </button>
            <button onclick="closeReelModal()" class="p-2.5 rounded-full bg-black/65 backdrop-blur-md border border-white/20 text-white hover:border-amberGold transition" aria-label="Cerrar Reel">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <button onclick="prevReel()" class="hidden sm:flex absolute left-5 lg:left-10 z-30 p-3 rounded-full bg-pantherCard/85 border border-pantherBorder text-white hover:border-amberGold transition" aria-label="Reel anterior">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
        </button>

        <div id="reel-stage" class="relative w-full h-[100dvh] sm:w-auto sm:h-[96dvh] sm:aspect-[9/16] sm:rounded-3xl overflow-hidden bg-pureBlack sm:border sm:border-pantherBorder shadow-[0_0_80px_rgba(0,0,0,0.95)] flex flex-col justify-between select-none">
            <img id="reel-modal-img" src="" alt="" class="absolute inset-0 w-full h-full object-cover reel-modal-playing">
            <video id="reel-modal-video" class="hidden absolute inset-0 w-full h-full object-cover" playsinline loop muted></video>
            <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-transparent to-black/94 pointer-events-none"></div>

            <div id="reel-tap-zone" class="absolute inset-x-0 top-20 bottom-44 z-10 cursor-pointer flex items-center justify-center">
                <div id="reel-heart-pop" class="hidden pointer-events-none">
                    <svg class="w-24 h-24 text-amberBright fill-amberBright drop-shadow-[0_0_25px_rgba(255,184,0,0.8)] animate-heart-pop" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                </div>
            </div>

            <div class="relative z-20 p-3.5 pt-4 pr-24 sm:pr-4">
                <div id="reel-progress-bars" class="flex gap-1 mb-3"></div>
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-7 h-7 rounded-full bg-amberGold text-pureBlack font-brand font-bold italic text-[11px] flex items-center justify-center shrink-0">BG</span>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-white leading-none truncate">@<?= e($usuarioSocial) ?></p>
                            <p id="reel-modal-duration" class="text-[10px] text-zinc-300 mt-0.5 truncate"></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 shrink-0">
                        <button onclick="cycleReelSpeed()" id="reel-speed-btn" class="px-2 py-1 rounded-full bg-black/60 border border-white/20 text-[10px] font-bold text-amberBright">1x</button>
                        <button onclick="toggleReelMute()" class="px-2.5 py-1.5 rounded-full bg-black/60 border border-white/20 text-white flex items-center gap-1">
                            <span id="reel-eq-bars" class="flex items-end gap-[2px] h-3">
                                <span class="w-[2px] bg-amberBright rounded-full eq-bar-1"></span>
                                <span class="w-[2px] bg-amberBright rounded-full eq-bar-2"></span>
                                <span class="w-[2px] bg-amberBright rounded-full eq-bar-3"></span>
                            </span>
                            <svg id="reel-muted-icon" class="hidden w-3.5 h-3.5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/></svg>
                        </button>
                        <button onclick="toggleReelPlay()" class="p-1.5 rounded-full bg-black/60 border border-white/20 text-white">
                            <svg id="reel-pause-icon" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                            <svg id="reel-play-icon" class="w-3.5 h-3.5 hidden" fill="currentColor" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="absolute right-3 bottom-48 z-20 flex flex-col items-center gap-3.5">
                <button onclick="toggleReelLike()" class="flex flex-col items-center gap-0.5">
                    <span class="w-10 h-10 rounded-full bg-black/60 backdrop-blur-md border border-white/15 flex items-center justify-center text-white">
                        <svg id="reel-like-svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </span>
                    <span id="reel-modal-likes" class="text-[10px] font-semibold text-white">0</span>
                </button>
                <button onclick="toggleReelComments()" class="flex flex-col items-center gap-0.5">
                    <span class="w-10 h-10 rounded-full bg-black/60 backdrop-blur-md border border-white/15 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    </span>
                    <span id="reel-comments-count" class="text-[10px] font-semibold text-white">0</span>
                </button>
                <button onclick="saveReelProductToWishlist()" class="flex flex-col items-center gap-0.5">
                    <span class="w-10 h-10 rounded-full bg-black/60 backdrop-blur-md border border-white/15 flex items-center justify-center text-white">
                        <svg id="reel-save-svg" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                    </span>
                    <span class="text-[10px] font-semibold text-white">Guardar</span>
                </button>
                <button onclick="shareCurrentReelProduct()" class="flex flex-col items-center gap-0.5">
                    <span class="w-10 h-10 rounded-full bg-black/60 backdrop-blur-md border border-white/15 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                    </span>
                    <span class="text-[10px] font-semibold text-white">Compartir</span>
                </button>
            </div>

            <div class="relative z-20 p-3.5 pb-5 sm:pb-4">
                <div class="glass-card border border-white/15 rounded-2xl p-3">
                    <div class="flex items-start justify-between gap-2 mb-2">
                        <div class="min-w-0">
                            <span id="reel-modal-badge" class="text-[9px] font-bold uppercase tracking-widest text-amberBright"></span>
                            <h3 id="reel-modal-title" class="font-brand font-bold italic text-base text-white truncate uppercase"></h3>
                        </div>
                        <div class="text-right shrink-0">
                            <p id="reel-modal-price" class="font-display font-bold text-base text-emeraldDeal"></p>
                            <p class="text-[9px] text-zinc-400 uppercase">Transf. -<?= number_format($transferPct, 0) ?>%</p>
                        </div>
                    </div>
                    <div id="reel-modal-sizes" class="flex items-center gap-1.5 mb-2.5 overflow-x-auto no-scrollbar"></div>
                    <div class="grid grid-cols-2 gap-2">
                        <button onclick="addFromReelToCart()" class="py-2.5 px-3 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-[10px] uppercase tracking-wider transition">Agregar al Carrito</button>
                        <button onclick="openProductFromReel()" class="py-2.5 px-3 rounded-xl bg-pureBlack/85 hover:bg-pantherSurface border border-pantherBorder text-white font-semibold text-[10px] uppercase tracking-wider transition">Ver Producto</button>
                    </div>
                </div>
            </div>

            <div id="reel-comments-drawer" class="absolute inset-x-0 bottom-0 z-30 h-[62%] bg-pantherDark/98 backdrop-blur-xl border-t border-pantherBorder rounded-t-3xl flex flex-col transform translate-y-full transition-transform duration-300">
                <div class="px-4 py-3 border-b border-pantherBorder flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-white">Comentarios</span>
                    <button onclick="toggleReelComments(false)" class="p-1 text-zinc-400 hover:text-white">✕</button>
                </div>
                <div id="reel-comments-list" class="flex-1 overflow-y-auto p-4 space-y-3 text-xs"></div>
                <form onsubmit="submitReelComment(event)" class="p-3 border-t border-pantherBorder flex gap-2 bg-pureBlack">
                    <input type="text" id="reel-comment-input" placeholder="Escribí tu comentario..." class="flex-1 bg-pantherCard border border-pantherBorder rounded-full px-3.5 py-2 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-amberGold">
                    <button type="submit" class="px-4 py-2 rounded-full bg-amberGold text-pureBlack font-bold text-xs uppercase">Enviar</button>
                </form>
            </div>
        </div>

        <button onclick="nextReel()" class="hidden sm:flex absolute right-5 lg:right-10 z-30 p-3 rounded-full bg-pantherCard/85 border border-pantherBorder text-white hover:border-amberGold transition" aria-label="Reel siguiente">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
    </div>

    <!-- ==================== 8. MODAL DETALLE DE PRODUCTO ==================== -->
    <div id="product-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-5">
        <div class="absolute inset-0 bg-black/88 backdrop-blur-md" onclick="closeProductModal()"></div>

        <div class="relative z-10 w-full max-w-5xl max-h-[94vh] bg-pantherCard border border-pantherBorder rounded-3xl overflow-hidden shadow-2xl flex flex-col lg:flex-row">
            <button onclick="closeProductModal()" class="absolute top-3.5 right-3.5 z-30 p-2 rounded-full bg-pureBlack/85 border border-pantherBorder text-zinc-300 hover:text-white hover:border-amberGold transition">✕</button>

            <div class="w-full lg:w-[46%] bg-pureBlack p-4 sm:p-6 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-pantherBorder">
                <div id="modal-zoom-container" class="zoom-container relative aspect-square max-w-[320px] sm:max-w-[390px] lg:max-w-none mx-auto w-full rounded-2xl bg-pureBlack overflow-hidden border border-pantherBorder">
                    <img id="modal-main-img" src="" alt="" class="zoom-image w-full h-full object-cover object-center">
                    <div id="modal-svg-fallback" class="hidden absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-pantherCard to-pureBlack"></div>
                    <div id="zoom-hint" class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-pureBlack/85 border border-pantherBorder text-[10px] text-zinc-300 pointer-events-none">Zoom 2.2x · Mové el cursor o tocá</div>
                </div>
                <div id="modal-thumbnails" class="flex items-center gap-2.5 mt-3 overflow-x-auto no-scrollbar"></div>
            </div>

            <div class="w-full lg:w-[54%] p-5 sm:p-6 overflow-y-auto max-h-[58vh] lg:max-h-[94vh] flex flex-col gap-4">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <div class="flex flex-wrap items-center gap-1.5" id="modal-badges"></div>
                        <div class="flex items-center gap-1.5">
                            <button onclick="openShareModal(state.activeProduct.id)" class="px-2.5 py-1 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-semibold text-zinc-300">Compartir</button>
                            <button onclick="toggleCompare(state.activeProduct.id)" class="px-2.5 py-1 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-semibold text-zinc-300">Comparar</button>
                        </div>
                    </div>
                    <h2 id="modal-title" class="font-brand font-bold italic text-2xl sm:text-3xl text-white uppercase leading-tight"></h2>
                    <p id="modal-rating-line" class="text-xs text-amberBright mt-1"></p>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div class="p-3 rounded-2xl bg-emeraldDeal/10 border border-emeraldDeal/35">
                        <p class="text-[10px] uppercase tracking-wider text-emeraldDeal font-bold">Transferencia (-<?= number_format($transferPct, 0) ?>%)</p>
                        <p id="modal-transfer-price" class="font-display font-bold text-xl sm:text-2xl text-white mt-0.5"></p>
                    </div>
                    <div class="p-3 rounded-2xl bg-mpBlue/10 border border-mpBlue/35">
                        <p class="text-[10px] uppercase tracking-wider text-mpBlue font-bold">Mercado Pago</p>
                        <p id="modal-list-price" class="font-display font-bold text-base sm:text-lg text-white mt-0.5"></p>
                        <p id="modal-installments" class="text-[10px] text-zinc-300"></p>
                    </div>
                </div>

                <p id="modal-desc" class="text-xs sm:text-sm text-zinc-300 leading-relaxed"></p>

                <div>
                    <div class="flex justify-between mb-1.5 text-xs">
                        <span class="uppercase tracking-wider text-zinc-400 font-semibold">Color</span>
                        <span id="modal-selected-color-name" class="text-white font-medium"></span>
                    </div>
                    <div id="modal-color-options" class="flex flex-wrap gap-2"></div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5 text-xs">
                        <span id="modal-size-label" class="uppercase tracking-wider text-zinc-400 font-semibold">Talle</span>
                        <div class="flex items-center gap-3">
                            <span id="modal-variant-stock" class="text-[11px] font-semibold text-emeraldDeal"></span>
                            <button type="button" onclick="openDualSizeGuide(state.activeProduct.type)" class="text-amberBright hover:underline text-[11px]">Ver Guía de Talles</button>
                        </div>
                    </div>
                    <div id="modal-size-options" class="flex flex-wrap gap-2"></div>
                    <p id="modal-size-equivalence" class="hidden text-[11px] text-amberBright/90 mt-1.5"></p>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center gap-2.5">
                        <div class="flex items-center bg-pureBlack border border-pantherBorder rounded-full px-1.5 py-1">
                            <button onclick="changeModalQty(-1)" class="w-8 h-8 rounded-full text-zinc-400 hover:text-white">-</button>
                            <span id="modal-qty" class="w-8 text-center text-sm font-semibold text-white">1</span>
                            <button onclick="changeModalQty(1)" class="w-8 h-8 rounded-full text-zinc-400 hover:text-white">+</button>
                        </div>
                        <button id="modal-add-btn" onclick="addFromModalToCart()" class="flex-1 py-3 px-5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.16em] transition disabled:opacity-40">Agregar al Carrito</button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <button onclick="consultProductWhatsApp()" class="w-full py-2.5 px-3 rounded-full bg-waGreen/15 hover:bg-waGreen/25 border border-waGreen/50 text-waGreen font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-1.5">
                            <span>💬 Consultar WhatsApp</span>
                        </button>
                        <button onclick="openShareModal(state.activeProduct.id)" class="w-full py-2.5 px-3 rounded-full bg-pureBlack hover:bg-pantherSurface border border-amberGold/50 text-amberBright font-bold text-xs uppercase tracking-wider transition flex items-center justify-center gap-1.5">
                            <span>🎨 Placa & Compartir</span>
                        </button>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-amberGold">Calculadora de Envío (Código Postal)</p>
                    <div class="flex gap-2">
                        <input type="text" id="modal-cp-input" maxlength="8" placeholder="Ej: 8000 o 1425" class="flex-1 bg-pantherCard border border-pantherBorder rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <button onclick="calculateShipping('modal')" class="px-3.5 py-1.5 rounded-xl bg-pantherSurface hover:bg-amberGold hover:text-pureBlack text-white text-xs font-bold uppercase transition">Calcular</button>
                    </div>
                    <p id="modal-cp-result" class="text-[11px] text-zinc-400">Envío GRATIS en compras desde <?= formatARS($freeShip) ?>.</p>
                </div>

                <div class="border-t border-pantherBorder pt-3">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-amberGold mb-2">Especificaciones</p>
                    <div id="modal-specs" class="text-xs text-zinc-300 space-y-1"></div>
                </div>

                <div class="border-t border-pantherBorder pt-4 space-y-3">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-amberGold">Reseñas Verificadas</p>
                    <div id="modal-reviews-list" class="space-y-2 max-h-40 overflow-y-auto"></div>
                    <form onsubmit="submitProductReview(event)" class="p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2">
                        <p class="text-[11px] font-semibold text-white">Dejá tu opinión</p>
                        <div class="flex gap-2">
                            <input type="text" id="rev-name" required placeholder="Tu nombre" class="flex-1 bg-pantherCard border border-pantherBorder rounded-lg px-2.5 py-1.5 text-xs text-white">
                            <select id="rev-stars" class="bg-pantherCard border border-pantherBorder rounded-lg px-2 py-1.5 text-xs text-amberBright">
                                <option value="5">★★★★★ (5)</option>
                                <option value="4">★★★★☆ (4)</option>
                                <option value="3">★★★☆☆ (3)</option>
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <input type="text" id="rev-text" required placeholder="¿Qué te pareció el producto?" class="flex-1 bg-pantherCard border border-pantherBorder rounded-lg px-2.5 py-1.5 text-xs text-white">
                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-amberGold text-pureBlack font-bold text-xs">Publicar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== 9. MODALES PARA CLIENTES ==================== -->

    <!-- Compartir & Placas para Redes Sociales -->
    <div id="share-modal" class="hidden fixed inset-0 z-[110] flex items-center justify-center p-2 sm:p-5">
        <div class="absolute inset-0 bg-black/88 backdrop-blur-md" onclick="closeShareModal()"></div>
        <div class="relative z-10 w-full max-w-4xl max-h-[94vh] overflow-y-auto bg-pantherCard border border-pantherBorder rounded-2xl sm:rounded-3xl p-3.5 sm:p-6 shadow-2xl space-y-3.5 sm:space-y-4">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-2.5 sm:pb-3">
                <div class="min-w-0 pr-2">
                    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Placas para Redes Sociales</p>
                    <h3 id="share-product-name" class="font-brand font-bold italic text-lg sm:text-xl text-white uppercase truncate">COMPARTIR PRODUCTO</h3>
                </div>
                <button onclick="closeShareModal()" aria-label="Cerrar" class="w-10 h-10 sm:w-8 sm:h-8 shrink-0 rounded-full bg-pureBlack border border-pantherBorder text-zinc-400 hover:text-white flex items-center justify-center">✕</button>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5 items-start">
                <!-- Vista Previa Placa -->
                <div class="lg:col-span-6 space-y-2.5 sm:space-y-3">
                    <div class="flex gap-1.5 overflow-x-auto sm:flex-wrap pb-0.5" id="store-plaque-formats">
                        <button type="button" data-fmt="story" onclick="selectStorePlaqueFormat('story')" class="store-fmt-btn shrink-0 px-3 py-2 sm:px-2.5 sm:py-1.5 rounded-xl border text-[11px] font-bold">9:16 Historia/Reel</button>
                        <button type="button" data-fmt="portrait" onclick="selectStorePlaqueFormat('portrait')" class="store-fmt-btn shrink-0 px-3 py-2 sm:px-2.5 sm:py-1.5 rounded-xl border text-[11px] font-bold">4:5 Vertical IG</button>
                        <button type="button" data-fmt="post" onclick="selectStorePlaqueFormat('post')" class="store-fmt-btn shrink-0 px-3 py-2 sm:px-2.5 sm:py-1.5 rounded-xl border text-[11px] font-bold">1:1 Cuadrado</button>
                        <button type="button" data-fmt="landscape" onclick="selectStorePlaqueFormat('landscape')" class="store-fmt-btn shrink-0 px-3 py-2 sm:px-2.5 sm:py-1.5 rounded-xl border text-[11px] font-bold">16:9 Banner</button>
                    </div>

                    <div class="flex gap-1.5 overflow-x-auto sm:flex-wrap pb-0.5" id="store-plaque-themes">
                        <button type="button" data-theme="neon" onclick="selectStorePlaqueTheme('neon')" class="store-theme-btn shrink-0 px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg border text-[10px] font-bold">💎 Turquesa → Fucsia</button>
                        <button type="button" data-theme="obsidian" onclick="selectStorePlaqueTheme('obsidian')" class="store-theme-btn shrink-0 px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg border text-[10px] font-bold">🖤 Obsidian → Oro</button>
                        <button type="button" data-theme="bahia" onclick="selectStorePlaqueTheme('bahia')" class="store-theme-btn shrink-0 px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg border text-[10px] font-bold">⚡ Bahía → Cian</button>
                        <button type="button" data-theme="emerald" onclick="selectStorePlaqueTheme('emerald')" class="store-theme-btn shrink-0 px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg border text-[10px] font-bold">🌿 Esmeralda → Cian</button>
                        <button type="button" data-theme="flash" onclick="selectStorePlaqueTheme('flash')" class="store-theme-btn shrink-0 px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg border text-[10px] font-bold">🔥 Carmesí → Naranja</button>
                        <button type="button" data-theme="violet" onclick="selectStorePlaqueTheme('violet')" class="store-theme-btn shrink-0 px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg border text-[10px] font-bold">🟣 Violeta → Neón</button>
                        <button type="button" data-theme="clean" onclick="selectStorePlaqueTheme('clean')" class="store-theme-btn shrink-0 px-3 py-1.5 sm:px-2.5 sm:py-1 rounded-lg border text-[10px] font-bold">🤍 Blanco Pro</button>
                    </div>

                    <div id="store-plaque-colors" class="hidden flex flex-wrap gap-1.5"></div>
                    <div id="store-plaque-gallery" class="hidden flex gap-1.5 overflow-x-auto pb-1"></div>

                    <div class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 space-y-2 text-[11px]">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span id="store-plaque-dims" class="text-amberBright font-semibold">1080 × 1920 px</span>
                            <div class="flex gap-1">
                                <button type="button" id="store-fit-cover" onclick="setStorePlaqueFit('cover')" class="px-2.5 py-1 sm:px-2 sm:py-0.5 rounded-lg font-bold">Cubrir recuadro</button>
                                <button type="button" id="store-fit-contain" onclick="setStorePlaqueFit('contain')" class="px-2.5 py-1 sm:px-2 sm:py-0.5 rounded-lg font-bold">Encajar original</button>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <span class="text-[10px] text-zinc-400 shrink-0">Zoom</span>
                            <button type="button" id="store-min-zoom-btn" onclick="setStorePlaqueZoom(getStorePlaqueMinZoom())" title="Zoom mínimo cubriendo el recuadro" class="px-2 h-8 sm:h-6 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-amberBright shrink-0">Mín. 100%</button>
                            <button type="button" onclick="setStorePlaqueZoom((state.shareZoom || 100) - 5)" class="w-8 h-8 sm:w-6 sm:h-6 rounded-lg bg-pantherCard border border-pantherBorder text-white font-bold shrink-0">−</button>
                            <input type="range" id="store-plaque-zoom" min="100" max="220" value="100" oninput="setStorePlaqueZoom(this.value)" class="w-full accent-[#F5A623]">
                            <button type="button" onclick="setStorePlaqueZoom((state.shareZoom || 100) + 5)" class="w-8 h-8 sm:w-6 sm:h-6 rounded-lg bg-pantherCard border border-pantherBorder text-white font-bold shrink-0">+</button>
                            <span id="store-plaque-zoom-val" class="text-[10px] font-bold text-amberBright w-9 text-right shrink-0">100%</span>
                        </div>
                    </div>

                    <div class="bg-pureBlack border border-pantherBorder rounded-2xl p-1.5 sm:p-3 flex items-center justify-center min-h-[180px] sm:min-h-[280px]">
                        <canvas id="store-plaque-canvas" style="aspect-ratio: 9 / 16;" class="max-w-full max-h-[29vh] sm:max-h-[52vh] w-auto h-auto rounded-xl shadow-2xl border border-white/10 object-contain"></canvas>
                    </div>
                </div>

                <!-- Opciones de Compartir Directo -->
                <div class="lg:col-span-6 space-y-2.5 sm:space-y-3">
                    <button type="button" onclick="shareStoreNetwork('native')" class="w-full py-3.5 sm:py-3 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-wider transition shadow-[0_0_20px_rgba(245,166,35,0.28)]">
                        📱 Compartir Directo desde Dispositivo (IG / WhatsApp / Apps)
                    </button>

                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="shareStoreNetwork('instagram')" class="py-3 sm:py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#833AB4]/30 via-[#FD1D1D]/25 to-[#F77737]/30 border border-pink-500/40 text-white font-bold text-xs transition">📸 Instagram</button>
                        <button type="button" onclick="shareStoreNetwork('whatsapp')" class="py-3 sm:py-2.5 px-3 rounded-xl bg-waGreen hover:bg-emerald-400 text-pureBlack font-bold text-xs transition">💬 WhatsApp</button>
                        <button type="button" onclick="shareStoreNetwork('facebook')" class="py-3 sm:py-2.5 px-3 rounded-xl bg-[#1877F2]/25 border border-[#1877F2]/50 hover:bg-[#1877F2] text-white font-bold text-xs transition">📘 Facebook</button>
                        <button type="button" onclick="shareStoreNetwork('tiktok')" class="py-3 sm:py-2.5 px-3 rounded-xl bg-white/10 border border-white/25 hover:bg-white hover:text-pureBlack text-white font-bold text-xs transition">🎵 TikTok / Reel</button>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="shareStoreNetwork('x')" class="py-2.5 sm:py-2 rounded-xl bg-pureBlack border border-pantherBorder hover:border-white/40 text-xs font-semibold text-white">𝕏 X (Twitter)</button>
                        <button type="button" onclick="shareStoreNetwork('telegram')" class="py-2.5 sm:py-2 rounded-xl bg-[#229ED9]/20 border border-[#229ED9]/40 text-xs font-semibold text-white">✈️ Telegram</button>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-0.5">
                        <button type="button" onclick="downloadStorePlaque('image/png')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-pantherSurface hover:bg-zinc-700 text-white font-bold text-[11px] uppercase transition">⬇ PNG HD</button>
                        <button type="button" onclick="downloadStorePlaque('image/jpeg')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-emeraldDeal/20 border border-emeraldDeal/40 hover:bg-emeraldDeal hover:text-pureBlack text-emeraldDeal font-bold text-[11px] uppercase transition">⚡ JPG</button>
                        <button type="button" onclick="copyStorePlaqueImg()" class="py-3 sm:py-2.5 px-2 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-amberBright font-bold text-[11px] uppercase transition">🖼️ Copiar</button>
                    </div>

                    <button type="button" onclick="copyShareLink()" class="w-full py-3 sm:py-2.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-zinc-300 hover:text-amberBright font-semibold text-xs uppercase tracking-wider transition">🔗 Copiar Enlace con Vista Previa</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Guía de Talles Dual -->
    <div id="size-guide-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/85 backdrop-blur-md" onclick="closeDualSizeGuide()"></div>
        <div class="relative z-10 w-full max-w-lg bg-pantherCard border border-pantherBorder rounded-3xl p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-3">
                <h3 class="font-brand font-bold italic text-xl text-amberBright uppercase">GUÍA DE TALLES OFICIAL</h3>
                <button onclick="closeDualSizeGuide()" class="text-zinc-400 hover:text-white">✕</button>
            </div>
            <div class="grid grid-cols-2 gap-2 bg-pureBlack p-1 rounded-xl border border-pantherBorder">
                <button id="sg-tab-botines" onclick="switchSizeGuideTab('botines')" class="py-2 rounded-lg text-xs font-bold uppercase">Botines (AR/CM)</button>
                <button id="sg-tab-ropa" onclick="switchSizeGuideTab('ropa')" class="py-2 rounded-lg text-xs font-bold uppercase">Ropa Deportiva</button>
            </div>
            <?php
            $botinesRows = !empty($tallesBotines) ? $tallesBotines : [
                ['col1' => '38', 'col2' => '6.5', 'col3' => '39', 'col4' => '24.5 cm'],
                ['col1' => '39', 'col2' => '7',   'col3' => '40', 'col4' => '25.0 cm'],
                ['col1' => '40', 'col2' => '8',   'col3' => '41', 'col4' => '26.0 cm'],
                ['col1' => '41', 'col2' => '8.5', 'col3' => '42', 'col4' => '26.5 cm'],
                ['col1' => '42', 'col2' => '9.5', 'col3' => '43', 'col4' => '27.5 cm'],
                ['col1' => '43', 'col2' => '10',  'col3' => '44', 'col4' => '28.0 cm'],
                ['col1' => '44', 'col2' => '11',  'col3' => '45', 'col4' => '29.0 cm'],
                ['col1' => '45', 'col2' => '11.5','col3' => '46', 'col4' => '29.5 cm'],
            ];
            $ropaRows = !empty($tallesRopa) ? $tallesRopa : [
                ['col1' => 'S',   'col2' => '92-97 cm',  'col3' => '76-81 cm',  'col4' => '69 cm'],
                ['col1' => 'M',   'col2' => '98-103 cm', 'col3' => '82-87 cm',  'col4' => '71 cm'],
                ['col1' => 'L',   'col2' => '104-110 cm','col3' => '88-94 cm',  'col4' => '74 cm'],
                ['col1' => 'XL',  'col2' => '111-118 cm','col3' => '95-102 cm', 'col4' => '76 cm'],
                ['col1' => 'XXL', 'col2' => '119-126 cm','col3' => '103-110 cm','col4' => '79 cm'],
            ];
            ?>
            <div id="sg-content-botines" class="text-xs space-y-2.5">
                <p class="text-zinc-400">Medí tu pie desde el talón hasta el dedo más largo en centímetros. Si dudás entre dos números, elegí el mayor.</p>
                <div class="grid grid-cols-4 gap-1.5 bg-pureBlack p-3.5 rounded-2xl border border-pantherBorder text-center">
                    <span class="text-zinc-500 font-bold">AR</span><span class="text-zinc-500 font-bold">US</span><span class="text-zinc-500 font-bold">EUR</span><span class="text-zinc-500 font-bold">CM</span>
                    <?php foreach ($botinesRows as $tb): ?>
                        <span class="font-bold"><?= e($tb['col1']) ?></span><span><?= e($tb['col2']) ?></span><span><?= e($tb['col3']) ?></span><span class="text-amberBright"><?= e($tb['col4']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div id="sg-content-ropa" class="hidden text-xs space-y-2.5">
                <p class="text-zinc-400">Medidas aproximadas de la prenda en plano / contorno corporal (cm):</p>
                <div class="grid grid-cols-4 gap-1.5 bg-pureBlack p-3.5 rounded-2xl border border-pantherBorder text-center">
                    <span class="text-zinc-500 font-bold">Talle</span><span class="text-zinc-500 font-bold">Pecho</span><span class="text-zinc-500 font-bold">Cintura</span><span class="text-zinc-500 font-bold">Largo</span>
                    <?php foreach ($ropaRows as $tr): ?>
                        <span class="font-bold"><?= e($tr['col1']) ?></span><span><?= e($tr['col2']) ?></span><span><?= e($tr['col3']) ?></span><span class="text-amberBright"><?= e($tr['col4']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="pt-1 flex flex-wrap gap-2">
                <button onclick="openWADirect('Hola! Quiero asesoramiento para elegir mi talle correcto.')" class="flex-1 py-2.5 px-3 rounded-full bg-waGreen/15 border border-waGreen/40 text-waGreen font-bold text-[11px] uppercase">💬 Consultar talle por WhatsApp</button>
                <button onclick="closeDualSizeGuide()" class="py-2.5 px-5 rounded-full bg-pureBlack border border-pantherBorder text-zinc-300 font-bold text-[11px] uppercase">Cerrar</button>
            </div>
        </div>
    </div>

    <!-- Seguimiento de Pedido -->
    <div id="tracking-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/85 backdrop-blur-md" onclick="closeTrackingModal()"></div>
        <div class="relative z-10 w-full max-w-lg bg-pantherCard border border-pantherBorder rounded-3xl p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-3">
                <h3 class="font-brand font-bold italic text-xl text-amberBright uppercase">SEGUIR MI PEDIDO</h3>
                <button onclick="closeTrackingModal()" class="text-zinc-400 hover:text-white">✕</button>
            </div>
            <p class="text-xs text-zinc-400">Ingresá el código de seguimiento que recibiste en tu ticket o email (Ej: <span class="font-mono text-amberBright">BAG-2026-XXXX</span>).</p>
            <div class="flex gap-2">
                <input type="text" id="tracking-code-input" placeholder="Ej: BAG-2026-1234" class="flex-1 bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white uppercase focus:outline-none focus:border-amberGold">
                <button onclick="searchOrderTracking()" class="px-5 py-2.5 rounded-xl bg-amberGold text-pureBlack font-bold text-xs uppercase">Buscar</button>
            </div>
            <div id="tracking-result" class="hidden p-4 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3 text-xs"></div>
        </div>
    </div>

    <!-- Comparador -->
    <div id="compare-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5">
        <div class="absolute inset-0 bg-black/88 backdrop-blur-md" onclick="closeCompareModal()"></div>
        <div class="relative z-10 w-full max-w-4xl max-h-[90vh] bg-pantherCard border border-pantherBorder rounded-3xl p-5 sm:p-6 shadow-2xl flex flex-col">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-3 mb-4">
                <h3 class="font-brand font-bold italic text-xl text-amberBright uppercase">COMPARADOR DE PRODUCTOS (MÁX. 3)</h3>
                <button onclick="closeCompareModal()" class="text-zinc-400 hover:text-white">✕</button>
            </div>
            <div id="compare-content" class="flex-1 overflow-auto"></div>
        </div>
    </div>

    <!-- FAQ -->
    <div id="faq-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/85 backdrop-blur-md" onclick="closeFAQModal()"></div>
        <div class="relative z-10 w-full max-w-lg max-h-[85vh] overflow-y-auto bg-pantherCard border border-pantherBorder rounded-3xl p-6 shadow-2xl space-y-4 text-xs sm:text-sm text-zinc-300">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-3">
                <h3 class="font-brand font-bold italic text-xl text-amberBright uppercase">AYUDA, CAMBIOS & GARANTÍA</h3>
                <button onclick="closeFAQModal()" class="text-zinc-400 hover:text-white">✕</button>
            </div>
            <?php
            $faqList = !empty($faqs) ? $faqs : [
                ['icono' => '🚚', 'pregunta' => 'Envíos a todo el país y tiempos de entrega', 'respuesta' => 'Despacho en 24hs hábiles por Andreani o Correo Argentino. Envío GRATIS superando ' . formatARS($freeShip) . ' (AMBA 24/48hs hábiles, interior 2 a 5 días hábiles).'],
                ['icono' => '🔄', 'pregunta' => 'Primer cambio de talle 100% GRATIS', 'respuesta' => 'Tenés 30 días desde la recepción para cambiar el talle de tus botines o indumentaria sin uso y en su empaque original.'],
                ['icono' => '💳', 'pregunta' => 'Medios de pago y beneficios', 'respuesta' => number_format($transferPct, 0) . '% OFF pagando por Transferencia Bancaria (' . $alias . ') o hasta ' . $cuotasN . ' cuotas sin interés con Mercado Pago.'],
                ['icono' => '🛡️', 'pregunta' => 'Garantía Oficial de 90 días', 'respuesta' => 'Todos nuestros productos cuentan con control de calidad previo al despacho y garantía de 90 días por fallas de fabricación.'],
            ];
            foreach ($faqList as $faq): ?>
                <div class="p-3.5 rounded-2xl bg-pureBlack border border-pantherBorder">
                    <p class="font-bold text-white mb-1"><?= e($faq['icono']) ?> <?= e($faq['pregunta']) ?></p>
                    <p class="text-xs text-zinc-400 leading-relaxed"><?= e($faq['respuesta']) ?></p>
                </div>
            <?php endforeach; ?>
            <div class="flex flex-wrap gap-2 pt-1">
                <button onclick="closeFAQModal(); openDualSizeGuide('botines');" class="flex-1 py-2.5 px-3 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-amberBright font-bold text-xs uppercase">📏 Ver Guía de Talles</button>
                <button onclick="openWADirect('Hola! Tengo una consulta sobre cambios o envíos.')" class="flex-1 py-2.5 px-3 rounded-full bg-waGreen/15 border border-waGreen/40 text-waGreen font-bold text-xs uppercase">💬 WhatsApp Directo</button>
            </div>
            <button onclick="closeFAQModal()" class="w-full py-3 rounded-full bg-amberGold text-pureBlack font-bold text-xs uppercase tracking-widest">Cerrar</button>
        </div>
    </div>

    <!-- ==================== 10. CARRITO DESLIZABLE + CALCULADORA CP ==================== -->
    <div id="cart-backdrop" onclick="closeCart()" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50"></div>
    <aside id="cart-drawer" class="fixed inset-y-0 right-0 z-50 w-full max-w-md bg-pureBlack border-l border-pantherBorder flex flex-col transform translate-x-full transition-transform duration-300 shadow-2xl">
        <div class="p-5 border-b border-pantherBorder flex items-center justify-between">
            <div>
                <h3 class="font-brand font-bold italic text-xl text-white uppercase">TU CARRITO</h3>
                <p id="cart-items-subtitle" class="text-[11px] text-zinc-400">0 artículos</p>
            </div>
            <button onclick="closeCart()" class="p-2 rounded-full hover:bg-pantherCard text-zinc-400 hover:text-white">✕</button>
        </div>

        <div class="px-5 py-3 bg-pantherCard/80 border-b border-pantherBorder">
            <p id="free-shipping-text" class="text-xs text-zinc-300 mb-1.5">Sumá <strong class="text-amberBright"><?= formatARS($freeShip) ?></strong> para Envío GRATIS</p>
            <div class="w-full h-1.5 bg-pantherSurface rounded-full overflow-hidden">
                <div id="free-shipping-bar" class="h-full bg-gradient-to-r from-amberGold to-emeraldDeal transition-all duration-500" style="width: 0%"></div>
            </div>
        </div>

        <div id="cart-items-list" class="flex-1 overflow-y-auto p-4 space-y-3"></div>

        <div class="p-4 bg-pantherCard border-t border-pantherBorder space-y-3">
            <div class="grid grid-cols-2 gap-2">
                <div class="flex gap-1">
                    <input type="text" id="promo-input" placeholder="Código cupón" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-2.5 py-1.5 text-[11px] text-white uppercase">
                    <button onclick="applyPromoCode()" class="px-2.5 py-1.5 rounded-xl bg-pantherSurface text-white text-[10px] font-bold uppercase">OK</button>
                </div>
                <div class="flex gap-1">
                    <input type="text" id="cart-cp-input" maxlength="8" placeholder="Tu CP (Envío)" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-2.5 py-1.5 text-[11px] text-white">
                    <button onclick="calculateShipping('cart')" class="px-2.5 py-1.5 rounded-xl bg-pantherSurface text-amberBright text-[10px] font-bold uppercase">CP</button>
                </div>
            </div>

            <div class="space-y-1 text-xs">
                <div class="flex justify-between text-zinc-400"><span>Subtotal (Lista)</span><span id="cart-subtotal" class="text-white font-medium">$0</span></div>
                <div id="cart-discount-row" class="hidden flex justify-between text-amberBright"><span id="cart-discount-label">Cupón</span><span id="cart-discount">-$0</span></div>
                <div class="flex justify-between text-zinc-400"><span>Envío</span><span id="cart-shipping" class="text-white font-medium"><?= formatARS($shipBase) ?></span></div>
                <div class="flex justify-between text-base font-display font-bold text-white pt-1.5 border-t border-pantherBorder"><span>TOTAL</span><span id="cart-total">$0</span></div>
                <div class="flex justify-between text-[11px] text-emeraldDeal font-semibold">
                    <span>Pagando por Transferencia (-<?= number_format($transferPct, 0) ?>%)</span>
                    <span id="cart-transfer-preview">$0</span>
                </div>
            </div>

            <button id="checkout-btn" onclick="openCheckoutModal()" class="w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em] transition disabled:opacity-40">FINALIZAR COMPRA</button>
        </div>
    </aside>

    <!-- ==================== 11. CHECKOUT DIRECTO (2 PASOS + SERVIDOR) ==================== -->
    <div id="checkout-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-2.5 sm:p-5">
        <div class="absolute inset-0 bg-black/90 backdrop-blur-md" onclick="closeCheckoutModal()"></div>
        <div class="relative z-10 w-full max-w-2xl max-h-[92vh] bg-pantherCard border border-pantherBorder rounded-3xl overflow-hidden shadow-2xl flex flex-col">
            <div class="px-5 py-4 bg-pureBlack border-b border-pantherBorder flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="px-2.5 py-1 rounded-full bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase" id="checkout-step-badge">Paso 1 de 2</span>
                    <h3 class="font-brand font-bold italic text-lg text-white uppercase" id="checkout-step-title">Datos de Entrega</h3>
                </div>
                <button onclick="closeCheckoutModal()" class="text-zinc-400 hover:text-white">✕</button>
            </div>

            <div class="flex-1 overflow-y-auto p-5 sm:p-6">
                <div id="checkout-step-1" class="space-y-3.5">
                    <div class="p-3 rounded-xl bg-emeraldDeal/10 border border-emeraldDeal/30 text-[11px] text-emeraldDeal flex items-center gap-2">
                        <span>🔒</span>
                        <span>Tus datos se utilizan solo para preparar el despacho, emitir tu comprobante y habilitarte el código de seguimiento.</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" id="chk-name" placeholder="Nombre y Apellido *" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <input type="tel" id="chk-phone" placeholder="WhatsApp / Teléfono *" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <input type="email" id="chk-email" placeholder="Email *" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <input type="text" id="chk-dni" placeholder="DNI" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <input type="text" id="chk-address" placeholder="Dirección de Envío *" class="sm:col-span-2 w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <input type="text" id="chk-zip" placeholder="Código Postal" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <input type="text" id="chk-city" placeholder="Localidad" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div id="chk-step1-error" class="hidden text-xs text-red-400 bg-red-500/10 border border-red-500/30 rounded-xl px-3.5 py-2"></div>
                    <button onclick="goToCheckoutStep2()" class="w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em]">CONTINUAR AL PAGO →</button>
                </div>

                <div id="checkout-step-2" class="hidden space-y-4">
                    <button onclick="backToCheckoutStep1()" class="text-xs text-zinc-400 hover:text-amberBright">← Volver</button>
                    <div class="grid grid-cols-2 gap-3">
                        <button id="pay-tab-mp" onclick="selectPaymentMethod('mp')" class="p-3 rounded-2xl border-2 text-left transition">
                            <span class="px-2 py-0.5 rounded bg-mpBlue text-white text-[9px] font-bold uppercase">Mercado Pago</span>
                            <p class="font-display font-bold text-sm text-white mt-1" id="tab-mp-amount">$0</p>
                            <p class="text-[10px] text-zinc-400"><?= $cuotasN ?> Cuotas sin interés</p>
                        </button>
                        <button id="pay-tab-transfer" onclick="selectPaymentMethod('transfer')" class="p-3 rounded-2xl border-2 text-left transition">
                            <span class="px-2 py-0.5 rounded bg-emeraldDeal text-pureBlack text-[9px] font-bold uppercase">Transferencia -<?= number_format($transferPct, 0) ?>%</span>
                            <p class="font-display font-bold text-sm text-emeraldDeal mt-1" id="tab-transfer-amount">$0</p>
                            <p class="text-[10px] text-zinc-400">Alias / CVU directo</p>
                        </button>
                    </div>

                    <div id="panel-mp" class="space-y-3.5">
                        <div id="mp-installments-grid" class="grid grid-cols-3 gap-2"></div>
                        <div class="flex gap-1 bg-pureBlack p-1 rounded-xl border border-pantherBorder">
                            <button id="mp-sub-card" onclick="selectMPSubTab('card')" class="flex-1 py-1.5 rounded-lg text-[11px] font-semibold">Tarjeta</button>
                            <button id="mp-sub-account" onclick="selectMPSubTab('account')" class="flex-1 py-1.5 rounded-lg text-[11px] font-semibold">Dinero MP</button>
                            <button id="mp-sub-qr" onclick="selectMPSubTab('qr')" class="flex-1 py-1.5 rounded-lg text-[11px] font-semibold">Código QR</button>
                        </div>

                        <div id="mp-view-card" class="space-y-3">
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-pantherSurface via-pureBlack to-mpBlue/30 border border-mpBlue/40 text-white">
                                <p class="text-[10px] font-bold tracking-widest uppercase text-mpBlue mb-4">MERCADO PAGO · TARJETA</p>
                                <p id="card-preview-num" class="font-mono text-base tracking-[0.2em] mb-3">•••• •••• •••• ••••</p>
                                <div class="flex justify-between text-[10px] uppercase text-zinc-300">
                                    <span id="card-preview-name">TITULAR</span>
                                    <span id="card-preview-exp">MM/AA</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <input type="text" id="mp-card-number" maxlength="19" placeholder="Número de tarjeta" oninput="formatCardPreview()" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                                <input type="text" id="mp-card-holder" placeholder="Nombre del titular" oninput="formatCardPreview()" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                                <input type="text" id="mp-card-exp" maxlength="5" placeholder="MM/AA" oninput="formatCardPreview()" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                                <input type="text" id="mp-card-cvv" maxlength="4" placeholder="CVV" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                            </div>
                        </div>

                        <div id="mp-view-account" class="hidden p-4 rounded-2xl bg-pureBlack border border-mpBlue/40 text-center text-xs text-zinc-300">
                            <p class="font-bold text-white mb-1">Dinero en Cuenta de Mercado Pago</p>
                            Acreditación instantánea y Compra Protegida 100%.
                        </div>

                        <div id="mp-view-qr" class="hidden p-4 rounded-2xl bg-pureBlack border border-mpBlue/40 flex flex-col items-center gap-2">
                            <div class="p-2.5 bg-white rounded-xl">
                                <svg class="w-28 h-28" viewBox="0 0 100 100" fill="#050505">
                                    <rect x="4" y="4" width="26" height="26" rx="3" fill="none" stroke="#050505" stroke-width="6"/><rect x="11" y="11" width="12" height="12"/>
                                    <rect x="70" y="4" width="26" height="26" rx="3" fill="none" stroke="#050505" stroke-width="6"/><rect x="77" y="11" width="12" height="12"/>
                                    <rect x="4" y="70" width="26" height="26" rx="3" fill="none" stroke="#050505" stroke-width="6"/><rect x="11" y="77" width="12" height="12"/>
                                    <rect x="40" y="40" width="20" height="20" rx="4" fill="#009EE3"/><rect x="38" y="8" width="12" height="12"/><rect x="70" y="70" width="20" height="20"/>
                                </svg>
                            </div>
                            <p class="text-xs text-zinc-300">Total QR: <strong id="qr-mp-amount" class="text-white"></strong></p>
                        </div>

                        <div id="mp-error" class="hidden text-xs text-red-400 bg-red-500/10 border border-red-500/30 rounded-xl px-3 py-2"></div>
                        <button onclick="processMercadoPagoPayment()" class="w-full py-3.5 rounded-full bg-mpBlue hover:bg-[#0089C7] text-white font-bold text-xs uppercase tracking-[0.18em]">PAGAR CON MERCADO PAGO</button>
                    </div>

                    <div id="panel-transfer" class="hidden space-y-3.5">
                        <div class="p-3.5 rounded-2xl bg-emeraldDeal/10 border border-emeraldDeal/40 flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-bold uppercase text-emeraldDeal"><?= number_format($transferPct, 0) ?>% OFF Automático</p>
                                <p class="text-xs text-zinc-300">Total a transferir</p>
                            </div>
                            <p id="transfer-final-amount" class="font-display font-bold text-xl text-white">$0</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2 text-xs">
                            <div class="flex items-center justify-between">
                                <div><p class="text-[10px] text-zinc-500">TITULAR CUENTA</p><p class="font-semibold text-white"><?= e($titular) ?></p></div>
                                <span class="px-2 py-0.5 rounded bg-emeraldDeal/15 text-emeraldDeal text-[10px] font-bold uppercase">Verificada</span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-pantherBorder">
                                <div><p class="text-[10px] text-zinc-500">ALIAS</p><p class="font-mono font-bold text-amberBright"><?= e($alias) ?></p></div>
                                <button onclick="copyText('<?= e($alias) ?>', 'Alias copiado')" class="px-3 py-1 rounded-lg bg-pantherSurface text-white text-[10px] font-bold uppercase">Copiar</button>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-pantherBorder">
                                <div><p class="text-[10px] text-zinc-500">CVU</p><p class="font-mono text-white text-[11px]"><?= e($cvu) ?></p></div>
                                <button onclick="copyText('<?= e($cvu) ?>', 'CVU copiado')" class="px-3 py-1 rounded-lg bg-pantherSurface text-white text-[10px] font-bold uppercase">Copiar</button>
                            </div>
                        </div>
                        <label class="flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-dashed border-pantherBorder hover:border-amberGold bg-pureBlack cursor-pointer text-xs text-zinc-300">
                            <input type="file" id="transfer-receipt-input" accept="image/*,.pdf" onchange="handleReceiptUpload(event)" class="hidden">
                            <span id="receipt-label">📎 Subir comprobante (opcional)</span>
                        </label>
                        <div id="transfer-error" class="hidden text-xs text-red-400 bg-red-500/10 border border-red-500/30 rounded-xl px-3 py-2"></div>
                        <button onclick="confirmTransferPayment()" class="w-full py-3.5 rounded-full bg-emeraldDeal hover:bg-emerald-400 text-pureBlack font-bold text-xs uppercase tracking-[0.18em]">CONFIRMAR TRANSFERENCIA</button>
                    </div>
                </div>

                <div id="checkout-step-3" class="hidden text-center py-4 space-y-4">
                    <div id="processing-state" class="py-10 space-y-3">
                        <div class="w-12 h-12 rounded-full border-4 border-pantherBorder border-t-amberBright animate-spin mx-auto"></div>
                        <p class="font-brand font-bold italic text-lg text-white uppercase">PROCESANDO PEDIDO...</p>
                    </div>

                    <div id="ticket-state" class="hidden space-y-4">
                        <div id="ticket-printable" class="space-y-3">
                            <div id="ticket-logo-slot" class="flex justify-center"></div>
                            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emeraldDeal/15 border border-emeraldDeal text-emeraldDeal text-[11px] font-bold uppercase">
                                ✓ <span id="ticket-status-text">PEDIDO CONFIRMADO</span>
                            </div>
                            <p class="text-xs text-zinc-300">Seguimiento: <strong id="ticket-order-id" class="text-amberBright font-mono"></strong> · <span id="ticket-method"></span></p>
                            <div id="ticket-summary" class="bg-pureBlack border border-pantherBorder rounded-2xl p-4 text-left text-xs space-y-1.5"></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <button onclick="notifyOrderWhatsApp()" class="py-2.5 rounded-full bg-waGreen text-pureBlack font-bold text-[11px] uppercase">💬 Enviar WhatsApp</button>
                            <button onclick="window.print()" class="py-2.5 rounded-full bg-pantherSurface text-white font-bold text-[11px] uppercase">🖨️ Imprimir Ticket</button>
                            <button onclick="finishAndResetOrder()" class="py-2.5 rounded-full bg-amberGold text-pureBlack font-bold text-[11px] uppercase">Volver a Tienda</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== 12. BOTÓN FLOTANTE WHATSAPP ==================== -->
    <div class="fixed bottom-4 right-4 z-40 flex flex-col items-end gap-2.5">
        <div id="wa-widget" class="hidden w-72 bg-pantherCard border border-waGreen/45 rounded-3xl overflow-hidden shadow-2xl">
            <div class="bg-waGreen px-4 py-3 flex items-center justify-between text-pureBlack">
                <div>
                    <p class="font-bold text-xs">Atención Oficial WhatsApp</p>
                    <p class="text-[10px] opacity-85">Respondemos en menos de 5 min</p>
                </div>
                <button onclick="toggleWAWidget()" class="font-bold text-sm">✕</button>
            </div>
            <div class="p-3 space-y-2 text-xs">
                <button onclick="openWADirect('Hola! Quiero consultar por mi talle de botines.')" class="w-full text-left px-3 py-2 rounded-xl bg-pureBlack hover:bg-pantherSurface border border-pantherBorder text-zinc-200 transition">⚽ Consultar talle de botines</button>
                <button onclick="openWADirect('Hola! Quiero consultar por la nueva línea de ropa deportiva.')" class="w-full text-left px-3 py-2 rounded-xl bg-pureBlack hover:bg-pantherSurface border border-pantherBorder text-zinc-200 transition">👕 Consultar ropa deportiva</button>
                <button onclick="openWADirect('Hola! Quiero consultar costos y tiempos de envío a mi localidad.')" class="w-full text-left px-3 py-2 rounded-xl bg-pureBlack hover:bg-pantherSurface border border-pantherBorder text-zinc-200 transition">🚚 Consultar envío</button>
                <button onclick="openWADirect(CFG.waDefaultMsg || 'Hola! Quisiera hablar con un asesor.')" class="w-full text-left px-3 py-2 rounded-xl bg-waGreen/15 border border-waGreen/40 text-waGreen font-semibold transition">💬 Hablar con un asesor</button>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="hidden sm:inline-block px-3 py-1.5 rounded-full bg-pantherCard/95 border border-pantherBorder text-[11px] font-medium text-zinc-200 shadow-lg">
                ¿Dudas con tu talle? Chateá con nosotros
            </span>
            <button onclick="toggleWAWidget()" class="w-14 h-14 rounded-full bg-waGreen hover:bg-emerald-400 text-pureBlack flex items-center justify-center shadow-2xl animate-wa-pulse transition" aria-label="WhatsApp">
                <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M20.52 3.48A11.86 11.86 0 0 0 12.07 0C5.49 0 .14 5.35.14 11.93c0 2.1.55 4.15 1.6 5.96L0 24l6.29-1.65a11.9 11.9 0 0 0 5.78 1.47h.01c6.58 0 11.93-5.35 11.93-11.93 0-3.19-1.24-6.18-3.49-8.41zM12.08 21.8h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.86 9.86 0 0 1-1.51-5.25c0-5.45 4.44-9.89 9.89-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 0 1 2.89 6.99c0 5.45-4.44 9.87-9.89 9.87z"/></svg>
            </button>
        </div>
    </div>

    <!-- ==================== INFORMACIÓN PARA CLIENTES & FOOTER ==================== -->
    <div id="toast-container" class="fixed bottom-20 right-4 z-[120] flex flex-col gap-2 pointer-events-none"></div>

    <section id="info-clientes" class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-10 pb-6 border-t border-pantherBorder/60">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.26em] text-amberGold">Compra Segura y Transparente</p>
                <h2 class="font-brand font-bold italic text-2xl sm:text-3xl text-white uppercase">Información Para Clientes</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <button onclick="openDualSizeGuide('botines')" class="px-3.5 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-semibold text-amberBright transition">📏 Guía de Talles</button>
                <button onclick="openTrackingModal()" class="px-3.5 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-semibold text-white transition">📦 Seguir mi Pedido</button>
                <button onclick="openFAQModal()" class="px-3.5 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-semibold text-white transition">❓ Preguntas Frecuentes</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-2.5">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amberGold/15 text-amberBright flex items-center justify-center text-base">🚚</span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-amberGold">Logística Nacional</p>
                        <h3 class="font-brand font-bold italic text-base text-white uppercase">Envíos a Todo el País</h3>
                    </div>
                </div>
                <p class="text-zinc-400 leading-relaxed">
                    Despacho en <strong class="text-white">24hs hábiles</strong> por Andreani / Correo Argentino.
                    Envío <strong class="text-emeraldDeal">GRATIS</strong> desde <?= formatARS($freeShip) ?>.
                </p>
                <p class="text-[11px] text-zinc-400">Tarifa base <?= formatARS($shipBase) ?> · Zonas CP <?= e($prefijosPref) ?>: <?= formatARS($shipPref) ?>.</p>
                <button onclick="openTrackingModal()" class="text-[11px] font-bold text-amberBright hover:underline">Consultar código de envío →</button>
            </div>

            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-2.5">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-emeraldDeal/15 text-emeraldDeal flex items-center justify-center text-base">💳</span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emeraldDeal">Pagos y Beneficios</p>
                        <h3 class="font-brand font-bold italic text-base text-white uppercase">Medios de Pago</h3>
                    </div>
                </div>
                <p class="text-zinc-400 leading-relaxed">
                    <strong class="text-emeraldDeal"><?= number_format($transferPct, 0) ?>% OFF</strong> pagando por Transferencia Bancaria directa o hasta <strong class="text-mpBlue"><?= $cuotasN ?> cuotas sin interés</strong> con Mercado Pago.
                </p>
                <p class="text-[11px] text-zinc-400 font-mono truncate">Alias: <?= e($alias) ?></p>
                <p class="text-[11px] text-zinc-500">Titular: <?= e($titular) ?></p>
            </div>

            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-2.5">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amberBright/15 text-amberBright flex items-center justify-center text-base">🔄</span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-amberBright">Postventa Ágil</p>
                        <h3 class="font-brand font-bold italic text-base text-white uppercase">Cambios & Talles</h3>
                    </div>
                </div>
                <p class="text-zinc-400 leading-relaxed">
                    <strong class="text-white">Primer cambio de talle GRATIS</strong> dentro de los 30 días de recibida tu compra (producto sin uso en empaque original).
                </p>
                <button onclick="openDualSizeGuide('botines')" class="text-[11px] font-bold text-amberBright hover:underline">Medí tu pie y consultá la tabla →</button>
            </div>

            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-2.5">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-waGreen/15 text-waGreen flex items-center justify-center text-base">🛡️</span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-waGreen">Soporte & Garantía</p>
                        <h3 class="font-brand font-bold italic text-base text-white uppercase">Atención Oficial</h3>
                    </div>
                </div>
                <p class="text-zinc-400 leading-relaxed">
                    Garantía de <strong class="text-white">90 días</strong> por fallas de fabricación. Atención Lun a Sáb de 09:00 a 20:00 hs.
                </p>
                <div class="flex flex-wrap gap-2 pt-0.5">
                    <button onclick="openWADirect('Hola! Necesito asesoramiento de atención al cliente.')" class="px-3 py-1 rounded-full bg-waGreen/15 border border-waGreen/40 text-waGreen font-bold text-[11px]">💬 WhatsApp</button>
                    <a href="mailto:<?= e($emailContacto) ?>" class="px-3 py-1 rounded-full bg-pureBlack border border-pantherBorder text-zinc-300 hover:border-amberGold text-[11px] truncate max-w-[165px]">✉️ Email</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-pantherBorder bg-pantherDark mt-6">
        <!-- Widget Oficial Instagram en Pie de Página -->
        <div id="footer-instagram-widget" class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4 border-b border-pantherBorder/60">
            <div class="bg-pantherCard/80 border border-pantherBorder rounded-3xl p-4 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <a href="<?= e($igUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-full p-[2.5px] bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] shrink-0 block hover:scale-105 transition-transform shadow-[0_0_14px_rgba(245,166,35,0.28)]">
                            <span class="w-full h-full rounded-full bg-[radial-gradient(circle_at_50%_40%,#FFFDF5_0%,#E2E8F0_66%,#94A3B8_100%)] flex items-center justify-center overflow-hidden p-1.5">
                                <img src="public/assets/img/panther-logo.png?v=3" alt="@<?= e($usuarioSocial) ?>" class="w-full h-full object-contain drop-shadow-[0_2px_4px_rgba(0,0,0,0.28)]">
                            </span>
                        </a>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <a href="<?= e($igUrl) ?>" target="_blank" rel="noopener noreferrer" class="font-brand font-bold italic text-lg sm:text-xl text-white hover:text-amberBright transition truncate">@<?= e($usuarioSocial) ?></a>
                                <span class="px-2 py-0.5 rounded-full bg-gradient-to-r from-[#f9ce34]/20 via-[#ee2a7b]/20 to-[#6228d7]/20 border border-[#ee2a7b]/40 text-pink-300 text-[9px] font-bold uppercase tracking-wider">Instagram Oficial</span>
                            </div>
                            <p class="text-xs text-zinc-400 truncate">Novedades diarias, lanzamientos, talles disponibles y envíos desde Bahía Blanca.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="<?= e($igUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] hover:brightness-110 text-white font-bold text-xs uppercase tracking-wider shadow-lg transition">
                            <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 2A3.75 3.75 0 0 0 4 7.75v8.5A3.75 3.75 0 0 0 7.75 20h8.5A3.75 3.75 0 0 0 20 16.25v-8.5A3.75 3.75 0 0 0 16.25 4h-8.5zm8.75 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg>
                            Seguir @<?= e($usuarioSocial) ?>
                        </a>
                        <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-waGreen/15 border border-waGreen/40 hover:bg-waGreen hover:text-pureBlack text-waGreen font-bold text-xs uppercase tracking-wider transition">
                            💬 +<?= e($waPhone) ?>
                        </a>
                    </div>
                </div>

                <div id="footer-ig-grid" class="grid grid-cols-3 sm:grid-cols-6 gap-2.5 sm:gap-3"></div>
            </div>
        </div>

        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-xs">
            <div class="space-y-3">
                <div id="footer-logo-slot" class="flex items-center gap-3"></div>
                <p class="text-zinc-400 leading-relaxed"><?= e($subtitulo) ?>. Especialistas en botines Nike, Adidas, Puma e indumentaria oficial en Bahía Blanca, con envíos a toda Argentina.</p>
                <p class="text-[11px] font-mono text-amberGold">@<?= e($usuarioSocial) ?> · Bahía Blanca, AR</p>
            </div>

            <div class="space-y-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">Atención al Cliente</p>
                <button onclick="openDualSizeGuide('botines')" class="block text-zinc-300 hover:text-amberBright transition">📏 Guía de Talles (Botines & Ropa)</button>
                <button onclick="openTrackingModal()" class="block text-zinc-300 hover:text-amberBright transition">📦 Seguir mi Pedido</button>
                <button onclick="openFAQModal()" class="block text-zinc-300 hover:text-amberBright transition">❓ Ayuda, Cambios & Garantía</button>
                <button onclick="openCompareModal()" class="block text-zinc-300 hover:text-amberBright transition">⚖️ Comparador de Productos</button>
            </div>

            <div class="space-y-2 text-zinc-400">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">Envíos & Medios de Pago</p>
                <p>✓ Envío gratis desde <?= formatARS($freeShip) ?></p>
                <p>✓ <?= number_format($transferPct, 0) ?>% OFF Transferencia (<?= e($alias) ?>)</p>
                <p>✓ <?= $cuotasN ?> Cuotas sin interés Mercado Pago</p>
                <p>✓ Despacho en 24hs hábiles</p>
            </div>

            <div class="space-y-2 text-zinc-400">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">Contacto Directo</p>
                <p>📱 <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-waGreen hover:underline font-semibold">+<?= e($waPhone) ?></a></p>
                <p>📸 <a href="<?= e($igUrl) ?>" target="_blank" rel="noopener noreferrer" class="text-pink-300 hover:underline font-semibold">@<?= e($usuarioSocial) ?></a></p>
                <p>✉️ <a href="mailto:<?= e($emailContacto) ?>" class="text-zinc-300 hover:text-amberBright break-all"><?= e($emailContacto) ?></a></p>
                <p>🕘 Lun a Sáb · 09:00 a 20:00 hs</p>
                <p class="pt-1 text-zinc-500">
                    <?= e($footerText) ?> ·
                    <a href="?c=Admin&a=index" class="text-amberGold hover:underline font-semibold">Panel Admin</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- ==================== BOOTSTRAP + JAVASCRIPT ==================== -->
    <script>
        window.__STORE_BOOT__ = <?= json_encode($bootData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    </script>
    <script src="public/assets/js/social-plaque.js?v=16"></script>
    <script>
        const BOOT = window.__STORE_BOOT__ || {};
        const INITIAL_SHARED_PRODUCT_ID = <?= json_encode($sharedProductId ?? '') ?>;
        const CFG = BOOT.config || {};
        const WA_PHONE = CFG.waPhone || '54923992528515';
        const IG_HANDLE = String(CFG.usuarioSocial || 'botines_altagama.ok').replace(/^@/, '');
        const IG_URL = `https://www.instagram.com/${IG_HANDLE}/`;

        function getPantherSVG(sizeClass = 'w-11 h-11') {
            return `<span class="${sizeClass} inline-flex items-center justify-center rounded-full p-1 bg-[radial-gradient(circle_at_50%_40%,#FFFDF5_0%,#E2E8F0_64%,#94A3B8_100%)] ring-1 ring-amberGold/80 shadow-[0_0_16px_rgba(245,166,35,0.42)] shrink-0 overflow-hidden"><img src="public/assets/img/panther-logo.png?v=3" alt="BOTINES ALTA GAMA" class="w-full h-full object-contain select-none drop-shadow-[0_2px_4px_rgba(0,0,0,0.28)]"></span>`;
        }

        function getBrandLogoHTML(layout = 'horizontal') {
            if (layout === 'vertical') {
                return `<div class="flex flex-col items-center">${getPantherSVG('w-24 h-24 sm:w-28 sm:h-28 mb-2 p-2.5')}<span class="font-brand font-bold italic text-3xl sm:text-4xl text-white tracking-wider leading-none">BOTINES</span><span class="font-sans font-bold text-[11px] text-amberGold tracking-[0.42em] mt-1.5">ALTA GAMA</span></div>`;
            }
            return `${getPantherSVG('w-10 h-10 sm:w-11 sm:h-11')}<div class="flex flex-col leading-none"><span class="font-brand font-bold italic text-lg sm:text-xl text-white tracking-wider group-hover:text-amberBright transition-colors">BOTINES</span><span class="font-sans font-bold text-[7px] sm:text-[8px] text-amberGold tracking-[0.38em] mt-0.5">ALTA GAMA</span></div>`;
        }

        const COLORS_MAP = BOOT.colorsMap || {};
        const CATEGORIES_ORDERED = BOOT.categories || [];
        const SLIDER_SETTINGS = BOOT.sliderSettings || { heroModo: 'hibrido', rotateProducts: true, intervalSec: 5, showCategorySliders: true };
        const PRODUCTS = BOOT.products || [];
        const REELS = BOOT.reels || [];
        const REEL_FILTERS = BOOT.reelFilters || ['Todos'];
        const HERO_SLIDES = BOOT.heroSlides || [];
        const ALL_TAGS = (BOOT.allTags && BOOT.allTags.length) ? BOOT.allTags : [...new Set(PRODUCTS.flatMap(p => p.tags || []))];

        const maxProdPrice = PRODUCTS.length ? Math.max(300000, ...PRODUCTS.map(p => Number(p.listPrice || 0))) : 300000;
        const GUIDE_SHOE_SIZES = ((BOOT.sizeGuide && BOOT.sizeGuide.botines && BOOT.sizeGuide.botines.length)
            ? BOOT.sizeGuide.botines.map(r => String(r.col1 || '').trim()).filter(Boolean)
            : ['38','39','40','41','42','43','44','45']);
        const GUIDE_CLOTH_SIZES = ((BOOT.sizeGuide && BOOT.sizeGuide.ropa && BOOT.sizeGuide.ropa.length)
            ? BOOT.sizeGuide.ropa.map(r => String(r.col1 || '').trim()).filter(Boolean)
            : ['S','M','L','XL','XXL']);
        const SHOE_SIZES = [...new Set([...GUIDE_SHOE_SIZES, ...PRODUCTS.filter(p => p.type === 'botines').flatMap(p => p.sizes || [])])];
        const CLOTH_SIZES = [...new Set([...GUIDE_CLOTH_SIZES, 'Único', ...PRODUCTS.filter(p => p.type === 'ropa').flatMap(p => p.sizes || [])])];

        let state = {
            desktopCols: 4,
            heroSlideIdx: 0, heroTimer: null, heroProgress: 0, heroPaused: false, heroTouchStartX: 0, heroSelectedColor: {}, heroGalleryIdx: {},
            showcaseActiveCat: 'Todas', showcaseRotSeed: Math.floor(Math.random() * 97), showcaseOffsets: {}, showcaseHoveredRow: {}, showcaseAutoRotate: Boolean(SLIDER_SETTINGS.rotateProducts), showcasePaused: false, showcaseTimer: null,
            type: 'all', category: 'Todos', search: '', maxPrice: maxProdPrice, color: null, size: null, tags: [], offersOnly: false, sort: 'featured',
            wishlist: JSON.parse(localStorage.getItem('bag_wishlist') || '[]'),
            wishlistOnly: false,
            compareList: [],
            recentlyViewed: JSON.parse(localStorage.getItem('bag_recent') || '[]'),
            cart: JSON.parse(localStorage.getItem('bag_cart') || '[]'),
            promoCode: '', promoPct: 0, customShippingCost: null,
            reelFilter: 'Todos', activeReelIdx: 0, reelPlaying: true, reelSpeed: 1, reelMuted: false, reelSelectedSize: '', reelTimer: null, reelProgress: 0, lastTapTime: 0, touchStartY: 0,
            activeProduct: null, modalColor: null, modalSize: null, modalQty: 1, modalImgIdx: 0, touchZoomed: false,
            cardSelectedColor: {},
            shareProductId: null, shareTheme: 'neon', shareSelectedColor: '',
            payMethod: CFG.mpActivo ? 'mp' : 'transfer', mpInstallments: CFG.cuotas || 6, mpSubTab: 'card', receiptFile: null, lastOrderInfo: null
        };

        const getTransferPrice = (p) => Math.round(Number(p) * (1 - ((CFG.transferPct || 15) / 100)));
        const getInstallmentPrice = (p, n = (CFG.cuotas || 6)) => Math.round(Number(p) / Math.max(1, n));
        const formatARS = (n) => '$' + Math.round(Number(n || 0)).toLocaleString('es-AR');

        function getFallbackSVG(name, cat, type = 'botines') {
            const icon = type === 'ropa'
                ? `<path d="M35 20 L48 15 C53 20 67 20 72 15 L85 20 L98 36 L86 46 L80 38 L80 76 L40 76 L40 38 L34 46 L22 36 Z" fill="rgba(245,166,35,0.12)" stroke="#F5A623" stroke-width="2"/>`
                : `<path d="M15 55 C20 35 38 25 58 28 L88 45 C100 48 106 54 104 60 L16 60 Z" fill="rgba(245,166,35,0.12)" stroke="#F5A623" stroke-width="2"/><path d="M24 60 L24 66 M42 60 L42 66 M64 60 L64 66 M88 60 L88 66" stroke="#FFB800" stroke-width="2.5" stroke-linecap="round"/>`;
            return `<svg viewBox="0 0 120 85" class="w-14 h-11 text-amberGold mb-1" fill="none">${icon}</svg><span class="text-[8px] uppercase tracking-[0.2em] text-amberBright font-semibold">${cat || ''}</span><p class="font-brand font-bold italic text-[11px] text-white mt-0.5 line-clamp-2 uppercase">${name}</p>`;
        }

        function handleImgError(img, name, cat, type) {
            img.style.display = 'none';
            const fb = img.nextElementSibling;
            if (fb && fb.classList.contains('svg-fallback')) {
                fb.innerHTML = getFallbackSVG(name, cat, type);
                fb.classList.remove('hidden');
            }
        }

        // ==========================================
        // INICIALIZACIÓN
        // ==========================================
        document.addEventListener('DOMContentLoaded', () => {
            const splashLogo = document.getElementById('splash-logo-slot');
            if (splashLogo) splashLogo.innerHTML = getBrandLogoHTML('vertical');
            document.getElementById('header-logo-slot').innerHTML = getBrandLogoHTML('horizontal');
            document.getElementById('mobile-drawer-logo').innerHTML = getBrandLogoHTML('horizontal');
            document.getElementById('footer-logo-slot').innerHTML = getBrandLogoHTML('horizontal');
            document.getElementById('ticket-logo-slot').innerHTML = getBrandLogoHTML('horizontal');

            const priceInp = document.getElementById('filter-price');
            priceInp.max = maxProdPrice;
            priceInp.value = maxProdPrice;
            document.getElementById('price-range-value').textContent = formatARS(maxProdPrice);

            if (document.getElementById('splash-screen')) runSplashAnimation();
            initHeroSlider();
            initCategorySliders();
            updateDesktopGridUI();
            renderQuickTypeTabs();
            renderReelFilterTabs();
            renderReels();
            renderFilterControls();
            renderProducts();
            renderRecentlyViewed();
            renderFooterInstagramWidget();
            updateHeaderBadges();
            updateCartUI();
            setupEvents();

            const urlParams = new URLSearchParams(window.location.search);
            const qpId = urlParams.get('producto') || urlParams.get('p') || '';
            let targetProdId = INITIAL_SHARED_PRODUCT_ID || '';
            if (!targetProdId && qpId) {
                const match = PRODUCTS.find(p => String(p.id) === String(qpId) || String(p.dbId) === String(qpId));
                if (match) targetProdId = match.id;
            }
            if (!targetProdId && window.location.hash && window.location.hash.startsWith('#producto-')) {
                const hid = window.location.hash.replace('#producto-', '');
                const match = PRODUCTS.find(p => String(p.id) === String(hid) || String(p.dbId) === String(hid));
                if (match) targetProdId = match.id;
            }
            if (targetProdId && PRODUCTS.some(p => p.id === targetProdId)) {
                setTimeout(() => { dismissSplash(); openProductModal(targetProdId); }, 250);
            }
        });

        let splashInterval = null;
        function runSplashAnimation() {
            let pct = 0;
            splashInterval = setInterval(() => {
                pct += 8;
                const bar = document.getElementById('splash-progress-bar');
                const lbl = document.getElementById('splash-percent');
                if (bar) bar.style.width = `${Math.min(100, pct)}%`;
                if (lbl) lbl.textContent = `CARGANDO TIENDA... ${Math.min(100, pct)}%`;
                if (pct >= 100) { clearInterval(splashInterval); setTimeout(dismissSplash, 200); }
            }, 65);
        }
        function dismissSplash() {
            clearInterval(splashInterval);
            const sp = document.getElementById('splash-screen');
            if (sp) sp.classList.add('splash-hidden');
        }

        // ==========================================
        // HERO SLIDER (ORDENADO + ROTATIVO)
        // ==========================================
        function getHeroTotalSteps() {
            if (HERO_SLIDES.length > 1) return HERO_SLIDES.length;
            if (HERO_SLIDES.length === 1) {
                const p = PRODUCTS.find(x => x.id === HERO_SLIDES[0].productId);
                return (p && Array.isArray(p.images) && p.images.length > 1) ? p.images.length : 1;
            }
            return 0;
        }
        function initHeroSlider() {
            renderHeroSlide();
            renderHeroTabs();
            if (getHeroTotalSteps() > 1) startHeroAutoplay();
            const w = document.getElementById('hero-slider-wrapper');
            if (w && getHeroTotalSteps() > 1) {
                w.addEventListener('touchstart', (e) => { state.heroTouchStartX = e.touches[0].clientX; pauseHeroSlider(); }, { passive: true });
                w.addEventListener('touchend', (e) => {
                    const d = state.heroTouchStartX - e.changedTouches[0].clientX;
                    if (Math.abs(d) > 45) { d > 0 ? nextHeroSlide() : prevHeroSlide(); }
                    resumeHeroSlider();
                }, { passive: true });
            }
        }
        function selectHeroColor(pid, colorName) {
            state.heroSelectedColor[pid] = colorName;
            state.cardSelectedColor[pid] = colorName;
            const p = PRODUCTS.find(x => x.id === pid);
            if (p) {
                const imgIdx = getColorImageIndex(p, colorName);
                state.heroGalleryIdx[pid] = imgIdx;
            }
            renderHeroSlide();
            renderHeroTabs();
        }
        function goToHeroGallery(pid, imgIdx) {
            state.heroGalleryIdx[pid] = imgIdx;
            renderHeroSlide();
            renderHeroTabs();
            startHeroAutoplay();
        }
        function renderHeroSlide() {
            const box = document.getElementById('hero-slide-content');
            const prevBtn = document.getElementById('hero-prev-btn');
            const nextBtn = document.getElementById('hero-next-btn');
            const tabsBar = document.getElementById('hero-tabs-bar');

            if (!HERO_SLIDES.length) {
                prevBtn.classList.remove('sm:flex');
                nextBtn.classList.remove('sm:flex');
                prevBtn.classList.add('hidden');
                nextBtn.classList.add('hidden');
                tabsBar.classList.add('hidden');
                box.className = 'relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center p-5 sm:p-8 lg:p-11 min-h-[420px] sm:min-h-[480px]';
                box.innerHTML = `
                    <div class="lg:col-span-7 space-y-4 hero-fade">
                        <span class="inline-block px-3 py-1 rounded-full bg-amberGold/15 border border-amberGold/50 text-amberBright text-[10px] font-bold uppercase tracking-[0.2em]">TIENDA OFICIAL</span>
                        <h1 class="font-brand font-bold italic text-3xl sm:text-5xl lg:text-6xl text-white uppercase leading-[1.02]">${CFG.nombreTienda || 'BOTINES ALTA GAMA'}</h1>
                        <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed max-w-xl">Catálogo oficial de Botines Pro e Indumentaria Deportiva. Cargá productos y Hero Slides desde el Panel de Administración.</p>
                        <div class="flex flex-wrap gap-2.5 pt-2">
                            <button onclick="document.getElementById('catalogo').scrollIntoView({behavior:'smooth'})" class="px-5 py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.16em]">Ver Catálogo</button>
                            <a href="?c=Admin&a=index" class="px-5 py-3 rounded-full bg-pantherCard hover:bg-pantherSurface border border-pantherBorder hover:border-amberGold text-white font-semibold text-xs uppercase tracking-[0.14em]">Ir al Panel Admin</a>
                        </div>
                    </div>
                    <div class="lg:col-span-5 flex items-center justify-center py-4">
                        <div class="w-48 h-48 sm:w-64 sm:h-64 rounded-full bg-pureBlack border border-amberGold/30 flex items-center justify-center shadow-2xl">${getPantherSVG('w-36 h-36 sm:w-48 sm:h-48')}</div>
                    </div>`;
                return;
            }

            const totalSteps = getHeroTotalSteps();
            if (totalSteps > 1) {
                prevBtn.classList.add('sm:flex');
                nextBtn.classList.add('sm:flex');
                prevBtn.classList.remove('hidden');
                nextBtn.classList.remove('hidden');
                box.className = 'relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-center p-4 sm:px-12 sm:py-6 lg:px-14 lg:py-7';
            } else {
                prevBtn.classList.remove('sm:flex');
                nextBtn.classList.remove('sm:flex');
                prevBtn.classList.add('hidden');
                nextBtn.classList.add('hidden');
                box.className = 'relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-center p-4 sm:p-6 lg:p-8';
            }
            tabsBar.classList.remove('hidden');
            const s = HERO_SLIDES[state.heroSlideIdx] || HERO_SLIDES[0];
            const p = PRODUCTS.find(x => x.id === s.productId);
            if (!p) return;
            const trPrice = getTransferPrice(p.listPrice);
            const cuota = getInstallmentPrice(p.listPrice);
            const safeName = p.name.replace(/'/g, "\\'");
            const filterArg = JSON.stringify(s.filterAction || {type:'all'}).replace(/"/g, '&quot;');
            const sizesLbl = (p.sizes && p.sizes.length) ? `${p.sizes[0]}–${p.sizes[p.sizes.length - 1]}` : 'Consultar';

            const cols = p.colors || [];
            const activeCol = (state.heroSelectedColor[p.id] && cols.includes(state.heroSelectedColor[p.id]))
                ? state.heroSelectedColor[p.id]
                : (cols[0] || '');
            const galleryIdx = Number.isInteger(state.heroGalleryIdx[p.id]) ? state.heroGalleryIdx[p.id] : 0;
            const heroImgSrc = (p.images && p.images[galleryIdx])
                || (activeCol && p.colorImages && p.colorImages[activeCol])
                || (p.images && p.images[0])
                || '';
            const safeDesc = (p.desc || '').trim() || `Modelo ${p.category || 'Oficial'} disponible con envío a todo el país y cambio gratis.`;

            box.innerHTML = `
                <div class="lg:col-span-6 space-y-4 hero-fade order-2 lg:order-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-amberGold/15 border border-amberGold/50 text-amberBright text-[10px] font-bold uppercase tracking-[0.2em]">${s.catLabel}</span>
                        <span class="px-2.5 py-1 rounded-full bg-pureBlack/80 border border-pantherBorder text-zinc-300 text-[9px] font-bold uppercase tracking-widest">${s.badge}</span>
                        ${s.isAuto ? '<span class="px-2 py-0.5 rounded-full bg-emeraldDeal/15 border border-emeraldDeal/35 text-emeraldDeal text-[9px] font-bold uppercase tracking-wider">Rotativo</span>' : ''}
                    </div>
                    <h1 class="font-brand font-bold italic text-3xl sm:text-5xl lg:text-6xl text-white uppercase leading-[1.02]">${p.name}</h1>
                    <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed max-w-xl line-clamp-3">${safeDesc}</p>
                    ${cols.length ? `
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Colores:</span>
                        ${cols.slice(0, 6).map((c) => {
                            const isAct = c === activeCol;
                            return `<button type="button" onclick="selectHeroColor('${p.id}', '${c.replace(/'/g, "\\'")}')" title="${c}" class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full border text-[10px] font-semibold transition ${isAct ? 'border-amberGold bg-amberGold/15 text-amberBright' : 'border-pantherBorder bg-pureBlack/70 text-zinc-300 hover:border-white/40'}"><span class="w-3 h-3 rounded-full border border-white/30" style="background:${getProductColorHex(p, c)}"></span><span>${c}</span></button>`;
                        }).join('')}
                    </div>` : ''}
                    <div class="grid grid-cols-2 gap-2.5 max-w-md">
                        <div class="p-3 rounded-2xl bg-emeraldDeal/10 border border-emeraldDeal/40">
                            <p class="text-[9px] font-bold uppercase text-emeraldDeal">${CFG.transferPct || 15}% OFF Transferencia</p>
                            <p class="font-display font-bold text-xl sm:text-2xl text-white mt-0.5">${formatARS(trPrice)}</p>
                        </div>
                        <div class="p-3 rounded-2xl bg-mpBlue/10 border border-mpBlue/40">
                            <p class="text-[9px] font-bold uppercase text-mpBlue">Lista / Mercado Pago</p>
                            <p class="font-display font-bold text-base text-zinc-200 mt-0.5">${formatARS(p.listPrice)}</p>
                            <p class="text-[10px] text-amberBright font-semibold">${CFG.cuotas || 6} cuotas s/i de ${formatARS(cuota)}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <button onclick="openProductModal('${p.id}')" class="px-5 py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.16em]">Ver Detalle</button>
                        <button onclick="navigateToCatalog(${filterArg})" class="px-4 py-3 rounded-full bg-pantherCard hover:bg-pantherSurface border border-pantherBorder hover:border-amberGold text-white font-semibold text-xs uppercase tracking-[0.14em]">Ver Categoría</button>
                        <button onclick="quickAddToCart('${p.id}')" class="px-4 py-3 rounded-full bg-pureBlack hover:bg-emeraldDeal hover:text-pureBlack border border-emeraldDeal/50 text-emeraldDeal font-bold text-xs uppercase">+ Agregar</button>
                    </div>
                </div>
                <div class="lg:col-span-6 relative flex items-center justify-center hero-fade order-1 lg:order-2">
                    <div class="absolute w-64 h-64 rounded-full bg-amberGold/15 blur-3xl pointer-events-none"></div>
                    <div onclick="openProductModal('${p.id}')" class="relative w-full max-w-[400px] lg:max-w-[430px] rounded-2xl overflow-hidden bg-pantherCard border border-amberGold/40 hover:border-amberBright shadow-2xl cursor-pointer group flex flex-col transition-colors">
                        <div class="relative w-full h-[260px] sm:h-[300px] lg:h-[320px] bg-pureBlack overflow-hidden">
                            <img src="${heroImgSrc}" alt="${p.name}" onerror="handleImgError(this, '${safeName}', '${p.category}', '${p.type}')" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            <div class="svg-fallback hidden absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-pantherCard to-pureBlack"></div>
                        </div>
                        <div class="bg-pureBlack/95 border-t border-pantherBorder px-4 py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[9px] font-bold uppercase text-amberBright">Categoría / Spec</p>
                                <p class="text-xs font-semibold text-white truncate">${s.techHighlight || p.category}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-[9px] uppercase text-zinc-400">Talles</p>
                                <p class="text-[11px] font-bold text-white">${sizesLbl}</p>
                            </div>
                        </div>
                    </div>
                </div>`;
        }

        function renderFooterInstagramWidget() {
            const box = document.getElementById('footer-ig-grid');
            if (!box) return;
            const tiles = [];
            const seen = new Set();

            PRODUCTS.forEach((p) => {
                (p.images || []).forEach((src) => {
                    if (!src || seen.has(src) || tiles.length >= 6) return;
                    seen.add(src);
                    tiles.push({
                        src,
                        title: p.name,
                        label: formatARS(getTransferPrice(p.listPrice)),
                        productId: p.id,
                    });
                });
            });

            REELS.forEach((r) => {
                if (!r.img || seen.has(r.img) || tiles.length >= 6) return;
                seen.add(r.img);
                const p = PRODUCTS.find(x => x.id === r.productId);
                tiles.push({
                    src: r.img,
                    title: p ? p.name : 'Reel Oficial',
                    label: '▶ Reel 9:16',
                    productId: r.productId,
                });
            });

            const promoCards = [
                { badge: 'NUEVOS INGRESOS', sub: `@${IG_HANDLE}` },
                { badge: `${CFG.transferPct || 15}% OFF TRANSF.`, sub: 'En toda la tienda' },
                { badge: `${CFG.cuotas || 6} CUOTAS S/I`, sub: 'Mercado Pago' },
                { badge: 'ENVÍOS 24/48HS', sub: 'Bahía Blanca y País' },
                { badge: 'CAMBIO GRATIS', sub: 'Primer cambio 30 días' },
                { badge: 'CALIDAD ELITE', sub: 'Botines & Ropa Pro' },
            ];

            let cardsHtml = tiles.map((t) => `
                <div onclick="openProductModal('${t.productId}')" class="group relative aspect-square rounded-2xl overflow-hidden bg-pureBlack border border-pantherBorder hover:border-[#ee2a7b] cursor-pointer transition-all">
                    <img src="${t.src}" alt="${t.title}" loading="lazy" decoding="async" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/25 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-2.5">
                        <span class="text-[9px] font-bold uppercase text-amberBright truncate">${t.label}</span>
                        <span class="text-[11px] font-brand font-bold italic text-white truncate uppercase">${t.title}</span>
                    </div>
                    <span class="absolute top-2 right-2 w-6 h-6 rounded-full bg-black/75 border border-white/20 flex items-center justify-center text-white text-[10px]">
                        <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm8.75 3.5a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5zM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10z"/></svg>
                    </span>
                </div>`).join('');

            while (tiles.length < 6) {
                const pm = promoCards[tiles.length % promoCards.length];
                tiles.push(pm);
                cardsHtml += `
                    <a href="${IG_URL}" target="_blank" rel="noopener noreferrer" class="group relative aspect-square rounded-2xl overflow-hidden bg-gradient-to-br from-pantherSurface via-pureBlack to-pantherDark border border-pantherBorder hover:border-[#ee2a7b] p-3 flex flex-col items-center justify-center text-center transition-all">
                        <span class="px-2 py-0.5 rounded-full bg-gradient-to-r from-[#f9ce34]/20 to-[#ee2a7b]/25 border border-[#ee2a7b]/40 text-pink-200 text-[9px] font-bold uppercase tracking-wider mb-1.5">${pm.badge}</span>
                        <p class="text-[11px] font-semibold text-zinc-300 group-hover:text-white transition truncate max-w-full">${pm.sub}</p>
                        <span class="mt-2 text-[9px] font-bold uppercase text-amberBright group-hover:underline">Ver Instagram →</span>
                    </a>`;
            }

            box.innerHTML = cardsHtml;
        }
        function renderHeroTabs() {
            const box = document.getElementById('hero-category-tabs');
            if (!box || !HERO_SLIDES.length) return;
            if (HERO_SLIDES.length === 1) {
                const s = HERO_SLIDES[0];
                const p = PRODUCTS.find(x => x.id === s.productId);
                const imgs = (p && Array.isArray(p.images)) ? p.images : [];
                if (imgs.length > 1) {
                    const activeG = Number.isInteger(state.heroGalleryIdx[p.id]) ? state.heroGalleryIdx[p.id] : 0;
                    box.innerHTML = imgs.slice(0, 6).map((src, idx) => {
                        const act = idx === activeG;
                        return `<button onclick="goToHeroGallery('${p.id}', ${idx})" class="flex items-center gap-2 min-w-[140px] flex-1 text-left p-2 rounded-xl border transition-all ${act ? 'bg-amberGold/15 border-amberGold text-white' : 'bg-pantherCard/50 border-pantherBorder/60 text-zinc-400 hover:text-zinc-200'}"><img src="${src}" alt="${p.name} vista ${idx + 1}" class="w-8 h-8 rounded-lg object-cover bg-pureBlack shrink-0"><div class="min-w-0"><span class="font-mono text-[9px] font-bold ${act ? 'text-amberBright' : 'text-zinc-500'}">${String(idx + 1).padStart(2, '0')}</span><p class="text-[10px] font-bold truncate">${s.shortCat} · Vista ${idx + 1}</p></div></button>`;
                    }).join('');
                    return;
                }
            }
            box.innerHTML = HERO_SLIDES.map((s, idx) => {
                const act = idx === state.heroSlideIdx;
                return `<button onclick="goToHeroSlide(${idx})" class="min-w-[138px] flex-1 text-left p-2 rounded-xl border transition-all ${act ? 'bg-amberGold/15 border-amberGold text-white' : 'bg-pantherCard/50 border-pantherBorder/60 text-zinc-400 hover:text-zinc-200'}"><span class="font-mono text-[9px] font-bold ${act ? 'text-amberBright' : 'text-zinc-500'}">${s.num}</span><p class="text-[10px] font-bold truncate">${s.shortCat}</p></button>`;
            }).join('');
        }
        function startHeroAutoplay() {
            clearInterval(state.heroTimer); state.heroProgress = 0;
            const bar = document.getElementById('hero-progress-bar'); if (bar) bar.style.width = '0%';
            const stepDivisor = Math.max(3, Number(SLIDER_SETTINGS.intervalSec || 5)) * 10;
            state.heroTimer = setInterval(() => {
                const totalSteps = getHeroTotalSteps();
                if (state.heroPaused || totalSteps < 2) return;
                state.heroProgress += 100 / stepDivisor;
                if (bar) bar.style.width = `${Math.min(100, state.heroProgress)}%`;
                if (state.heroProgress >= 100) nextHeroSlide();
            }, 100);
        }
        function pauseHeroSlider() { state.heroPaused = true; }
        function resumeHeroSlider() { state.heroPaused = false; }
        function goToHeroSlide(i) { state.heroSlideIdx = i; renderHeroSlide(); renderHeroTabs(); startHeroAutoplay(); }
        function nextHeroSlide() {
            if (HERO_SLIDES.length > 1) {
                goToHeroSlide((state.heroSlideIdx + 1) % HERO_SLIDES.length);
            } else if (HERO_SLIDES.length === 1) {
                const p = PRODUCTS.find(x => x.id === HERO_SLIDES[0].productId);
                const total = (p && Array.isArray(p.images)) ? p.images.length : 1;
                if (total > 1) {
                    const cur = Number.isInteger(state.heroGalleryIdx[p.id]) ? state.heroGalleryIdx[p.id] : 0;
                    goToHeroGallery(p.id, (cur + 1) % total);
                }
            }
        }
        function prevHeroSlide() {
            if (HERO_SLIDES.length > 1) {
                goToHeroSlide((state.heroSlideIdx - 1 + HERO_SLIDES.length) % HERO_SLIDES.length);
            } else if (HERO_SLIDES.length === 1) {
                const p = PRODUCTS.find(x => x.id === HERO_SLIDES[0].productId);
                const total = (p && Array.isArray(p.images)) ? p.images.length : 1;
                if (total > 1) {
                    const cur = Number.isInteger(state.heroGalleryIdx[p.id]) ? state.heroGalleryIdx[p.id] : 0;
                    goToHeroGallery(p.id, (cur - 1 + total) % total);
                }
            }
        }

        // ==========================================
        // SLIDERS ORDENADOS POR CATEGORÍA (6 PRODUCTOS + ROTATIVO)
        // ==========================================
        const MAX_SLIDER_PRODUCTS = 6;
        const SLIDER_CARD_CLASS = 'snap-start shrink-0 w-[calc((100%-0.75rem)/2)] md:w-[calc((100%-1.5rem)/3)] lg:w-[calc((100%-3.75rem)/6)]';

        function getOrderedShowcaseGroups() {
            if (!PRODUCTS.length) return [];
            const map = new Map();

            CATEGORIES_ORDERED.forEach((cat) => {
                const key = 'cat_' + String(cat.id);
                map.set(key, {
                    key,
                    catId: Number(cat.id),
                    name: cat.nombre,
                    type: cat.tipo || 'botines',
                    desc: cat.descripcion || '',
                    items: [],
                });
            });

            PRODUCTS.forEach((prod) => {
                const cid = Number(prod.categoryId || 0);
                let key = cid > 0 ? ('cat_' + cid) : '';
                if (!key || !map.has(key)) {
                    const pType = prod.type === 'ropa' ? 'ropa' : 'botines';
                    key = 'fallback_' + pType;
                    if (!map.has(key)) {
                        map.set(key, {
                            key,
                            catId: 0,
                            name: prod.category || (pType === 'ropa' ? 'Ropa Deportiva' : 'Botines Destacados'),
                            type: pType,
                            desc: '',
                            items: [],
                        });
                    }
                }
                map.get(key).items.push(prod);
            });

            const ordered = [...map.values()].filter(g => g.items.length > 0);
            ordered.forEach((group, idx) => {
                group.items.sort((a, b) => {
                    const fa = a.isFeatured ? 1 : 0;
                    const fb = b.isFeatured ? 1 : 0;
                    if (fa !== fb) return fb - fa;
                    return Number(b.dbId || 0) - Number(a.dbId || 0);
                });
                if (state.showcaseOffsets[group.key] === undefined) {
                    state.showcaseOffsets[group.key] = (SLIDER_SETTINGS.rotateProducts && group.items.length > 1)
                        ? ((state.showcaseRotSeed + idx) % group.items.length)
                        : 0;
                }
            });

            return ordered;
        }

        function getSliderWindowItems(group) {
            const list = group.items || [];
            if (!list.length) return [];
            if (list.length === 1) return [list[0]];
            const offset = ((state.showcaseOffsets[group.key] || 0) % list.length + list.length) % list.length;
            const rotated = [...list.slice(offset), ...list.slice(0, offset)];
            return rotated.slice(0, MAX_SLIDER_PRODUCTS);
        }

        function initCategorySliders() {
            const sec = document.getElementById('category-sliders-section');
            if (!sec) return;
            if (SLIDER_SETTINGS.showCategorySliders === false || !PRODUCTS.length) {
                sec.classList.add('hidden');
                return;
            }
            sec.classList.remove('hidden');
            renderCategoryShowcase();
            updateShowcaseAutoplayUI();
            startShowcaseAutoplay();
        }

        function renderShowcaseTrackContent(group, rowKey, animate = false) {
            const track = document.getElementById(`showcase-track-${rowKey}`);
            if (!track) return;
            const visibleItems = getSliderWindowItems(group);
            track.innerHTML = visibleItems.map(prod => buildProductCardHTML(prod, {
                compact: true,
                withCatalogIds: false,
                extraClass: SLIDER_CARD_CLASS + (animate ? ' hero-fade' : ''),
            })).join('');
            track.scrollLeft = 0;
        }

        function refreshShowcaseTracksOnly() {
            const groups = getOrderedShowcaseGroups();
            groups.forEach((g, idx) => {
                renderShowcaseTrackContent(g, 'row_' + (idx + 1), false);
            });
        }

        function renderCategoryShowcase() {
            const pillsBox = document.getElementById('showcase-cat-pills');
            const listBox = document.getElementById('category-sliders-list');
            if (!pillsBox || !listBox) return;

            const groups = getOrderedShowcaseGroups();
            if (!groups.length) {
                listBox.innerHTML = '';
                pillsBox.innerHTML = '';
                return;
            }

            if (state.showcaseActiveCat !== 'Todas' && !groups.some(g => g.name === state.showcaseActiveCat)) {
                state.showcaseActiveCat = 'Todas';
            }

            pillsBox.innerHTML = `
                <button type="button" onclick="selectShowcaseCategory('Todas')" class="shrink-0 px-3.5 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider transition ${state.showcaseActiveCat === 'Todas' ? 'bg-amberGold text-pureBlack shadow' : 'bg-pantherCard border border-pantherBorder text-zinc-300 hover:border-amberGold/60'}">
                    Todas en Orden (${groups.length})
                </button>
                ${groups.map((g, i) => `
                    <button type="button" onclick="selectShowcaseCategory('${g.name.replace(/'/g, "\\'")}')" class="shrink-0 px-3.5 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider transition ${state.showcaseActiveCat === g.name ? 'bg-amberGold text-pureBlack shadow' : 'bg-pantherCard border border-pantherBorder text-zinc-300 hover:border-amberGold/60'}">
                        <span class="font-mono opacity-75 mr-1">${String(i + 1).padStart(2, '0')}</span>${g.name} (${g.items.length})
                    </button>
                `).join('')}`;

            const visibleGroups = state.showcaseActiveCat === 'Todas'
                ? groups
                : groups.filter(g => g.name === state.showcaseActiveCat);

            listBox.innerHTML = visibleGroups.map((g) => {
                const orderIdx = groups.findIndex(x => x.key === g.key) + 1;
                const rowKey = 'row_' + orderIdx;
                const safeKey = g.key.replace(/'/g, "\\'");
                const navParam = g.catId > 0
                    ? `{type: '${g.type}', category: '${g.name.replace(/'/g, "\\'")}'}`
                    : `{type: '${g.type}'}`;
                const windowItems = getSliderWindowItems(g);
                const countLabel = g.items.length > MAX_SLIDER_PRODUCTS
                    ? `Mostrando ${windowItems.length} de ${g.items.length} · Cambio automático`
                    : `${g.items.length} ${g.items.length === 1 ? 'producto' : 'productos · Rotativo'}`;
                return `
                    <div class="bg-pantherDark/55 border border-pantherBorder rounded-2xl sm:rounded-3xl p-3 sm:p-4 space-y-3" data-showcase-row="${rowKey}" data-group-key="${g.key}" onmouseenter="state.showcaseHoveredRow['${safeKey}']=true" onmouseleave="state.showcaseHoveredRow['${safeKey}']=false">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-8 h-8 rounded-xl bg-amberGold/15 border border-amberGold/40 flex items-center justify-center font-mono font-bold text-xs text-amberBright shrink-0">${String(orderIdx).padStart(2, '0')}</span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="px-1.5 py-0.5 rounded bg-pureBlack border border-pantherBorder text-[9px] font-bold uppercase text-amberGold">${g.type === 'ropa' ? 'Indumentaria' : 'Botines'}</span>
                                        <span class="text-[11px] text-zinc-400">${countLabel}</span>
                                    </div>
                                    <h3 class="font-brand font-bold italic text-lg sm:text-2xl text-white uppercase truncate">${g.name}</h3>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" onclick="stepCategorySlider('${safeKey}', '${rowKey}', -1)" class="w-8 h-8 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-zinc-200 hover:text-amberBright flex items-center justify-center transition" aria-label="Anterior">‹</button>
                                <button type="button" onclick="stepCategorySlider('${safeKey}', '${rowKey}', 1)" class="w-8 h-8 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-zinc-200 hover:text-amberBright flex items-center justify-center transition" aria-label="Siguiente">›</button>
                                <button type="button" onclick="navigateToCatalog(${navParam})" class="px-3 py-1.5 rounded-full bg-pantherCard hover:bg-amberGold hover:text-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-bold uppercase tracking-wider text-amberBright transition">Ver todo →</button>
                            </div>
                        </div>
                        <div id="showcase-track-${rowKey}" class="showcase-slider-track flex gap-3 overflow-x-auto snap-x snap-mandatory no-scrollbar scroll-smooth pb-1">
                            ${windowItems.map(prod => buildProductCardHTML(prod, {
                                compact: true,
                                withCatalogIds: false,
                                extraClass: SLIDER_CARD_CLASS,
                            })).join('')}
                        </div>
                    </div>`;
            }).join('');
        }

        function selectShowcaseCategory(catName) {
            state.showcaseActiveCat = catName;
            renderCategoryShowcase();
        }

        function stepCategorySlider(groupKey, rowKey, dir) {
            const groups = getOrderedShowcaseGroups();
            const group = groups.find(g => g.key === groupKey);
            const track = document.getElementById(`showcase-track-${rowKey}`);
            if (!group || !track) return;

            const canScrollHoriz = track.scrollWidth > track.clientWidth + 16;
            if (canScrollHoriz) {
                const atStart = track.scrollLeft <= 12;
                const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 16;
                if ((dir > 0 && !atEnd) || (dir < 0 && !atStart)) {
                    const step = Math.max(220, Math.round(track.clientWidth * 0.72));
                    track.scrollBy({ left: dir * step, behavior: 'smooth' });
                    return;
                }
            }

            if (group.items.length >= 2) {
                const cur = Number(state.showcaseOffsets[groupKey] || 0);
                state.showcaseOffsets[groupKey] = (cur + dir + group.items.length) % group.items.length;
                renderShowcaseTrackContent(group, rowKey, true);
            }
        }

        function rotateShowcaseOrder() {
            const groups = getOrderedShowcaseGroups();
            groups.forEach((g) => {
                if (g.items.length >= 2) {
                    const cur = Number(state.showcaseOffsets[g.key] || 0);
                    state.showcaseOffsets[g.key] = (cur + 1) % g.items.length;
                }
            });
            if (HERO_SLIDES.length > 1) {
                nextHeroSlide();
            }
            renderCategoryShowcase();
            showToast('Productos cambiados en cada categoría');
        }

        function updateShowcaseAutoplayUI() {
            const btn = document.getElementById('showcase-autoplay-btn');
            const pill = document.getElementById('showcase-rotate-pill');
            if (btn) {
                btn.textContent = state.showcaseAutoRotate ? '⏸ Pausar Rotación' : '▶ Reanudar Rotación';
            }
            if (pill) {
                pill.textContent = state.showcaseAutoRotate ? '🔄 Rotación Automática' : '⏸ Rotación Pausada';
            }
        }

        function toggleShowcaseAutoplay() {
            state.showcaseAutoRotate = !state.showcaseAutoRotate;
            updateShowcaseAutoplayUI();
            startShowcaseAutoplay();
        }

        function startShowcaseAutoplay() {
            clearInterval(state.showcaseTimer);
            if (!state.showcaseAutoRotate) return;
            const ms = Math.max(3, Number(SLIDER_SETTINGS.intervalSec || 5)) * 1000;
            state.showcaseTimer = setInterval(() => {
                if (state.showcasePaused || !state.showcaseAutoRotate) return;
                const groups = getOrderedShowcaseGroups();
                document.querySelectorAll('[data-showcase-row]').forEach((rowEl) => {
                    const rowKey = rowEl.getAttribute('data-showcase-row');
                    const groupKey = rowEl.getAttribute('data-group-key');
                    if (!groupKey || state.showcaseHoveredRow[groupKey]) return;
                    const group = groups.find(g => g.key === groupKey);
                    if (!group || group.items.length < 2) return;
                    stepCategorySlider(groupKey, rowKey, 1);
                });
            }, ms);
        }

        // ==========================================
        // REELS 9:16
        // ==========================================
        function scrollReels(px) { document.getElementById('reels-carousel').scrollBy({ left: px, behavior: 'smooth' }); }
        function renderReelFilterTabs() {
            document.getElementById('reel-filter-tabs').innerHTML = REEL_FILTERS.map(f => `
                <button onclick="state.reelFilter='${f.replace(/'/g, "\\'")}'; renderReelFilterTabs(); renderReels();" class="shrink-0 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider transition ${state.reelFilter === f ? 'bg-amberGold text-pureBlack' : 'bg-pantherCard text-zinc-400 border border-pantherBorder hover:text-white'}">${f}</button>
            `).join('');
        }
        function renderReels() {
            const box = document.getElementById('reels-carousel');
            const list = state.reelFilter === 'Todos' ? REELS : REELS.filter(r => r.category === state.reelFilter);
            if (!list.length) {
                box.innerHTML = `<div class="w-full py-10 px-4 rounded-2xl bg-pantherCard/50 border border-pantherBorder text-center text-xs text-zinc-400">Todavía no hay Reels 9:16 publicados. Podés agregarlos desde el Panel Admin.</div>`;
                return;
            }
            box.innerHTML = list.map(r => {
                const idx = REELS.findIndex(x => x.id === r.id);
                const p = PRODUCTS.find(x => x.id === r.productId);
                if (!p) return '';
                const bgSrc = r.img || (p.images && p.images[0]) || '';
                const mediaHtml = bgSrc
                    ? `<img src="${bgSrc}" loading="lazy" decoding="async" alt="${p.name}" onerror="this.style.opacity='0.2'" class="reel-bg-img absolute inset-0 w-full h-full object-cover">`
                    : (r.video ? `<video src="${r.video}#t=0.2" muted playsinline preload="metadata" class="reel-bg-img absolute inset-0 w-full h-full object-cover"></video>` : '');
                return `
                    <article onclick="openReelModal(${idx})" class="reel-card snap-start shrink-0 w-[62vw] sm:w-[220px] lg:w-[230px] aspect-[9/16] relative rounded-2xl overflow-hidden bg-pantherCard border border-pantherBorder hover:border-amberGold/70 cursor-pointer group">
                        ${mediaHtml}
                        <div class="absolute inset-0 bg-gradient-to-b from-black/65 via-transparent to-black/92"></div>
                        <div class="relative z-10 p-3 flex items-center justify-between gap-1">
                            <span class="px-2 py-0.5 rounded bg-black/65 border border-white/15 text-[8px] font-bold uppercase text-amberBright truncate">${r.category}</span>
                            <div class="flex items-center gap-1 shrink-0">
                                ${r.video ? '<span class="px-1.5 py-0.5 rounded bg-emeraldDeal text-pureBlack text-[8px] font-extrabold uppercase">VIDEO</span>' : ''}
                                <span class="px-1.5 py-0.5 rounded bg-black/65 text-[9px] text-white">${r.duration}</span>
                            </div>
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-11 h-11 rounded-full bg-black/55 border border-white/25 flex items-center justify-center text-white group-hover:scale-110 group-hover:bg-amberGold group-hover:text-pureBlack transition-all">▶</div>
                        </div>
                        <div class="absolute inset-x-0 bottom-0 z-10 p-2.5">
                            <div class="flex items-center gap-3 text-[10px] text-zinc-300 mb-1.5"><span>▶ ${r.views}</span><span class="text-amberBright">♥ ${r.likes}</span></div>
                            <div class="glass-card border border-white/15 rounded-xl p-2">
                                <p class="font-brand font-bold italic text-xs text-white truncate uppercase">${p.name}</p>
                                <div class="flex items-center justify-between mt-0.5"><span class="font-display font-bold text-xs text-emeraldDeal">${formatARS(getTransferPrice(p.listPrice))}</span><span class="text-[9px] font-bold uppercase text-amberBright underline">Pantalla Completa</span></div>
                            </div>
                        </div>
                    </article>`;
            }).join('');
        }

        function openReelModal(idx) {
            if (!REELS[idx]) return;
            state.activeReelIdx = idx;
            state.reelPlaying = true;
            const r = REELS[idx];
            const p = PRODUCTS.find(x => x.id === r.productId);
            state.reelSelectedSize = (p && p.sizes && p.sizes.length) ? p.sizes[0] : '';
            toggleReelComments(false);
            const modal = document.getElementById('reel-modal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            updateReelModalContent();
            startReelTimer();

            fetch('?c=Home&a=reel_view', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reelId: r.dbId })
            }).then(res => res.json()).then(d => {
                if (d.views) { r.views = d.views; renderReels(); }
            }).catch(() => {});

            try { if (modal.requestFullscreen && !document.fullscreenElement) modal.requestFullscreen().catch(() => {}); } catch (e) {}
        }
        function toggleNativeFullscreen() {
            const modal = document.getElementById('reel-modal');
            try {
                if (!document.fullscreenElement && modal.requestFullscreen) modal.requestFullscreen().catch(() => {});
                else if (document.fullscreenElement && document.exitFullscreen) document.exitFullscreen().catch(() => {});
            } catch (e) {}
        }
        function closeReelModal() {
            clearInterval(state.reelTimer);
            const vid = document.getElementById('reel-modal-video');
            if (vid) { vid.pause(); vid.src = ''; }
            toggleReelComments(false);
            try { if (document.fullscreenElement && document.exitFullscreen) document.exitFullscreen().catch(() => {}); } catch (e) {}
            document.getElementById('reel-modal').classList.add('hidden');
            document.body.style.overflow = '';
        }
        function updateReelModalContent() {
            const r = REELS[state.activeReelIdx];
            if (!r) return;
            const p = PRODUCTS.find(x => x.id === r.productId);
            if (!p) return;

            const imgEl = document.getElementById('reel-modal-img');
            const vidEl = document.getElementById('reel-modal-video');
            if (r.video) {
                imgEl.classList.add('hidden');
                vidEl.classList.remove('hidden');
                vidEl.src = r.video;
                vidEl.muted = state.reelMuted;
                vidEl.playbackRate = state.reelSpeed;
                if (state.reelPlaying) vidEl.play().catch(() => {});
            } else {
                vidEl.classList.add('hidden');
                vidEl.pause();
                imgEl.classList.remove('hidden');
                imgEl.src = r.img;
            }

            document.getElementById('reel-modal-duration').textContent = `${r.category} · ${r.duration} · ${r.views}`;
            document.getElementById('reel-modal-likes').textContent = r.likes;
            document.getElementById('reel-comments-count').textContent = (r.comments || []).length;
            document.getElementById('reel-modal-badge').textContent = (p.badges && p.badges[0]) || p.category;
            document.getElementById('reel-modal-title').textContent = p.name;
            document.getElementById('reel-modal-price').textContent = formatARS(getTransferPrice(p.listPrice));
            document.getElementById('reel-speed-btn').textContent = `${state.reelSpeed}x`;

            const likeSvg = document.getElementById('reel-like-svg');
            likeSvg.setAttribute('fill', r.liked ? '#FFB800' : 'none');
            likeSvg.setAttribute('stroke', r.liked ? '#FFB800' : 'currentColor');

            const saved = state.wishlist.includes(p.id);
            const saveSvg = document.getElementById('reel-save-svg');
            saveSvg.setAttribute('fill', saved ? '#FFB800' : 'none');
            saveSvg.setAttribute('stroke', saved ? '#FFB800' : 'currentColor');

            const sizes = p.sizes || [];
            if (sizes.length && !sizes.includes(state.reelSelectedSize)) state.reelSelectedSize = sizes[0];
            document.getElementById('reel-modal-sizes').innerHTML = sizes.map(s => `
                <button onclick="state.reelSelectedSize='${s}'; updateReelModalContent();" class="px-2.5 py-1 rounded-lg text-[10px] font-bold border ${state.reelSelectedSize === s ? 'bg-amberGold text-pureBlack border-amberGold' : 'bg-pureBlack/75 text-zinc-300 border-white/15'}">${s}</button>
            `).join('');

            document.getElementById('reel-progress-bars').innerHTML = REELS.map((_, i) => `
                <button onclick="jumpToReel(${i})" class="flex-1 h-1.5 py-0.5 flex items-center cursor-pointer">
                    <span class="w-full h-1 bg-white/25 rounded-full overflow-hidden block"><span id="reel-bar-${i}" class="block h-full bg-amberBright transition-all duration-100" style="width: ${i < state.activeReelIdx ? '100%' : '0%'}"></span></span>
                </button>
            `).join('');
            renderReelComments();
        }
        function jumpToReel(i) { state.activeReelIdx = i; updateReelModalContent(); startReelTimer(); }
        function startReelTimer() {
            clearInterval(state.reelTimer); state.reelProgress = 0; updatePlayPauseIcons();
            const vid = document.getElementById('reel-modal-video');
            if (vid) {
                vid.loop = REELS.length <= 1;
                vid.onended = () => { if (state.reelPlaying && REELS.length > 1) nextReel(); };
            }
            state.reelTimer = setInterval(() => {
                if (!state.reelPlaying || !REELS.length) return;
                if (vid && !vid.classList.contains('hidden')) {
                    if (vid.duration && Number.isFinite(vid.duration) && vid.duration > 0) {
                        state.reelProgress = (vid.currentTime / vid.duration) * 100;
                    }
                } else {
                    state.reelProgress += (100 / 60) * state.reelSpeed;
                }
                const bar = document.getElementById(`reel-bar-${state.activeReelIdx}`);
                if (bar) bar.style.width = `${Math.min(100, state.reelProgress)}%`;
                if (state.reelProgress >= 100 && (!vid || vid.classList.contains('hidden'))) nextReel();
            }, 100);
        }
        function cycleReelSpeed() {
            const sp = [1, 1.5, 2]; state.reelSpeed = sp[(sp.indexOf(state.reelSpeed) + 1) % sp.length];
            document.getElementById('reel-speed-btn').textContent = `${state.reelSpeed}x`;
            const vid = document.getElementById('reel-modal-video'); if (vid) vid.playbackRate = state.reelSpeed;
        }
        function toggleReelMute() {
            state.reelMuted = !state.reelMuted;
            document.getElementById('reel-eq-bars').classList.toggle('hidden', state.reelMuted);
            document.getElementById('reel-muted-icon').classList.toggle('hidden', !state.reelMuted);
            const vid = document.getElementById('reel-modal-video'); if (vid) vid.muted = state.reelMuted;
        }
        function toggleReelPlay() {
            state.reelPlaying = !state.reelPlaying; updatePlayPauseIcons();
            document.getElementById('reel-modal-img').style.animationPlayState = state.reelPlaying ? 'running' : 'paused';
            const vid = document.getElementById('reel-modal-video'); if (vid && !vid.classList.contains('hidden')) { state.reelPlaying ? vid.play().catch(()=>{}) : vid.pause(); }
        }
        function updatePlayPauseIcons() { document.getElementById('reel-pause-icon').classList.toggle('hidden', !state.reelPlaying); document.getElementById('reel-play-icon').classList.toggle('hidden', state.reelPlaying); }
        function nextReel() { if (REELS.length) { state.activeReelIdx = (state.activeReelIdx + 1) % REELS.length; updateReelModalContent(); startReelTimer(); } }
        function prevReel() { if (REELS.length) { state.activeReelIdx = (state.activeReelIdx - 1 + REELS.length) % REELS.length; updateReelModalContent(); startReelTimer(); } }
        function triggerDoubleTapLike() {
            const r = REELS[state.activeReelIdx]; if (!r) return;
            if (!r.liked) { toggleReelLike(); }
            const pop = document.getElementById('reel-heart-pop'); pop.classList.remove('hidden'); setTimeout(() => pop.classList.add('hidden'), 800);
        }
        function toggleReelLike() {
            const r = REELS[state.activeReelIdx]; if (!r) return;
            r.liked = !r.liked; const delta = r.liked ? 1 : -1;
            r.likes = Math.max(0, r.likes + delta);
            updateReelModalContent(); renderReels();
            fetch('?c=Home&a=reel_like', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reelId: r.dbId, delta })
            }).then(res => res.json()).then(d => { if (typeof d.likes === 'number') { r.likes = d.likes; updateReelModalContent(); renderReels(); } }).catch(() => {});
        }
        function saveReelProductToWishlist() { const r = REELS[state.activeReelIdx]; if (r) { toggleWishlist(r.productId); updateReelModalContent(); } }
        function shareCurrentReelProduct() { const r = REELS[state.activeReelIdx]; if (r) openShareModal(r.productId); }
        function toggleReelComments(force) {
            const d = document.getElementById('reel-comments-drawer');
            const open = typeof force === 'boolean' ? force : d.classList.contains('translate-y-full');
            d.classList.toggle('translate-y-full', !open);
            state.reelPlaying = !open; updatePlayPauseIcons();
        }
        function renderReelComments() {
            const r = REELS[state.activeReelIdx];
            const list = (r && r.comments) || [];
            document.getElementById('reel-comments-list').innerHTML = !list.length
                ? `<p class="text-center text-zinc-500 py-8">Sé el primero en comentar este Reel.</p>`
                : list.map(c => `<div class="p-2.5 rounded-xl bg-pantherCard border border-pantherBorder"><div class="flex justify-between mb-1"><span class="font-bold text-white">${c.user}</span><span class="text-[10px] text-zinc-500">${c.time}</span></div><p class="text-zinc-300">${c.text}</p></div>`).join('');
        }
        function submitReelComment(e) {
            e.preventDefault();
            const r = REELS[state.activeReelIdx]; if (!r) return;
            const inp = document.getElementById('reel-comment-input'); const t = inp.value.trim(); if (!t) return;
            fetch('?c=Home&a=reel_comment', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reelId: r.dbId, user: 'Cliente', text: t })
            }).then(res => res.json()).then(d => {
                if (d.success && d.comment) {
                    r.comments = r.comments || [];
                    r.comments.unshift(d.comment);
                    inp.value = ''; updateReelModalContent(); showToast('Comentario publicado');
                }
            }).catch(() => {});
        }
        function addFromReelToCart() {
            const r = REELS[state.activeReelIdx]; if (!r) return;
            const p = PRODUCTS.find(x => x.id === r.productId); if (!p) return;
            const color = (p.colors && p.colors[0]) || 'Único';
            addItemToCart(p, color, state.reelSelectedSize || (p.sizes && p.sizes[0]) || 'Único', 1);
        }
        function openProductFromReel() {
            const r = REELS[state.activeReelIdx]; if (!r) return;
            closeReelModal(); openProductModal(r.productId);
        }

        // ==========================================
        // NAVEGACIÓN, FILTROS & CATÁLOGO
        // ==========================================
        function openMobileMenu() { document.getElementById('mobile-menu-backdrop').classList.remove('hidden'); document.getElementById('mobile-menu-drawer').classList.remove('-translate-x-full'); }
        function closeMobileMenu() { document.getElementById('mobile-menu-backdrop').classList.add('hidden'); document.getElementById('mobile-menu-drawer').classList.add('-translate-x-full'); }
        function toggleAccordion(id) { document.getElementById(id).classList.toggle('hidden'); document.getElementById('icon-' + id).classList.toggle('rotate-180'); }
        function syncCatalogSearch(v) {
            const val = String(v || '');
            state.search = val;
            const s1 = document.getElementById('filter-search');
            const s2 = document.getElementById('catalog-inline-search');
            const clr = document.getElementById('catalog-inline-search-clear');
            if (s1 && s1.value !== val) s1.value = val;
            if (s2 && s2.value !== val) s2.value = val;
            if (clr) {
                clr.classList.toggle('hidden', !val.trim());
                clr.classList.toggle('inline-flex', Boolean(val.trim()));
            }
            renderProducts();
        }
        function syncMobileSearch(v) { syncCatalogSearch(v); }
        function focusCatalogSearch() {
            document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' });
            setTimeout(() => {
                const target = window.innerWidth >= 1024
                    ? document.getElementById('filter-search')
                    : document.getElementById('catalog-inline-search');
                target?.focus();
            }, 400);
        }

        function navigateToCatalog({ type = 'all', category = 'Todos', tag = null, offersOnly = false } = {}) {
            state.type = type; state.category = category; state.tags = tag ? [tag] : []; state.offersOnly = offersOnly; state.wishlistOnly = false;
            document.getElementById('wishlist-filter-indicator').classList.add('hidden');
            renderQuickTypeTabs(); renderQuickCategoryPills(); renderFilterControls(); renderProducts();
            document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' });
        }
        function navigateToReels(cat) { state.reelFilter = cat; renderReelFilterTabs(); renderReels(); document.getElementById('reels-section').scrollIntoView({ behavior: 'smooth' }); }

        function renderQuickTypeTabs() {
            const bCount = PRODUCTS.filter(p => p.type === 'botines').length;
            const rCount = PRODUCTS.filter(p => p.type === 'ropa').length;
            const tabs = [
                { key: 'all', label: `Todo (${PRODUCTS.length})`, active: state.type === 'all' && !state.offersOnly },
                { key: 'botines', label: `Botines (${bCount})`, active: state.type === 'botines' && !state.offersOnly },
                { key: 'ropa', label: `Ropa Deportiva (${rCount})`, active: state.type === 'ropa' && !state.offersOnly },
                { key: 'offers', label: '🔥 Ofertas HOT', active: state.offersOnly }
            ];
            document.getElementById('quick-type-tabs').innerHTML = tabs.map(t => `
                <button onclick="${t.key === 'offers' ? 'navigateToCatalog({offersOnly:true})' : `navigateToCatalog({type:'${t.key}'})`}" class="shrink-0 px-4 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition ${t.active ? 'bg-amberGold text-pureBlack shadow' : 'bg-pantherCard text-zinc-300 border border-pantherBorder hover:text-white'}">${t.label}</button>
            `).join('');
        }

        function getCatalogCategoriesList() {
            const catNames = (BOOT.categories && BOOT.categories.length) ? BOOT.categories.map(c => c.nombre) : PRODUCTS.map(p => p.category);
            return ['Todos', ...new Set(catNames.filter(Boolean))];
        }
        function selectQuickCategory(cat) {
            state.category = (state.category === cat && cat !== 'Todos') ? 'Todos' : cat;
            renderQuickCategoryPills();
            renderFilterControls();
            renderProducts();
        }
        function renderQuickCategoryPills() {
            const box = document.getElementById('quick-category-pills');
            if (!box) return;
            const cats = getCatalogCategoriesList();
            if (cats.length <= 1) { box.innerHTML = ''; return; }
            box.innerHTML = cats.map((c) => {
                const count = c === 'Todos' ? PRODUCTS.length : PRODUCTS.filter(p => p.category === c).length;
                if (c !== 'Todos' && count === 0) return '';
                const active = state.category === c;
                const safeC = c.replace(/'/g, "\\'");
                return `<button type="button" onclick="selectQuickCategory('${safeC}')" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-semibold transition border ${active
                    ? 'bg-amberGold/15 text-amberBright border-amberGold shadow-[0_0_12px_rgba(245,166,35,0.2)]'
                    : 'bg-pantherCard/80 text-zinc-300 border-pantherBorder hover:border-amberGold/60 hover:text-white'}"><span>${c === 'Todos' ? 'Todas las categorías' : c}</span><span class="text-[10px] opacity-75">(${count})</span></button>`;
            }).join('');
        }
        function renderActiveFiltersBar() {
            const bar = document.getElementById('active-filters-bar');
            const mobileBadge = document.getElementById('mobile-filter-badge');
            const toolbarReset = document.getElementById('toolbar-clear-filters-btn');
            const chips = [];
            if (state.type !== 'all') {
                chips.push({ label: state.type === 'botines' ? 'Botines' : 'Ropa Deportiva', clear: "state.type='all';renderQuickTypeTabs();renderProducts();" });
            }
            if (state.category && state.category !== 'Todos') {
                chips.push({ label: `Categoría: ${state.category}`, clear: "state.category='Todos';renderQuickCategoryPills();renderFilterControls();renderProducts();" });
            }
            if (state.offersOnly) {
                chips.push({ label: '🔥 Solo Ofertas', clear: "state.offersOnly=false;renderQuickTypeTabs();renderProducts();" });
            }
            if (state.wishlistOnly) {
                chips.push({ label: '♥ Favoritos', clear: "toggleWishlistOnly();" });
            }
            if (state.search && state.search.trim()) {
                chips.push({ label: `Búsqueda: "${state.search.trim()}"`, clear: "syncCatalogSearch('');" });
            }
            if (state.maxPrice < maxProdPrice) {
                chips.push({ label: `Hasta ${formatARS(state.maxPrice)}`, clear: "state.maxPrice=maxProdPrice;document.getElementById('filter-price').value=maxProdPrice;document.getElementById('price-range-value').textContent=formatARS(maxProdPrice);renderProducts();" });
            }
            if (state.size) {
                chips.push({ label: `Talle: ${state.size}`, clear: "state.size=null;renderFilterControls();renderProducts();" });
            }
            if (state.color) {
                chips.push({ label: `Color: ${state.color}`, dot: COLORS_MAP[state.color] || '', clear: "state.color=null;renderFilterControls();renderProducts();" });
            }
            (state.tags || []).forEach((t) => {
                const safeT = t.replace(/'/g, "\\'");
                chips.push({ label: `#${t}`, clear: `toggleTagFilter('${safeT}');` });
            });

            if (mobileBadge) {
                mobileBadge.textContent = String(chips.length);
                mobileBadge.classList.toggle('hidden', chips.length === 0);
                mobileBadge.classList.toggle('inline-flex', chips.length > 0);
            }
            if (toolbarReset) {
                toolbarReset.classList.toggle('hidden', chips.length === 0);
                toolbarReset.classList.toggle('inline-flex', chips.length > 0);
            }
            if (!bar) return;
            if (!chips.length) {
                bar.classList.add('hidden');
                bar.classList.remove('flex');
                bar.innerHTML = '';
                return;
            }
            bar.classList.remove('hidden');
            bar.classList.add('flex');
            bar.innerHTML = `<span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 mr-1">Activos:</span>`
                + chips.map(ch => `<button type="button" onclick="${ch.clear}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amberGold/15 border border-amberGold/45 hover:bg-amberGold hover:text-pureBlack text-amberBright text-[11px] font-semibold transition">${ch.dot ? `<span class="w-2.5 h-2.5 rounded-full border border-white/30" style="background:${ch.dot}"></span>` : ''}<span>${ch.label}</span><span class="font-bold">×</span></button>`).join('')
                + `<button type="button" onclick="clearAllFilters()" class="px-2.5 py-1 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-[11px] font-bold text-zinc-300 hover:text-white transition">Limpiar todo</button>`;
        }

        function setDesktopGrid(c) { state.desktopCols = c; updateDesktopGridUI(); }
        function updateDesktopGridUI() {
            const g = document.getElementById('products-grid');
            g.className = state.desktopCols === 4 ? 'grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-5' : 'grid grid-cols-2 gap-3 sm:gap-5 lg:gap-6';
            document.getElementById('grid-4-btn').className = `px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase ${state.desktopCols === 4 ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
            document.getElementById('grid-2-btn').className = `px-2.5 py-1.5 rounded-lg text-[10px] font-bold uppercase ${state.desktopCols === 2 ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
        }
        function openMobileFilters() { document.getElementById('filter-sidebar').classList.remove('-translate-x-full'); document.getElementById('filter-backdrop').classList.remove('hidden'); }
        function closeMobileFilters() { document.getElementById('filter-sidebar').classList.add('-translate-x-full'); document.getElementById('filter-backdrop').classList.add('hidden'); }

        function renderFilterControls() {
            const cats = getCatalogCategoriesList();
            document.getElementById('filter-category').innerHTML = cats.map(c => `<option value="${c}" ${state.category === c ? 'selected' : ''}>${c}</option>`).join('');
            renderQuickCategoryPills();
            document.getElementById('filter-shoe-sizes').innerHTML = SHOE_SIZES.map(s => `<button onclick="toggleSizeFilter('${s}')" class="py-1.5 rounded-lg text-[11px] font-bold border ${state.size === s ? 'bg-amberGold text-pureBlack border-amberGold' : 'bg-pantherCard text-zinc-300 border-pantherBorder'}">${s}</button>`).join('');
            document.getElementById('filter-cloth-sizes').innerHTML = CLOTH_SIZES.map(s => `<button onclick="toggleSizeFilter('${s}')" class="py-1.5 rounded-lg text-[11px] font-bold border ${state.size === s ? 'bg-amberGold text-pureBlack border-amberGold' : 'bg-pantherCard text-zinc-300 border-pantherBorder'}">${s}</button>`).join('');
            const colEntries = Object.entries(COLORS_MAP);
            document.getElementById('filter-colors').innerHTML = colEntries.length ? colEntries.map(([n, h]) => `<button onclick="toggleColorFilter('${n}')" class="flex items-center gap-1.5 px-2 py-1.5 rounded-lg border ${state.color === n ? 'border-amberGold bg-pantherCard text-white' : 'border-pantherBorder/70 bg-pantherCard/40 text-zinc-400'}"><span class="w-3 h-3 rounded-full border border-white/25" style="background:${h}"></span><span class="text-[10px] truncate">${n}</span></button>`).join('') : '<p class="col-span-2 text-[11px] text-zinc-500">Sin colores</p>';
            document.getElementById('filter-tags').innerHTML = ALL_TAGS.length ? ALL_TAGS.map(t => `<label class="flex items-center gap-2 cursor-pointer"><input type="checkbox" ${state.tags.includes(t) ? 'checked' : ''} onchange="toggleTagFilter('${t.replace(/'/g, "\\'")}')" class="w-3.5 h-3.5 accent-[#F5A623]"><span class="text-xs text-zinc-300">${t}</span></label>`).join('') : '<p class="text-[11px] text-zinc-500">Sin etiquetas</p>';
        }
        function toggleColorFilter(c) { state.color = state.color === c ? null : c; renderFilterControls(); renderProducts(); }
        function toggleSizeFilter(s) { state.size = state.size === s ? null : s; renderFilterControls(); renderProducts(); }
        function toggleTagFilter(t) { state.tags = state.tags.includes(t) ? state.tags.filter(x => x !== t) : [...state.tags, t]; renderFilterControls(); renderProducts(); }
        function toggleWishlistOnly() {
            state.wishlistOnly = !state.wishlistOnly;
            const i = document.getElementById('wishlist-filter-indicator');
            i.classList.toggle('hidden', !state.wishlistOnly); i.classList.toggle('inline-flex', state.wishlistOnly);
            if (state.wishlistOnly) document.getElementById('catalogo').scrollIntoView({ behavior: 'smooth' });
            renderProducts();
        }
        function clearAllFilters() {
            state.type = 'all'; state.category = 'Todos'; state.search = ''; state.maxPrice = maxProdPrice; state.color = null; state.size = null; state.tags = []; state.offersOnly = false; state.wishlistOnly = false;
            document.getElementById('filter-search').value = '';
            const inlineS = document.getElementById('catalog-inline-search');
            if (inlineS) inlineS.value = '';
            document.getElementById('catalog-inline-search-clear')?.classList.add('hidden');
            document.getElementById('filter-price').value = maxProdPrice; document.getElementById('price-range-value').textContent = formatARS(maxProdPrice);
            document.getElementById('wishlist-filter-indicator').classList.add('hidden');
            renderQuickTypeTabs(); renderFilterControls(); renderProducts(); showToast('Filtros limpiados');
        }

        function buildProductCardHTML(p, opts = {}) {
            const compact = Boolean(opts.compact);
            const extraClass = opts.extraClass || '';
            const withCatalogIds = opts.withCatalogIds !== false;
            const isFav = state.wishlist.includes(p.id);
            const isCmp = state.compareList.includes(p.id);
            const trPrice = getTransferPrice(p.listPrice);
            const cuota = getInstallmentPrice(p.listPrice);
            const safeName = (p.name || '').replace(/'/g, "\\'");
            const firstBadge = (p.badges && p.badges[0]) ? p.badges[0] : (p.type === 'ropa' ? 'ROPA PRO' : 'ALTA GAMA');
            const cols = p.colors || [];
            const activeColor = (state.cardSelectedColor[p.id] && cols.includes(state.cardSelectedColor[p.id]))
                ? state.cardSelectedColor[p.id]
                : (cols[0] || '');
            const mainImg = (activeColor && p.colorImages && p.colorImages[activeColor])
                ? p.colorImages[activeColor]
                : ((p.images && p.images[0]) ? p.images[0] : '');

            return `
                <article class="product-card group bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden flex flex-col ${extraClass}">
                    <div onclick="openProductModal('${p.id}')" class="relative aspect-square bg-pureBlack overflow-hidden cursor-pointer">
                        ${mainImg ? `<img ${withCatalogIds ? `id="card-img-${p.id}"` : ''} data-card-img="${p.id}" src="${mainImg}" alt="${p.name}" loading="lazy" decoding="async" onerror="handleImgError(this, '${safeName}', '${p.category}', '${p.type}')" class="product-img w-full h-full object-cover object-center">` : ''}
                        <div class="svg-fallback ${mainImg ? 'hidden' : ''} absolute inset-0 flex flex-col items-center justify-center p-3 text-center bg-gradient-to-br from-pantherCard to-pureBlack">${mainImg ? '' : getFallbackSVG(p.name, p.category, p.type)}</div>
                        <div class="absolute top-2 left-2 flex flex-col gap-1 max-w-[70%]">
                            <span class="px-1.5 py-0.5 rounded bg-pureBlack/85 border border-white/15 text-[8px] font-bold uppercase text-white truncate">${firstBadge}</span>
                            <span class="px-1.5 py-0.5 rounded bg-emeraldDeal text-pureBlack text-[8px] font-bold uppercase w-fit">-${CFG.transferPct || 15}% TRANSF.</span>
                        </div>
                        <div class="absolute top-2 right-2 flex flex-col gap-1">
                            <button onclick="event.stopPropagation(); toggleWishlist('${p.id}')" class="p-1.5 rounded-full bg-pureBlack/75 border border-white/15 hover:border-amberGold" title="Favorito">
                                <svg class="w-3.5 h-3.5 ${isFav ? 'text-amberBright fill-amberBright' : 'text-zinc-300'}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </button>
                            <button onclick="event.stopPropagation(); toggleCompare('${p.id}')" class="p-1.5 rounded-full bg-pureBlack/75 border ${isCmp ? 'border-amberBright text-amberBright' : 'border-white/15 text-zinc-300'}" title="Comparar">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M7 12h10M10 18h4"/></svg>
                            </button>
                            <button onclick="event.stopPropagation(); openShareModal('${p.id}')" class="p-1.5 rounded-full bg-pureBlack/75 border border-white/15 text-zinc-300 hover:border-amberGold" title="Compartir">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="${compact ? 'p-2.5' : 'p-2.5 sm:p-3.5'} flex-1 flex flex-col justify-between gap-2">
                        <div>
                            <div class="flex items-center justify-between text-[9px] text-zinc-400">
                                <span class="uppercase truncate">${p.category}</span>
                                <span class="text-amberBright font-bold">★ ${p.rating}</span>
                            </div>
                            <h3 onclick="openProductModal('${p.id}')" class="font-brand font-bold italic ${compact ? 'text-xs xl:text-sm min-h-[2rem]' : 'text-sm sm:text-base min-h-[2.2rem]'} text-white group-hover:text-amberBright transition cursor-pointer uppercase leading-snug line-clamp-2">${p.name}</h3>
                            <div class="flex items-center flex-wrap gap-1.5 mt-1.5" ${withCatalogIds ? `id="card-colors-${p.id}"` : ''} data-card-colors="${p.id}">
                                ${cols.slice(0, 5).map((c) => {
                                    const isAct = c === activeColor;
                                    const cThumb = (p.colorImages && p.colorImages[c]) ? p.colorImages[c] : '';
                                    return `<button type="button" onclick="event.stopPropagation(); selectCardColor('${p.id}', '${c.replace(/'/g, "\\'")}')" title="${c}${cThumb ? ' (ver foto)' : ''}" class="inline-flex items-center gap-1 rounded-full p-0.5 border transition ${isAct ? 'border-amberGold bg-pureBlack' : 'border-transparent hover:border-white/30'}"><span class="w-3.5 h-3.5 rounded-full border border-white/25 block" style="background:${getProductColorHex(p, c)}"></span></button>`;
                                }).join('')}
                            </div>
                        </div>
                        <div class="pt-2 border-t border-pantherBorder/70 space-y-1">
                            <div class="flex items-baseline justify-between gap-1">
                                <span class="font-display font-bold ${compact ? 'text-sm xl:text-[15px]' : 'text-sm sm:text-base'} text-emeraldDeal">${formatARS(trPrice)}</span>
                                <span class="text-[9px] text-zinc-500 line-through">${formatARS(p.listPrice)}</span>
                            </div>
                            <p class="text-[9px] sm:text-[10px] text-amberBright truncate">${CFG.cuotas || 6} cuotas s/i de ${formatARS(cuota)}</p>
                            <div class="grid grid-cols-2 gap-1.5 pt-1">
                                <button onclick="openProductModal('${p.id}')" class="py-1.5 rounded-lg bg-pureBlack border border-pantherBorder text-white ${compact ? 'text-[9px] xl:text-[10px]' : 'text-[10px]'} font-semibold uppercase">Ver</button>
                                <button onclick="quickAddToCart('${p.id}')" class="py-1.5 rounded-lg bg-amberGold hover:bg-amberBright text-pureBlack ${compact ? 'text-[9px] xl:text-[10px]' : 'text-[10px]'} font-bold uppercase">+ Agregar</button>
                            </div>
                        </div>
                    </div>
                </article>`;
        }

        function renderProducts() {
            let list = PRODUCTS.filter(p => {
                if (state.type !== 'all' && p.type !== state.type) return false;
                if (state.category !== 'Todos' && p.category !== state.category) return false;
                if (state.offersOnly && !p.isOffer) return false;
                if (p.listPrice > state.maxPrice) return false;
                if (state.color && !(p.colors || []).includes(state.color)) return false;
                if (state.size && !(p.sizes || []).includes(state.size)) return false;
                if (state.tags.length && !state.tags.every(t => (p.tags || []).includes(t))) return false;
                if (state.wishlistOnly && !state.wishlist.includes(p.id)) return false;
                if (state.search.trim() && !`${p.name} ${p.marca || ''} ${p.category} ${(p.tags || []).join(' ')} ${p.desc}`.toLowerCase().includes(state.search.toLowerCase())) return false;
                return true;
            });
            if (state.sort === 'price-asc') list.sort((a, b) => a.listPrice - b.listPrice);
            else if (state.sort === 'price-desc') list.sort((a, b) => b.listPrice - a.listPrice);
            else if (state.sort === 'rating') list.sort((a, b) => b.rating - a.rating);

            document.getElementById('results-count').textContent = list.length;
            const drawerCnt = document.getElementById('mobile-drawer-results-count');
            if (drawerCnt) drawerCnt.textContent = list.length;
            renderActiveFiltersBar();
            const grid = document.getElementById('products-grid');
            const emptyBox = document.getElementById('empty-state');
            emptyBox.classList.toggle('hidden', list.length > 0);
            if (!list.length) {
                document.getElementById('empty-state-title').textContent = PRODUCTS.length ? 'SIN RESULTADOS' : 'CATÁLOGO EN PREPARACIÓN';
                document.getElementById('empty-state-sub').textContent = PRODUCTS.length ? 'No encontramos productos con esos filtros.' : 'Aún no se cargaron productos activos en la base de datos.';
                grid.innerHTML = ''; return;
            }

            grid.innerHTML = list.map(p => buildProductCardHTML(p, { compact: false, withCatalogIds: true })).join('');
        }

        // ==========================================
        // MODAL PRODUCTO, VARIANTES REALES, RESEÑAS
        // ==========================================
        function getProductColorHex(p, colorName) {
            const v = p && Array.isArray(p.variants) ? p.variants.find(x => x.color === colorName && x.hex) : null;
            return (v && v.hex) || COLORS_MAP[colorName] || '#26262C';
        }

        function getColorImageIndex(p, colorName) {
            if (!p || !Array.isArray(p.images) || !p.images.length) return 0;
            const target = p.colorImages && p.colorImages[colorName];
            if (target) {
                const idx = p.images.indexOf(target);
                if (idx >= 0) return idx;
            }
            return 0;
        }

        function selectCardColor(pid, colorName) {
            const p = PRODUCTS.find(x => x.id === pid); if (!p) return;
            state.cardSelectedColor[pid] = colorName;
            const targetImg = (p.colorImages && p.colorImages[colorName]) || (p.images && p.images[0]) || '';
            if (targetImg) {
                document.querySelectorAll(`[data-card-img="${pid}"]`).forEach((imgEl) => {
                    imgEl.style.display = '';
                    imgEl.src = targetImg;
                    if (imgEl.nextElementSibling) imgEl.nextElementSibling.classList.add('hidden');
                });
            }
            const swMarkup = (p.colors || []).slice(0, 5).map((c) => {
                const isAct = c === colorName;
                const cThumb = (p.colorImages && p.colorImages[c]) ? p.colorImages[c] : '';
                return `<button type="button" onclick="event.stopPropagation(); selectCardColor('${p.id}', '${c.replace(/'/g, "\\'")}')" title="${c}${cThumb ? ' (ver foto)' : ''}" class="inline-flex items-center gap-1 rounded-full p-0.5 border transition ${isAct ? 'border-amberGold bg-pureBlack' : 'border-transparent hover:border-white/30'}"><span class="w-3.5 h-3.5 rounded-full border border-white/25 block" style="background:${getProductColorHex(p, c)}"></span></button>`;
            }).join('');
            document.querySelectorAll(`[data-card-colors="${pid}"]`).forEach((swBox) => {
                swBox.innerHTML = swMarkup;
            });
        }

        function findProductVariant(p, color, size) {
            if (!p || !p.variants || !p.variants.length) return null;
            return p.variants.find(v => v.color === color && v.talle === size)
                || p.variants.find(v => v.talle === size)
                || p.variants.find(v => v.color === color)
                || null;
        }

        function openProductModal(id) {
            const p = PRODUCTS.find(x => x.id === id); if (!p) return;
            state.activeProduct = p;
            const preferredColor = state.cardSelectedColor[id];
            const firstStockVar = (preferredColor && (p.variants || []).find(v => v.color === preferredColor && v.stock > 0))
                || (p.variants || []).find(v => v.stock > 0)
                || (p.variants && p.variants[0]);
            state.modalColor = preferredColor || (firstStockVar ? firstStockVar.color : ((p.colors && p.colors[0]) || 'Único'));
            state.modalSize = firstStockVar ? firstStockVar.talle : ((p.sizes && p.sizes[0]) || 'Único');
            state.modalQty = 1; state.modalImgIdx = getColorImageIndex(p, state.modalColor); state.touchZoomed = false;

            state.recentlyViewed = [id, ...state.recentlyViewed.filter(x => x !== id)].slice(0, 8);
            localStorage.setItem('bag_recent', JSON.stringify(state.recentlyViewed));
            renderRecentlyViewed();

            document.getElementById('modal-badges').innerHTML = (p.badges || []).map(b => `<span class="px-2 py-0.5 rounded bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase">${b}</span>`).join('');
            document.getElementById('modal-title').textContent = p.name;
            document.getElementById('modal-rating-line').textContent = `★★★★★ ${p.rating} · Envío a todo el país`;
            document.getElementById('modal-transfer-price').textContent = formatARS(getTransferPrice(p.listPrice));
            document.getElementById('modal-list-price').textContent = formatARS(p.listPrice);
            document.getElementById('modal-installments').textContent = `${CFG.cuotas || 6} cuotas s/i de ${formatARS(getInstallmentPrice(p.listPrice))}`;
            document.getElementById('modal-desc').textContent = p.desc;
            document.getElementById('modal-size-label').textContent = p.type === 'ropa' ? 'Talle Ropa' : 'Talle Argentino (AR)';
            document.getElementById('modal-qty').textContent = '1';
            document.getElementById('modal-specs').innerHTML = (p.specs || []).length
                ? p.specs.map(s => `<div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amberGold"></span><span>${s}</span></div>`).join('')
                : `<p class="text-zinc-500">Producto oficial ${CFG.nombreTienda || ''}</p>`;

            renderModalGallery(); renderModalColors(); renderModalSizes(); renderProductReviews();
            document.getElementById('product-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        function closeProductModal() { document.getElementById('product-modal').classList.add('hidden'); document.body.style.overflow = ''; }
        function renderModalGallery() {
            const p = state.activeProduct; const img = document.getElementById('modal-main-img'); const fb = document.getElementById('modal-svg-fallback');
            const imgs = p.images || [];
            if (!imgs.length) {
                img.style.display = 'none'; fb.innerHTML = getFallbackSVG(p.name, p.category, p.type); fb.classList.remove('hidden');
            } else {
                img.style.display = 'block'; img.style.transform = 'scale(1)'; fb.classList.add('hidden');
                img.src = imgs[state.modalImgIdx] || imgs[0];
                img.onerror = () => { img.style.display = 'none'; fb.innerHTML = getFallbackSVG(p.name, p.category, p.type); fb.classList.remove('hidden'); };
            }
            document.getElementById('modal-thumbnails').innerHTML = imgs.map((s, i) => `<button onclick="state.modalImgIdx=${i}; renderModalGallery();" class="w-14 h-14 rounded-xl overflow-hidden border-2 shrink-0 ${i === state.modalImgIdx ? 'border-amberGold' : 'border-pantherBorder opacity-60'}"><img src="${s}" class="w-full h-full object-cover"></button>`).join('');
        }
        function selectModalColor(colorName) {
            const p = state.activeProduct; if (!p) return;
            state.modalColor = colorName;
            const colorImg = (p.colorImages && p.colorImages[colorName]) || '';
            if (colorImg) {
                const idx = (p.images || []).indexOf(colorImg);
                state.modalImgIdx = idx >= 0 ? idx : 0;
                renderModalGallery();
            }
            renderModalColors();
            renderModalSizes();
        }

        function renderModalColors() {
            const p = state.activeProduct;
            const cols = (p.colors && p.colors.length) ? p.colors : ['Único'];
            document.getElementById('modal-selected-color-name').textContent = state.modalColor;
            document.getElementById('modal-color-options').innerHTML = cols.map(c => {
                const cImg = (p.colorImages && p.colorImages[c]) ? p.colorImages[c] : '';
                const hex = getProductColorHex(p, c);
                const isAct = state.modalColor === c;
                return `<button type="button" onclick="selectModalColor('${c.replace(/'/g, "\\'")}')" class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border text-xs transition ${isAct ? 'border-amberGold bg-pureBlack text-white shadow' : 'border-pantherBorder text-zinc-400 hover:border-amberGold/50 hover:text-white'}">${cImg ? `<img src="${cImg}" alt="" class="w-5 h-5 rounded-md object-contain bg-pantherCard border border-white/10 shrink-0">` : ''}<span class="w-3 h-3 rounded-full border border-white/25 shrink-0" style="background:${hex}"></span><span>${c}</span></button>`;
            }).join('');
        }
        function renderModalSizes() {
            const p = state.activeProduct;
            const sizes = (p.sizes && p.sizes.length) ? p.sizes : ['Único'];
            const v = findProductVariant(p, state.modalColor, state.modalSize);
            const stockEl = document.getElementById('modal-variant-stock');
            const addBtn = document.getElementById('modal-add-btn');

            if (p.variants && p.variants.length) {
                const st = v ? v.stock : 0;
                stockEl.textContent = st > 0 ? `Stock disponible: ${st} u.` : 'Sin stock en esta variante';
                stockEl.className = `text-[11px] font-semibold ${st > 0 ? 'text-emeraldDeal' : 'text-red-400'}`;
                addBtn.disabled = st <= 0;
            } else {
                stockEl.textContent = 'Disponible';
                stockEl.className = 'text-[11px] font-semibold text-emeraldDeal';
                addBtn.disabled = false;
            }

            document.getElementById('modal-size-options').innerHTML = sizes.map(s => {
                const sv = findProductVariant(p, state.modalColor, s);
                const disabled = (p.variants && p.variants.length && (!sv || sv.stock <= 0));
                return `<button ${disabled ? 'disabled' : ''} onclick="state.modalSize='${s}'; renderModalSizes();" class="min-w-[40px] px-3 py-1.5 rounded-xl text-xs font-bold border ${state.modalSize === s ? 'bg-amberGold text-pureBlack border-amberGold' : 'bg-pureBlack text-zinc-200 border-pantherBorder'} ${disabled ? 'opacity-35 line-through cursor-not-allowed' : ''}">${s}</button>`;
            }).join('');

            const eqEl = document.getElementById('modal-size-equivalence');
            if (eqEl) {
                const guideList = (BOOT.sizeGuide && BOOT.sizeGuide[p.type]) ? BOOT.sizeGuide[p.type] : [];
                const matchRow = guideList.find(r => String(r.col1 || '').trim().toLowerCase() === String(state.modalSize || '').trim().toLowerCase());
                if (matchRow) {
                    eqEl.textContent = p.type === 'ropa'
                        ? `📏 Talle ${matchRow.col1}: Pecho ${matchRow.col2} · Cintura ${matchRow.col3} · Largo ${matchRow.col4}`
                        : `📏 Talle ${matchRow.col1} AR · US ${matchRow.col2} · EUR ${matchRow.col3} · ${matchRow.col4}`;
                    eqEl.classList.remove('hidden');
                } else {
                    eqEl.classList.add('hidden');
                    eqEl.textContent = '';
                }
            }
        }
        function changeModalQty(d) { state.modalQty = Math.max(1, Math.min(10, state.modalQty + d)); document.getElementById('modal-qty').textContent = state.modalQty; }

        function renderProductReviews() {
            const list = state.activeProduct.reviews || [];
            document.getElementById('modal-reviews-list').innerHTML = !list.length
                ? `<p class="text-xs text-zinc-500">Todavía no hay reseñas. ¡Sé el primero en opinar!</p>`
                : list.map(r => `
                <div class="p-2.5 rounded-xl bg-pureBlack border border-pantherBorder text-xs">
                    <div class="flex justify-between"><strong class="text-white">${r.name}</strong><span class="text-amberBright">${'★'.repeat(r.stars)}</span></div>
                    <p class="text-zinc-400 mt-1">${r.text}</p>
                </div>`).join('');
        }
        function submitProductReview(e) {
            e.preventDefault();
            const p = state.activeProduct;
            const name = document.getElementById('rev-name').value.trim();
            const stars = Number(document.getElementById('rev-stars').value);
            const text = document.getElementById('rev-text').value.trim();
            fetch('?c=Home&a=add_review', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ productId: p.dbId, name, stars, text })
            }).then(res => res.json()).then(d => {
                if (d.success && d.review) {
                    p.reviews = p.reviews || [];
                    p.reviews.unshift(d.review);
                    e.target.reset(); renderProductReviews(); showToast('¡Gracias por publicar tu reseña!');
                }
            }).catch(() => showToast('No se pudo guardar la reseña'));
        }

        function renderRecentlyViewed() {
            const sec = document.getElementById('recently-viewed-section');
            const items = state.recentlyViewed.map(id => PRODUCTS.find(p => p.id === id)).filter(Boolean);
            sec.classList.toggle('hidden', items.length === 0);
            if (!items.length) return;
            document.getElementById('recently-viewed-grid').innerHTML = items.map(p => `
                <div onclick="openProductModal('${p.id}')" class="shrink-0 w-36 sm:w-44 bg-pantherCard border border-pantherBorder hover:border-amberGold rounded-2xl p-2.5 cursor-pointer transition">
                    <img src="${(p.images && p.images[0]) || ''}" loading="lazy" decoding="async" onerror="this.style.opacity='0.2'" class="w-full aspect-square object-cover rounded-xl bg-pureBlack mb-2">
                    <p class="text-xs font-bold text-white truncate">${p.name}</p>
                    <p class="text-xs font-bold text-emeraldDeal">${formatARS(getTransferPrice(p.listPrice))}</p>
                </div>`).join('');
        }
        function clearRecentlyViewed() { state.recentlyViewed = []; localStorage.removeItem('bag_recent'); renderRecentlyViewed(); }

        // ==========================================
        // COMPARTIR, WA, COMPARADOR, TRACKING, FAQ
        // ==========================================
        function toggleWAWidget() { document.getElementById('wa-widget').classList.toggle('hidden'); }
        function openWADirect(msg) { window.open(`https://wa.me/${WA_PHONE}?text=${encodeURIComponent(msg)}`, '_blank'); }
        function consultProductWhatsApp() {
            const p = state.activeProduct;
            openWADirect(`Hola ${CFG.nombreTienda || 'BOTINES ALTA GAMA'}! Quisiera consultar por *${p.name}* (Color: ${state.modalColor}, Talle: ${state.modalSize}).`);
        }

        function getStorePlaqueMinZoom() {
            return state.shareFit === 'contain' ? 75 : 100;
        }
        function openShareModal(pid) {
            state.shareProductId = pid;
            if (!state.shareFormat || state.shareFormat === 'og_dark') {
                state.shareFormat = 'story';
            }
            state.shareTheme = state.shareTheme || 'neon';
            state.shareFit = 'cover';
            const p = PRODUCTS.find(x => x.id === pid);
            state.shareZoom = 100;
            state.shareOffsetX = 0;
            state.shareOffsetY = 0;
            const zEl = document.getElementById('store-plaque-zoom');
            if (zEl) {
                zEl.min = '100';
                zEl.max = '220';
                zEl.value = '100';
            }
            const zLbl = document.getElementById('store-plaque-zoom-val');
            if (zLbl) zLbl.textContent = '100%';
            const prefColor = state.cardSelectedColor[pid] || ((p && p.colors && p.colors[0]) || '');
            state.shareSelectedColor = prefColor;
            state.shareImageUrl = (p && prefColor && p.colorImages && p.colorImages[prefColor])
                ? p.colorImages[prefColor]
                : ((p && p.images && p.images[0]) ? p.images[0] : '');
            document.getElementById('share-product-name').textContent = p ? p.name : (CFG.nombreTienda || 'BOTINES ALTA GAMA');
            renderStorePlaqueColors(p);
            renderStorePlaqueGallery(p);
            document.getElementById('share-modal').classList.remove('hidden');
            setStorePlaqueFit('cover', false);
            selectStorePlaqueTheme(state.shareTheme, false);
            selectStorePlaqueFormat(state.shareFormat, true);
        }
        function closeShareModal() { document.getElementById('share-modal').classList.add('hidden'); }
        function renderStorePlaqueColors(p) {
            const box = document.getElementById('store-plaque-colors');
            if (!box) return;
            const cols = (p && Array.isArray(p.colors)) ? p.colors : [];
            if (!cols.length) {
                box.classList.add('hidden');
                box.innerHTML = '';
                return;
            }
            box.classList.remove('hidden');
            box.innerHTML = cols.map((c) => {
                const isAct = state.shareSelectedColor === c;
                const cImg = (p.colorImages && p.colorImages[c]) ? p.colorImages[c] : '';
                const hex = getProductColorHex(p, c);
                return `<button type="button" onclick="selectStorePlaqueColor('${c.replace(/'/g, "\\'")}')" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl border text-[11px] font-semibold transition ${isAct ? 'border-amberGold bg-pureBlack text-white' : 'border-pantherBorder bg-pureBlack/60 text-zinc-400 hover:border-amberGold/50'}">${cImg ? `<img src="${cImg}" class="w-4 h-4 rounded object-contain bg-pantherCard shrink-0">` : ''}<span class="w-3 h-3 rounded-full border border-white/25 shrink-0" style="background:${hex}"></span><span>${c}</span></button>`;
            }).join('');
        }
        function selectStorePlaqueColor(cName) {
            const { p } = getSharePayload();
            state.shareSelectedColor = cName;
            state.shareOffsetX = 0;
            state.shareOffsetY = 0;
            state.shareManualFocused = false;
            if (p && p.colorImages && p.colorImages[cName]) {
                state.shareImageUrl = p.colorImages[cName];
            }
            renderStorePlaqueColors(p);
            renderStorePlaqueGallery(p);
            renderStorePlaque();
        }
        function renderStorePlaqueGallery(p) {
            const box = document.getElementById('store-plaque-gallery');
            if (!box) return;
            const imgs = (p && p.images) ? p.images : [];
            if (imgs.length <= 1) {
                box.classList.add('hidden');
                box.innerHTML = '';
                return;
            }
            box.classList.remove('hidden');
            box.innerHTML = imgs.map((src) => `
                <button type="button" onclick="selectStorePlaqueImage('${src.replace(/'/g, "\\'")}')"
                    class="w-11 h-11 rounded-lg overflow-hidden border-2 shrink-0 bg-pureBlack ${state.shareImageUrl === src ? 'border-amberGold' : 'border-pantherBorder opacity-60 hover:opacity-100'}">
                    <img src="${src}" class="w-full h-full object-contain">
                </button>`).join('');
        }
        function selectStorePlaqueImage(url) {
            state.shareImageUrl = url;
            state.shareOffsetX = 0;
            state.shareOffsetY = 0;
            state.shareManualFocused = false;
            const { p } = getSharePayload();
            renderStorePlaqueGallery(p);
            renderStorePlaque();
        }
        function getSharePayload(network = 'instagram') {
            const p = PRODUCTS.find(x => x.id === state.shareProductId) || { id: '', dbId: 0, name: CFG.nombreTienda, listPrice: 0, images: [], badges: [], specs: [], colors: [], sizes: [] };
            const baseOrigin = window.location.origin + window.location.pathname;
            const pidNum = p.dbId || p.id;
            const url = pidNum ? `${baseOrigin}?producto=${encodeURIComponent(pidNum)}` : baseOrigin;
            const text = window.PantherPlaqueEngine
                ? PantherPlaqueEngine.buildPlatformCaption(network, p, CFG, url)
                : `Mirá *${p.name}* en ${CFG.nombreTienda}\n${url}`;
            return { p, url, text };
        }
        function selectStorePlaqueTheme(themeKey, doRender = true) {
            state.shareTheme = themeKey;
            document.querySelectorAll('#store-plaque-themes .store-theme-btn').forEach((btn) => {
                const active = btn.dataset.theme === themeKey;
                btn.className = `store-theme-btn px-2.5 py-1 rounded-lg border text-[10px] font-bold transition ${active
                    ? 'bg-amberGold text-pureBlack border-amberBright'
                    : 'bg-pureBlack text-zinc-300 border-pantherBorder hover:border-amberGold'}`;
            });
            if (doRender) renderStorePlaque();
        }
        function selectStorePlaqueFormat(fmt, doRender = true) {
            state.shareFormat = fmt;
            document.querySelectorAll('#store-plaque-formats .store-fmt-btn').forEach((btn) => {
                const active = btn.dataset.fmt === fmt;
                btn.className = `store-fmt-btn px-2.5 py-1.5 rounded-xl border text-[11px] font-bold ${active
                    ? 'bg-amberGold text-pureBlack border-amberBright'
                    : 'bg-pureBlack text-zinc-300 border-pantherBorder hover:border-amberGold'}`;
            });
            const preset = window.PantherPlaqueEngine ? (PantherPlaqueEngine.PRESETS[fmt] || PantherPlaqueEngine.PRESETS.story) : { width: 1080, height: 1920 };
            const canvasEl = document.getElementById('store-plaque-canvas');
            if (canvasEl) canvasEl.style.aspectRatio = `${preset.width} / ${preset.height}`;
            document.getElementById('store-plaque-dims').textContent = `${preset.width} × ${preset.height} px`;
            if (doRender) renderStorePlaque();
        }
        function setStorePlaqueFit(fit, doRender = true) {
            state.shareFit = fit === 'contain' ? 'contain' : 'cover';
            document.getElementById('store-fit-contain').className = `px-2.5 py-1 sm:px-2 sm:py-0.5 rounded-lg font-bold ${state.shareFit === 'contain' ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
            document.getElementById('store-fit-cover').className = `px-2.5 py-1 sm:px-2 sm:py-0.5 rounded-lg font-bold ${state.shareFit === 'cover' ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
            const minZ = getStorePlaqueMinZoom();
            const zEl = document.getElementById('store-plaque-zoom');
            if (zEl) {
                zEl.min = String(minZ);
                zEl.max = '220';
            }
            const minBtn = document.getElementById('store-min-zoom-btn');
            if (minBtn) {
                minBtn.textContent = `Mín. ${minZ}%`;
            }
            const clampedZ = Math.max(minZ, Math.min(220, Number(state.shareZoom) || 100));
            state.shareZoom = clampedZ;
            if (zEl) zEl.value = String(clampedZ);
            const lbl = document.getElementById('store-plaque-zoom-val');
            if (lbl) lbl.textContent = `${clampedZ}%`;
            if (doRender) renderStorePlaque();
        }
        function setStorePlaqueZoom(val) {
            const minZ = getStorePlaqueMinZoom();
            const z = Math.max(minZ, Math.min(220, Number(val) || minZ));
            state.shareZoom = z;
            const zEl = document.getElementById('store-plaque-zoom');
            if (zEl) {
                zEl.min = String(minZ);
                zEl.value = String(z);
            }
            const lbl = document.getElementById('store-plaque-zoom-val');
            if (lbl) lbl.textContent = `${z}%`;
            renderStorePlaque();
        }
        function renderStorePlaque() {
            if (!window.PantherPlaqueEngine) {
                showToast('Error: no se pudo cargar el generador de placas.');
                return Promise.resolve();
            }
            const { p } = getSharePayload();
            const minZ = getStorePlaqueMinZoom();
            const zoomPct = Math.max(minZ, Number(state.shareZoom || document.getElementById('store-plaque-zoom')?.value || minZ));
            const isFeed = state.shareFormat === 'portrait' || state.shareFormat === 'post';
            state.shareRenderPromise = PantherPlaqueEngine.renderPlaque(document.getElementById('store-plaque-canvas'), {
                product: p,
                cfg: CFG,
                colorsMap: COLORS_MAP,
                formatKey: (state.shareFormat && state.shareFormat !== 'og_dark') ? state.shareFormat : 'story',
                themeKey: state.shareTheme || 'neon',
                selectedColor: state.shareSelectedColor || '',
                imageUrl: state.shareImageUrl || '',
                fitMode: state.shareFit || 'cover',
                zoom: zoomPct / 100,
                offsetX: state.shareOffsetX || 0,
                offsetY: state.shareOffsetY || 0,
                autoFocus: false,
                showLogo: true,
                showPrice: true,
                showSpecs: false,
                showLocationBadge: true,
                showCategoryBadge: isFeed,
                plaqueCategorySettings: BOOT.plaqueCategorySettings || null,
                tintPlaqueByCategory: isFeed,
                manualGradientOverride: false,
                offerMode: Boolean(p && p.isOffer),
            }).catch(() => {
                showToast('No se pudo generar la placa para este producto.');
            });
            return state.shareRenderPromise;
        }
        async function downloadStorePlaque(mimeType = 'image/png') {
            if (!window.PantherPlaqueEngine) return;
            await (state.shareRenderPromise || Promise.resolve());
            const { p } = getSharePayload();
            const quality = mimeType === 'image/jpeg' ? 0.94 : 1.0;
            await PantherPlaqueEngine.downloadPlaque(document.getElementById('store-plaque-canvas'), p, state.shareFormat || 'story', mimeType, quality);
            showToast(mimeType === 'image/jpeg' ? 'Placa JPG liviana descargada' : 'Placa PNG HD descargada');
        }
        async function copyStorePlaqueImg() {
            if (!window.PantherPlaqueEngine) return;
            await (state.shareRenderPromise || Promise.resolve());
            const ok = await PantherPlaqueEngine.copyPlaqueImage(document.getElementById('store-plaque-canvas'));
            showToast(ok ? 'Imagen de placa copiada al portapapeles' : 'Usá Descargar PNG HD en este navegador');
        }
        async function shareStoreNetwork(net) {
            await (state.shareRenderPromise || Promise.resolve());
            const { p, url, text } = getSharePayload(net);
            if (window.PantherPlaqueEngine) {
                await PantherPlaqueEngine.shareToNetwork({
                    network: net,
                    canvas: document.getElementById('store-plaque-canvas'),
                    product: p,
                    cfg: CFG,
                    caption: text,
                    productUrl: url,
                    formatKey: state.shareFormat || 'story',
                    onStatus: (msg) => showToast(msg),
                });
            }
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const sm = document.getElementById('share-modal');
                if (sm && !sm.classList.contains('hidden')) closeShareModal();
            }
        });
        function copyShareLink() { const { url } = getSharePayload(); copyText(url, 'Enlace del producto copiado'); }

        function openDualSizeGuide(tab = 'botines') { switchSizeGuideTab(tab); document.getElementById('size-guide-modal').classList.remove('hidden'); }
        function closeDualSizeGuide() { document.getElementById('size-guide-modal').classList.add('hidden'); }
        function switchSizeGuideTab(tab) {
            const isB = tab === 'botines';
            document.getElementById('sg-tab-botines').className = `py-2 rounded-lg text-xs font-bold uppercase ${isB ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
            document.getElementById('sg-tab-ropa').className = `py-2 rounded-lg text-xs font-bold uppercase ${!isB ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
            document.getElementById('sg-content-botines').classList.toggle('hidden', !isB);
            document.getElementById('sg-content-ropa').classList.toggle('hidden', isB);
        }

        function openTrackingModal() { document.getElementById('tracking-modal').classList.remove('hidden'); }
        function closeTrackingModal() { document.getElementById('tracking-modal').classList.add('hidden'); }
        function searchOrderTracking() {
            const code = document.getElementById('tracking-code-input').value.trim().toUpperCase();
            const res = document.getElementById('tracking-result');
            if (!code) return;
            res.classList.remove('hidden');
            res.innerHTML = `<p class="text-zinc-400">Buscando pedido <strong>${code}</strong>...</p>`;

            fetch(`?c=Home&a=tracking&code=${encodeURIComponent(code)}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.found) {
                        res.innerHTML = `<p class="text-red-400">${data.message}</p>`;
                        return;
                    }
                    const steps = ['Pedido Confirmado', 'Control de Calidad', 'Despachado', 'Entregado'];
                    const currentStep = data.step || 1;
                    res.innerHTML = `
                        <div class="flex justify-between border-b border-pantherBorder pb-2">
                            <strong class="text-amberBright font-mono">${data.orderId}</strong>
                            <span class="text-emeraldDeal">${data.eta || 'En preparación'}</span>
                        </div>
                        <p class="text-[11px] text-zinc-400">Cliente: <strong class="text-white">${data.buyerName}</strong> · Pago: <strong class="uppercase text-amberBright">${data.estadoPago}</strong></p>
                        <div class="space-y-2 pt-1">${steps.map((s, i) => `<div class="flex items-center gap-2.5 ${i < currentStep ? 'text-white' : 'text-zinc-500'}"><span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] font-bold ${i < currentStep ? 'bg-emeraldDeal text-pureBlack' : 'bg-pantherSurface'}">${i < currentStep ? '✓' : i + 1}</span><span>${s}</span></div>`).join('')}</div>
                        <button onclick="openWADirect('Hola! Quiero consultar por mi pedido ${data.orderId}')" class="w-full mt-2 py-2 rounded-xl bg-waGreen/15 border border-waGreen/40 text-waGreen font-bold uppercase text-[11px]">💬 Consultar por WhatsApp</button>`;
                })
                .catch(() => { res.innerHTML = `<p class="text-red-400">Error al consultar el pedido.</p>`; });
        }

        function toggleCompare(pid) {
            if (state.compareList.includes(pid)) { state.compareList = state.compareList.filter(x => x !== pid); showToast('Quitado del comparador'); }
            else {
                if (state.compareList.length >= 3) { showToast('Máximo 3 productos en el comparador'); return; }
                state.compareList.push(pid); showToast('Agregado al comparador');
            }
            updateHeaderBadges(); renderProducts(); refreshShowcaseTracksOnly();
        }
        function openCompareModal() {
            const items = state.compareList.map(id => PRODUCTS.find(p => p.id === id)).filter(Boolean);
            const box = document.getElementById('compare-content');
            if (!items.length) {
                box.innerHTML = `<p class="text-center text-xs text-zinc-400 py-10">Agregá hasta 3 productos usando el botón Comparar de las tarjetas.</p>`;
            } else {
                box.innerHTML = `<div class="grid grid-cols-${items.length} gap-3 min-w-[480px]">${items.map(p => `
                    <div class="p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2 text-xs">
                        <div class="flex justify-between"><span class="text-[10px] text-amberBright font-bold">${p.category}</span><button onclick="toggleCompare('${p.id}'); openCompareModal();" class="text-zinc-500 hover:text-red-400">✕</button></div>
                        <img src="${(p.images && p.images[0]) || ''}" class="w-full aspect-square object-cover rounded-xl">
                        <h4 class="font-brand font-bold italic text-sm text-white uppercase">${p.name}</h4>
                        <p class="text-emeraldDeal font-bold">Transf: ${formatARS(getTransferPrice(p.listPrice))}</p>
                        <p class="text-zinc-400">Lista: ${formatARS(p.listPrice)} (${CFG.cuotas || 6}x ${formatARS(getInstallmentPrice(p.listPrice))})</p>
                        <p class="text-amberBright">★ ${p.rating} · ${(p.tags && p.tags[0]) || ''}</p>
                        <button onclick="quickAddToCart('${p.id}')" class="w-full py-2 rounded-xl bg-amberGold text-pureBlack font-bold uppercase text-[10px]">+ Agregar</button>
                    </div>`).join('')}</div>`;
            }
            document.getElementById('compare-modal').classList.remove('hidden');
        }
        function closeCompareModal() { document.getElementById('compare-modal').classList.add('hidden'); }
        function openFAQModal() { document.getElementById('faq-modal').classList.remove('hidden'); }
        function closeFAQModal() { document.getElementById('faq-modal').classList.add('hidden'); }

        function toggleWishlist(id) {
            state.wishlist = state.wishlist.includes(id) ? state.wishlist.filter(x => x !== id) : [...state.wishlist, id];
            localStorage.setItem('bag_wishlist', JSON.stringify(state.wishlist));
            updateHeaderBadges(); renderProducts(); refreshShowcaseTracksOnly();
            showToast(state.wishlist.includes(id) ? 'Guardado en Favoritos' : 'Quitado de Favoritos');
        }
        function updateHeaderBadges() {
            const wb = document.getElementById('wishlist-badge'); wb.textContent = state.wishlist.length; wb.classList.toggle('hidden', state.wishlist.length === 0);
            const cb = document.getElementById('compare-badge'); cb.textContent = state.compareList.length; cb.classList.toggle('hidden', state.compareList.length === 0);
        }

        // ==========================================
        // CARRITO, CUPÓN DB, ENVÍO & CHECKOUT REAL
        // ==========================================
        function calculateShipping(ctx) {
            const cp = document.getElementById(ctx === 'modal' ? 'modal-cp-input' : 'cart-cp-input').value.trim();
            if (cp.length < 4) { showToast('Ingresá un Código Postal válido'); return; }
            const prefs = CFG.shipPrefPrefixes || ['1', '8'];
            const isPref = prefs.some(pr => cp.startsWith(pr));
            const cost = isPref ? (CFG.shipPref || 6500) : (CFG.shipBase || 8500);
            state.customShippingCost = cost;
            const msg = `CP ${cp}: Andreani a domicilio ${formatARS(cost)} (24/48hs) · GRATIS superando ${formatARS(CFG.freeThreshold || 150000)}.`;
            if (ctx === 'modal') document.getElementById('modal-cp-result').textContent = msg;
            updateCartUI();
            showToast(`Envío calculado para CP ${cp}`);
        }

        function quickAddToCart(id) {
            const p = PRODUCTS.find(x => x.id === id); if (!p) return;
            const prefColor = state.cardSelectedColor[id];
            if (p.variants && p.variants.length) {
                const firstAvail = (prefColor && p.variants.find(v => v.color === prefColor && v.stock > 0))
                    || p.variants.find(v => v.stock > 0);
                if (!firstAvail) { showToast('Producto sin stock disponible'); return; }
                addItemToCart(p, firstAvail.color, firstAvail.talle, 1);
            } else {
                addItemToCart(p, prefColor || (p.colors && p.colors[0]) || 'Único', (p.sizes && p.sizes[0]) || 'Único', 1);
            }
        }
        function addFromModalToCart() {
            addItemToCart(state.activeProduct, state.modalColor, state.modalSize, state.modalQty);
            closeProductModal(); openCart();
        }
        function addItemToCart(p, color, size, qty) {
            const v = findProductVariant(p, color, size);
            if (p.variants && p.variants.length) {
                if (!v || v.stock <= 0) { showToast('Sin stock para esa variante'); return; }
            }
            const key = `${p.id}-${color}-${size}`;
            const ex = state.cart.find(i => i.key === key);
            const newQty = (ex ? ex.qty : 0) + qty;
            if (v && newQty > v.stock) {
                showToast(`Stock máximo disponible: ${v.stock} u.`);
                return;
            }
            const itemImg = (p.colorImages && p.colorImages[color]) || (p.images && p.images[0]) || '';
            if (ex) ex.qty = newQty;
            else state.cart.push({
                key, productId: p.dbId, varianteId: v ? v.id : 0,
                name: p.name, listPrice: p.listPrice, image: itemImg,
                color, size, qty
            });
            persistCart(); updateCartUI();
            showToast(`${p.name} agregado al carrito`);
        }
        function persistCart() { localStorage.setItem('bag_cart', JSON.stringify(state.cart)); }
        function openCart() { document.getElementById('cart-backdrop').classList.remove('hidden'); document.getElementById('cart-drawer').classList.remove('translate-x-full'); }
        function closeCart() { document.getElementById('cart-backdrop').classList.add('hidden'); document.getElementById('cart-drawer').classList.add('translate-x-full'); }
        function updateCartQty(k, d) {
            const it = state.cart.find(i => i.key === k); if (!it) return;
            const p = PRODUCTS.find(x => x.dbId === it.productId);
            const v = p ? findProductVariant(p, it.color, it.size) : null;
            const target = it.qty + d;
            if (v && target > v.stock) { showToast(`Máximo en stock: ${v.stock} u.`); return; }
            it.qty = target;
            if (it.qty <= 0) state.cart = state.cart.filter(i => i.key !== k);
            persistCart(); updateCartUI();
        }
        function removeCartItem(k) { state.cart = state.cart.filter(i => i.key !== k); persistCart(); updateCartUI(); }

        function applyPromoCode() {
            const code = document.getElementById('promo-input').value.trim().toUpperCase();
            const t = getCartTotals();
            fetch('?c=Cart&a=apply_coupon', {
                method: 'POST', headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code, subtotal: t.subtotal })
            }).then(res => res.json()).then(d => {
                if (d.valid) {
                    state.promoCode = d.codigo; state.promoPct = Number(d.porcentaje);
                    updateCartUI();
                    showToast(`Cupón ${d.codigo} (-${d.porcentaje}%) aplicado`);
                } else {
                    state.promoCode = ''; state.promoPct = 0;
                    updateCartUI();
                    showToast(d.message || 'Cupón inválido');
                }
            }).catch(() => showToast('Error al validar cupón'));
        }

        function getCartTotals() {
            const subtotal = state.cart.reduce((a, i) => a + (i.listPrice * i.qty), 0);
            const couponDiscount = state.promoPct > 0 ? Math.round(subtotal * (state.promoPct / 100)) : 0;
            const afterCoupon = Math.max(0, subtotal - couponDiscount);
            const freeThreshold = CFG.freeThreshold || 150000;
            const baseShip = state.customShippingCost || CFG.shipBase || 8500;
            const shipping = subtotal === 0 ? 0 : (afterCoupon >= freeThreshold ? 0 : baseShip);
            const totalMP = afterCoupon + shipping;
            const trFactor = 1 - ((CFG.transferPct || 15) / 100);
            const totalTransfer = Math.round(afterCoupon * trFactor) + shipping;
            return { subtotal, couponDiscount, afterCoupon, shipping, totalMP, totalTransfer, freeThreshold };
        }

        function updateCartUI() {
            const count = state.cart.reduce((a, i) => a + i.qty, 0);
            document.getElementById('cart-badge').textContent = count;
            document.getElementById('cart-items-subtitle').textContent = `${count} artículos`;
            const list = document.getElementById('cart-items-list');
            document.getElementById('checkout-btn').disabled = !state.cart.length;
            list.innerHTML = !state.cart.length
                ? `<div class="py-16 text-center text-xs text-zinc-400">Tu carrito está vacío.</div>`
                : state.cart.map(i => `
                <div class="flex gap-3 p-2.5 rounded-2xl bg-pantherCard border border-pantherBorder">
                    <img src="${i.image}" onerror="this.style.opacity='0.2'" class="w-14 h-14 rounded-xl object-cover bg-pureBlack shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between"><h4 class="text-xs font-bold text-white truncate">${i.name}</h4><button onclick="removeCartItem('${i.key}')" class="text-zinc-500 hover:text-red-400">×</button></div>
                        <p class="text-[10px] text-zinc-400">${i.color} · Talle ${i.size}</p>
                        <div class="flex items-center justify-between mt-1.5">
                            <div class="flex items-center gap-2 bg-pureBlack border border-pantherBorder rounded-lg px-2 py-0.5 text-xs"><button onclick="updateCartQty('${i.key}',-1)">-</button><span>${i.qty}</span><button onclick="updateCartQty('${i.key}',1)">+</button></div>
                            <span class="font-display font-bold text-xs text-white">${formatARS(i.listPrice * i.qty)}</span>
                        </div>
                    </div>
                </div>`).join('');

            const t = getCartTotals();
            document.getElementById('free-shipping-bar').style.width = `${Math.min(100, (t.afterCoupon / t.freeThreshold) * 100)}%`;
            document.getElementById('free-shipping-text').innerHTML = t.afterCoupon >= t.freeThreshold ? '<strong class="text-emeraldDeal">¡Tenés ENVÍO GRATIS!</strong>' : `Sumá <strong class="text-amberBright">${formatARS(t.freeThreshold - t.afterCoupon)}</strong> para Envío GRATIS`;
            document.getElementById('cart-subtotal').textContent = formatARS(t.subtotal);
            document.getElementById('cart-discount-row').classList.toggle('hidden', state.promoPct <= 0 || t.subtotal === 0);
            document.getElementById('cart-discount-label').textContent = `Cupón ${state.promoCode} (-${state.promoPct}%)`;
            document.getElementById('cart-discount').textContent = `-${formatARS(t.couponDiscount)}`;
            document.getElementById('cart-shipping').textContent = t.shipping === 0 ? 'GRATIS' : formatARS(t.shipping);
            document.getElementById('cart-total').textContent = formatARS(t.totalMP);
            document.getElementById('cart-transfer-preview').textContent = formatARS(t.totalTransfer);
        }

        function openCheckoutModal() {
            if (!state.cart.length) return; closeCart();
            document.getElementById('checkout-step-1').classList.remove('hidden');
            document.getElementById('checkout-step-2').classList.add('hidden');
            document.getElementById('checkout-step-3').classList.add('hidden');
            document.getElementById('checkout-step-badge').textContent = 'Paso 1 de 2';
            document.getElementById('checkout-step-title').textContent = 'Datos de Entrega';
            document.getElementById('checkout-modal').classList.remove('hidden');
        }
        function closeCheckoutModal() { document.getElementById('checkout-modal').classList.add('hidden'); }
        function goToCheckoutStep2() {
            const name = document.getElementById('chk-name').value.trim(), phone = document.getElementById('chk-phone').value.trim(), email = document.getElementById('chk-email').value.trim(), addr = document.getElementById('chk-address').value.trim();
            const err = document.getElementById('chk-step1-error');
            if (!name || !phone || !email || !addr) { err.textContent = 'Completá Nombre, WhatsApp, Email y Dirección.'; err.classList.remove('hidden'); return; }
            err.classList.add('hidden');
            document.getElementById('checkout-step-1').classList.add('hidden');
            document.getElementById('checkout-step-2').classList.remove('hidden');
            document.getElementById('checkout-step-badge').textContent = 'Paso 2 de 2';
            document.getElementById('checkout-step-title').textContent = 'Elegí cómo pagar';
            const t = getCartTotals();
            document.getElementById('tab-mp-amount').textContent = formatARS(t.totalMP);
            document.getElementById('tab-transfer-amount').textContent = formatARS(t.totalTransfer);
            document.getElementById('transfer-final-amount').textContent = formatARS(t.totalTransfer);
            document.getElementById('qr-mp-amount').textContent = formatARS(t.totalMP);
            selectPaymentMethod(state.payMethod); selectMPSubTab(state.mpSubTab); renderMPInstallments();
        }
        function backToCheckoutStep1() { document.getElementById('checkout-step-2').classList.add('hidden'); document.getElementById('checkout-step-1').classList.remove('hidden'); }
        function selectPaymentMethod(m) {
            state.payMethod = m;
            document.getElementById('pay-tab-mp').className = `p-3 rounded-2xl border-2 text-left ${m === 'mp' ? 'border-mpBlue bg-mpBlue/10' : 'border-pantherBorder bg-pureBlack opacity-75'}`;
            document.getElementById('pay-tab-transfer').className = `p-3 rounded-2xl border-2 text-left ${m === 'transfer' ? 'border-emeraldDeal bg-emeraldDeal/10' : 'border-pantherBorder bg-pureBlack opacity-75'}`;
            document.getElementById('panel-mp').classList.toggle('hidden', m !== 'mp');
            document.getElementById('panel-transfer').classList.toggle('hidden', m !== 'transfer');
        }
        function renderMPInstallments() {
            const t = getCartTotals();
            const maxC = CFG.cuotas || 6;
            const opts = [...new Set([1, Math.min(3, maxC), maxC])].sort((a,b) => a-b);
            document.getElementById('mp-installments-grid').innerHTML = opts.map(n => `
                <button onclick="state.mpInstallments=${n}; renderMPInstallments();" class="p-2 rounded-xl border text-center ${state.mpInstallments === n ? 'border-mpBlue bg-mpBlue/15 text-white' : 'border-pantherBorder bg-pureBlack text-zinc-400'}">
                    <p class="text-xs font-bold">${n} ${n === 1 ? 'pago' : 'cuotas'}</p><p class="text-[10px] text-mpBlue">${formatARS(Math.round(t.totalMP / n))}</p>
                </button>`).join('');
        }
        function selectMPSubTab(tab) {
            state.mpSubTab = tab;
            ['card', 'account', 'qr'].forEach(k => {
                document.getElementById(`mp-sub-${k}`).className = `flex-1 py-1.5 rounded-lg text-[11px] font-semibold ${tab === k ? 'bg-mpBlue text-white' : 'text-zinc-400'}`;
                document.getElementById(`mp-view-${k}`).classList.toggle('hidden', tab !== k);
            });
        }
        function formatCardPreview() {
            const raw = document.getElementById('mp-card-number').value.replace(/\D/g, '').slice(0, 16);
            const f = raw.replace(/(.{4})/g, '$1 ').trim(); document.getElementById('mp-card-number').value = f;
            document.getElementById('card-preview-num').textContent = f || '•••• •••• •••• ••••';
            document.getElementById('card-preview-name').textContent = document.getElementById('mp-card-holder').value.trim().toUpperCase() || 'TITULAR';
            document.getElementById('card-preview-exp').textContent = document.getElementById('mp-card-exp').value.trim() || 'MM/AA';
        }
        function handleReceiptUpload(e) {
            const f = e.target.files[0]; if (!f) return;
            state.receiptFile = f; document.getElementById('receipt-label').textContent = `✓ ${f.name}`; showToast('Comprobante adjuntado');
        }

        function processMercadoPagoPayment() {
            const err = document.getElementById('mp-error');
            if (CFG.mpModo !== 'produccion' && state.mpSubTab === 'card' && (document.getElementById('mp-card-number').value.replace(/\D/g, '').length < 13 || document.getElementById('mp-card-cvv').value.trim().length < 3)) {
                err.textContent = 'Ingresá número de tarjeta válido y CVV.'; err.classList.remove('hidden'); return;
            }
            err.classList.add('hidden');
            submitOrderToServer('mercadopago');
        }
        function confirmTransferPayment() {
            submitOrderToServer('transferencia');
        }

        function submitOrderToServer(metodoPago) {
            document.getElementById('checkout-step-2').classList.add('hidden');
            document.getElementById('checkout-step-3').classList.remove('hidden');
            document.getElementById('processing-state').classList.remove('hidden');
            document.getElementById('ticket-state').classList.add('hidden');

            const fd = new FormData();
            fd.append('nombre', document.getElementById('chk-name').value.trim());
            fd.append('telefono', document.getElementById('chk-phone').value.trim());
            fd.append('email', document.getElementById('chk-email').value.trim());
            fd.append('dni', document.getElementById('chk-dni').value.trim());
            fd.append('direccion', document.getElementById('chk-address').value.trim());
            fd.append('codigo_postal', document.getElementById('chk-zip').value.trim());
            fd.append('localidad', document.getElementById('chk-city').value.trim());
            fd.append('metodo_pago', metodoPago);
            fd.append('mp_submetodo', state.mpSubTab);
            fd.append('mp_cuotas', state.mpInstallments);
            fd.append('cupon_codigo', state.promoCode || '');
            fd.append('items_json', JSON.stringify(state.cart));
            if (metodoPago === 'transferencia' && state.receiptFile) {
                fd.append('comprobante', state.receiptFile);
            }

            fetch('?c=Checkout&a=submit', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        document.getElementById('checkout-step-3').classList.add('hidden');
                        document.getElementById('checkout-step-2').classList.remove('hidden');
                        const errEl = document.getElementById(metodoPago === 'mercadopago' ? 'mp-error' : 'transfer-error');
                        errEl.textContent = data.message || 'Error al procesar el pedido.';
                        errEl.classList.remove('hidden');
                        return;
                    }
                    if (data.redirectUrl) {
                        state.cart = []; state.promoCode = ''; state.promoPct = 0; persistCart();
                        window.location.href = data.redirectUrl;
                        return;
                    }
                    const ord = data.order;
                    state.lastOrderInfo = ord;
                    document.getElementById('processing-state').classList.add('hidden');
                    document.getElementById('ticket-state').classList.remove('hidden');
                    document.getElementById('ticket-status-text').textContent = ord.statusText;
                    document.getElementById('ticket-order-id').textContent = ord.orderId;
                    document.getElementById('ticket-method').textContent = ord.methodLabel;
                    document.getElementById('ticket-summary').innerHTML = `
                        <p class="text-zinc-400">Cliente: <strong class="text-white">${ord.buyerName}</strong></p>
                        ${ord.items.map(i => `<div class="flex justify-between text-zinc-300"><span>${i.cantidad}x ${i.producto_nombre} (${i.talle})</span><span class="text-white">${formatARS(i.precio_unitario * i.cantidad)}</span></div>`).join('')}
                        <div class="flex justify-between text-amberBright font-bold pt-2 border-t border-pantherBorder"><span>TOTAL</span><span>${formatARS(ord.finalAmount)}</span></div>`;
                })
                .catch(() => {
                    document.getElementById('checkout-step-3').classList.add('hidden');
                    document.getElementById('checkout-step-2').classList.remove('hidden');
                    showToast('Error de conexión con el servidor');
                });
        }

        function notifyOrderWhatsApp() {
            if (!state.lastOrderInfo) return;
            const o = state.lastOrderInfo;
            openWADirect(`Hola *${CFG.nombreTienda || 'BOTINES ALTA GAMA'}*! Pedido *${o.orderId}*\nCliente: ${o.buyerName}\nPago: ${o.methodLabel}\nTotal: ${formatARS(o.finalAmount)}`);
        }
        function finishAndResetOrder() { state.cart = []; state.promoCode = ''; state.promoPct = 0; state.receiptFile = null; persistCart(); updateCartUI(); closeCheckoutModal(); window.location.reload(); }

        // ==========================================
        // EVENTOS & UTILIDADES
        // ==========================================
        function setupEvents() {
            document.getElementById('filter-search').addEventListener('input', (e) => { syncCatalogSearch(e.target.value); });
            document.getElementById('filter-category').addEventListener('change', (e) => { state.category = e.target.value; renderQuickCategoryPills(); renderProducts(); });
            document.getElementById('filter-price').addEventListener('input', (e) => { state.maxPrice = Number(e.target.value); document.getElementById('price-range-value').textContent = formatARS(state.maxPrice); renderProducts(); });
            document.getElementById('sort-select').addEventListener('change', (e) => { state.sort = e.target.value; renderProducts(); });

            document.getElementById('reel-tap-zone').addEventListener('click', () => {
                const now = Date.now();
                if (now - state.lastTapTime < 280) triggerDoubleTapLike(); else toggleReelPlay();
                state.lastTapTime = now;
            });
            const st = document.getElementById('reel-stage');
            st.addEventListener('touchstart', (e) => { state.touchStartY = e.touches[0].clientY; }, { passive: true });
            st.addEventListener('touchend', (e) => { const d = state.touchStartY - e.changedTouches[0].clientY; if (Math.abs(d) > 50) { d > 0 ? nextReel() : prevReel(); } }, { passive: true });

            const zBox = document.getElementById('modal-zoom-container'), zImg = document.getElementById('modal-main-img'), zHint = document.getElementById('zoom-hint');
            zBox.addEventListener('mousemove', (e) => {
                if (zImg.style.display === 'none') return;
                const r = zBox.getBoundingClientRect();
                zImg.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
                zImg.style.transform = 'scale(2.2)'; zHint.style.opacity = '0';
            });
            zBox.addEventListener('mouseleave', () => { if (!state.touchZoomed) { zImg.style.transform = 'scale(1)'; zHint.style.opacity = '1'; } });
            zBox.addEventListener('click', (e) => {
                if (window.innerWidth >= 1024 || zImg.style.display === 'none') return;
                state.touchZoomed = !state.touchZoomed;
                if (state.touchZoomed) { const r = zBox.getBoundingClientRect(); zImg.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`; zImg.style.transform = 'scale(2.2)'; zHint.style.opacity = '0'; }
                else { zImg.style.transform = 'scale(1)'; zHint.style.opacity = '1'; }
            });

            document.addEventListener('keydown', (e) => {
                if (!document.getElementById('reel-modal').classList.contains('hidden')) {
                    if (document.activeElement.id === 'reel-comment-input') return;
                    if (e.key === 'ArrowDown' || e.key === 'ArrowRight') { e.preventDefault(); nextReel(); }
                    else if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') { e.preventDefault(); prevReel(); }
                    else if (e.key === 'Escape') closeReelModal();
                    else if (e.key === ' ') { e.preventDefault(); toggleReelPlay(); }
                } else if (e.key === 'Escape') {
                    closeProductModal(); closeShareModal(); closeDualSizeGuide(); closeTrackingModal(); closeCompareModal(); closeFAQModal();
                }
            });
        }

        function copyText(text, msg) {
            const ta = document.createElement('textarea'); ta.value = text; document.body.appendChild(ta); ta.select();
            try { document.execCommand('copy'); } catch (e) {}
            document.body.removeChild(ta); showToast(msg);
        }

        function showToast(msg) {
            const c = document.getElementById('toast-container');
            const t = document.createElement('div');
            t.className = 'pointer-events-auto flex items-center gap-2 px-4 py-2.5 rounded-xl bg-pantherCard/95 border border-amberGold/55 text-white text-xs font-medium shadow-2xl backdrop-blur-md transition-all duration-300 translate-y-2 opacity-0';
            t.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-amberBright"></span><span>${msg}</span>`;
            c.appendChild(t);
            requestAnimationFrame(() => t.classList.remove('translate-y-2', 'opacity-0'));
            setTimeout(() => { t.classList.add('translate-y-2', 'opacity-0'); setTimeout(() => t.remove(), 300); }, 2400);
        }
    </script>
</body>
</html>
