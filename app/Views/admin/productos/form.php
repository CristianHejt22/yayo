<?php
$isEdit = !empty($producto);
$actionUrl = $isEdit ? '?c=Admin&a=producto_edit&id=' . (int)$producto['id'] : '?c=Admin&a=producto_create';
$badgesArr = $isEdit ? (json_decode($producto['badges_json'] ?: '[]', true) ?: []) : [];
$specsArr  = $isEdit ? (json_decode($producto['specs_json'] ?: '[]', true) ?: []) : [];
$descPct   = (float)($config['descuento_transferencia_pct'] ?? 15);
$cuotasN   = max(1, (int)($config['cuotas_sin_interes'] ?? 6));
$currTipo  = $producto['tipo'] ?? 'botines';

$guideBotines = array_values(array_filter($guiasTalles ?? [], static fn($g) => ($g['tipo'] ?? '') === 'botines'));
$guideRopa    = array_values(array_filter($guiasTalles ?? [], static fn($g) => ($g['tipo'] ?? '') === 'ropa'));
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold"><?= $isEdit ? 'Editar Ficha Técnica' : 'Alta Rápida de Producto' ?></p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase"><?= $isEdit ? e($producto['nombre']) : 'Crear Nuevo Producto' ?></h2>
    </div>
    <div class="flex flex-wrap gap-2">
        <?php if ($isEdit): ?>
            <a href="?c=Admin&a=placas&producto_id=<?= (int)$producto['id'] ?>" class="px-4 py-2 rounded-full bg-purple-500/15 border border-purple-500/40 text-purple-300 font-bold text-xs uppercase hover:bg-purple-500 hover:text-white transition">Crear Placa Redes</a>
            <a href="?c=Admin&a=variantes&producto_id=<?= (int)$producto['id'] ?>" class="px-4 py-2 rounded-full bg-emeraldDeal/15 border border-emeraldDeal/40 text-emeraldDeal font-bold text-xs uppercase hover:bg-emeraldDeal hover:text-pureBlack transition">Talles & Stock (<?= count($variantes ?? []) ?>)</a>
            <a href="?c=Admin&a=producto_duplicate&id=<?= (int)$producto['id'] ?>" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-semibold text-zinc-200">Duplicar</a>
        <?php endif; ?>
        <a href="?c=Admin&a=productos" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder text-xs font-semibold text-zinc-300 hover:text-white">← Catálogo</a>
    </div>
</div>

