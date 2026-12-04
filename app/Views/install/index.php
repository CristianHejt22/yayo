<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicializar Base de Datos | BOTINES ALTA GAMA</title>
    <link rel="icon" type="image/png" href="public/assets/img/panther-logo.png?v=3">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Oswald:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], brand: ['Oswald', 'sans-serif'] },
                    colors: { pureBlack: '#050505', pantherCard: '#18181D', pantherBorder: '#26262C', amberGold: '#F5A623', amberBright: '#FFB800', emeraldDeal: '#10B981' }
                }
            }
        }
    </script>
</head>
<body class="bg-pureBlack text-white font-sans min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-lg bg-pantherCard border border-pantherBorder rounded-3xl p-6 sm:p-8 space-y-5 shadow-2xl">
        <div class="flex flex-col items-center text-center">
            <?= getPantherLogoSvg('w-16 h-16 mb-2') ?>
            <span class="px-3 py-1 rounded-full bg-emeraldDeal/15 border border-emeraldDeal/40 text-emeraldDeal text-[10px] font-bold uppercase tracking-widest">Conexión MySQL Exitosa</span>
            <h1 class="font-brand font-bold italic text-2xl sm:text-3xl text-white uppercase mt-3">INICIALIZAR BASE DE PRODUCCIÓN</h1>
            <p class="text-xs text-zinc-400 mt-1">Tu servidor MySQL está conectado, pero la base de datos aún no tiene tablas creadas.</p>
        </div>

        <div class="p-3.5 rounded-2xl bg-pureBlack border border-pantherBorder text-xs space-y-1">
            <div class="flex justify-between"><span class="text-zinc-500">Host:</span><span class="font-mono text-white"><?= e($dbInfo['host']) ?>:<?= e($dbInfo['port']) ?></span></div>
            <div class="flex justify-between"><span class="text-zinc-500">Base de datos:</span><span class="font-mono text-amberBright font-bold"><?= e($dbInfo['name']) ?></span></div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="p-3 rounded-xl bg-red-500/10 border border-red-500/40 text-red-400 text-xs">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form action="?c=Install&a=run" method="POST" class="space-y-4">
            <div class="p-4 rounded-2xl bg-pureBlack border border-pantherBorder space-y-3 text-xs">
                <p class="font-bold text-amberBright uppercase text-[10px] tracking-wider">Credenciales del Primer Administrador</p>
                <div>
                    <label class="block text-[10px] uppercase text-zinc-400 mb-1">Email Admin</label>
                    <input type="email" name="admin_email" value="admin@botinesaltagama.com" required class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block text-[10px] uppercase text-zinc-400 mb-1">Contraseña Admin (mín. 6 caracteres)</label>
                    <input type="password" name="admin_password" value="Pantera2026!" minlength="6" required class="w-full bg-pantherCard border border-pantherBorder rounded-xl px-3 py-2 text-white">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em] transition shadow-[0_0_25px_rgba(245,166,35,0.3)]">
                CREAR LAS 21 TABLAS AHORA
            </button>
        </form>
        <p class="text-[11px] text-center text-zinc-500">Esta pantalla se deshabilita automáticamente apenas finaliza la creación.</p>
    </div>
</body>
</html>
