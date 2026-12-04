<?php
$isDemoMode = empty($products);
$studioProducts = $isDemoMode ? [[
    'id'         => 'demo-1',
    'dbId'       => 0,
    'codigo'     => 'DEMO-PRO',
    'type'       => 'botines',
    'name'       => 'Botines Vapor Pro Pantera FG',
    'marca'      => 'Alta Gama',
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
        'usuarioSocial' => $config['usuario_social'] ?? 'botines.altagama',
        'waPhone'       => $config['whatsapp_numero'] ?? '5491155443322',
        'transferPct'   => (float)($config['descuento_transferencia_pct'] ?? 15),
        'cuotas'        => max(1, (int)($config['cuotas_sin_interes'] ?? 6)),
    ],
    'products'   => $studioProducts,
    'colorsMap'  => array_merge(['Obsidian' => '#111115', 'Ámbar' => '#F5A623'], $colorsMap ?? []),
    'selectedId' => $isDemoMode ? 'demo-1' : ($selectedId ?? ''),
    'storefrontBaseUrl' => baseUrl('?c=Home&a=index'),
];
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Marketing & Social Studio</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Placas para Redes Sociales & Historias/Reels</h2>
        <p class="text-xs text-zinc-400 mt-0.5">Generá placas iguales a tus tarjetas de producto en todos los tamaños con logo y foto perfectamente encajados.</p>
    </div>
    <div class="flex gap-2">
        <a href="?c=Admin&a=productos" class="px-4 py-2 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-xs font-semibold text-zinc-200 transition">← Catálogo</a>
    </div>
</div>

