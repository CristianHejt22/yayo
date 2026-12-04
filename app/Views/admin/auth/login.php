<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Admin | <?= e($config['nombre_tienda'] ?? 'BOTINES ALTA GAMA') ?></title>
    <link rel="icon" type="image/png" href="public/assets/img/panther-logo.png?v=3">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Oswald:ital,wght@0,600;0,700;1,700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'], brand: ['Oswald', 'sans-serif'] },
                    colors: { pureBlack: '#050505', pantherDark: '#111114', pantherCard: '#18181D', pantherSurface: '#222229', pantherBorder: '#26262C', amberGold: '#F5A623', amberBright: '#FFB800', amberDeep: '#D97706' }
                }
            }
        }
    </script>
</head>
<body class="bg-pureBlack text-white font-sans antialiased min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(245,166,35,0.20),_transparent_55%)] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-md bg-pantherCard border border-pantherBorder rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
        <div class="flex flex-col items-center text-center">
            <?= getPantherLogoSvg('w-20 h-20 mb-2') ?>
            <span class="font-brand font-bold italic text-2xl tracking-wider uppercase text-white"><?= e($config['nombre_tienda'] ?? 'BOTINES ALTA GAMA') ?></span>
            <span class="text-[10px] font-bold uppercase tracking-[0.35em] text-amberGold mt-1">Panel de Administración</span>
        </div>

        <?php if (!empty($error)): ?>
            <div class="px-4 py-3 rounded-2xl bg-red-500/10 border border-red-500/40 text-red-400 text-xs font-medium">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="?c=Admin&a=authenticate" method="POST" class="space-y-4">
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-1.5">Email Administrador</label>
                <input type="email" name="email" required autofocus placeholder="admin@botinesaltagama.com"
                       class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-amberGold">
            </div>
            <div>
                <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-zinc-400 mb-1.5">Contraseña</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full bg-pureBlack border border-pantherBorder rounded-xl px-4 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-amberGold">
            </div>
            <button type="submit"
                    class="w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.2em] transition shadow-[0_0_25px_rgba(245,166,35,0.3)]">
                INGRESAR AL PANEL
            </button>
        </form>

        <div class="pt-4 border-t border-pantherBorder flex items-center justify-between text-xs text-zinc-400">
            <a href="?c=Home&a=index" class="hover:text-amberBright transition">← Volver a la Tienda</a>
            <span class="text-[10px] uppercase tracking-wider text-zinc-600">Acceso Seguro</span>
        </div>
    </div>
</body>
</html>
