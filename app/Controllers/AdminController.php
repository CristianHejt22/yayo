<?php
// app/Controllers/AdminController.php

class AdminController extends Controller {
    private $configModel;
    private $usuarioModel;
    private $taxonomyModel;
    private $productoModel;
    private $varianteModel;
    private $contenidoModel;
    private $cuponModel;
    private $clienteModel;
    private $pedidoModel;

    public function __construct() {
        $this->configModel    = $this->model('ConfigModel');
        $this->usuarioModel   = $this->model('UsuarioAdminModel');
        $this->taxonomyModel  = $this->model('TaxonomyModel');
        $this->productoModel  = $this->model('ProductoModel');
        $this->varianteModel  = $this->model('VarianteModel');
        $this->contenidoModel = $this->model('ContenidoModel');
        $this->cuponModel     = $this->model('CuponModel');
        $this->clienteModel   = $this->model('ClienteModel');
        $this->pedidoModel    = $this->model('PedidoModel');

        $action = $_GET['a'] ?? 'index';
        if (!in_array($action, ['login', 'authenticate'], true)) {
            $this->requireAuth();
        }
    }

    private function isJsonRequest(): bool {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        $xhr    = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        return stripos($accept, 'application/json') !== false || strcasecmp($xhr, 'XMLHttpRequest') === 0;
    }

    private function jsonResponse(array $payload, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function requireAuth(): void {
        if (empty($_SESSION['admin_user']['id'])) {
            if ($this->isJsonRequest()) {
                $this->jsonResponse(['ok' => false, 'error' => 'Sesión expirada. Recargá e iniciá sesión nuevamente.'], 401);
            }
            $this->redirect('?c=Admin&a=login');
        }
    }

    private function redirect(string $url): void {
        header('Location: ' . $url);
        exit;
    }

    private function formatDbError(PDOException $e, string $context): string {
        $msg = $e->getMessage();
        $code = (string)$e->getCode();
        if ($code === '23000' || strpos($msg, '1062') !== false) {
            return $context . ': ya existe un registro con ese código, nombre o identificador único.';
        }
        if ($code === '22001' || $code === '42S02' || strpos($msg, '1406') !== false || strpos($msg, 'Data too long') !== false) {
            try {
                Database::ensureSchemaUpgrades((new Database())->getConnection());
                return $context . ': la estructura de base de datos se actualizó automáticamente para admitir contenido extenso; intentá guardar nuevamente.';
            } catch (Throwable $ignore) {
                return $context . ': error de esquema o longitud de datos (' . $msg . ').';
            }
        }
        return $context . ': ' . $msg;
    }

    private function renderAdmin(string $view, string $section, string $title, array $data = []): void {
        $data['config']        = $data['config'] ?? $this->configModel->getConfig();
        $data['currentAdmin']  = $_SESSION['admin_user'] ?? null;
        $data['activeSection'] = $section;
        $data['pageTitle']     = $title;
        $data['flash']         = getFlash();
        $this->view($view, $data, 'admin');
    }

    // ==================== AUTH ====================
    public function login(): void {
        if (!empty($_SESSION['admin_user']['id'])) {
            $this->redirect('?c=Admin&a=index');
        }
        $this->view('admin/auth/login', [
            'config' => $this->configModel->getConfig(),
            'error'  => $_SESSION['login_error'] ?? null,
        ], 'none');
        unset($_SESSION['login_error']);
    }

    public function authenticate(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?c=Admin&a=login');
        }
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user     = $this->usuarioModel->getByEmail($email);

        if (!$user || empty($user['activo']) || !password_verify($password, $user['password_hash'])) {
            $_SESSION['login_error'] = 'Credenciales inválidas o usuario inactivo.';
            $this->redirect('?c=Admin&a=login');
        }

        session_regenerate_id(true);
        $this->usuarioModel->updateLastLogin((int)$user['id']);
        $_SESSION['admin_user'] = [
            'id'     => (int)$user['id'],
            'nombre' => $user['nombre'],
            'email'  => $user['email'],
            'rol'    => $user['rol'],
        ];
        setFlash('success', 'Bienvenido, ' . $user['nombre']);
        $this->redirect('?c=Admin&a=index');
    }

    public function logout(): void {
        unset($_SESSION['admin_user']);
        $this->redirect('?c=Admin&a=login');
    }

    // ==================== DASHBOARD ====================
    public function index(): void {
        $stats = $this->configModel->getDashboardStats();
        $recentPedidos = $this->pedidoModel->getRecentPedidos(6);
        $lowStock = $this->varianteModel->getLowStockVariantes(5, 8);

        $this->renderAdmin('admin/dashboard', 'dashboard', 'Dashboard General', [
            'stats'         => $stats,
            'recentPedidos' => $recentPedidos,
            'lowStock'      => $lowStock,
        ]);
    }

    // ==================== PRODUCTOS & GALERÍA ====================
    public function productos(): void {
        $filters = [
            'tipo'         => $_GET['tipo'] ?? '',
            'categoria_id' => (int)($_GET['categoria_id'] ?? 0),
            'estado'       => $_GET['estado'] ?? '',
            'stock'        => $_GET['stock'] ?? '',
            'oferta'       => !empty($_GET['oferta']),
            'search'       => $_GET['q'] ?? '',
            'orden'        => $_GET['orden'] ?? 'recientes',
        ];
        $productos = $this->productoModel->getProductos($filters);
        $this->renderAdmin('admin/productos/index', 'productos', 'Catálogo de Productos', [
            'productos'  => $productos,
            'categorias' => $this->taxonomyModel->getCategorias(),
            'filters'    => $filters,
        ]);
    }

    public function producto_create(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uploadWarnings = [];
            $data = $this->extractProductInput(true, $uploadWarnings);
            if (trim($data['nombre']) === '') {
                setFlash('error', 'El nombre del producto es obligatorio.');
                $this->redirect('?c=Admin&a=producto_create');
            }

            try {
                $newId = $this->productoModel->createProducto($data);
                if ($newId > 0) {
                    $this->productoModel->syncTecnologias($newId, (array)($_POST['tecnologias'] ?? []));
                    $this->handleGalleryUploadsAndUrls($newId, $uploadWarnings);
                    $createdVars = $this->createInitialVariantsFromPost($newId, (string)($data['imagen_principal'] ?? ''));
                    $defaultNext = $createdVars > 0 ? 'catalog' : 'variantes';
                    $msg = $createdVars > 0
                        ? "Producto creado correctamente con {$createdVars} variante(s) y stock inicial."
                        : 'Producto creado correctamente. Ahora podés agregar sus talles y colores.';
                    if (!empty($uploadWarnings)) {
                        setFlash('error', $msg . ' Aviso imágenes: ' . implode(' ', $uploadWarnings));
                    } else {
                        setFlash('success', $msg);
                    }
                    $this->redirect($this->resolveProductAfterRedirect($newId, $defaultNext));
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al crear producto'));
                $this->redirect('?c=Admin&a=producto_create');
            }
            setFlash('error', 'No se pudo crear el producto.');
            $this->redirect('?c=Admin&a=producto_create');
        }

        $this->renderAdmin('admin/productos/form', 'productos', 'Nuevo Producto', [
            'producto'        => null,
            'categorias'      => $this->taxonomyModel->getCategorias(),
            'tecnologias'     => $this->taxonomyModel->getTecnologias(),
            'colores'         => $this->taxonomyModel->getColores(true),
            'guiasTalles'     => $this->contenidoModel->getGuiasTalles(null),
            'selectedTechIds' => [],
            'imagenes'        => [],
            'variantes'       => [],
        ]);
    }