<?php if ($isDemoMode): ?>
    <div class="bg-amberGold/10 border border-amberGold/40 rounded-2xl p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-zinc-200">
            <strong class="text-amberBright uppercase">Vista previa de muestra:</strong> todavía no hay productos reales en la base de datos. Ya podés probar los formatos y descargar placas de ejemplo.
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

            <!-- Fotos de galería del producto + carga rápida de foto local -->
            <div class="space-y-2">
                <div id="admin-plaque-gallery-wrap">
                    <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-2">Foto del producto</label>
                    <div id="admin-plaque-gallery" class="flex gap-2 overflow-x-auto pb-1"></div>
                </div>
                <label class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-pureBlack border border-dashed border-pantherBorder hover:border-amberGold cursor-pointer text-[11px] text-zinc-300">
                    <span>📷 Usar foto propia desde tu dispositivo</span>
                    <span class="px-2 py-0.5 rounded bg-pantherCard text-amberBright font-bold text-[10px]">Elegir archivo</span>
                    <input type="file" id="admin-custom-photo" accept="image/*" onchange="uploadTempPlaquePhoto(this)" class="hidden">
                </label>
            </div>

            <!-- Formatos -->
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold mb-2">2. Tamaño / Formato Social</label>
                <div class="grid grid-cols-2 gap-2" id="admin-plaque-formats">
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
            </div>

            <!-- Encaje de imagen y opciones visuales -->
            <div class="p-3.5 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Encaje de foto</span>
                    <div class="flex gap-1 bg-pantherCard p-1 rounded-xl border border-pantherBorder">
                        <button type="button" id="fit-contain-btn" onclick="setAdminFitMode('contain')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold">Encajar completa</button>
                        <button type="button" id="fit-cover-btn" onclick="setAdminFitMode('cover')" class="px-2.5 py-1 rounded-lg text-[11px] font-bold">Cubrir marco</button>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-[11px] text-zinc-400 mb-1">
                        <span>Zoom imagen</span>
                        <span id="admin-zoom-val" class="text-amberBright font-bold">100%</span>
                    </div>
                    <input type="range" id="admin-plaque-zoom" min="75" max="150" value="100" oninput="renderAdminPlaque()" class="w-full accent-[#F5A623]">
                </div>

                <div class="grid grid-cols-2 gap-2 pt-1 text-xs">
                    <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
                        <input type="checkbox" id="admin-opt-logo" checked onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                        <span>Logo de página</span>
                    </label>
                    <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
                        <input type="checkbox" id="admin-opt-watermark" checked onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                        <span>Sello pantera en foto</span>
                    </label>
                    <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
                        <input type="checkbox" id="admin-opt-price" checked onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                        <span>Precio + cuotas</span>
                    </label>
                    <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
                        <input type="checkbox" id="admin-opt-specs" checked onchange="renderAdminPlaque()" class="accent-[#F5A623]">
                        <span>Especificaciones</span>
                    </label>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Texto del botón CTA en placa</label>
                    <input type="text" id="admin-plaque-cta" value="PEDÍ EL TUYO AHORA" oninput="renderAdminPlaque()" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                </div>
            </div>

            <!-- Copy / Caption y Botones de Descarga & Compartir -->
            <div class="space-y-2.5">
                <div class="flex items-center justify-between">
                    <label class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">3. Texto y Compartir Directo</label>
                    <button type="button" onclick="resetAdminCaption()" class="text-[11px] text-amberBright hover:underline">Regenerar texto</button>
                </div>
                <textarea id="admin-plaque-caption" rows="4" class="w-full bg-pureBlack border border-pantherBorder rounded-xl p-3 text-xs text-zinc-200 focus:outline-none focus:border-amberGold"></textarea>

                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="downloadAdminPlaque()" class="py-2.5 px-3 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase transition">⬇ Descargar PNG HD</button>
                    <button type="button" onclick="copyAdminPlaque()" class="py-2.5 px-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold text-amberBright font-bold text-xs uppercase transition">📋 Copiar Imagen</button>
                </div>

                <button type="button" onclick="shareAdminNetwork('native')" class="w-full py-2.5 px-4 rounded-xl bg-pantherSurface hover:bg-zinc-700 text-white font-bold text-xs uppercase tracking-wider transition">📱 Compartir Directo desde el Dispositivo (IG / WA / Apps)</button>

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

        <!-- Vista Previa en Vivo -->
        <div class="xl:col-span-7 bg-pantherCard border border-pantherBorder rounded-3xl p-5 flex flex-col items-center">
            <div class="w-full flex items-center justify-between border-b border-pantherBorder pb-3 mb-4">
                <div>
                    <span id="admin-preview-badge" class="px-2.5 py-1 rounded-full bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase">9:16 · 1080 × 1920</span>
                    <span id="admin-preview-hint" class="text-[11px] text-zinc-400 ml-2"></span>
                </div>
                <span id="admin-rendering-ind" class="hidden text-[11px] text-amberGold font-semibold">Renderizando...</span>
            </div>

            <div class="w-full flex items-center justify-center bg-pureBlack border border-pantherBorder rounded-2xl p-4 min-h-[380px]">
                <canvas id="admin-plaque-canvas" class="max-w-full max-h-[64vh] w-auto h-auto rounded-xl shadow-2xl border border-white/10"></canvas>
            </div>
        </div>
    </div>

    <script src="public/assets/js/social-plaque.js?v=3"></script>
    <script>
        const STUDIO = <?= json_encode($studioBoot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        const plaqueState = {
            formatKey: 'story',
            fitMode: 'contain',
            imageUrl: '',
            customPhotoUrl: '',
            renderPromise: Promise.resolve(),
        };

        function getActiveAdminProduct() {
            const sel = document.getElementById('admin-plaque-product');
            const pid = sel ? sel.value : '';
            return (STUDIO.products || []).find(p => String(p.id) === String(pid)) || (STUDIO.products || [])[0] || null;
        }

        function getProductShareUrl(p) {
            return p ? `${STUDIO.storefrontBaseUrl}#producto-${p.id}` : STUDIO.storefrontBaseUrl;
        }

        function showAdminStatus(msg) {
            const el = document.getElementById('admin-plaque-status');
            el.textContent = msg;
            el.classList.remove('hidden');
        }

        function uploadTempPlaquePhoto(input) {
            const file = input.files && input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                plaqueState.customPhotoUrl = e.target.result;
                plaqueState.imageUrl = plaqueState.customPhotoUrl;
                renderAdminGallery();
                renderAdminPlaque();
                showAdminStatus('Foto local cargada en la vista previa de placa.');
            };
            reader.readAsDataURL(file);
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
            box.innerHTML = imgs.map((src) => `
                <button type="button" onclick="selectAdminImage('${src.replace(/'/g, "\\'")}')"
                    class="w-14 h-14 rounded-xl overflow-hidden border-2 shrink-0 bg-pureBlack ${plaqueState.imageUrl === src ? 'border-amberGold' : 'border-pantherBorder opacity-65 hover:opacity-100'}">
                    <img src="${src}" class="w-full h-full object-contain">
                </button>`).join('');
        }

        function selectAdminImage(url) {
            plaqueState.imageUrl = url;
            renderAdminGallery();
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
            document.getElementById('admin-preview-badge').textContent = `${preset.ratio} · ${preset.width} × ${preset.height}`;
            document.getElementById('admin-preview-hint').textContent = preset.hint;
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

        function resetAdminCaption() {
            const p = getActiveAdminProduct();
            document.getElementById('admin-plaque-caption').value = PantherPlaqueEngine.buildDefaultCaption(p, STUDIO.config, getProductShareUrl(p));
        }

        function onAdminProductChange() {
            plaqueState.customPhotoUrl = '';
            plaqueState.imageUrl = '';
            const customInp = document.getElementById('admin-custom-photo');
            if (customInp) customInp.value = '';
            renderAdminGallery();
            resetAdminCaption();
            renderAdminPlaque();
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
            document.getElementById('admin-zoom-val').textContent = `${zoomPct}%`;
            ind.classList.remove('hidden');
            plaqueState.renderPromise = PantherPlaqueEngine.renderPlaque(document.getElementById('admin-plaque-canvas'), {
                product: p,
                cfg: STUDIO.config,
                colorsMap: STUDIO.colorsMap,
                formatKey: plaqueState.formatKey,
                imageUrl: plaqueState.imageUrl,
                fitMode: plaqueState.fitMode,
                zoom: zoomPct / 100,
                ctaText: document.getElementById('admin-plaque-cta').value,
                showLogo: document.getElementById('admin-opt-logo').checked,
                watermarkLogo: document.getElementById('admin-opt-watermark').checked,
                showPrice: document.getElementById('admin-opt-price').checked,
                showSpecs: document.getElementById('admin-opt-specs').checked,
            }).catch((err) => {
                showAdminStatus('No se pudo renderizar la placa: ' + ((err && err.message) ? err.message : 'revisá la imagen del producto.'));
            }).finally(() => {
                ind.classList.add('hidden');
            });
            return plaqueState.renderPromise;
        }

        async function downloadAdminPlaque() {
            await plaqueState.renderPromise;
            const p = getActiveAdminProduct();
            await PantherPlaqueEngine.downloadPlaque(document.getElementById('admin-plaque-canvas'), p, plaqueState.formatKey);
            showAdminStatus('Placa HD descargada lista para publicar.');
        }

        async function copyAdminPlaque() {
            await plaqueState.renderPromise;
            const ok = await PantherPlaqueEngine.copyPlaqueImage(document.getElementById('admin-plaque-canvas'));
            showAdminStatus(ok ? 'Imagen copiada al portapapeles.' : 'Tu navegador no permite copiar imágenes directas; usá Descargar PNG HD.');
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
            renderAdminGallery();
            resetAdminCaption();
            setAdminFitMode('contain');
            selectAdminFormat('story');
        });
    </script>
