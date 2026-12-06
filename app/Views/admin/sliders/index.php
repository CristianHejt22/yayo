<?php
    $heroModo = in_array($config['hero_modo'] ?? 'hibrido', ['hibrido', 'auto_categorias', 'manual'], true)
        ? (string)$config['hero_modo']
        : 'hibrido';
    $heroRotar = !array_key_exists('hero_rotar_orden', $config) || !empty($config['hero_rotar_orden']);
    $heroInterval = max(3, min(15, (int)($config['hero_intervalo_seg'] ?? 5)));
    $showCatSliders = !array_key_exists('inicio_sliders_categoria', $config) || !empty($config['inicio_sliders_categoria']);
?>

<!-- Configuración de Sliders Rotativos & Orden por Categorías -->
<form action="?c=Admin&a=slider_config_save" method="POST" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 mb-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-pantherBorder pb-3">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-amberGold">Inicio de Tienda Automático</span>
            <h2 class="font-brand font-bold italic text-xl text-white uppercase">Motor de Sliders Ordenados & Rotación</h2>
            <p class="text-xs text-zinc-400">Controlá cómo se muestran y rotan los productos del Hero Slider y las filas horizontales por categoría en el Inicio.</p>
        </div>
        <button type="submit" class="shrink-0 px-5 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-wider transition">Guardar Configuración</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
        <div class="md:col-span-5">
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Modo del Hero Slider Principal</label>
            <select name="hero_modo" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                <option value="hibrido" <?= $heroModo === 'hibrido' ? 'selected' : '' ?>>Híbrido (Manuales + Rotativo por Categorías)</option>
                <option value="auto_categorias" <?= $heroModo === 'auto_categorias' ? 'selected' : '' ?>>Automático Rotativo por Categorías</option>
                <option value="manual" <?= $heroModo === 'manual' ? 'selected' : '' ?>>Solo Slides Manuales</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Intervalo (seg)</label>
            <input type="number" name="hero_intervalo_seg" min="3" max="15" value="<?= $heroInterval ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs font-mono text-white">
        </div>

        <div class="md:col-span-5 flex flex-col gap-2 pt-1">
            <label class="flex items-center gap-2 text-xs text-zinc-200 cursor-pointer">
                <input type="checkbox" name="hero_rotar_orden" value="1" <?= $heroRotar ? 'checked' : '' ?> class="accent-[#F5A623]">
                <span>Rotar productos automáticamente dentro de cada categoría</span>
            </label>
            <label class="flex items-center gap-2 text-xs text-zinc-200 cursor-pointer">
                <input type="checkbox" name="inicio_sliders_categoria" value="1" <?= $showCatSliders ? 'checked' : '' ?> class="accent-[#F5A623]">
                <span>Mostrar carruseles ordenados por categoría en el Inicio</span>
            </label>
        </div>
    </div>

    <div class="pt-2 border-t border-pantherBorder/60 flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-[10px] font-bold uppercase text-zinc-400 mr-1">Orden actual de categorías:</span>
            <?php $cOrd = 1; foreach ($categorias as $catItem): ?>
                <span class="px-2 py-0.5 rounded-lg bg-pureBlack border border-pantherBorder text-[10px] text-zinc-300">
                    <strong class="text-amberBright font-mono"><?= sprintf('%02d', $cOrd++) ?></strong>
                    <?= e($catItem['nombre']) ?>
                    <span class="text-zinc-500">(<?= (int)($catItem['total_productos'] ?? 0) ?>)</span>
                </span>
            <?php endforeach; ?>
        </div>
        <a href="?c=Admin&a=taxonomias" class="text-[11px] font-semibold text-amberBright hover:underline shrink-0">Ordenar categorías →</a>
    </div>
</form>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Listado Slides -->
    <div class="lg:col-span-7 space-y-4">
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5">
            <h2 class="font-brand font-bold italic text-xl text-white uppercase">Slides Fijos Manuales (<?= count($slides) ?>)</h2>
            <p class="text-xs text-zinc-400 mt-0.5">Opcional: fijá slides manuales prioritarios (en modo Híbrido se complementan automáticamente con productos rotativos).</p>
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
                        <select name="filtro_categoria" id="sl-fcat" class="bg-pantherCard border border-pantherBorder rounded-lg px-2.5 py-1.5 text-xs text-white">
                            <option value="">Todas las categorías</option>
                            <?php foreach ($categorias as $catOpt): ?>
                                <option value="<?= e($catOpt['nombre']) ?>">[<?= strtoupper($catOpt['tipo']) ?>] <?= e($catOpt['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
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
