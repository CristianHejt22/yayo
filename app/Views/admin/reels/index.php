<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Grilla 9:16 de Reels -->
    <div class="lg:col-span-8 space-y-4">
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 flex items-center justify-between">
            <div>
                <h2 class="font-brand font-bold italic text-xl text-white uppercase">Reels en Acción 9:16 (<?= count($reels) ?>)</h2>
                <p class="text-xs text-zinc-400">Carrusel vertical interactivo en video o imagen conectado al catálogo y comentarios.</p>
            </div>
        </div>

        <?php if (!empty($reels)): ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <?php foreach ($reels as $r):
                    $img = resolveMediaUrl($r['imagen_portada']);
                    $vid = resolveMediaUrl($r['video_url'] ?? '');
                ?>
                    <div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden flex flex-col">
                        <div class="relative aspect-[9/16] bg-pureBlack">
                            <?php if ($img !== ''): ?>
                                <img src="<?= e($img) ?>" loading="lazy" decoding="async" class="w-full h-full object-cover">
                            <?php elseif ($vid !== ''): ?>
                                <video src="<?= e($vid) ?>#t=0.2" muted playsinline preload="metadata" class="w-full h-full object-cover"></video>
                            <?php endif; ?>
                            <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-transparent to-black/90 p-2.5 flex flex-col justify-between">
                                <div class="flex justify-between items-center gap-1">
                                    <span class="px-2 py-0.5 rounded bg-black/70 text-[9px] font-bold uppercase text-amberBright truncate"><?= e($r['categoria']) ?></span>
                                    <div class="flex items-center gap-1">
                                        <?php if ($vid !== ''): ?>
                                            <span class="px-1.5 py-0.5 rounded bg-emeraldDeal text-pureBlack text-[8px] font-extrabold uppercase">VIDEO</span>
                                        <?php endif; ?>
                                        <span class="px-1.5 py-0.5 rounded bg-black/70 text-[9px] text-white"><?= e($r['duracion']) ?></span>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-[10px] text-zinc-300">▶ <?= formatCompactViews($r['vistas']) ?> · ♥ <?= (int)$r['likes'] ?></p>
                                    <p class="font-brand font-bold italic text-xs text-white uppercase truncate"><?= e($r['producto_nombre']) ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="p-2.5 space-y-2 text-[11px]">
                            <div class="flex items-center justify-between">
                                <a href="?c=Admin&a=reel_comentarios&reel_id=<?= (int)$r['id'] ?>" class="text-amberBright hover:underline font-semibold">
                                    💬 <?= (int)$r['total_comentarios'] ?> comentarios
                                </a>
                                <span class="<?= !empty($r['activo']) ? 'text-emeraldDeal' : 'text-zinc-500' ?> font-bold">
                                    <?= !empty($r['activo']) ? 'Activo' : 'Oculto' ?>
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-1.5">
                                <button type="button" onclick='editReel(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="py-1.5 rounded-lg bg-amberGold/15 text-amberBright font-bold">Editar</button>
                                <a href="?c=Admin&a=reel_delete&id=<?= (int)$r['id'] ?>" onclick="return confirm('¿Eliminar Reel?');" class="py-1.5 rounded-lg bg-red-500/15 text-red-400 font-bold text-center">Eliminar</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-12 text-center text-xs text-zinc-400">
                No hay Reels cargados aún. Creá productos primero y luego subí tus Reels 9:16 (video MP4/WebM o portada) desde el formulario.
            </div>
        <?php endif; ?>
    </div>

    <!-- Formulario Reel -->
    <div class="lg:col-span-4">
        <form action="?c=Admin&a=reel_save" method="POST" enctype="multipart/form-data" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5 lg:sticky lg:top-24">
            <input type="hidden" name="id" id="rl-id" value="0">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
                <h3 id="rl-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Nuevo Reel 9:16</h3>
                <button type="button" onclick="resetReelForm()" class="text-xs text-zinc-400 hover:text-white">Limpiar</button>
            </div>
            <?php if (isServerless()): ?>
                <div class="p-2.5 rounded-xl bg-amberGold/10 border border-amberGold/40 text-[11px] text-amberBright">
                    En Vercel podés subir videos/portadas optimizados hasta 3.8 MB directo a BD Cloud (con streaming rápido Byte-Range) o pegar URL MP4 externa.
                </div>
            <?php endif; ?>

            <?php if (empty($productos)): ?>
                <div class="p-3 rounded-xl bg-amberGold/10 border border-amberGold/40 text-xs text-amberBright">
                    Necesitás al menos un producto etiquetado para publicar un Reel. <a href="?c=Admin&a=producto_create" class="underline font-bold">Crear producto →</a>
                </div>
            <?php else: ?>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Producto Etiquetado *</label>
                    <select name="producto_id" id="rl-prod" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <?php foreach ($productos as $p): ?>
                            <option value="<?= (int)$p['id'] ?>"><?= e($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Categoría Reel *</label>
                        <input type="text" name="categoria" id="rl-cat" list="reel-cat-list" value="Pruebas en Cancha" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <datalist id="reel-cat-list">
                            <option value="Pruebas en Cancha">
                            <option value="Ropa Deportiva">
                            <option value="Unboxing">
                            <option value="Detalles Pro">
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Duración</label>
                        <input type="text" name="duracion" id="rl-dur" value="0:18" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-pureBlack border border-pantherBorder space-y-2.5">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-emeraldDeal mb-1">🎬 Video MP4 / WebM 9:16</label>
                        <input type="file" name="video_file" id="rl-video-file" accept="video/mp4,video/webm,video/quicktime" onchange="onReelVideoSelected(this)" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-zinc-300">
                        <div id="rl-video-meta" class="hidden mt-2 space-y-1.5">
                            <p id="rl-video-status" class="text-[11px] font-semibold text-zinc-300"></p>
                            <button type="button" id="rl-compress-btn" onclick="compressSelectedReelVideo()" class="w-full py-1.5 px-3 rounded-lg bg-emeraldDeal/15 border border-emeraldDeal/40 hover:bg-emeraldDeal hover:text-pureBlack text-emeraldDeal text-[11px] font-bold transition">
                                🗜️ Comprimir Video para Reel Web (Liviano)
                            </button>
                            <div id="rl-compress-bar-wrap" class="hidden w-full h-1.5 rounded-full bg-pantherCard overflow-hidden">
                                <div id="rl-compress-bar" class="h-full bg-emeraldDeal transition-all duration-150" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    <input type="text" name="video_url" id="rl-vidurl" placeholder="URL directa MP4/WebM (opcional)" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Portada 9:16 (Auto desde video o Subir Imagen)</label>
                    <input type="file" name="imagen_file" id="rl-img-file" accept="image/*" data-max-dim="1080" data-max-kb="280" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-zinc-300 mb-1.5">
                    <input type="text" name="imagen_url" id="rl-imgurl" placeholder="O URL de portada 9:16" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Vistas</label>
                        <input type="number" name="vistas" id="rl-vistas" value="0" min="0" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Likes</label>
                        <input type="number" name="likes" id="rl-likes" value="0" min="0" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Orden</label>
                        <input type="number" name="orden" id="rl-orden" value="0" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs text-zinc-200 cursor-pointer">
                    <input type="checkbox" name="activo" id="rl-activo" value="1" checked class="accent-[#F5A623]"> Reel Activo
                </label>

                <button type="submit" id="rl-submit-btn" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-wider">Guardar Reel</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<script>
    async function onReelVideoSelected(input) {
        const file = input.files && input.files[0];
        const metaWrap = document.getElementById('rl-video-meta');
        const statusEl = document.getElementById('rl-video-status');
        if (!file || !window.BagMediaOptimizer) {
            if (metaWrap) metaWrap.classList.add('hidden');
            return;
        }
        metaWrap.classList.remove('hidden');
        const sizeTxt = BagMediaOptimizer.formatBytes(file.size);
        const isHeavy = file.size > 3.5 * 1024 * 1024;
        statusEl.textContent = isHeavy
            ? `⚠️ Pesa ${sizeTxt} (ideal < 3.5 MB en Vercel). Usá "Comprimir Video" abajo.`
            : `🎬 Video listo: ${sizeTxt}`;
        statusEl.className = 'text-[11px] font-semibold ' + (isHeavy ? 'text-amberBright' : 'text-emeraldDeal');

        try {
            const info = await BagMediaOptimizer.extractVideoMetadataAndPoster(file);
            if (info && info.durationText) {
                document.getElementById('rl-dur').value = info.durationText;
            }
            const imgInp = document.getElementById('rl-img-file');
            const imgUrlInp = document.getElementById('rl-imgurl');
            if (info && info.posterFile && imgInp && (!imgInp.files || !imgInp.files.length) && !imgUrlInp.value.trim() && typeof DataTransfer !== 'undefined') {
                const dt = new DataTransfer();
                dt.items.add(info.posterFile);
                imgInp.files = dt.files;
                await BagMediaOptimizer.optimizeInput(imgInp);
            }
        } catch (err) {}
    }

    async function compressSelectedReelVideo() {
        const input = document.getElementById('rl-video-file');
        const file = input && input.files && input.files[0];
        if (!file || !window.BagMediaOptimizer || typeof DataTransfer === 'undefined') return;

        const btn = document.getElementById('rl-compress-btn');
        const barWrap = document.getElementById('rl-compress-bar-wrap');
        const bar = document.getElementById('rl-compress-bar');
        const statusEl = document.getElementById('rl-video-status');
        const origSize = file.size;

        btn.disabled = true;
        btn.textContent = 'Comprimiendo video... 0%';
        barWrap.classList.remove('hidden');
        bar.style.width = '5%';

        try {
            const optFile = await BagMediaOptimizer.compressVideoFile(file, {
                maxWidth: 720,
                maxHeight: 1080,
                videoBitsPerSecond: 900000,
                onProgress: (pct) => {
                    bar.style.width = pct + '%';
                    btn.textContent = `Comprimiendo video... ${pct}%`;
                },
            });

            if (optFile.size < origSize) {
                const dt = new DataTransfer();
                dt.items.add(optFile);
                input.files = dt.files;
                statusEl.textContent = `⚡ Video optimizado: ${BagMediaOptimizer.formatBytes(origSize)} → ${BagMediaOptimizer.formatBytes(optFile.size)}`;
                statusEl.className = 'text-[11px] font-semibold text-emeraldDeal';
            } else {
                statusEl.textContent = `Video mantenido (${BagMediaOptimizer.formatBytes(origSize)}, ya está optimizado).`;
                statusEl.className = 'text-[11px] font-semibold text-zinc-300';
            }
        } catch (err) {
            statusEl.textContent = (err && err.message) ? err.message : 'No se pudo comprimir este video en el navegador.';
            statusEl.className = 'text-[11px] font-semibold text-red-400';
        } finally {
            btn.disabled = false;
            btn.textContent = '🗜️ Comprimir Video para Reel Web (Liviano)';
        }
    }

    function editReel(r) {
        document.getElementById('rl-title').textContent = 'Editar Reel #' + r.id;
        document.getElementById('rl-id').value = r.id;
        document.getElementById('rl-prod').value = r.producto_id;
        document.getElementById('rl-cat').value = r.categoria;
        document.getElementById('rl-dur').value = r.duracion;
        document.getElementById('rl-imgurl').value = r.imagen_portada;
        document.getElementById('rl-vidurl').value = r.video_url || '';
        document.getElementById('rl-vistas').value = r.vistas;
        document.getElementById('rl-likes').value = r.likes;
        document.getElementById('rl-orden').value = r.orden;
        document.getElementById('rl-activo').checked = Number(r.activo) === 1;
    }

    function resetReelForm() {
        document.getElementById('rl-title').textContent = 'Nuevo Reel 9:16';
        document.getElementById('rl-id').value = 0;
        document.getElementById('rl-imgurl').value = '';
        document.getElementById('rl-vidurl').value = '';
        document.getElementById('rl-vistas').value = 0;
        document.getElementById('rl-likes').value = 0;
        const meta = document.getElementById('rl-video-meta');
        if (meta) meta.classList.add('hidden');
    }
</script>
