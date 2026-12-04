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

        $heroSlides = array_map(static function ($s) {
            return [
                'num'           => $s['numero_orden'],
                'productId'     => (string)$s['producto_id'],
                'catLabel'      => $s['etiqueta_categoria'],
                'shortCat'      => $s['nombre_corto_tab'],
                'badge'         => $s['badge'],
                'techHighlight' => $s['tecnologia_destacada'],
                'filterAction'  => array_filter([
                    'type'     => $s['filtro_tipo'] ?: 'all',
                    'category' => $s['filtro_categoria'] ?: null,
                    'tag'      => $s['filtro_tag'] ?: null,
                ], static fn($v) => $v !== null && $v !== ''),
            ];
        }, $slidesRaw);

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
                'usuarioSocial'   => $config['usuario_social'] ?? 'botines.altagama',
                'waPhone'         => $config['whatsapp_numero'] ?? '5491155443322',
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
            'categories'  => $categorias,
            'products'    => $catalog,
            'reels'       => $reels,
            'reelFilters' => $reelFilters,
            'heroSlides'  => $heroSlides,
        ];

        $this->view('home/index', [
            'config'        => $config,
            'topAnuncios'   => $topAnuncios,
            'heroMarquee'   => $heroMarquee,
            'categorias'    => $categorias,
            'faqs'          => $faqs,
            'tallesBotines' => $tallesBotines,
            'tallesRopa'    => $tallesRopa,
            'bootData'      => $bootData,
        ], 'none');
    }

    public function producto(): void {
        $id = (int)($_GET['id'] ?? 0);
        header('Location: ?c=Home&a=index' . ($id > 0 ? '#producto-' . $id : ''));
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

        $mime = strtolower(trim((string)$row['mime_type']));
        $safeMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/avif', 'application/pdf', 'video/mp4', 'video/webm', 'video/quicktime'];
        if (!in_array($mime, $safeMimes, true)) {
            $mime = 'application/octet-stream';
        }

        header('Content-Type: ' . $mime);
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: public, max-age=31536000, immutable');
        header('Content-Length: ' . strlen($row['contenido']));
        echo $row['contenido'];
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
