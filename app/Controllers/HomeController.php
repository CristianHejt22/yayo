<?php
// app/Controllers/HomeController.php

class HomeController extends Controller {
    private $configModel;
    private $taxonomyModel;
    private $productoModel;
    private $contenidoModel;
    private $pedidoModel;

    public function __construct() {
        $this->configModel    = $this->model('ConfigModel');
        $this->taxonomyModel  = $this->model('TaxonomyModel');
        $this->productoModel  = $this->model('ProductoModel');
        $this->contenidoModel = $this->model('ContenidoModel');
        $this->pedidoModel    = $this->model('PedidoModel');
    }

    public function index(): void {
        $config         = $this->configModel->getConfig();
        $allAnuncios    = $this->contenidoModel->getAnuncios(null, true);
        $topAnuncios    = array_values(array_filter($allAnuncios, static fn($a) => ($a['ubicacion'] ?? '') === 'top_bar'));
        $heroMarquee    = array_values(array_filter($allAnuncios, static fn($a) => ($a['ubicacion'] ?? '') === 'hero_marquee'));
        $categorias     = $this->taxonomyModel->getCategorias(true);
        $colores        = $this->taxonomyModel->getColores(true);
        $tecnologias    = $this->taxonomyModel->getTecnologias(true);
        $catalog        = $this->productoModel->getStorefrontCatalog();
        $slidesRaw      = $this->contenidoModel->getSlides(true);
        $reelsRaw       = $this->contenidoModel->getReels(true);
        $faqs           = $this->contenidoModel->getFaqs(true);
        $allTalles      = $this->contenidoModel->getGuiasTalles(null);
        $tallesBotines  = array_values(array_filter($allTalles, static fn($t) => ($t['tipo'] ?? '') === 'botines'));
        $tallesRopa     = array_values(array_filter($allTalles, static fn($t) => ($t['tipo'] ?? '') === 'ropa'));

        $colorsMap = [];
        foreach ($colores as $c) {
            $colorsMap[$c['nombre']] = $c['hex_color'];
        }
        // Asegurar hex de variantes de productos aunque el color sea personalizado
        foreach ($catalog as $prod) {
            foreach ($prod['variants'] as $v) {
                if (!isset($colorsMap[$v['color']])) {
                    $colorsMap[$v['color']] = $v['hex'] ?: '#111115';
                }
            }
        }

        $heroModo = in_array($config['hero_modo'] ?? 'hibrido', ['hibrido', 'auto_categorias', 'manual'], true)
            ? (string)$config['hero_modo']
            : 'hibrido';
        $rotateProducts = !array_key_exists('hero_rotar_orden', $config) || !empty($config['hero_rotar_orden']);
        $heroIntervalSec = max(3, min(15, (int)($config['hero_intervalo_seg'] ?? 5)));
        $showCategorySliders = !array_key_exists('inicio_sliders_categoria', $config) || !empty($config['inicio_sliders_categoria']);

        $heroSlides = $this->buildHeroSlides(
            $slidesRaw,
            $catalog,
            $categorias,
            $heroModo,
            $rotateProducts
        );

        $reels = array_map(static function ($r) {
            return [
                'id'        => (string)$r['id'],
                'dbId'      => (int)$r['id'],
                'productId' => (string)$r['producto_id'],
                'category'  => $r['categoria'],
                'duration'  => $r['duracion'],
                'views'     => formatCompactViews($r['vistas']),
                'likes'     => (int)$r['likes'],
                'liked'     => false,
                'img'       => resolveMediaUrl($r['imagen_portada']),
                'video'     => resolveMediaUrl($r['video_url']),
                'comments'  => $r['comments'] ?? [],
            ];
        }, $reelsRaw);

        $reelFilters = ['Todos'];
        foreach ($reels as $r) {
            if (!in_array($r['category'], $reelFilters, true)) {
                $reelFilters[] = $r['category'];
            }
        }

        $bootData = [
            'config' => [
                'nombreTienda'    => $config['nombre_tienda'] ?? 'BOTINES ALTA GAMA',
                'usuarioSocial'   => ltrim((string)($config['usuario_social'] ?? 'botines_altagama.ok'), '@') ?: 'botines_altagama.ok',
                'waPhone'         => preg_replace('/[^0-9]/', '', (string)($config['whatsapp_numero'] ?? '54923992528515')) ?: '54923992528515',
                'waDefaultMsg'    => $config['whatsapp_mensaje_default'] ?? '',
                'splashActivo'    => !empty($config['splash_activo']),
                'transferPct'     => (float)($config['descuento_transferencia_pct'] ?? 15),
                'cuotas'          => max(1, (int)($config['cuotas_sin_interes'] ?? 6)),
                'freeThreshold'   => (float)($config['envio_gratis_desde'] ?? 150000),
                'shipBase'        => (float)($config['envio_costo_base'] ?? 8500),
                'shipPref'        => (float)($config['envio_costo_preferencial'] ?? 6500),
                'shipPrefPrefixes'=> array_values(array_filter(array_map('trim', explode(',', $config['envio_prefijos_preferenciales'] ?? '1,8')))),
                'alias'           => $config['transferencia_alias'] ?? '',
                'cvu'             => $config['transferencia_cvu'] ?? '',
                'titular'         => $config['transferencia_titular'] ?? '',
                'mpActivo'        => !empty($config['mp_activo']),
                'mpModo'          => $config['mp_modo'] ?? 'sandbox',
            ],
            'colorsMap'   => $colorsMap,
            'allTags'     => array_column($tecnologias, 'nombre'),
            'categories'     => $categorias,
            'products'       => $catalog,
            'reels'          => $reels,
            'reelFilters'    => $reelFilters,
            'heroSlides'     => $heroSlides,
            'sliderSettings' => [
                'heroModo'            => $heroModo,
                'rotateProducts'      => $rotateProducts,
                'intervalSec'         => $heroIntervalSec,
                'showCategorySliders' => $showCategorySliders,
            ],
            'plaqueCategorySettings' => $this->configModel->getPlaqueCategorySettings($categorias),
            'sizeGuide'   => [
                'botines' => $tallesBotines,
                'ropa'    => $tallesRopa,
            ],
        ];

        $sharedProductId = (int)($_GET['producto'] ?? ($_GET['p'] ?? ($_GET['id'] ?? 0)));
        $sharedProduct = null;
        if ($sharedProductId > 0) {
            foreach ($catalog as $prod) {
                if ((int)($prod['dbId'] ?? 0) === $sharedProductId || (string)($prod['id'] ?? '') === (string)$sharedProductId) {
                    $sharedProduct = $prod;
                    break;
                }
            }
        }

        $seoMeta = $this->buildSeoMeta($config, $catalog, $categorias, $faqs, $sharedProduct);

        $this->view('home/index', [
            'config'          => $config,
            'topAnuncios'     => $topAnuncios,
            'heroMarquee'     => $heroMarquee,
            'categorias'      => $categorias,
            'faqs'            => $faqs,
            'tallesBotines'   => $tallesBotines,
            'tallesRopa'      => $tallesRopa,
            'bootData'        => $bootData,
            'sharedProductId' => $sharedProduct ? (string)$sharedProduct['id'] : '',
            'seoMeta'         => $seoMeta,
        ], 'none');
    }

