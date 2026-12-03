<div class="mb-6">
    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Feedback de Clientes</p>
    <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Reseñas Verificadas (<?= count($resenas) ?>)</h2>
</div>

<div class="bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
    <div class="divide-y divide-pantherBorder">
        <?php if (!empty($resenas)): foreach ($resenas as $r): ?>
            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-pureBlack border border-pantherBorder text-amberBright font-bold"><?= e($r['producto_nombre']) ?></span>
                        <strong class="text-white"><?= e($r['autor']) ?></strong>
                        <span class="text-amberBright"><?= str_repeat('★', (int)$r['estrellas']) ?></span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold uppercase <?= !empty($r['aprobado']) ? 'bg-emeraldDeal/15 text-emeraldDeal' : 'bg-red-500/15 text-red-400' ?>">
                            <?= !empty($r['aprobado']) ? 'Publicada' : 'Oculta' ?>
                        </span>
                    </div>
                    <p class="text-zinc-300 mt-1.5"><?= e($r['comentario']) ?></p>
                </div>
                <div class="flex gap-2 shrink-0">
                    <a href="?c=Admin&a=resena_toggle&id=<?= (int)$r['id'] ?>" class="px-3 py-1.5 rounded-lg bg-amberGold/15 text-amberBright font-bold"><?= !empty($r['aprobado']) ? 'Ocultar' : 'Publicar' ?></a>
                    <a href="?c=Admin&a=resena_delete&id=<?= (int)$r['id'] ?>" onclick="return confirm('¿Eliminar reseña?');" class="px-3 py-1.5 rounded-lg bg-red-500/15 text-red-400 font-bold">Eliminar</a>
                </div>
            </div>
        <?php endforeach; else: ?>
            <p class="p-12 text-center text-xs text-zinc-500">No hay reseñas enviadas por clientes todavía.</p>
        <?php endif; ?>
    </div>
</div>
