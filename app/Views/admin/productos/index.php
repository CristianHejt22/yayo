<?php
$descPct = (float)($config['descuento_transferencia_pct'] ?? 15);
$stockFilter = $filters['stock'] ?? '';
$estadoFilter = $filters['estado'] ?? '';
$catFilter = (int)($filters['categoria_id'] ?? 0);
$ordenFilter = $filters['orden'] ?? 'recientes';
?>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Catálogo Oficial</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Botines & Ropa Deportiva (<?= count($productos) ?>)</h2>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="?c=Admin&a=productos&stock=sin_stock" class="px-3 py-2 rounded-full border text-[11px] font-bold transition <?= $stockFilter === 'sin_stock' ? 'bg-red-500 text-white border-red-400' : 'bg-pantherCard border-pantherBorder text-red-400 hover:border-red-500/60' ?>">
            Sin Stock
        </a>
        <a href="?c=Admin&a=productos&stock=stock_bajo" class="px-3 py-2 rounded-full border text-[11px] font-bold transition <?= $stockFilter === 'stock_bajo' ? 'bg-amberGold text-pureBlack border-amberBright' : 'bg-pantherCard border-pantherBorder text-amberBright hover:border-amberGold/60' ?>">
            Stock Bajo (≤5)
        </a>
        <a href="?c=Admin&a=productos&oferta=1" class="px-3 py-2 rounded-full border text-[11px] font-bold transition <?= !empty($filters['oferta']) ? 'bg-amberGold text-pureBlack border-amberBright' : 'bg-pantherCard border-pantherBorder text-zinc-300 hover:border-amberGold/60' ?>">
            🔥 Ofertas HOT
        </a>
        <a href="?c=Admin&a=producto_create" class="px-5 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.16em] text-center transition shadow-[0_0_20px_rgba(245,166,35,0.22)]">
            + Nuevo Producto
        </a>
    </div>
</div>