<form id="product-main-form" action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Columna Principal -->
    <div class="lg:col-span-8 space-y-6">

        <!-- 1. Información Básica -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
            <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">1. Información del Producto</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Tipo de Producto *</label>
                    <select name="tipo" id="prod-tipo" onchange="onProdTypeChange()" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <option value="botines" <?= $currTipo === 'botines' ? 'selected' : '' ?>>Botines</option>
                        <option value="ropa" <?= $currTipo === 'ropa' ? 'selected' : '' ?>>Ropa Deportiva</option>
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
                                <?= e($cat['nombre']) ?> (<?= strtoupper($cat['tipo']) ?>)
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
                    <input type="text" name="marca" list="marcas-list" value="<?= e($producto['marca'] ?? '') ?>" placeholder="Adidas, Nike, Puma..."
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-amberGold">
                    <datalist id="marcas-list">
                        <option value="Adidas"><option value="Nike"><option value="Puma"><option value="Mizuno"><option value="Under Armour"><option value="Pantera">
                    </datalist>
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

        <!-- 2. Badges, Tecnologías y Especificaciones -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-5">
            <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">2. Badges, Tecnologías & Especificaciones</h3>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Badges de Tarjeta (separados por coma)</label>
                <input type="text" name="badges_texto" id="badges-input" value="<?= e(implode(', ', $badgesArr)) ?>" placeholder="FG ELITE, HOT, CARBONO, ROPA PRO"
                       class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                <div id="badge-suggestions" class="flex flex-wrap gap-1.5 mt-2"></div>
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
                <div class="flex items-center justify-between gap-2 mb-2 flex-wrap">
                    <label class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Especificaciones Técnicas (Ficha Modal)</label>
                    <div class="flex gap-1.5">
                        <button type="button" onclick="applySpecTemplate()" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-zinc-300 text-[10px] font-bold">⚡ Plantilla rápida</button>
                        <button type="button" onclick="addSpecRow('')" class="px-2.5 py-1 rounded-lg bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase">+ Agregar línea</button>
                    </div>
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

        <!-- 3. Imagen Principal & Galería -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pantherBorder pb-2">
                <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase">3. Imagen Principal & Galería Zoom 2.2x</h3>
                <span class="text-[10px] text-emeraldDeal font-semibold">Auto-optimización de fotos grandes activa</span>
            </div>

            <?php if (isServerless()): ?>
                <div class="p-3 rounded-xl bg-amberGold/10 border border-amberGold/40 text-xs text-amberBright">
                    Modo nube Vercel activo: las imágenes subidas se optimizan automáticamente antes de enviarse para evitar límites de tamaño y quedar rápidas en BD Cloud.
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Subir Foto Principal</label>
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
                    <div class="w-20 h-20 rounded-xl bg-pantherCard shrink-0 border border-pantherBorder overflow-hidden flex items-center justify-center">
                        <img id="main-img-preview" src="<?= e($currImg) ?>" onload="this.style.opacity='1'" onerror="this.style.opacity='0.2'" class="w-full h-full object-contain <?= $currImg === '' ? 'hidden' : '' ?>">
                        <span id="main-img-empty" class="text-[10px] font-bold text-zinc-600 uppercase <?= $currImg !== '' ? 'hidden' : '' ?>">SIN IMG</span>
                    </div>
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
                            <div class="relative w-24 rounded-xl overflow-hidden border border-pantherBorder bg-pureBlack p-1 space-y-1">
                                <img src="<?= e(resolveMediaUrl($img['url_imagen'])) ?>" class="w-full h-20 rounded-lg object-cover">
                                <div class="flex gap-1">
                                    <a href="?c=Admin&a=producto_set_main_image&img_id=<?= (int)$img['id'] ?>&producto_id=<?= (int)$producto['id'] ?>"
                                       title="Establecer como Principal"
                                       class="flex-1 text-center py-0.5 rounded bg-amberGold/15 hover:bg-amberGold text-amberBright hover:text-pureBlack text-[9px] font-bold">Principal</a>
                                    <a href="?c=Admin&a=producto_imagen_delete&img_id=<?= (int)$img['id'] ?>&producto_id=<?= (int)$producto['id'] ?>"
                                       onclick="return confirm('¿Quitar esta imagen?');"
                                       class="px-1.5 py-0.5 rounded bg-red-600/80 hover:bg-red-600 text-white text-[9px] font-bold">✕</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-pantherBorder">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">Agregar Múltiples Fotos a Galería</label>
                    <input type="file" name="galeria_files[]" id="gal-files-input" accept="image/*" multiple onchange="previewGalleryFiles(this)" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-zinc-300">
                    <div id="gal-local-previews" class="flex flex-wrap gap-2 mt-2"></div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1.5">O URLs extra (una por línea)</label>
                    <textarea name="galeria_urls" rows="2" placeholder="https://...&#10;https://..." class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold"></textarea>
                </div>
            </div>
        </div>

        <!-- 4. Talles & Stock Iniciales (Alta en 1 paso) o Resumen (Edición) -->
        <?php if (!$isEdit): ?>
            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pantherBorder pb-2">
                    <div>
                        <h3 class="font-brand font-bold italic text-lg text-emeraldDeal uppercase">4. Talles & Stock Inicial (Carga en 1 Paso)</h3>
                        <p class="text-[11px] text-zinc-400">Opcional: tildá los talles disponibles ahora y creá el producto listo para vender.</p>
                    </div>
                    <div class="flex gap-1.5">
                        <button type="button" onclick="toggleAllInitSizes(true)" class="px-2.5 py-1 rounded-lg bg-emeraldDeal/15 border border-emeraldDeal/40 text-emeraldDeal text-[10px] font-bold">Todos</button>
                        <button type="button" onclick="toggleAllInitSizes(false)" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder text-zinc-300 text-[10px] font-bold">Ninguno</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Color Inicial</label>
                        <?php if (!empty($colores)): ?>
                            <select name="init_color_id" id="init-color-sel" onchange="toggleInitCustomColor(this)" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                                <?php foreach ($colores as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>" data-hex="<?= e($c['hex_color']) ?>"><?= e($c['nombre']) ?></option>
                                <?php endforeach; ?>
                                <option value="">Otro color...</option>
                            </select>
                            <div id="init-custom-color" class="hidden grid grid-cols-3 gap-1.5 mt-1.5">
                                <input type="text" name="init_color_nombre" id="init-color-nombre" value="Negro" placeholder="Color" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-lg px-2 py-1 text-xs text-white">
                                <input type="color" name="init_color_hex" id="init-color-hex" value="#111115" class="w-full h-8 bg-pureBlack border border-pantherBorder rounded-lg p-0.5">
                            </div>
                        <?php else: ?>
                            <div class="grid grid-cols-3 gap-1.5">
                                <input type="text" name="init_color_nombre" id="init-color-nombre" value="Negro" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                                <input type="color" name="init_color_hex" id="init-color-hex" value="#111115" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                            </div>
                        <?php endif; ?>
                        <div class="mt-2 p-2.5 rounded-xl bg-pureBlack border border-pantherBorder space-y-1.5">
                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                <button type="button" onclick="detectInitColorFromMain()" class="text-[10px] font-bold text-amberBright hover:underline">🎨 Detectar color de foto</button>
                                <button type="button" onclick="toggleInitColorCanvas()" class="text-[10px] font-semibold text-zinc-300 hover:text-amberBright">🖌️ Elegir pixel</button>
                            </div>
                            <div id="init-detected-swatches" class="flex flex-wrap gap-1"></div>
                            <canvas id="init-color-canvas" width="220" height="110" class="hidden w-full rounded-lg border border-pantherBorder cursor-crosshair bg-pureBlack"></canvas>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Stock inicial por talle</label>
                        <input type="number" name="init_stock" value="5" min="0" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white font-bold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Prefijo SKU (opcional)</label>
                        <input type="text" name="init_sku" placeholder="Ej: PRED" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono text-white">
                    </div>
                </div>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <label class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">
                            Seleccioná Talles a Crear <span id="init-sizes-source-badge" class="text-emeraldDeal font-semibold">(desde Guía de Talles)</span>
                        </label>
                        <a href="?c=Admin&a=ayuda#talles" target="_blank" class="text-[10px] text-amberBright hover:underline">✎ Editar Guía de Talles</a>
                    </div>
                    <div id="init-sizes-grid" class="grid grid-cols-3 sm:grid-cols-6 gap-2"></div>
                    <div class="flex items-center gap-2 mt-2.5">
                        <input type="text" id="init-custom-size-input" onkeydown="if(event.key==='Enter'){event.preventDefault();addCustomInitSize();}" placeholder="Otro talle rápido (ej: 37, 46, Único)..." class="flex-1 max-w-xs bg-pureBlack border border-pantherBorder rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-emeraldDeal">
                        <button type="button" onclick="addCustomInitSize()" class="px-3 py-1.5 rounded-xl bg-pureBlack border border-emeraldDeal/40 hover:bg-emeraldDeal hover:text-pureBlack text-emeraldDeal text-[11px] font-bold transition">+ Agregar talle</button>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pantherBorder pb-2">
                    <h3 class="font-brand font-bold italic text-lg text-emeraldDeal uppercase">4. Resumen de Talles & Stock (<?= count($variantes ?? []) ?>)</h3>
                    <a href="?c=Admin&a=variantes&producto_id=<?= (int)$producto['id'] ?>" class="px-3.5 py-1.5 rounded-full bg-emeraldDeal text-pureBlack font-bold text-[11px] uppercase hover:bg-emerald-400 transition">Editar Stock / Agregar Talles →</a>
                </div>
                <?php if (!empty($variantes)): ?>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($variantes as $v): ?>
                            <div class="px-2.5 py-1.5 rounded-xl bg-pureBlack border border-pantherBorder flex items-center gap-2 text-xs">
                                <span class="w-2.5 h-2.5 rounded-full border border-white/25" style="background: <?= e($v['color_hex']) ?>"></span>
                                <span class="font-bold text-white"><?= e($v['talle']) ?></span>
                                <span class="text-zinc-400 text-[11px]"><?= e($v['color_nombre']) ?></span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold <?= (int)$v['stock'] > 0 ? 'bg-emeraldDeal/20 text-emeraldDeal' : 'bg-red-500/20 text-red-400' ?>"><?= (int)$v['stock'] ?>u</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-xs text-amberBright">Este producto aún no tiene talles ni stock cargados. Hacé clic en "Editar Stock / Agregar Talles" para habilitar la compra.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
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

            <div class="space-y-2 pt-1">
                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-pureBlack border border-pantherBorder cursor-pointer text-xs text-white">
                    <input type="checkbox" name="es_oferta" value="1" <?= !empty($producto['es_oferta']) ? 'checked' : '' ?> class="accent-[#F5A623]">
                    <span>🔥 Marcar como <strong>Oferta HOT</strong></span>
                </label>
                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-pureBlack border border-pantherBorder cursor-pointer text-xs text-white">
                    <input type="checkbox" name="destacado" value="1" <?= !empty($producto['destacado']) ? 'checked' : '' ?> class="accent-[#F5A623]">
                    <span>⭐ Producto Destacado (Prioridad)</span>
                </label>
            </div>

            <div class="pt-2 border-t border-pantherBorder space-y-2.5">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Después de guardar, ir a:</label>
                    <select name="after_action" id="after-action-select" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-zinc-200 focus:border-amberGold">
                        <?php if ($isEdit): ?>
                            <option value="stay" selected>Seguir en esta ficha</option>
                            <option value="catalog">Volver al Catálogo de Productos</option>
                            <option value="variantes">Gestionar Talles & Stock</option>
                            <option value="placas">Crear Placa Redes Sociales</option>
                            <option value="new">Crear otro producto nuevo</option>
                        <?php else: ?>
                            <option value="catalog" selected>Volver al Catálogo (si tildaste talles)</option>
                            <option value="variantes">Ir a Matriz Completa de Talles/Colores</option>
                            <option value="placas">Ir directo a Crear Placa Redes</option>
                            <option value="new">Guardar y Cargar Otro Producto</option>
                        <?php endif; ?>
                    </select>
                </div>

                <button type="submit" id="product-submit-btn" class="w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em] transition shadow-[0_0_25px_rgba(245,166,35,0.28)]">
                    <?= $isEdit ? 'GUARDAR CAMBIOS' : 'CREAR PRODUCTO' ?>
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    const DISC_PCT = <?= json_encode($descPct) ?>;
    const CUOTAS_N = <?= json_encode($cuotasN) ?>;
    const BADGE_PRESETS = {
        botines: ['FG ELITE', 'HOT', 'CARBONO', 'CUERO K', 'SINTÉTICO AG', 'FUTSAL IC', 'NUEVO', 'EDICIÓN LIMITADA'],
        ropa: ['ROPA PRO', 'HOT', 'COMPRESIÓN', '2-EN-1', 'TÉRMICO', 'DRI-FIT', 'EDICIÓN LIMITADA']
    };
    const FALLBACK_SIZE_GUIDE = {
        botines: [
            { col1: '38', col2: '6.5', col3: '39', col4: '24.5 cm' },
            { col1: '39', col2: '7', col3: '40', col4: '25.0 cm' },
            { col1: '40', col2: '8', col3: '41', col4: '26.0 cm' },
            { col1: '41', col2: '8.5', col3: '42', col4: '26.5 cm' },
            { col1: '42', col2: '9.5', col3: '43', col4: '27.5 cm' },
            { col1: '43', col2: '10', col3: '44', col4: '28.0 cm' },
            { col1: '44', col2: '11', col3: '45', col4: '29.0 cm' },
            { col1: '45', col2: '11.5', col3: '46', col4: '29.5 cm' },
        ],
        ropa: [
            { col1: 'XS', col2: '86-91 cm', col3: '70-75 cm', col4: '67 cm' },
            { col1: 'S', col2: '92-97 cm', col3: '76-81 cm', col4: '69 cm' },
            { col1: 'M', col2: '98-103 cm', col3: '82-87 cm', col4: '71 cm' },
            { col1: 'L', col2: '104-110 cm', col3: '88-94 cm', col4: '74 cm' },
            { col1: 'XL', col2: '111-118 cm', col3: '95-102 cm', col4: '76 cm' },
            { col1: 'XXL', col2: '119-126 cm', col3: '103-110 cm', col4: '79 cm' },
        ]
    };
    const DB_SIZE_GUIDE = {
        botines: <?= json_encode($guideBotines, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,
        ropa: <?= json_encode($guideRopa, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>
    };
    const SIZE_GUIDE_MAP = {
        botines: (DB_SIZE_GUIDE.botines && DB_SIZE_GUIDE.botines.length) ? DB_SIZE_GUIDE.botines : FALLBACK_SIZE_GUIDE.botines,
        ropa: (DB_SIZE_GUIDE.ropa && DB_SIZE_GUIDE.ropa.length) ? DB_SIZE_GUIDE.ropa : FALLBACK_SIZE_GUIDE.ropa,
    };

    function updatePricePreview() {
        const val = Number(document.getElementById('price-list-input').value || 0);
        const tr = Math.round(val * (1 - DISC_PCT / 100));
        const cu = Math.round(val / CUOTAS_N);
        document.getElementById('preview-transfer').textContent = '$' + tr.toLocaleString('es-AR');
        document.getElementById('preview-cuota').textContent = '$' + cu.toLocaleString('es-AR');
    }

    function renderBadgeSuggestions(tipo) {
        const box = document.getElementById('badge-suggestions');
        if (!box) return;
        const list = BADGE_PRESETS[tipo] || BADGE_PRESETS.botines;
        box.innerHTML = list.map(s => `<button type="button" onclick="appendBadge('${s}')" class="px-2 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] text-zinc-300">+ ${s}</button>`).join('');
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
        row.innerHTML = `<input type="text" name="specs[]" value="" placeholder="Ej: Peso: 198g" class="flex-1 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold"><button type="button" onclick="this.parentElement.remove()" class="px-3 rounded-xl bg-red-500/15 text-red-400 text-xs font-bold">✕</button>`;
        row.querySelector('input').value = val || '';
        document.getElementById('specs-container').appendChild(row);
    }

    function applySpecTemplate() {
        const tipo = document.getElementById('prod-tipo').value;
        const templates = tipo === 'ropa'
            ? ['Tejido técnico respirable de secado rápido', 'Corte anatómico deportivo / Costuras planas', 'Uso ideal: Entrenamiento y partido']
            : ['Capellada ligera de control optimizado', 'Suela de tracción multidireccional', 'Plantilla anatómica antideslizante', 'Peso aproximado: 198 g'];
        const box = document.getElementById('specs-container');
        const existing = Array.from(box.querySelectorAll('input[name="specs[]"]')).map(i => i.value.trim()).filter(Boolean);
        if (!existing.length) box.innerHTML = '';
        templates.forEach((line) => {
            if (!existing.includes(line)) addSpecRow(line);
        });
    }

    function filterCatOptions() {
        const tipo = document.getElementById('prod-tipo').value;
        const sel = document.getElementById('prod-categoria');
        Array.from(sel.options).forEach(opt => {
            if (!opt.value) return;
            const match = opt.dataset.tipo === tipo;
            opt.hidden = !match;
            opt.disabled = !match && !opt.selected;
        });
        const currOpt = sel.options[sel.selectedIndex];
        if (currOpt && currOpt.value && currOpt.dataset.tipo !== tipo) {
            sel.value = '';
        }
    }

    function buildInitSizePill(label, eqSub, tooltip, checked = false) {
        const esc = (s) => String(s || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        return `
            <label title="${esc(tooltip)}" class="flex flex-col items-center justify-center gap-0.5 py-2 px-1.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-emeraldDeal cursor-pointer text-xs font-bold text-zinc-200 transition">
                <span class="inline-flex items-center gap-1.5">
                    <input type="checkbox" name="init_talles[]" value="${esc(label)}" ${checked ? 'checked' : ''} class="init-size-cb accent-[#10B981]">
                    <span>${esc(label)}</span>
                </span>
                ${eqSub ? `<span class="text-[9px] font-normal text-zinc-400 truncate max-w-full">${esc(eqSub)}</span>` : ''}
            </label>`;
    }

    function renderInitSizesGrid(tipo) {
        const grid = document.getElementById('init-sizes-grid');
        if (!grid) return;
        const rows = [...(SIZE_GUIDE_MAP[tipo] || SIZE_GUIDE_MAP.botines)];
        if (tipo === 'ropa' && !rows.some(r => String(r.col1 || '').trim().toLowerCase() === 'único' || String(r.col1 || '').trim().toLowerCase() === 'unico')) {
            rows.push({ col1: 'Único', col2: 'Ajustable', col3: 'Ajustable', col4: 'Estándar' });
        }
        const badge = document.getElementById('init-sizes-source-badge');
        if (badge) {
            badge.textContent = `(${rows.length} talles desde Guía de Talles)`;
        }
        grid.innerHTML = rows.map(r => {
            const label = String(r.col1 || '').trim();
            if (!label) return '';
            const eqParts = tipo === 'ropa'
                ? [`Pecho: ${r.col2 || '-'}`, `Cintura: ${r.col3 || '-'}`, `Largo: ${r.col4 || '-'}`]
                : [`US: ${r.col2 || '-'}`, `EUR: ${r.col3 || '-'}`, `Medida: ${r.col4 || '-'}`];
            return buildInitSizePill(label, r.col4 || '', `${label} · ${eqParts.join(' · ')}`, false);
        }).join('');
    }

    function addCustomInitSize() {
        const inp = document.getElementById('init-custom-size-input');
        const grid = document.getElementById('init-sizes-grid');
        if (!inp || !grid) return;
        const val = inp.value.trim();
        if (!val) return;
        const existing = Array.from(grid.querySelectorAll('.init-size-cb')).find(cb => cb.value.toLowerCase() === val.toLowerCase());
        if (existing) {
            existing.checked = true;
            inp.value = '';
            return;
        }
        grid.insertAdjacentHTML('beforeend', buildInitSizePill(val, 'Extra', `Talle personalizado: ${val}`, true));
        inp.value = '';
    }

    function toggleAllInitSizes(checked) {
        document.querySelectorAll('.init-size-cb').forEach(cb => { cb.checked = checked; });
    }

    function toggleInitCustomColor(sel) {
        const box = document.getElementById('init-custom-color');
        if (!box) return;
        box.classList.toggle('hidden', !!sel.value);
    }

    function getMainPhotoColorSource() {
        const fileInp = document.getElementById('img-file-input');
        if (fileInp && fileInp.files && fileInp.files[0]) return fileInp.files[0];
        const urlInp = document.getElementById('img-url-input');
        if (urlInp && urlInp.value.trim()) return urlInp.value.trim();
        const img = document.getElementById('main-img-preview');
        return (img && !img.classList.contains('hidden') && img.src) ? img.src : '';
    }

    function applyInitDetectedColor(col) {
        if (!col || !col.hex) return;
        const sel = document.getElementById('init-color-sel');
        if (sel) {
            sel.value = '';
            toggleInitCustomColor(sel);
        }
        const nom = document.getElementById('init-color-nombre');
        const hex = document.getElementById('init-color-hex');
        if (nom) nom.value = col.nameEs || 'Personalizado';
        if (hex) hex.value = col.hex;
    }

    async function detectInitColorFromMain() {
        if (!window.BagColorDetector) return;
        const box = document.getElementById('init-detected-swatches');
        if (!box) return;
        const src = getMainPhotoColorSource();
        if (!src) {
            box.innerHTML = '<span class="text-[10px] text-zinc-500">Cargá primero la imagen principal arriba.</span>';
            return;
        }
        box.innerHTML = '<span class="text-[10px] text-amberBright">Detectando colores...</span>';
        try {
            const palette = await BagColorDetector.extractPalette(src, { maxColors: 5 });
            BagColorDetector.renderPaletteButtons(box, palette, applyInitDetectedColor);
            const canvas = document.getElementById('init-color-canvas');
            if (canvas && !canvas.classList.contains('hidden')) {
                await BagColorDetector.drawPickerCanvas(canvas, src);
            }
        } catch (e) {
            box.innerHTML = '<span class="text-[10px] text-red-400">No se pudo analizar esta imagen.</span>';
        }
    }

    async function toggleInitColorCanvas() {
        const canvas = document.getElementById('init-color-canvas');
        if (!canvas || !window.BagColorDetector) return;
        canvas.classList.toggle('hidden');
        if (!canvas.classList.contains('hidden')) {
            const src = getMainPhotoColorSource();
            if (src) await BagColorDetector.drawPickerCanvas(canvas, src);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const initCanvas = document.getElementById('init-color-canvas');
        if (initCanvas) {
            initCanvas.addEventListener('click', (evt) => {
                if (!window.BagColorDetector) return;
                const picked = BagColorDetector.sampleCanvasAtEvent(initCanvas, evt);
                if (picked) applyInitDetectedColor(picked);
            });
        }
    });

    function onProdTypeChange() {
        const tipo = document.getElementById('prod-tipo').value;
        filterCatOptions();
        renderBadgeSuggestions(tipo);
        renderInitSizesGrid(tipo);
    }

    let initColorDebounce = null;
    function isCompleteImageSource(src) {
        const s = String(src || '').trim();
        return /^https?:\/\/[^\/\s]+\.[^\/\s]+/i.test(s) || /^(data:image\/|uploads\/|public\/)/i.test(s);
    }

    function previewMainImgUrl(val) {
        const img = document.getElementById('main-img-preview');
        const empty = document.getElementById('main-img-empty');
        const lbl = document.getElementById('main-img-label');
        const clean = (val || '').trim();
        img.src = clean;
        img.classList.toggle('hidden', !clean);
        if (empty) empty.classList.toggle('hidden', !!clean);
        lbl.textContent = clean || 'Sin imagen asignada aún';
        if (initColorDebounce) clearTimeout(initColorDebounce);
        if (document.getElementById('init-detected-swatches')) {
            if (!clean) {
                document.getElementById('init-detected-swatches').innerHTML = '';
            } else if (isCompleteImageSource(clean)) {
                initColorDebounce = setTimeout(() => detectInitColorFromMain(), 450);
            }
        }
    }

    function previewLocalMainFile(input) {
        const file = input.files && input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const img = document.getElementById('main-img-preview');
            const empty = document.getElementById('main-img-empty');
            img.src = e.target.result;
            img.style.opacity = '1';
            img.classList.remove('hidden');
            if (empty) empty.classList.add('hidden');
            document.getElementById('main-img-label').textContent = 'Archivo seleccionado: ' + file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
            if (document.getElementById('init-detected-swatches')) {
                detectInitColorFromMain();
            }
        };
        reader.readAsDataURL(file);
    }

    function previewGalleryFiles(input) {
        const box = document.getElementById('gal-local-previews');
        if (!box) return;
        box.innerHTML = '';
        Array.from(input.files || []).forEach((f) => {
            const url = URL.createObjectURL(f);
            const img = document.createElement('img');
            img.src = url;
            img.className = 'w-14 h-14 rounded-lg object-cover border border-amberGold/40 bg-pureBlack';
            img.onload = () => URL.revokeObjectURL(url);
            box.appendChild(img);
        });
    }

    (function bindProductFormSubmit() {
        const form = document.getElementById('product-main-form');
        if (!form) return;
        let optimizedDone = false;
        form.addEventListener('submit', async (e) => {
            if (optimizedDone || !window.BagMediaOptimizer) return;
            const mainInp = document.getElementById('img-file-input');
            const galInp = document.getElementById('gal-files-input');
            const needsOpt = [mainInp, galInp].some((inp) => inp && inp.files && Array.from(inp.files).some(f => f.size > 380 * 1024 && f.type !== 'image/gif'));
            if (!needsOpt) return;

            e.preventDefault();
            const btn = document.getElementById('product-submit-btn');
            if (btn) { btn.disabled = true; btn.textContent = 'OPTIMIZANDO IMÁGENES...'; }
            try {
                if (mainInp && mainInp.files && mainInp.files.length) await BagMediaOptimizer.optimizeInput(mainInp);
                if (galInp && galInp.files && galInp.files.length) await BagMediaOptimizer.optimizeInput(galInp);
            } finally {
                optimizedDone = true;
                form.submit();
            }
        });
    })();

    updatePricePreview();
    onProdTypeChange();
</script>
