<div class="space-y-8">

    <!-- 1. CATEGORÍAS -->
    <section id="categorias" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-pantherBorder pb-3 mb-5">
            <div>
                <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase">Categorías & Superficies</h2>
                <p class="text-xs text-zinc-400">Alimenta los submenús del Header (Botines / Ropa Deportiva) y filtros laterales.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form action="?c=Admin&a=categoria_save" method="POST" class="lg:col-span-4 bg-pureBlack border border-pantherBorder rounded-2xl p-4 space-y-3 h-fit">
                <input type="hidden" name="id" id="cat-id" value="0">
                <h3 id="cat-form-title" class="text-xs font-bold uppercase tracking-wider text-amberGold">Nueva Categoría</h3>

                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Sección *</label>
                    <select name="tipo" id="cat-tipo" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <option value="botines">Botines</option>
                        <option value="ropa">Ropa Deportiva</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Nombre *</label>
                    <input type="text" name="nombre" id="cat-nombre" required placeholder="Ej: Césped Natural FG" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Slug (opcional)</label>
                        <input type="text" name="slug" id="cat-slug" placeholder="auto" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Orden</label>
                        <input type="number" name="orden" id="cat-orden" value="0" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Descripción</label>
                    <input type="text" name="descripcion" id="cat-desc" placeholder="Breve detalle..." class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
                <label class="flex items-center gap-2 text-xs text-zinc-300 cursor-pointer">
                    <input type="checkbox" name="activo" id="cat-activo" value="1" checked class="accent-[#F5A623]"> Activa en tienda
                </label>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Guardar</button>
                    <button type="button" onclick="resetCatForm()" class="px-3 py-2.5 rounded-full bg-pantherCard border border-pantherBorder text-xs text-zinc-400">Limpiar</button>
                </div>
            </form>

            <div class="lg:col-span-8 overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                        <tr>
                            <th class="px-3 py-2.5">Tipo</th>
                            <th class="px-3 py-2.5">Nombre</th>
                            <th class="px-3 py-2.5">Productos</th>
                            <th class="px-3 py-2.5">Estado</th>
                            <th class="px-3 py-2.5 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pantherBorder">
                        <?php if (!empty($categorias)): foreach ($categorias as $c): ?>
                            <tr>
                                <td class="px-3 py-2.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase <?= $c['tipo'] === 'ropa' ? 'bg-mpBlue/15 text-mpBlue' : 'bg-amberGold/15 text-amberBright' ?>"><?= e($c['tipo']) ?></span>
                                </td>
                                <td class="px-3 py-2.5 font-semibold text-white"><?= e($c['nombre']) ?></td>
                                <td class="px-3 py-2.5 text-zinc-400"><?= (int)$c['total_productos'] ?></td>
                                <td class="px-3 py-2.5"><?= !empty($c['activo']) ? '<span class="text-emeraldDeal font-bold">Activa</span>' : '<span class="text-zinc-500">Oculta</span>' ?></td>
                                <td class="px-3 py-2.5 text-right space-x-1.5">
                                    <button type="button" onclick='editCat(<?= json_encode($c, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2.5 py-1 rounded-lg bg-amberGold/15 text-amberBright font-bold">Editar</button>
                                    <a href="?c=Admin&a=categoria_delete&id=<?= (int)$c['id'] ?>" onclick="return confirm('¿Eliminar categoría?');" class="px-2.5 py-1 rounded-lg bg-red-500/15 text-red-400 font-bold">✕</a>
                                </td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="5" class="px-3 py-8 text-center text-zinc-500">Sin categorías registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 2. COLORES Y TECNOLOGÍAS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <!-- Colores -->
        <section id="colores" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
            <div class="border-b border-pantherBorder pb-3">
                <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase">Colores (Swatches)</h2>
                <p class="text-xs text-zinc-400">Colores con Hex para filtros, bolitas en tarjetas y variantes.</p>
            </div>

            <form action="?c=Admin&a=color_save" method="POST" class="bg-pureBlack border border-pantherBorder rounded-2xl p-4 space-y-3">
                <input type="hidden" name="id" id="col-id" value="0">
                <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
                    <h3 id="col-form-title" class="text-xs font-bold uppercase tracking-wider text-amberGold">Nuevo Color</h3>
                    <button type="button" onclick="resetColorForm()" class="text-[11px] text-zinc-400 hover:text-white">Limpiar</button>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <input type="text" name="nombre" id="col-nombre" required placeholder="Ej: Negro, Dorado..." class="col-span-2 bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
                    <div class="flex items-center gap-1.5 bg-pantherCard border border-pantherBorder rounded-xl px-2">
                        <input type="color" id="col-picker" value="#f5a623" oninput="document.getElementById('col-hex').value=this.value.toUpperCase(); document.getElementById('col-hex').classList.remove('border-red-500');" class="w-7 h-7 bg-transparent border-0 cursor-pointer shrink-0">
                        <input type="text" name="hex_color" id="col-hex" value="#F5A623" oninput="syncTaxHexField(false)" onblur="syncTaxHexField(true)" class="w-full bg-transparent text-[11px] font-mono text-white focus:outline-none rounded">
                    </div>
                </div>

                <!-- Detector / Selector de Color desde Imagen -->
                <div class="p-3 rounded-xl bg-pantherCard/60 border border-pantherBorder space-y-2 text-[11px]">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-bold uppercase tracking-wider text-amberBright text-[10px]">🎨 Detectar / Elegir desde imagen</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" id="tax-eyedropper-btn" onclick="pickTaxColorScreen()" class="hidden px-2 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-bold text-zinc-200">💉 Cuentagotas</button>
                            <label class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold cursor-pointer text-[10px] font-bold text-amberBright">
                                Subir foto
                                <input type="file" id="tax-color-file" accept="image/*" data-no-auto-opt="1" onchange="loadTaxColorFile(this)" class="hidden">
                            </label>
                        </div>
                    </div>
                    <div class="flex gap-1.5">
                        <input type="text" id="tax-color-url" onkeydown="if(event.key==='Enter'){event.preventDefault();loadTaxColorUrl();}" placeholder="O pegá URL de foto del producto..." class="flex-1 bg-pureBlack border border-pantherBorder rounded-lg px-2.5 py-1.5 text-[11px] text-white focus:outline-none focus:border-amberGold">
                        <button type="button" onclick="loadTaxColorUrl()" class="px-3 py-1.5 rounded-lg bg-amberGold/15 border border-amberGold/40 text-amberBright font-bold text-[10px]">Analizar</button>
                    </div>
                    <div id="tax-palette-swatches" class="flex flex-wrap gap-1.5"></div>
                    <div id="tax-canvas-wrap" class="hidden space-y-1">
                        <p class="text-[10px] text-zinc-400">Hacé clic sobre el producto en la foto para tomar su color exacto:</p>
                        <canvas id="tax-color-canvas" width="240" height="120" class="w-full max-w-[260px] rounded-xl border border-pantherBorder cursor-crosshair bg-pureBlack"></canvas>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <label class="flex items-center gap-2 text-xs text-zinc-300"><input type="checkbox" name="activo" id="col-activo" value="1" checked class="accent-[#F5A623]"> Activo</label>
                        <label class="flex items-center gap-1.5 text-xs text-zinc-400">Orden <input type="number" name="orden" id="col-orden" value="0" class="w-16 bg-pantherCard border border-pantherBorder rounded-lg px-2 py-1 text-xs text-white"></label>
                    </div>
                    <button type="submit" class="px-5 py-2 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Guardar Color</button>
                </div>
            </form>

            <div class="divide-y divide-pantherBorder">
                <?php if (!empty($colores)): foreach ($colores as $col): ?>
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-5 h-5 rounded-full border border-white/25" style="background: <?= e($col['hex_color']) ?>"></span>
                            <span class="font-semibold text-white"><?= e($col['nombre']) ?></span>
                            <span class="font-mono text-[10px] text-zinc-500"><?= e($col['hex_color']) ?></span>
                        </div>
                        <div class="space-x-1.5 whitespace-nowrap">
                            <button type="button" onclick='editColor(<?= json_encode($col, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2 py-1 rounded bg-amberGold/15 text-amberBright font-bold">Editar</button>
                            <a href="?c=Admin&a=color_delete&id=<?= (int)$col['id'] ?>" onclick="return confirm('¿Eliminar color?');" class="px-2 py-1 rounded bg-red-500/15 text-red-400 font-bold">✕</a>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <p class="py-6 text-center text-xs text-zinc-500">Sin colores registrados.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- Tecnologías / Tags -->
        <section id="tecnologias" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
            <div class="border-b border-pantherBorder pb-3">
                <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase">Tecnologías / Etiquetas</h2>
                <p class="text-xs text-zinc-400">Usadas en el sidebar de Tecnología (ej. Velocidad Extrema, Dry-Fit Pro).</p>
            </div>

            <form action="?c=Admin&a=tecnologia_save" method="POST" class="bg-pureBlack border border-pantherBorder rounded-2xl p-4 space-y-3">
                <input type="hidden" name="id" id="tech-id" value="0">
                <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
                    <h3 id="tech-form-title" class="text-xs font-bold uppercase tracking-wider text-amberGold">Nueva Tecnología</h3>
                    <button type="button" onclick="resetTechForm()" class="text-[11px] text-zinc-400 hover:text-white">Limpiar</button>
                </div>
                <div class="flex gap-2">
                    <input type="text" name="nombre" id="tech-nombre" required placeholder="Ej: Velocidad Extrema" class="flex-1 bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    <input type="number" name="orden" id="tech-orden" value="0" placeholder="Ord." class="w-16 bg-pantherCard border border-pantherBorder rounded-xl px-2 py-2 text-xs text-white">
                </div>
                <div class="flex items-center justify-between gap-3">
                    <label class="flex items-center gap-2 text-xs text-zinc-300"><input type="checkbox" name="activo" id="tech-activo" value="1" checked class="accent-[#F5A623]"> Activa</label>
                    <button type="submit" class="px-5 py-2 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Guardar Tag</button>
                </div>
            </form>

            <div class="divide-y divide-pantherBorder">
                <?php if (!empty($tecnologias)): foreach ($tecnologias as $t): ?>
                    <div class="py-2.5 flex items-center justify-between text-xs">
                        <span class="font-semibold text-white"><?= e($t['nombre']) ?></span>
                        <div class="space-x-1.5 whitespace-nowrap">
                            <button type="button" onclick='editTech(<?= json_encode($t, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-2 py-1 rounded bg-amberGold/15 text-amberBright font-bold">Editar</button>
                            <a href="?c=Admin&a=tecnologia_delete&id=<?= (int)$t['id'] ?>" onclick="return confirm('¿Eliminar tecnología?');" class="px-2 py-1 rounded bg-red-500/15 text-red-400 font-bold">✕</a>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <p class="py-6 text-center text-xs text-zinc-500">Sin tecnologías registradas.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<script>
    function editCat(c) {
        document.getElementById('cat-form-title').textContent = 'Editar Categoría #' + c.id;
        document.getElementById('cat-id').value = c.id;
        document.getElementById('cat-tipo').value = c.tipo;
        document.getElementById('cat-nombre').value = c.nombre;
        document.getElementById('cat-slug').value = c.slug;
        document.getElementById('cat-orden').value = c.orden;
        document.getElementById('cat-desc').value = c.descripcion || '';
        document.getElementById('cat-activo').checked = Number(c.activo) === 1;
    }
    function resetCatForm() {
        document.getElementById('cat-form-title').textContent = 'Nueva Categoría';
        document.getElementById('cat-id').value = 0;
        document.getElementById('cat-nombre').value = '';
        document.getElementById('cat-slug').value = '';
        document.getElementById('cat-desc').value = '';
        document.getElementById('cat-orden').value = 0;
        document.getElementById('cat-activo').checked = true;
    }
    function syncTaxHexField(normalizeText) {
        if (window.BagColorDetector) {
            BagColorDetector.syncHexControls(document.getElementById('col-hex'), document.getElementById('col-picker'), normalizeText);
        }
    }
    function editColor(col) {
        const normHex = (window.BagColorDetector ? BagColorDetector.normalizeHexInput(col.hex_color) : '') || '#F5A623';
        document.getElementById('col-form-title').textContent = 'Editar Color #' + col.id;
        document.getElementById('col-id').value = col.id;
        document.getElementById('col-nombre').value = col.nombre || '';
        document.getElementById('col-hex').value = normHex;
        document.getElementById('col-picker').value = normHex.toLowerCase();
        document.getElementById('col-orden').value = col.orden ?? 0;
        document.getElementById('col-activo').checked = Number(col.activo) === 1;
        document.getElementById('col-form-title').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    function resetColorForm() {
        document.getElementById('col-form-title').textContent = 'Nuevo Color';
        document.getElementById('col-id').value = '0';
        document.getElementById('col-nombre').value = '';
        document.getElementById('col-hex').value = '#F5A623';
        document.getElementById('col-picker').value = '#f5a623';
        document.getElementById('col-orden').value = '0';
        document.getElementById('col-activo').checked = true;
    }
    function editTech(t) {
        document.getElementById('tech-form-title').textContent = 'Editar Tecnología #' + t.id;
        document.getElementById('tech-id').value = t.id;
        document.getElementById('tech-nombre').value = t.nombre || '';
        document.getElementById('tech-orden').value = t.orden ?? 0;
        document.getElementById('tech-activo').checked = Number(t.activo) === 1;
        document.getElementById('tech-form-title').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    function resetTechForm() {
        document.getElementById('tech-form-title').textContent = 'Nueva Tecnología';
        document.getElementById('tech-id').value = '0';
        document.getElementById('tech-nombre').value = '';
        document.getElementById('tech-orden').value = '0';
        document.getElementById('tech-activo').checked = true;
    }

    function applyTaxDetectedColor(col) {
        if (!col || !col.hex) return;
        const norm = (window.BagColorDetector ? BagColorDetector.normalizeHexInput(col.hex) : col.hex) || '#F5A623';
        document.getElementById('col-hex').value = norm;
        document.getElementById('col-picker').value = norm.toLowerCase();
        if (col.nameEs) document.getElementById('col-nombre').value = col.nameEs;
    }

    async function analyzeTaxColorSource(src) {
        if (!src || !window.BagColorDetector) return;
        const box = document.getElementById('tax-palette-swatches');
        box.innerHTML = '<span class="text-[10px] text-amberBright">Analizando colores...</span>';
        try {
            const canvasWrap = document.getElementById('tax-canvas-wrap');
            const canvas = document.getElementById('tax-color-canvas');
            canvasWrap.classList.remove('hidden');
            const [palette] = await Promise.all([
                BagColorDetector.extractPalette(src, { maxColors: 6 }),
                BagColorDetector.drawPickerCanvas(canvas, src),
            ]);
            BagColorDetector.renderPaletteButtons(box, palette, applyTaxDetectedColor);
            if (palette && palette[0] && !document.getElementById('col-nombre').value.trim()) {
                applyTaxDetectedColor(palette[0]);
            }
        } catch (err) {
            box.innerHTML = '<span class="text-[10px] text-red-400">No se pudo leer esta imagen para detectar colores.</span>';
        }
    }

    function loadTaxColorFile(input) {
        const file = input.files && input.files[0];
        if (file) analyzeTaxColorSource(file);
    }

    function loadTaxColorUrl() {
        const url = (document.getElementById('tax-color-url').value || '').trim();
        if (url) analyzeTaxColorSource(url);
    }

    async function pickTaxColorScreen() {
        if (!window.BagColorDetector) return;
        try {
            const picked = await BagColorDetector.pickWithEyeDropper();
            if (picked) applyTaxDetectedColor(picked);
        } catch (e) {}
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.EyeDropper === 'function') {
            document.getElementById('tax-eyedropper-btn')?.classList.remove('hidden');
        }
        const canvas = document.getElementById('tax-color-canvas');
        if (canvas) {
            canvas.addEventListener('click', (evt) => {
                if (!window.BagColorDetector) return;
                const col = BagColorDetector.sampleCanvasAtEvent(canvas, evt);
                if (col) applyTaxDetectedColor(col);
            });
        }
    });
</script>
