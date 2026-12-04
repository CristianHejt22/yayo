<?php
$suggestedSizes = ($producto['tipo'] ?? 'botines') === 'ropa'
    ? ['S', 'M', 'L', 'XL', 'XXL', 'Único']
    : ['38', '39', '40', '41', '42', '43', '44', '45'];
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Inventario por Talles y Colores</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase"><?= e($producto['nombre']) ?></h2>
    </div>
    <div class="flex gap-2">
        <a href="?c=Admin&a=producto_edit&id=<?= (int)$producto['id'] ?>" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-semibold text-amberBright">Editar Ficha</a>
        <a href="?c=Admin&a=productos" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder text-xs font-semibold text-zinc-300 hover:text-white">← Catálogo</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Lista de Variantes -->
    <div class="lg:col-span-7 bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-pantherBorder flex items-center justify-between">
            <h3 class="font-brand font-bold italic text-lg text-white uppercase">Variantes Registradas (<?= count($variantes) ?>)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-4 py-3">Color</th>
                        <th class="px-4 py-3">Talle</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Stock</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pantherBorder">
                    <?php if (!empty($variantes)): foreach ($variantes as $v): ?>
                        <tr class="hover:bg-pantherSurface/40">
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-2">
                                    <span class="w-3.5 h-3.5 rounded-full border border-white/25" style="background: <?= e($v['color_hex']) ?>"></span>
                                    <span class="font-medium text-white"><?= e($v['color_nombre']) ?></span>
                                </span>
                            </td>
                            <td class="px-4 py-3 font-bold text-amberBright"><?= e($v['talle']) ?></td>
                            <td class="px-4 py-3 font-mono text-zinc-400"><?= e($v['sku'] ?: '-') ?></td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full font-bold text-[10px] <?= (int)$v['stock'] > 0 ? 'bg-emeraldDeal/20 text-emeraldDeal' : 'bg-red-500/20 text-red-400' ?>">
                                    <?= (int)$v['stock'] ?> u.
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1.5">
                                <button type="button" onclick='editVariant(<?= json_encode($v, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="px-2.5 py-1 rounded-lg bg-amberGold/15 text-amberBright font-bold hover:bg-amberGold hover:text-pureBlack">Editar</button>
                                <a href="?c=Admin&a=variante_delete&id=<?= (int)$v['id'] ?>&producto_id=<?= (int)$producto['id'] ?>" onclick="return confirm('¿Eliminar esta variante?');" class="px-2.5 py-1 rounded-lg bg-red-500/15 text-red-400 font-bold hover:bg-red-500 hover:text-white">✕</a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-zinc-500">Sin variantes todavía. Agregá talles y colores usando el formulario de la derecha.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Formulario Individual + Generador en Lote -->
    <div class="lg:col-span-5 space-y-5">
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

        <!-- Generador Rápido en Lote -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5">
            <h3 class="font-brand font-bold italic text-base text-emeraldDeal uppercase border-b border-pantherBorder pb-2">⚡ Generador Rápido en Lote</h3>
            <p class="text-[11px] text-zinc-400">Elegí un color y marcá varios talles para crear todas las variantes juntas con el mismo stock inicial.</p>

            <form action="?c=Admin&a=variante_save" method="POST" class="space-y-3">
                <input type="hidden" name="producto_id" value="<?= (int)$producto['id'] ?>">
                <input type="hidden" name="batch_mode" value="1">

                <?php if (!empty($colores)): ?>
                    <select name="color_id" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <?php foreach ($colores as $c): ?>
                            <option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="color_nombre" value="Negro" required placeholder="Color" class="col-span-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <input type="color" name="color_hex" value="#111115" class="w-full h-9 bg-pureBlack border border-pantherBorder rounded-xl p-1">
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-4 gap-1.5">
                    <?php foreach ($suggestedSizes as $s): ?>
                        <label class="flex items-center justify-center gap-1.5 py-1.5 rounded-lg bg-pureBlack border border-pantherBorder text-xs font-bold text-zinc-200 cursor-pointer">
                            <input type="checkbox" name="talles_lote[]" value="<?= e($s) ?>" class="accent-[#10B981]">
                            <span><?= e($s) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="stock" value="5" min="0" placeholder="Stock c/u" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    <input type="text" name="sku" placeholder="Prefijo SKU (ej: PRED)" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono text-white">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-full bg-emeraldDeal hover:bg-emerald-400 text-pureBlack font-bold text-xs uppercase tracking-wider">Generar Lote</button>
            </form>
        </div>
    </div>
</div>

<script>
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
        window.scrollTo({ top: 0, behavior: 'smooth' });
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