    public function producto_edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $producto = $this->productoModel->getProductoById($id);
        if (!$producto) {
            setFlash('error', 'Producto no encontrado.');
            $this->redirect('?c=Admin&a=productos');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $uploadWarnings = [];
            $data = $this->extractProductInput(false, $uploadWarnings);
            if (trim($data['nombre']) === '') {
                setFlash('error', 'El nombre del producto es obligatorio.');
                $this->redirect('?c=Admin&a=producto_edit&id=' . $id);
            }

            try {
                $this->productoModel->updateProducto($id, $data);
                $this->productoModel->syncTecnologias($id, (array)($_POST['tecnologias'] ?? []));
                $this->handleGalleryUploadsAndUrls($id, $uploadWarnings);
                if (!empty($uploadWarnings)) {
                    setFlash('error', 'Producto guardado, pero con aviso en imágenes: ' . implode(' ', $uploadWarnings));
                } else {
                    setFlash('success', 'Producto actualizado correctamente.');
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al actualizar producto'));
                $this->redirect('?c=Admin&a=producto_edit&id=' . $id);
            }
            $this->redirect($this->resolveProductAfterRedirect($id, 'stay'));
        }

        $this->renderAdmin('admin/productos/form', 'productos', 'Editar Producto', [
            'producto'        => $producto,
            'categorias'      => $this->taxonomyModel->getCategorias(),
            'tecnologias'     => $this->taxonomyModel->getTecnologias(),
            'colores'         => $this->taxonomyModel->getColores(true),
            'guiasTalles'     => $this->contenidoModel->getGuiasTalles(null),
            'selectedTechIds' => $this->productoModel->getTecnologiaIds($id),
            'imagenes'        => $this->productoModel->getImagenes($id),
            'variantes'       => $this->varianteModel->getVariantesByProducto($id),
        ]);
    }

