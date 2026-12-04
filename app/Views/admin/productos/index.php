<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Catálogo Oficial</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Botines & Ropa Deportiva (<?= count($productos) ?>)</h2>
    </div>
    <a href="?c=Admin&a=producto_create" class="px-5 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.16em] text-center transition">
        + Nuevo Producto
    </a>
</div>

<!-- Filtros -->
<form method="GET" action="index.php" class="bg-pantherCard border border-pantherBorder rounded-2xl p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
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
        <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Estado</label>
        <select name="estado" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
            <option value="">Todos</option>
            <option value="activo" <?= ($filters['estado'] ?? '') === 'activo' ? 'selected' : '' ?>>Activo</option>
            <option value="pausado" <?= ($filters['estado'] ?? '') === 'pausado' ? 'selected' : '' ?>>Pausado</option>
            <option value="oculto" <?= ($filters['estado'] ?? '') === 'oculto' ? 'selected' : '' ?>>Oculto</option>
        </select>
    </div>
    <label class="flex items-center gap-2 bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 cursor-pointer text-xs text-zinc-200">
        <input type="checkbox" name="oferta" value="1" <?= !empty($filters['oferta']) ? 'checked' : '' ?> class="accent-[#F5A623]">
        <span>Solo Ofertas HOT</span>
    </label>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 py-2 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Filtrar</button>
        <a href="?c=Admin&a=productos" class="px-3 py-2 rounded-xl bg-pureBlack border border-pantherBorder text-xs text-zinc-300 hover:text-white">Limpiar</a>
    </div>
</form>

<!-- Tabla de Productos -->
<div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-4 py-3.5">Producto</th>
                    <th class="px-4 py-3.5">Tipo / Categoría</th>
                    <th class="px-4 py-3.5">Precio Lista / Transf.</th>
                    <th class="px-4 py-3.5">Variantes & Stock</th>
                    <th class="px-4 py-3.5">Estado</th>
                    <th class="px-4 py-3.5 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-pantherBorder">
                <?php if (!empty($productos)):
                    $descPct = (float)($config['descuento_transferencia_pct'] ?? 15);
                    foreach ($productos as $p):
                        $imgUrl = resolveMediaUrl($p['imagen_principal']);
                        $trPrice = round((float)$p['precio_lista'] * (1 - ($descPct / 100)));
                        $badges = json_decode($p['badges_json'] ?: '[]', true) ?: [];
                ?>
                    <tr class="hover:bg-pantherSurface/40 transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-14 h-14 rounded-xl bg-pureBlack border border-pantherBorder overflow-hidden shrink-0 flex items-center justify-center">
                                    <?php if ($imgUrl !== ''): ?>
                                        <img src="<?= e($imgUrl) ?>" alt="" loading="lazy" decoding="async" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <span class="text-[9px] text-zinc-600 font-bold">SIN IMG</span>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span class="font-mono text-[10px] text-amberGold"><?= e($p['codigo']) ?></span>
                                        <?php if (!empty($p['es_oferta'])): ?>
                                            <span class="px-1.5 py-0.5 rounded bg-amberGold text-pureBlack text-[9px] font-extrabold uppercase">HOT</span>
                                        <?php endif; ?>
                                        <?php foreach (array_slice($badges, 0, 2) as $b): ?>
                                            <span class="px-1.5 py-0.5 rounded bg-pureBlack border border-pantherBorder text-[9px] text-zinc-300 uppercase"><?= e($b) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <p class="font-bold text-sm text-white truncate max-w-[240px]"><?= e($p['nombre']) ?></p>
                                    <p class="text-[11px] text-zinc-400"><?= e($p['marca'] ?: 'Sin marca') ?> · ★ <?= number_format((float)$p['calificacion'], 1) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase <?= $p['tipo'] === 'ropa' ? 'bg-mpBlue/15 text-mpBlue' : 'bg-amberGold/15 text-amberBright' ?>">
                                <?= $p['tipo'] === 'ropa' ? 'Ropa' : 'Botines' ?>
                            </span>
                            <p class="text-zinc-300 mt-1"><?= e($p['categoria_nombre'] ?: 'Sin categoría') ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-display font-bold text-sm text-white"><?= formatARS($p['precio_lista']) ?></p>
                            <p class="text-[11px] text-emeraldDeal font-semibold">Transf: <?= formatARS($trPrice) ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <a href="?c=Admin&a=variantes&producto_id=<?= (int)$p['id'] ?>"
                               class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
                                <span class="font-bold <?= (int)$p['stock_total'] > 0 ? 'text-emeraldDeal' : 'text-red-400' ?>"><?= (int)$p['stock_total'] ?> u.</span>
                                <span class="text-zinc-400">(<?= (int)$p['variantes_count'] ?> var.)</span>
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase <?= $p['estado_publicacion'] === 'activo' ? 'bg-emeraldDeal/15 text-emeraldDeal' : ($p['estado_publicacion'] === 'pausado' ? 'bg-amberGold/15 text-amberBright' : 'bg-zinc-700/40 text-zinc-400') ?>">
                                <?= e($p['estado_publicacion']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                            <a href="?c=Admin&a=placas&producto_id=<?= (int)$p['id'] ?>" class="inline-block px-2.5 py-1.5 rounded-lg bg-purple-500/15 border border-purple-500/40 text-purple-300 font-bold hover:bg-purple-500 hover:text-white transition" title="Crear placa para Instagram, Reels, WhatsApp o Facebook">Placa Redes</a>
                            <a href="?c=Admin&a=variantes&producto_id=<?= (int)$p['id'] ?>" class="inline-block px-2.5 py-1.5 rounded-lg bg-emeraldDeal/15 border border-emeraldDeal/40 text-emeraldDeal font-bold hover:bg-emeraldDeal hover:text-pureBlack transition">Talles/Stock</a>
                            <a href="?c=Admin&a=producto_edit&id=<?= (int)$p['id'] ?>" class="inline-block px-2.5 py-1.5 rounded-lg bg-amberGold/15 border border-amberGold/40 text-amberBright font-bold hover:bg-amberGold hover:text-pureBlack transition">Editar</a>
                            <a href="?c=Admin&a=producto_delete&id=<?= (int)$p['id'] ?>" onclick="return confirm('¿Eliminar este producto, sus variantes e imágenes?');" class="inline-block px-2.5 py-1.5 rounded-lg bg-red-500/15 border border-red-500/40 text-red-400 font-bold hover:bg-red-500 hover:text-white transition">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr>
                        <td colspan="6" class="px-4 py-14 text-center">
                            <p class="font-brand font-bold italic text-lg text-white uppercase">Sin productos en catálogo</p>
                            <p class="text-xs text-zinc-400 mt-1 mb-4">Creá tu primer par de botines o prenda deportiva para empezar.</p>
                            <a href="?c=Admin&a=producto_create" class="inline-block px-5 py-2.5 rounded-full bg-amberGold text-pureBlack font-bold text-xs uppercase">+ Crear Primer Producto</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
