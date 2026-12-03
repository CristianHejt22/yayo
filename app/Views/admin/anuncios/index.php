<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 space-y-6">
        <!-- Barra Superior Fija -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3">
            <h2 class="font-brand font-bold italic text-lg text-amberBright uppercase">1. Barra Superior de Anuncios (Top Marquee)</h2>
            <div class="divide-y divide-pantherBorder">
                <?php
                $topBars = array_filter($anuncios, fn($a) => $a['ubicacion'] === 'top_bar');
                if (!empty($topBars)): foreach ($topBars as $a): ?>
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="text-base"><?= e($a['icono_emoji'] ?: '•') ?></span>
                            <span class="text-white font-medium"><?= e($a['texto']) ?></span>
                            <?= empty($a['activo']) ? '<span class="text-[10px] text-zinc-500">(Oculto)</span>' : '' ?>
                        </div>
                        <div class="flex gap-1.5 shrink-0">
                            <button type="button" onclick='editAnuncio(<?= json_encode($a, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="px-2.5 py-1 rounded bg-amberGold/15 text-amberBright font-bold">Editar</button>
                            <a href="?c=Admin&a=anuncio_delete&id=<?= (int)$a['id'] ?>" onclick="return confirm('¿Eliminar?');" class="px-2.5 py-1 rounded bg-red-500/15 text-red-400 font-bold">✕</a>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <p class="py-6 text-center text-xs text-zinc-500">Sin anuncios superiores aún.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cinta Marquesina Hero -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3">
            <h2 class="font-brand font-bold italic text-lg text-emeraldDeal uppercase">2. Cinta Marquesina debajo del Hero</h2>
            <div class="divide-y divide-pantherBorder">
                <?php
                $heroMarq = array_filter($anuncios, fn($a) => $a['ubicacion'] === 'hero_marquee');
                if (!empty($heroMarq)): foreach ($heroMarq as $a): ?>
                    <div class="py-3 flex items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-<?= e($a['color_punto']) ?>"></span>
                            <span class="text-white font-bold uppercase tracking-wider"><?= e($a['texto']) ?></span>
                            <?= empty($a['activo']) ? '<span class="text-[10px] text-zinc-500">(Oculto)</span>' : '' ?>
                        </div>
                        <div class="flex gap-1.5 shrink-0">
                            <button type="button" onclick='editAnuncio(<?= json_encode($a, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="px-2.5 py-1 rounded bg-amberGold/15 text-amberBright font-bold">Editar</button>
                            <a href="?c=Admin&a=anuncio_delete&id=<?= (int)$a['id'] ?>" onclick="return confirm('¿Eliminar?');" class="px-2.5 py-1 rounded bg-red-500/15 text-red-400 font-bold">✕</a>
                        </div>
                    </div>
                <?php endforeach; else: ?>
                    <p class="py-6 text-center text-xs text-zinc-500">Sin frases en la cinta marquesina del Hero.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Form Anuncio -->
    <div class="lg:col-span-5">
        <form action="?c=Admin&a=anuncio_save" method="POST" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-4 lg:sticky lg:top-24">
            <input type="hidden" name="id" id="an-id" value="0">
            <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
                <h3 id="an-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Nuevo Anuncio</h3>
                <button type="button" onclick="resetAnuncio()" class="text-xs text-zinc-400 hover:text-white">Limpiar</button>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Ubicación</label>
                <select name="ubicacion" id="an-ub" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                    <option value="top_bar">Barra Superior Fija</option>
                    <option value="hero_marquee">Cinta Marquesina bajo Hero</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Texto del Anuncio *</label>
                <input type="text" name="texto" id="an-texto" required placeholder="Ej: Envío GRATIS superando $150.000" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
            </div>
            <div class="grid grid-cols-3 gap-2">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Emoji (Top Bar)</label>
                    <input type="text" name="icono_emoji" id="an-emoji" placeholder="🚚" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Punto Color</label>
                    <select name="color_punto" id="an-color" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <option value="amberGold">Ámbar Gold</option>
                        <option value="amberBright">Ámbar Brillante</option>
                        <option value="emeraldDeal">Esmeralda</option>
                        <option value="mpBlue">Azul MP</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Orden</label>
                    <input type="number" name="orden" id="an-orden" value="0" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
            </div>
            <label class="flex items-center gap-2 text-xs text-zinc-200 cursor-pointer">
                <input type="checkbox" name="activo" id="an-activo" value="1" checked class="accent-[#F5A623]"> Anuncio Activo
            </label>
            <button type="submit" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Guardar Anuncio</button>
        </form>
    </div>
</div>

<script>
    function editAnuncio(a) {
        document.getElementById('an-title').textContent = 'Editar Anuncio #' + a.id;
        document.getElementById('an-id').value = a.id;
        document.getElementById('an-ub').value = a.ubicacion;
        document.getElementById('an-texto').value = a.texto;
        document.getElementById('an-emoji').value = a.icono_emoji || '';
        document.getElementById('an-color').value = a.color_punto;
        document.getElementById('an-orden').value = a.orden;
        document.getElementById('an-activo').checked = Number(a.activo) === 1;
    }
    function resetAnuncio() {
        document.getElementById('an-title').textContent = 'Nuevo Anuncio';
        document.getElementById('an-id').value = 0;
        document.getElementById('an-texto').value = '';
        document.getElementById('an-emoji').value = '';
    }
</script>
