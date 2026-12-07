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
    'products'   => $studioProducts,
    'colorsMap'  => array_merge(['Obsidian' => '#111115', 'Ámbar' => '#F5A623'], $colorsMap ?? []),
    'selectedId' => $isDemoMode ? 'demo-1' : ($selectedId ?? ''),
    'storefrontOrigin'  => rtrim(baseUrl(''), '/') . '/',
    'fallbackLogoUrl'   => baseUrl('public/assets/img/panther-logo.png?v=3'),
];
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Marketing, SEO & Social Studio</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Placas Pro & Difusión en Redes Sociales</h2>
        <p class="text-xs text-zinc-400 mt-0.5">Diseñá placas estilo estadio, copiá textos optimizados por red y generá enlaces con vista previa profesional.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="?c=Home&a=sitemap" target="_blank" class="px-3.5 py-2 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-[11px] font-semibold text-zinc-300 transition">🗺️ Ver Sitemap SEO</a>
        <a href="?c=Admin&a=productos" class="px-4 py-2 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-xs font-semibold text-zinc-200 transition">← Catálogo</a>
    </div>
</div>

<?php if ($isDemoMode): ?>
    <div class="bg-amberGold/10 border border-amberGold/40 rounded-2xl p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-zinc-200">
            <strong class="text-amberBright uppercase">Vista previa de muestra:</strong> todavía no hay productos reales en la base de datos. Ya podés probar temas, formatos y previsualización social.
        </div>
        <a href="?c=Admin&a=producto_create" class="shrink-0 px-4 py-2 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">+ Crear Primer Producto</a>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <!-- Panel de Controles -->
    <div class="xl:col-span-5 bg-pantherCard border border-pantherBorder rounded-3xl p-5 space-y-5">
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">1. Elegí Producto</label>
            <select id="admin-plaque-product" onchange="onAdminProductChange()" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                <?php foreach ($studioProducts as $pr): ?>
                    <option value="<?= e($pr['id']) ?>" <?= ($studioBoot['selectedId'] === (string)$pr['id']) ? 'selected' : '' ?>>
                        <?= e($pr['name']) ?> — <?= formatARS($pr['listPrice']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Colores del producto seleccionables con su foto + Galería -->
        <div class="space-y-3">
            <div id="admin-plaque-colors-wrap" class="hidden space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">Color del producto (con foto)</label>
                    <label class="inline-flex items-center gap-1.5 text-[10px] text-zinc-300 cursor-pointer">
                        <input type="checkbox" id="admin-sync-model-color" onchange="onSyncModelColorToggle(this)" class="accent-[#F5A623]">
                        <span>Teñir placa al elegir</span>
                    </label>
                </div>
                <div id="admin-plaque-product-colors" class="flex flex-wrap gap-1.5"></div>
            </div>

            <div id="admin-plaque-gallery-wrap">
                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-2">Foto del producto</label>
                <div id="admin-plaque-gallery" class="flex gap-2 overflow-x-auto pb-1"></div>
            </div>
            <label class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-pureBlack border border-dashed border-pantherBorder hover:border-amberGold cursor-pointer text-[11px] text-zinc-300">
                <span>📷 Usar foto propia desde tu dispositivo</span>
                <span class="px-2 py-0.5 rounded bg-pantherCard text-amberBright font-bold text-[10px]">Elegir archivo</span>
                <input type="file" id="admin-custom-photo" accept="image/*" data-no-auto-opt="1" onchange="uploadTempPlaquePhoto(this)" class="hidden">
            </label>
        </div>

        <!-- Formatos -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">2. Tamaño & Estilo Visual</label>
            <div class="grid grid-cols-2 gap-2 mb-3" id="admin-plaque-formats">
                <button type="button" data-format="story" onclick="selectAdminFormat('story')" class="fmt-btn p-2.5 rounded-xl border text-left">
                    <p class="font-bold text-xs">📱 Historia / Reel (9:16)</p>
                    <p class="text-[10px] opacity-75">1080 × 1920 px · IG/TikTok/WA</p>
                </button>
                <button type="button" data-format="portrait" onclick="selectAdminFormat('portrait')" class="fmt-btn p-2.5 rounded-xl border text-left">
                    <p class="font-bold text-xs">📸 Post Vertical (4:5)</p>
                    <p class="text-[10px] opacity-75">1080 × 1350 px · IG Feed Pro</p>
                </button>
                <button type="button" data-format="post" onclick="selectAdminFormat('post')" class="fmt-btn p-2.5 rounded-xl border text-left">
                    <p class="font-bold text-xs">🟩 Post Cuadrado (1:1)</p>
                    <p class="text-[10px] opacity-75">1080 × 1080 px · IG / FB / WA</p>
                </button>
                <button type="button" data-format="landscape" onclick="selectAdminFormat('landscape')" class="fmt-btn p-2.5 rounded-xl border text-left">
                    <p class="font-bold text-xs">🖼️ Banner / Portada (16:9)</p>
                    <p class="text-[10px] opacity-75">1920 × 1080 px · FB / X / Web</p>
                </button>
            </div>

            <!-- Temas visuales -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5" id="admin-plaque-themes">
                <button type="button" data-theme="neon" onclick="selectAdminTheme('neon')" class="theme-btn px-2 py-2 rounded-xl border text-[11px] font-bold">💎 Turquesa &amp; Fucsia</button>
                <button type="button" data-theme="obsidian" onclick="selectAdminTheme('obsidian')" class="theme-btn px-2 py-2 rounded-xl border text-[11px] font-bold">🖤 Obsidian Oro</button>
                <button type="button" data-theme="bahia" onclick="selectAdminTheme('bahia')" class="theme-btn px-2 py-2 rounded-xl border text-[11px] font-bold">⚡ Bahía Eléctrico</button>
                <button type="button" data-theme="emerald" onclick="selectAdminTheme('emerald')" class="theme-btn px-2 py-2 rounded-xl border text-[11px] font-bold">🌿 Esmeralda Pro</button>
                <button type="button" data-theme="flash" onclick="selectAdminTheme('flash')" class="theme-btn px-2 py-2 rounded-xl border text-[11px] font-bold">🔥 Oferta Flash</button>
                <button type="button" data-theme="clean" onclick="selectAdminTheme('clean')" class="theme-btn px-2 py-2 rounded-xl border text-[11px] font-bold">🤍 Editorial Blanco</button>
            </div>

            <!-- Selector & Autodetección de Color desde la Foto -->
            <div class="mt-3 p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2.5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amberBright">🎨 Acentos &amp; Destellos de Luz</span>
                    <div class="flex items-center gap-1.5">
                        <span id="admin-plaque-color-badge" class="hidden text-[10px] font-mono text-zinc-200 px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder"></span>
                        <button type="button" id="admin-plaque-color-reset" onclick="resetAdminCustomColor()" class="hidden text-[10px] font-bold text-zinc-400 hover:text-amberBright">↺ Usar tema</button>
                    </div>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="applyPlaqueDualPreset('#00F0D4', '#FF2E8B', 'Turquesa &amp; Fucsia')" class="px-2 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-cyan-400 text-[10px] font-bold text-cyan-300">Turquesa + Fucsia</button>
                    <button type="button" onclick="applyPlaqueDualPreset('#F5A623', '#EF4444', 'Oro &amp; Carmesí')" class="px-2 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-amberBright">Oro + Rojo</button>
                    <button type="button" onclick="applyPlaqueDualPreset('#38BDF8', '#A855F7', 'Cian &amp; Violeta')" class="px-2 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-sky-400 text-[10px] font-bold text-sky-300">Cian + Violeta</button>
                    <button type="button" onclick="applyPlaqueDualPreset('#10B981', '#06B6D4', 'Esmeralda &amp; Cian')" class="px-2 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-emerald-400 text-[10px] font-bold text-emerald-300">Verde + Cian</button>
                </div>
                <div id="admin-plaque-detected-colors" class="flex flex-wrap gap-1.5"></div>
                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder cursor-pointer text-[10px] text-zinc-200">
                        <input type="color" id="admin-plaque-color-input" value="#00F0D4" oninput="applyPlaqueCustomColor(this.value, 'Principal')" class="w-4 h-4 bg-transparent border-0 cursor-pointer p-0">
                        <span>Haz Izq / CTA</span>
                    </label>
                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder cursor-pointer text-[10px] text-zinc-200">
                        <input type="color" id="admin-plaque-secondary-input" value="#FF2E8B" oninput="applyPlaqueSecondaryColor(this.value)" class="w-4 h-4 bg-transparent border-0 cursor-pointer p-0">
                        <span>Haz Der</span>
                    </label>
                    <button type="button" onclick="togglePlaquePixelPicker()" class="px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-200">🖌️ Picar foto</button>
                    <button type="button" id="admin-plaque-eyedropper-btn" onclick="pickPlaqueColorScreen()" class="hidden px-2.5 py-1 rounded-lg bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-200">💉 Cuentagotas</button>
                </div>
                <div id="admin-plaque-picker-wrap" class="hidden pt-1 space-y-1">
                    <p class="text-[10px] text-zinc-400">Hacé clic sobre el color del producto en la foto para teñir la placa:</p>
                    <canvas id="admin-plaque-eyedropper-canvas" width="260" height="145" class="w-full max-w-[280px] rounded-xl border border-pantherBorder cursor-crosshair bg-pureBlack"></canvas>
                </div>
            </div>
        </div>

        <!-- Estudio de Imagen: Limpieza de Fondo, Rotación & Posición -->
        <div class="p-3.5 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-amberGold">✨ Fondo &amp; Recorte de Imagen</span>
                <div class="flex flex-wrap gap-1 bg-pantherCard p-1 rounded-xl border border-pantherBorder">
                    <button type="button" data-bgmode="auto" onclick="setAdminBgMode('auto')" class="bgmode-btn px-2 py-1 rounded-lg text-[10px] font-bold">Auto</button>
                    <button type="button" data-bgmode="cutout" onclick="setAdminBgMode('cutout')" class="bgmode-btn px-2 py-1 rounded-lg text-[10px] font-bold">✂️ Sin fondo</button>
                    <button type="button" data-bgmode="vignette" onclick="setAdminBgMode('vignette')" class="bgmode-btn px-2 py-1 rounded-lg text-[10px] font-bold">Viñeta</button>
                    <button type="button" data-bgmode="none" onclick="setAdminBgMode('none')" class="bgmode-btn px-2 py-1 rounded-lg text-[10px] font-bold">Original</button>
                </div>
            </div>

            <div class="flex items-center justify-between gap-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Encaje de foto</span>
                <div class="flex gap-1 bg-pantherCard p-1 rounded-xl border border-pantherBorder">
                    <button type="button" id="fit-contain-btn" onclick="setAdminFitMode('contain')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold">Flotante completo</button>
                    <button type="button" id="fit-cover-btn" onclick="setAdminFitMode('cover')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold">Cubrir marco</button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <div class="flex justify-between text-[10px] text-zinc-400 mb-1">
                        <span>Escala / Zoom</span>
                        <span id="admin-zoom-val" class="text-amberBright font-bold">100%</span>
                    </div>
                    <input type="range" id="admin-plaque-zoom" min="65" max="165" value="100" oninput="renderAdminPlaque()" class="w-full accent-[#F5A623]">
                </div>
                <div>
                    <div class="flex justify-between text-[10px] text-zinc-400 mb-1">
                        <span>Inclinación</span>
                        <span id="admin-rot-val" class="text-amberBright font-bold">-7°</span>
                    </div>
                    <input type="range" id="admin-plaque-rot" min="-22" max="22" value="-7" oninput="renderAdminPlaque()" class="w-full accent-[#F5A623]">
                </div>
                <div>
                    <div class="flex justify-between text-[10px] text-zinc-400 mb-1">
                        <span>Posición X</span>
                        <span id="admin-posx-val" class="text-amberBright font-bold">0%</span>
                    </div>
                    <input type="range" id="admin-plaque-posx" min="-35" max="35" value="0" oninput="renderAdminPlaque()" class="w-full accent-[#F5A623]">
                </div>
                <div>
                    <div class="flex justify-between text-[10px] text-zinc-400 mb-1">
                        <span>Posición Y</span>
                        <span id="admin-posy-val" class="text-amberBright font-bold">0%</span>
                    </div>
                    <input type="range" id="admin-plaque-posy" min="-35" max="35" value="0" oninput="renderAdminPlaque()" class="w-full accent-[#F5A623]">
                </div>
            </div>
            <div class="flex flex-wrap gap-1.5 justify-between items-center pt-0.5">
                <div class="flex gap-1.5">
                    <button type="button" onclick="setAdminRotation(-8)" class="px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] text-amberGold font-semibold">-8° Dinámico</button>
                    <button type="button" onclick="setAdminRotation(0)" class="px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] text-zinc-300">0° Recto</button>
                </div>
                <button type="button" onclick="resetAdminImageTransform()" class="text-[10px] font-bold text-zinc-400 hover:text-amberBright">↺ Restablecer encuadre</button>
            </div>

            <!-- Precio y Promo en Tiempo Real -->
            <div class="border-t border-pantherBorder pt-3 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emeraldDeal">💰 Precio, Descuento &amp; Cuotas en Vivo</span>
                    <span id="admin-live-calc-readout" class="text-[10px] font-mono text-zinc-300"></span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">Lista ($)</label>
                        <input type="number" id="admin-override-price" min="0" step="100" oninput="onAdminPricingInput()" class="w-full bg-pantherCard border border-pantherBorder rounded-lg px-2 py-1.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">% Off Transf.</label>
                        <input type="number" id="admin-override-pct" min="0" max="90" step="1" oninput="onAdminPricingInput()" class="w-full bg-pantherCard border border-pantherBorder rounded-lg px-2 py-1.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div>
                        <label class="block text-[10px] text-zinc-400 mb-0.5">Cuotas s/i</label>
                        <input type="number" id="admin-override-cuotas" min="1" max="24" step="1" oninput="onAdminPricingInput()" class="w-full bg-pantherCard border border-pantherBorder rounded-lg px-2 py-1.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-0.5">
                        <label class="text-[10px] text-zinc-400">Etiqueta superior de promo (opcional)</label>
                        <button type="button" onclick="setQuickPromo('⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES')" class="text-[10px] text-amberGold hover:underline">Oferta</button>
                    </div>
                    <input type="text" id="admin-plaque-promo" placeholder="Ej: ⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES" oninput="renderAdminPlaque()" class="w-full bg-pantherCard border border-pantherBorder rounded-lg px-2.5 py-1.5 text-xs text-white focus:outline-none focus:border-amberGold">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-1 text-xs border-t border-pantherBorder">
                <label class="flex items-center gap-2 text-zinc-300 cursor-pointer pt-1">
                    <input type="checkbox" id="admin-opt-logo" checked onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                    <span>Logo &amp; @usuario</span>
                </label>
                <label class="flex items-center gap-2 text-zinc-300 cursor-pointer pt-1">
                    <input type="checkbox" id="admin-opt-price" checked onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                    <span>Tarjeta Precio + Cuotas</span>
                </label>
                <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
                    <input type="checkbox" id="admin-opt-specs" onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                    <span>Colores, talles y specs</span>
                </label>
                <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
                    <input type="checkbox" id="admin-opt-location" checked onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                    <span>Bahía Blanca en pie</span>
                </label>
                <label class="col-span-2 flex items-center gap-2 text-zinc-400 cursor-pointer text-[11px]">
                    <input type="checkbox" id="admin-opt-watermark" onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                    <span>Logo extra sobre esquina del calzado (no recomendado)</span>
                </label>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="text-[10px] font-bold uppercase text-zinc-400">Texto botón CTA</label>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" onclick="setQuickCta('PEDÍ EL TUYO AHORA')" class="px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] text-amberGold">Estándar</button>
                        <button type="button" onclick="setQuickCta('ENVÍOS HOY EN BAHÍA BLANCA')" class="px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] text-amberGold">Bahía Blanca</button>
                        <button type="button" onclick="setQuickCta('ÚLTIMOS TALLES · CONSULTÁ')" class="px-2 py-0.5 rounded bg-pantherCard border border-pantherBorder hover:border-amberGold text-[10px] text-amberGold">Urgencia</button>
                    </div>
                </div>
                <input type="text" id="admin-plaque-cta" value="PEDÍ EL TUYO AHORA" oninput="renderAdminPlaque()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
            </div>
        </div>

        <!-- Copy por Red Social & Compartir Directo -->
        <div class="space-y-2.5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <label class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">3. Copy Recomendado & Compartir</label>
                <div class="flex gap-1 flex-wrap">
                    <button type="button" onclick="applyPlatformCaption('instagram')" class="px-2 py-0.5 rounded bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] text-zinc-300">📸 IG</button>
                    <button type="button" onclick="applyPlatformCaption('whatsapp')" class="px-2 py-0.5 rounded bg-pureBlack border border-pantherBorder hover:border-waGreen text-[10px] text-waGreen">💬 WA</button>
                    <button type="button" onclick="applyPlatformCaption('facebook')" class="px-2 py-0.5 rounded bg-pureBlack border border-pantherBorder hover:border-mpBlue text-[10px] text-sky-300">📘 FB</button>
                    <button type="button" onclick="applyPlatformCaption('tiktok')" class="px-2 py-0.5 rounded bg-pureBlack border border-pantherBorder hover:border-white text-[10px] text-white">🎵 TikTok</button>
                </div>
            </div>
            <textarea id="admin-plaque-caption" rows="4" class="w-full bg-pureBlack border border-pantherBorder rounded-xl p-3 text-xs text-zinc-200 focus:outline-none focus:border-amberGold"></textarea>

            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="downloadAdminPlaque('image/png')" class="py-2.5 px-2 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-[11px] uppercase transition">⬇ PNG HD</button>
                <button type="button" onclick="downloadAdminPlaque('image/jpeg')" class="py-2.5 px-2 rounded-xl bg-emeraldDeal/20 border border-emeraldDeal/45 hover:bg-emeraldDeal hover:text-pureBlack text-emeraldDeal font-bold text-[11px] uppercase transition">⚡ JPG Liviano</button>
                <button type="button" onclick="copyAdminPlaque()" class="py-2.5 px-2 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-amberBright font-bold text-[11px] uppercase transition">📋 Copiar Img</button>
            </div>

            <button type="button" onclick="downloadAdminCampaignPack()" class="w-full py-2 px-3 rounded-xl bg-purple-500/15 border border-purple-500/40 hover:bg-purple-500 hover:text-white text-purple-200 font-bold text-[11px] uppercase tracking-wider transition">
                📦 Descargar Pack Campaña (9:16 + 4:5 + 1:1)
            </button>

            <button type="button" onclick="shareAdminNetwork('native')" class="w-full py-2.5 px-4 rounded-xl bg-pantherSurface hover:bg-zinc-700 text-white font-bold text-xs uppercase tracking-wider transition">📱 Compartir Directo desde Dispositivo (IG / WA / Apps)</button>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <button type="button" onclick="shareAdminNetwork('instagram')" class="py-2.5 px-2 rounded-xl bg-gradient-to-r from-[#833AB4]/30 via-[#FD1D1D]/25 to-[#F77737]/30 border border-pink-500/40 hover:border-pink-400 text-white text-[11px] font-bold">📸 Instagram</button>
                <button type="button" onclick="shareAdminNetwork('whatsapp')" class="py-2.5 px-2 rounded-xl bg-waGreen/20 border border-waGreen/50 hover:bg-waGreen hover:text-pureBlack text-waGreen text-[11px] font-bold transition">💬 WhatsApp</button>
                <button type="button" onclick="shareAdminNetwork('facebook')" class="py-2.5 px-2 rounded-xl bg-[#1877F2]/20 border border-[#1877F2]/40 hover:bg-[#1877F2] text-white text-[11px] font-bold transition">📘 Facebook</button>
                <button type="button" onclick="shareAdminNetwork('tiktok')" class="py-2.5 px-2 rounded-xl bg-white/10 border border-white/25 hover:bg-white hover:text-pureBlack text-white text-[11px] font-bold transition">🎵 TikTok</button>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="shareAdminNetwork('x')" class="py-2 rounded-xl bg-pureBlack border border-pantherBorder hover:border-white/40 text-zinc-200 text-[11px] font-semibold">𝕏 X (Twitter)</button>
                <button type="button" onclick="shareAdminNetwork('telegram')" class="py-2 rounded-xl bg-[#229ED9]/15 border border-[#229ED9]/40 hover:bg-[#229ED9] text-white text-[11px] font-semibold transition">✈️ Telegram</button>
            </div>

            <p id="admin-plaque-status" class="hidden text-[11px] text-emeraldDeal bg-emeraldDeal/10 border border-emeraldDeal/35 rounded-xl px-3 py-2"></p>
        </div>
    </div>

    <!-- Columna Derecha: Vista Previa Placa + Vista Previa Link Social (WhatsApp / Facebook OG) -->
    <div class="xl:col-span-7 space-y-5">
        <div class="bg-pantherCard border border-pantherBorder rounded-3xl p-5 flex flex-col items-center">
            <div class="w-full flex items-center justify-between border-b border-pantherBorder pb-3 mb-4">
                <div>
                    <span id="admin-preview-badge" class="px-2.5 py-1 rounded-full bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase">9:16 · 1080 × 1920</span>
                    <span id="admin-preview-hint" class="text-[11px] text-zinc-400 ml-2"></span>
                </div>
                <span id="admin-rendering-ind" class="hidden text-[11px] text-amberGold font-semibold">Renderizando...</span>
            </div>

            <div class="w-full flex items-center justify-center bg-pureBlack border border-pantherBorder rounded-2xl p-4 min-h-[420px]">
                <canvas id="admin-plaque-canvas" style="aspect-ratio: 9 / 16;" class="max-w-full max-h-[76vh] w-auto h-auto rounded-xl shadow-2xl border border-white/10 object-contain"></canvas>
            </div>
        </div>

        <!-- Previsualización real de URL compartida (Open Graph) -->
        <div class="bg-pantherCard border border-pantherBorder rounded-3xl p-5 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">Previsualización de URL Compartida</p>
                    <h3 class="font-brand font-bold italic text-base text-white uppercase">Cómo se ve tu enlace en WhatsApp, Facebook & X</h3>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="copyAdminProductUrl()" class="px-3 py-1.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-[11px] uppercase transition">🔗 Copiar URL</button>
                    <a id="og-preview-open-link" href="#" target="_blank" class="px-3 py-1.5 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-zinc-200 text-[11px] font-semibold transition">Probar Link ↗</a>
                </div>
            </div>

            <div class="bg-[#0B141A] border border-white/10 rounded-2xl overflow-hidden flex flex-col sm:flex-row">
                <div class="sm:w-44 aspect-video sm:aspect-square bg-pureBlack shrink-0 flex items-center justify-center overflow-hidden">
                    <img id="og-preview-img" src="" alt="" class="w-full h-full object-contain">
                </div>
                <div class="p-3.5 space-y-1 min-w-0 flex-1 flex flex-col justify-center">
                    <p id="og-preview-domain" class="text-[10px] uppercase tracking-wider text-emeraldDeal font-bold"></p>
                    <p id="og-preview-title" class="font-bold text-sm text-white truncate"></p>
                    <p id="og-preview-desc" class="text-xs text-zinc-300 line-clamp-2"></p>
                    <p id="og-preview-url" class="text-[11px] font-mono text-zinc-400 truncate pt-1"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="public/assets/js/social-plaque.js?v=11"></script>
