<div class="mb-6">
    <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Feedback de Clientes</p>
    <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Reseñas Verificadas (<?= count($resenas) ?>)</h2>
</div>

<form id="rev-edit-form" action="?c=Admin&a=resena_save" method="POST" class="hidden bg-pantherCard border border-amberGold/40 rounded-2xl p-5 mb-6 space-y-3 text-xs">
    <input type="hidden" name="id" id="rev-id" value="0">
    <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
        <h3 id="rev-form-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Editar Reseña</h3>
        <button type="button" onclick="resetResena()" class="text-[11px] text-zinc-400 hover:text-white">Cancelar</button>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div>
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Cliente / Autor</label>
            <input type="text" name="autor" id="rev-autor" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Calificación</label>
            <select name="estrellas" id="rev-stars" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                <option value="5">5 estrellas (★★★★★)</option>
                <option value="4">4 estrellas (★★★★)</option>
                <option value="3">3 estrellas (★★★)</option>
                <option value="2">2 estrellas (★★)</option>
                <option value="1">1 estrella (★)</option>
            </select>
        </div>
        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2 text-zinc-300 cursor-pointer">
                <input type="checkbox" name="aprobado" id="rev-aprobado" value="1" class="accent-[#10B981]">
                <span>Publicada en tienda</span>
            </label>
        </div>
    </div>
    <div>
        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Comentario</label>
        <textarea name="comentario" id="rev-text" rows="2" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white"></textarea>
    </div>
    <div class="flex justify-end">
        <button type="submit" class="px-6 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold uppercase">Guardar Reseña</button>
    </div>
</form>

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
                    <button type="button" onclick='editResena(<?= json_encode($r, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)' class="px-3 py-1.5 rounded-lg bg-pureBlack border border-pantherBorder hover:border-amberGold text-amberBright font-bold">Editar</button>
                    <a href="?c=Admin&a=resena_toggle&id=<?= (int)$r['id'] ?>" class="px-3 py-1.5 rounded-lg bg-amberGold/15 text-amberBright font-bold"><?= !empty($r['aprobado']) ? 'Ocultar' : 'Publicar' ?></a>
                    <a href="?c=Admin&a=resena_delete&id=<?= (int)$r['id'] ?>" onclick="return confirm('¿Eliminar reseña?');" class="px-3 py-1.5 rounded-lg bg-red-500/15 text-red-400 font-bold">Eliminar</a>
                </div>
            </div>
        <?php endforeach; else: ?>
            <p class="p-12 text-center text-xs text-zinc-500">No hay reseñas enviadas por clientes todavía.</p>
        <?php endif; ?>
    </div>
</div>

<script>
    function editResena(r) {
        const form = document.getElementById('rev-edit-form');
        form.classList.remove('hidden');
        document.getElementById('rev-id').value = r.id || 0;
        document.getElementById('rev-form-title').textContent = 'Editar Reseña #' + (r.id || '') + (r.producto_nombre ? ' · ' + r.producto_nombre : '');
        document.getElementById('rev-autor').value = r.autor || '';
        document.getElementById('rev-stars').value = String(r.estrellas || 5);
        document.getElementById('rev-text').value = r.comentario || '';
        document.getElementById('rev-aprobado').checked = Number(r.aprobado) === 1;
        form.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    function resetResena() {
        document.getElementById('rev-edit-form').classList.add('hidden');
        document.getElementById('rev-id').value = '0';
    }
</script>
