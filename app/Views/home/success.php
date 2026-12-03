<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado | <?= e($config['nombre_tienda'] ?? 'BOTINES ALTA GAMA') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Oswald:ital,wght@0,700;1,700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Syne', 'sans-serif'], brand: ['Oswald', 'sans-serif'] }, colors: { pureBlack: '#050505', pantherCard: '#18181D', pantherBorder: '#26262C', amberGold: '#F5A623', amberBright: '#FFB800', emeraldDeal: '#10B981' } } } }
    </script>
</head>
<body class="bg-pureBlack text-white font-sans min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-lg bg-pantherCard border border-pantherBorder rounded-3xl p-6 sm:p-8 text-center space-y-5 shadow-2xl">
        <div class="flex justify-center"><?= getPantherLogoSvg('w-16 h-16') ?></div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emeraldDeal/15 border border-emeraldDeal text-emeraldDeal text-xs font-bold uppercase">
            ✓ ¡COMPRA CONFIRMADA!
        </div>
        <h1 class="font-brand font-bold italic text-3xl text-white uppercase">GRACIAS POR TU COMPRA</h1>

        <?php if (!empty($pedido)): ?>
            <p class="text-xs text-zinc-300">Código de seguimiento: <strong class="font-mono text-amberBright text-base"><?= e($pedido['codigo_tracking']) ?></strong></p>
            <div class="bg-pureBlack border border-pantherBorder rounded-2xl p-4 text-left text-xs space-y-2">
                <?php foreach ($items as $it): ?>
                    <div class="flex justify-between text-zinc-300">
                        <span><?= (int)$it['cantidad'] ?>x <?= e($it['producto_nombre']) ?> (<?= e($it['talle']) ?>)</span>
                        <span class="text-white font-semibold"><?= formatARS($it['precio_unitario'] * $it['cantidad']) ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="flex justify-between text-amberBright font-bold pt-2 border-t border-pantherBorder">
                    <span>TOTAL</span>
                    <span><?= formatARS($pedido['total']) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <a href="?c=Home&a=index" class="inline-block w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em]">
            VOLVER A LA TIENDA
        </a>
    </div>
</body>
</html>