<!-- Filtros avanzados -->
<form method="GET" action="index.php" class="bg-pantherCard border border-pantherBorder rounded-2xl p-4 mb-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
    <input type="hidden" name="c" value="Admin">
    <input type="hidden" name="a" value="productos">

    <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Buscar</label>
        <input type="text" name="q" value="<?= e($filters['search'] ?? '') ?>" placeholder="Nombre, marca o código..."
               class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Tipo</label>
        <select name="tipo" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
            <option value="">Todos</option>
            <option value="botines" <?= ($filters['tipo'] ?? '') === 'botines' ? 'selected' : '' ?>>Botines</option>
            <option value="ropa" <?= ($filters['tipo'] ?? '') === 'ropa' ? 'selected' : '' ?>>Ropa Deportiva</option>
        </select>
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Categoría</label>
        <select name="categoria_id" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
            <option value="0">Todas</option>
            <?php foreach ($categorias ?? [] as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>" <?= $catFilter === (int)$cat['id'] ? 'selected' : '' ?>>
                    [<?= strtoupper(substr($cat['tipo'], 0, 3)) ?>] <?= e($cat['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Estado</label>
        <select name="estado" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
            <option value="">Todos</option>
            <option value="activo" <?= $estadoFilter === 'activo' ? 'selected' : '' ?>>Activo</option>
            <option value="pausado" <?= $estadoFilter === 'pausado' ? 'selected' : '' ?>>Pausado</option>
            <option value="oculto" <?= $estadoFilter === 'oculto' ? 'selected' : '' ?>>Oculto</option>
        </select>
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Stock</label>
        <select name="stock" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
            <option value="">Todos</option>
            <option value="con_stock" <?= $stockFilter === 'con_stock' ? 'selected' : '' ?>>Con stock</option>
            <option value="stock_bajo" <?= $stockFilter === 'stock_bajo' ? 'selected' : '' ?>>Stock bajo (≤5)</option>
            <option value="sin_stock" <?= $stockFilter === 'sin_stock' ? 'selected' : '' ?>>Sin stock</option>
        </select>
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Ordenar por</label>
        <select name="orden" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
            <option value="recientes" <?= $ordenFilter === 'recientes' ? 'selected' : '' ?>>Más recientes</option>
            <option value="precio_asc" <?= $ordenFilter === 'precio_asc' ? 'selected' : '' ?>>Precio ↑</option>
            <option value="precio_desc" <?= $ordenFilter === 'precio_desc' ? 'selected' : '' ?>>Precio ↓</option>
            <option value="stock_asc" <?= $ordenFilter === 'stock_asc' ? 'selected' : '' ?>>Menor stock</option>
            <option value="nombre_asc" <?= $ordenFilter === 'nombre_asc' ? 'selected' : '' ?>>Nombre A - Z</option>
        </select>
    </div>
    <label class="flex items-center gap-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-zinc-200 cursor-pointer">
        <input type="checkbox" name="oferta" value="1" <?= !empty($filters['oferta']) ? 'checked' : '' ?> class="accent-[#F5A623]">
        <span>Solo Ofertas HOT</span>
    </label>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 py-2 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Filtrar</button>
        <a href="?c=Admin&a=productos" class="px-3 py-2 rounded-xl bg-pureBlack border border-pantherBorder text-xs text-zinc-300 hover:text-white">Limpiar</a>
    </div>
</form>

<!-- Barra de Acciones en Lote (se muestra al seleccionar productos) -->
<form id="bulk-action-form" method="POST" action="?c=Admin&a=producto_bulk" class="hidden mb-4 bg-amberGold/10 border border-amberGold/40 rounded-2xl p-3.5 flex flex-wrap items-center justify-between gap-3">
    <div id="bulk-selected-inputs"></div>
    <div class="flex items-center gap-2">
        <span class="px-2.5 py-1 rounded-full bg-amberGold text-pureBlack font-extrabold text-[11px]" id="bulk-count-badge">0 seleccionados</span>
        <span class="text-xs text-amberBright font-semibold">Aplicar a seleccionados:</span>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <select name="bulk_action" id="bulk-action-select" onchange="toggleBulkPercent(this.value)" class="bg-pureBlack border border-pantherBorder rounded-xl px-3 py-1.5 text-xs text-white focus:border-amberGold">
            <option value="">-- Elegir acción --</option>
            <option value="activar">Publicar (Activo)</option>
            <option value="pausar">Pausar</option>
            <option value="ocultar">Ocultar</option>
            <option value="oferta_on">Marcar Oferta HOT 🔥</option>
            <option value="oferta_off">Quitar Oferta HOT</option>
            <option value="destacado_on">Destacar ⭐</option>
            <option value="destacado_off">Quitar Destacado</option>
            <option value="ajuste_precio">Ajustar Precio Lista (%)</option>
            <option value="eliminar">Eliminar seleccionados</option>
        </select>
        <div id="bulk-percent-wrap" class="hidden items-center gap-1">
            <input type="number" step="0.5" name="bulk_percent" id="bulk-percent-input" placeholder="+10 / -15" class="w-24 bg-pureBlack border border-pantherBorder rounded-xl px-2.5 py-1.5 text-xs text-white font-bold">
            <span class="text-xs text-zinc-300">%</span>
        </div>
        <button type="submit" onclick="return confirmBulkSubmit()" class="px-4 py-1.5 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase transition">Aplicar</button>
    </div>
</form>

<!-- Toast inline para edición rápida -->
<div id="catalog-toast" class="hidden fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-pantherDark border border-amberGold/60 text-xs font-bold text-amberBright shadow-2xl"></div>

<!-- Tabla de Productos -->
<div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-3 py-3.5 w-8">
                        <input type="checkbox" id="select-all-products" onchange="toggleSelectAllProducts(this.checked)" class="accent-[#F5A623] cursor-pointer" title="Seleccionar todos">
                    </th>
                    <th class="px-3 py-3.5">Producto</th>
                    <th class="px-3 py-3.5">Tipo / Categoría</th>
                    <th class="px-3 py-3.5">Precio Lista (Edición Rápida)</th>
                    <th class="px-3 py-3.5">Stock & Talles</th>
                    <th class="px-3 py-3.5">Estado & Destacados</th>
                    <th class="px-4 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-pantherBorder">
                <?php if (!empty($productos)):
                    foreach ($productos as $p):
                        $pid = (int)$p['id'];
                        $imgUrl = resolveMediaUrl($p['imagen_principal']);
                        $listPrice = round((float)$p['precio_lista']);
                        $trPrice = round($listPrice * (1 - ($descPct / 100)));
                        $badges = json_decode($p['badges_json'] ?: '[]', true) ?: [];
                        $estado = $p['estado_publicacion'];
                        $selectColor = $estado === 'activo' ? 'border-emeraldDeal/50 text-emeraldDeal' : ($estado === 'pausado' ? 'border-amberGold/50 text-amberBright' : 'border-zinc-700 text-zinc-400');
                ?>
                    <tr class="hover:bg-pantherSurface/40 transition" data-product-row="<?= $pid ?>">
                        <td class="px-3 py-3">
                            <input type="checkbox" class="prod-row-cb accent-[#F5A623] cursor-pointer" value="<?= $pid ?>" onchange="refreshBulkBar()">
                        </td>
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-3">
                                <a href="?c=Admin&a=producto_edit&id=<?= $pid ?>" class="w-12 h-12 rounded-xl bg-pureBlack border border-pantherBorder overflow-hidden shrink-0 flex items-center justify-center hover:border-amberGold transition">
                                    <?php if ($imgUrl !== ''): ?>
                                        <img src="<?= e($imgUrl) ?>" alt="" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span class="text-[9px] text-zinc-600 font-bold">SIN IMG</span>
                                    <?php endif; ?>
                                </a>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-mono text-[10px] text-amberGold"><?= e($p['codigo']) ?></span>
                                        <?php foreach (array_slice($badges, 0, 2) as $b): ?>
                                            <span class="px-1.5 py-0.5 rounded bg-pureBlack border border-pantherBorder text-[9px] text-zinc-300 uppercase"><?= e($b) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <a href="?c=Admin&a=producto_edit&id=<?= $pid ?>" class="block font-bold text-sm text-white hover:text-amberBright truncate max-w-[175px] transition"><?= e($p['nombre']) ?></a>
                                    <p class="text-[11px] text-zinc-400"><?= e($p['marca'] ?: 'Sin marca') ?> · ★ <?= number_format((float)$p['calificacion'], 1) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase <?= $p['tipo'] === 'ropa' ? 'bg-mpBlue/15 text-mpBlue' : 'bg-amberGold/15 text-amberBright' ?>">
                                <?= $p['tipo'] === 'ropa' ? 'Ropa' : 'Botines' ?>
                            </span>
                            <p class="text-zinc-300 mt-1 text-[11px]"><?= e($p['categoria_nombre'] ?: 'Sin categoría') ?></p>
                        </td>
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-1">
                                <span class="text-zinc-500 text-[11px] font-bold">$</span>
                                <input type="number" step="1" min="0" value="<?= (int)$listPrice ?>" id="quick-price-<?= $pid ?>"
                                       onkeydown="if(event.key==='Enter'){event.preventDefault();saveQuickPrice(<?= $pid ?>);}"
                                       class="w-24 bg-pureBlack border border-pantherBorder rounded-lg px-2 py-1 text-xs font-display font-bold text-white focus:outline-none focus:border-amberGold">
                                <button type="button" onclick="saveQuickPrice(<?= $pid ?>)" title="Guardar precio"
                                        class="px-2 py-1 rounded-lg bg-amberGold/15 hover:bg-amberGold text-amberBright hover:text-pureBlack font-bold text-[10px] transition">OK</button>
                            </div>
                            <p class="text-[11px] text-emeraldDeal font-semibold mt-1">Transf: <span id="quick-tr-<?= $pid ?>"><?= formatARS($trPrice) ?></span></p>
                        </td>
                        <td class="px-3 py-3">
                            <a href="?c=Admin&a=variantes&producto_id=<?= $pid ?>"
                               class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
                                <span class="font-bold <?= (int)$p['stock_total'] > 5 ? 'text-emeraldDeal' : ((int)$p['stock_total'] > 0 ? 'text-amberBright' : 'text-red-400') ?>"><?= (int)$p['stock_total'] ?> u.</span>
                                <span class="text-zinc-400 text-[11px]">(<?= (int)$p['variantes_count'] ?>)</span>
                            </a>
                        </td>
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <select onchange="quickUpdateField(<?= $pid ?>, {estado_publicacion: this.value}, this)"
                                        class="bg-pureBlack border rounded-lg px-2 py-1 text-[11px] font-bold uppercase focus:outline-none <?= $selectColor ?>">
                                    <option value="activo" <?= $estado === 'activo' ? 'selected' : '' ?>>Activo</option>
                                    <option value="pausado" <?= $estado === 'pausado' ? 'selected' : '' ?>>Pausado</option>
                                    <option value="oculto" <?= $estado === 'oculto' ? 'selected' : '' ?>>Oculto</option>
                                </select>
                                <button type="button" data-hot="<?= !empty($p['es_oferta']) ? '1' : '0' ?>" onclick="toggleQuickFlag(<?= $pid ?>, 'es_oferta', this)"
                                        title="Alternar Oferta HOT"
                                        class="px-2 py-1 rounded-lg text-[10px] font-extrabold border transition <?= !empty($p['es_oferta']) ? 'bg-amberGold text-pureBlack border-amberBright' : 'bg-pureBlack text-zinc-500 border-pantherBorder hover:text-zinc-200' ?>">
                                    🔥 HOT
                                </button>
                                <button type="button" data-dest="<?= !empty($p['destacado']) ? '1' : '0' ?>" onclick="toggleQuickFlag(<?= $pid ?>, 'destacado', this)"
                                        title="Alternar Destacado"
                                        class="px-2 py-1 rounded-lg text-[10px] font-bold border transition <?= !empty($p['destacado']) ? 'bg-amberGold/20 text-amberBright border-amberGold' : 'bg-pureBlack text-zinc-500 border-pantherBorder hover:text-zinc-200' ?>">
                                    ★
                                </button>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-right">
                            <div class="flex flex-wrap justify-end gap-1 max-w-[185px] ml-auto">
                                <a href="?c=Admin&a=producto_edit&id=<?= $pid ?>" class="px-2 py-1 rounded-lg bg-amberGold/15 border border-amberGold/40 text-amberBright font-bold hover:bg-amberGold hover:text-pureBlack transition">Editar</a>
                                <a href="?c=Admin&a=variantes&producto_id=<?= $pid ?>" class="px-2 py-1 rounded-lg bg-emeraldDeal/15 border border-emeraldDeal/40 text-emeraldDeal font-bold hover:bg-emeraldDeal hover:text-pureBlack transition">Stock</a>
                                <a href="?c=Admin&a=placas&producto_id=<?= $pid ?>" class="px-2 py-1 rounded-lg bg-purple-500/15 border border-purple-500/40 text-purple-300 font-bold hover:bg-purple-500 hover:text-white transition" title="Crear placa redes">Placa</a>
                                <a href="?c=Admin&a=producto_duplicate&id=<?= $pid ?>" class="px-2 py-1 rounded-lg bg-pantherSurface border border-pantherBorder text-zinc-200 font-bold hover:border-amberGold hover:text-amberBright transition" title="Duplicar producto">Duplicar</a>
                                <a href="?c=Admin&a=producto_delete&id=<?= $pid ?>" onclick="return confirm('¿Eliminar este producto, sus variantes e imágenes?');" class="px-2 py-1 rounded-lg bg-red-500/15 border border-red-500/40 text-red-400 font-bold hover:bg-red-500 hover:text-white transition" title="Eliminar">✕</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr>
                        <td colspan="7" class="px-4 py-14 text-center">
                            <p class="font-brand font-bold italic text-lg text-white uppercase">Sin productos para este filtro</p>
                            <p class="text-xs text-zinc-400 mt-1 mb-4">Creá un producto nuevo o limpiá los filtros activos.</p>
                            <a href="?c=Admin&a=producto_create" class="inline-block px-5 py-2.5 rounded-full bg-amberGold text-pureBlack font-bold text-xs uppercase">+ Crear Producto</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    let catalogToastTimer = null;
    function showCatalogToast(msg, isErr = false) {
        const t = document.getElementById('catalog-toast');
        t.textContent = msg;
        t.className = 'fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl border text-xs font-bold shadow-2xl ' +
            (isErr ? 'bg-red-950 border-red-500 text-red-200' : 'bg-pantherDark border-amberGold/60 text-emeraldDeal');
        t.classList.remove('hidden');
        clearTimeout(catalogToastTimer);
        catalogToastTimer = setTimeout(() => t.classList.add('hidden'), 2600);
    }

    async function quickUpdateField(id, fields, el) {
        const body = new URLSearchParams();
        body.append('id', String(id));
        Object.entries(fields).forEach(([k, v]) => body.append(k, String(v)));
        try {
            const res = await fetch('?c=Admin&a=producto_quick_update', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body,
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                showCatalogToast(data.error || 'No se pudo actualizar.', true);
                return null;
            }
            if (fields.estado_publicacion && el) {
                const st = data.estado_publicacion;
                el.className = 'bg-pureBlack border rounded-lg px-2 py-1 text-[11px] font-bold uppercase focus:outline-none ' +
                    (st === 'activo' ? 'border-emeraldDeal/50 text-emeraldDeal' : (st === 'pausado' ? 'border-amberGold/50 text-amberBright' : 'border-zinc-700 text-zinc-400'));
            }
            showCatalogToast('Guardado ✓');
            return data;
        } catch (err) {
            showCatalogToast('Error de red al guardar.', true);
            return null;
        }
    }

    async function saveQuickPrice(id) {
        const inp = document.getElementById('quick-price-' + id);
        if (!inp) return;
        const data = await quickUpdateField(id, { precio_lista: inp.value });
        if (data) {
            const trEl = document.getElementById('quick-tr-' + id);
            if (trEl) trEl.textContent = '$' + Number(data.precio_transferencia || 0).toLocaleString('es-AR');
            inp.classList.add('border-emeraldDeal');
            setTimeout(() => inp.classList.remove('border-emeraldDeal'), 1200);
        }
    }

    async function toggleQuickFlag(id, key, btn) {
        const attr = key === 'es_oferta' ? 'data-hot' : 'data-dest';
        const nextVal = btn.getAttribute(attr) === '1' ? 0 : 1;
        const data = await quickUpdateField(id, { [key]: nextVal });
        if (data) {
            btn.setAttribute(attr, String(nextVal));
            if (key === 'es_oferta') {
                btn.className = 'px-2 py-1 rounded-lg text-[10px] font-extrabold border transition ' +
                    (nextVal ? 'bg-amberGold text-pureBlack border-amberBright' : 'bg-pureBlack text-zinc-500 border-pantherBorder hover:text-zinc-200');
            } else {
                btn.className = 'px-2 py-1 rounded-lg text-[10px] font-bold border transition ' +
                    (nextVal ? 'bg-amberGold/20 text-amberBright border-amberGold' : 'bg-pureBlack text-zinc-500 border-pantherBorder hover:text-zinc-200');
            }
        }
    }

    function toggleSelectAllProducts(checked) {
        document.querySelectorAll('.prod-row-cb').forEach((cb) => { cb.checked = checked; });
        refreshBulkBar();
    }

    function refreshBulkBar() {
        const selected = Array.from(document.querySelectorAll('.prod-row-cb:checked')).map(cb => cb.value);
        const bar = document.getElementById('bulk-action-form');
        const box = document.getElementById('bulk-selected-inputs');
        const badge = document.getElementById('bulk-count-badge');
        if (!selected.length) {
            bar.classList.add('hidden');
            box.innerHTML = '';
            return;
        }
        bar.classList.remove('hidden');
        badge.textContent = selected.length + ' seleccionado' + (selected.length === 1 ? '' : 's');
        box.innerHTML = selected.map(id => `<input type="hidden" name="ids[]" value="${id}">`).join('');
    }

    function toggleBulkPercent(action) {
        const wrap = document.getElementById('bulk-percent-wrap');
        if (action === 'ajuste_precio') {
            wrap.classList.remove('hidden');
            wrap.classList.add('flex');
        } else {
            wrap.classList.add('hidden');
            wrap.classList.remove('flex');
        }
    }

    function confirmBulkSubmit() {
        const act = document.getElementById('bulk-action-select').value;
        if (!act) {
            alert('Elegí una acción para aplicar en lote.');
            return false;
        }
        if (act === 'eliminar') {
            return confirm('¿Eliminar TODOS los productos seleccionados junto a sus variantes e imágenes?');
        }
        if (act === 'ajuste_precio') {
            const pct = Number(document.getElementById('bulk-percent-input').value || 0);
            if (!pct) {
                alert('Ingresá un porcentaje distinto de 0 (ej: 10 o -15).');
                return false;
            }
        }
        return true;
    }
</script>
