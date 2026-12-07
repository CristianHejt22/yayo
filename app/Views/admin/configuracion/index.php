<div class="space-y-6">
    <form action="?c=Admin&a=configuracion" method="POST" class="space-y-6">

        <!-- 1. Identidad & Splash Screen -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
            <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase border-b border-pantherBorder pb-2">1. Identidad de Tienda, WhatsApp & Splash Screen</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Nombre de la Tienda</label>
                    <input type="text" name="nombre_tienda" value="<?= e($config['nombre_tienda'] ?? '') ?>" required class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Subtítulo / Title</label>
                    <input type="text" name="subtitulo_tienda" value="<?= e($config['subtitulo_tienda'] ?? '') ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Instagram Oficial (sin @)</label>
                    <input type="text" name="usuario_social" value="<?= e($config['usuario_social'] ?? 'botines_altagama.ok') ?>" placeholder="botines_altagama.ok" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">WhatsApp Oficial (código país sin +)</label>
                    <input type="text" name="whatsapp_numero" value="<?= e($config['whatsapp_numero'] ?? '54923992528515') ?>" placeholder="54923992528515" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Email de Contacto</label>
                    <input type="email" name="email_contacto" value="<?= e($config['email_contacto'] ?? '') ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Texto Footer</label>
                    <input type="text" name="footer_texto" value="<?= e($config['footer_texto'] ?? '') ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white">
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3 text-xs">
                <label class="flex items-center gap-2 font-bold text-amberBright cursor-pointer">
                    <input type="checkbox" name="splash_activo" value="1" <?= !empty($config['splash_activo']) ? 'checked' : '' ?> class="accent-[#F5A623]">
                    Mostrar Splash Screen animado de bienvenida al ingresar a la tienda
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="splash_titulo" value="<?= e($config['splash_titulo'] ?? '') ?>" placeholder="Título Splash" class="bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-white">
                    <input type="text" name="splash_subtitulo" value="<?= e($config['splash_subtitulo'] ?? '') ?>" placeholder="Subtítulo Splash" class="bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-white">
                </div>
                <input type="hidden" name="whatsapp_mensaje_default" value="<?= e($config['whatsapp_mensaje_default'] ?? '') ?>">
            </div>
        </div>

        <!-- 2. Envíos & Código Postal -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
            <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase border-b border-pantherBorder pb-2">2. Reglas de Envío & Calculadora CP</h2>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Envío GRATIS desde ($ ARS)</label>
                    <input type="number" step="1" name="envio_gratis_desde" value="<?= e($config['envio_gratis_desde'] ?? 150000) ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white font-display font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Costo Envío Base ($)</label>
                    <input type="number" step="1" name="envio_costo_base" value="<?= e($config['envio_costo_base'] ?? 8500) ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white font-display font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Costo Envío Preferencial ($)</label>
                    <input type="number" step="1" name="envio_costo_preferencial" value="<?= e($config['envio_costo_preferencial'] ?? 6500) ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white font-display font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Prefijos CP Preferencial (coma)</label>
                    <input type="text" name="envio_prefijos_preferenciales" value="<?= e($config['envio_prefijos_preferenciales'] ?? '1,8') ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white font-mono">
                </div>
            </div>
        </div>

        <!-- 3. Pagos: Transferencia & Mercado Pago -->
        <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 sm:p-6 space-y-4">
            <h2 class="font-brand font-bold italic text-xl text-amberBright uppercase border-b border-pantherBorder pb-2">3. Transferencia Bancaria & Mercado Pago</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end text-xs">
                <div>
                    <label class="block text-[10px] font-bold uppercase text-emeraldDeal mb-1">% Descuento Transferencia</label>
                    <input type="number" step="0.5" name="descuento_transferencia_pct" value="<?= e($config['descuento_transferencia_pct'] ?? 15) ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-mpBlue mb-1">Cuotas Sin Interés</label>
                    <input type="number" min="1" max="24" name="cuotas_sin_interes" value="<?= e($config['cuotas_sin_interes'] ?? 6) ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Alias Transferencia</label>
                    <input type="text" name="transferencia_alias" value="<?= e($config['transferencia_alias'] ?? '') ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-amberBright font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">CVU / CBU</label>
                    <input type="text" name="transferencia_cvu" value="<?= e($config['transferencia_cvu'] ?? '') ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white font-mono">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Titular Cuenta</label>
                    <input type="text" name="transferencia_titular" value="<?= e($config['transferencia_titular'] ?? '') ?>" class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-3 py-2.5 text-white">
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-pureBlack border border-mpBlue/35 space-y-3 text-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="flex items-center gap-2 font-bold text-mpBlue cursor-pointer">
                        <input type="checkbox" name="mp_activo" value="1" <?= !empty($config['mp_activo']) ? 'checked' : '' ?> class="accent-[#009EE3]">
                        Habilitar Mercado Pago en Checkout
                    </label>
                    <select name="mp_modo" class="bg-pantherCard border border-pantherBorder rounded-xl px-3 py-1.5 text-xs text-white">
                        <option value="sandbox" <?= ($config['mp_modo'] ?? 'sandbox') === 'sandbox' ? 'selected' : '' ?>>Modo Sandbox / Simulación Local</option>
                        <option value="produccion" <?= ($config['mp_modo'] ?? '') === 'produccion' ? 'selected' : '' ?>>Modo Producción (Checkout Pro API)</option>
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Mercado Pago Public Key</label>
                        <input type="text" name="mp_public_key" value="<?= e($config['mp_public_key'] ?? '') ?>" placeholder="APP_USR-... o TEST-..." class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 font-mono text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-zinc-400 mb-1">Mercado Pago Access Token (Para Checkout Pro y Webhook)</label>
                        <input type="password" name="mp_access_token" value="<?= e($config['mp_access_token'] ?? '') ?>" placeholder="APP_USR-... o TEST-..." class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 font-mono text-white">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="px-8 py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em] transition shadow-[0_0_25px_rgba(245,166,35,0.3)]">
            GUARDAR CONFIGURACIÓN GLOBAL
        </button>
    </form>

    <!-- Herramienta Opcional: Cargar Estructura Base -->
    <div class="bg-pantherCard border border-pantherBorder rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-brand font-bold italic text-base text-white uppercase">Asistente Opcional: Estructura Base de Botines & Ropa</h3>
            <p class="text-xs text-zinc-400 mt-0.5">Si no querés tipear manualmente las categorías iniciales, colores (Negro/Dorado/etc.), tecnologías, tabla de talles y cupón PANTERA10, podés cargarlos con un clic (no crea productos falsos).</p>
        </div>
        <form action="?c=Admin&a=configuracion" method="POST" onsubmit="return confirm('¿Cargar categorías, colores, tecnologías, talles, anuncios y cupón base?');">
            <input type="hidden" name="seed_base_structure" value="1">
            <button type="submit" class="px-5 py-2.5 rounded-full bg-pureBlack border border-amberGold/50 hover:bg-amberGold hover:text-pureBlack text-amberBright font-bold text-xs uppercase whitespace-nowrap transition">
                Cargar Estructura Base
            </button>
        </form>
    </div>
</div>
