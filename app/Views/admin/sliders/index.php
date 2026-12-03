<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Listado Slides -->
    <div class="lg:col-span-7 space-y-4">
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5">
            <h2 class="font-brand font-bold italic text-xl text-white uppercase">Slides del Hero Principal (<?= count($slides) ?>)</h2>
            <p class="text-xs text-zinc-400 mt-0.5">Se muestran en el slider destacado con barra de progreso y pestañas inferiores (01..06).</p>
        </div>

        <?php if (!empty($slides)): foreach ($slides as $s): ?>
            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-12 h-12 rounded-xl bg-amberGold/15 border border-amberGold/40 flex items-center justify-center font-mono font-bold text-amberBright shrink-0">
                        <?= e($s['numero_orden']) ?>
                    </div>
                    <?php $pImg = resolveMediaUrl($s['producto_imagen'] ?? ''); ?>
                    <?php if ($pImg !== ''): ?>
                        <img src="<?= e($pImg) ?>" class="w-14 h-14 rounded-xl object-cover bg-pureBlack border border-pantherBorder shrink-0">
                    <?php endif; ?>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="px-2 py-0.5 rounded bg-amberGold/15 text-amberBright text-[9px] font-bold uppercase"><?= e($s['etiqueta_categoria']) ?></span>
                            <span class="px-2 py-0.5 rounded bg-pureBlack border border-pantherBorder text-[9px] font-bold uppercase text-zinc-300"><?= e($s['badge']) ?></span>
                            <?= empty($s['activo']) ? '<span class="text-[9px] text-red-400 uppercase font-bold">Inactivo</span>' : '' ?>
                        </div>
                        <p class="font-brand font-bold italic text-base text-white uppercase truncate mt-1"><?= e($s['producto_nombre']) ?></p>
                        <p class="text-[11px] text-zinc-400 truncate">Tab: <strong><?= e($s['nombre_corto_tab']) ?></strong> · Tech: <?= e($s['tecnologia_destacada']) ?></p>
                    </div>
                </div>
                <div class="flex gap-2 shrink-0">
                    <button type="button" onclick='editSlide(<?= json_encode($s, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="px-3 py-1.5 rounded-lg bg-amberGold/15 text-amberBright text-xs font-bold hover:bg-amberGold hover:text-pureBlack">Editar</button>
                    <a href="?c=Admin&a=slider_delete&id=<?= (int)$s['id'] ?>" onclick="return confirm('¿Eliminar slide?');" class="px-3 py-1.5 rounded-lg bg-red-500/15 text-red-400 text-xs font-bold">✕</a>
                </div>
            </div>
        <?php endforeach; else: ?>
            <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-10 text-center text-xs text-zinc-400">
                No hay slides configurados aún. Creá primero al menos un producto y luego vinculalo aquí.
            </div>
        <?php endif; ?>
    </div>

    <!-- Formulario Slide -->
    <div class="lg:col-span-5">
        <form action="?c=Admin&a=slider_save" method="POST" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5 lg:sticky lg:top-24">
            <input type="hidden" name="id" id="sl-id" value="0">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
                <h3 id="sl-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Nuevo Hero Slide</h3>
                <button type="button" onclick="resetSlideForm()" class="text-xs text-zinc-400 hover:text-white">Limpiar</button>
            </div>

            <?php if (empty($productos)): ?>
                <div class="p-3 rounded-xl bg-amberGold/10 border border-amberGold/40 text-xs text-amberBright">
                    Necesitás crear al menos un producto antes de vincularlo a un Slide. <a href="?c=Admin&a=producto_create" class="underline font-bold">Crear producto →</a>
                </div>
            <?php else: ?>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Producto Destacado *</label>
                    <select name="producto_id" id="sl-prod" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <?php foreach ($productos as $p): ?>
                            <option value="<?= (int)$p['id'] ?>">[<?= strtoupper($p['tipo']) ?>] <?= e($p['nombre']) ?> (<?= formatARS($p['precio_lista']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">N° Tab *</label>
                        <input type="text" name="numero_orden" id="sl-num" value="<?= sprintf('%02d', count($slides) + 1) ?>" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono text-white">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Nombre Corto Tab *</label>
                        <input type="text" name="nombre_corto_tab" id="sl-short" required placeholder="Ej: Natural FG" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Etiqueta Categoría *</label>
                        <input type="text" name="etiqueta_categoria" id="sl-catlbl" required placeholder="Ej: Césped Natural FG" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Badge</label>
                        <input type="text" name="badge" id="sl-badge" value="DESTACADO" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Tecnología Destacada (Tarjeta Imagen)</label>
                    <input type="text" name="tecnologia_destacada" id="sl-tech" placeholder="Ej: HybridTouch 2.0 + Controlframe" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>

                <div class="p-3 rounded-xl bg-pureBlack border border-pantherBorder space-y-2">
                    <p class="text-[10px] font-bold uppercase text-amberGold">Acción del botón "Ver Categoría"</p>
                    <div class="grid grid-cols-2 gap-2">
                        <select name="filtro_tipo" id="sl-ftipo" class="bg-pantherCard border border-pantherBorder rounded-lg px-2.5 py-1.5 text-xs text-white">
                            <option value="all">Todo</option>
                            <option value="botines" selected>Botines</option>
                            <option value="ropa">Ropa Deportiva</option>
                        </select>
                        <input type="text" name="filtro_categoria" id="sl-fcat" placeholder="Categoría exacta (opc.)" class="bg-pantherCard border border-pantherBorder rounded-lg px-2.5 py-1.5 text-xs text-white">
                    </div>
                    <input type="text" name="filtro_tag" id="sl-ftag" placeholder="Tag de tecnología (opc. ej: Edición Limitada Oro)" class="w-full bg-pantherCard border border-pantherBorder rounded-lg px-2.5 py-1.5 text-xs text-white">
                </div>

                <div class="grid grid-cols-2 gap-2 items-center">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Orden</label>
                        <input type="number" name="orden" id="sl-orden" value="<?= count($slides) + 1 ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <label class="flex items-center gap-2 text-xs text-zinc-200 pt-4 cursor-pointer">
                        <input type="checkbox" name="activo" id="sl-activo" value="1" checked class="accent-[#F5A623]"> Slide Activo
                    </label>
                </div>

                <button type="submit" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-wider">Guardar Slide</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<script>
    function editSlide(s) {
        document.getElementById('sl-title').textContent = 'Editar Slide #' + s.numero_orden;
        document.getElementById('sl-id').value = s.id;
        document.getElementById('sl-prod').value = s.producto_id;
        document.getElementById('sl-num').value = s.numero_orden;
        document.getElementById('sl-short').value = s.nombre_corto_tab;
        document.getElementById('sl-catlbl').value = s.etiqueta_categoria;
        document.getElementById('sl-badge').value = s.badge;
        document.getElementById('sl-tech').value = s.tecnologia_destacada;
        document.getElementById('sl-ftipo').value = s.filtro_tipo;
        document.getElementById('sl-fcat').value = s.filtro_categoria || '';
        document.getElementById('sl-ftag').value = s.filtro_tag || '';
        document.getElementById('sl-orden').value = s.orden;
        document.getElementById('sl-activo').checked = Number(s.activo) === 1;
    }
    function resetSlideForm() {
        document.getElementById('sl-title').textContent = 'Nuevo Hero Slide';
        document.getElementById('sl-id').value = 0;
        document.getElementById('sl-short').value = '';
        document.getElementById('sl-catlbl').value = '';
        document.getElementById('sl-tech').value = '';
        document.getElementById('sl-fcat').value = '';
        document.getElementById('sl-ftag').value = '';
    }
</script>
