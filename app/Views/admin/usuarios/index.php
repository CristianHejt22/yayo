<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 bg-pantherCard border border-pantherBorder rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-pantherBorder">
            <h2 class="font-brand font-bold italic text-xl text-white uppercase">Administradores (<?= count($usuarios) ?>)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-pureBlack text-[10px] uppercase tracking-wider text-zinc-400">
                    <tr>
                        <th class="px-4 py-3">Nombre / Email</th>
                        <th class="px-4 py-3">Rol</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-pantherBorder">
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-bold text-white"><?= e($u['nombre']) ?></p>
                                <p class="text-[11px] text-zinc-400"><?= e($u['email']) ?></p>
                            </td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-amberGold/15 text-amberBright text-[10px] font-bold uppercase"><?= e($u['rol']) ?></span></td>
                            <td class="px-4 py-3"><?= !empty($u['activo']) ? '<span class="text-emeraldDeal font-bold">Activo</span>' : '<span class="text-red-400">Inactivo</span>' ?></td>
                            <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                                <button type="button" onclick='editUser(<?= json_encode($u, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)' class="px-2.5 py-1 rounded bg-amberGold/15 text-amberBright font-bold">Editar</button>
                                <?php if ((int)$u['id'] !== (int)($_SESSION['admin_user']['id'] ?? 0)): ?>
                                    <a href="?c=Admin&a=usuario_delete&id=<?= (int)$u['id'] ?>" onclick="return confirm('¿Eliminar administrador?');" class="px-2.5 py-1 rounded bg-red-500/15 text-red-400 font-bold">✕</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="lg:col-span-5">
        <form action="?c=Admin&a=usuario_save" method="POST" class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 space-y-3.5">
            <input type="hidden" name="id" id="usr-id" value="0">
            <div class="flex justify-between items-center border-b border-pantherBorder pb-2">
                <h3 id="usr-title" class="font-brand font-bold italic text-lg text-amberBright uppercase">Nuevo Administrador</h3>
                <button type="button" onclick="resetUser()" class="text-xs text-zinc-400 hover:text-white">Limpiar</button>
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Nombre *</label>
                <input type="text" name="nombre" id="usr-nom" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Email *</label>
                <input type="email" name="email" id="usr-email" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Rol</label>
                    <select name="rol" id="usr-rol" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                        <option value="superadmin">Superadmin</option>
                        <option value="editor">Editor</option>
                        <option value="operador">Operador</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Contraseña <span id="pwd-hint">(Req.)</span></label>
                    <input type="password" name="password" id="usr-pwd" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2 text-xs text-white">
                </div>
            </div>
            <label class="flex items-center gap-2 text-xs text-zinc-200 cursor-pointer"><input type="checkbox" name="activo" id="usr-act" value="1" checked class="accent-[#F5A623]"> Usuario Activo</label>
            <button type="submit" class="w-full py-3 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase">Guardar Usuario</button>
        </form>
    </div>
</div>

<script>
    function editUser(u) {
        document.getElementById('usr-title').textContent = 'Editar ' + u.nombre;
        document.getElementById('usr-id').value = u.id;
        document.getElementById('usr-nom').value = u.nombre;
        document.getElementById('usr-email').value = u.email;
        document.getElementById('usr-rol').value = u.rol;
        document.getElementById('usr-act').checked = Number(u.activo) === 1;
        document.getElementById('usr-pwd').value = '';
        document.getElementById('pwd-hint').textContent = '(Opcional)';
    }
    function resetUser() {
        document.getElementById('usr-title').textContent = 'Nuevo Administrador';
        document.getElementById('usr-id').value = 0;
        document.getElementById('usr-nom').value = '';
        document.getElementById('usr-email').value = '';
        document.getElementById('usr-pwd').value = '';
        document.getElementById('pwd-hint').textContent = '(Req.)';
    }
</script>
