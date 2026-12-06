<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Panel Admin') ?> | <?= e($config['nombre_tienda'] ?? 'BOTINES ALTA GAMA') ?></title>
    <link rel="icon" type="image/png" href="public/assets/img/panther-logo.png?v=3">
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.tailwindcss.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Oswald:ital,wght@0,600;0,700;1,700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'], brand: ['Oswald', 'sans-serif'] },
                    colors: {
                        pureBlack: '#050505',
                        pantherDark: '#111114',
                        pantherCard: '#18181D',
                        pantherSurface: '#222229',
                        pantherBorder: '#26262C',
                        amberGold: '#F5A623',
                        amberBright: '#FFB800',
                        amberDeep: '#D97706',
                        mpBlue: '#009EE3',
                        emeraldDeal: '#10B981',
                        waGreen: '#25D366',
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #050505; color: #FFFFFF; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #050505; }
        ::-webkit-scrollbar-thumb { background: #26262C; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #F5A623; }
        .glass-nav { background: rgba(5, 5, 5, 0.9); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); }
    </style>
</head>
<body class="font-sans antialiased selection:bg-amberGold selection:text-pureBlack min-h-screen flex bg-pureBlack text-white">

    <?php
    $navGroups = [
        'GENERAL' => [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => '?c=Admin&a=index', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ],
        'CATÁLOGO & INVENTARIO' => [
            ['key' => 'productos', 'label' => 'Productos & Variantes', 'href' => '?c=Admin&a=productos', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
            ['key' => 'taxonomias', 'label' => 'Categorías, Colores & Tags', 'href' => '?c=Admin&a=taxonomias', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z'],
        ],
        'VITRINA & CONTENIDO' => [
            ['key' => 'sliders', 'label' => 'Hero Slider Principal', 'href' => '?c=Admin&a=sliders', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
            ['key' => 'reels', 'label' => 'Reels en Acción 9:16', 'href' => '?c=Admin&a=reels', 'icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z'],
            ['key' => 'placas', 'label' => 'Placas Redes Sociales', 'href' => '?c=Admin&a=placas', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
            ['key' => 'anuncios', 'label' => 'Anuncios & Marquesinas', 'href' => '?c=Admin&a=anuncios', 'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
            ['key' => 'ayuda', 'label' => 'Guía de Talles & FAQ', 'href' => '?c=Admin&a=ayuda', 'icon' => 'M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ],
        'VENTAS & CLIENTES' => [
            ['key' => 'pedidos', 'label' => 'Pedidos & Tracking', 'href' => '?c=Admin&a=pedidos', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ['key' => 'clientes', 'label' => 'Clientes', 'href' => '?c=Admin&a=clientes', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
            ['key' => 'cupones', 'label' => 'Cupones', 'href' => '?c=Admin&a=cupones', 'icon' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
            ['key' => 'resenas', 'label' => 'Reseñas Verificadas', 'href' => '?c=Admin&a=resenas', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
        ],
        'SISTEMA' => [
            ['key' => 'configuracion', 'label' => 'Configuración & Pagos', 'href' => '?c=Admin&a=configuracion', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
            ['key' => 'usuarios', 'label' => 'Administradores', 'href' => '?c=Admin&a=usuarios', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
        ],
    ];
    ?>

    <!-- Backdrop móvil -->
    <div id="admin-backdrop" onclick="toggleAdminSidebar(false)" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-40 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="admin-sidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 shrink-0 bg-pantherDark border-r border-pantherBorder flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
        <div class="p-4 border-b border-pantherBorder flex items-center justify-between">
            <a href="?c=Admin&a=index" class="flex items-center gap-2.5 group">
                <?= getPantherLogoSvg('w-10 h-10') ?>
                <div class="flex flex-col leading-none">
                    <span class="font-brand font-bold italic text-lg text-white tracking-wider group-hover:text-amberBright transition">BOTINES</span>
                    <span class="text-[8px] font-bold text-amberGold tracking-[0.3em] mt-0.5 uppercase">PANEL ADMIN</span>
                </div>
            </a>
            <button onclick="toggleAdminSidebar(false)" class="lg:hidden p-1.5 text-zinc-400 hover:text-white">✕</button>
        </div>

        <nav class="flex-1 overflow-y-auto p-3 space-y-5">
            <?php foreach ($navGroups as $groupLabel => $items): ?>
                <div>
                    <p class="px-3 mb-1.5 text-[9px] font-bold uppercase tracking-[0.22em] text-zinc-500"><?= e($groupLabel) ?></p>
                    <div class="space-y-1">
                        <?php foreach ($items as $item):
                            $isActive = ($activeSection ?? '') === $item['key'];
                        ?>
                            <a href="<?= e($item['href']) ?>"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $isActive ? 'bg-amberGold text-pureBlack shadow-[0_0_20px_rgba(245,166,35,0.28)]' : 'text-zinc-300 hover:bg-pantherCard hover:text-amberBright' ?>">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="<?= e($item['icon']) ?>"/>
                                </svg>
                                <span class="truncate"><?= e($item['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </nav>

        <div class="p-3 border-t border-pantherBorder space-y-2">
            <a href="?c=Home&a=index" target="_blank"
               class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl bg-pantherCard border border-pantherBorder hover:border-amberGold text-xs font-bold text-amberBright uppercase tracking-wider transition">
                <span>Ver Tienda en Vivo</span>
                <span>↗</span>
            </a>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="flex-1 min-w-0 flex flex-col min-h-screen">
        <!-- Top Header -->
        <div id="admin-nav-loader" class="fixed top-0 left-0 h-0.5 w-0 bg-gradient-to-r from-amberGold to-amberBright z-[100] pointer-events-none transition-all duration-300 opacity-0"></div>
        <header class="sticky top-0 z-30 glass-nav border-b border-pantherBorder px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button onclick="toggleAdminSidebar(true)" class="lg:hidden p-2 rounded-xl bg-pantherCard border border-pantherBorder text-zinc-200 hover:border-amberGold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="font-brand font-bold italic text-xl sm:text-2xl text-white uppercase tracking-wide truncate"><?= e($pageTitle ?? 'Panel') ?></h1>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="?c=Admin&a=producto_create" class="hidden md:inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack text-[11px] font-extrabold uppercase tracking-wider transition">
                    + Producto
                </a>
                <a href="?c=Admin&a=placas" class="hidden lg:inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-pantherCard hover:border-amberGold border border-pantherBorder text-zinc-200 hover:text-amberBright text-[11px] font-bold uppercase tracking-wider transition">
                    Placas
                </a>
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-pantherCard border border-pantherBorder">
                    <span class="w-2 h-2 rounded-full bg-emeraldDeal"></span>
                    <span class="text-xs font-medium text-zinc-200"><?= e($currentAdmin['nombre'] ?? 'Admin') ?></span>
                    <span class="px-1.5 py-0.5 rounded bg-amberGold/15 text-amberBright text-[9px] font-bold uppercase"><?= e($currentAdmin['rol'] ?? '') ?></span>
                </div>
                <a href="?c=Admin&a=logout" class="px-3.5 py-2 rounded-full bg-pantherCard hover:bg-red-500/15 border border-pantherBorder hover:border-red-500/50 text-xs font-semibold text-zinc-300 hover:text-red-400 transition">
                    Salir
                </a>
            </div>
        </header>

        <!-- Flash Notification -->
        <?php if (!empty($flash)): ?>
            <div class="px-4 sm:px-6 lg:px-8 pt-4">
                <div class="px-4 py-3 rounded-2xl border text-xs font-semibold flex items-center justify-between gap-3 <?= $flash['type'] === 'error' ? 'bg-red-500/10 border-red-500/40 text-red-300' : 'bg-emeraldDeal/10 border-emeraldDeal/40 text-emeraldDeal' ?>">
                    <span><?= e($flash['message']) ?></span>
                    <button onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100">✕</button>
                </div>
            </div>
        <?php endif; ?>

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto">
            <?= $content ?>
        </main>
    </div>

    <script src="public/assets/js/media-optimizer.js?v=1"></script>
    <script src="public/assets/js/color-detector.js?v=1"></script>
    <script>
        function toggleAdminSidebar(open) {
            const sb = document.getElementById('admin-sidebar');
            const bd = document.getElementById('admin-backdrop');
            if (open) {
                sb.classList.remove('-translate-x-full');
                bd.classList.remove('hidden');
            } else {
                sb.classList.add('-translate-x-full');
                bd.classList.add('hidden');
            }
        }

        (function () {
            const loader = document.getElementById('admin-nav-loader');
            if (!loader) return;
            const startLoad = () => {
                loader.classList.remove('opacity-0');
                loader.style.width = '68%';
            };
            document.addEventListener('click', (e) => {
                const link = e.target.closest('a[href]');
                if (!link || link.target === '_blank' || link.hasAttribute('download')) return;
                const href = link.getAttribute('href') || '';
                if (href.startsWith('?c=Admin')) startLoad();
            });
            document.addEventListener('submit', () => startLoad());
        })();
    </script>
</body>
</html>
