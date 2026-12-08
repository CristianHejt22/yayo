<?php
$isDemoMode = empty($products);
$studioProducts = $isDemoMode ? [[
    'id'         => 'demo-1',
    'dbId'       => 0,
    'codigo'     => 'DEMO-PRO',
    'type'       => 'botines',
    'name'       => 'Botines Vapor Pro Pantera FG',
    'marca'      => 'Nike / Alta Gama',
    'category'   => 'Botines FG',
    'listPrice'  => 249900,
    'isOffer'    => true,
    'rating'     => 5.0,
    'badges'     => ['EDICIÓN PRO'],
    'tags'       => ['Tapones FG', 'Ultraliviano'],
    'colors'     => ['Obsidian', 'Ámbar'],
    'sizes'      => ['39', '40', '41', '42', '43'],
    'images'     => [],
    'specs'      => ['Suela tracción explosiva', 'Capellada ultraliviana', 'Garantía oficial'],
]] : $products;

$studioBoot = [
    'config' => [
        'nombreTienda'  => $config['nombre_tienda'] ?? 'BOTINES ALTA GAMA',
        'usuarioSocial' => ltrim((string)($config['usuario_social'] ?? 'botines_altagama.ok'), '@') ?: 'botines_altagama.ok',
        'waPhone'       => preg_replace('/[^0-9]/', '', (string)($config['whatsapp_numero'] ?? '54923992528515')) ?: '54923992528515',
        'transferPct'   => (float)($config['descuento_transferencia_pct'] ?? 15),
        'cuotas'        => max(1, (int)($config['cuotas_sin_interes'] ?? 6)),
    ],
    'products'               => $studioProducts,
    'plaqueCategorySettings' => $plaqueCategorySettings ?? ['feedOnly' => true, 'tintFeedPlaques' => true, 'items' => []],
    'colorsMap'              => array_merge(['Obsidian' => '#111115', 'Ámbar' => '#F5A623'], $colorsMap ?? []),
    'selectedId'             => $isDemoMode ? 'demo-1' : ($selectedId ?? ''),
    'storefrontOrigin'       => rtrim(baseUrl(''), '/') . '/',
    'fallbackLogoUrl'        => baseUrl('public/assets/img/panther-logo.png?v=3'),
];
?>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .plaque-slider {
        -webkit-appearance: none;
        appearance: none;
        height: 8px;
        border-radius: 9999px;
        background: #222229;
        outline: none;
        cursor: pointer;
    }
    .plaque-slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 22px;
        height: 22px;
        border-radius: 9999px;
        background: #F5A623;
        border: 2px solid #050505;
        box-shadow: 0 0 10px rgba(245, 166, 35, 0.45);
        cursor: pointer;
    }
    .plaque-slider::-moz-range-thumb {
        width: 22px;
        height: 22px;
        border-radius: 9999px;
        background: #F5A623;
        border: 2px solid #050505;
        box-shadow: 0 0 10px rgba(245, 166, 35, 0.45);
        cursor: pointer;
    }
    #admin-plaque-canvas { max-height: 25vh; }
    #admin-preview-card.preview-expanded #admin-plaque-canvas { max-height: 54vh; }
    @media (min-width: 640px) and (max-width: 1279px) {
        #admin-plaque-canvas { max-height: 30vh; }
        #admin-preview-card.preview-expanded #admin-plaque-canvas { max-height: 58vh; }
    }
    @media (max-width: 1279px) {
        .studio-mobile-hidden { display: none !important; }
    }
    @media (min-width: 1280px) {
        #admin-plaque-canvas,
        #admin-preview-card.preview-expanded #admin-plaque-canvas { max-height: 76vh !important; }
    }
</style>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 sm:gap-4 mb-2.5 sm:mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Marketing, SEO & Social Studio</p>
        <h2 class="font-brand font-bold italic text-xl sm:text-2xl text-white uppercase leading-tight">Placas Pro & Difusión en Redes</h2>
        <p class="hidden sm:block text-xs text-zinc-400 mt-0.5">Diseñá placas estilo estadio, copiá textos optimizados por red y generá enlaces con vista previa profesional.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="?c=Home&a=sitemap" target="_blank" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-[11px] font-semibold text-zinc-300 transition">🗺️ Sitemap SEO</a>
        <a href="?c=Admin&a=productos" class="px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-[11px] sm:text-xs font-semibold text-zinc-200 transition">← Catálogo</a>
    </div>
</div>

