<?php
$waPhone = preg_replace('/[^0-9]/', '', $pedido['telefono'] ?? '');
$waMsg = urlencode("Hola {$pedido['cliente_nombre']}! Te escribimos de BOTINES ALTA GAMA por tu pedido {$pedido['codigo_tracking']} (Estado envío: {$pedido['eta_envio']}).");
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Detalle de Pedido #<?= (int)$pedido['id'] ?></p>
        <h2 class="font-brand font-bold italic text-2xl sm:text-3xl text-white uppercase font-mono"><?= e($pedido['codigo_tracking']) ?></h2>
    </div>
    <div class="flex gap-2">
        <?php if ($waPhone !== ''): ?>
            <a href="https://wa.me/<?= e($waPhone) ?>?text=<?= $waMsg ?>" target="_blank" class="px-4 py-2 rounded-full bg-waGreen/15 border border-waGreen/45 text-waGreen font-bold text-xs uppercase hover:bg-waGreen hover:text-pureBlack transition">
                💬 Escribir por WhatsApp
            </a>
        <?php endif; ?>
        <a href="?c=Admin&a=pedidos" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder text-xs font-semibold text-zinc-300 hover:text-white">← Volver</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <!-- Datos Cliente & Desglose -->
    <div class="lg:col-span-6 bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-4 text-xs">
        <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">Cliente & Resumen Financiero</h3>

        <div class="grid grid-cols-2 gap-3 bg-pureBlack border border-pantherBorder rounded-xl p-3.5">
            <div><p class="text-[10px] text-zinc-500 uppercase">Cliente</p><p class="font-bold text-white"><?= e($pedido['cliente_nombre']) ?></p></div>
            <div><p class="text-[10px] text-zinc-500 uppercase">DNI</p><p class="font-semibold text-white"><?= e($pedido['dni'] ?: '-') ?></p></div>
            <div><p class="text-[10px] text-zinc-500 uppercase">Email</p><p class="text-zinc-200 truncate"><?= e($pedido['cliente_email']) ?></p></div>
            <div><p class="text-[10px] text-zinc-500 uppercase">Teléfono</p><p class="text-zinc-200"><?= e($pedido['telefono'] ?: '-') ?></p></div>
            <div class="col-span-2"><p class="text-[10px] text-zinc-500 uppercase">Dirección de Entrega</p><p class="text-white"><?= e($pedido['direccion']) ?> (CP: <?= e($pedido['codigo_postal'] ?: '-') ?> · <?= e($pedido['localidad'] ?: '-') ?>)</p></div>
        </div>

        <div class="space-y-1.5 bg-pureBlack border border-pantherBorder rounded-xl p-3.5">
            <div class="flex justify-between text-zinc-400"><span>Subtotal Lista</span><span class="text-white"><?= formatARS($pedido['subtotal']) ?></span></div>
            <?php if ((float)$pedido['descuento_cupon'] > 0): ?>
                <div class="flex justify-between text-amberBright"><span>Cupón <?= e($pedido['cupon_codigo']) ?></span><span>-<?= formatARS($pedido['descuento_cupon']) ?></span></div>
            <?php endif; ?>
            <?php if ((float)$pedido['descuento_metodo'] > 0): ?>
                <div class="flex justify-between text-emeraldDeal"><span>Descuento Transferencia</span><span>-<?= formatARS($pedido['descuento_metodo']) ?></span></div>
            <?php endif; ?>
            <div class="flex justify-between text-zinc-400"><span>Envío</span><span class="text-white"><?= (float)$pedido['costo_envio'] <= 0 ? 'GRATIS' : formatARS($pedido['costo_envio']) ?></span></div>
            <div class="flex justify-between text-base font-display font-bold text-amberBright pt-2 border-t border-pantherBorder"><span>TOTAL FINAL</span><span><?= formatARS($pedido['total']) ?></span></div>
            <p class="text-[11px] text-zinc-400 pt-1">Método: <strong class="text-white uppercase"><?= e($pedido['metodo_pago']) ?></strong> <?= $pedido['mp_cuotas'] > 1 ? '(' . (int)$pedido['mp_cuotas'] . ' cuotas)' : '' ?></p>
        </div>

        <?php if (!empty($pedido['comprobante_archivo'])): ?>
            <div class="p-3.5 rounded-xl bg-emeraldDeal/10 border border-emeraldDeal/35 flex items-center justify-between gap-3">
                <div>
                    <p class="font-bold text-emeraldDeal">Comprobante de Transferencia Adjunto</p>
                    <p class="text-[11px] text-zinc-300 truncate max-w-xs"><?= e(basename($pedido['comprobante_archivo'])) ?></p>
                </div>
                <a href="<?= e($pedido['comprobante_archivo']) ?>" target="_blank" class="px-3 py-1.5 rounded-lg bg-emeraldDeal text-pureBlack font-bold uppercase text-[10px]">Ver Archivo ↗</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Gestión de Pago y Tracking -->
    <div class="lg:col-span-6 bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-5 text-xs">
        <h3 class="font-brand font-bold italic text-lg text-amberBright uppercase border-b border-pantherBorder pb-2">Gestión de Pago & Tracking</h3>

        <form action="?c=Admin&a=pedido_detalle&id=<?= (int)$pedido['id'] ?>" method="POST" class="p-4 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3">
            <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Estado del Pago</label>
            <div class="flex gap-2">
                <select name="estado_pago" class="flex-1 bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    <option value="pendiente" <?= $pedido['estado_pago'] === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="pagado" <?= $pedido['estado_pago'] === 'pagado' ? 'selected' : '' ?>>Pagado / Aprobado</option>
                    <option value="rechazado" <?= $pedido['estado_pago'] === 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
                    <option value="cancelado" <?= $pedido['estado_pago'] === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emeraldDeal hover:bg-emerald-400 text-pureBlack font-bold uppercase">Actualizar Pago</button>
            </div>
        </form>

        <form action="?c=Admin&a=pedido_detalle&id=<?= (int)$pedido['id'] ?>" method="POST" class="p-4 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Estado Logístico</label>
                <select name="estado_envio" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    <option value="preparacion" <?= $pedido['estado_envio'] === 'preparacion' ? 'selected' : '' ?>>1. Pedido Confirmado / Preparación</option>
                    <option value="control_calidad" <?= $pedido['estado_envio'] === 'control_calidad' ? 'selected' : '' ?>>2. Control de Calidad</option>
                    <option value="despachado" <?= $pedido['estado_envio'] === 'despachado' ? 'selected' : '' ?>>3. Despachado (Correo / Andreani)</option>
                    <option value="entregado" <?= $pedido['estado_envio'] === 'entregado' ? 'selected' : '' ?>>4. Entregado</option>
                    <option value="retira_local" <?= $pedido['estado_envio'] === 'retira_local' ? 'selected' : '' ?>>Retira en Local</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Paso Visible en Modal Tracking (1 a 4)</label>
                <select name="tracking_paso" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    <option value="1" <?= (int)$pedido['tracking_paso'] === 1 ? 'selected' : '' ?>>Paso 1: Pedido Confirmado</option>
                    <option value="2" <?= (int)$pedido['tracking_paso'] === 2 ? 'selected' : '' ?>>Paso 2: Control de Calidad</option>
                    <option value="3" <?= (int)$pedido['tracking_paso'] === 3 ? 'selected' : '' ?>>Paso 3: Despachado</option>
                    <option value="4" <?= (int)$pedido['tracking_paso'] === 4 ? 'selected' : '' ?>>Paso 4: Entregado</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400 mb-1">Texto ETA / N° Guía Correo</label>
                <input type="text" name="eta_envio" value="<?= e($pedido['eta_envio']) ?>" placeholder="Ej: Llega en 24/48hs por Andreani - Guía #1234" class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold uppercase">Guardar Seguimiento & Envío</button>
        </form>
    </div>
</div>

<!-- Ítems del Pedido -->
<div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
    <div class="px-5 py-4 border-b border-pantherBorder">
        <h3 class="font-brand font-bold italic text-lg text-white uppercase">Productos Adquiridos</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                <tr>
                    <th class="px-4 py-3">Producto</th>
                    <th class="px-4 py-3">Talle / Color</th>
                    <th class="px-4 py-3">Precio Unit.</th>
                    <th class="px-4 py-3">Cantidad</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-pantherBorder">
                <?php foreach ($items as $it): ?>
                    <tr>
                        <td class="px-4 py-3 font-semibold text-white"><?= e($it['producto_nombre']) ?></td>
                        <td class="px-4 py-3 text-zinc-300">Talle <strong class="text-amberBright"><?= e($it['talle']) ?></strong> · <?= e($it['color']) ?></td>
                        <td class="px-4 py-3 text-zinc-300"><?= formatARS($it['precio_unitario']) ?></td>
                        <td class="px-4 py-3 font-bold text-white"><?= (int)$it['cantidad'] ?></td>
                        <td class="px-4 py-3 text-right font-display font-bold text-white"><?= formatARS($it['precio_unitario'] * $it['cantidad']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
