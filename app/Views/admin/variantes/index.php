<?php
$isRopa = ($producto['tipo'] ?? 'botines') === 'ropa';
$defaultSizes = $isRopa
    ? ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Único']
    : ['38', '39', '40', '41', '42', '43', '44', '45'];

$suggestedSizes = [];
$sizeInfoMap = [];
foreach (($guiasTalles ?? []) as $gt) {
    $sz = trim((string)($gt['col1'] ?? ''));
    if ($sz === '') continue;
    if (!in_array($sz, $suggestedSizes, true)) {
        $suggestedSizes[] = $sz;
    }
    $sizeInfoMap[$sz] = $isRopa
        ? "Pecho {$gt['col2']} · Cintura {$gt['col3']} · Largo {$gt['col4']}"
        : "US {$gt['col2']} · EUR {$gt['col3']} · {$gt['col4']}";
}
if (empty($suggestedSizes)) {
    $suggestedSizes = $defaultSizes;
} elseif ($isRopa && !in_array('Único', $suggestedSizes, true)) {
    $suggestedSizes[] = 'Único';
}
foreach ($variantes as $exVar) {
    $exSz = trim((string)($exVar['talle'] ?? ''));
    if ($exSz !== '' && !in_array($exSz, $suggestedSizes, true)) {
        $suggestedSizes[] = $exSz;
    }
}