<?php if ($isDemoMode): ?>
    <div class="bg-amberGold/10 border border-amberGold/40 rounded-2xl p-3 sm:p-4 mb-4 sm:mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-zinc-200">
            <strong class="text-amberBright uppercase">Vista previa de muestra:</strong> todavía no hay productos reales en la base de datos. Ya podés probar temas, formatos y previsualización social.
        </div>
        <a href="?c=Admin&a=producto_create" class="shrink-0 px-4 py-2 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase text-center">+ Crear Primer Producto</a>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-12 xl:grid-rows-[auto_1fr] gap-3 sm:gap-6 items-start pb-28 xl:pb-0">
    <!-- Vista Previa Placa (Arriba & Fija en Móvil, Columna Derecha en Desktop) -->
    <div id="admin-preview-card" class="order-1 xl:order-none xl:col-span-7 xl:col-start-6 xl:row-start-1 sticky top-16 z-20 xl:static bg-pantherCard/95 backdrop-blur-md border border-pantherBorder rounded-2xl sm:rounded-3xl p-2 sm:p-5 flex flex-col items-center shadow-2xl xl:shadow-none">
        <div class="w-full flex flex-wrap items-center justify-between gap-1.5 sm:gap-2 border-b border-pantherBorder pb-1.5 sm:pb-3 mb-1.5 sm:mb-4">
            <div class="flex items-center gap-1.5 min-w-0">
                <button type="button" onclick="cycleAdminFormatMobile()" title="Cambiar formato rápido" class="xl:pointer-events-none px-2.5 py-1 rounded-full bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase whitespace-nowrap">
                    <span id="admin-preview-badge">9:16 · 1080 × 1920</span>
                </button>
                <span id="admin-preview-hint" class="hidden sm:inline text-[11px] text-zinc-400 truncate"></span>
                <span id="admin-rendering-ind" class="hidden text-[10px] sm:text-[11px] text-amberGold font-semibold animate-pulse">Renderizando...</span>
            </div>
            <div class="flex items-center gap-1 sm:gap-1.5 shrink-0">
                <button type="button" id="admin-drag-toggle-btn" onclick="toggleAdminDragMove()" class="px-2 sm:px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder text-[10px] font-bold text-zinc-300 hover:border-amberGold transition">
                    ✋ Mover
                </button>
                <button type="button" id="admin-pin-toggle-btn" onclick="toggleAdminPreviewPin()" class="xl:hidden px-2 py-1 rounded-lg bg-amberGold/15 border border-amberGold/40 text-[10px] font-bold text-amberBright transition">
                    📌 Fija
                </button>
                <button type="button" id="admin-expand-toggle-btn" onclick="toggleAdminPreviewExpand()" class="xl:hidden px-2 py-1 rounded-lg bg-pureBlack border border-pantherBorder text-[10px] font-bold text-zinc-300 transition">
                    ⤢ Grande
                </button>
            </div>
        </div>

        <div id="admin-preview-stage" class="w-full flex items-center justify-center bg-pureBlack border border-pantherBorder rounded-xl sm:rounded-2xl p-1.5 sm:p-4 min-h-[145px] sm:min-h-[380px] transition-all">
            <canvas id="admin-plaque-canvas" style="aspect-ratio: 9 / 16;" class="max-w-full w-auto h-auto rounded-lg sm:rounded-xl shadow-2xl border border-white/10 object-contain touch-pan-y select-none transition-[max-height] duration-200"></canvas>
        </div>

        <p id="admin-drag-hint" class="hidden text-[10px] text-amberBright font-semibold mt-1 text-center">✋ Deslizá el dedo dentro de la imagen para encuadrar. Tocá "✓ Listo" para volver a deslizar la página.</p>

        <!-- Barra rápida móvil bajo la vista previa -->
        <div class="xl:hidden w-full grid grid-cols-4 gap-1.5 mt-1.5">
            <button type="button" onclick="downloadAdminPlaque('image/png')" class="py-2 px-1 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-extrabold text-[10px] uppercase tracking-tight">⬇ PNG</button>
            <button type="button" onclick="downloadAdminPlaque('image/jpeg')" class="py-2 px-1 rounded-xl bg-emeraldDeal/20 border border-emeraldDeal/45 text-emeraldDeal font-extrabold text-[10px] uppercase tracking-tight">⚡ JPG</button>
            <button type="button" onclick="resetAdminImageTransform()" class="py-2 px-1 rounded-xl bg-pureBlack border border-amberGold/45 text-amberBright font-bold text-[10px] uppercase tracking-tight">↺ 100%</button>
            <button type="button" onclick="shareAdminNetwork('native')" class="py-2 px-1 rounded-xl bg-pantherSurface border border-white/15 text-white font-bold text-[10px] uppercase tracking-tight">📱 Subir</button>
        </div>
    </div>

    <!-- Panel de Controles (Pestañas Táctiles en Móvil / Completo en Desktop) -->
    <div id="admin-studio-panel" class="order-2 xl:order-none xl:col-span-5 xl:col-start-1 xl:row-start-1 xl:row-span-2 bg-pantherCard border border-pantherBorder rounded-2xl sm:rounded-3xl p-3.5 sm:p-5 space-y-4 sm:space-y-5">
        <!-- Cabecera compacta móvil + interruptor "Ver todo" -->
        <div class="xl:hidden flex items-center justify-between gap-2 border-b border-pantherBorder pb-2.5">
            <span id="admin-mobile-section-label" class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">👟 Foto &amp; Producto</span>
            <button type="button" id="admin-show-all-btn" onclick="toggleAdminMobileShowAll()" class="px-2.5 py-1 rounded-full bg-pureBlack border border-pantherBorder text-[10px] font-bold text-zinc-300">
                📋 Ver todo
            </button>
        </div>

        <!-- TAB 1: PRODUCTO & FOTO -->
        <section data-studio-section="foto" class="studio-section space-y-4">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">1. Elegí Producto</label>
                <select id="admin-plaque-product" onchange="onAdminProductChange()" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-3 text-sm sm:text-xs text-white focus:outline-none focus:border-amberGold">
                    <?php foreach ($studioProducts as $pr): ?>
                        <option value="<?= e($pr['id']) ?>" <?= ($studioBoot['selectedId'] === (string)$pr['id']) ? 'selected' : '' ?>>
                            <?= e($pr['name']) ?> — <?= formatARS($pr['listPrice']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="space-y-3">
                <div id="admin-plaque-colors-wrap" class="hidden space-y-2">
                    <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">Color del producto</label>
                    <div id="admin-plaque-product-colors" class="flex flex-wrap gap-1.5"></div>
                </div>

                <div id="admin-plaque-gallery-wrap">
                    <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-2">Foto del producto</label>
                    <div id="admin-plaque-gallery" class="flex gap-2 overflow-x-auto pb-1.5"></div>
                </div>
                <label class="flex items-center justify-between gap-2 px-3.5 py-3 sm:py-2.5 rounded-xl bg-pureBlack border border-dashed border-pantherBorder hover:border-amberGold cursor-pointer text-xs sm:text-[11px] text-zinc-300">
                    <span>📷 Usar foto propia / cámara</span>
                    <span class="px-2.5 py-1 rounded-lg bg-pantherCard text-amberBright font-bold text-[10px] shrink-0">Elegir archivo</span>
                    <input type="file" id="admin-custom-photo" accept="image/*" data-no-auto-opt="1" onchange="uploadTempPlaquePhoto(this)" class="hidden">
                </label>
            </div>
        </section>

        <!-- TAB 2: TAMAÑO & COLORES DEGRADÉ -->
        <section data-studio-section="degrade" class="studio-section space-y-3.5">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">2. Tamaño &amp; Colores Degradé</label>
                <div class="grid grid-cols-2 gap-2 mb-3" id="admin-plaque-formats">
                    <button type="button" data-format="story" onclick="selectAdminFormat('story')" class="fmt-btn p-2.5 rounded-xl border text-left min-h-[54px]">
                        <p class="font-bold text-xs">📱 Historia / Reel (9:16)</p>
                        <p class="text-[10px] opacity-75">1080 × 1920 · IG/TikTok/WA</p>
                    </button>
                    <button type="button" data-format="portrait" onclick="selectAdminFormat('portrait')" class="fmt-btn p-2.5 rounded-xl border text-left min-h-[54px]">
                        <p class="font-bold text-xs">📸 Post Vertical (4:5)</p>
                        <p class="text-[10px] opacity-75">1080 × 1350 · IG Feed Pro</p>
                    </button>
                    <button type="button" data-format="post" onclick="selectAdminFormat('post')" class="fmt-btn p-2.5 rounded-xl border text-left min-h-[54px]">
                        <p class="font-bold text-xs">🟩 Cuadrado (1:1)</p>
                        <p class="text-[10px] opacity-75">1080 × 1080 · IG/FB/WA</p>
                    </button>
                    <button type="button" data-format="landscape" onclick="selectAdminFormat('landscape')" class="fmt-btn p-2.5 rounded-xl border text-left min-h-[54px]">
                        <p class="font-bold text-xs">🖼️ Banner (16:9)</p>
                        <p class="text-[10px] opacity-75">1920 × 1080 · FB / X / Web</p>
                    </button>
                </div>

                <!-- PANEL DE COLOR PARA FEED 4:5 Y 1:1 (SOLO CATEGORÍAS FIJAS, SIMPLE Y DIRECTO) -->
                <div id="admin-feed-category-card" class="hidden p-3 rounded-2xl bg-pureBlack border border-amberGold/35 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amberBright">🎨 Colores Fijos por Categoría (4:5 y 1:1)</span>
                            <p class="text-[10px] text-zinc-400">Fijá y guardá el color de las categorías seleccionadas para 4:5 y 1:1.</p>
                        </div>
                        <div class="inline-flex rounded-xl bg-pantherCard border border-pantherBorder p-0.5 shrink-0">
                            <button type="button" id="feed-surface-dark-btn" onclick="setFeedSurfaceMode('neon')" class="px-2 py-1 rounded-lg text-[10px] font-bold transition">🌙 Oscuro</button>
                            <button type="button" id="feed-surface-light-btn" onclick="setFeedSurfaceMode('clean')" class="px-2 py-1 rounded-lg text-[10px] font-bold transition">☀️ Blanco</button>
                        </div>
                    </div>

                    <div id="admin-plaque-categories" class="space-y-1.5 max-h-none xl:max-h-[260px] overflow-visible xl:overflow-y-auto pr-0.5"></div>

                    <!-- Paleta rápida de 1 toque para la categoría activa -->
                    <div class="flex flex-wrap items-center justify-between gap-1.5 px-2.5 py-2 rounded-xl bg-pantherCard/70 border border-pantherBorder">
                        <span id="admin-cat-editing-name" class="text-[10px] font-bold text-amberBright truncate">✨ Categoría actual</span>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" onclick="applyAdminCategoryColor('#F5A623')" title="Oro Estadio" class="w-5 h-5 rounded-full border border-white/30 hover:scale-110 transition" style="background:#F5A623"></button>
                            <button type="button" onclick="applyAdminCategoryColor('#10B981')" title="Verde Cancha" class="w-5 h-5 rounded-full border border-white/30 hover:scale-110 transition" style="background:#10B981"></button>
                            <button type="button" onclick="applyAdminCategoryColor('#38BDF8')" title="Celeste Futsal" class="w-5 h-5 rounded-full border border-white/30 hover:scale-110 transition" style="background:#38BDF8"></button>
                            <button type="button" onclick="applyAdminCategoryColor('#F97316')" title="Naranja Mixto" class="w-5 h-5 rounded-full border border-white/30 hover:scale-110 transition" style="background:#F97316"></button>
                            <button type="button" onclick="applyAdminCategoryColor('#F472B6')" title="Rosa" class="w-5 h-5 rounded-full border border-white/30 hover:scale-110 transition" style="background:#F472B6"></button>
                            <button type="button" onclick="applyAdminCategoryColor('#A855F7')" title="Violeta" class="w-5 h-5 rounded-full border border-white/30 hover:scale-110 transition" style="background:#A855F7"></button>
                            <button type="button" onclick="applyAdminCategoryColor('#EF4444')" title="Rojo" class="w-5 h-5 rounded-full border border-white/30 hover:scale-110 transition" style="background:#EF4444"></button>
                        </div>
                    </div>

                    <button type="button" id="admin-save-cat-colors-btn" onclick="saveAdminCategoryColors()" class="w-full py-2.5 px-3 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-extrabold text-[11px] uppercase tracking-wider transition shadow">
                        💾 Guardar Colores Fijos (4:5 y 1:1)
                    </button>
                    <p id="admin-cat-save-feedback" class="hidden text-[10px] font-semibold px-2.5 py-1.5 rounded-xl border"></p>
                </div>

                <!-- PANEL DE DEGRADÉ LIBRE PARA 9:16 Y 16:9 -->
                <div id="admin-nonfeed-gradient-wrap" class="space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 rounded-xl bg-pureBlack border border-pantherBorder">
                        <span id="admin-cat-scope-badge" class="text-[10px] text-zinc-400 font-semibold">🎨 Colores fijos por categoría aplican solo en Feed 4:5 y 1:1</span>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" onclick="selectAdminFormat('portrait')" class="px-2 py-0.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-amberBright">Ver 4:5</button>
                            <button type="button" onclick="selectAdminFormat('post')" class="px-2 py-0.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-amberBright">Ver 1:1</button>
                        </div>
                    </div>

                    <!-- Temas Degradé (Solo 9:16 y 16:9) -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5" id="admin-plaque-themes">
                        <button type="button" data-theme="neon" onclick="selectAdminTheme('neon')" class="theme-btn px-2.5 py-2.5 sm:py-2 rounded-xl border text-[11px] font-bold flex items-center gap-1.5"><span class="w-3 h-3 rounded-full shrink-0" style="background:linear-gradient(135deg,#00F0D4,#FF2E8B)"></span><span>Turquesa → Fucsia</span></button>
                        <button type="button" data-theme="obsidian" onclick="selectAdminTheme('obsidian')" class="theme-btn px-2.5 py-2.5 sm:py-2 rounded-xl border text-[11px] font-bold flex items-center gap-1.5"><span class="w-3 h-3 rounded-full shrink-0" style="background:linear-gradient(135deg,#FBBF24,#EA580C)"></span><span>Obsidian → Oro</span></button>
                        <button type="button" data-theme="bahia" onclick="selectAdminTheme('bahia')" class="theme-btn px-2.5 py-2.5 sm:py-2 rounded-xl border text-[11px] font-bold flex items-center gap-1.5"><span class="w-3 h-3 rounded-full shrink-0" style="background:linear-gradient(135deg,#00E5FF,#2563EB)"></span><span>Bahía → Cian</span></button>
                        <button type="button" data-theme="emerald" onclick="selectAdminTheme('emerald')" class="theme-btn px-2.5 py-2.5 sm:py-2 rounded-xl border text-[11px] font-bold flex items-center gap-1.5"><span class="w-3 h-3 rounded-full shrink-0" style="background:linear-gradient(135deg,#10B981,#06B6D4)"></span><span>Esmeralda → Cian</span></button>
                        <button type="button" data-theme="flash" onclick="selectAdminTheme('flash')" class="theme-btn px-2.5 py-2.5 sm:py-2 rounded-xl border text-[11px] font-bold flex items-center gap-1.5"><span class="w-3 h-3 rounded-full shrink-0" style="background:linear-gradient(135deg,#E11D48,#F97316)"></span><span>Carmesí → Naranja</span></button>
                        <button type="button" data-theme="violet" onclick="selectAdminTheme('violet')" class="theme-btn px-2.5 py-2.5 sm:py-2 rounded-xl border text-[11px] font-bold flex items-center gap-1.5"><span class="w-3 h-3 rounded-full shrink-0" style="background:linear-gradient(135deg,#8B5CF6,#EC4899)"></span><span>Violeta → Neón</span></button>
                        <button type="button" data-theme="clean" onclick="selectAdminTheme('clean')" class="theme-btn sm:col-span-3 col-span-2 px-2.5 py-2 rounded-xl border text-[11px] font-bold flex items-center justify-center gap-1.5"><span class="w-3 h-3 rounded-full shrink-0 border border-zinc-400" style="background:linear-gradient(135deg,#FFFFFF,#CBD5E1)"></span><span>Editorial Blanco Pro</span></button>
                    </div>

                    <!-- Degradé Personalizado (Solo 9:16 y 16:9) -->
                    <div class="p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amberBright">🎨 Degradé Personalizado (2 Colores)</span>
                            <div class="flex items-center gap-1.5">
                                <span id="admin-plaque-color-badge" class="hidden text-[10px] font-mono text-zinc-200 px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder"></span>
                                <button type="button" id="admin-plaque-color-reset" onclick="resetAdminCustomColor()" class="hidden text-[11px] font-bold text-zinc-400 hover:text-amberBright py-0.5 px-1.5">↺ Tema</button>
                            </div>
                        </div>
                        <div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-0.5">
                            <button type="button" onclick="applyPlaqueDualPreset('#00F0D4', '#FF2E8B', 'Turquesa → Fucsia')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-cyan-400 text-[10px] font-bold text-cyan-300">Turquesa → Fucsia</button>
                            <button type="button" onclick="applyPlaqueDualPreset('#F5A623', '#EF4444', 'Oro → Carmesí')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-amberBright">Oro → Carmesí</button>
                            <button type="button" onclick="applyPlaqueDualPreset('#38BDF8', '#6366F1', 'Cian → Índigo')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-sky-400 text-[10px] font-bold text-sky-300">Cian → Índigo</button>
                            <button type="button" onclick="applyPlaqueDualPreset('#10B981', '#06B6D4', 'Esmeralda → Cian')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-emerald-400 text-[10px] font-bold text-emerald-300">Esmeralda → Cian</button>
                        </div>
                        <div id="admin-plaque-detected-colors" class="flex flex-wrap gap-1.5"></div>
                        <div class="grid grid-cols-2 gap-2 pt-0.5">
                            <label class="inline-flex items-center justify-between gap-2 px-3 py-2 sm:py-1.5 rounded-xl bg-pantherCard border border-pantherBorder cursor-pointer text-[11px] sm:text-[10px] text-zinc-200">
                                <span>Degradé Inicio</span>
                                <input type="color" id="admin-plaque-color-input" value="#00F0D4" oninput="applyPlaqueCustomColor(this.value, 'Inicio')" class="w-6 h-6 sm:w-5 sm:h-5 bg-transparent border-0 cursor-pointer p-0">
                            </label>
                            <label class="inline-flex items-center justify-between gap-2 px-3 py-2 sm:py-1.5 rounded-xl bg-pantherCard border border-pantherBorder cursor-pointer text-[11px] sm:text-[10px] text-zinc-200">
                                <span>Degradé Fin</span>
                                <input type="color" id="admin-plaque-secondary-input" value="#FF2E8B" oninput="applyPlaqueSecondaryColor(this.value)" class="w-6 h-6 sm:w-5 sm:h-5 bg-transparent border-0 cursor-pointer p-0">
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Diferenciador de Oferta: Termina el + Color -->
            <div class="p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-rose-400">🔥 Placa de Oferta · Fecha Límite</span>
                        <p class="text-[10px] text-zinc-400">Destacá el cierre de oferta con cinta y color propio.</p>
                    </div>
                    <label class="inline-flex items-center gap-1.5 cursor-pointer px-2.5 py-1 rounded-xl bg-pantherCard border border-pantherBorder text-[11px] font-bold text-zinc-200 select-none">
                        <input type="checkbox" id="admin-plaque-offer-toggle" onchange="toggleAdminOfferMode(this.checked)" class="accent-rose-500 w-3.5 h-3.5 cursor-pointer">
                        <span>Activar Oferta</span>
                    </label>
                </div>

                <div class="space-y-2" id="admin-offer-controls-body">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-[10px] text-zinc-400 mr-1">Color oferta:</span>
                        <button type="button" data-offer-hex="#EF4444" onclick="selectAdminOfferColor('#EF4444')" title="Rojo Flash" class="offer-color-dot w-6 h-6 rounded-full border-2 transition shrink-0" style="background:#EF4444"></button>
                        <button type="button" data-offer-hex="#FF2E8B" onclick="selectAdminOfferColor('#FF2E8B')" title="Fucsia Neón" class="offer-color-dot w-6 h-6 rounded-full border-2 transition shrink-0" style="background:#FF2E8B"></button>
                        <button type="button" data-offer-hex="#F97316" onclick="selectAdminOfferColor('#F97316')" title="Naranja Fuego" class="offer-color-dot w-6 h-6 rounded-full border-2 transition shrink-0" style="background:#F97316"></button>
                        <button type="button" data-offer-hex="#F5A623" onclick="selectAdminOfferColor('#F5A623')" title="Dorado VIP" class="offer-color-dot w-6 h-6 rounded-full border-2 transition shrink-0" style="background:#F5A623"></button>
                        <button type="button" data-offer-hex="#10B981" onclick="selectAdminOfferColor('#10B981')" title="Verde Promo" class="offer-color-dot w-6 h-6 rounded-full border-2 transition shrink-0" style="background:#10B981"></button>
                        <button type="button" data-offer-hex="#8B5CF6" onclick="selectAdminOfferColor('#8B5CF6')" title="Violeta Pro" class="offer-color-dot w-6 h-6 rounded-full border-2 transition shrink-0" style="background:#8B5CF6"></button>
                        <label class="inline-flex items-center gap-1 px-2 py-1 rounded-xl bg-pantherCard border border-pantherBorder cursor-pointer text-[10px] text-zinc-200 ml-auto">
                            <span>Libre</span>
                            <input type="color" id="admin-plaque-offer-color" value="#EF4444" oninput="selectAdminOfferColor(this.value)" class="w-5 h-5 bg-transparent border-0 cursor-pointer p-0">
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-[1fr_auto] gap-2 items-end">
                        <div>
                            <span class="text-[9px] font-bold uppercase text-zinc-400 block mb-0.5">Termina el:</span>
                            <input type="text" id="admin-plaque-offer-deadline" placeholder="Ej: Dom 14/12 o 14/12/2026" oninput="onAdminOfferDeadlineInput()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 sm:py-1.5 text-xs text-white focus:outline-none focus:border-rose-400">
                        </div>
                        <div>
                            <span class="sm:hidden text-[9px] font-bold uppercase text-zinc-400 block mb-0.5">Calendario:</span>
                            <input type="date" id="admin-plaque-offer-date" onchange="onAdminOfferDatePick(this.value)" title="Elegir fecha en calendario" class="w-full sm:w-auto bg-pantherCard border border-pantherBorder rounded-xl px-2.5 py-2 sm:py-1.5 text-xs sm:text-[11px] text-zinc-200 cursor-pointer focus:outline-none focus:border-rose-400">
                        </div>
                    </div>

                    <div class="flex gap-1.5 overflow-x-auto no-scrollbar pt-0.5">
                        <button type="button" onclick="setAdminOfferQuickDeadline(0)" class="shrink-0 px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-rose-400 text-[10px] font-bold text-zinc-200">Hoy</button>
                        <button type="button" onclick="setAdminOfferQuickDeadline(1)" class="shrink-0 px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-rose-400 text-[10px] font-bold text-zinc-200">Mañana</button>
                        <button type="button" onclick="setAdminOfferQuickDeadline('weekend')" class="shrink-0 px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-rose-400 text-[10px] font-bold text-zinc-200">Domingo</button>
                        <button type="button" onclick="setAdminOfferQuickDeadline(7)" class="shrink-0 px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-rose-400 text-[10px] font-bold text-zinc-200">+7 días</button>
                        <button type="button" onclick="clearAdminOfferDeadline()" class="shrink-0 px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-zinc-500 text-[10px] font-bold text-zinc-400 ml-auto">✕ Limpiar fecha</button>
                    </div>
                </div>
            </div>

            <!-- Degradé Personalizado -->
            <div class="p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amberBright">🎨 Degradé Personalizado (2 Colores)</span>
                    <div class="flex items-center gap-1.5">
                        <span id="admin-plaque-color-badge" class="hidden text-[10px] font-mono text-zinc-200 px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder"></span>
                        <button type="button" id="admin-plaque-color-reset" onclick="resetAdminCustomColor()" class="hidden text-[11px] font-bold text-zinc-400 hover:text-amberBright py-0.5 px-1.5">↺ Tema</button>
                    </div>
                </div>
                <div class="flex gap-1.5 overflow-x-auto no-scrollbar pb-0.5">
                    <button type="button" onclick="applyPlaqueDualPreset('#00F0D4', '#FF2E8B', 'Turquesa → Fucsia')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-cyan-400 text-[10px] font-bold text-cyan-300">Turquesa → Fucsia</button>
                    <button type="button" onclick="applyPlaqueDualPreset('#F5A623', '#EF4444', 'Oro → Carmesí')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-amberBright">Oro → Carmesí</button>
                    <button type="button" onclick="applyPlaqueDualPreset('#38BDF8', '#6366F1', 'Cian → Índigo')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-sky-400 text-[10px] font-bold text-sky-300">Cian → Índigo</button>
                    <button type="button" onclick="applyPlaqueDualPreset('#10B981', '#06B6D4', 'Esmeralda → Cian')" class="shrink-0 px-2.5 py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-emerald-400 text-[10px] font-bold text-emerald-300">Esmeralda → Cian</button>
                </div>
                <div id="admin-plaque-detected-colors" class="flex flex-wrap gap-1.5"></div>
                <div class="grid grid-cols-2 gap-2 pt-0.5">
                    <label class="inline-flex items-center justify-between gap-2 px-3 py-2 sm:py-1.5 rounded-xl bg-pantherCard border border-pantherBorder cursor-pointer text-[11px] sm:text-[10px] text-zinc-200">
                        <span>Degradé Inicio</span>
                        <input type="color" id="admin-plaque-color-input" value="#00F0D4" oninput="applyPlaqueCustomColor(this.value, 'Inicio')" class="w-6 h-6 sm:w-5 sm:h-5 bg-transparent border-0 cursor-pointer p-0">
                    </label>
                    <label class="inline-flex items-center justify-between gap-2 px-3 py-2 sm:py-1.5 rounded-xl bg-pantherCard border border-pantherBorder cursor-pointer text-[11px] sm:text-[10px] text-zinc-200">
                        <span>Degradé Fin</span>
                        <input type="color" id="admin-plaque-secondary-input" value="#FF2E8B" oninput="applyPlaqueSecondaryColor(this.value)" class="w-6 h-6 sm:w-5 sm:h-5 bg-transparent border-0 cursor-pointer p-0">
                    </label>
                </div>
            </div>
        </section>

        <!-- TAB 3: ENCAJE DE IMAGEN ORIGINAL EN RECUADRO, AUTO-ENFOQUE Y ZOOM MANUAL -->
        <section data-studio-section="encaje" class="studio-section p-3.5 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-amberGold">🔍 Encaje &amp; Enfoque en Recuadro</span>
                <div class="flex gap-1 bg-pantherCard p-1 rounded-xl border border-pantherBorder">
                    <button type="button" id="fit-contain-btn" onclick="setAdminFitMode('contain')" class="px-2.5 py-1.5 sm:py-1 rounded-lg text-[11px] font-bold">Encajar original</button>
                    <button type="button" id="fit-cover-btn" onclick="setAdminFitMode('cover')" class="px-2.5 py-1.5 sm:py-1 rounded-lg text-[11px] font-bold">Cubrir recuadro</button>
                </div>
            </div>

            <div>
                <div class="flex justify-between text-[11px] text-zinc-300 mb-1.5">
                    <span>Zoom manual</span>
                    <span id="admin-zoom-val" class="text-amberBright font-bold">100%</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="stepAdminControl('admin-plaque-zoom', -5)" class="w-11 h-11 sm:w-9 sm:h-9 shrink-0 rounded-xl bg-pantherCard border border-pantherBorder hover:border-amberGold text-white font-bold text-base">−</button>
                    <input type="range" id="admin-plaque-zoom" min="65" max="200" value="100" oninput="plaqueState.manualFocused = true; renderAdminPlaque()" class="plaque-slider w-full">
                    <button type="button" onclick="stepAdminControl('admin-plaque-zoom', 5)" class="w-11 h-11 sm:w-9 sm:h-9 shrink-0 rounded-xl bg-pantherCard border border-pantherBorder hover:border-amberGold text-white font-bold text-base">+</button>
                </div>
                <div class="grid grid-cols-5 gap-1.5 pt-2">
                    <button type="button" id="admin-zoom-preset-85" onclick="setAdminZoomPreset(85)" class="py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-300">85%</button>
                    <button type="button" onclick="setAdminZoomPreset(100)" class="py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-300">100%</button>
                    <button type="button" onclick="setAdminZoomPreset(120)" class="py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-300">120%</button>
                    <button type="button" onclick="setAdminZoomPreset(140)" class="py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-300">140%</button>
                    <button type="button" onclick="setAdminZoomPreset(165)" class="py-1.5 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-300">165%</button>
                </div>
            </div>

            <!-- Mover fino táctil para celular -->
            <div class="p-2.5 rounded-xl bg-pantherCard/70 border border-pantherBorder space-y-2">
                <div class="flex items-center justify-between text-[10px] text-zinc-300">
                    <span class="font-bold uppercase tracking-wider text-zinc-400">Mover en recuadro</span>
                    <span id="admin-offset-val" class="font-mono text-amberBright">X:0 · Y:0</span>
                </div>
                <div class="grid grid-cols-4 gap-1.5">
                    <button type="button" onclick="nudgeAdminOffset(-5, 0)" class="py-2.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-sm font-bold text-white">⬅</button>
                    <button type="button" onclick="nudgeAdminOffset(0, -5)" class="py-2.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-sm font-bold text-white">⬆</button>
                    <button type="button" onclick="nudgeAdminOffset(0, 5)" class="py-2.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-sm font-bold text-white">⬇</button>
                    <button type="button" onclick="nudgeAdminOffset(5, 0)" class="py-2.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-sm font-bold text-white">➡</button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <button type="button" id="admin-drag-inline-btn" onclick="toggleAdminDragMove()" class="py-2.5 px-3 rounded-xl bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-bold text-zinc-200 transition flex items-center justify-center gap-1.5">
                    <span>✋ Arrastrar dedo</span>
                </button>
                <button type="button" onclick="resetAdminImageTransform()" class="py-2.5 px-3 rounded-xl bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-bold text-amberGold transition">
                    ↺ Restablecer 100%
                </button>
            </div>
        </section>

        <!-- TAB 4: PRECIO, COPY & PUBLICAR -->
        <section data-studio-section="publicar" class="studio-section space-y-3">
            <div class="p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emeraldDeal">💰 Precio, Descuento &amp; CTA</span>
                    <span id="admin-live-calc-readout" class="text-[10px] font-mono text-zinc-300"></span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">Lista ($)</label>
                        <input type="number" inputmode="numeric" id="admin-override-price" min="0" step="100" oninput="onAdminPricingInput()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-2.5 py-2 sm:py-1.5 text-sm sm:text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">% Off Transf.</label>
                        <input type="number" inputmode="numeric" id="admin-override-pct" min="0" max="90" step="1" oninput="onAdminPricingInput()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-2.5 py-2 sm:py-1.5 text-sm sm:text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">Cuotas s/i</label>
                        <input type="number" inputmode="numeric" id="admin-override-cuotas" min="1" max="24" step="1" oninput="onAdminPricingInput()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-2.5 py-2 sm:py-1.5 text-sm sm:text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">Etiqueta Promo</label>
                        <input type="text" id="admin-plaque-promo" placeholder="Ej: ⚡ BLACK FRIDAY" oninput="this.dataset.userEdited='1'; renderAdminPlaque()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-2.5 py-2 sm:py-1.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">Texto Botón CTA</label>
                        <input type="text" id="admin-plaque-cta" value="PEDÍ EL TUYO AHORA" oninput="renderAdminPlaque()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-2.5 py-2 sm:py-1.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">3. Copy &amp; Exportar</label>
                <div class="flex gap-1.5 flex-wrap">
                    <button type="button" onclick="applyPlatformCaption('instagram')" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[11px] sm:text-[10px] text-zinc-300 font-semibold">📸 IG</button>
                    <button type="button" onclick="applyPlatformCaption('whatsapp')" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-waGreen text-[11px] sm:text-[10px] text-waGreen font-semibold">💬 WA</button>
                    <button type="button" onclick="applyPlatformCaption('facebook')" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-mpBlue text-[11px] sm:text-[10px] text-sky-300 font-semibold">📘 FB</button>
                    <button type="button" onclick="applyPlatformCaption('tiktok')" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-white text-[11px] sm:text-[10px] text-white font-semibold">🎵 TikTok</button>
                </div>
            </div>
            <textarea id="admin-plaque-caption" rows="4" class="w-full bg-pureBlack border border-pantherBorder rounded-xl p-3 text-sm sm:text-xs text-zinc-200 focus:outline-none focus:border-amberGold"></textarea>

            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="downloadAdminPlaque('image/png')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-[11px] uppercase transition">⬇ PNG HD</button>
                <button type="button" onclick="downloadAdminPlaque('image/jpeg')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-emeraldDeal/20 border border-emeraldDeal/45 hover:bg-emeraldDeal hover:text-pureBlack text-emeraldDeal font-bold text-[11px] uppercase transition">⚡ JPG</button>
                <button type="button" onclick="copyAdminPlaque()" class="py-3 sm:py-2.5 px-2 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-amberBright font-bold text-[11px] uppercase transition">📋 Copiar</button>
            </div>

            <button type="button" onclick="downloadAdminCampaignPack()" class="w-full py-2.5 px-3 rounded-xl bg-purple-500/15 border border-purple-500/40 hover:bg-purple-500 hover:text-white text-purple-200 font-bold text-[11px] uppercase tracking-wider transition">
                📦 Descargar Pack Campaña (9:16 + 4:5 + 1:1)
            </button>

            <button type="button" onclick="shareAdminNetwork('native')" class="w-full py-3 sm:py-2.5 px-4 rounded-xl bg-pantherSurface hover:bg-zinc-700 text-white font-bold text-xs uppercase tracking-wider transition">📱 Compartir Directo desde Celular (IG / WA / Apps)</button>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <button type="button" onclick="shareAdminNetwork('instagram')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-gradient-to-r from-[#833AB4]/30 via-[#FD1D1D]/25 to-[#F77737]/30 border border-pink-500/40 hover:border-pink-400 text-white text-[11px] font-bold">📸 Instagram</button>
                <button type="button" onclick="shareAdminNetwork('whatsapp')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-waGreen/20 border border-waGreen/50 hover:bg-waGreen hover:text-pureBlack text-waGreen text-[11px] font-bold transition">💬 WhatsApp</button>
                <button type="button" onclick="shareAdminNetwork('facebook')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-[#1877F2]/20 border border-[#1877F2]/40 hover:bg-[#1877F2] text-white text-[11px] font-bold transition">📘 Facebook</button>
                <button type="button" onclick="shareAdminNetwork('tiktok')" class="py-3 sm:py-2.5 px-2 rounded-xl bg-white/10 border border-white/25 hover:bg-white hover:text-pureBlack text-white text-[11px] font-bold transition">🎵 TikTok</button>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="shareAdminNetwork('x')" class="py-2.5 sm:py-2 rounded-xl bg-pureBlack border border-pantherBorder hover:border-white/40 text-zinc-200 text-[11px] font-semibold">𝕏 X (Twitter)</button>
                <button type="button" onclick="shareAdminNetwork('telegram')" class="py-2.5 sm:py-2 rounded-xl bg-[#229ED9]/15 border border-[#229ED9]/40 hover:bg-[#229ED9] text-white text-[11px] font-semibold transition">✈️ Telegram</button>
            </div>

            <p id="admin-plaque-status" class="hidden text-[11px] text-emeraldDeal bg-emeraldDeal/10 border border-emeraldDeal/35 rounded-xl px-3 py-2"></p>
        </section>
    </div>

    <!-- Previsualización real de URL compartida (Open Graph) -->
    <div id="admin-og-preview-card" class="order-3 xl:order-none xl:col-span-7 xl:col-start-6 xl:row-start-2 bg-pantherCard border border-pantherBorder rounded-2xl sm:rounded-3xl p-4 sm:p-5 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">Portada URL Oscura (Automática)</p>
                <h3 class="font-brand font-bold italic text-sm sm:text-base text-white uppercase">Se comparte ajustada automáticamente al copiar URL</h3>
            </div>
            <div class="flex flex-wrap gap-1.5 sm:gap-2">
                <button type="button" id="og-save-url-btn" onclick="saveAdminOgUrlImage(false)" class="px-3 py-2 sm:py-1.5 rounded-full bg-emeraldDeal/20 border border-emeraldDeal/50 hover:bg-emeraldDeal hover:text-pureBlack text-emeraldDeal font-bold text-[11px] uppercase transition">↻ Sincronizar</button>
                <button type="button" onclick="copyAdminProductUrl()" class="px-3 py-2 sm:py-1.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-[11px] uppercase transition">🔗 Copiar URL</button>
                <a id="og-preview-open-link" href="#" onclick="return openAdminOgTestLink(event)" target="_blank" class="px-3 py-2 sm:py-1.5 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-zinc-200 text-[11px] font-semibold transition">Probar Link ↗</a>
            </div>
        </div>

        <div class="bg-[#0B141A] border border-white/10 rounded-2xl overflow-hidden flex flex-col sm:flex-row">
            <div class="sm:w-44 aspect-square bg-pureBlack shrink-0 flex items-center justify-center overflow-hidden relative">
                <img id="og-preview-img" src="" alt="" class="w-full h-full object-contain">
                <span id="og-preview-saved-badge" class="hidden absolute bottom-1.5 left-1.5 px-1.5 py-0.5 rounded bg-emeraldDeal/90 text-pureBlack text-[9px] font-extrabold uppercase">✓ Automática</span>
            </div>
            <div class="p-3.5 space-y-1 min-w-0 flex-1 flex flex-col justify-center">
                <p id="og-preview-domain" class="text-[10px] uppercase tracking-wider text-emeraldDeal font-bold"></p>
                <p id="og-preview-title" class="font-bold text-sm text-white truncate"></p>
                <p id="og-preview-desc" class="text-xs text-zinc-300 line-clamp-2"></p>
                <p id="og-preview-url" class="text-[11px] font-mono text-zinc-400 truncate pt-1"></p>
            </div>
        </div>
        <p id="admin-og-save-feedback" class="hidden text-[10px] font-semibold px-3 py-2 rounded-xl border"></p>
    </div>
</div>

<!-- Barra Inferior Fija Móvil de Herramientas (4 pestañas enfocadas) -->
<div class="xl:hidden fixed bottom-0 left-0 right-0 z-40 glass-nav border-t border-pantherBorder px-2 py-1.5 shadow-[0_-10px_28px_rgba(0,0,0,0.75)]">
    <div id="admin-studio-tabs" class="grid grid-cols-4 gap-1.5 max-w-lg mx-auto">
        <button type="button" data-studio-tab-btn="foto" onclick="selectAdminStudioTab('foto')" class="studio-tab-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-xl border text-[10px] font-bold leading-tight min-h-[46px]">
            <span class="text-sm leading-none mb-0.5">👟</span><span>Foto</span>
        </button>
        <button type="button" data-studio-tab-btn="degrade" onclick="selectAdminStudioTab('degrade')" class="studio-tab-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-xl border text-[10px] font-bold leading-tight min-h-[46px]">
            <span class="text-sm leading-none mb-0.5">🎨</span><span>Degradé</span>
        </button>
        <button type="button" data-studio-tab-btn="encaje" onclick="selectAdminStudioTab('encaje')" class="studio-tab-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-xl border text-[10px] font-bold leading-tight min-h-[46px]">
            <span class="text-sm leading-none mb-0.5">🔍</span><span>Encaje</span>
        </button>
        <button type="button" data-studio-tab-btn="publicar" onclick="selectAdminStudioTab('publicar')" class="studio-tab-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-xl border text-[10px] font-bold leading-tight min-h-[46px]">
            <span class="text-sm leading-none mb-0.5">🚀</span><span>Subir</span>
        </button>
    </div>
</div>

<script src="public/assets/js/social-plaque.js?v=16"></script>
<script>
    const STUDIO = <?= json_encode($studioBoot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const INITIAL_CAT_SETTINGS = JSON.parse(JSON.stringify(STUDIO.plaqueCategorySettings || { feedOnly: true, tintFeedPlaques: true, items: {} }));
    const plaqueState = {
        formatKey: 'story',
        themeKey: 'neon',
        fitMode: 'contain',
        offsetX: 0,
        offsetY: 0,
        manualFocused: false,
        customAccentHex: '',
        customSecondaryHex: '',
        customAccentName: '',
        manualGradientOverride: false,
        categoryKey: 'auto',
        categoryShowOverride: null,
        categorySettings: INITIAL_CAT_SETTINGS,
        offerMode: false,
        offerColorHex: '#EF4444',
        selectedColor: '',
        imageUrl: '',
        customPhotoUrl: '',
        captionPlatform: 'instagram',
        captionDirty: false,
        activeTab: 'foto',
        mobileShowAll: false,
        mobilePinned: true,
        mobileCompactPreview: true,
        dragMoveMode: false,
        ogRenderSeq: 0,
        ogSavedSig: '',
        ogBaseSigByProduct: {},
        ogSaveTimer: 0,
        ogSavePromise: null,
        renderPromise: Promise.resolve(),
    };

    function getActiveAdminProduct() {
        const sel = document.getElementById('admin-plaque-product');
        const pid = sel ? sel.value : '';
        return (STUDIO.products || []).find(p => String(p.id) === String(pid)) || (STUDIO.products || [])[0] || null;
    }

    function getAdminPricingOverrides() {
        const lpEl = document.getElementById('admin-override-price');
        const pctEl = document.getElementById('admin-override-pct');
        const cuEl = document.getElementById('admin-override-cuotas');
        const rawLp = lpEl && lpEl.value !== '' ? Number(lpEl.value) : null;
        const rawPct = pctEl && pctEl.value !== '' ? Number(pctEl.value) : null;
        const rawCu = cuEl && cuEl.value !== '' ? Number(cuEl.value) : null;
        return {
            overrideListPrice: Number.isFinite(rawLp) && rawLp > 0 ? rawLp : null,
            overrideTransferPct: Number.isFinite(rawPct) ? rawPct : null,
            overrideCuotas: Number.isFinite(rawCu) && rawCu >= 1 ? rawCu : null,
        };
    }

    function syncAdminPricingInputsFromProduct(p) {
        const lpEl = document.getElementById('admin-override-price');
        const pctEl = document.getElementById('admin-override-pct');
        const cuEl = document.getElementById('admin-override-cuotas');
        const promoEl = document.getElementById('admin-plaque-promo');
        if (lpEl) lpEl.value = Math.round(Number(p?.listPrice || 0)) || '';
        if (pctEl) pctEl.value = Math.round(Number(STUDIO.config.transferPct ?? 15));
        if (cuEl) cuEl.value = Math.max(1, Math.round(Number(STUDIO.config.cuotas ?? 6)));
        if (promoEl && !promoEl.dataset.userEdited) {
            promoEl.value = '';
        }
        plaqueState.offerMode = Boolean(p && p.isOffer);
        syncAdminOfferUI();
        syncAdminCategoryUI();
    }

    function getProductShareUrl(p) {
        if (!p || !p.dbId) return STUDIO.storefrontOrigin;
        return `${STUDIO.storefrontOrigin}?producto=${p.dbId}`;
    }

    function showAdminStatus(msg) {
        const el = document.getElementById('admin-plaque-status');
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    function getAdminOgStateSignature() {
        const p = getActiveAdminProduct();
        if (!p || !p.dbId) return '';
        const ov = getAdminPricingOverrides();
        const dl = document.getElementById('admin-plaque-offer-deadline')?.value?.trim() || '';
        const promo = document.getElementById('admin-plaque-promo')?.value?.trim() || '';
        return [
            p.dbId,
            plaqueState.imageUrl || '',
            plaqueState.selectedColor || '',
            ov.overrideListPrice ?? '',
            ov.overrideTransferPct ?? '',
            ov.overrideCuotas ?? '',
            plaqueState.offerMode ? 1 : 0,
            dl,
            plaqueState.offerColorHex || '',
            promo,
        ].join('|');
    }

    function markAdminOgInitialBaseline(p) {
        if (!p || !p.dbId) return;
        const sig = getAdminOgStateSignature();
        if (p.ogImage && !plaqueState.ogBaseSigByProduct[p.dbId]) {
            plaqueState.ogBaseSigByProduct[p.dbId] = sig;
            plaqueState.ogSavedSig = sig;
        }
    }

    function updateOgPreviewCard() {
        const p = getActiveAdminProduct();
        const url = getProductShareUrl(p);
        const ov = getAdminPricingOverrides();
        const pricing = (window.PantherPlaqueEngine && PantherPlaqueEngine.resolveEffectivePricing)
            ? PantherPlaqueEngine.resolveEffectivePricing(p || {}, STUDIO.config, ov)
            : {
                listPrice: Number(ov.overrideListPrice || p?.listPrice || 0),
                transferPct: Number(ov.overrideTransferPct ?? STUDIO.config.transferPct ?? 15),
                cuotas: Math.max(1, Number(ov.overrideCuotas ?? STUDIO.config.cuotas ?? 6)),
                transferPrice: 0,
                cuotaVal: 0,
            };
        if (!pricing.transferPrice && pricing.listPrice) {
            pricing.transferPrice = Math.round(pricing.listPrice * (1 - pricing.transferPct / 100));
            pricing.cuotaVal = Math.round(pricing.listPrice / pricing.cuotas);
        }
        const pct = Math.round(pricing.transferPct);
        const cuotas = pricing.cuotas;
        const tr = pricing.transferPrice;
        const cuota = pricing.cuotaVal;
        const sizes = (p?.sizes && p.sizes.length) ? p.sizes.join(', ') : 'Consultar';

        const readout = document.getElementById('admin-live-calc-readout');
        if (readout) {
            readout.textContent = `Transf: $${tr.toLocaleString('es-AR')} · ${cuotas}x $${cuota.toLocaleString('es-AR')}`;
        }

        const sig = getAdminOgStateSignature();
        const baseSig = p?.dbId ? (plaqueState.ogBaseSigByProduct[p.dbId] || '') : '';
        const isCurrentSaved = Boolean(p && p.ogImage && sig && (sig === plaqueState.ogSavedSig || sig === baseSig));

        const imgEl = document.getElementById('og-preview-img');
        const savedBadge = document.getElementById('og-preview-saved-badge');
        if (savedBadge) {
            savedBadge.classList.toggle('hidden', !isCurrentSaved);
        }
        if (imgEl) {
            if (isCurrentSaved && p.ogImage) {
                imgEl.src = p.ogImage;
            } else {
                if (!imgEl.src) {
                    imgEl.src = plaqueState.imageUrl || STUDIO.fallbackLogoUrl;
                }
                renderAdminOgPreviewThumb();
            }
        }
        try {
            document.getElementById('og-preview-domain').textContent = new URL(url, window.location.href).host;
        } catch (e) {
            document.getElementById('og-preview-domain').textContent = 'BOTINES ALTA GAMA';
        }
        document.getElementById('og-preview-title').textContent = p
            ? `${p.name} · $${tr.toLocaleString('es-AR')} (-${pct}% Transf.)`
            : STUDIO.config.nombreTienda;
        document.getElementById('og-preview-desc').textContent = `${cuotas} cuotas s/i de $${cuota.toLocaleString('es-AR')} · Talles: ${sizes} · Envíos en Bahía Blanca y todo el país.`;
        document.getElementById('og-preview-url').textContent = url;
        document.getElementById('og-preview-open-link').href = url;
    }

    async function renderAdminOgPreviewThumb() {
        const p = getActiveAdminProduct();
        if (!p || typeof PantherPlaqueEngine === 'undefined') return;
        const sig = getAdminOgStateSignature();
        const baseSig = p.dbId ? (plaqueState.ogBaseSigByProduct[p.dbId] || '') : '';
        const needsSync = Boolean(p.dbId) && (!p.ogImage || (sig && sig !== plaqueState.ogSavedSig && sig !== baseSig));
        if (!needsSync && p.ogImage) return;

        const seq = ++plaqueState.ogRenderSeq;
        const offscreen = document.createElement('canvas');
        try {
            const opts = getCurrentRenderOptions('og_dark');
            await PantherPlaqueEngine.renderPlaque(offscreen, opts);
            if (seq !== plaqueState.ogRenderSeq) return;
            const imgEl = document.getElementById('og-preview-img');
            if (imgEl) {
                imgEl.src = offscreen.toDataURL('image/jpeg', 0.88);
            }
            if (needsSync) {
                scheduleAutoSaveAdminOgUrl(sig);
            }
        } catch (err) {}
    }

    function scheduleAutoSaveAdminOgUrl(targetSig) {
        const p = getActiveAdminProduct();
        if (!p || !p.dbId) return;
        if (plaqueState.ogSaveTimer) clearTimeout(plaqueState.ogSaveTimer);
        plaqueState.ogSaveTimer = setTimeout(() => {
            plaqueState.ogSaveTimer = 0;
            if (getAdminOgStateSignature() === (targetSig || getAdminOgStateSignature())) {
                saveAdminOgUrlImage(true);
            }
        }, 700);
    }

    async function ensureAdminOgUrlSaved() {
        const p = getActiveAdminProduct();
        if (!p || !p.dbId) return;
        const sig = getAdminOgStateSignature();
        const baseSig = plaqueState.ogBaseSigByProduct[p.dbId] || '';
        const upToDate = Boolean(p.ogImage) && sig && (sig === plaqueState.ogSavedSig || sig === baseSig);
        if (upToDate) return;
        if (plaqueState.ogSaveTimer) {
            clearTimeout(plaqueState.ogSaveTimer);
            plaqueState.ogSaveTimer = 0;
        }
        if (plaqueState.ogSavePromise) {
            await plaqueState.ogSavePromise;
            if (p.ogImage && getAdminOgStateSignature() === plaqueState.ogSavedSig) return;
        }
        await saveAdminOgUrlImage(true);
    }

    async function saveAdminOgUrlImage(silent = false) {
        const p = getActiveAdminProduct();
        if (!p || !p.dbId || typeof PantherPlaqueEngine === 'undefined') {
            if (!silent) showAdminStatus('Guardá el producto antes de fijar una portada URL.');
            return;
        }
        const sig = getAdminOgStateSignature();
        const btnCard = document.getElementById('og-save-url-btn');
        const fb = document.getElementById('admin-og-save-feedback');
        if (btnCard) btnCard.disabled = true;

        const runSave = (async () => {
            try {
                const offscreen = document.createElement('canvas');
                const opts = getCurrentRenderOptions('og_dark');
                await PantherPlaqueEngine.renderPlaque(offscreen, opts);
                const dataUrl = offscreen.toDataURL('image/jpeg', 0.90);

                const resp = await fetch('?c=Admin&a=placas_og_save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        productoId: p.dbId,
                        imageData: dataUrl,
                    }),
                });
                const data = await resp.json();
                if (!resp.ok || !data.ok) {
                    throw new Error(data.error || 'No se pudo guardar la portada URL.');
                }
                p.ogImage = data.resolvedUrl || data.ogImageUrl;
                plaqueState.ogSavedSig = sig;
                plaqueState.ogBaseSigByProduct[p.dbId] = sig;
                const imgEl = document.getElementById('og-preview-img');
                if (imgEl) imgEl.src = dataUrl;
                document.getElementById('og-preview-saved-badge')?.classList.remove('hidden');
                if (fb) {
                    fb.textContent = '✓ Portada URL 1:1 oscura ajustada y guardada automáticamente.';
                    fb.className = 'text-[10px] font-semibold px-3 py-2 rounded-xl border bg-emeraldDeal/10 border-emeraldDeal/40 text-emeraldDeal';
                    fb.classList.remove('hidden');
                }
                if (!silent) showAdminStatus(data.message || 'Portada URL 1:1 oscura actualizada.');
            } catch (err) {
                if (fb && !silent) {
                    fb.textContent = err.message || 'Error al sincronizar portada URL.';
                    fb.className = 'text-[10px] font-semibold px-3 py-2 rounded-xl border bg-red-500/10 border-red-500/40 text-red-300';
                    fb.classList.remove('hidden');
                }
                if (!silent) showAdminStatus(err.message || 'Error al sincronizar portada URL.');
            } finally {
                if (btnCard) btnCard.disabled = false;
            }
        })();

        plaqueState.ogSavePromise = runSave;
        await runSave;
        plaqueState.ogSavePromise = null;
    }

    async function uploadTempPlaquePhoto(input) {
        const rawFile = input.files && input.files[0];
        if (!rawFile) return;
        let fileToUse = rawFile;
        if (window.BagMediaOptimizer) {
            const opt = await BagMediaOptimizer.compressImageFile(rawFile, { maxDim: 1600, maxBytes: 450 * 1024 });
            if (opt && opt.file) fileToUse = opt.file;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            plaqueState.customPhotoUrl = e.target.result;
            plaqueState.imageUrl = plaqueState.customPhotoUrl;
            renderAdminGallery();
            detectPlaqueImageColors();
            updateOgPreviewCard();
            renderAdminPlaque();
            showAdminStatus('Foto optimizada cargada en la vista previa de placa.');
        };
        reader.readAsDataURL(fileToUse);
    }

    function getProductColorHexAdmin(p, colorName) {
        const v = p && Array.isArray(p.variants) ? p.variants.find(x => x.color === colorName && x.hex) : null;
        return (v && v.hex) || (STUDIO.colorsMap && STUDIO.colorsMap[colorName]) || '#26262C';
    }

    function renderAdminProductColors() {
        const p = getActiveAdminProduct();
        const wrap = document.getElementById('admin-plaque-colors-wrap');
        const box = document.getElementById('admin-plaque-product-colors');
        if (!wrap || !box) return;
        const cols = (p && Array.isArray(p.colors)) ? p.colors : [];
        if (!cols.length) {
            plaqueState.selectedColor = '';
            wrap.classList.add('hidden');
            box.innerHTML = '';
            return;
        }
        wrap.classList.remove('hidden');
        if (!plaqueState.selectedColor || !cols.includes(plaqueState.selectedColor)) {
            plaqueState.selectedColor = cols[0];
        }
        box.innerHTML = cols.map((c) => {
            const isAct = plaqueState.selectedColor === c;
            const cImg = (p.colorImages && p.colorImages[c]) ? p.colorImages[c] : '';
            const hex = getProductColorHexAdmin(p, c);
            return `
                <button type="button" onclick="selectAdminProductColor('${c.replace(/'/g, "\\'")}')"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border text-[11px] font-semibold transition ${isAct ? 'border-amberGold bg-pureBlack text-white shadow' : 'border-pantherBorder bg-pureBlack/70 text-zinc-300 hover:border-amberGold/60'}">
                    ${cImg ? `<img src="${cImg}" alt="" class="w-5 h-5 rounded object-contain bg-pantherCard border border-white/10 shrink-0">` : ''}
                    <span class="w-3 h-3 rounded-full border border-white/25 shrink-0" style="background:${hex}"></span>
                    <span>${c}</span>
                </button>`;
        }).join('');
    }

    function selectAdminProductColor(cName) {
        const p = getActiveAdminProduct();
        plaqueState.selectedColor = cName;
        plaqueState.offsetX = 0;
        plaqueState.offsetY = 0;
        plaqueState.manualFocused = false;
        const cImg = (p && p.colorImages && p.colorImages[cName]) ? p.colorImages[cName] : '';
        if (cImg) {
            plaqueState.imageUrl = cImg;
        }
        renderAdminProductColors();
        renderAdminGallery();
        detectPlaqueImageColors();
        updateOgPreviewCard();
        renderAdminPlaque();
    }

    function renderAdminGallery() {
        const p = getActiveAdminProduct();
        const imgs = [...((p && p.images) ? p.images : [])];
        if (plaqueState.customPhotoUrl && !imgs.includes(plaqueState.customPhotoUrl)) {
            imgs.unshift(plaqueState.customPhotoUrl);
        }
        const wrap = document.getElementById('admin-plaque-gallery-wrap');
        const box = document.getElementById('admin-plaque-gallery');
        if (!imgs.length) {
            plaqueState.imageUrl = '';
            wrap.classList.add('hidden');
            return;
        }
        wrap.classList.remove('hidden');
        if (!plaqueState.imageUrl || !imgs.includes(plaqueState.imageUrl)) {
            plaqueState.imageUrl = imgs[0];
        }
        const colorImgEntries = Object.entries((p && p.colorImages) ? p.colorImages : {});
        box.innerHTML = imgs.map((src) => {
            const linkedColors = colorImgEntries.filter(([, u]) => u === src).map(([cn]) => cn);
            const dotBadge = linkedColors.length
                ? `<span title="${linkedColors.join(', ')}" class="absolute bottom-1 right-1 w-3 h-3 rounded-full border border-white/60 shadow" style="background:${getProductColorHexAdmin(p, linkedColors[0])}"></span>`
                : '';
            return `
            <button type="button" onclick="selectAdminImage('${src.replace(/'/g, "\\'")}')"
                class="relative w-14 h-14 rounded-xl overflow-hidden border-2 shrink-0 bg-pureBlack ${plaqueState.imageUrl === src ? 'border-amberGold' : 'border-pantherBorder opacity-65 hover:opacity-100'}">
                <img src="${src}" class="w-full h-full object-contain">${dotBadge}
            </button>`;
        }).join('');
    }

    function selectAdminImage(url) {
        plaqueState.imageUrl = url;
        plaqueState.offsetX = 0;
        plaqueState.offsetY = 0;
        plaqueState.manualFocused = false;
        const p = getActiveAdminProduct();
        if (p && p.colorImages) {
            const matchedColor = Object.keys(p.colorImages).find((k) => p.colorImages[k] === url);
            if (matchedColor) {
                plaqueState.selectedColor = matchedColor;
            }
        }
        renderAdminProductColors();
        renderAdminGallery();
        detectPlaqueImageColors();
        updateOgPreviewCard();
        renderAdminPlaque();
    }

    function selectAdminFormat(fmt) {
        const cleanFmt = (fmt === 'og_dark' || !fmt) ? 'story' : fmt;
        plaqueState.formatKey = cleanFmt;
        plaqueState.manualGradientOverride = false;
        document.querySelectorAll('#admin-plaque-formats .fmt-btn').forEach((btn) => {
            const active = btn.dataset.format === cleanFmt;
            btn.className = `fmt-btn p-2.5 rounded-xl border text-left min-h-[54px] ${active
                ? 'bg-amberGold text-pureBlack border-amberBright shadow-[0_0_20px_rgba(245,166,35,0.25)]'
                : 'bg-pureBlack text-zinc-200 border-pantherBorder hover:border-amberGold'}`;
        });
        const preset = PantherPlaqueEngine.PRESETS[cleanFmt] || PantherPlaqueEngine.PRESETS.story;
        const canvas = document.getElementById('admin-plaque-canvas');
        if (canvas) {
            canvas.style.aspectRatio = `${preset.width} / ${preset.height}`;
        }
        document.getElementById('admin-preview-badge').textContent = `${preset.ratio} · ${preset.width} × ${preset.height}`;
        document.getElementById('admin-preview-hint').textContent = preset.hint;
        syncAdminCategoryUI();
        renderAdminPlaque();
    }

    function isFeedFormatKey(fmt) {
        const target = fmt || plaqueState.formatKey;
        return target === 'portrait' || target === 'post';
    }

    function resolveAdminShowCategory(fmt) {
        return isFeedFormatKey(fmt || plaqueState.formatKey);
    }

    function resolveEditingCategoryKey() {
        const items = (plaqueState.categorySettings && plaqueState.categorySettings.items) || {};
        if (plaqueState.categoryKey && plaqueState.categoryKey !== 'auto' && items[plaqueState.categoryKey]) {
            return plaqueState.categoryKey;
        }
        const p = getActiveAdminProduct();
        if (window.PantherPlaqueEngine && PantherPlaqueEngine.resolveCategoryMeta) {
            const meta = PantherPlaqueEngine.resolveCategoryMeta(p || {}, 'auto', '', '', '', plaqueState.categorySettings);
            if (meta && meta.key && items[meta.key]) {
                return meta.key;
            }
        }
        const keys = Object.keys(items);
        return keys[0] || 'cesped';
    }

    function getProductMatchedCategoryKey() {
        const p = getActiveAdminProduct();
        if (window.PantherPlaqueEngine && PantherPlaqueEngine.resolveCategoryMeta) {
            return PantherPlaqueEngine.resolveCategoryMeta(p || {}, 'auto', '', '', '', plaqueState.categorySettings).key || 'cesped';
        }
        return 'cesped';
    }

    function renderAdminCategoryChips() {
        const box = document.getElementById('admin-plaque-categories');
        if (!box) return;
        const items = (plaqueState.categorySettings && plaqueState.categorySettings.items) || {};
        const allEntries = Object.values(items);
        const dbEntries = allEntries.filter((it) => it && it.isDb !== false);
        const visibleList = dbEntries.length ? dbEntries : allEntries;

        const autoActive = (plaqueState.categoryKey || 'auto') === 'auto';
        const prodMatchKey = getProductMatchedCategoryKey();
        const escapeTxt = (s) => String(s || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');

        const autoBtn = `
            <button type="button" data-cat-key="auto" onclick="selectAdminCategory('auto')"
                class="cat-chip-btn w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl border text-[11px] font-bold transition ${autoActive
                    ? 'bg-amberGold/15 text-amberBright border-amberGold'
                    : 'bg-pantherCard/60 text-zinc-300 border-pantherBorder hover:border-amberGold/60'}">
                <span>✨ Auto según categoría del producto</span>
                <span class="text-[10px] font-semibold opacity-80">${autoActive ? 'Activo' : 'Usar auto'}</span>
            </button>`;

        const rowsHtml = visibleList.map((it) => {
            const k = String(it.key || it.slug || '');
            const escK = k.replace(/'/g, "\\'");
            const isSelected = plaqueState.categoryKey === k || (autoActive && k === prodMatchKey);
            const isPinnedOrSaved = Boolean(it.isSaved || it.isPinned);
            const hexUp = String(it.hex || '#F5A623').toUpperCase();
            const hexEndUp = String(it.hexEnd || it.hex || '#EA580C').toUpperCase();
            const statusPill = it._dirty
                ? '<span class="px-1.5 py-0.5 rounded bg-amberGold/20 text-amberBright text-[9px] font-bold uppercase shrink-0">Sin guardar</span>'
                : (isPinnedOrSaved
                    ? '<span class="px-1.5 py-0.5 rounded bg-emeraldDeal/20 text-emeraldDeal text-[9px] font-bold uppercase shrink-0">🔒 Fijado</span>'
                    : '<span class="px-1.5 py-0.5 rounded bg-zinc-800 text-zinc-400 text-[9px] font-semibold shrink-0">Base</span>');

            const resetBtn = (it._dirty || isPinnedOrSaved)
                ? `<button type="button" onclick="resetCategoryColorByKey('${escK}')" title="Volver al color base" class="px-1.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] text-zinc-400 hover:text-amberBright shrink-0">↺</button>`
                : '';

            return `
                <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-xl border transition ${isSelected
                    ? 'bg-pantherCard border-amberGold shadow-[0_0_14px_rgba(245,166,35,0.14)]'
                    : 'bg-pantherCard/50 border-pantherBorder hover:border-amberGold/50'}">
                    <button type="button" data-cat-key="${escK}" onclick="selectAdminCategory('${escK}')" class="cat-chip-btn flex-1 min-w-0 flex items-center gap-2 text-left py-0.5">
                        <span data-cat-dot="${escK}" class="w-3.5 h-3.5 rounded-full shrink-0 border border-white/30" style="background:linear-gradient(135deg,${hexUp},${hexEndUp})"></span>
                        <span class="text-[11px] font-bold text-white truncate">${it.icon || '⚽'} ${escapeTxt(it.name || k)}</span>
                        ${statusPill}
                    </button>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <span data-cat-hex="${escK}" class="hidden sm:inline text-[10px] font-mono text-zinc-400">${hexUp}</span>
                        <label title="Elegir color para ${escapeTxt(it.name || k)}" class="inline-flex items-center justify-center p-0.5 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold cursor-pointer">
                            <input type="color" data-cat-color-input="${escK}" value="${hexUp}" oninput="applyCategoryRowColor('${escK}', this.value)" onchange="syncAdminCategoryUI()" class="w-6 h-6 bg-transparent border-0 cursor-pointer p-0 rounded-full">
                        </label>
                        ${resetBtn}
                    </div>
                </div>`;
        }).join('');

        box.innerHTML = autoBtn + rowsHtml;
    }

    function setFeedSurfaceMode(themeKey) {
        plaqueState.themeKey = themeKey === 'clean' ? 'clean' : 'neon';
        syncAdminCategoryUI();
        selectAdminTheme(plaqueState.themeKey);
    }

    function syncAdminCategoryUI() {
        const isFeed = isFeedFormatKey();
        const feedCard = document.getElementById('admin-feed-category-card');
        const nonFeedWrap = document.getElementById('admin-nonfeed-gradient-wrap');
        if (feedCard) feedCard.classList.toggle('hidden', !isFeed);
        if (nonFeedWrap) nonFeedWrap.classList.toggle('hidden', isFeed);

        const isClean = plaqueState.themeKey === 'clean';
        const darkBtn = document.getElementById('feed-surface-dark-btn');
        const lightBtn = document.getElementById('feed-surface-light-btn');
        if (darkBtn) {
            darkBtn.className = `px-2 py-1 rounded-lg text-[10px] font-bold transition ${!isClean ? 'bg-amberGold text-pureBlack' : 'text-zinc-300 hover:text-white'}`;
        }
        if (lightBtn) {
            lightBtn.className = `px-2 py-1 rounded-lg text-[10px] font-bold transition ${isClean ? 'bg-amberGold text-pureBlack' : 'text-zinc-300 hover:text-white'}`;
        }

        renderAdminCategoryChips();

        const editKey = resolveEditingCategoryKey();
        const item = (plaqueState.categorySettings && plaqueState.categorySettings.items && plaqueState.categorySettings.items[editKey]) || null;
        const nameEl = document.getElementById('admin-cat-editing-name');
        if (nameEl) {
            if (item) {
                nameEl.textContent = `${item.icon || '🏷️'} ${item.name || editKey} (${String(item.hex || '#F5A623').toUpperCase()})`;
            } else {
                nameEl.textContent = '✨ Categoría actual';
            }
        }
    }

    function ensureEditableCategoryItem(editKey) {
        if (!plaqueState.categorySettings || typeof plaqueState.categorySettings !== 'object') {
            plaqueState.categorySettings = { feedOnly: true, tintFeedPlaques: true, items: {} };
        }
        if (!plaqueState.categorySettings.items || typeof plaqueState.categorySettings.items !== 'object') {
            plaqueState.categorySettings.items = {};
        }
        if (!plaqueState.categorySettings.items[editKey]) {
            const meta = (window.PantherPlaqueEngine && PantherPlaqueEngine.resolveCategoryMeta)
                ? PantherPlaqueEngine.resolveCategoryMeta(getActiveAdminProduct() || {}, editKey, '', '', '', plaqueState.categorySettings)
                : { key: editKey, name: editKey, label: editKey.toUpperCase(), icon: '⚽', hex: '#F5A623', hexEnd: '#EA580C' };
            plaqueState.categorySettings.items[editKey] = {
                key: editKey,
                slug: editKey,
                name: meta.name || meta.label,
                label: meta.label,
                icon: meta.icon || '⚽',
                hex: meta.hex || '#F5A623',
                hexEnd: meta.hexEnd || '#EA580C',
                isDb: false,
            };
        }
        return plaqueState.categorySettings.items[editKey];
    }

    function selectAdminCategory(catKey) {
        plaqueState.categoryKey = catKey || 'auto';
        plaqueState.manualGradientOverride = false;
        if (catKey && catKey !== 'auto') {
            const item = ensureEditableCategoryItem(catKey);
            item.isPinned = true;
            delete item._reset;
        }
        syncAdminCategoryUI();
        renderAdminPlaque();
    }

    function applyCategoryRowColor(catKey, hex) {
        if (!hex || !/^#[0-9a-fA-F]{6}$/.test(hex.trim())) return;
        const cleanHex = hex.trim().toUpperCase();
        const item = ensureEditableCategoryItem(catKey);
        item.hex = cleanHex;
        item.hexEnd = (window.PantherPlaqueEngine && PantherPlaqueEngine.shadeHex)
            ? PantherPlaqueEngine.shadeHex(cleanHex, -38)
            : cleanHex;
        item.isPinned = true;
        item._dirty = true;
        delete item._reset;
        plaqueState.categoryKey = catKey;
        plaqueState.manualGradientOverride = false;

        // Actualizar indicadores visuales inline sin destruir el <input type="color"> mientras se elige tono
        const dotEl = document.querySelector(`[data-cat-dot="${catKey}"]`);
        if (dotEl) dotEl.style.background = `linear-gradient(135deg,${item.hex},${item.hexEnd})`;
        const hexLbl = document.querySelector(`[data-cat-hex="${catKey}"]`);
        if (hexLbl) hexLbl.textContent = cleanHex;
        const nameEl = document.getElementById('admin-cat-editing-name');
        if (nameEl) {
            nameEl.textContent = `${item.icon || '🏷️'} ${item.name || catKey} (${cleanHex})`;
        }
        const activeInp = document.activeElement;
        if (!activeInp || activeInp.dataset?.catColorInput !== catKey) {
            syncAdminCategoryUI();
        }
        renderAdminPlaque();
    }

    function applyAdminCategoryColor(hex) {
        applyCategoryRowColor(resolveEditingCategoryKey(), hex);
        syncAdminCategoryUI();
    }

    function resetCategoryColorByKey(catKey) {
        const item = ensureEditableCategoryItem(catKey);
        const def = (window.PantherPlaqueEngine && PantherPlaqueEngine.resolveCategoryMeta)
            ? PantherPlaqueEngine.resolveCategoryMeta({ category: item.name, type: item.tipo }, 'auto')
            : { hex: '#F5A623', hexEnd: '#EA580C', label: String(item.name || 'CATEGORÍA').toUpperCase() };
        item.hex = def.hex;
        item.hexEnd = def.hexEnd;
        item.label = def.label;
        item.isSaved = false;
        item.isPinned = false;
        item._dirty = false;
        item._reset = true;
        syncAdminCategoryUI();
        renderAdminPlaque();
    }

    function showCategorySaveFeedback(msg, isError = false) {
        const el = document.getElementById('admin-cat-save-feedback');
        if (!el) return;
        el.textContent = msg;
        el.className = isError
            ? 'text-[10px] font-semibold px-2.5 py-1.5 rounded-xl border bg-red-500/10 border-red-500/40 text-red-300'
            : 'text-[10px] font-semibold px-2.5 py-1.5 rounded-xl border bg-emeraldDeal/10 border-emeraldDeal/40 text-emeraldDeal';
        el.classList.remove('hidden');
    }

    async function saveAdminCategoryColors() {
        const btn = document.getElementById('admin-save-cat-colors-btn');
        const origLabel = btn ? btn.textContent : '';
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Guardando colores...';
        }
        try {
            // Fijar el color de las categorías ya fijadas/editadas + la categoría actualmente seleccionada
            const activeKey = resolveEditingCategoryKey();
            const itemsToSave = {};
            const allItems = (plaqueState.categorySettings && plaqueState.categorySettings.items) || {};
            Object.entries(allItems).forEach(([k, entry]) => {
                if (!entry || entry._reset) return;
                if (entry.isSaved || entry.isPinned || entry._dirty || k === activeKey) {
                    itemsToSave[k] = {
                        hex: entry.hex,
                        hexEnd: entry.hexEnd,
                        label: entry.label,
                        icon: entry.icon,
                    };
                }
            });

            const resp = await fetch('?c=Admin&a=placas_colores_save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    tintFeedPlaques: true,
                    items: itemsToSave,
                }),
            });
            const data = await resp.json();
            if (!resp.ok || !data.ok) {
                throw new Error(data.error || 'No se pudieron guardar los colores.');
            }
            if (data.settings) {
                STUDIO.plaqueCategorySettings = data.settings;
                plaqueState.categorySettings = JSON.parse(JSON.stringify(data.settings));
            }
            syncAdminCategoryUI();
            renderAdminPlaque();
            showCategorySaveFeedback('✓ Colores fijados y guardados — se mantendrán iguales en 4:5 y 1:1.', false);
            showAdminStatus(data.message || 'Colores fijos guardados para Feed 4:5 y 1:1.');
        } catch (err) {
            showCategorySaveFeedback(err.message || 'Error al guardar colores.', true);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.textContent = origLabel || '💾 Guardar Colores Fijos (4:5 y 1:1)';
            }
        }
    }

    function syncAdminOfferUI() {
        const toggleEl = document.getElementById('admin-plaque-offer-toggle');
        if (toggleEl) {
            toggleEl.checked = Boolean(plaqueState.offerMode);
        }
        const bodyEl = document.getElementById('admin-offer-controls-body');
        if (bodyEl) {
            bodyEl.classList.toggle('opacity-65', !plaqueState.offerMode);
        }
        const curHex = String(plaqueState.offerColorHex || '#EF4444').toUpperCase();
        const colorInp = document.getElementById('admin-plaque-offer-color');
        if (colorInp) colorInp.value = curHex;
        document.querySelectorAll('.offer-color-dot').forEach((btn) => {
            const active = String(btn.dataset.offerHex || '').toUpperCase() === curHex;
            btn.className = `offer-color-dot w-6 h-6 rounded-full border-2 transition shrink-0 ${active
                ? 'border-white scale-110 shadow-[0_0_12px_rgba(255,255,255,0.45)]'
                : 'border-white/25 opacity-80 hover:opacity-100'}`;
        });
    }

    function toggleAdminOfferMode(checked) {
        plaqueState.offerMode = Boolean(checked);
        syncAdminOfferUI();
        if (!plaqueState.captionDirty) syncAdminCaption(plaqueState.captionPlatform);
        renderAdminPlaque();
    }

    function selectAdminOfferColor(hex) {
        if (!hex || !/^#[0-9a-fA-F]{6}$/.test(hex.trim())) return;
        plaqueState.offerColorHex = hex.trim().toUpperCase();
        plaqueState.offerMode = true;
        syncAdminOfferUI();
        renderAdminPlaque();
    }

    function onAdminOfferDeadlineInput() {
        const val = document.getElementById('admin-plaque-offer-deadline')?.value?.trim() || '';
        if (val) {
            plaqueState.offerMode = true;
            syncAdminOfferUI();
        }
        if (!plaqueState.captionDirty) syncAdminCaption(plaqueState.captionPlatform);
        renderAdminPlaque();
    }

    function onAdminOfferDatePick(isoDate) {
        if (!isoDate) return;
        const m = String(isoDate).match(/^(\d{4})-(\d{2})-(\d{2})$/);
        const formatted = m ? `${m[3]}/${m[2]}/${m[1]}` : isoDate;
        const dlEl = document.getElementById('admin-plaque-offer-deadline');
        if (dlEl) dlEl.value = formatted;
        plaqueState.offerMode = true;
        syncAdminOfferUI();
        if (!plaqueState.captionDirty) syncAdminCaption(plaqueState.captionPlatform);
        renderAdminPlaque();
    }

    function setAdminOfferQuickDeadline(offset) {
        const now = new Date();
        if (offset === 'weekend') {
            const day = now.getDay();
            const add = day === 0 ? 0 : (7 - day);
            now.setDate(now.getDate() + add);
        } else {
            now.setDate(now.getDate() + Number(offset || 0));
        }
        const dd = String(now.getDate()).padStart(2, '0');
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const yyyy = now.getFullYear();
        const iso = `${yyyy}-${mm}-${dd}`;
        const dateEl = document.getElementById('admin-plaque-offer-date');
        if (dateEl) dateEl.value = iso;
        const dlEl = document.getElementById('admin-plaque-offer-deadline');
        if (dlEl) {
            dlEl.value = offset === 0 ? `HOY ${dd}/${mm}` : (offset === 1 ? `MAÑANA ${dd}/${mm}` : `${dd}/${mm}/${yyyy}`);
        }
        plaqueState.offerMode = true;
        syncAdminOfferUI();
        if (!plaqueState.captionDirty) syncAdminCaption(plaqueState.captionPlatform);
        renderAdminPlaque();
    }

    function clearAdminOfferDeadline() {
        const dlEl = document.getElementById('admin-plaque-offer-deadline');
        const dateEl = document.getElementById('admin-plaque-offer-date');
        if (dlEl) dlEl.value = '';
        if (dateEl) dateEl.value = '';
        if (!plaqueState.captionDirty) syncAdminCaption(plaqueState.captionPlatform);
        renderAdminPlaque();
    }

    function selectAdminTheme(themeKey) {
        plaqueState.themeKey = themeKey;
        document.querySelectorAll('#admin-plaque-themes .theme-btn').forEach((btn) => {
            const active = btn.dataset.theme === themeKey;
            const spanFull = btn.dataset.theme === 'clean' ? 'sm:col-span-3 col-span-2 justify-center' : '';
            btn.className = `theme-btn ${spanFull} px-2.5 py-2.5 sm:py-2 rounded-xl border text-[11px] font-bold flex items-center gap-1.5 transition ${active
                ? 'bg-amberGold text-pureBlack border-amberBright'
                : 'bg-pureBlack text-zinc-300 border-pantherBorder hover:border-amberGold'}`;
        });
        const activeTheme = (PantherPlaqueEngine.THEMES && PantherPlaqueEngine.THEMES[themeKey]) || null;
        if (activeTheme && !plaqueState.customAccentHex) {
            const pInp = document.getElementById('admin-plaque-color-input');
            const sInp = document.getElementById('admin-plaque-secondary-input');
            if (pInp && activeTheme.rayLeftHex) pInp.value = activeTheme.rayLeftHex;
            if (sInp && activeTheme.rayRightHex) sInp.value = activeTheme.rayRightHex;
        }
        renderAdminPlaque();
    }

    function setAdminFitMode(mode) {
        plaqueState.fitMode = mode === 'cover' ? 'cover' : 'contain';
        const cBtn = document.getElementById('fit-contain-btn');
        const vBtn = document.getElementById('fit-cover-btn');
        cBtn.className = `px-2.5 py-1.5 sm:py-1 rounded-lg text-[11px] font-bold ${plaqueState.fitMode === 'contain' ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
        vBtn.className = `px-2.5 py-1.5 sm:py-1 rounded-lg text-[11px] font-bold ${plaqueState.fitMode === 'cover' ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
        const minZ = plaqueState.fitMode === 'cover' ? 100 : 65;
        const zoomEl = document.getElementById('admin-plaque-zoom');
        if (zoomEl) {
            zoomEl.min = String(minZ);
            if (Number(zoomEl.value || 100) < minZ) {
                zoomEl.value = String(minZ);
            }
        }
        const p85 = document.getElementById('admin-zoom-preset-85');
        if (p85) {
            p85.disabled = plaqueState.fitMode === 'cover';
            p85.classList.toggle('opacity-35', plaqueState.fitMode === 'cover');
        }
        renderAdminPlaque();
    }

    function resetAdminImageTransform() {
        const zoomEl = document.getElementById('admin-plaque-zoom');
        if (zoomEl) zoomEl.value = '100';
        plaqueState.offsetX = 0;
        plaqueState.offsetY = 0;
        plaqueState.manualFocused = false;
        renderAdminPlaque();
    }

    function getAdminCaptionOverrides() {
        return {
            ...getAdminPricingOverrides(),
            offerMode: Boolean(plaqueState.offerMode),
            offerDeadline: document.getElementById('admin-plaque-offer-deadline')?.value || '',
        };
    }

    function syncAdminCaption(platform) {
        const p = getActiveAdminProduct();
        const plat = platform || plaqueState.captionPlatform || 'instagram';
        plaqueState.captionPlatform = plat;
        const capEl = document.getElementById('admin-plaque-caption');
        if (capEl) {
            capEl.value = PantherPlaqueEngine.buildPlatformCaption(plat, p, STUDIO.config, getProductShareUrl(p), getAdminCaptionOverrides());
        }
    }

    function applyPlatformCaption(platform) {
        plaqueState.captionDirty = false;
        syncAdminCaption(platform);
        showAdminStatus(`Texto optimizado para ${platform.toUpperCase()} listo.`);
    }

    function onAdminPricingInput() {
        updateOgPreviewCard();
        if (!plaqueState.captionDirty) {
            syncAdminCaption(plaqueState.captionPlatform);
        }
        renderAdminPlaque();
    }

    function onAdminProductChange() {
        plaqueState.customPhotoUrl = '';
        plaqueState.imageUrl = '';
        plaqueState.offsetX = 0;
        plaqueState.offsetY = 0;
        plaqueState.manualFocused = false;
        plaqueState.captionDirty = false;
        document.getElementById('admin-og-save-feedback')?.classList.add('hidden');
        const customInp = document.getElementById('admin-custom-photo');
        if (customInp) customInp.value = '';
        const promoEl = document.getElementById('admin-plaque-promo');
        if (promoEl) delete promoEl.dataset.userEdited;
        plaqueState.categoryKey = 'auto';
        plaqueState.manualGradientOverride = false;
        const pInit = getActiveAdminProduct();
        plaqueState.selectedColor = (pInit && pInit.colors && pInit.colors[0]) || '';
        if (pInit && plaqueState.selectedColor && pInit.colorImages && pInit.colorImages[plaqueState.selectedColor]) {
            plaqueState.imageUrl = pInit.colorImages[plaqueState.selectedColor];
        }
        syncAdminPricingInputsFromProduct(pInit);
        markAdminOgInitialBaseline(pInit);
        renderAdminProductColors();
        renderAdminGallery();
        detectPlaqueImageColors();
        updateOgPreviewCard();
        syncAdminCaption('instagram');
        renderAdminPlaque();
    }

    function applyPlaqueDualPreset(leftHex, rightHex, labelName) {
        plaqueState.customAccentHex = String(leftHex || '').toUpperCase();
        plaqueState.customSecondaryHex = String(rightHex || '').toUpperCase();
        plaqueState.customAccentName = labelName || `${leftHex} → ${rightHex}`;
        plaqueState.manualGradientOverride = true;
        const pInp = document.getElementById('admin-plaque-color-input');
        const sInp = document.getElementById('admin-plaque-secondary-input');
        if (pInp && plaqueState.customAccentHex) pInp.value = plaqueState.customAccentHex;
        if (sInp && plaqueState.customSecondaryHex) sInp.value = plaqueState.customSecondaryHex;
        const badge = document.getElementById('admin-plaque-color-badge');
        if (badge) {
            badge.textContent = plaqueState.customAccentName;
            badge.classList.remove('hidden');
        }
        document.getElementById('admin-plaque-color-reset')?.classList.remove('hidden');
        renderAdminPlaque();
    }

    function applyPlaqueSecondaryColor(hex) {
        if (!hex || !/^#[0-9a-fA-F]{6}$/.test(hex.trim())) return;
        plaqueState.customSecondaryHex = hex.trim().toUpperCase();
        plaqueState.manualGradientOverride = true;
        if (!plaqueState.customAccentHex) {
            const pInp = document.getElementById('admin-plaque-color-input');
            if (pInp && pInp.value) plaqueState.customAccentHex = pInp.value.toUpperCase();
        }
        const badge = document.getElementById('admin-plaque-color-badge');
        if (badge) {
            badge.textContent = `${plaqueState.customAccentHex || 'Degradé'} → ${plaqueState.customSecondaryHex}`;
            badge.classList.remove('hidden');
        }
        document.getElementById('admin-plaque-color-reset')?.classList.remove('hidden');
        renderAdminPlaque();
    }

    function applyPlaqueCustomColor(hex, labelName) {
        if (!hex || !/^#[0-9a-fA-F]{6}$/.test(hex.trim())) return;
        const clean = hex.trim().toUpperCase();
        plaqueState.customAccentHex = clean;
        plaqueState.customAccentName = labelName || clean;
        plaqueState.manualGradientOverride = true;
        if (!plaqueState.customSecondaryHex) {
            const sInp = document.getElementById('admin-plaque-secondary-input');
            if (sInp && sInp.value) plaqueState.customSecondaryHex = sInp.value.toUpperCase();
        }
        const inp = document.getElementById('admin-plaque-color-input');
        if (inp) inp.value = clean;
        const badge = document.getElementById('admin-plaque-color-badge');
        if (badge) {
            badge.textContent = `${plaqueState.customAccentName} → ${plaqueState.customSecondaryHex || clean}`;
            badge.classList.remove('hidden');
        }
        document.getElementById('admin-plaque-color-reset')?.classList.remove('hidden');
        renderAdminPlaque();
    }

    function resetAdminCustomColor() {
        plaqueState.customAccentHex = '';
        plaqueState.customSecondaryHex = '';
        plaqueState.customAccentName = '';
        plaqueState.manualGradientOverride = false;
        document.getElementById('admin-plaque-color-badge')?.classList.add('hidden');
        document.getElementById('admin-plaque-color-reset')?.classList.add('hidden');
        selectAdminTheme(plaqueState.themeKey || 'neon');
    }

    async function detectPlaqueImageColors() {
        const box = document.getElementById('admin-plaque-detected-colors');
        if (!box || !window.BagColorDetector) return;
        if (!plaqueState.imageUrl) {
            box.innerHTML = '<span class="text-[10px] text-zinc-500">Sin imagen seleccionada.</span>';
            return;
        }
        box.innerHTML = '<span class="text-[10px] text-amberBright">Detectando tonos...</span>';
        try {
            const palette = await BagColorDetector.extractPalette(plaqueState.imageUrl, { maxColors: 6 });
            BagColorDetector.renderPaletteButtons(box, palette, (c) => applyPlaqueCustomColor(c.hex, c.nameEs));
        } catch (err) {
            box.innerHTML = '<span class="text-[10px] text-zinc-500">No se pudieron extraer tonos automáticos.</span>';
        }
    }

    function getCurrentRenderOptions(formatOverride) {
        const targetFmt = formatOverride || plaqueState.formatKey;
        const isOgDark = targetFmt === 'og_dark';
        const isFeed = isFeedFormatKey(targetFmt);
        const zoomPct = Number(document.getElementById('admin-plaque-zoom').value || 100);
        const ov = getAdminPricingOverrides();
        return {
            product: getActiveAdminProduct() || {},
            cfg: STUDIO.config,
            colorsMap: STUDIO.colorsMap,
            formatKey: targetFmt,
            themeKey: isOgDark ? 'obsidian' : plaqueState.themeKey,
            customAccentHex: isOgDark ? '' : plaqueState.customAccentHex,
            customSecondaryHex: isOgDark ? '' : plaqueState.customSecondaryHex,
            manualGradientOverride: (isFeed || isOgDark) ? false : Boolean(plaqueState.manualGradientOverride),
            selectedColor: plaqueState.selectedColor,
            imageUrl: plaqueState.imageUrl,
            fitMode: isOgDark ? 'contain' : plaqueState.fitMode,
            zoom: isOgDark ? 1 : (zoomPct / 100),
            offsetX: isOgDark ? 0 : (plaqueState.offsetX || 0),
            offsetY: isOgDark ? 0 : (plaqueState.offsetY || 0),
            autoFocus: isOgDark,
            promoText: document.getElementById('admin-plaque-promo')?.value || '',
            ctaText: document.getElementById('admin-plaque-cta').value,
            showLogo: true,
            showPrice: true,
            showSpecs: false,
            showLocationBadge: true,
            showCategoryBadge: resolveAdminShowCategory(targetFmt) || isOgDark,
            categoryKey: plaqueState.categoryKey || 'auto',
            plaqueCategorySettings: plaqueState.categorySettings || null,
            tintPlaqueByCategory: isFeed,
            offerMode: Boolean(plaqueState.offerMode),
            offerDeadline: document.getElementById('admin-plaque-offer-deadline')?.value || '',
            offerColorHex: plaqueState.offerColorHex || '#EF4444',
            overrideListPrice: ov.overrideListPrice,
            overrideTransferPct: ov.overrideTransferPct,
            overrideCuotas: ov.overrideCuotas,
        };
    }

    function updateEncajeReadouts() {
        const zoomPct = Number(document.getElementById('admin-plaque-zoom')?.value || 100);
        const zv = document.getElementById('admin-zoom-val');
        if (zv) zv.textContent = `${zoomPct}%`;
        const ov = document.getElementById('admin-offset-val');
        if (ov) ov.textContent = `X:${Math.round(plaqueState.offsetX || 0)} · Y:${Math.round(plaqueState.offsetY || 0)}`;
    }

    function renderAdminPlaque() {
        const p = getActiveAdminProduct();
        if (!p) return Promise.resolve();
        const ind = document.getElementById('admin-rendering-ind');
        if (typeof PantherPlaqueEngine === 'undefined') {
            if (ind) ind.classList.add('hidden');
            showAdminStatus('Error: no se pudo cargar el motor de placas (social-plaque.js). Recargá la página.');
            return Promise.resolve();
        }
        updateEncajeReadouts();

        ind.classList.remove('hidden');
        plaqueState.renderPromise = PantherPlaqueEngine.renderPlaque(document.getElementById('admin-plaque-canvas'), getCurrentRenderOptions())
            .catch((err) => {
                showAdminStatus('No se pudo renderizar la placa: ' + ((err && err.message) ? err.message : 'revisá la imagen del producto.'));
            }).finally(() => {
                ind.classList.add('hidden');
                renderAdminOgPreviewThumb();
            });
        return plaqueState.renderPromise;
    }

    async function downloadAdminPlaque(mimeType = 'image/png') {
        await plaqueState.renderPromise;
        const p = getActiveAdminProduct();
        const quality = mimeType === 'image/jpeg' ? 0.94 : 1.0;
        const blob = await PantherPlaqueEngine.downloadPlaque(document.getElementById('admin-plaque-canvas'), p, plaqueState.formatKey, mimeType, quality);
        const kb = Math.max(1, Math.round((blob?.size || 0) / 1024));
        showAdminStatus(`Placa descargada (${kb} KB) lista para publicar.`);
    }

    async function downloadAdminCampaignPack() {
        const p = getActiveAdminProduct();
        if (!p || typeof PantherPlaqueEngine === 'undefined') return;
        const offscreen = document.createElement('canvas');
        for (const fmt of ['story', 'portrait', 'post']) {
            await PantherPlaqueEngine.renderPlaque(offscreen, getCurrentRenderOptions(fmt));
            await PantherPlaqueEngine.downloadPlaque(offscreen, p, fmt, 'image/jpeg', 0.94);
            await new Promise((r) => setTimeout(r, 280));
        }
        showAdminStatus('Pack campaña (Historia 9:16 + Vertical 4:5 + Cuadrado 1:1) descargado.');
    }

    async function copyAdminPlaque() {
        await plaqueState.renderPromise;
        const ok = await PantherPlaqueEngine.copyPlaqueImage(document.getElementById('admin-plaque-canvas'));
        showAdminStatus(ok ? 'Imagen copiada al portapapeles.' : 'Tu navegador no permite copiar imágenes directas; usá Descargar PNG HD.');
    }

    async function copyAdminProductUrl() {
        const p = getActiveAdminProduct();
        const url = getProductShareUrl(p);
        await ensureAdminOgUrlSaved();
        try {
            await navigator.clipboard.writeText(url);
            showAdminStatus('Enlace con portada oscura 1:1 copiado: ' + url);
        } catch (e) {
            showAdminStatus('URL del producto lista: ' + url);
        }
    }

    async function openAdminOgTestLink(ev) {
        if (ev) ev.preventDefault();
        const p = getActiveAdminProduct();
        const url = getProductShareUrl(p);
        await ensureAdminOgUrlSaved();
        window.open(url, '_blank', 'noopener');
        return false;
    }

    async function shareAdminNetwork(net) {
        await plaqueState.renderPromise;
        await ensureAdminOgUrlSaved();
        const p = getActiveAdminProduct();
        const caption = document.getElementById('admin-plaque-caption').value;
        await PantherPlaqueEngine.shareToNetwork({
            network: net,
            canvas: document.getElementById('admin-plaque-canvas'),
            product: p,
            cfg: STUDIO.config,
            caption,
            productUrl: getProductShareUrl(p),
            formatKey: plaqueState.formatKey,
            onStatus: showAdminStatus,
        });
    }

    const STUDIO_TAB_LABELS = {
        foto: '👟 Foto & Producto',
        degrade: '🎨 Degradé, Categoría & Oferta',
        encaje: '🔍 Encaje en Recuadro & Zoom',
        publicar: '🚀 Precio, Copy & Publicar',
    };

    function applyStudioMobileVisibility() {
        const showAll = Boolean(plaqueState.mobileShowAll);
        const curTab = plaqueState.activeTab || 'foto';

        document.querySelectorAll('#admin-studio-tabs .studio-tab-btn').forEach((btn) => {
            const active = !showAll && btn.dataset.studioTabBtn === curTab;
            btn.className = `studio-tab-btn flex flex-col items-center justify-center py-1.5 px-1 rounded-xl border text-[10px] font-bold leading-tight min-h-[46px] transition ${active
                ? 'bg-amberGold text-pureBlack border-amberBright shadow-[0_0_16px_rgba(245,166,35,0.28)]'
                : 'bg-pureBlack text-zinc-300 border-pantherBorder hover:border-amberGold'}`;
        });

        const lblEl = document.getElementById('admin-mobile-section-label');
        if (lblEl) {
            lblEl.textContent = showAll ? '📋 Todas las herramientas' : (STUDIO_TAB_LABELS[curTab] || 'Herramientas de Edición');
        }

        document.querySelectorAll('#admin-studio-panel .studio-section').forEach((sec) => {
            const matches = showAll || sec.dataset.studioSection === curTab;
            sec.classList.toggle('studio-mobile-hidden', !matches);
        });

        const ogCard = document.getElementById('admin-og-preview-card');
        if (ogCard) {
            const showOg = showAll || curTab === 'publicar';
            ogCard.classList.toggle('studio-mobile-hidden', !showOg);
        }

        const allBtn = document.getElementById('admin-show-all-btn');
        if (allBtn) {
            allBtn.textContent = showAll ? '📱 Pestañas' : '📋 Ver todo';
            allBtn.className = showAll
                ? 'px-2.5 py-1 rounded-full bg-amberGold text-pureBlack text-[10px] font-bold transition'
                : 'px-2.5 py-1 rounded-full bg-pureBlack border border-pantherBorder text-[10px] font-bold text-zinc-300 transition';
        }
    }

    function selectAdminStudioTab(tabKey, skipScroll = false) {
        plaqueState.activeTab = tabKey || 'foto';
        plaqueState.mobileShowAll = false;
        applyStudioMobileVisibility();
        if (!skipScroll && window.innerWidth < 1280) {
            const panel = document.getElementById('admin-studio-panel');
            const preview = document.getElementById('admin-preview-card');
            if (panel) {
                const boundary = (plaqueState.mobilePinned && preview) ? (preview.getBoundingClientRect().bottom + 10) : 74;
                const overlap = boundary - panel.getBoundingClientRect().top;
                if (overlap > 0) {
                    window.scrollTo({ top: Math.max(0, window.scrollY - overlap - 4), behavior: 'auto' });
                }
            }
        }
    }

    function toggleAdminMobileShowAll() {
        plaqueState.mobileShowAll = !plaqueState.mobileShowAll;
        applyStudioMobileVisibility();
    }

    function toggleAdminPreviewPin() {
        plaqueState.mobilePinned = !plaqueState.mobilePinned;
        const card = document.getElementById('admin-preview-card');
        const btn = document.getElementById('admin-pin-toggle-btn');
        if (card) {
            card.classList.toggle('sticky', plaqueState.mobilePinned);
            card.classList.toggle('top-16', plaqueState.mobilePinned);
            card.classList.toggle('z-20', plaqueState.mobilePinned);
        }
        if (btn) {
            btn.textContent = plaqueState.mobilePinned ? '📌 Fija' : '🔓 Suelta';
            btn.className = plaqueState.mobilePinned
                ? 'xl:hidden px-2 py-1 rounded-lg bg-amberGold/15 border border-amberGold/40 text-[10px] font-bold text-amberBright transition'
                : 'xl:hidden px-2 py-1 rounded-lg bg-pureBlack border border-pantherBorder text-[10px] font-bold text-zinc-300 transition';
        }
    }

    function toggleAdminPreviewExpand() {
        plaqueState.mobileCompactPreview = !plaqueState.mobileCompactPreview;
        const card = document.getElementById('admin-preview-card');
        const stage = document.getElementById('admin-preview-stage');
        const btn = document.getElementById('admin-expand-toggle-btn');
        if (card) {
            card.classList.toggle('preview-expanded', !plaqueState.mobileCompactPreview);
        }
        if (stage) {
            stage.classList.toggle('min-h-[145px]', plaqueState.mobileCompactPreview);
            stage.classList.toggle('min-h-[300px]', !plaqueState.mobileCompactPreview);
        }
        if (btn) {
            btn.textContent = plaqueState.mobileCompactPreview ? '⤢ Grande' : '⤡ Compacta';
        }
    }

    function cycleAdminFormatMobile() {
        if (window.innerWidth >= 1280) return;
        const order = ['story', 'portrait', 'post', 'landscape'];
        const curIdx = order.indexOf(plaqueState.formatKey || 'story');
        const nextFmt = order[(curIdx + 1) % order.length];
        selectAdminFormat(nextFmt);
    }

    function stepAdminControl(inputId, delta) {
        const el = document.getElementById(inputId);
        if (!el) return;
        const min = plaqueState.fitMode === 'cover' ? Math.max(100, Number(el.min ?? 100)) : Number(el.min ?? -999);
        const max = Number(el.max ?? 999);
        const cur = Number(el.value || 0);
        const next = Math.max(min, Math.min(max, cur + Number(delta || 0)));
        el.value = String(next);
        plaqueState.manualFocused = true;
        renderAdminPlaque();
    }

    function setAdminZoomPreset(pct) {
        const el = document.getElementById('admin-plaque-zoom');
        if (!el) return;
        const minZ = plaqueState.fitMode === 'cover' ? 100 : 65;
        el.value = String(Math.max(minZ, Math.min(200, Number(pct) || 100)));
        plaqueState.manualFocused = true;
        renderAdminPlaque();
    }

    function nudgeAdminOffset(dx, dy) {
        plaqueState.offsetX = Math.max(-45, Math.min(45, Math.round((plaqueState.offsetX || 0) + Number(dx || 0))));
        plaqueState.offsetY = Math.max(-45, Math.min(45, Math.round((plaqueState.offsetY || 0) + Number(dy || 0))));
        plaqueState.manualFocused = true;
        renderAdminPlaque();
    }

    function toggleAdminDragMove(forceState) {
        plaqueState.dragMoveMode = (typeof forceState === 'boolean') ? forceState : !plaqueState.dragMoveMode;
        const active = plaqueState.dragMoveMode;
        const canvas = document.getElementById('admin-plaque-canvas');
        const topBtn = document.getElementById('admin-drag-toggle-btn');
        const inlineBtn = document.getElementById('admin-drag-inline-btn');
        const hint = document.getElementById('admin-drag-hint');

        if (canvas) {
            canvas.classList.toggle('touch-none', active);
            canvas.classList.toggle('touch-pan-y', !active);
            canvas.classList.toggle('cursor-grab', active);
            canvas.classList.toggle('border-amberGold', active);
            canvas.classList.toggle('border-white/10', !active);
        }
        if (topBtn) {
            topBtn.textContent = active ? '✓ Listo' : '✋ Mover foto';
            topBtn.className = active
                ? 'px-2.5 py-1 rounded-lg bg-amberGold text-pureBlack text-[10px] font-extrabold transition'
                : 'px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder text-[10px] font-bold text-zinc-300 hover:border-amberGold transition';
        }
        if (inlineBtn) {
            inlineBtn.className = active
                ? 'py-2.5 px-3 rounded-xl bg-amberGold text-pureBlack font-extrabold text-xs transition flex items-center justify-center gap-1.5'
                : 'py-2.5 px-3 rounded-xl bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-bold text-zinc-200 transition flex items-center justify-center gap-1.5';
            inlineBtn.innerHTML = active
                ? '<span>✓ Arrastrando</span>'
                : '<span>✋ Mover en recuadro</span>';
        }
        if (hint) {
            hint.classList.toggle('hidden', !active);
        }
    }

    function bindCanvasTouchDrag() {
        const canvas = document.getElementById('admin-plaque-canvas');
        if (!canvas) return;
        let dragging = false;
        let startClientX = 0;
        let startClientY = 0;
        let startOffX = 0;
        let startOffY = 0;
        let rafId = 0;

        const scheduleRender = () => {
            if (rafId) return;
            rafId = window.requestAnimationFrame(() => {
                rafId = 0;
                renderAdminPlaque();
            });
        };

        canvas.addEventListener('pointerdown', (e) => {
            if (!plaqueState.dragMoveMode) return;
            dragging = true;
            startClientX = e.clientX;
            startClientY = e.clientY;
            startOffX = Number(plaqueState.offsetX || 0);
            startOffY = Number(plaqueState.offsetY || 0);
            try { canvas.setPointerCapture(e.pointerId); } catch (err) {}
            e.preventDefault();
        });

        canvas.addEventListener('pointermove', (e) => {
            if (!dragging || !plaqueState.dragMoveMode) return;
            const rect = canvas.getBoundingClientRect();
            const sensX = 100 / Math.max(120, rect.width * 0.52);
            const sensY = 100 / Math.max(120, rect.height * 0.42);
            plaqueState.offsetX = Math.max(-45, Math.min(45, Math.round(startOffX + (e.clientX - startClientX) * sensX)));
            plaqueState.offsetY = Math.max(-45, Math.min(45, Math.round(startOffY + (e.clientY - startClientY) * sensY)));
            plaqueState.manualFocused = true;
            scheduleRender();
            e.preventDefault();
        });

        const endDrag = (e) => {
            if (!dragging) return;
            dragging = false;
            try { canvas.releasePointerCapture(e.pointerId); } catch (err) {}
        };
        canvas.addEventListener('pointerup', endDrag);
        canvas.addEventListener('pointercancel', endDrag);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const capEl = document.getElementById('admin-plaque-caption');
        if (capEl) {
            capEl.addEventListener('input', () => { plaqueState.captionDirty = true; });
        }
        bindCanvasTouchDrag();
        const pInit = getActiveAdminProduct();
        plaqueState.selectedColor = (pInit && pInit.colors && pInit.colors[0]) || '';
        if (pInit && plaqueState.selectedColor && pInit.colorImages && pInit.colorImages[plaqueState.selectedColor]) {
            plaqueState.imageUrl = pInit.colorImages[plaqueState.selectedColor];
        }
        syncAdminPricingInputsFromProduct(pInit);
        markAdminOgInitialBaseline(pInit);
        renderAdminProductColors();
        renderAdminGallery();
        detectPlaqueImageColors();
        updateOgPreviewCard();
        syncAdminCaption('instagram');
        setAdminFitMode('contain');
        selectAdminTheme('neon');
        selectAdminFormat('story');
        selectAdminStudioTab('foto', true);
    });
</script>