    public function producto_quick_update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?c=Admin&a=productos');
        }
        $id = (int)($_POST['id'] ?? 0);
        try {
            $ok = $this->productoModel->updateQuickFields($id, $_POST);
            if ($this->isJsonRequest()) {
                $cfg = $this->configModel->getConfig();
                $descPct = (float)($cfg['descuento_transferencia_pct'] ?? 15);
                $prod = $ok ? $this->productoModel->getProductoById($id) : null;
                $listPrice = (float)($prod['precio_lista'] ?? 0);
                $this->jsonResponse([
                    'ok'                  => (bool)$ok,
                    'id'                  => $id,
                    'precio_lista'        => $listPrice,
                    'precio_transferencia'=> round($listPrice * (1 - ($descPct / 100))),
                    'estado_publicacion'  => $prod['estado_publicacion'] ?? null,
                    'es_oferta'           => !empty($prod['es_oferta']) ? 1 : 0,
                    'destacado'           => !empty($prod['destacado']) ? 1 : 0,
                ], $ok ? 200 : 400);
            }
            setFlash($ok ? 'success' : 'error', $ok ? 'Producto actualizado.' : 'No hubo cambios para aplicar.');
        } catch (PDOException $e) {
            if ($this->isJsonRequest()) {
                $this->jsonResponse(['ok' => false, 'error' => $this->formatDbError($e, 'Error rápido')], 500);
            }
            setFlash('error', $this->formatDbError($e, 'Error al actualizar producto'));
        }
        $this->redirect('?c=Admin&a=productos');
    }

    public function producto_bulk(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?c=Admin&a=productos');
        }
        $ids = (array)($_POST['ids'] ?? []);
        $action = trim($_POST['bulk_action'] ?? '');
        $percent = (float)($_POST['bulk_percent'] ?? 0);
        try {
            $affected = $this->productoModel->bulkUpdate($ids, $action, $percent);
            if ($affected > 0) {
                setFlash('success', "Acción en lote aplicada sobre {$affected} producto(s).");
            } else {
                setFlash('error', 'Seleccioná al menos un producto y una acción válida.');
            }
        } catch (PDOException $e) {
            setFlash('error', $this->formatDbError($e, 'Error en acción masiva'));
        }
        $this->redirect('?c=Admin&a=productos');
    }

    public function producto_duplicate(): void {
        $id = (int)($_GET['id'] ?? 0);
        try {
            $newId = $this->productoModel->duplicateProducto($id);
            if ($newId > 0) {
                setFlash('success', 'Producto duplicado en estado Pausado con su galería, tags y talles. Editá los detalles y activalo.');
                $this->redirect('?c=Admin&a=producto_edit&id=' . $newId);
            }
            setFlash('error', 'No se encontró el producto a duplicar.');
        } catch (PDOException $e) {
            setFlash('error', $this->formatDbError($e, 'Error al duplicar producto'));
        }
        $this->redirect('?c=Admin&a=productos');
    }

    public function producto_set_main_image(): void {
        $imgId = (int)($_GET['img_id'] ?? 0);
        $prodId = (int)($_GET['producto_id'] ?? 0);
        if ($imgId > 0 && $prodId > 0) {
            $imgs = $this->productoModel->getImagenes($prodId);
            foreach ($imgs as $img) {
                if ((int)$img['id'] === $imgId && !empty($img['url_imagen'])) {
                    $this->productoModel->setImagenPrincipal($prodId, $img['url_imagen']);
                    setFlash('success', 'Imagen principal actualizada desde la galería.');
                    break;
                }
            }
        }
        $this->redirect('?c=Admin&a=producto_edit&id=' . $prodId);
    }

    public function producto_imagen_delete(): void {
        $imgId = (int)($_GET['img_id'] ?? 0);
        $prodId = (int)($_GET['producto_id'] ?? 0);
        if ($imgId > 0 && $prodId > 0) {
            $this->productoModel->deleteImagen($imgId, $prodId);
            setFlash('success', 'Imagen eliminada de la galería.');
        }
        $this->redirect('?c=Admin&a=producto_edit&id=' . $prodId);
    }

    public function producto_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->productoModel->deleteProducto($id);
            setFlash('success', 'Producto eliminado del catálogo.');
        }
        $this->redirect('?c=Admin&a=productos');
    }

    private function resolveProductAfterRedirect(int $id, string $defaultAction = 'variantes'): string {
        $after = trim($_POST['after_action'] ?? $defaultAction);
        switch ($after) {
            case 'catalog':
                return '?c=Admin&a=productos';
            case 'variantes':
                return '?c=Admin&a=variantes&producto_id=' . $id;
            case 'placas':
                return '?c=Admin&a=placas&producto_id=' . $id;
            case 'new':
                return '?c=Admin&a=producto_create';
            default:
                return '?c=Admin&a=producto_edit&id=' . $id;
        }
    }

    private function resolveBatchColorName(?int $colorId, string $fallbackName): string {
        if ($colorId) {
            $c = $this->taxonomyModel->getColorById($colorId);
            if ($c && !empty($c['nombre'])) {
                return $c['nombre'];
            }
        }
        return trim($fallbackName) ?: 'Único';
    }

    private function buildBatchSku(string $baseSku, string $colorName, string $size): string {
        $cleanBase = trim($baseSku);
        if ($cleanBase === '') {
            return '';
        }
        $colorToken = preg_replace('/[^A-Z0-9]/', '', strtoupper($colorName));
        $colorToken = substr($colorToken, 0, 4);
        $sizeToken  = strtoupper(preg_replace('/\s+/', '', trim($size)));
        return $cleanBase . ($colorToken !== '' ? '-' . $colorToken : '') . '-' . $sizeToken;
    }

    private function createInitialVariantsFromPost(int $productoId, string $defaultImg = ''): int {
        $sizes = array_values(array_unique(array_filter(array_map('trim', (array)($_POST['init_talles'] ?? [])))));
        if (empty($sizes)) {
            return 0;
        }
        Database::ensureSchemaUpgrades((new Database())->getConnection());
        $colorId     = !empty($_POST['init_color_id']) ? (int)$_POST['init_color_id'] : null;
        $colorNombre = $this->resolveBatchColorName($colorId, (string)($_POST['init_color_nombre'] ?? 'Negro'));
        $colorHex    = trim($_POST['init_color_hex'] ?? '#111115');
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $colorHex)) {
            $colorHex = '#111115';
        }
        $stock       = max(0, (int)($_POST['init_stock'] ?? 5));
        $baseSku     = trim($_POST['init_sku'] ?? '');

        $count = 0;
        foreach ($sizes as $t) {
            $this->varianteModel->createVariante([
                'producto_id'  => $productoId,
                'talle'        => $t,
                'color_id'     => $colorId,
                'color_nombre' => $colorNombre,
                'color_hex'    => $colorHex,
                'imagen_url'   => trim($defaultImg),
                'stock'        => $stock,
                'sku'          => $this->buildBatchSku($baseSku, $colorNombre, $t),
            ], true);
            $count++;
        }
        return $count;
    }

    private function extractProductInput(bool $isCreate, array &$warnings = []): array {
        $uploadErr = null;
        $uploadedMain = !empty($_FILES['imagen_file'])
            ? uploadMediaFile($_FILES['imagen_file'], 'productos', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'], $uploadErr)
            : null;
        if ($uploadErr !== null) {
            $warnings[] = $uploadErr;
        }

        $removeMain = !empty($_POST['remove_imagen_principal']);
        $urlMain = trim($_POST['imagen_url'] ?? '');

        if ($removeMain && $uploadedMain === null) {
            $imagenPrincipal = '';
        } elseif ($uploadedMain !== null) {
            $imagenPrincipal = $uploadedMain;
        } elseif (!$isCreate && $uploadErr !== null && $urlMain === '') {
            // Preservar imagen existente si falló la subida nueva
            $imagenPrincipal = null;
        } else {
            $imagenPrincipal = $urlMain;
        }

        $badgesRaw = trim($_POST['badges_texto'] ?? '');
        $badges = $badgesRaw !== ''
            ? array_values(array_filter(array_map('trim', explode(',', $badgesRaw))))
            : [];

        $specsInput = $_POST['specs'] ?? [];
        if (is_string($specsInput)) {
            $specsInput = explode("\n", $specsInput);
        }
        $specs = array_values(array_filter(array_map('trim', $specsInput)));

        return [
            'codigo'             => $_POST['codigo'] ?? '',
            'tipo'               => $_POST['tipo'] ?? 'botines',
            'categoria_id'       => $_POST['categoria_id'] ?? null,
            'nombre'             => $_POST['nombre'] ?? '',
            'marca'              => $_POST['marca'] ?? '',
            'descripcion'        => $_POST['descripcion'] ?? '',
            'precio_lista'       => $_POST['precio_lista'] ?? 0,
            'es_oferta'          => !empty($_POST['es_oferta']),
            'calificacion'       => $_POST['calificacion'] ?? 5.0,
            'badges'             => $badges,
            'specs'              => $specs,
            'imagen_principal'   => $imagenPrincipal,
            'estado_publicacion' => $_POST['estado_publicacion'] ?? 'activo',
            'destacado'          => !empty($_POST['destacado']),
        ];
    }

    private function handleGalleryUploadsAndUrls(int $producto_id, array &$warnings = []): void {
        if (!empty($_FILES['galeria_files']['name']) && is_array($_FILES['galeria_files']['name'])) {
            $total = count($_FILES['galeria_files']['name']);
            for ($i = 0; $i < $total; $i++) {
                $single = [
                    'name'     => $_FILES['galeria_files']['name'][$i],
                    'type'     => $_FILES['galeria_files']['type'][$i],
                    'tmp_name' => $_FILES['galeria_files']['tmp_name'][$i],
                    'error'    => $_FILES['galeria_files']['error'][$i],
                    'size'     => $_FILES['galeria_files']['size'][$i],
                ];
                $galErr = null;
                $path = uploadMediaFile($single, 'productos', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'], $galErr);
                if ($path) {
                    $this->productoModel->addImagen($producto_id, $path, $i);
                } elseif ($galErr !== null) {
                    $warnings[] = $single['name'] . ': ' . $galErr;
                }
            }
        }

        $extraUrlsRaw = trim($_POST['galeria_urls'] ?? '');
        if ($extraUrlsRaw !== '') {
            $lines = preg_split('/\r\n|\r|\n/', $extraUrlsRaw);
            foreach ($lines as $idx => $url) {
                $u = trim($url);
                if ($u !== '') {
                    $this->productoModel->addImagen($producto_id, $u, 100 + $idx);
                }
            }
        }
    }

    // ==================== VARIANTES (TALLES / COLORES / STOCK) ====================
    public function variantes(): void {
        Database::ensureSchemaUpgrades((new Database())->getConnection());
        $producto_id = (int)($_GET['producto_id'] ?? 0);
        $producto = $this->productoModel->getProductoById($producto_id);
        if (!$producto) {
            setFlash('error', 'Producto no encontrado.');
            $this->redirect('?c=Admin&a=productos');
        }

        $this->renderAdmin('admin/variantes/index', 'productos', 'Variantes & Stock', [
            'producto'    => $producto,
            'variantes'   => $this->varianteModel->getVariantesByProducto($producto_id),
            'colores'     => $this->taxonomyModel->getColores(true),
            'imagenes'    => $this->productoModel->getImagenes($producto_id),
            'guiasTalles' => $this->contenidoModel->getGuiasTalles($producto['tipo'] ?? null),
        ]);
    }

    public function variante_save(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?c=Admin&a=productos');
        }
        Database::ensureSchemaUpgrades((new Database())->getConnection());
        $producto_id = (int)($_POST['producto_id'] ?? 0);
        $variante_id = (int)($_POST['id'] ?? 0);

        $colorImgUrl = trim((string)($_POST['color_imagen_url'] ?? ''));
        if (!empty($_FILES['color_imagen_file']) && !empty($_FILES['color_imagen_file']['name'])) {
            $imgErr = null;
            $uploadedVarImg = uploadMediaFile($_FILES['color_imagen_file'], 'productos', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'], $imgErr);
            if ($uploadedVarImg !== null) {
                $colorImgUrl = $uploadedVarImg;
                if ($producto_id > 0) {
                    $this->productoModel->addImagen($producto_id, $uploadedVarImg, 50);
                }
            }
        }

        if (!empty($_POST['batch_mode'])) {
            $loteTalles = array_values(array_filter(array_map('trim', (array)($_POST['talles_lote'] ?? []))));
            if (empty($loteTalles)) {
                setFlash('error', 'Seleccioná al menos un talle para generar el lote.');
                $this->redirect('?c=Admin&a=variantes&producto_id=' . $producto_id);
            }

            try {
                $count = 0;
                $baseSku = trim($_POST['sku'] ?? '');
                $colorId = !empty($_POST['color_id']) ? (int)$_POST['color_id'] : null;
                $colorName = $this->resolveBatchColorName($colorId, (string)($_POST['color_nombre'] ?? 'Negro'));
                $replaceStock = (($_POST['stock_mode'] ?? 'set') === 'set');

                foreach ($loteTalles as $t) {
                    $this->varianteModel->createVariante([
                        'producto_id'  => $producto_id,
                        'talle'        => $t,
                        'color_id'     => $colorId,
                        'color_nombre' => $colorName,
                        'color_hex'    => $_POST['color_hex'] ?? '#111115',
                        'imagen_url'   => $colorImgUrl,
                        'stock'        => $_POST['stock'] ?? 0,
                        'sku'          => $this->buildBatchSku($baseSku, $colorName, $t),
                    ], $replaceStock);
                    $count++;
                }
                if ($colorImgUrl !== '') {
                    $this->varianteModel->syncImagenByColor($producto_id, $colorName, $colorImgUrl);
                }
                setFlash('success', "Se generaron/actualizaron {$count} variantes ({$colorName}).");
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al generar lote de variantes'));
            }
            $this->redirect('?c=Admin&a=variantes&producto_id=' . $producto_id);
        }

        $talleSingle = trim($_POST['talle'] ?? '');
        if ($talleSingle === '') {
            setFlash('error', 'El talle es obligatorio.');
            $this->redirect('?c=Admin&a=variantes&producto_id=' . $producto_id);
        }

        $colorIdSingle = !empty($_POST['color_id']) ? (int)$_POST['color_id'] : null;
        $colorNameSingle = $this->resolveBatchColorName($colorIdSingle, (string)($_POST['color_nombre'] ?? 'Negro'));
        $data = [
            'producto_id'  => $producto_id,
            'talle'        => $talleSingle,
            'color_id'     => $colorIdSingle,
            'color_nombre' => $_POST['color_nombre'] ?? 'Negro',
            'color_hex'    => $_POST['color_hex'] ?? '#111115',
            'imagen_url'   => $colorImgUrl,
            'stock'        => $_POST['stock'] ?? 0,
            'sku'          => $_POST['sku'] ?? '',
        ];

        try {
            if ($variante_id > 0) {
                $this->varianteModel->updateVariante($variante_id, $data);
                setFlash('success', 'Variante actualizada.');
            } else {
                $this->varianteModel->createVariante($data, false);
                setFlash('success', 'Variante agregada.');
            }
            if (!empty($_POST['sync_color_img']) && $colorImgUrl !== '') {
                $this->varianteModel->syncImagenByColor($producto_id, $colorNameSingle, $colorImgUrl);
            }
        } catch (PDOException $e) {
            setFlash('error', $this->formatDbError($e, 'No se pudo guardar la variante'));
        }
        $this->redirect('?c=Admin&a=variantes&producto_id=' . $producto_id);
    }

    public function variante_bulk_update(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?c=Admin&a=productos');
        }
        $producto_id = (int)($_POST['producto_id'] ?? 0);
        try {
            $updated = $this->varianteModel->bulkUpdateStock($producto_id, (array)($_POST['variantes'] ?? []));
            setFlash('success', "Stock e inventario actualizado en {$updated} variante(s).");
        } catch (PDOException $e) {
            setFlash('error', $this->formatDbError($e, 'Error al guardar stock masivo'));
        }
        $this->redirect('?c=Admin&a=variantes&producto_id=' . $producto_id);
    }

    public function variante_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        $producto_id = (int)($_GET['producto_id'] ?? 0);
        if ($id > 0) {
            $this->varianteModel->deleteVariante($id);
            setFlash('success', 'Variante eliminada.');
        }
        $this->redirect('?c=Admin&a=variantes&producto_id=' . $producto_id);
    }

    // ==================== TAXONOMÍAS (CATEGORÍAS, COLORES, TECNOLOGÍAS) ====================
    public function taxonomias(): void {
        $this->renderAdmin('admin/taxonomias/index', 'taxonomias', 'Categorías, Colores & Tecnologías', [
            'categorias'  => $this->taxonomyModel->getCategorias(),
            'colores'     => $this->taxonomyModel->getColores(),
            'tecnologias' => $this->taxonomyModel->getTecnologias(),
        ]);
    }

    public function categoria_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'tipo'        => $_POST['tipo'] ?? 'botines',
                'nombre'      => $_POST['nombre'] ?? '',
                'slug'        => $_POST['slug'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'orden'       => $_POST['orden'] ?? 0,
                'activo'      => !empty($_POST['activo']),
            ];
            try {
                if ($id > 0) {
                    $this->taxonomyModel->updateCategoria($id, $data);
                    setFlash('success', 'Categoría actualizada.');
                } else {
                    $this->taxonomyModel->createCategoria($data);
                    setFlash('success', 'Categoría creada.');
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar categoría'));
            }
        }
        $this->redirect('?c=Admin&a=taxonomias#categorias');
    }

    public function categoria_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->taxonomyModel->deleteCategoria($id);
            setFlash('success', 'Categoría eliminada.');
        }
        $this->redirect('?c=Admin&a=taxonomias#categorias');
    }

    public function color_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'nombre'    => $_POST['nombre'] ?? '',
                'hex_color' => $_POST['hex_color'] ?? '#111115',
                'orden'     => $_POST['orden'] ?? 0,
                'activo'    => !empty($_POST['activo']),
            ];
            try {
                if ($id > 0) {
                    $this->taxonomyModel->updateColor($id, $data);
                    setFlash('success', 'Color actualizado.');
                } else {
                    $this->taxonomyModel->createColor($data);
                    setFlash('success', 'Color creado.');
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar color'));
            }
        }
        $this->redirect('?c=Admin&a=taxonomias#colores');
    }

    public function color_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->taxonomyModel->deleteColor($id);
            setFlash('success', 'Color eliminado.');
        }
        $this->redirect('?c=Admin&a=taxonomias#colores');
    }

    public function tecnologia_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'orden'  => $_POST['orden'] ?? 0,
                'activo' => !empty($_POST['activo']),
            ];
            try {
                if ($id > 0) {
                    $this->taxonomyModel->updateTecnologia($id, $data);
                    setFlash('success', 'Tecnología actualizada.');
                } else {
                    $this->taxonomyModel->createTecnologia($data);
                    setFlash('success', 'Tecnología agregada.');
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar tecnología'));
            }
        }
        $this->redirect('?c=Admin&a=taxonomias#tecnologias');
    }

    public function tecnologia_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->taxonomyModel->deleteTecnologia($id);
            setFlash('success', 'Tecnología eliminada.');
        }
        $this->redirect('?c=Admin&a=taxonomias#tecnologias');
    }

    // ==================== HERO SLIDER PRINCIPAL ====================
    public function sliders(): void {
        try {
            Database::ensureSchemaUpgrades((new Database())->getConnection());
        } catch (Throwable $ignored) {
        }
        $this->renderAdmin('admin/sliders/index', 'sliders', 'Hero Slider Principal', [
            'slides'     => $this->contenidoModel->getSlides(),
            'productos'  => $this->productoModel->getProductos(['estado' => 'activo']),
            'categorias' => $this->taxonomyModel->getCategorias(true),
            'tecnologias'=> $this->taxonomyModel->getTecnologias(true),
        ]);
    }

    public function slider_config_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->configModel->updateInicioSliderConfig([
                    'hero_modo'                => $_POST['hero_modo'] ?? 'hibrido',
                    'hero_rotar_orden'         => !empty($_POST['hero_rotar_orden']),
                    'hero_intervalo_seg'       => $_POST['hero_intervalo_seg'] ?? 5,
                    'inicio_sliders_categoria' => !empty($_POST['inicio_sliders_categoria']),
                ]);
                setFlash('success', 'Configuración de rotación del inicio y carruseles actualizada.');
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar configuración del slider'));
            }
        }
        $this->redirect('?c=Admin&a=sliders');
    }

    public function slider_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'numero_orden'         => $_POST['numero_orden'] ?? '01',
                'producto_id'          => $_POST['producto_id'] ?? 0,
                'etiqueta_categoria'   => $_POST['etiqueta_categoria'] ?? '',
                'nombre_corto_tab'     => $_POST['nombre_corto_tab'] ?? '',
                'badge'                => $_POST['badge'] ?? 'DESTACADO',
                'tecnologia_destacada' => $_POST['tecnologia_destacada'] ?? '',
                'filtro_tipo'          => $_POST['filtro_tipo'] ?? 'botines',
                'filtro_categoria'     => $_POST['filtro_categoria'] ?? '',
                'filtro_tag'           => $_POST['filtro_tag'] ?? '',
                'orden'                => $_POST['orden'] ?? 0,
                'activo'               => !empty($_POST['activo']),
            ];
            try {
                if ($id > 0) {
                    $this->contenidoModel->updateSlide($id, $data);
                    setFlash('success', 'Slide actualizado.');
                } else {
                    $this->contenidoModel->createSlide($data);
                    setFlash('success', 'Slide agregado al Hero.');
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar slide'));
            }
        }
        $this->redirect('?c=Admin&a=sliders');
    }

    public function slider_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->deleteSlide($id);
            setFlash('success', 'Slide eliminado.');
        }
        $this->redirect('?c=Admin&a=sliders');
    }

    // ==================== REELS EN ACCIÓN 9:16 ====================
    public function reels(): void {
        $this->renderAdmin('admin/reels/index', 'reels', 'Reels en Acción 9:16', [
            'reels'     => $this->contenidoModel->getReels(),
            'productos' => $this->productoModel->getProductos(),
        ]);
    }

    public function reel_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $imgErr = null;
            $vidErr = null;
            $imgFile = !empty($_FILES['imagen_file'])
                ? uploadMediaFile($_FILES['imagen_file'], 'reels', ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'], $imgErr)
                : null;
            $vidFile = !empty($_FILES['video_file'])
                ? uploadMediaFile($_FILES['video_file'], 'reels', ['mp4', 'webm', 'mov'], $vidErr)
                : null;

            $data = [
                'producto_id'    => $_POST['producto_id'] ?? 0,
                'categoria'      => $_POST['categoria'] ?? 'Pruebas en Cancha',
                'duracion'       => $_POST['duracion'] ?? '0:15',
                'vistas'         => $_POST['vistas'] ?? 0,
                'likes'          => $_POST['likes'] ?? 0,
                'imagen_portada' => $imgFile ?: trim($_POST['imagen_url'] ?? ''),
                'video_url'      => $vidFile ?: (isset($_POST['video_url']) ? trim($_POST['video_url']) : null),
                'orden'          => $_POST['orden'] ?? 0,
                'activo'         => !empty($_POST['activo']),
            ];

            try {
                if ($id > 0) {
                    $this->contenidoModel->updateReel($id, $data);
                    $msg = 'Reel actualizado.';
                } else {
                    $this->contenidoModel->createReel($data);
                    $msg = 'Reel creado.';
                }
                $warns = array_filter([$imgErr, $vidErr]);
                if (!empty($warns)) {
                    setFlash('error', $msg . ' Aviso archivos: ' . implode(' ', $warns));
                } else {
                    setFlash('success', $msg);
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar reel'));
            }
        }
        $this->redirect('?c=Admin&a=reels');
    }

    public function reel_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->deleteReel($id);
            setFlash('success', 'Reel eliminado.');
        }
        $this->redirect('?c=Admin&a=reels');
    }

    public function reel_comentarios(): void {
        $reelId = (int)($_GET['reel_id'] ?? 0);
        $reel = $this->contenidoModel->getReelById($reelId);
        if (!$reel) {
            setFlash('error', 'Reel no encontrado.');
            $this->redirect('?c=Admin&a=reels');
        }

        $this->renderAdmin('admin/reels/comentarios', 'reels', 'Comentarios del Reel', [
            'reel'        => $reel,
            'comentarios' => $this->contenidoModel->getReelComentarios($reelId),
        ]);
    }

    public function reel_comentario_save(): void {
        $reelId = (int)($_POST['reel_id'] ?? 0);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $autor = trim((string)($_POST['autor'] ?? ''));
            $comentario = trim((string)($_POST['comentario'] ?? ''));
            if ($id > 0 && $autor !== '' && $comentario !== '') {
                $this->contenidoModel->updateReelComentario($id, [
                    'autor'      => $autor,
                    'comentario' => $comentario,
                    'aprobado'   => !empty($_POST['aprobado']),
                ]);
                setFlash('success', 'Comentario actualizado.');
            } else {
                setFlash('error', 'Completá autor y comentario para guardar.');
            }
        }
        $this->redirect('?c=Admin&a=reel_comentarios&reel_id=' . $reelId);
    }

    public function reel_comentario_toggle(): void {
        $id = (int)($_GET['id'] ?? 0);
        $reelId = (int)($_GET['reel_id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->toggleReelComentarioAprobado($id);
            setFlash('success', 'Visibilidad del comentario actualizada.');
        }
        $this->redirect('?c=Admin&a=reel_comentarios&reel_id=' . $reelId);
    }

    public function reel_comentario_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        $reelId = (int)($_GET['reel_id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->deleteReelComentario($id);
            setFlash('success', 'Comentario eliminado.');
        }
        $this->redirect('?c=Admin&a=reel_comentarios&reel_id=' . $reelId);
    }

    // ==================== ANUNCIOS & MARQUESINAS ====================
    public function anuncios(): void {
        $this->renderAdmin('admin/anuncios/index', 'anuncios', 'Anuncios & Marquesinas', [
            'anuncios' => $this->contenidoModel->getAnuncios(),
        ]);
    }

    public function anuncio_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'ubicacion'   => $_POST['ubicacion'] ?? 'top_bar',
                'texto'       => $_POST['texto'] ?? '',
                'icono_emoji' => $_POST['icono_emoji'] ?? '',
                'color_punto' => $_POST['color_punto'] ?? 'amberGold',
                'orden'       => $_POST['orden'] ?? 0,
                'activo'      => !empty($_POST['activo']),
            ];
            if ($id > 0) {
                $this->contenidoModel->updateAnuncio($id, $data);
                setFlash('success', 'Anuncio actualizado.');
            } else {
                $this->contenidoModel->createAnuncio($data);
                setFlash('success', 'Anuncio creado.');
            }
        }
        $this->redirect('?c=Admin&a=anuncios');
    }

    public function anuncio_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->deleteAnuncio($id);
            setFlash('success', 'Anuncio eliminado.');
        }
        $this->redirect('?c=Admin&a=anuncios');
    }

    // ==================== GUÍA DE TALLES & AYUDA FAQ ====================
    public function ayuda(): void {
        $allTalles = $this->contenidoModel->getGuiasTalles(null);
        $this->renderAdmin('admin/ayuda/index', 'ayuda', 'Guía de Talles & Ayuda FAQ', [
            'faqs'         => $this->contenidoModel->getFaqs(),
            'tallesBotines'=> array_values(array_filter($allTalles, static fn($t) => ($t['tipo'] ?? '') === 'botines')),
            'tallesRopa'   => array_values(array_filter($allTalles, static fn($t) => ($t['tipo'] ?? '') === 'ropa')),
        ]);
    }

    public function ayuda_seed(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $added = $this->configModel->seedCustomerInfo();
            $total = ($added['anuncios'] ?? 0) + ($added['guias_talles'] ?? 0) + ($added['faqs'] ?? 0);
            if ($total > 0) {
                setFlash('success', "Información al cliente cargada: {$added['guias_talles']} talles, {$added['faqs']} FAQs y {$added['anuncios']} anuncios.");
            } else {
                setFlash('success', 'Las guías de talles, preguntas frecuentes y anuncios ya tienen contenido cargado.');
            }
        }
        $this->redirect('?c=Admin&a=ayuda');
    }

    public function faq_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'icono'     => $_POST['icono'] ?? '✨',
                'pregunta'  => $_POST['pregunta'] ?? '',
                'respuesta' => $_POST['respuesta'] ?? '',
                'orden'     => $_POST['orden'] ?? 0,
                'activo'    => !empty($_POST['activo']),
            ];
            if ($id > 0) {
                $this->contenidoModel->updateFaq($id, $data);
                setFlash('success', 'FAQ actualizada.');
            } else {
                $this->contenidoModel->createFaq($data);
                setFlash('success', 'FAQ creada.');
            }
        }
        $this->redirect('?c=Admin&a=ayuda#faqs');
    }

    public function faq_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->deleteFaq($id);
            setFlash('success', 'FAQ eliminada.');
        }
        $this->redirect('?c=Admin&a=ayuda#faqs');
    }

    public function guia_talle_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'tipo'  => $_POST['tipo'] ?? 'botines',
                'col1'  => trim((string)($_POST['col1'] ?? '')),
                'col2'  => trim((string)($_POST['col2'] ?? '')),
                'col3'  => trim((string)($_POST['col3'] ?? '')),
                'col4'  => trim((string)($_POST['col4'] ?? '')),
                'orden' => $_POST['orden'] ?? 0,
            ];
            if ($data['col1'] === '' || $data['col4'] === '') {
                setFlash('error', 'Completá al menos el talle principal y la medida (cm/largo).');
                $this->redirect('?c=Admin&a=ayuda#talles');
            }
            if ($id > 0) {
                $this->contenidoModel->updateGuiaTalle($id, $data);
                setFlash('success', 'Fila actualizada en la Guía de Talles.');
            } else {
                $this->contenidoModel->createGuiaTalle($data);
                setFlash('success', 'Fila agregada a la Guía de Talles.');
            }
        }
        $this->redirect('?c=Admin&a=ayuda#talles');
    }

    public function guia_talle_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->deleteGuiaTalle($id);
            setFlash('success', 'Fila eliminada.');
        }
        $this->redirect('?c=Admin&a=ayuda#talles');
    }

    // ==================== PEDIDOS & TRACKING ====================
    public function pedidos(): void {
        $filters = [
            'estado_pago'  => $_GET['estado_pago'] ?? '',
            'estado_envio' => $_GET['estado_envio'] ?? '',
            'search'       => $_GET['q'] ?? '',
        ];
        $this->renderAdmin('admin/pedidos/index', 'pedidos', 'Pedidos & Tracking', [
            'pedidos' => $this->pedidoModel->getPedidos($filters),
            'filters' => $filters,
        ]);
    }

    public function pedido_detalle(): void {
        $id = (int)($_GET['id'] ?? 0);
        $pedido = $this->pedidoModel->getPedidoById($id);
        if (!$pedido) {
            setFlash('error', 'Pedido no encontrado.');
            $this->redirect('?c=Admin&a=pedidos');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_POST['estado_pago'])) {
                $this->pedidoModel->updateEstadoPago($id, $_POST['estado_pago']);
            }
            if (!empty($_POST['estado_envio'])) {
                $paso = (int)($_POST['tracking_paso'] ?? 1);
                $eta  = $_POST['eta_envio'] ?? 'Despacho en 24hs hábiles';
                $this->pedidoModel->updateTrackingAndEnvio($id, $_POST['estado_envio'], $paso, $eta);
            }
            setFlash('success', 'Estado y seguimiento del pedido actualizados.');
            $this->redirect('?c=Admin&a=pedido_detalle&id=' . $id);
        }

        $this->renderAdmin('admin/pedidos/detalle', 'pedidos', 'Pedido ' . $pedido['codigo_tracking'], [
            'pedido' => $pedido,
            'items'  => $this->pedidoModel->getPedidoItems($id),
        ]);
    }

    // ==================== CLIENTES ====================
    public function clientes(): void {
        $search = trim((string)($_GET['q'] ?? ''));
        $this->renderAdmin('admin/clientes/index', 'clientes', 'Clientes Registrados', [
            'clientes' => $this->clienteModel->getClientes($search),
            'search'   => $search,
        ]);
    }

    public function cliente_save(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('?c=Admin&a=clientes');
        }
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            'nombre'        => trim($_POST['nombre'] ?? ''),
            'email'         => trim($_POST['email'] ?? ''),
            'telefono'      => trim($_POST['telefono'] ?? ''),
            'dni'           => trim($_POST['dni'] ?? ''),
            'direccion'     => trim($_POST['direccion'] ?? ''),
            'codigo_postal' => trim($_POST['codigo_postal'] ?? ''),
            'localidad'     => trim($_POST['localidad'] ?? ''),
        ];
        if ($data['nombre'] === '' || $data['email'] === '') {
            setFlash('error', 'El nombre y el email del cliente son obligatorios.');
            $this->redirect('?c=Admin&a=clientes');
        }
        try {
            if ($id > 0) {
                $this->clienteModel->updateCliente($id, $data);
                setFlash('success', 'Datos del cliente actualizados correctamente.');
            } else {
                $this->clienteModel->createCliente($data);
                setFlash('success', 'Cliente agregado a la base de datos.');
            }
        } catch (PDOException $e) {
            setFlash('error', $this->formatDbError($e, 'Error al guardar cliente'));
        }
        $this->redirect('?c=Admin&a=clientes');
    }

    public function cliente_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            try {
                $this->clienteModel->deleteCliente($id);
                setFlash('success', 'Cliente eliminado.');
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'No se puede eliminar un cliente con pedidos vinculados'));
            }
        }
        $this->redirect('?c=Admin&a=clientes');
    }

    // ==================== CUPONES ====================
    public function cupones(): void {
        $this->renderAdmin('admin/cupones/index', 'cupones', 'Cupones de Descuento', [
            'cupones' => $this->cuponModel->getAll(),
        ]);
    }

    public function cupon_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'codigo'               => $_POST['codigo'] ?? '',
                'descripcion'          => $_POST['descripcion'] ?? '',
                'porcentaje_descuento' => $_POST['porcentaje_descuento'] ?? 10,
                'monto_minimo'         => $_POST['monto_minimo'] ?? 0,
                'usos_maximos'         => $_POST['usos_maximos'] ?? null,
                'fecha_expiracion'     => $_POST['fecha_expiracion'] ?? null,
                'activo'               => !empty($_POST['activo']),
            ];
            try {
                if ($id > 0) {
                    $this->cuponModel->update($id, $data);
                    setFlash('success', 'Cupón actualizado.');
                } else {
                    $this->cuponModel->create($data);
                    setFlash('success', 'Cupón creado.');
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar cupón'));
            }
        }
        $this->redirect('?c=Admin&a=cupones');
    }

    public function cupon_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->cuponModel->delete($id);
            setFlash('success', 'Cupón eliminado.');
        }
        $this->redirect('?c=Admin&a=cupones');
    }

    // ==================== RESEÑAS ====================
    public function resenas(): void {
        $this->renderAdmin('admin/resenas/index', 'resenas', 'Reseñas Verificadas', [
            'resenas' => $this->contenidoModel->getResenas(),
        ]);
    }

    public function resena_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $autor = trim((string)($_POST['autor'] ?? ''));
            $comentario = trim((string)($_POST['comentario'] ?? ''));
            if ($id > 0 && $autor !== '' && $comentario !== '') {
                $this->contenidoModel->updateResena($id, [
                    'autor'      => $autor,
                    'estrellas'  => (int)($_POST['estrellas'] ?? 5),
                    'comentario' => $comentario,
                    'aprobado'   => !empty($_POST['aprobado']),
                ]);
                setFlash('success', 'Reseña actualizada.');
            } else {
                setFlash('error', 'Completá autor y texto de la reseña.');
            }
        }
        $this->redirect('?c=Admin&a=resenas');
    }

    public function resena_toggle(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->toggleResenaAprobado($id);
            setFlash('success', 'Estado de reseña actualizado.');
        }
        $this->redirect('?c=Admin&a=resenas');
    }

    public function resena_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->contenidoModel->deleteResena($id);
            setFlash('success', 'Reseña eliminada.');
        }
        $this->redirect('?c=Admin&a=resenas');
    }

    // ==================== PLACAS REDES SOCIALES ====================
    public function placas(): void {
        Database::ensureSchemaUpgrades((new Database())->getConnection());
        $config = $this->configModel->getConfig();
        $products = $this->productoModel->getStorefrontCatalog(false, false);
        $categorias = $this->taxonomyModel->getCategorias(false);
        $plaqueCategorySettings = $this->configModel->getPlaqueCategorySettings($categorias);
        $colores = $this->taxonomyModel->getColores(false);
        $colorsMap = [];
        foreach ($colores as $c) {
            $colorsMap[$c['nombre']] = $c['hex_color'];
        }
        foreach ($products as $prod) {
            foreach ($prod['variants'] as $v) {
                if (!isset($colorsMap[$v['color']])) {
                    $colorsMap[$v['color']] = $v['hex'] ?: '#111115';
                }
            }
        }

        $selectedId = (string)((int)($_GET['producto_id'] ?? 0));
        if ($selectedId === '0' && !empty($products)) {
            $selectedId = (string)$products[0]['id'];
        }

        $this->renderAdmin('admin/placas/index', 'placas', 'Placas para Redes Sociales', [
            'config'                 => $config,
            'products'               => $products,
            'categories'             => $categorias,
            'plaqueCategorySettings' => $plaqueCategorySettings,
            'colorsMap'              => $colorsMap,
            'selectedId'             => $selectedId,
        ]);
    }

    public function placas_colores_save(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['ok' => false, 'error' => 'Método no permitido.'], 405);
        }
        $rawBody = file_get_contents('php://input');
        $payload = $rawBody !== '' ? json_decode($rawBody, true) : null;
        if (!is_array($payload) && isset($_POST['payload'])) {
            $payload = json_decode((string)$_POST['payload'], true);
        }
        if (!is_array($payload)) {
            $this->jsonResponse(['ok' => false, 'error' => 'Datos de colores inválidos.'], 400);
        }

        try {
            $categorias = $this->taxonomyModel->getCategorias(false);
            $saved = $this->configModel->savePlaqueCategorySettings($payload, $categorias);
            $this->jsonResponse([
                'ok'       => true,
                'message'  => 'Colores diferenciadores de categorías guardados para Feed 4:5 y 1:1.',
                'settings' => $saved,
            ]);
        } catch (PDOException $e) {
            $this->jsonResponse(['ok' => false, 'error' => $this->formatDbError($e, 'Error guardando colores de placas')], 500);
        }
    }

    public function placas_og_save(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->jsonResponse(['ok' => false, 'error' => 'Método no permitido.'], 405);
        }

        $rawBody = file_get_contents('php://input');
        $payload = $rawBody !== '' ? json_decode($rawBody, true) : null;
        if (!is_array($payload)) {
            $this->jsonResponse(['ok' => false, 'error' => 'Carga JSON inválida.'], 400);
        }

        $productoId = (int)($payload['productoId'] ?? 0);
        $imageData = trim((string)($payload['imageData'] ?? ''));
        if ($productoId <= 0 || !preg_match('#^data:(image/(?:jpeg|png|webp));base64,([A-Za-z0-9+/=\s]+)$#', $imageData, $m)) {
            $this->jsonResponse(['ok' => false, 'error' => 'Producto o imagen base64 inválida.'], 400);
        }

        $mime = $m[1];
        $ext = $mime === 'image/png' ? 'png' : ($mime === 'image/webp' ? 'webp' : 'jpg');
        $bytes = base64_decode(preg_replace('/\s+/', '', $m[2]), true);
        if ($bytes === false || $bytes === '') {
            $this->jsonResponse(['ok' => false, 'error' => 'No se pudo decodificar la placa generada.'], 400);
        }

        $errMsg = null;
        $storedUrl = storeMediaBytesInDatabase($bytes, "og_plaque_1x1_{$productoId}.{$ext}", $mime, $errMsg);
        if ($storedUrl === null) {
            $this->jsonResponse(['ok' => false, 'error' => $errMsg ?: 'No se pudo guardar la imagen en la base de datos.'], 500);
        }

        try {
            $pdo = (new Database())->getConnection();
            Database::ensureSchemaUpgrades($pdo);
            $stmt = $pdo->prepare('UPDATE productos SET og_imagen_url = :url WHERE id = :id');
            $stmt->execute([':url' => $storedUrl, ':id' => $productoId]);
            $this->jsonResponse([
                'ok'          => true,
                'productoId'  => $productoId,
                'ogImageUrl'  => $storedUrl,
                'resolvedUrl' => baseUrl(ltrim($storedUrl, '/')),
                'message'     => 'Portada 1:1 Oscura fijada como imagen oficial al compartir la URL del producto.',
            ]);
        } catch (PDOException $e) {
            $this->jsonResponse(['ok' => false, 'error' => $this->formatDbError($e, 'Error guardando portada OG del producto')], 500);
        }
    }

    // ==================== CONFIGURACIÓN TIENDA & PAGOS ====================
    public function configuracion(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                Database::ensureSchemaUpgrades((new Database())->getConnection());
                if (!empty($_POST['seed_base_structure'])) {
                    $this->configModel->seedRecommendedStructure();
                    setFlash('success', 'Estructura base cargada (Categorías, Colores, Tecnologías, Talles, Anuncios, FAQs y Cupón PANTERA10).');
                    $this->redirect('?c=Admin&a=configuracion');
                }

                $this->configModel->updateConfig($_POST);
                setFlash('success', 'Configuración guardada correctamente.');
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al actualizar configuración'));
            }
            $this->redirect('?c=Admin&a=configuracion');
        }

        $this->renderAdmin('admin/configuracion/index', 'configuracion', 'Configuración, Pagos & Envíos', []);
    }

    // ==================== USUARIOS ADMIN ====================
    public function usuarios(): void {
        $this->renderAdmin('admin/usuarios/index', 'usuarios', 'Usuarios Administradores', [
            'usuarios' => $this->usuarioModel->getAll(),
        ]);
    }

    public function usuario_save(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $data = [
                'nombre'   => $_POST['nombre'] ?? '',
                'email'    => $_POST['email'] ?? '',
                'rol'      => $_POST['rol'] ?? 'editor',
                'activo'   => !empty($_POST['activo']),
                'password' => $_POST['password'] ?? '',
            ];
            try {
                if ($id > 0) {
                    $this->usuarioModel->update($id, $data);
                    if (($_SESSION['admin_user']['id'] ?? 0) === $id) {
                        $_SESSION['admin_user']['nombre'] = $data['nombre'];
                        $_SESSION['admin_user']['email']  = $data['email'];
                        $_SESSION['admin_user']['rol']    = $data['rol'];
                    }
                    setFlash('success', 'Usuario administrador actualizado.');
                } else {
                    if (empty($data['password'])) {
                        setFlash('error', 'Debés definir una contraseña para el nuevo usuario.');
                        $this->redirect('?c=Admin&a=usuarios');
                    }
                    $this->usuarioModel->create($data);
                    setFlash('success', 'Usuario administrador creado.');
                }
            } catch (PDOException $e) {
                setFlash('error', $this->formatDbError($e, 'Error al guardar usuario'));
            }
        }
        $this->redirect('?c=Admin&a=usuarios');
    }

    public function usuario_delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0 && $id !== ($_SESSION['admin_user']['id'] ?? 0)) {
            $this->usuarioModel->delete($id);
            setFlash('success', 'Usuario eliminado.');
        } else {
            setFlash('error', 'No podés eliminar tu propia sesión activa.');
        }
        $this->redirect('?c=Admin&a=usuarios');
    }
}
