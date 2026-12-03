<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago No Completado | <?= e($config['nombre_tienda'] ?? 'BOTINES ALTA GAMA') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Oswald:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class', theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], brand: ['Oswald', 'sans-serif'] }, colors: { pureBlack: '#050505', pantherCard: '#18181D', pantherBorder: '#26262C', amberGold: '#F5A623', amberBright: '#FFB800' } } } }
    </script>
</head>
<body class="bg-pureBlack text-white font-sans min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-pantherCard border border-pantherBorder rounded-3xl p-6 sm:p-8 text-center space-y-5 shadow-2xl">
        <div class="flex justify-center"><?= getPantherLogoSvg('w-16 h-16') ?></div>
        <span class="inline-block px-3 py-1 rounded-full bg-red-500/15 border border-red-500/40 text-red-400 text-xs font-bold uppercase">Pago Pendiente / Cancelado</span>
        <h1 class="font-brand font-bold italic text-2xl text-white uppercase">NO SE COMPLETÓ EL PAGO</h1>
        <p class="text-xs text-zinc-400">Podés volver a intentarlo con Mercado Pago o elegir Transferencia Bancaria con descuento.</p>
        <a href="?c=Home&a=index" class="inline-block w-full py-3.5 rounded-full bg-amberGold hover:bg-amberBright text-pureBlack font-bold text-xs uppercase tracking-[0.18em]">
            VOLVER A LA TIENDA
        </a>
    </div>
</body>
</html>
