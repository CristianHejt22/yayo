<?php
$maxOrdBotines = 0;
foreach ($tallesBotines as $tb) {
    $maxOrdBotines = max($maxOrdBotines, (int)($tb['orden'] ?? 0));
}
$maxOrdRopa = 0;
foreach ($tallesRopa as $tr) {
    $maxOrdRopa = max($maxOrdRopa, (int)($tr['orden'] ?? 0));
}
?>
<div class="space-y-8">
    <?php if (empty($tallesBotines) || empty($tallesRopa) || empty($faqs)): ?>
        <div class="bg-amberGold/10 border border-amberGold/40 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">Asistente Rápido de Atención</p>
                <h2 class="font-brand font-bold italic text-lg text-white uppercase">Falta información visible para clientes</h2>
                <p class="text-xs text-zinc-300 mt-0.5">Cargá en 1 clic la Guía de Talles Oficial (Botines & Ropa), las 6 Preguntas Frecuentes (Envíos, Cambios, Pagos, Garantía, Talles, Tracking) y anuncios recomendados.</p>
            </div>
            <form action="?c=Admin&a=ayuda_seed" method="POST">
                <button type="submit" class="px-5 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-wider whitespace-nowrap transition">
                    ⚡ Cargar Info Base Clientes
                </button>
            </form>
        </div>
    <?php endif; ?>

    <!-- 1. GUÍA DE TALLES DUAL -->
    <section id="talles" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-5">
        <div class="border-b border-pantherBorder pb-3 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase">Guía de Talles Oficial (Botines & Ropa)</h2>
                <p class="text-xs text-zinc-400">Alimenta la tienda y también aparece automáticamente al crear nuevos productos y variantes.</p>
            </div>
            <a href="?c=Admin&a=producto_create" class="px-3.5 py-1.5 rounded-full bg-pureBlack border border-amberGold/40 hover:bg-amberGold hover:text-pureBlack text-amberBright text-[11px] font-bold uppercase transition">+ Crear Producto →</a>
        </div>

        <div class="flex items-center justify-between gap-2">
            <span id="gt-mode-label" class="text-[11px] font-bold uppercase tracking-wider text-zinc-400">Agregar fila a Guía de Talles</span>
            <button type="button" id="gt-cancel-btn" onclick="resetGuiaTalle()" class="hidden text-xs font-semibold text-amberBright hover:underline">Cancelar edición</button>
        </div>

        <form action="?c=Admin&a=guia_talle_save" method="POST" class="bg-pureBlack border border-pantherBorder rounded-2xl p-4 space-y-3">
            <input type="hidden" name="id" id="gt-id" value="0">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 items-end">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Tipo</label>
                    <select name="tipo" id="gt-tipo" onchange="syncGuiaTallePlaceholders(this.value)" class="w-full h-9 bg-pantherCard border border-pantherBorder rounded-xl px-2.5 text-xs text-white focus:outline-none focus:border-amberGold">
                        <option value="botines">Botines (AR/CM)</option>
                        <option value="ropa">Ropa Deportiva</option>
                    </select>
                </div>
                <div><label id="gt-l1" class="block text-[10px] uppercase text-zinc-400 mb-1">Col 1 (AR)</label><input type="text" name="col1" id="gt-col1" required placeholder="40" class="w-full h-9 bg-pantherCard border border-pantherBorder rounded-xl px-2.5 text-xs text-white focus:outline-none focus:border-amberGold"></div>
                <div><label id="gt-l2" class="block text-[10px] uppercase text-zinc-400 mb-1">Col 2 (US)</label><input type="text" name="col2" id="gt-col2" required placeholder="8" class="w-full h-9 bg-pantherCard border border-pantherBorder rounded-xl px-2.5 text-xs text-white focus:outline-none focus:border-amberGold"></div>
                <div><label id="gt-l3" class="block text-[10px] uppercase text-zinc-400 mb-1">Col 3 (EUR)</label><input type="text" name="col3" id="gt-col3" required placeholder="41" class="w-full h-9 bg-pantherCard border border-pantherBorder rounded-xl px-2.5 text-xs text-white focus:outline-none focus:border-amberGold"></div>
                <div><label id="gt-l4" class="block text-[10px] uppercase text-zinc-400 mb-1">Col 4 (CM)</label><input type="text" name="col4" id="gt-col4" required placeholder="26.0 cm" class="w-full h-9 bg-pantherCard border border-pantherBorder rounded-xl px-2.5 text-xs text-white focus:outline-none focus:border-amberGold"></div>
                <div><label class="block text-[10px] uppercase text-zinc-400 mb-1">Orden</label><input type="number" name="orden" id="gt-orden" value="<?= $maxOrdBotines + 1 ?>" class="w-full h-9 bg-pantherCard border border-pantherBorder rounded-xl px-2.5 text-xs text-white focus:outline-none focus:border-amberGold"></div>
            </div>
            <div class="flex justify-end gap-2">
                <button type="submit" id="gt-submit-btn" class="px-5 py-2 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase transition">+ Agregar / Guardar</button>
            </div>
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs items-start">
            <div class="bg-pureBlack border border-pantherBorder rounded-2xl p-4 overflow-x-auto">
                <h3 class="font-bold text-amberBright uppercase mb-3">Botines (AR / US / EUR / CM)</h3>
                <?php if (!empty($tallesBotines)): ?>
                    <table class="w-full text-center border-collapse">
                        <thead>
                            <tr class="text-[10px] uppercase tracking-wider text-zinc-400 border-b border-pantherBorder">
                                <th class="py-2 px-1">AR</th>
                                <th class="py-2 px-1">US</th>
                                <th class="py-2 px-1">EUR</th>
                                <th class="py-2 px-1">CM</th>
                                <th class="py-2 px-1">Ord.</th>
                                <th class="py-2 px-1 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-pantherBorder/60">
                            <?php foreach ($tallesBotines as $tb): ?>
                                <tr class="hover:bg-pantherCard/50">
                                    <td class="py-2 px-1 font-bold text-white"><?= e($tb['col1']) ?></td>
                                    <td class="py-2 px-1 text-zinc-300"><?= e($tb['col2']) ?></td>
                                    <td class="py-2 px-1 text-zinc-300"><?= e($tb['col3']) ?></td>
                                    <td class="py-2 px-1 text-amberBright font-semibold whitespace-nowrap"><?= e($tb['col4']) ?></td>
                                    <td class="py-2 px-1 text-zinc-500"><?= (int)$tb['orden'] ?></td>
                                    <td class="py-2 px-1 text-right whitespace-nowrap space-x-2">
                                        <button type="button" onclick='editGuiaTalle(<?= json_encode($tb, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="text-amberBright hover:underline font-bold">Editar</button>
                                        <a href="?c=Admin&a=guia_talle_delete&id=<?= (int)$tb['id'] ?>" onclick="return confirm('¿Eliminar fila de talles?');" class="text-red-400 hover:underline font-bold">✕</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-zinc-500 text-center py-4">Sin filas de botines.</p>
                <?php endif; ?>
            </div>

            <div class="bg-pureBlack border border-pantherBorder rounded-2xl p-4 overflow-x-auto">
                <h3 class="font-bold text-mpBlue uppercase mb-3">Ropa Deportiva (Talle / Pecho / Cintura / Largo)</h3>
                <?php if (!empty($tallesRopa)): ?>
                    <table class="w-full text-center border-collapse">
                        <thead>
                            <tr class="text-[10px] uppercase tracking-wider text-zinc-400 border-b border-pantherBorder">
                                <th class="py-2 px-1">Talle</th>
                                <th class="py-2 px-1">Pecho</th>
                                <th class="py-2 px-1">Cintura</th>
                                <th class="py-2 px-1">Largo</th>
                                <th class="py-2 px-1">Ord.</th>
                                <th class="py-2 px-1 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-pantherBorder/60">
                            <?php foreach ($tallesRopa as $tr): ?>
                                <tr class="hover:bg-pantherCard/50">
                                    <td class="py-2 px-1 font-bold text-white"><?= e($tr['col1']) ?></td>
                                    <td class="py-2 px-1 text-zinc-300 whitespace-nowrap"><?= e($tr['col2']) ?></td>
                                    <td class="py-2 px-1 text-zinc-300 whitespace-nowrap"><?= e($tr['col3']) ?></td>
                                    <td class="py-2 px-1 text-amberBright font-semibold whitespace-nowrap"><?= e($tr['col4']) ?></td>
                                    <td class="py-2 px-1 text-zinc-500"><?= (int)$tr['orden'] ?></td>
                                    <td class="py-2 px-1 text-right whitespace-nowrap space-x-2">
                                        <button type="button" onclick='editGuiaTalle(<?= json_encode($tr, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="text-amberBright hover:underline font-bold">Editar</button>
                                        <a href="?c=Admin&a=guia_talle_delete&id=<?= (int)$tr['id'] ?>" onclick="return confirm('¿Eliminar fila de talles?');" class="text-red-400 hover:underline font-bold">✕</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-zinc-500 text-center py-4">Sin filas de ropa deportiva.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 2. FAQS & GARANTÍA -->
    <section id="faqs" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3">
            <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase">Preguntas Frecuentes, Cambios & Garantía</h2>
            <?php if (!empty($faqs)): foreach ($faqs as $f): ?>
                <div class="p-4 rounded-2xl bg-pureBlack border border-pantherBorder flex items-start justify-between gap-3 text-xs">
                    <div>
                        <p class="font-bold text-white text-sm"><?= e($f['icono']) ?> <?= e($f['pregunta']) ?></p>
                        <p class="text-zinc-400 mt-1 leading-relaxed"><?= e($f['respuesta']) ?></p>
                    </div>
                    <div class="flex gap-1.5 shrink-0">
                        <button type="button" onclick='editFaq(<?= json_encode($f, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2.5 py-1 rounded bg-amberGold/15 text-amberBright font-bold">Editar</button>
                        <a href="?c=Admin&a=faq_delete&id=<?= (int)$f['id'] ?>" onclick="return confirm('¿Eliminar FAQ?');" class="px-2.5 py-1 rounded bg-red-500/15 text-red-400 font-bold">✕</a>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <p class="py-8 text-center text-xs text-zinc-500">No hay preguntas frecuentes cargadas.</p>
            <?php endif; ?>
        </div>

        <form action="?c=Admin&a=faq_save" method="POST" class="lg:col-span-5 bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5 h-fit">
            <input type="hidden" name="id" id="fq-id" value="0">
            <div class="flex items-center justify-between gap-2 border-b border-pantherBorder pb-2">
                <h3 id="fq-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Nueva Pregunta / Garantía</h3>
                <button type="button" id="fq-cancel-btn" onclick="resetFaq()" class="hidden text-xs font-semibold text-zinc-400 hover:text-amberBright">Cancelar edición</button>
            </div>

            <div class="grid grid-cols-4 gap-2">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Icono</label>
                    <input type="text" name="icono" id="fq-ico" value="🔄" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
                <div class="col-span-3">
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Título / Pregunta *</label>
                    <input type="text" name="pregunta" id="fq-preg" required placeholder="Ej: Primer cambio de talle GRATIS" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Respuesta *</label>
                <textarea name="respuesta" id="fq-resp" rows="3" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white"></textarea>
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-xs text-zinc-300"><input type="checkbox" name="activo" id="fq-act" value="1" checked class="accent-[#F5A623]"> Visible</label>
                <input type="number" name="orden" id="fq-ord" value="0" class="w-20 bg-pureBlack border border-pantherBorder rounded-xl px-2.5 py-1.5 text-xs text-white" placeholder="Orden">
            </div>
            <button type="submit" id="fq-submit-btn" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Guardar FAQ</button>
        </form>
    </section>
</div>

<script>
    const NEXT_TALLE_ORDEN = {
        botines: <?= (int)($maxOrdBotines + 1) ?>,
        ropa: <?= (int)($maxOrdRopa + 1) ?>
    };

    function syncGuiaTallePlaceholders(tipo) {
        const isRopa = tipo === 'ropa';
        document.getElementById('gt-l1').textContent = isRopa ? 'Col 1 (Talle)' : 'Col 1 (AR)';
        document.getElementById('gt-l2').textContent = isRopa ? 'Col 2 (Pecho)' : 'Col 2 (US)';
        document.getElementById('gt-l3').textContent = isRopa ? 'Col 3 (Cint.)' : 'Col 3 (EUR)';
        document.getElementById('gt-l4').textContent = isRopa ? 'Col 4 (Largo)' : 'Col 4 (CM)';
        document.getElementById('gt-col1').placeholder = isRopa ? 'M' : '40';
        document.getElementById('gt-col2').placeholder = isRopa ? '98-103 cm' : '8';
        document.getElementById('gt-col3').placeholder = isRopa ? '82-87 cm' : '41';
        document.getElementById('gt-col4').placeholder = isRopa ? '71 cm' : '26.0 cm';
        if (Number(document.getElementById('gt-id').value || 0) === 0) {
            document.getElementById('gt-orden').value = isRopa ? NEXT_TALLE_ORDEN.ropa : NEXT_TALLE_ORDEN.botines;
        }
    }

    function editGuiaTalle(row) {
        document.getElementById('gt-id').value = row.id || 0;
        const tipo = row.tipo === 'ropa' ? 'ropa' : 'botines';
        document.getElementById('gt-tipo').value = tipo;
        syncGuiaTallePlaceholders(tipo);
        document.getElementById('gt-col1').value = row.col1 || '';
        document.getElementById('gt-col2').value = row.col2 || '';
        document.getElementById('gt-col3').value = row.col3 || '';
        document.getElementById('gt-col4').value = row.col4 || '';
        document.getElementById('gt-orden').value = row.orden ?? 0;
        document.getElementById('gt-mode-label').textContent = 'Editando Fila #' + (row.id || '');
        document.getElementById('gt-submit-btn').textContent = 'Guardar Cambios';
        document.getElementById('gt-cancel-btn').classList.remove('hidden');
        document.getElementById('gt-col1').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetGuiaTalle() {
        document.getElementById('gt-id').value = '0';
        document.getElementById('gt-tipo').value = 'botines';
        syncGuiaTallePlaceholders('botines');
        document.getElementById('gt-col1').value = '';
        document.getElementById('gt-col2').value = '';
        document.getElementById('gt-col3').value = '';
        document.getElementById('gt-col4').value = '';
        document.getElementById('gt-orden').value = NEXT_TALLE_ORDEN.botines;
        document.getElementById('gt-mode-label').textContent = 'Agregar fila a Guía de Talles';
        document.getElementById('gt-submit-btn').textContent = '+ Agregar / Guardar';
        document.getElementById('gt-cancel-btn').classList.add('hidden');
    }

    function editFaq(f) {
        document.getElementById('fq-title').textContent = 'Editar FAQ #' + f.id;
        document.getElementById('fq-cancel-btn').classList.remove('hidden');
        document.getElementById('fq-submit-btn').textContent = 'Guardar Cambios';
        document.getElementById('fq-id').value = f.id;
        document.getElementById('fq-ico').value = f.icono || '🔄';
        document.getElementById('fq-preg').value = f.pregunta || '';
        document.getElementById('fq-resp').value = f.respuesta || '';
        document.getElementById('fq-ord').value = f.orden ?? 0;
        document.getElementById('fq-act').checked = Number(f.activo) === 1;
        document.getElementById('fq-title').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function resetFaq() {
        document.getElementById('fq-title').textContent = 'Nueva Pregunta / Garantía';
        document.getElementById('fq-cancel-btn').classList.add('hidden');
        document.getElementById('fq-submit-btn').textContent = 'Guardar FAQ';
        document.getElementById('fq-id').value = '0';
        document.getElementById('fq-ico').value = '🔄';
        document.getElementById('fq-preg').value = '';
        document.getElementById('fq-resp').value = '';
        document.getElementById('fq-ord').value = '0';
        document.getElementById('fq-act').checked = true;
    }
</script>