<script>
    const STUDIO = <?= json_encode($studioBoot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const plaqueState = {
        formatKey: 'story',
        themeKey: 'neon',
        fitMode: 'contain',
        bgMode: 'auto',
        customAccentHex: '',
        customSecondaryHex: '',
        customAccentName: '',
        selectedColor: '',
        imageUrl: '',
        customPhotoUrl: '',
        captionPlatform: 'instagram',
        captionDirty: false,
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
            promoEl.value = p && p.isOffer ? '⚡ OFERTA ESPECIAL · ÚLTIMOS PARES DISPONIBLES' : '';
        }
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

        document.getElementById('og-preview-img').src = plaqueState.imageUrl || STUDIO.fallbackLogoUrl;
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
        const cImg = (p && p.colorImages && p.colorImages[cName]) ? p.colorImages[cName] : '';
        if (cImg) {
            plaqueState.imageUrl = cImg;
        }
        renderAdminProductColors();
        renderAdminGallery();
        detectPlaqueImageColors();
        updateOgPreviewCard();
        const syncEl = document.getElementById('admin-sync-model-color');
        if (syncEl && syncEl.checked) {
            applyPlaqueCustomColor(getProductColorHexAdmin(p, cName), cName);
            return;
        }
        renderAdminPlaque();
    }

    function onSyncModelColorToggle(cb) {
        if (cb && cb.checked && plaqueState.selectedColor) {
            const p = getActiveAdminProduct();
            applyPlaqueCustomColor(getProductColorHexAdmin(p, plaqueState.selectedColor), plaqueState.selectedColor);
        } else if (cb && !cb.checked) {
            resetAdminCustomColor();
        }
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
        const syncEl = document.getElementById('admin-sync-model-color');
        if (syncEl && syncEl.checked && plaqueState.selectedColor) {
            applyPlaqueCustomColor(getProductColorHexAdmin(p, plaqueState.selectedColor), plaqueState.selectedColor);
            return;
        }
        renderAdminPlaque();
    }

    function selectAdminFormat(fmt) {
        plaqueState.formatKey = fmt;
        document.querySelectorAll('#admin-plaque-formats .fmt-btn').forEach((btn) => {
            const active = btn.dataset.format === fmt;
            btn.className = `fmt-btn p-2.5 rounded-xl border text-left ${active
                ? 'bg-amberGold text-pureBlack border-amberBright shadow-[0_0_20px_rgba(245,166,35,0.25)]'
                : 'bg-pureBlack text-zinc-200 border-pantherBorder hover:border-amberGold'}`;
        });
        const preset = PantherPlaqueEngine.PRESETS[fmt] || PantherPlaqueEngine.PRESETS.story;
        const canvas = document.getElementById('admin-plaque-canvas');
        if (canvas) {
            canvas.style.aspectRatio = `${preset.width} / ${preset.height}`;
        }
        document.getElementById('admin-preview-badge').textContent = `${preset.ratio} · ${preset.width} × ${preset.height}`;
        document.getElementById('admin-preview-hint').textContent = preset.hint;
        renderAdminPlaque();
    }

    function selectAdminTheme(themeKey) {
        plaqueState.themeKey = themeKey;
        document.querySelectorAll('#admin-plaque-themes .theme-btn').forEach((btn) => {
            const active = btn.dataset.theme === themeKey;
            btn.className = `theme-btn px-2 py-2 rounded-xl border text-[11px] font-bold transition ${active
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
        plaqueState.fitMode = mode;
        const cBtn = document.getElementById('fit-contain-btn');
        const vBtn = document.getElementById('fit-cover-btn');
        cBtn.className = `px-2.5 py-1 rounded-lg text-[11px] font-bold ${mode === 'contain' ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
        vBtn.className = `px-2.5 py-1 rounded-lg text-[11px] font-bold ${mode === 'cover' ? 'bg-amberGold text-pureBlack' : 'text-zinc-400'}`;
        renderAdminPlaque();
    }

    function setAdminBgMode(mode) {
        plaqueState.bgMode = mode || 'auto';
        document.querySelectorAll('.bgmode-btn').forEach((btn) => {
            const active = btn.dataset.bgmode === plaqueState.bgMode;
            btn.className = `bgmode-btn px-2 py-1 rounded-lg text-[10px] font-bold transition ${active
                ? 'bg-amberGold text-pureBlack'
                : 'text-zinc-400 hover:text-white'}`;
        });
        renderAdminPlaque();
    }

    function setAdminRotation(deg) {
        const rotEl = document.getElementById('admin-plaque-rot');
        if (rotEl) rotEl.value = String(deg);
        renderAdminPlaque();
    }

    function resetAdminImageTransform() {
        const zoomEl = document.getElementById('admin-plaque-zoom');
        const rotEl = document.getElementById('admin-plaque-rot');
        const xEl = document.getElementById('admin-plaque-posx');
        const yEl = document.getElementById('admin-plaque-posy');
        const p = getActiveAdminProduct();
        if (zoomEl) zoomEl.value = '100';
        if (rotEl) rotEl.value = (p && p.type === 'ropa') ? '0' : '-7';
        if (xEl) xEl.value = '0';
        if (yEl) yEl.value = '0';
        renderAdminPlaque();
    }

    function setQuickPromo(text) {
        const el = document.getElementById('admin-plaque-promo');
        if (el) {
            el.value = text;
            el.dataset.userEdited = '1';
        }
        renderAdminPlaque();
    }

    function setQuickCta(text) {
        document.getElementById('admin-plaque-cta').value = text;
        renderAdminPlaque();
    }

    function syncAdminCaption(platform) {
        const p = getActiveAdminProduct();
        const plat = platform || plaqueState.captionPlatform || 'instagram';
        plaqueState.captionPlatform = plat;
        const capEl = document.getElementById('admin-plaque-caption');
        if (capEl) {
            capEl.value = PantherPlaqueEngine.buildPlatformCaption(plat, p, STUDIO.config, getProductShareUrl(p), getAdminPricingOverrides());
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

    function resetAdminCaption() {
        applyPlatformCaption('instagram');
    }

    function onAdminProductChange() {
        plaqueState.customPhotoUrl = '';
        plaqueState.imageUrl = '';
        plaqueState.captionDirty = false;
        const customInp = document.getElementById('admin-custom-photo');
        if (customInp) customInp.value = '';
        const promoEl = document.getElementById('admin-plaque-promo');
        if (promoEl) delete promoEl.dataset.userEdited;
        const pInit = getActiveAdminProduct();
        plaqueState.selectedColor = (pInit && pInit.colors && pInit.colors[0]) || '';
        if (pInit && plaqueState.selectedColor && pInit.colorImages && pInit.colorImages[plaqueState.selectedColor]) {
            plaqueState.imageUrl = pInit.colorImages[plaqueState.selectedColor];
        }
        syncAdminPricingInputsFromProduct(pInit);
        const rotEl = document.getElementById('admin-plaque-rot');
        if (rotEl) rotEl.value = (pInit && pInit.type === 'ropa') ? '0' : '-7';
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
        plaqueState.customAccentName = labelName || `${leftHex} + ${rightHex}`;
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
        const badge = document.getElementById('admin-plaque-color-badge');
        if (badge) {
            badge.textContent = `${plaqueState.customAccentName || 'Custom'} + ${plaqueState.customSecondaryHex}`;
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
        const inp = document.getElementById('admin-plaque-color-input');
        if (inp) inp.value = clean;
        const badge = document.getElementById('admin-plaque-color-badge');
        if (badge) {
            badge.textContent = `${plaqueState.customAccentName} · ${clean}`;
            badge.classList.remove('hidden');
        }
        document.getElementById('admin-plaque-color-reset')?.classList.remove('hidden');
        renderAdminPlaque();
    }

    function resetAdminCustomColor() {
        plaqueState.customAccentHex = '';
        plaqueState.customSecondaryHex = '';
        plaqueState.customAccentName = '';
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
            const wrap = document.getElementById('admin-plaque-picker-wrap');
            if (wrap && !wrap.classList.contains('hidden')) {
                await BagColorDetector.drawPickerCanvas(document.getElementById('admin-plaque-eyedropper-canvas'), plaqueState.imageUrl);
            }
        } catch (err) {
            box.innerHTML = '<span class="text-[10px] text-zinc-500">No se pudieron extraer tonos automáticos.</span>';
        }
    }

    async function togglePlaquePixelPicker() {
        const wrap = document.getElementById('admin-plaque-picker-wrap');
        const canvas = document.getElementById('admin-plaque-eyedropper-canvas');
        if (!wrap || !canvas || !window.BagColorDetector) return;
        wrap.classList.toggle('hidden');
        if (!wrap.classList.contains('hidden') && plaqueState.imageUrl) {
            await BagColorDetector.drawPickerCanvas(canvas, plaqueState.imageUrl);
        }
    }

    async function pickPlaqueColorScreen() {
        if (!window.BagColorDetector) return;
        try {
            const col = await BagColorDetector.pickWithEyeDropper();
            if (col) applyPlaqueCustomColor(col.hex, col.nameEs);
        } catch (e) {}
    }

    function getCurrentRenderOptions(formatOverride) {
        const zoomPct = Number(document.getElementById('admin-plaque-zoom').value || 100);
        const rotDeg = Number(document.getElementById('admin-plaque-rot')?.value ?? -7);
        const offsetX = Number(document.getElementById('admin-plaque-posx')?.value ?? 0);
        const offsetY = Number(document.getElementById('admin-plaque-posy')?.value ?? 0);
        const ov = getAdminPricingOverrides();
        return {
            product: getActiveAdminProduct() || {},
            cfg: STUDIO.config,
            colorsMap: STUDIO.colorsMap,
            formatKey: formatOverride || plaqueState.formatKey,
            themeKey: plaqueState.themeKey,
            customAccentHex: plaqueState.customAccentHex,
            customSecondaryHex: plaqueState.customSecondaryHex,
            selectedColor: plaqueState.selectedColor,
            imageUrl: plaqueState.imageUrl,
            fitMode: plaqueState.fitMode,
            bgMode: plaqueState.bgMode,
            zoom: zoomPct / 100,
            offsetX,
            offsetY,
            rotationDeg: rotDeg,
            promoText: document.getElementById('admin-plaque-promo')?.value || '',
            ctaText: document.getElementById('admin-plaque-cta').value,
            showLogo: document.getElementById('admin-opt-logo').checked,
            watermarkLogo: document.getElementById('admin-opt-watermark').checked,
            showPrice: document.getElementById('admin-opt-price').checked,
            showSpecs: document.getElementById('admin-opt-specs').checked,
            showLocationBadge: document.getElementById('admin-opt-location').checked,
            overrideListPrice: ov.overrideListPrice,
            overrideTransferPct: ov.overrideTransferPct,
            overrideCuotas: ov.overrideCuotas,
        };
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
        const zoomPct = Number(document.getElementById('admin-plaque-zoom').value || 100);
        const rotDeg = Number(document.getElementById('admin-plaque-rot')?.value ?? -7);
        const posX = Number(document.getElementById('admin-plaque-posx')?.value ?? 0);
        const posY = Number(document.getElementById('admin-plaque-posy')?.value ?? 0);
        document.getElementById('admin-zoom-val').textContent = `${zoomPct}%`;
        const rotLbl = document.getElementById('admin-rot-val');
        const xLbl = document.getElementById('admin-posx-val');
        const yLbl = document.getElementById('admin-posy-val');
        if (rotLbl) rotLbl.textContent = `${rotDeg}°`;
        if (xLbl) xLbl.textContent = `${posX}%`;
        if (yLbl) yLbl.textContent = `${posY}%`;

        ind.classList.remove('hidden');
        plaqueState.renderPromise = PantherPlaqueEngine.renderPlaque(document.getElementById('admin-plaque-canvas'), getCurrentRenderOptions())
            .catch((err) => {
                showAdminStatus('No se pudo renderizar la placa: ' + ((err && err.message) ? err.message : 'revisá la imagen del producto.'));
            }).finally(() => {
                ind.classList.add('hidden');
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
        try {
            await navigator.clipboard.writeText(url);
            showAdminStatus('Enlace con previsualización copiado: ' + url);
        } catch (e) {
            showAdminStatus('URL del producto: ' + url);
        }
    }

    async function shareAdminNetwork(net) {
        await plaqueState.renderPromise;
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

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.EyeDropper === 'function') {
            document.getElementById('admin-plaque-eyedropper-btn')?.classList.remove('hidden');
        }
        const capEl = document.getElementById('admin-plaque-caption');
        if (capEl) {
            capEl.addEventListener('input', () => { plaqueState.captionDirty = true; });
        }
        const edCanvas = document.getElementById('admin-plaque-eyedropper-canvas');
        if (edCanvas) {
            edCanvas.addEventListener('click', (evt) => {
                if (!window.BagColorDetector) return;
                const picked = BagColorDetector.sampleCanvasAtEvent(edCanvas, evt);
                if (picked) applyPlaqueCustomColor(picked.hex, picked.nameEs);
            });
        }
        const pInit = getActiveAdminProduct();
        plaqueState.selectedColor = (pInit && pInit.colors && pInit.colors[0]) || '';
        if (pInit && plaqueState.selectedColor && pInit.colorImages && pInit.colorImages[plaqueState.selectedColor]) {
            plaqueState.imageUrl = pInit.colorImages[plaqueState.selectedColor];
        }
        syncAdminPricingInputsFromProduct(pInit);
        const rotEl = document.getElementById('admin-plaque-rot');
        if (rotEl) rotEl.value = (pInit && pInit.type === 'ropa') ? '0' : '-7';
        renderAdminProductColors();
        renderAdminGallery();
        detectPlaqueImageColors();
        updateOgPreviewCard();
        syncAdminCaption('instagram');
        setAdminFitMode('contain');
        setAdminBgMode('auto');
        selectAdminTheme('neon');
        selectAdminFormat('story');
    });
</script>
