<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-pantherBorder">
            <h2 class="font-brand font-bold italic text-xl text-white uppercase">Cupones Promocionales (<?= count($cupones) ?>)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-4 py-3">Código</th>
                        <th class="px-4 py-3">Descuento</th>
                        <th class="px-4 py-3">Usos</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pantherBorder">
                    <?php if (!empty($cupones)): foreach ($cupones as $cup): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-lg bg-amberGold/15 border border-amberGold/40 font-mono font-bold text-amberBright"><?= e($cup['codigo']) ?></span>
                                <p class="text-[11px] text-zinc-400 mt-1"><?= e($cup['descripcion']) ?></p>
                            </td>
                            <td class="px-4 py-3 font-display font-bold text-emeraldDeal">-<?= number_format((float)$cup['porcentaje_descuento'], 0) ?>%</td>
                            <td class="px-4 py-3 text-zinc-300"><?= (int)$cup['usos_actuales'] ?> / <?= $cup['usos_maximos'] !== null ? (int)$cup['usos_maximos'] : '∞' ?></td>
                            <td class="px-4 py-3"><?= !empty($cup['activo']) ? '<span class="text-emeraldDeal font-bold">Activo</span>' : '<span class="text-zinc-500">Inactivo</span>' ?></td>
                            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                                <button type="button" onclick='editCupon(<?= json_encode($cup, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2.5 py-1 rounded bg-amberGold/15 text-amberBright font-bold">Editar</button>
                                <a href="?c=Admin&a=cupon_delete&id=<?= (int)$cup['id'] ?>" onclick="return confirm('¿Eliminar cupón?');" class="px-2.5 py-1 rounded bg-red-500/15 text-red-400 font-bold">✕</a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="px-4 py-10 text-center text-zinc-500">Sin cupones creados. Ejemplo sugerido: PANTERA10 (-10%).</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-5">
        <form action="?c=Admin&a=cupon_save" method="POST" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5">
            <input type="hidden" name="id" id="cup-id" value="0">
            <div class="flex justify-between items-center border-b border-pantherBorder pb-2">
                <h3 id="cup-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Nuevo Cupón</h3>
                <button type="button" onclick="resetCupon()" class="text-xs text-zinc-400 hover:text-white">Limpiar</button>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Código *</label>
                    <input type="text" name="codigo" id="cup-cod" required placeholder="PANTERA10" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono uppercase text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">% Descuento *</label>
                    <input type="number" name="porcentaje_descuento" id="cup-pct" value="10" min="1" max="100" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Descripción</label>
                <input type="text" name="descripcion" id="cup-desc" placeholder="Descuento especial lanzamiento" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Mínimo ($)</label>
                    <input type="number" name="monto_minimo" id="cup-min" value="0" min="0" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Límite Usos</label>
                    <input type="number" name="usos_maximos" id="cup-max" placeholder="∞" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Expira</label>
                    <input type="date" name="fecha_expiracion" id="cup-exp" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-2 py-2 text-xs text-white [color-scheme:dark]">
                </div>
            </div>
            <label class="flex items-center gap-2 text-xs text-zinc-200 cursor-pointer"><input type="checkbox" name="activo" id="cup-act" value="1" checked class="accent-[#F5A623]"> Cupón Activo</label>
            <button type="submit" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Guardar Cupón</button>
        </form>
    </div>
</div>

<script>
    function editCupon(c) {
        document.getElementById('cup-title').textContent = 'Editar Cupón ' + c.codigo;
        document.getElementById('cup-id').value = c.id;
        document.getElementById('cup-cod').value = c.codigo;
        document.getElementById('cup-pct').value = c.porcentaje_descuento;
        document.getElementById('cup-desc').value = c.descripcion || '';
        document.getElementById('cup-min').value = c.monto_minimo;
        document.getElementById('cup-max').value = c.usos_maximos || '';
        document.getElementById('cup-exp').value = c.fecha_expiracion || '';
        document.getElementById('cup-act').checked = Number(c.activo) === 1;
    }
    function resetCupon() {
        document.getElementById('cup-title').textContent = 'Nuevo Cupón';
        document.getElementById('cup-id').value = 0;
        document.getElementById('cup-cod').value = '';
        document.getElementById('cup-pct').value = '10';
        document.getElementById('cup-desc').value = '';
        document.getElementById('cup-min').value = '0';
        document.getElementById('cup-max').value = '';
        document.getElementById('cup-exp').value = '';
        document.getElementById('cup-act').checked = true;
    }
</script>
