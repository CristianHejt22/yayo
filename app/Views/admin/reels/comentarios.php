<div class="flex items-center justify-between gap-3 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Moderación de Comunidad</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Comentarios Reel #<?= (int)$reel['id'] ?> (<?= e($reel['producto_nombre'] ?? '') ?>)</h2>
    </div>
    <a href="?c=Admin&a=reels" class="px-4 py-2 rounded-full bg-pantherCard border border-pantherBorder text-xs font-semibold text-zinc-300 hover:text-white">← Volver a Reels</a>
</div>

<form id="rc-edit-form" action="?c=Admin&a=reel_comentario_save" method="POST" class="hidden bg-pantherCard border border-amberGold/40 rounded-2xl p-4 mb-6 space-y-3 text-xs">
    <input type="hidden" name="reel_id" value="<?= (int)$reel['id'] ?>">
    <input type="hidden" name="id" id="rc-id" value="0">
    <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
        <h3 class="font-brand font-bold italic text-base text-amberBright uppercase">Editar Comentario</h3>
        <button type="button" onclick="resetReelComentario()" class="text-[11px] text-zinc-400 hover:text-white">Cancelar</button>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
        <div>
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Autor</label>
            <input type="text" name="autor" id="rc-autor" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Comentario</label>
            <input type="text" name="comentario" id="rc-text" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
        </div>
    </div>
    <div class="flex items-center justify-between pt-1">
        <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
            <input type="checkbox" name="aprobado" id="rc-aprobado" value="1" class="accent-[#10B981]">
            <span>Visible en el Reel público</span>
        </label>
        <button type="submit" class="px-5 py-2 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold uppercase">Guardar Cambios</button>
    </div>
</form>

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
                    <button type="button" onclick='editReelComentario(<?= json_encode($c, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-3 py-1.5 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-amberBright font-bold">Editar</button>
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

<script>
    function editReelComentario(c) {
        const form = document.getElementById('rc-edit-form');
        form.classList.remove('hidden');
        document.getElementById('rc-id').value = c.id || 0;
        document.getElementById('rc-autor').value = c.autor || '';
        document.getElementById('rc-text').value = c.comentario || '';
        document.getElementById('rc-aprobado').checked = Number(c.aprobado) === 1;
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    function resetReelComentario() {
        document.getElementById('rc-edit-form').classList.add('hidden');
        document.getElementById('rc-id').value = '0';
    }
</script>
