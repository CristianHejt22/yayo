<!-- KPI Principales -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400">Ingresos Pagados</p>
            <p class="font-display font-bold text-2xl sm:text-3xl text-emeraldDeal mt-1"><?= formatARS($stats['ingresos_pagados']) ?></p>
            <p class="text-[11px] text-zinc-400 mt-1"><?= (int)$stats['pedidos_total'] ?> pedidos totales</p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-emeraldDeal/15 border border-emeraldDeal/35 flex items-center justify-center text-emeraldDeal font-bold text-xl">$</div>
    </div>

    <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400">Pedidos Pendientes</p>
            <p class="font-display font-bold text-2xl sm:text-3xl text-amberBright mt-1"><?= (int)$stats['pedidos_pendientes'] ?></p>
            <p class="text-[11px] text-zinc-400 mt-1"><a href="?c=Admin&a=pedidos" class="text-amberGold hover:underline">Gestionar pedidos →</a></p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-amberGold/15 border border-amberGold/35 flex items-center justify-center text-amberBright font-bold text-lg">📦</div>
    </div>

    <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400">Catálogo Activo</p>
            <p class="font-display font-bold text-2xl sm:text-3xl text-white mt-1"><?= (int)$stats['productos_activos'] ?> <span class="text-sm text-zinc-500 font-sans">/ <?= (int)$stats['productos_total'] ?></span></p>
            <p class="text-[11px] text-zinc-400 mt-1"><?= (int)$stats['botines_count'] ?> Botines · <?= (int)$stats['ropa_count'] ?> Ropa</p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-mpBlue/15 border border-mpBlue/35 flex items-center justify-center text-mpBlue font-bold text-lg">👟</div>
    </div>

    <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400">Alertas de Stock</p>
            <p class="font-display font-bold text-2xl sm:text-3xl <?= ($stats['variantes_sin_stock'] + $stats['variantes_stock_bajo']) > 0 ? 'text-red-400' : 'text-white' ?> mt-1">
                <?= (int)$stats['variantes_sin_stock'] + (int)$stats['variantes_stock_bajo'] ?>
            </p>
            <p class="text-[11px] text-zinc-400 mt-1"><?= (int)$stats['variantes_sin_stock'] ?> agotadas · <?= (int)$stats['variantes_stock_bajo'] ?> bajas</p>
        </div>
        <div class="w-12 h-12 rounded-2xl bg-red-500/15 border border-red-500/35 flex items-center justify-center text-red-400 font-bold text-lg">⚠</div>
    </div>
</div>

<!-- Estado de Secciones de la Tienda -->
<div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <h2 class="font-brand font-bold italic text-lg uppercase text-white">Estado por Secciones de la Tienda</h2>
            <p class="text-xs text-zinc-400">Control rápido de todas las dependencias visuales y funcionales conectadas al Home.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="?c=Admin&a=placas" class="px-3.5 py-2 rounded-full bg-amberGold/15 border border-amberGold/40 hover:bg-amberGold hover:text-pureBlack text-xs font-bold text-amberBright transition">🎨 Placas Redes Sociales</a>
            <a href="?c=Admin&a=configuracion" class="px-3.5 py-2 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-xs font-semibold text-amberBright transition">⚙ Configuración Global</a>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2.5">
        <a href="?c=Admin&a=taxonomias#categorias" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Categorías</p>
            <p class="font-display font-bold text-lg text-white mt-0.5"><?= (int)$stats['categorias_count'] ?></p>
        </a>
        <a href="?c=Admin&a=taxonomias#colores" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Colores</p>
            <p class="font-display font-bold text-lg text-white mt-0.5"><?= (int)$stats['colores_count'] ?></p>
        </a>
        <a href="?c=Admin&a=taxonomias#tecnologias" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Tecnologías</p>
            <p class="font-display font-bold text-lg text-white mt-0.5"><?= (int)$stats['tecnologias_count'] ?></p>
        </a>
        <a href="?c=Admin&a=sliders" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Hero Slides</p>
            <p class="font-display font-bold text-lg text-amberBright mt-0.5"><?= (int)$stats['slides_count'] ?></p>
        </a>
        <a href="?c=Admin&a=reels" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Reels 9:16</p>
            <p class="font-display font-bold text-lg text-amberBright mt-0.5"><?= (int)$stats['reels_count'] ?></p>
        </a>
        <a href="?c=Admin&a=anuncios" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Anuncios</p>
            <p class="font-display font-bold text-lg text-white mt-0.5"><?= (int)$stats['anuncios_count'] ?></p>
        </a>
        <a href="?c=Admin&a=cupones" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Cupones</p>
            <p class="font-display font-bold text-lg text-emeraldDeal mt-0.5"><?= (int)$stats['cupones_activos'] ?></p>
        </a>
        <a href="?c=Admin&a=ayuda" class="p-3 rounded-xl bg-pureBlack border border-pantherBorder hover:border-amberGold transition">
            <p class="text-[10px] uppercase text-zinc-500 font-bold">Talles / FAQ</p>
            <p class="font-display font-bold text-lg text-white mt-0.5"><?= (int)$stats['talles_guia_count'] ?> / <?= (int)$stats['faqs_count'] ?></p>
        </a>
    </div>
