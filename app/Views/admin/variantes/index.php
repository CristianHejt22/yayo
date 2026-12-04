<?php
$suggestedSizes = ($producto['tipo'] ?? 'botines') === 'ropa'
    ? ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Único']
    : ['38', '39', '40', '41', '42', '43', '44', '45'];
$totalUnits = 0;
foreach ($variantes as $v) {
    $totalUnits += max(0, (int)$v['stock']);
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

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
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
                                    <span class="inline-flex items-center gap-1.5">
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
                                    <button type="button" onclick='editVariant(<?= json_encode($v, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="px-2 py-1 rounded-lg bg-amberGold/15 text-amberBright font-bold hover:bg-amberGold hover:text-pureBlack">Editar</button>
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

    <!-- Generador Rápido en Lote + Formulario Individual -->
    <div class="xl:col-span-5 space-y-5">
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

            <form action="?c=Admin&a=variante_save" method="POST" class="space-y-3">
                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                <input type="hidden" name="batch_mode" value="1">

                <?php if (!empty($colores)): ?>
                    <select name="color_id" onchange="toggleBatchCustomColor(this)" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
                        <?php foreach ($colores as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?> (<?= e($c['hex_color']) ?>)</option>
                        <?php endforeach; ?>
                        <option value="">Otro color personalizado...</option>
                    </select>
                    <div id="batch-custom-color" class="hidden grid grid-cols-3 gap-2">
                        <input type="text" name="color_nombre" value="Negro" placeholder="Color" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <input type="color" name="color_hex" value="#111115" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="color_nombre" value="Negro" required placeholder="Color" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <input type="color" name="color_hex" value="#111115" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-4 gap-1.5">
                    <?php foreach ($suggestedSizes as $s): ?>
                        <label class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg bg-pureBlack border border-pantherBorder hover:border-emeraldDeal text-xs font-bold text-zinc-200 cursor-pointer">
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

            <form action="?c=Admin&a=variante_save" method="POST" class="space-y-3.5">
                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                <input type="hidden" name="id" id="var-id" value="0">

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

                <div class="flex flex-wrap gap-1.5">
                    <?php foreach ($suggestedSizes as $s): ?>
                        <button type="button" onclick="document.getElementById('var-talle').value='<?= e($s) ?>'" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-300"><?= e($s) ?></button>
                    <?php endforeach; ?>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">SKU (Opcional)</label>
                    <input type="text" name="sku" id="var-sku" placeholder="Ej: PRED-FG-41-NEG"
                           class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-amberGold">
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
        const opt = sel.options[sel.selectedIndex];
        const customBox = document.getElementById('custom-color-fields');
        if (!sel.value) {
            customBox.classList.remove('hidden');
        } else {
            customBox.classList.add('hidden');
            document.getElementById('var-color-nombre').value = opt.dataset.nombre || '';
            document.getElementById('var-color-hex').value = opt.dataset.hex || '#111115';
        }
    }

    function editVariant(v) {
        document.getElementById('var-form-title').textContent = 'Editar Variante #' + v.id;
        document.getElementById('var-cancel-btn').classList.remove('hidden');
        document.getElementById('var-id').value = v.id;
        document.getElementById('var-talle').value = v.talle;
        document.getElementById('var-stock').value = v.stock;
        document.getElementById('var-sku').value = v.sku || '';
        const colSel = document.getElementById('var-color-id');
        if (colSel) {
            if (v.color_id) {
                colSel.value = v.color_id;
                syncVarColorSelect(colSel);
            } else {
                colSel.value = '';
                syncVarColorSelect(colSel);
                document.getElementById('var-color-nombre').value = v.color_nombre;
                document.getElementById('var-color-hex').value = v.color_hex;
            }
        } else {
            document.getElementById('var-color-nombre').value = v.color_nombre;
            document.getElementById('var-color-hex').value = v.color_hex;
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
    }
</script>