$totalUnits = 0;
foreach ($variantes as $v) {
    $totalUnits += max(0, (int)$v['stock']);
}
$prodImages = [];
$seenImgUrls = [];
$addProdImg = static function (?string $raw) use (&$prodImages, &$seenImgUrls): void {
    $rawStr = trim((string)$raw);
    if ($rawStr === '') return;
    $disp = resolveMediaUrl($rawStr);
    if ($disp === '' || isset($seenImgUrls[$disp])) return;
    $seenImgUrls[$disp] = true;
    $prodImages[] = ['raw' => $rawStr, 'url' => $disp];
};
$addProdImg($producto['imagen_principal'] ?? '');
foreach (($imagenes ?? []) as $im) {
    $addProdImg($im['url_imagen'] ?? '');
}
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Inventario por Talles y Colores</p>
        <div class="flex items-center gap-3 flex-wrap">
            <h2 class="font-brand font-bold italic text-2xl text-white uppercase"><?= e($producto['nombre']) ?></h2>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold <?= $totalUnits > 0 ? 'bg-emeraldDeal/15 text-emeraldDeal' : 'bg-red-500/15 text-red-400' ?>">
                Stock total: <?= $totalUnits ?> u.
            </span>
        </div>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="?c=Admin&a=placas&producto_id=<?= (int)$producto['id'] ?>" class="px-4 py-2 rounded-full bg-purple-500/15 border border-purple-500/40 text-purple-300 font-bold text-xs uppercase hover:bg-purple-500 hover:text-white transition">Placa Redes</a>
        <a href="?c=Admin&a=producto_edit&id=<?= (int)$producto['id'] ?>" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-semibold text-amberBright">Editar Ficha</a>
        <a href="?c=Admin&a=productos" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder text-xs font-semibold text-zinc-300 hover:text-white">← Catálogo</a>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <!-- Lista de Variantes con Edición Rápida Masiva -->
    <div class="xl:col-span-7 bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden flex flex-col">
        <form action="?c=Admin&a=variante_bulk_update" method="POST">
            <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">

            <div class="px-4 py-3.5 border-b border-pantherBorder flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-brand font-bold italic text-lg text-white uppercase">Variantes Registradas (<?= count($variantes) ?>)</h3>
                <?php if (!empty($variantes)): ?>
                    <button type="submit" class="px-4 py-1.5 rounded-full bg-emeraldDeal hover:bg-emerald-400 text-pureBlack font-bold text-xs uppercase tracking-wider transition">
                        Guardar Cambios de Stock
                    </button>
                <?php endif; ?>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                        <tr>
                            <th class="px-3 py-3">Color</th>
                            <th class="px-3 py-3">Talle</th>
                            <th class="px-3 py-3">SKU</th>
                            <th class="px-3 py-3">Stock Rápido</th>
                            <th class="px-3 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pantherBorder">
                        <?php if (!empty($variantes)): foreach ($variantes as $v): $vid = (int)$v['id']; ?>
                            <tr class="hover:bg-pantherSurface/40">
                                <td class="px-3 py-2.5">
                                    <span class="inline-flex items-center gap-2">
                                        <?php if (!empty($v['imagen_url'])): ?>
                                            <img src="<?= e(resolveMediaUrl($v['imagen_url'])) ?>" alt="" class="w-7 h-7 rounded-md object-contain bg-pureBlack border border-pantherBorder shrink-0">
                                        <?php endif; ?>
                                        <span class="w-3 h-3 rounded-full border border-white/25 shrink-0" style="background: <?= e($v['color_hex']) ?>"></span>
                                        <span class="font-medium text-white"><?= e($v['color_nombre']) ?></span>
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 font-bold text-amberBright"><?= e($v['talle']) ?></td>
                                <td class="px-3 py-2.5">
                                    <input type="text" name="variantes[<?= $vid ?>][sku]" value="<?= e($v['sku'] ?: '') ?>" placeholder="Sin SKU"
                                           class="w-24 bg-pureBlack border border-pantherBorder rounded-lg px-2 py-1 text-[11px] font-mono text-zinc-200 focus:outline-none focus:border-amberGold">
                                </td>
                                <td class="px-3 py-2.5">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick="stepStockInput(<?= $vid ?>, -1)" class="w-6 h-7 rounded-lg bg-pureBlack border border-pantherBorder text-zinc-300 hover:border-amberGold font-bold">-</button>
                                        <input type="number" min="0" id="var-row-stock-<?= $vid ?>" name="variantes[<?= $vid ?>][stock]" value="<?= (int)$v['stock'] ?>"
                                               class="w-14 h-7 text-center bg-pureBlack border rounded-lg text-xs font-bold focus:outline-none focus:border-amberGold <?= (int)$v['stock'] > 0 ? 'border-emeraldDeal/40 text-emeraldDeal' : 'border-red-500/40 text-red-400' ?>">
                                        <button type="button" onclick="stepStockInput(<?= $vid ?>, 1)" class="w-6 h-7 rounded-lg bg-pureBlack border border-pantherBorder text-zinc-300 hover:border-amberGold font-bold">+</button>
                                        <button type="button" onclick="setStockInput(<?= $vid ?>, 0)" title="Dejar en 0" class="px-1.5 h-7 rounded-lg bg-pureBlack border border-pantherBorder text-[10px] text-zinc-500 hover:text-red-400">0</button>
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 text-right space-x-1 whitespace-nowrap">
                                    <button type="button" onclick='editVariant(<?= json_encode($v, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2 py-1 rounded-lg bg-amberGold/15 text-amberBright font-bold hover:bg-amberGold hover:text-pureBlack">Editar</button>
                                    <a href="?c=Admin&a=variante_delete&id=<?= $vid ?>&producto_id=<?= (int)$producto['id'] ?>" onclick="return confirm('¿Eliminar esta variante?');" class="px-2 py-1 rounded-lg bg-red-500/15 text-red-400 font-bold hover:bg-red-500 hover:text-white">✕</a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="5" class="px-4 py-10 text-center text-zinc-500">Sin variantes todavía. Marcá varios talles en el Generador Rápido en Lote para crearlas en 1 clic.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($variantes)): ?>
                <div class="px-4 py-3 bg-pureBlack/50 border-t border-pantherBorder flex flex-wrap items-center justify-between gap-3">
                    <span class="text-[11px] text-zinc-400">Editá las cantidades arriba y guardá todas juntas en un solo clic.</span>
                    <button type="submit" class="px-4 py-2 rounded-full bg-emeraldDeal hover:bg-emerald-400 text-pureBlack font-bold text-xs uppercase tracking-wider transition">
                        Guardar Cambios de Stock
                    </button>
                </div>
            <?php endif; ?>
        </form>
    </div>

    <!-- Detector Color desde Imagen + Lote + Formulario Individual -->
    <div class="xl:col-span-5 space-y-5">
        <!-- Detector & Cuentagotas de Color desde Foto del Producto -->
        <div class="bg-pantherCard border border-amberGold/35 rounded-2xl p-4 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pantherBorder pb-2">
                <h3 class="font-brand font-bold italic text-sm text-amberBright uppercase">🎨 Color desde Imagen</h3>
                <div class="flex items-center gap-1.5">
                    <button type="button" id="var-eyedropper-btn" onclick="pickVariantColorScreen()" class="hidden px-2 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-200">💉 Cuentagotas</button>
                    <label class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold cursor-pointer text-[10px] font-bold text-amberBright">
                        Otra foto
                        <input type="file" id="var-color-file" accept="image/*" data-no-auto-opt="1" onchange="loadVariantColorFile(this)" class="hidden">
                    </label>
                </div>
            </div>

            <?php if (!empty($prodImages)): ?>
                <div id="var-img-thumbs" class="flex gap-1.5 overflow-x-auto pb-1">
                    <?php foreach ($prodImages as $idx => $imgItem): ?>
                        <button type="button" data-img-raw="<?= e($imgItem['raw']) ?>" onclick="selectVariantSourceImage('<?= e($imgItem['raw']) ?>', '<?= e($imgItem['url']) ?>')"
                            class="var-src-thumb w-11 h-11 rounded-lg overflow-hidden border <?= $idx === 0 ? 'border-amberGold' : 'border-pantherBorder opacity-70 hover:opacity-100' ?> hover:border-amberGold shrink-0 bg-pureBlack transition">
                            <img src="<?= e($imgItem['url']) ?>" class="w-full h-full object-contain">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="flex flex-wrap items-center justify-between gap-2 text-[10px]">
                <span class="text-zinc-400">Detectados (clic para aplicar al Lote y Variante):</span>
                <span id="var-picked-color-pill" class="hidden inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-pureBlack border border-amberGold/40 text-amberBright font-mono">
                    <span id="var-picked-dot" class="w-2.5 h-2.5 rounded-full border border-white/25"></span>
                    <span id="var-picked-text"></span>
                </span>
            </div>
            <div id="var-detected-swatches" class="flex flex-wrap gap-1.5"></div>

            <div id="var-canvas-wrap" class="hidden space-y-1">
                <p class="text-[10px] text-zinc-400">O tocá cualquier punto de la imagen para copiar ese tono exacto:</p>
                <canvas id="var-color-canvas" width="280" height="140" class="w-full rounded-xl border border-pantherBorder cursor-crosshair bg-pureBlack"></canvas>
            </div>
        </div>

        <!-- Generador Rápido en Lote -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
                <h3 class="font-brand font-bold italic text-base text-emeraldDeal uppercase">⚡ Generador Rápido en Lote</h3>
                <div class="flex gap-1.5">
                    <button type="button" onclick="toggleBatchSizes(true)" class="px-2 py-0.5 rounded bg-emeraldDeal/15 text-emeraldDeal text-[10px] font-bold">Todos</button>
                    <button type="button" onclick="toggleBatchSizes(false)" class="px-2 py-0.5 rounded bg-pureBlack border border-pantherBorder text-zinc-400 text-[10px] font-bold">Limpiar</button>
                </div>
            </div>
            <p class="text-[11px] text-zinc-400">Elegí color, modo de stock y tildá múltiples talles para generarlos juntos.</p>

            <form action="?c=Admin&a=variante_save" method="POST" enctype="multipart/form-data" class="space-y-3">
                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                <input type="hidden" name="batch_mode" value="1">
                <input type="hidden" name="color_imagen_url" id="batch-color-img-url" value="<?= e($prodImages[0]['raw'] ?? '') ?>">

                <?php if (!empty($colores)): ?>
                    <select name="color_id" id="batch-color-id" onchange="toggleBatchCustomColor(this)" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
                        <?php foreach ($colores as $c): ?>
                            <option value="<?= (int)$c['id'] ?>" data-nombre="<?= e($c['nombre']) ?>" data-hex="<?= e($c['hex_color']) ?>"><?= e($c['nombre']) ?> (<?= e($c['hex_color']) ?>)</option>
                        <?php endforeach; ?>
                        <option value="">Otro color personalizado...</option>
                    </select>
                    <div id="batch-custom-color" class="hidden grid grid-cols-3 gap-2">
                        <input type="text" name="color_nombre" id="batch-color-nombre" value="Negro" placeholder="Color" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <input type="color" name="color_hex" id="batch-color-hex" value="#111115" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="color_nombre" id="batch-color-nombre" value="Negro" required placeholder="Color" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <input type="color" name="color_hex" id="batch-color-hex" value="#111115" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                    </div>
                <?php endif; ?>

                <div class="p-2.5 rounded-xl bg-pureBlack border border-pantherBorder space-y-1.5 text-[10px]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold uppercase text-zinc-400">Foto para este color</span>
                        <button type="button" onclick="clearColorImageBinding('batch')" class="text-zinc-500 hover:text-red-400">Sin foto</button>
                    </div>
                    <div class="flex items-center gap-2 overflow-x-auto">
                        <img id="batch-img-preview" src="<?= e($prodImages[0]['url'] ?? '') ?>" class="<?= empty($prodImages[0]['url']) ? 'hidden' : '' ?> w-9 h-9 rounded-lg object-contain border border-amberGold/50 bg-pantherCard shrink-0">
                        <div class="flex gap-1 shrink-0">
                            <?php foreach ($prodImages as $imgItem): ?>
                                <button type="button" onclick="setBoundColorImage('batch', '<?= e($imgItem['raw']) ?>', '<?= e($imgItem['url']) ?>')" class="w-7 h-7 rounded border border-pantherBorder hover:border-amberGold overflow-hidden bg-pantherCard">
                                    <img src="<?= e($imgItem['url']) ?>" class="w-full h-full object-contain">
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <label class="ml-auto px-2 py-1 rounded bg-pantherCard border border-pantherBorder hover:border-amberGold cursor-pointer text-amberBright font-bold shrink-0">
                            Subir
                            <input type="file" name="color_imagen_file" accept="image/*" class="hidden">
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-4 gap-1.5">
                    <?php foreach ($suggestedSizes as $s): ?>
                        <label title="<?= e($sizeInfoMap[$s] ?? ('Talle ' . $s)) ?>" class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg bg-pureBlack border border-pantherBorder hover:border-emeraldDeal text-xs font-bold text-zinc-200 cursor-pointer">
                            <input type="checkbox" name="talles_lote[]" value="<?= e($s) ?>" class="batch-size-cb accent-[#10B981]">
                            <span><?= e($s) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <input type="number" name="stock" value="5" min="0" placeholder="Stock" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white font-bold">
                    <select name="stock_mode" class="bg-pureBlack border border-pantherBorder rounded-xl px-2 py-2 text-[11px] text-zinc-200">
                        <option value="set">Fijar stock</option>
                        <option value="add">Sumar al actual</option>
                    </select>
                    <input type="text" name="sku" placeholder="Prefijo SKU" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono text-white">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-full bg-emeraldDeal hover:bg-emerald-400 text-pureBlack font-bold text-xs uppercase tracking-wider transition">Generar / Actualizar Lote</button>
            </form>
        </div>

        <!-- Form Individual / Edición -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
                <h3 id="var-form-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Agregar Variante</h3>
                <button type="button" id="var-cancel-btn" onclick="resetVarForm()" class="hidden text-xs text-zinc-400 hover:text-white">Cancelar edición</button>
            </div>

            <form action="?c=Admin&a=variante_save" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                <input type="hidden" name="id" id="var-id" value="0">
                <input type="hidden" name="color_imagen_url" id="var-color-img-url" value="<?= e($prodImages[0]['raw'] ?? '') ?>">

                <div>
                    <div class="flex justify-between mb-1">
                        <label class="text-[10px] font-bold uppercase text-zinc-400">Color</label>
                        <a href="?c=Admin&a=taxonomias#colores" class="text-[10px] text-amberBright hover:underline">+ Colores</a>
                    </div>
                    <?php if (!empty($colores)): ?>
                        <select name="color_id" id="var-color-id" onchange="syncVarColorSelect(this)" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                            <?php foreach ($colores as $c): ?>
                                <option value="<?= (int)$c['id'] ?>" data-nombre="<?= e($c['nombre']) ?>" data-hex="<?= e($c['hex_color']) ?>"><?= e($c['nombre']) ?> (<?= e($c['hex_color']) ?>)</option>
                            <?php endforeach; ?>
                            <option value="">Otro color personalizado...</option>
                        </select>
                        <div id="custom-color-fields" class="hidden grid grid-cols-2 gap-2 mt-2">
                            <input type="text" name="color_nombre" id="var-color-nombre" value="<?= e($colores[0]['nombre'] ?? 'Negro') ?>" placeholder="Nombre color" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                            <input type="color" name="color_hex" id="var-color-hex" value="<?= e($colores[0]['hex_color'] ?? '#111115') ?>" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-3 gap-2">
                            <input type="text" name="color_nombre" id="var-color-nombre" value="Negro" required placeholder="Ej: Negro" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                            <input type="color" name="color_hex" id="var-color-hex" value="#111115" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Talle *</label>
                        <input type="text" name="talle" id="var-talle" required placeholder="<?= ($producto['tipo'] ?? '') === 'ropa' ? 'M, L, XL...' : '40, 41, 42...' ?>"
                               class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Stock *</label>
                        <input type="number" name="stock" id="var-stock" min="0" value="10" required
                               class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] text-zinc-400 uppercase font-bold">Talles rápidos (Guía Oficial)</span>
                    <a href="?c=Admin&a=ayuda#talles" target="_blank" class="text-[10px] text-amberBright hover:underline">✎ Editar Guía</a>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <?php foreach ($suggestedSizes as $s): ?>
                        <button type="button" title="<?= e($sizeInfoMap[$s] ?? ('Talle ' . $s)) ?>" onclick="document.getElementById('var-talle').value='<?= e($s) ?>'" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-300"><?= e($s) ?></button>
                    <?php endforeach; ?>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">SKU (Opcional)</label>
                    <input type="text" name="sku" id="var-sku" placeholder="Ej: PRED-FG-41-NEG"
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-amberGold">
                </div>

                <div class="p-2.5 rounded-xl bg-pureBlack border border-pantherBorder space-y-1.5 text-[10px]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold uppercase text-zinc-400">Foto del color (opcional)</span>
                        <button type="button" onclick="clearColorImageBinding('var')" class="text-zinc-500 hover:text-red-400">Sin foto</button>
                    </div>
                    <div class="flex items-center gap-2 overflow-x-auto">
                        <img id="var-img-preview" src="<?= e($prodImages[0]['url'] ?? '') ?>" class="<?= empty($prodImages[0]['url']) ? 'hidden' : '' ?> w-9 h-9 rounded-lg object-contain border border-amberGold/50 bg-pantherCard shrink-0">
                        <div class="flex gap-1 shrink-0">
                            <?php foreach ($prodImages as $imgItem): ?>
                                <button type="button" onclick="setBoundColorImage('var', '<?= e($imgItem['raw']) ?>', '<?= e($imgItem['url']) ?>')" class="w-7 h-7 rounded border border-pantherBorder hover:border-amberGold overflow-hidden bg-pantherCard">
                                    <img src="<?= e($imgItem['url']) ?>" class="w-full h-full object-contain">
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <label class="ml-auto px-2 py-1 rounded bg-pantherCard border border-pantherBorder hover:border-amberGold cursor-pointer text-amberBright font-bold shrink-0">
                            Subir
                            <input type="file" name="color_imagen_file" accept="image/*" class="hidden">
                        </label>
                    </div>
                    <label class="flex items-center gap-1.5 text-zinc-400 cursor-pointer pt-0.5">
                        <input type="checkbox" name="sync_color_img" value="1" checked class="accent-[#F5A623]">
                        <span>Aplicar foto a todos los talles de este color</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-wider">Guardar Variante</button>
            </form>
        </div>
    </div>
