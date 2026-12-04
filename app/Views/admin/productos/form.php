<?php
$isEdit = !empty($producto);
$actionUrl = $isEdit ? '?c=Admin&a=producto_edit&id=' . (int)$producto['id'] : '?c=Admin&a=producto_create';
$badgesArr = $isEdit ? (json_decode($producto['badges_json'] ?: '[]', true) ?: []) : [];
$specsArr  = $isEdit ? (json_decode($producto['specs_json'] ?: '[]', true) ?: []) : [];
$descPct   = (float)($config['descuento_transferencia_pct'] ?? 15);
$cuotasN   = max(1, (int)($config['cuotas_sin_interes'] ?? 6));
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold"><?= $isEdit ? 'Editar Ficha Técnica' : 'Alta de Producto' ?></p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase"><?= $isEdit ? e($producto['nombre']) : 'Crear Nuevo Producto' ?></h2>
    </div>
    <div class="flex gap-2">
        <?php if ($isEdit): ?>
            <a href="?c=Admin&a=variantes&producto_id=<?= (int)$producto['id'] ?>" class="px-4 py-2 rounded-full bg-emeraldDeal/15 border border-emeraldDeal/40 text-emeraldDeal font-bold text-xs uppercase hover:bg-emeraldDeal hover:text-pureBlack transition">Gestionar Talles & Stock</a>
        <?php endif; ?>
        <a href="?c=Admin&a=productos" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder text-xs font-semibold text-zinc-300 hover:text-white">← Volver</a>
    </div>
</div>