    private function buildHeroSlides(array $slidesRaw, array $catalog, array $categorias, string $modo, bool $rotate): array {
        $manualSlides = array_map(static function ($s) {
            return [
                'num'           => trim((string)$s['numero_orden']) ?: '01',
                'productId'     => (string)$s['producto_id'],
                'catLabel'      => $s['etiqueta_categoria'],
                'shortCat'      => $s['nombre_corto_tab'],
                'badge'         => $s['badge'] ?: 'DESTACADO',
                'techHighlight' => $s['tecnologia_destacada'],
                'isAuto'        => false,
                'filterAction'  => array_filter([
                    'type'     => $s['filtro_tipo'] ?: 'all',
                    'category' => $s['filtro_categoria'] ?: null,
                    'tag'      => $s['filtro_tag'] ?: null,
                ], static fn($v) => $v !== null && $v !== ''),
            ];
        }, $slidesRaw);

        if ($modo === 'manual') {
            return array_values($manualSlides);
        }

        if (empty($catalog)) {
            return [];
        }

        // Agrupar productos por categoría respetando estrictamente el orden configurado (tipo + orden)
        $orderedBuckets = [];
        foreach ($categorias as $cat) {
            $cid = (int)$cat['id'];
            $orderedBuckets['cat_' . $cid] = [
                'category' => $cat['nombre'],
                'type'     => $cat['tipo'],
                'items'    => [],
            ];
        }

        foreach ($catalog as $prod) {
            $cid = (int)($prod['categoryId'] ?? 0);
            $key = $cid > 0 && isset($orderedBuckets['cat_' . $cid])
                ? 'cat_' . $cid
                : 'fallback_' . (($prod['type'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines');
            if (!isset($orderedBuckets[$key])) {
                $orderedBuckets[$key] = [
                    'category' => $prod['category'] ?: (($prod['type'] ?? 'botines') === 'ropa' ? 'Ropa Deportiva' : 'Botines'),
                    'type'     => ($prod['type'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines',
                    'items'    => [],
                ];
            }
            $orderedBuckets[$key]['items'][] = $prod;
        }

        $nonEmptyBuckets = array_values(array_filter($orderedBuckets, static fn($b) => !empty($b['items'])));
        if (empty($nonEmptyBuckets)) {
            return array_values($manualSlides);
        }

        // Rotación equitativa de productos dentro de cada categoría al cargar el inicio
        $rotSeed = $rotate ? random_int(0, 997) : 0;
        foreach ($nonEmptyBuckets as &$bucket) {
            $items = $bucket['items'];
            usort($items, static function ($a, $b) {
                $fa = !empty($a['isFeatured']) ? 1 : 0;
                $fb = !empty($b['isFeatured']) ? 1 : 0;
                if ($fa !== $fb) {
                    return $fb <=> $fa;
                }
                return ((int)$b['dbId']) <=> ((int)$a['dbId']);
            });
            $cnt = count($items);
            if ($rotate && $cnt > 1) {
                $shift = $rotSeed % $cnt;
                $items = array_merge(array_slice($items, $shift), array_slice($items, 0, $shift));
            }
            $bucket['items'] = $items;
        }
        unset($bucket);

        $slides = ($modo === 'hibrido') ? $manualSlides : [];
        $usedProdIds = [];
        foreach ($slides as $ms) {
            $usedProdIds[(string)$ms['productId']] = true;
        }

        $maxSlides = 8;
        $maxDepth = 0;
        foreach ($nonEmptyBuckets as $b) {
            $maxDepth = max($maxDepth, count($b['items']));
        }

        for ($depth = 0; $depth < $maxDepth && count($slides) < $maxSlides; $depth++) {
            foreach ($nonEmptyBuckets as $b) {
                if (count($slides) >= $maxSlides) {
                    break;
                }
                if (!isset($b['items'][$depth])) {
                    continue;
                }
                $prod = $b['items'][$depth];
                $pid = (string)$prod['id'];
                if (isset($usedProdIds[$pid])) {
                    continue;
                }
                $usedProdIds[$pid] = true;

                $catName = $prod['category'] ?: $b['category'];
                $badgeTxt = !empty($prod['badges'][0])
                    ? strtoupper((string)$prod['badges'][0])
                    : (!empty($prod['isOffer']) ? 'OFERTA HOT' : (!empty($prod['isFeatured']) ? 'DESTACADO' : 'NUEVO'));
                $techTxt = !empty($prod['tags'][0])
                    ? (string)$prod['tags'][0]
                    : (!empty($prod['specs'][0]) ? (string)$prod['specs'][0] : $catName);

                $shortTab = $catName;
                if (mb_strlen($shortTab, 'UTF-8') > 18) {
                    $shortTab = mb_substr($shortTab, 0, 16, 'UTF-8') . '…';
                }

                $slides[] = [
                    'num'           => sprintf('%02d', count($slides) + 1),
                    'productId'     => $pid,
                    'catLabel'      => $catName,
                    'shortCat'      => $shortTab,
                    'badge'         => $badgeTxt,
                    'techHighlight' => $techTxt,
                    'isAuto'        => true,
                    'filterAction'  => array_filter([
                        'type'     => ($prod['type'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines',
                        'category' => !empty($prod['categoryId']) ? $catName : null,
                    ], static fn($v) => $v !== null && $v !== ''),
                ];
            }
        }

        foreach ($slides as $i => &$sl) {
            $sl['num'] = sprintf('%02d', $i + 1);
        }
        unset($sl);

        return array_values($slides);
    }

    private function resolveAbsoluteUrl(?string $path): string {
        $p = trim((string)$path);
        if ($p === '') {
            return baseUrl('public/assets/img/panther-logo.png?v=3');
        }
        if (preg_match('#^https?://#i', $p)) {
            return $p;
        }
        if (strpos($p, 'data:') === 0) {
            return baseUrl('public/assets/img/panther-logo.png?v=3');
        }
        return baseUrl(ltrim($p, '/'));
    }

    private function buildSeoMeta(array $config, array $catalog, array $categorias, array $faqs, ?array $sharedProduct = null): array {
        $storeName   = trim((string)($config['nombre_tienda'] ?? 'BOTINES ALTA GAMA'));
        $subtitulo   = trim((string)($config['subtitulo_tienda'] ?? 'Botines & Ropa Deportiva Oficial'));
        $waPhone     = preg_replace('/[^0-9]/', '', (string)($config['whatsapp_numero'] ?? '54923992528515')) ?: '54923992528515';
        $email       = trim((string)($config['email_contacto'] ?? 'ventas@botinesaltagama.com'));
        $socialClean = ltrim((string)($config['usuario_social'] ?? 'botines_altagama.ok'), '@') ?: 'botines_altagama.ok';
        $social      = '@' . $socialClean;
        $transferPct = (float)($config['descuento_transferencia_pct'] ?? 15);
        $cuotasN     = max(1, (int)($config['cuotas_sin_interes'] ?? 6));
        $freeShip    = (float)($config['envio_gratis_desde'] ?? 150000);
        $baseHomeUrl = baseUrl('');

        // Recolectar marcas reales + marcas líderes buscadas en Bahía Blanca
        $brandList = [];
        foreach ($catalog as $p) {
            $m = trim((string)($p['marca'] ?? ''));
            if ($m !== '' && !in_array($m, $brandList, true)) {
                $brandList[] = $m;
            }
        }
        foreach (['Nike', 'Adidas', 'Puma', 'Mizuno', 'Umbro'] as $coreBrand) {
            if (!in_array($coreBrand, $brandList, true)) {
                $brandList[] = $coreBrand;
            }
        }
        $topBrands = array_slice($brandList, 0, 5);
        $brandsText = implode(', ', array_slice($topBrands, 0, 3));

        $catNames = array_values(array_unique(array_filter(array_map(static fn($c) => trim((string)($c['nombre'] ?? '')), $categorias))));
        $keywordsBase = [
            'botines bahia blanca',
            'botines nike bahia blanca',
            'botines adidas bahia blanca',
            'botines puma bahia blanca',
            'botines futbol bahia blanca',
            'ropa deportiva bahia blanca',
            'botines cesped natural sintético',
            'comprar botines argentina cuotas sin interes',
        ];
        foreach ($topBrands as $b) {
            $bLow = mb_strtolower($b, 'UTF-8');
            $keywordsBase[] = "botines {$bLow} bahia blanca";
            $keywordsBase[] = "{$bLow} futbol";
        }
        foreach ($catNames as $cn) {
            $keywordsBase[] = mb_strtolower($cn, 'UTF-8') . ' bahia blanca';
        }

        $logoAbs = baseUrl('public/assets/img/panther-logo.png?v=3');
        $storeSchema = [
            '@type'       => 'SportingGoodsStore',
            '@id'         => $baseHomeUrl . '#store',
            'name'        => $storeName . ' - Bahía Blanca',
            'description' => "Tienda especialista en botines {$brandsText} y ropa deportiva oficial en Bahía Blanca con envíos a todo el país, " . number_format($transferPct, 0) . "% OFF transferencia y {$cuotasN} cuotas sin interés.",
            'url'         => $baseHomeUrl,
            'logo'        => $logoAbs,
            'image'       => $logoAbs,
            'telephone'   => '+' . $waPhone,
            'email'       => $email,
            'priceRange'  => '$$',
            'address'     => [
                '@type'           => 'PostalAddress',
                'addressLocality' => 'Bahía Blanca',
                'addressRegion'   => 'Buenos Aires',
                'addressCountry'  => 'AR',
            ],
            'geo' => [
                '@type'     => 'GeoCoordinates',
                'latitude'  => -38.7183,
                'longitude' => -62.2663,
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Bahía Blanca'],
                ['@type' => 'State', 'name' => 'Buenos Aires'],
                ['@type' => 'Country', 'name' => 'Argentina'],
            ],
            'sameAs' => [
                'https://www.instagram.com/' . $socialClean . '/',
            ],
            'brand' => array_map(static fn($b) => ['@type' => 'Brand', 'name' => $b], $topBrands),
        ];

        $graph = [$storeSchema];

        if ($sharedProduct !== null) {
            $pId       = (int)($sharedProduct['dbId'] ?? $sharedProduct['id'] ?? 0);
            $pName     = trim((string)($sharedProduct['name'] ?? 'Botines Alta Gama'));
            $pBrand    = trim((string)($sharedProduct['marca'] ?? ''));
            $pCat      = trim((string)($sharedProduct['category'] ?? ($sharedProduct['type'] === 'ropa' ? 'Ropa Deportiva' : 'Botines')));
            $listPrice = (float)($sharedProduct['listPrice'] ?? 0);
            $trPrice   = round($listPrice * (1 - ($transferPct / 100)));
            $cuotaVal  = round($listPrice / $cuotasN);
            $pSizes    = !empty($sharedProduct['sizes']) ? implode(', ', array_slice($sharedProduct['sizes'], 0, 6)) : 'Consultar';
            $pImg      = $this->resolveAbsoluteUrl($sharedProduct['images'][0] ?? '');
            $canonUrl  = baseUrl('?producto=' . $pId);
            $inStock   = !empty($sharedProduct['sizes']) && array_reduce($sharedProduct['variants'] ?? [], static fn($acc, $v) => $acc + (int)($v['stock'] ?? 0), 0) > 0;

            $title = trim(($pBrand !== '' && stripos($pName, $pBrand) === false ? "{$pBrand} " : '') . "{$pName} en Bahía Blanca | " . formatARS($trPrice) . " Transf. | {$storeName}");
            $desc = ($pBrand !== '' ? "{$pBrand} · " : '') . "{$pCat}. Transferencia: " . formatARS($trPrice) . " (" . number_format($transferPct, 0) . "% OFF) o {$cuotasN} cuotas sin interés de " . formatARS($cuotaVal) . ". Talles: {$pSizes}. Envíos en Bahía Blanca y todo el país.";

            $keywordsBase[] = mb_strtolower($pName, 'UTF-8') . ' bahia blanca';

            $prodSchema = [
                '@type'       => 'Product',
                '@id'         => $canonUrl . '#product',
                'name'        => $pName,
                'description' => trim((string)($sharedProduct['desc'] ?? $desc)) ?: $desc,
                'sku'         => (string)($sharedProduct['codigo'] ?? ('BAG-' . $pId)),
                'image'       => array_values(array_unique(array_filter(array_map([$this, 'resolveAbsoluteUrl'], $sharedProduct['images'] ?? [$pImg])))),
                'category'    => $pCat,
                'offers'      => [
                    '@type'         => 'Offer',
                    'url'           => $canonUrl,
                    'priceCurrency' => 'ARS',
                    'price'         => number_format($trPrice > 0 ? $trPrice : $listPrice, 2, '.', ''),
                    'availability'  => ($inStock || empty($sharedProduct['variants'])) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                    'seller'        => ['@id' => $baseHomeUrl . '#store'],
                ],
                'aggregateRating' => [
                    '@type'       => 'AggregateRating',
                    'ratingValue' => number_format((float)($sharedProduct['rating'] ?? 5.0), 1, '.', ''),
                    'reviewCount' => max(1, count($sharedProduct['reviews'] ?? [])),
                ],
            ];
            if ($pBrand !== '') {
                $prodSchema['brand'] = ['@type' => 'Brand', 'name' => $pBrand];
            }
            $graph[] = $prodSchema;

            return [
                'isProduct'   => true,
                'title'       => $title,
                'description' => mb_substr($desc, 0, 290, 'UTF-8'),
                'keywords'    => implode(', ', array_unique($keywordsBase)),
                'canonical'   => $canonUrl,
                'ogType'      => 'product',
                'ogTitle'     => ($pBrand !== '' && stripos($pName, $pBrand) === false ? "{$pBrand} " : '') . "{$pName} · " . formatARS($trPrice) . ' (-' . number_format($transferPct, 0) . '% Transf.)',
                'ogDesc'      => "{$cuotasN} cuotas s/i de " . formatARS($cuotaVal) . " · Talles: {$pSizes} · Envíos en Bahía Blanca y todo el país.",
                'ogImage'     => $pImg,
                'priceAmount' => number_format($trPrice > 0 ? $trPrice : $listPrice, 2, '.', ''),
                'social'      => $social,
                'jsonLd'      => ['@context' => 'https://schema.org', '@graph' => $graph],
            ];
        }

        // Home: ItemList de productos activos + FAQPage
        $itemElements = [];
        foreach (array_slice($catalog, 0, 12) as $idx => $p) {
            $pId = (int)($p['dbId'] ?? $p['id'] ?? 0);
            $lp = (float)($p['listPrice'] ?? 0);
            $tp = round($lp * (1 - ($transferPct / 100)));
            $itemElements[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'url'      => baseUrl('?producto=' . $pId),
                'name'     => (string)($p['name'] ?? ''),
                'item'     => [
                    '@type'  => 'Product',
                    'name'   => (string)($p['name'] ?? ''),
                    'image'  => $this->resolveAbsoluteUrl($p['images'][0] ?? ''),
                    'offers' => [
                        '@type'         => 'Offer',
                        'priceCurrency' => 'ARS',
                        'price'         => number_format($tp > 0 ? $tp : $lp, 2, '.', ''),
                        'availability'  => 'https://schema.org/InStock',
                    ],
                ],
            ];
        }
        if (!empty($itemElements)) {
            $graph[] = ['@type' => 'ItemList', 'name' => "Catálogo {$storeName} Bahía Blanca", 'itemListElement' => $itemElements];
        }
        if (!empty($faqs)) {
            $graph[] = [
                '@type'      => 'FAQPage',
                'mainEntity' => array_map(static fn($f) => [
                    '@type'          => 'Question',
                    'name'           => (string)($f['pregunta'] ?? ''),
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => (string)($f['respuesta'] ?? '')],
                ], array_slice($faqs, 0, 8)),
            ];
        }

        $ogImg = $logoAbs;
        if (!empty($catalog[0]['images'][0])) {
            $ogImg = $this->resolveAbsoluteUrl($catalog[0]['images'][0]);
        }

        $homeDesc = "Botines {$brandsText} y Ropa Deportiva en Bahía Blanca, Argentina. " . number_format($transferPct, 0) . "% OFF pagando por transferencia, {$cuotasN} cuotas sin interés Mercado Pago y envío gratis desde " . formatARS($freeShip) . '.';

        return [
            'isProduct'   => false,
            'title'       => "Botines {$brandsText} en Bahía Blanca | {$storeName} — {$subtitulo}",
            'description' => $homeDesc,
            'keywords'    => implode(', ', array_unique($keywordsBase)),
            'canonical'   => $baseHomeUrl,
            'ogType'      => 'website',
            'ogTitle'     => "{$storeName} | Botines {$brandsText} y Ropa Pro en Bahía Blanca",
            'ogDesc'      => $homeDesc,
            'ogImage'     => $ogImg,
            'priceAmount' => '',
            'social'      => $social,
            'jsonLd'      => ['@context' => 'https://schema.org', '@graph' => $graph],
        ];
    }

    public function producto(): void {
        $id = (int)($_GET['id'] ?? ($_GET['producto'] ?? 0));
        header('Location: ' . ($id > 0 ? '?producto=' . $id : '?c=Home&a=index'), true, 302);
        exit;
    }

    public function sitemap(): void {
        $catalog = $this->productoModel->getStorefrontCatalog(true, false);
        header('Content-Type: application/xml; charset=utf-8');
        $today = date('Y-m-d');
        $homeUrl = baseUrl('');
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
        echo "  <url>\n";
        echo '    <loc>' . htmlspecialchars($homeUrl, ENT_XML1, 'UTF-8') . "</loc>\n";
        echo "    <lastmod>{$today}</lastmod>\n";
        echo "    <changefreq>daily</changefreq>\n";
        echo "    <priority>1.0</priority>\n";
        echo "  </url>\n";
        foreach ($catalog as $p) {
            $pid = (int)($p['dbId'] ?? 0);
            if ($pid <= 0) {
                continue;
            }
            $loc = htmlspecialchars(baseUrl('?producto=' . $pid), ENT_XML1, 'UTF-8');
            $img = !empty($p['images'][0]) ? htmlspecialchars($this->resolveAbsoluteUrl($p['images'][0]), ENT_XML1, 'UTF-8') : '';
            $title = htmlspecialchars((string)($p['name'] ?? ''), ENT_XML1, 'UTF-8');
            echo "  <url>\n";
            echo "    <loc>{$loc}</loc>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.9</priority>\n";
            if ($img !== '') {
                echo "    <image:image><image:loc>{$img}</image:loc><image:title>{$title}</image:title></image:image>\n";
            }
            echo "  </url>\n";
        }
        echo '</urlset>';
        exit;
    }

    public function robots(): void {
        header('Content-Type: text/plain; charset=utf-8');
        $sitemapUrl = baseUrl('?c=Home&a=sitemap');
        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /?c=Admin\n";
        echo "Disallow: /?c=Install\n";
        echo "Sitemap: {$sitemapUrl}\n";
        exit;
    }

    public function tracking(): void {
        $code = trim($_GET['code'] ?? '');
        if ($code === '') {
            jsonResponse(['found' => false, 'message' => 'Ingresá un código de seguimiento.']);
        }
        $pedido = $this->pedidoModel->getPedidoByTracking($code);
        if (!$pedido) {
            jsonResponse(['found' => false, 'message' => 'No encontramos el código ' . strtoupper($code) . '. Verificá e intentá nuevamente.']);
        }
        jsonResponse([
            'found'       => true,
            'orderId'     => $pedido['codigo_tracking'],
            'buyerName'   => $pedido['cliente_nombre'],
            'step'        => (int)$pedido['tracking_paso'],
            'estadoPago'  => $pedido['estado_pago'],
            'estadoEnvio' => $pedido['estado_envio'],
            'eta'         => $pedido['eta_envio'],
            'total'       => (float)$pedido['total'],
        ]);
    }

    public function add_review(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Método no permitido'], 405);
        }
        $in = json_decode(file_get_contents('php://input'), true) ?: [];
        $pid   = (int)($in['productId'] ?? 0);
        $autor = trim($in['name'] ?? '');
        $stars = (int)($in['stars'] ?? 5);
        $text  = trim($in['text'] ?? '');

        if ($pid <= 0 || $autor === '' || $text === '') {
            jsonResponse(['success' => false, 'message' => 'Completá nombre y comentario.'], 422);
        }

        $ok = $this->contenidoModel->addResena($pid, $autor, $stars, $text, 1);
        jsonResponse([
            'success' => $ok,
            'review'  => ['name' => $autor, 'stars' => max(1, min(5, $stars)), 'text' => $text, 'date' => date('d/m/Y')],
        ]);
    }

    public function reel_like(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false], 405);
        }
        $in = json_decode(file_get_contents('php://input'), true) ?: [];
        $reelId = (int)($in['reelId'] ?? 0);
        $delta  = (int)($in['delta'] ?? 1);
        $likes  = $reelId > 0 ? $this->contenidoModel->toggleReelLike($reelId, $delta) : 0;
        jsonResponse(['success' => true, 'likes' => $likes]);
    }

    public function reel_view(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false], 405);
        }
        $in = json_decode(file_get_contents('php://input'), true) ?: [];
        $reelId = (int)($in['reelId'] ?? 0);
        $vistas = $reelId > 0 ? $this->contenidoModel->incrementReelView($reelId) : 0;
        jsonResponse(['success' => true, 'views' => formatCompactViews($vistas)]);
    }

    public function reel_comment(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false], 405);
        }
        $in = json_decode(file_get_contents('php://input'), true) ?: [];
        $reelId = (int)($in['reelId'] ?? 0);
        $autor  = trim($in['user'] ?? 'Cliente');
        $text   = trim($in['text'] ?? '');
        if ($reelId <= 0 || $text === '') {
            jsonResponse(['success' => false, 'message' => 'Escribí un comentario.'], 422);
        }
        $this->contenidoModel->addReelComentario($reelId, $autor, $text, 1);
        jsonResponse([
            'success' => true,
            'comment' => ['user' => $autor, 'text' => $text, 'time' => 'Ahora'],
        ]);
    }

    /**
     * Sirve imágenes/archivos subidos almacenados en la tabla media_assets (BD).
     */
    public function media(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(404);
            exit('Recurso no encontrado');
        }

        $pdo = (new Database())->getConnection();
        Database::ensureSchemaUpgrades($pdo);
        $stmt = $pdo->prepare('SELECT mime_type, size_bytes, contenido FROM media_assets WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || $row['contenido'] === null || $row['contenido'] === '') {
            http_response_code(404);
            exit('Archivo no encontrado');
        }

        $bytes = (string)$row['contenido'];
        $totalLen = strlen($bytes);
        $mime = strtolower(trim((string)$row['mime_type']));
        $safeMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif', 'application/pdf', 'video/mp4', 'video/webm', 'video/quicktime'];
        if (!in_array($mime, $safeMimes, true)) {
            $mime = 'application/octet-stream';
        }

        header('Content-Type: ' . $mime);
        header('X-Content-Type-Options: nosniff');
        header('Accept-Ranges: bytes');
        header('Cache-Control: public, max-age=31536000, immutable');

        $rangeHeader = $_SERVER['HTTP_RANGE'] ?? '';
        if ($rangeHeader !== '' && preg_match('/bytes=(\d*)-(\d*)/i', $rangeHeader, $m)) {
            $start = $m[1] !== '' ? (int)$m[1] : 0;
            $end   = $m[2] !== '' ? min((int)$m[2], $totalLen - 1) : ($totalLen - 1);
            if ($start > $end || $start >= $totalLen || $start < 0) {
                http_response_code(416);
                header('Content-Range: bytes */' . $totalLen);
                exit;
            }
            $chunkLen = $end - $start + 1;
            http_response_code(206);
            header("Content-Range: bytes {$start}-{$end}/{$totalLen}");
            header('Content-Length: ' . $chunkLen);
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
                echo substr($bytes, $start, $chunkLen);
            }
            exit;
        }

        header('Content-Length: ' . $totalLen);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
            echo $bytes;
        }
        exit;
    }

    /**
     * Proxy seguro same-origin para renderizar imágenes externas en Canvas sin bloqueo CORS.
     */
    public function media_proxy(): void {
        $rawUrl = trim((string)($_GET['url'] ?? ''));
        if ($rawUrl === '' || !preg_match('#^https?://#i', $rawUrl)) {
            http_response_code(400);
            exit('URL inválida');
        }

        $parts = parse_url($rawUrl);
        $host = strtolower($parts['host'] ?? '');
        $port = isset($parts['port']) ? (int)$parts['port'] : null;
        if ($host === '' || ($port !== null && !in_array($port, [80, 443], true))) {
            http_response_code(400);
            exit('Host o puerto inválido');
        }

        if ($host === 'localhost' || $host === '::1') {
            http_response_code(403);
            exit('Destino bloqueado');
        }

        $ips = @gethostbynamel($host) ?: [];
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips[] = $host;
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                http_response_code(403);
                exit('Destino bloqueado');
            }
        }

        if (!function_exists('curl_init')) {
            http_response_code(501);
            exit('cURL no disponible');
        }

        $ch = curl_init($rawUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 4,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_ENCODING       => '',
            CURLOPT_HTTPHEADER     => ['Accept: image/webp,image/avif,image/png,image/jpeg,image/*,*/*;q=0.8'],
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
        ]);
        $body = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $mime = strtolower(trim(explode(';', (string)curl_getinfo($ch, CURLINFO_CONTENT_TYPE))[0]));
        curl_close($ch);

        $allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif', 'image/avif'];
        if ($body === false || $body === '' || $status >= 400 || strlen($body) > 8 * 1024 * 1024 || !in_array($mime, $allowed, true)) {
            http_response_code(404);
            exit('No se pudo obtener la imagen');
        }

        header('Content-Type: ' . ($mime === 'image/jpg' ? 'image/jpeg' : $mime));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=86400');
        echo $body;
        exit;
    }
}