</div>

<?php if ($stats['productos_total'] === 0): ?>
    <!-- Guía Rápida de Puesta en Marcha desde Cero -->
    <div class="bg-gradient-to-br from-pantherCard to-pantherDark border border-amberGold/40 rounded-3xl p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="px-2.5 py-1 rounded-full bg-amberGold/15 border border-amberGold/40 text-amberBright text-[10px] font-bold uppercase tracking-widest">Base de Datos Limpia</span>
                <h3 class="font-brand font-bold italic text-2xl text-white uppercase mt-2">Lista para cargar tu tienda desde cero</h3>
                <p class="text-xs sm:text-sm text-zinc-300 mt-1 max-w-2xl">
                    Empezá cargando tus Categorías, Colores y Tecnologías (o usá el cargador de estructura base en Configuración), luego agregá tus Botines / Ropa Deportiva, vinculá Slides al Hero y subí tus Reels 9:16.
                </p>
            </div>
            <div class="flex flex-wrap gap-2 shrink-0">
                <a href="?c=Admin&a=taxonomias" class="px-4 py-2.5 rounded-full bg-pureBlack border border-pantherBorder hover:border-amberGold text-xs font-bold text-white uppercase">1. Categorías & Colores</a>
                <a href="?c=Admin&a=producto_create" class="px-5 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack text-xs font-bold uppercase">2. + Primer Producto</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Tablas Inferiores: Últimos Pedidos + Stock Bajo -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-pantherBorder flex items-center justify-between">
            <h3 class="font-brand font-bold italic text-lg uppercase text-white">Últimos Pedidos</h3>
            <a href="?c=Admin&a=pedidos" class="text-xs text-amberBright hover:underline">Ver todos →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-4 py-3">Tracking</th>
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Pago</th>
                        <th class="px-4 py-3">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pantherBorder">
                    <?php if (!empty($recentPedidos)): ?>
                        <?php foreach ($recentPedidos as $ped): ?>
                            <tr class="hover:bg-pantherSurface/40">
                                <td class="px-4 py-3 font-mono font-bold text-amberBright"><?= e($ped['codigo_tracking']) ?></td>
                                <td class="px-4 py-3 text-white"><?= e($ped['cliente_nombre']) ?></td>
                                <td class="px-4 py-3 font-display font-bold text-white"><?= formatARS($ped['total']) ?></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase <?= $ped['estado_pago'] === 'pagado' ? 'bg-emeraldDeal/15 text-emeraldDeal' : ($ped['estado_pago'] === 'pendiente' ? 'bg-amberGold/15 text-amberBright' : 'bg-red-500/15 text-red-400') ?>">
                                        <?= e($ped['estado_pago']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="?c=Admin&a=pedido_detalle&id=<?= (int)$ped['id'] ?>" class="text-amberBright hover:underline font-semibold">Gestionar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="px-4 py-8 text-center text-zinc-500">Aún no hay pedidos registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-5 bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-pantherBorder flex items-center justify-between">
            <h3 class="font-brand font-bold italic text-lg uppercase text-white">Variantes Stock Bajo (≤ 5)</h3>
            <a href="?c=Admin&a=productos" class="text-xs text-amberBright hover:underline">Catálogo →</a>
        </div>
        <div class="divide-y divide-pantherBorder">
            <?php if (!empty($lowStock)): ?>
                <?php foreach ($lowStock as $v): ?>
                    <div class="px-5 py-3 flex items-center justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-white truncate"><?= e($v['producto_nombre']) ?></p>
                            <p class="text-[11px] text-zinc-400">Talle <?= e($v['talle']) ?> · <?= e($v['color_nombre']) ?></p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2 py-0.5 rounded-full font-bold text-[10px] <?= (int)$v['stock'] <= 0 ? 'bg-red-500/20 text-red-400' : 'bg-amberGold/20 text-amberBright' ?>">
                                <?= (int)$v['stock'] ?> u.
                            </span>
                            <a href="?c=Admin&a=variantes&producto_id=<?= (int)$v['producto_id'] ?>" class="px-2.5 py-1 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-[10px] font-bold">Reponer</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="px-5 py-8 text-center text-xs text-zinc-500">No hay alertas de stock bajo.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
