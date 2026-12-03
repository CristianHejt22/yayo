<div class="flex items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Moderación de Comunidad</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Comentarios Reel #<?= (int)$reel['id'] ?> (<?= e($reel['producto_nombre'] ?? '') ?>)</h2>
    </div>
    <a href="?c=Admin&a=reels" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder text-xs font-semibold text-zinc-300 hover:text-white">← Volver a Reels</a>
</div>

<div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
    <div class="divide-y divide-pantherBorder">
        <?php if (!empty($comentarios)): foreach ($comentarios as $c): ?>
            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div>
                    <div class="flex items-center gap-2">
                        <strong class="text-white"><?= e($c['autor']) ?></strong>
                        <span class="text-[10px] text-zinc-500"><?= date('d/m/Y H:i', strtotime($c['fecha_creacion'])) ?></span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase <?= !empty($c['aprobado']) ? 'bg-emeraldDeal/15 text-emeraldDeal' : 'bg-red-500/15 text-red-400' ?>">
                            <?= !empty($c['aprobado']) ? 'Visible' : 'Oculto' ?>
                        </span>
                    </div>
                    <p class="text-zinc-300 mt-1"><?= e($c['comentario']) ?></p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <a href="?c=Admin&a=reel_comentario_toggle&id=<?= (int)$c['id'] ?>&reel_id=<?= (int)$reel['id'] ?>" class="px-3 py-1.5 rounded-lg bg-amberGold/15 text-amberBright font-bold">
                        <?= !empty($c['aprobado']) ? 'Ocultar' : 'Aprobar' ?>
                    </a>
                    <a href="?c=Admin&a=reel_comentario_delete&id=<?= (int)$c['id'] ?>&reel_id=<?= (int)$reel['id'] ?>" onclick="return confirm('¿Eliminar comentario?');" class="px-3 py-1.5 rounded-lg bg-red-500/15 text-red-400 font-bold">Eliminar</a>
                </div>
            </div>
        <?php endforeach; else: ?>
            <p class="p-10 text-center text-xs text-zinc-500">Este Reel aún no tiene comentarios.</p>
        <?php endif; ?>
    </div>
</div>
