<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-amberGold">Base de Datos de Compradores</p>
        <h2 class="font-brand font-bold italic text-2xl text-white uppercase">Clientes Registrados (<?= count($clientes) ?>)</h2>
    </div>
    <button type="button" onclick="openNewClienteForm()" class="px-5 py-2.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.16em] transition">
        + Nuevo Cliente
    </button>
</div>

<!-- Buscador -->
<form method="GET" action="index.php" class="bg-pantherCard border border-pantherBorder rounded-2xl p-4 mb-5 flex flex-wrap gap-3 items-center">
    <input type="hidden" name="c" value="Admin">
    <input type="hidden" name="a" value="clientes">
    <input type="text" name="q" value="<?= e($search ?? '') ?>" placeholder="Buscar por nombre, email, teléfono, DNI o localidad..."
           class="flex-1 min-w-[220px] bg-pureBlack border border-pantherBorder rounded-xl px-3.5 py-2 text-xs text-white focus:outline-none focus:border-amberGold">
    <button type="submit" class="px-5 py-2 rounded-xl bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Buscar</button>
    <?php if (!empty($search)): ?>
        <a href="?c=Admin&a=clientes" class="px-3.5 py-2 rounded-xl bg-pureBlack border border-pantherBorder text-xs text-zinc-300 hover:text-white">Limpiar</a>
    <?php endif; ?>
</form>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
    <!-- Tabla de Clientes -->
    <div class="xl:col-span-8 bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-4 py-3.5">Nombre / DNI</th>
                        <th class="px-4 py-3.5">Contacto</th>
                        <th class="px-4 py-3.5">Dirección / CP</th>
                        <th class="px-4 py-3.5">Pedidos</th>
                        <th class="px-4 py-3.5">Total Pagado</th>
                        <th class="px-4 py-3.5 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pantherBorder">
                    <?php if (!empty($clientes)): foreach ($clientes as $cli):
                        $waNum = preg_replace('/[^0-9]/', '', (string)($cli['telefono'] ?? ''));
                    ?>
                        <tr class="hover:bg-pantherSurface/40">
                            <td class="px-4 py-3">
                                <p class="font-bold text-white"><?= e($cli['nombre']) ?></p>
                                <p class="text-[10px] text-zinc-500">DNI: <?= e($cli['dni'] ?: '-') ?></p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-zinc-200"><?= e($cli['email']) ?></p>
                                <?php if ($waNum !== ''): ?>
                                    <a href="https://wa.me/<?= e($waNum) ?>" target="_blank" class="text-[11px] text-waGreen hover:underline">💬 <?= e($cli['telefono']) ?></a>
                                <?php else: ?>
                                    <span class="text-[11px] text-zinc-500">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 text-zinc-300">
                                <?= e($cli['direccion'] ?: '-') ?>
                                <span class="block text-[10px] text-zinc-500">CP <?= e($cli['codigo_postal'] ?: '-') ?> · <?= e($cli['localidad'] ?: '-') ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <?php if ((int)$cli['total_pedidos'] > 0): ?>
                                    <a href="?c=Admin&a=pedidos&q=<?= urlencode($cli['email']) ?>" class="font-bold text-amberBright hover:underline"><?= (int)$cli['total_pedidos'] ?> ped.</a>
                                <?php else: ?>
                                    <span class="text-zinc-500">0</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3 font-display font-bold text-emeraldDeal"><?= formatARS($cli['total_gastado']) ?></td>
                            <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                                <button type="button" onclick='editCliente(<?= json_encode($cli, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="px-2.5 py-1 rounded-lg bg-amberGold/15 text-amberBright font-bold hover:bg-amberGold hover:text-pureBlack">Editar</button>
                                <a href="?c=Admin&a=cliente_delete&id=<?= (int)$cli['id'] ?>" onclick="return confirm('¿Eliminar este cliente?');" class="px-2.5 py-1 rounded-lg bg-red-500/15 text-red-400 font-bold hover:bg-red-500 hover:text-white">✕</a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" class="px-4 py-12 text-center text-zinc-500">Sin clientes registrados todavía. Se crean automáticamente en compras o podés registrarlos desde el panel lateral.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Formulario Alta / Edición Cliente -->
    <form action="?c=Admin&a=cliente_save" method="POST" class="xl:col-span-4 bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5 h-fit">
        <input type="hidden" name="id" id="cli-id" value="0">
        <div class="flex items-center justify-between border-b border-pantherBorder pb-2">
            <h3 id="cli-form-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Nuevo Cliente</h3>
            <button type="button" id="cli-cancel-btn" onclick="openNewClienteForm()" class="text-xs text-zinc-400 hover:text-white">Limpiar</button>
        </div>

        <div>
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Nombre y Apellido *</label>
            <input type="text" name="nombre" id="cli-nombre" required placeholder="Ej: Juan Pérez" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Email *</label>
            <input type="email" name="email" id="cli-email" required placeholder="cliente@correo.com" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">WhatsApp / Teléfono</label>
                <input type="text" name="telefono" id="cli-tel" placeholder="54911..." class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">DNI / CUIT</label>
                <input type="text" name="dni" id="cli-dni" placeholder="38123456" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
            </div>
        </div>
        <div>
            <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Dirección de Entrega</label>
            <input type="text" name="direccion" id="cli-dir" placeholder="Calle, altura, piso/depto" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Código Postal</label>
                <input type="text" name="codigo_postal" id="cli-cp" placeholder="1425" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Localidad / Prov.</label>
                <input type="text" name="localidad" id="cli-loc" placeholder="Bahía Blanca / GBA" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white focus:border-amberGold">
            </div>
        </div>

        <button type="submit" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-wider transition">Guardar Cliente</button>
    </form>
</div>

<script>
    function openNewClienteForm() {
        document.getElementById('cli-form-title').textContent = 'Nuevo Cliente';
        document.getElementById('cli-cancel-btn').classList.add('hidden');
        document.getElementById('cli-id').value = '0';
        ['cli-nombre', 'cli-email', 'cli-tel', 'cli-dni', 'cli-dir', 'cli-cp', 'cli-loc'].forEach(id => {
            document.getElementById(id).value = '';
        });
    }

    function editCliente(c) {
        document.getElementById('cli-form-title').textContent = 'Editar Cliente #' + c.id;
        document.getElementById('cli-cancel-btn').classList.remove('hidden');
        document.getElementById('cli-id').value = c.id || 0;
        document.getElementById('cli-nombre').value = c.nombre || '';
        document.getElementById('cli-email').value = c.email || '';
        document.getElementById('cli-tel').value = c.telefono || '';
        document.getElementById('cli-dni').value = c.dni || '';
        document.getElementById('cli-dir').value = c.direccion || '';
        document.getElementById('cli-cp').value = c.codigo_postal || '';
        document.getElementById('cli-loc').value = c.localidad || '';
        document.getElementById('cli-form-title').scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
</script>