</div>

<script>
    function stepStockInput(id, delta) {
        const inp = document.getElementById('var-row-stock-' + id);
        if (!inp) return;
        const next = Math.max(0, Number(inp.value || 0) + delta);
        inp.value = next;
        inp.classList.add('border-amberGold');
    }

    function setStockInput(id, val) {
        const inp = document.getElementById('var-row-stock-' + id);
        if (!inp) return;
        inp.value = Math.max(0, Number(val || 0));
        inp.classList.add('border-amberGold');
    }

    function toggleBatchSizes(checked) {
        document.querySelectorAll('.batch-size-cb').forEach(cb => { cb.checked = checked; });
    }

    function toggleBatchCustomColor(sel) {
        const box = document.getElementById('batch-custom-color');
        if (!box) return;
        box.classList.toggle('hidden', !!sel.value);
    }

    function syncVarColorSelect(sel) {
        const opt = (sel.selectedIndex >= 0) ? sel.options[sel.selectedIndex] : null;
        const customBox = document.getElementById('custom-color-fields');
        if (!sel.value || !opt) {
            if (customBox) customBox.classList.remove('hidden');
        } else {
            if (customBox) customBox.classList.add('hidden');
            document.getElementById('var-color-nombre').value = opt.dataset.nombre || '';
            const norm = (window.BagColorDetector ? BagColorDetector.normalizeHexInput(opt.dataset.hex) : '') || '#111115';
            document.getElementById('var-color-hex').value = norm.toLowerCase();
        }
    }

    function editVariant(v) {
        document.getElementById('var-form-title').textContent = 'Editar Variante #' + v.id;
        document.getElementById('var-cancel-btn').classList.remove('hidden');
        document.getElementById('var-id').value = v.id;
        document.getElementById('var-talle').value = v.talle;
        document.getElementById('var-stock').value = v.stock;
        document.getElementById('var-sku').value = v.sku || '';
        const normHex = (window.BagColorDetector ? BagColorDetector.normalizeHexInput(v.color_hex) : '') || '#111115';
        const colSel = document.getElementById('var-color-id');
        if (colSel) {
            const hasOption = v.color_id && Array.from(colSel.options).some(o => String(o.value) === String(v.color_id));
            if (hasOption) {
                colSel.value = String(v.color_id);
                syncVarColorSelect(colSel);
            } else {
                colSel.value = '';
                syncVarColorSelect(colSel);
                document.getElementById('var-color-nombre').value = v.color_nombre || 'Negro';
                document.getElementById('var-color-hex').value = normHex.toLowerCase();
            }
        } else {
            document.getElementById('var-color-nombre').value = v.color_nombre || 'Negro';
            document.getElementById('var-color-hex').value = normHex.toLowerCase();
        }
        if (v.imagen_url) {
            setBoundColorImage('var', v.imagen_url, VAR_RAW_TO_URL[v.imagen_url] || v.imagen_url);
        } else {
            clearColorImageBinding('var');
        }
        document.getElementById('var-form-title').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetVarForm() {
        document.getElementById('var-form-title').textContent = 'Agregar Variante';
        document.getElementById('var-cancel-btn').classList.add('hidden');
        document.getElementById('var-id').value = '0';
        document.getElementById('var-talle').value = '';
        document.getElementById('var-stock').value = '10';
        document.getElementById('var-sku').value = '';
        const colSel = document.getElementById('var-color-id');
        if (colSel && colSel.options.length) {
            colSel.selectedIndex = 0;
            syncVarColorSelect(colSel);
        }
        if (VAR_COLOR_IMAGES.length) {
            setBoundColorImage('var', VAR_COLOR_IMAGES[0].raw, VAR_COLOR_IMAGES[0].url);
        } else {
            clearColorImageBinding('var');
        }
    }

    const VAR_COLOR_IMAGES = <?= json_encode($prodImages, JSON_UNESCAPED_SLASHES) ?>;
    const VAR_RAW_TO_URL = Object.fromEntries(VAR_COLOR_IMAGES.map(x => [x.raw, x.url]));

    function setBoundColorImage(target, rawVal, dispVal) {
        const inp = document.getElementById(target + '-color-img-url');
        const img = document.getElementById(target + '-img-preview');
        if (inp) inp.value = rawVal || '';
        if (img) {
            if (dispVal) {
                img.src = dispVal;
                img.classList.remove('hidden');
            } else {
                img.src = '';
                img.classList.add('hidden');
            }
        }
    }

    function clearColorImageBinding(target) {
        setBoundColorImage(target, '', '');
    }

    function selectVariantSourceImage(rawVal, dispVal) {
        setBoundColorImage('batch', rawVal, dispVal);
        setBoundColorImage('var', rawVal, dispVal);
        document.querySelectorAll('#var-img-thumbs .var-src-thumb').forEach((btn) => {
            const active = btn.dataset.imgRaw === rawVal;
            btn.className = `var-src-thumb w-11 h-11 rounded-lg overflow-hidden border ${active ? 'border-amberGold' : 'border-pantherBorder opacity-70 hover:opacity-100'} hover:border-amberGold shrink-0 bg-pureBlack transition`;
        });
        analyzeVariantImage(dispVal);
    }

    function applyVariantDetectedColor(col) {
        if (!col || !col.hex) return;
        const hex = col.hex.toUpperCase();
        const name = col.nameEs || 'Personalizado';

        const pill = document.getElementById('var-picked-color-pill');
        if (pill) {
            pill.classList.remove('hidden');
            document.getElementById('var-picked-dot').style.backgroundColor = hex;
            document.getElementById('var-picked-text').textContent = `${name} · ${hex}`;
        }

        const batchSel = document.getElementById('batch-color-id');
        if (batchSel) {
            batchSel.value = '';
            toggleBatchCustomColor(batchSel);
        }
        const bNom = document.getElementById('batch-color-nombre');
        const bHex = document.getElementById('batch-color-hex');
        if (bNom) bNom.value = name;
        if (bHex) bHex.value = hex;

        const varSel = document.getElementById('var-color-id');
        if (varSel) {
            varSel.value = '';
            syncVarColorSelect(varSel);
        }
        const vNom = document.getElementById('var-color-nombre');
        const vHex = document.getElementById('var-color-hex');
        if (vNom) vNom.value = name;
        if (vHex) vHex.value = hex;
    }

    async function analyzeVariantImage(src) {
        if (!src || !window.BagColorDetector) return;
        const box = document.getElementById('var-detected-swatches');
        box.innerHTML = '<span class="text-[10px] text-amberBright">Detectando colores de la foto...</span>';
        try {
            const wrap = document.getElementById('var-canvas-wrap');
            const canvas = document.getElementById('var-color-canvas');
            wrap.classList.remove('hidden');
            const [palette] = await Promise.all([
                BagColorDetector.extractPalette(src, { maxColors: 6 }),
                BagColorDetector.drawPickerCanvas(canvas, src),
            ]);
            BagColorDetector.renderPaletteButtons(box, palette, applyVariantDetectedColor);
        } catch (err) {
            box.innerHTML = '<span class="text-[10px] text-red-400">No se pudo leer la imagen.</span>';
        }
    }

    function loadVariantColorFile(input) {
        const file = input.files && input.files[0];
        if (file) analyzeVariantImage(file);
    }

    async function pickVariantColorScreen() {
        if (!window.BagColorDetector) return;
        try {
            const col = await BagColorDetector.pickWithEyeDropper();
            if (col) applyVariantDetectedColor(col);
        } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.EyeDropper === 'function') {
            document.getElementById('var-eyedropper-btn')?.classList.remove('hidden');
        }
        const canvas = document.getElementById('var-color-canvas');
        if (canvas) {
            canvas.addEventListener('click', (evt) => {
                if (!window.BagColorDetector) return;
                const picked = BagColorDetector.sampleCanvasAtEvent(canvas, evt);
                if (picked) applyVariantDetectedColor(picked);
            });
        }
        if (VAR_COLOR_IMAGES && VAR_COLOR_IMAGES.length) {
            analyzeVariantImage(VAR_COLOR_IMAGES[0].url);
        } else {
            const box = document.getElementById('var-detected-swatches');
            if (box) box.innerHTML = '<span class="text-[10px] text-zinc-500">Subí una foto arriba para autodetectar colores.</span>';
        }
    });
</script>
