<div class="mb-6">
    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Base de Datos de Compradores</p>
    <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Clientes Registrados (<?= count($clientes) ?>)</h2>
</div>

<div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-4 py-3.5">Nombre / DNI</th>
                    <th class="px-4 py-3.5">Contacto</th>
                    <th class="px-4 py-3.5">Dirección / CP</th>
                    <th class="px-4 py-3.5">Pedidos</th>
                    <th class="px-4 py-3.5">Total Pagado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-pantherBorder">
                <?php if (!empty($clientes)): foreach ($clientes as $cli): ?>
                    <tr class="hover:bg-pantherSurface/40">
                        <td class="px-4 py-3">
                            <p class="font-bold text-white"><?= e($cli['nombre']) ?></p>
                            <p class="text-[10px] text-zinc-500">DNI: <?= e($cli['dni'] ?: '-') ?></p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-zinc-200"><?= e($cli['email']) ?></p>
                            <p class="text-[11px] text-waGreen"><?= e($cli['telefono'] ?: '-') ?></p>
                        </td>
                        <td class="px-4 py-3 text-zinc-300">
                            <?= e($cli['direccion'] ?: '-') ?>
                            <span class="block text-[10px] text-zinc-500">CP <?= e($cli['codigo_postal'] ?: '-') ?> · <?= e($cli['localidad'] ?: '-') ?></span>
                        </td>
                        <td class="px-4 py-3 font-bold text-amberBright"><?= (int)$cli['total_pedidos'] ?></td>
                        <td class="px-4 py-3 font-display font-bold text-emeraldDeal"><?= formatARS($cli['total_gastado']) ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="px-4 py-12 text-center text-zinc-500">Aún no hay clientes registrados. Se crean automáticamente al finalizar una compra.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