<form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Columna Principal -->
    <div class="lg:col-span-8 space-y-6">

        <!-- Información Básica -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
            <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">1. Información del Producto</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Tipo de Producto *</label>
                    <select name="tipo" id="prod-tipo" onchange="filterCatOptions()" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <option value="botines" <?= ($producto['tipo'] ?? 'botines') === 'botines' ? 'selected' : '' ?>>Botines</option>
                        <option value="ropa" <?= ($producto['tipo'] ?? '') === 'ropa' ? 'selected' : '' ?>>Ropa Deportiva</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Categoría / Superficie</label>
                        <a href="?c=Admin&a=taxonomias#categorias" class="text-[10px] text-amberBright hover:underline">+ Gestionar categorías</a>
                    </div>
                    <select name="categoria_id" id="prod-categoria" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <option value="">-- Seleccionar categoría --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= (int)$cat['id'] ?>" data-tipo="<?= e($cat['tipo']) ?>" <?= ((int)($producto['categoria_id'] ?? 0) === (int)$cat['id']) ? 'selected' : '' ?>>
                                [<?= strtoupper($cat['tipo']) ?>] <?= e($cat['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Nombre del Modelo *</label>
                    <input type="text" name="nombre" required value="<?= e($producto['nombre'] ?? '') ?>" placeholder="Ej: Predator Elite FG Obsidian"
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-amberGold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Marca</label>
                    <input type="text" name="marca" value="<?= e($producto['marca'] ?? '') ?>" placeholder="Adidas, Nike, Puma, Pantera"
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-amberGold">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Código Interno / Ref.</label>
                    <input type="text" name="codigo" value="<?= e($producto['codigo'] ?? '') ?>" placeholder="Auto-generado si se deja vacío"
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs font-mono text-white focus:outline-none focus:border-amberGold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Calificación Inicial (★)</label>
                    <input type="number" step="0.1" min="1" max="5" name="calificacion" value="<?= e($producto['calificacion'] ?? '5.0') ?>"
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-amberBright font-bold focus:outline-none focus:border-amberGold">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Descripción Comercial</label>
                <textarea name="descripcion" rows="3" placeholder="Control quirúrgico y potencia en cada remate..."
                          class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold"><?= e($producto['descripcion'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Badges, Tecnologías y Especificaciones -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-5">
            <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">2. Badges, Tecnologías & Especificaciones</h3>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Badges de Tarjeta (separados por coma)</label>
                <input type="text" name="badges_texto" id="badges-input" value="<?= e(implode(', ', $badgesArr)) ?>" placeholder="FG ELITE, HOT, CARBONO, ROPA PRO"
                       class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                <div class="flex flex-wrap gap-1.5 mt-2">
                    <?php foreach (['FG ELITE', 'HOT', 'CARBONO', 'NUEVO', 'CUERO', 'SINTÉTICO AG', 'FUTSAL IC', 'ROPA PRO', 'COMPRESIÓN', '2-EN-1'] as $sug): ?>
                        <button type="button" onclick="appendBadge('<?= e($sug) ?>')" class="px-2 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] text-zinc-300">+ <?= e($sug) ?></button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Tecnologías / Etiquetas de Filtro</label>
                    <a href="?c=Admin&a=taxonomias#tecnologias" class="text-[10px] text-amberBright hover:underline">+ Gestionar tecnologías</a>
                </div>
                <?php if (!empty($tecnologias)): ?>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <?php foreach ($tecnologias as $t): ?>
                            <label class="flex items-center gap-2 p-2.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold/50 cursor-pointer text-xs text-zinc-200">
                                <input type="checkbox" name="tecnologias[]" value="<?= (int)$t['id'] ?>" <?= in_array((int)$t['id'], $selectedTechIds ?? [], true) ? 'checked' : '' ?> class="accent-[#F5A623]">
                                <span><?= e($t['nombre']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-zinc-500">No hay tecnologías creadas aún. Podés agregarlas en <a href="?c=Admin&a=taxonomias#tecnologias" class="text-amberBright underline">Categorías, Colores & Tags</a>.</p>
                <?php endif; ?>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Especificaciones Técnicas (Ficha Modal)</label>
                    <button type="button" onclick="addSpecRow('')" class="px-2.5 py-1 rounded-lg bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase">+ Agregar línea</button>
                </div>
                <div id="specs-container" class="space-y-2">
                    <?php if (!empty($specsArr)): foreach ($specsArr as $sp): ?>
                        <div class="flex gap-2">
                            <input type="text" name="specs[]" value="<?= e($sp) ?>" placeholder="Ej: Superficie: Césped Natural FG"
                                   class="flex-1 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                            <button type="button" onclick="this.parentElement.remove()" class="px-3 rounded-xl bg-red-500/15 text-red-400 text-xs font-bold">✕</button>
                        </div>
                    <?php endforeach; else: ?>
                        <div class="flex gap-2">
                            <input type="text" name="specs[]" value="" placeholder="Ej: Empeine HybridTouch 2.0 / Peso: 198g"
                                   class="flex-1 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                            <button type="button" onclick="this.parentElement.remove()" class="px-3 rounded-xl bg-red-500/15 text-red-400 text-xs font-bold">✕</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Imagen Principal & Galería -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-5">
            <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">3. Imagen Principal & Galería Zoom 2.2x</h3>

            <?php if (isServerless()): ?>
                <div class="p-3 rounded-xl bg-amberGold/10 border border-amberGold/40 text-xs text-amberBright">
                    Modo producción Vercel activo: podés subir imágenes directamente (se guardan en la Base de Datos Cloud hasta 4 MB) o pegar URLs externas (ImgBB, Cloudinary, S3, Unsplash).
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Subir Archivo Principal</label>
                    <input type="file" name="imagen_file" id="img-file-input" accept="image/*" onchange="previewLocalMainFile(this)" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-zinc-300">
                    <p class="text-[10px] text-zinc-500 mt-1">Se prioriza el archivo subido sobre la URL si elegís ambos.</p>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">O pegar URL de Imagen Principal</label>
                    <input type="text" name="imagen_url" id="img-url-input" value="<?= e($producto['imagen_principal'] ?? '') ?>" placeholder="https://images.unsplash.com/..."
                           oninput="previewMainImgUrl(this.value)"
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                </div>
            </div>

            <?php $currImg = resolveMediaUrl($producto['imagen_principal'] ?? ''); ?>
            <div class="flex flex-wrap items-center justify-between gap-4 p-3 rounded-2xl bg-pureBlack border border-pantherBorder">
                <div class="flex items-center gap-4 min-w-0">
                    <img id="main-img-preview" src="<?= e($currImg) ?>" onload="this.style.opacity='1'" onerror="this.style.opacity='0.2'" class="w-20 h-20 rounded-xl object-contain bg-pantherCard shrink-0 border border-pantherBorder">
                    <div class="text-xs text-zinc-400 min-w-0">
                        <p class="font-bold text-white">Vista previa Imagen Principal</p>
                        <p id="main-img-label" class="text-[11px] truncate max-w-md"><?= e($currImg ?: 'Sin imagen asignada aún') ?></p>
                    </div>
                </div>
                <?php if ($isEdit && $currImg !== ''): ?>
                    <label class="flex items-center gap-2 text-[11px] text-red-400 cursor-pointer shrink-0">
                        <input type="checkbox" name="remove_imagen_principal" value="1" class="accent-red-500">
                        <span>Quitar imagen actual</span>
                    </label>
                <?php endif; ?>
            </div>

            <?php if (!empty($imagenes)): ?>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-2">Miniaturas actuales de la galería</p>
                    <div class="flex flex-wrap gap-3">
                        <?php foreach ($imagenes as $img): ?>
                            <div class="relative w-20 h-20 rounded-xl overflow-hidden border border-pantherBorder bg-pureBlack group">
                                <img src="<?= e(resolveMediaUrl($img['url_imagen'])) ?>" class="w-full h-full object-cover">
                                <a href="?c=Admin&a=producto_imagen_delete&img_id=<?= (int)$img['id'] ?>&producto_id=<?= (int)$producto['id'] ?>"
                                   onclick="return confirm('¿Quitar esta imagen?');"
                                   class="absolute top-1 right-1 w-5 h-5 rounded-full bg-red-600 text-white text-[10px] flex items-center justify-center opacity-90 hover:opacity-100">✕</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-pantherBorder">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Agregar Múltiples Archivos a Galería</label>
                    <input type="file" name="galeria_files[]" accept="image/*" multiple class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-zinc-300">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">O URLs extra (una por línea)</label>
                    <textarea name="galeria_urls" rows="2" placeholder="https://...&#10;https://..." class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold"></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna Lateral: Precio, Estado y Submit -->
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-4 lg:sticky lg:top-24">
            <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">Precio & Publicación</h3>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Precio Lista (ARS / Mercado Pago) *</label>
                <input type="number" step="1" min="0" name="precio_lista" id="price-list-input" required value="<?= e($producto['precio_lista'] ?? '') ?>" placeholder="245000"
                       oninput="updatePricePreview()"
                       class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-base font-display font-bold text-white focus:outline-none focus:border-amberGold">
            </div>

            <!-- Calculadora en vivo -->
            <div class="grid grid-cols-2 gap-2.5">
                <div class="p-3 rounded-xl bg-emeraldDeal/10 border border-emeraldDeal/35">
                    <p class="text-[9px] font-bold uppercase text-emeraldDeal">Transferencia (-<?= $descPct ?>%)</p>
                    <p id="preview-transfer" class="font-display font-bold text-base text-white mt-0.5">$0</p>
                </div>
                <div class="p-3 rounded-xl bg-mpBlue/10 border border-mpBlue/35">
                    <p class="text-[9px] font-bold uppercase text-mpBlue"><?= $cuotasN ?> Cuotas s/i</p>
                    <p id="preview-cuota" class="font-display font-bold text-base text-white mt-0.5">$0</p>
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Estado de Publicación</label>
                <select name="estado_publicacion" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                    <option value="activo" <?= ($producto['estado_publicacion'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo (Visible en tienda)</option>
                    <option value="pausado" <?= ($producto['estado_publicacion'] ?? '') === 'pausado' ? 'selected' : '' ?>>Pausado</option>
                    <option value="oculto" <?= ($producto['estado_publicacion'] ?? '') === 'oculto' ? 'selected' : '' ?>>Oculto</option>
                </select>
            </div>

            <div class="space-y-2 pt-2">
                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-pureBlack border border-pantherBorder cursor-pointer text-xs text-white">
                    <input type="checkbox" name="es_oferta" value="1" <?= !empty($producto['es_oferta']) ? 'checked' : '' ?> class="accent-[#F5A623]">
                    <span>🔥 Marcar como <strong>Oferta HOT</strong></span>
                </label>
                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-pureBlack border border-pantherBorder cursor-pointer text-xs text-white">
                    <input type="checkbox" name="destacado" value="1" <?= !empty($producto['destacado']) ? 'checked' : '' ?> class="accent-[#F5A623]">
                    <span>⭐ Producto Destacado (Prioridad)</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em] transition shadow-[0_0_25px_rgba(245,166,35,0.28)]">
                <?= $isEdit ? 'GUARDAR CAMBIOS' : 'CREAR PRODUCTO → VARIANTES' ?>
            </button>
        </div>
    </div>
</form>

<script>
    const DISC_PCT = <?= json_encode($descPct) ?>;
    const CUOTAS_N = <?= json_encode($cuotasN) ?>;

    function updatePricePreview() {
        const val = Number(document.getElementById('price-list-input').value || 0);
        const tr = Math.round(val * (1 - DISC_PCT / 100));
        const cu = Math.round(val / CUOTAS_N);
        document.getElementById('preview-transfer').textContent = '$' + tr.toLocaleString('es-AR');
        document.getElementById('preview-cuota').textContent = '$' + cu.toLocaleString('es-AR');
    }

    function appendBadge(tag) {
        const inp = document.getElementById('badges-input');
        const list = inp.value.split(',').map(x => x.trim()).filter(Boolean);
        if (!list.includes(tag)) list.push(tag);
        inp.value = list.join(', ');
    }

    function addSpecRow(val) {
        const row = document.createElement('div');
        row.className = 'flex gap-2';
        row.innerHTML = `<input type="text" name="specs[]" value="${val}" placeholder="Ej: Peso: 198g" class="flex-1 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold"><button type="button" onclick="this.parentElement.remove()" class="px-3 rounded-xl bg-red-500/15 text-red-400 text-xs font-bold">✕</button>`;
        document.getElementById('specs-container').appendChild(row);
    }

    function filterCatOptions() {
        const tipo = document.getElementById('prod-tipo').value;
        const sel = document.getElementById('prod-categoria');
        Array.from(sel.options).forEach(opt => {
            if (!opt.value) return;
            const match = opt.dataset.tipo === tipo;
            opt.classList.toggle('text-zinc-500', !match);
        });
    }

    function previewMainImgUrl(val) {
        const img = document.getElementById('main-img-preview');
        const lbl = document.getElementById('main-img-label');
        const clean = (val || '').trim();
        img.src = clean;
        lbl.textContent = clean || 'Sin imagen asignada aún';
    }

    function previewLocalMainFile(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            document.getElementById('main-img-preview').src = e.target.result;
            document.getElementById('main-img-preview').style.opacity = '1';
            document.getElementById('main-img-label').textContent = 'Archivo seleccionado: ' + file.name;
        };
        reader.readAsDataURL(file);
    }

    updatePricePreview();
    filterCatOptions();
</script>
