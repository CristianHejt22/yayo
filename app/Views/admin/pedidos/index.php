<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Ventas & Seguimiento</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Listado de Pedidos (<?= count($pedidos) ?>)</h2>
    </div>
</div>

<!-- Filtros -->
<form method="GET" action="index.php" class="bg-pantherCard border border-pantherBorder rounded-2xl p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
    <input type="hidden" name="c" value="Admin">
    <input type="hidden" name="a" value="pedidos">

    <div>
        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Buscar Tracking / Cliente</label>
        <input type="text" name="q" value="<?= e($filters['search'] ?? '') ?>" placeholder="BAG-2026-... o nombre" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Estado Pago</label>
        <select name="estado_pago" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
            <option value="">Todos</option>
            <option value="pendiente" <?= ($filters['estado_pago'] ?? '') === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="pagado" <?= ($filters['estado_pago'] ?? '') === 'pagado' ? 'selected' : '' ?>>Pagado</option>
            <option value="rechazado" <?= ($filters['estado_pago'] ?? '') === 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
            <option value="cancelado" <?= ($filters['estado_pago'] ?? '') === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
        </select>
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Estado Envío</label>
        <select name="estado_envio" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
            <option value="">Todos</option>
            <option value="preparacion" <?= ($filters['estado_envio'] ?? '') === 'preparacion' ? 'selected' : '' ?>>Confirmado / Preparación</option>
            <option value="control_calidad" <?= ($filters['estado_envio'] ?? '') === 'control_calidad' ? 'selected' : '' ?>>Control de Calidad</option>
            <option value="despachado" <?= ($filters['estado_envio'] ?? '') === 'despachado' ? 'selected' : '' ?>>Despachado</option>
            <option value="entregado" <?= ($filters['estado_envio'] ?? '') === 'entregado' ? 'selected' : '' ?>>Entregado</option>
            <option value="retira_local" <?= ($filters['estado_envio'] ?? '') === 'retira_local' ? 'selected' : '' ?>>Retira en Local</option>
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 py-2 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Filtrar</button>
        <a href="?c=Admin&a=pedidos" class="px-3 py-2 rounded-xl bg-pureBlack border border-pantherBorder text-xs text-zinc-300">Limpiar</a>
    </div>
</form>

<div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-4 py-3.5">Tracking / Fecha</th>
                    <th class="px-4 py-3.5">Cliente</th>
                    <th class="px-4 py-3.5">Método</th>
                    <th class="px-4 py-3.5">Total</th>
                    <th class="px-4 py-3.5">Estado Pago</th>
                    <th class="px-4 py-3.5">Tracking Envío</th>
                    <th class="px-4 py-3.5 text-right">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-pantherBorder">
                <?php if (!empty($pedidos)): foreach ($pedidos as $p): ?>
                    <tr class="hover:bg-pantherSurface/40">
                        <td class="px-4 py-3">
                            <p class="font-mono font-bold text-amberBright"><?= e($p['codigo_tracking']) ?></p>
                            <p class="text-[10px] text-zinc-500"><?= date('d/m/Y H:i', strtotime($p['fecha_pedido'])) ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-white"><?= e($p['cliente_nombre']) ?></p>
                            <p class="text-[11px] text-zinc-400"><?= e($p['cliente_email']) ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $p['metodo_pago'] === 'mercadopago' ? 'bg-mpBlue/20 text-mpBlue' : 'bg-emeraldDeal/20 text-emeraldDeal' ?>">
                                <?= e($p['metodo_pago']) ?>
                            </span>
                            <?php if (!empty($p['comprobante_archivo'])): ?>
                                <span class="block text-[10px] text-amberBright mt-0.5">📎 Con comprobante</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 font-display font-bold text-sm text-white"><?= formatARS($p['total']) ?></td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase <?= $p['estado_pago'] === 'pagado' ? 'bg-emeraldDeal/20 text-emeraldDeal' : ($p['estado_pago'] === 'pendiente' ? 'bg-amberGold/20 text-amberBright' : 'bg-red-500/20 text-red-400') ?>">
                                <?= e($p['estado_pago']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full bg-pureBlack border border-pantherBorder text-[10px] font-bold text-zinc-200 uppercase">
                                Paso <?= (int)$p['tracking_paso'] ?>/4 · <?= e(str_replace('_', ' ', $p['estado_envio'])) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="?c=Admin&a=pedido_detalle&id=<?= (int)$p['id'] ?>" class="inline-block px-3 py-1.5 rounded-lg bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-[11px] uppercase">Gestionar</a>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="7" class="px-4 py-12 text-center text-zinc-500">No hay pedidos registrados todavía.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
