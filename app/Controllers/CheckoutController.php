<?php
// app/Controllers/CheckoutController.php

class CheckoutController extends Controller {
    private $configModel;
    private $productoModel;
    private $varianteModel;
    private $clienteModel;
    private $pedidoModel;
    private $cuponModel;

    public function __construct() {
        $this->configModel   = $this->model('ConfigModel');
        $this->productoModel = $this->model('ProductoModel');
        $this->varianteModel = $this->model('VarianteModel');
        $this->clienteModel  = $this->model('ClienteModel');
        $this->pedidoModel   = $this->model('PedidoModel');
        $this->cuponModel    = $this->model('CuponModel');
    }

    public function index(): void {
        header('Location: ?c=Home&a=index');
        exit;
    }

    public function submit(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'message' => 'Método no permitido'], 405);
        }

        $config = $this->configModel->getConfig();
        $nombre = trim($_POST['nombre'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dni = trim($_POST['dni'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $cp = trim($_POST['codigo_postal'] ?? '');
        $localidad = trim($_POST['localidad'] ?? '');
        $metodoPago = ($_POST['metodo_pago'] ?? 'transferencia') === 'mercadopago' ? 'mercadopago' : 'transferencia';
        $mpSubmetodo = trim($_POST['mp_submetodo'] ?? 'card');
        $mpCuotas = max(1, (int)($_POST['mp_cuotas'] ?? 1));
        $cuponCodigo = strtoupper(trim($_POST['cupon_codigo'] ?? ''));
        $items = json_decode($_POST['items_json'] ?? '[]', true);

        if ($nombre === '' || $telefono === '' || $email === '' || $direccion === '' || empty($items) || !is_array($items)) {
            jsonResponse(['success' => false, 'message' => 'Completá todos los campos obligatorios y verificá tu carrito.'], 422);
        }

        // 1. Validar stock y calcular precios reales desde DB
        $subtotal = 0.0;
        $orderItems = [];
        foreach ($items as $item) {
            $prodId = (int)($item['productId'] ?? 0);
            $varId  = (int)($item['varianteId'] ?? 0);
            $qty    = max(1, (int)($item['qty'] ?? 1));

            $producto = $this->productoModel->getProductoById($prodId);
            if (!$producto || $producto['estado_publicacion'] !== 'activo') {
                jsonResponse(['success' => false, 'message' => 'Uno de los productos ya no está disponible.'], 422);
            }

            $talle = trim($item['size'] ?? '');
            $color = trim($item['color'] ?? '');

            if ($varId > 0) {
                $variante = $this->varianteModel->getVarianteById($varId);
                if (!$variante || (int)$variante['producto_id'] !== $prodId || (int)$variante['stock'] < $qty) {
                    jsonResponse(['success' => false, 'message' => 'Stock insuficiente para ' . $producto['nombre'] . " ({$color} {$talle})."], 422);
                }
                $talle = $variante['talle'];
                $color = $variante['color_nombre'];
            } else {
                $variantesProd = $this->varianteModel->getVariantesByProducto($prodId);
                if (!empty($variantesProd)) {
                    jsonResponse(['success' => false, 'message' => 'Seleccioná una variante con stock para ' . $producto['nombre'] . '.'], 422);
                }
            }

            $precioUnit = (float)$producto['precio_lista'];
            $subtotal += $precioUnit * $qty;
            $orderItems[] = [
                'producto_id'     => $prodId,
                'variante_id'     => $varId > 0 ? $varId : null,
                'producto_nombre' => $producto['nombre'],
                'talle'           => $talle ?: 'Único',
                'color'           => $color ?: 'Único',
                'cantidad'        => $qty,
                'precio_unitario' => $precioUnit,
                'titulo'          => $producto['nombre'] . ' (' . ($talle ?: 'Único') . '/' . ($color ?: 'Único') . ')',
            ];
        }

        // 2. Validar cupón si fue aplicado
        $descuentoCupon = 0.0;
        $cuponValidado = null;
        if ($cuponCodigo !== '') {
            $cupRes = $this->cuponModel->validateForSubtotal($cuponCodigo, $subtotal);
            if ($cupRes['valid']) {
                $cuponValidado = $cupRes['codigo'];
                $descuentoCupon = round($subtotal * ($cupRes['porcentaje'] / 100));
            }
        }
        $afterCoupon = max(0, $subtotal - $descuentoCupon);

        // 3. Envío desde DB
        $freeThreshold = (float)($config['envio_gratis_desde'] ?? 150000);
        $shipBase      = (float)($config['envio_costo_base'] ?? 8500);
        $shipPref      = (float)($config['envio_costo_preferencial'] ?? 6500);
        $prefixes      = array_filter(array_map('trim', explode(',', $config['envio_prefijos_preferenciales'] ?? '1,8')));

        $baseEnvio = $shipBase;
        if ($cp !== '') {
            foreach ($prefixes as $pref) {
                if (strpos($cp, $pref) === 0) {
                    $baseEnvio = $shipPref;
                    break;
                }
            }
        }
        $costoEnvio = ($afterCoupon >= $freeThreshold) ? 0.0 : $baseEnvio;

        // 4. Descuento Transferencia
        $descuentoMetodo = 0.0;
        $transferPct = (float)($config['descuento_transferencia_pct'] ?? 15);
        if ($metodoPago === 'transferencia') {
            $descuentoMetodo = round($afterCoupon * ($transferPct / 100));
        }

        $totalFinal = max(0, ($afterCoupon - $descuentoMetodo) + $costoEnvio);

        // 5. Subir comprobante opcional
        $comprobantePath = null;
        if (!empty($_FILES['comprobante'])) {
            $comprobantePath = uploadMediaFile($_FILES['comprobante'], 'comprobantes', ['jpg', 'jpeg', 'png', 'webp', 'pdf']);
        }

        // 6. Registrar o actualizar cliente
        $clienteData = [
            'nombre'        => $nombre,
            'email'         => $email,
            'telefono'      => $telefono,
            'dni'           => $dni,
            'direccion'     => $direccion,
            'codigo_postal' => $cp,
            'localidad'     => $localidad,
        ];
        $existingCli = $this->clienteModel->getClienteByEmail($email);
        if ($existingCli) {
            $clienteId = (int)$existingCli['id'];
            $this->clienteModel->updateCliente($clienteId, $clienteData);
        } else {
            $clienteId = $this->clienteModel->createCliente($clienteData);
        }

        // 7. Guardar Pedido + Ítems + Restar Stock
        $trackingCode = $this->pedidoModel->generateUniqueTrackingCode();
        $isMpProd = $metodoPago === 'mercadopago' && ($config['mp_modo'] ?? 'sandbox') === 'produccion' && trim($config['mp_access_token'] ?? '') !== '';
        $estadoPagoInicial = ($metodoPago === 'mercadopago' && !$isMpProd) ? 'pagado' : 'pendiente';

        $pedidoId = $this->pedidoModel->createPedido([
            'codigo_tracking'    => $trackingCode,
            'cliente_id'         => $clienteId,
            'subtotal'           => $subtotal,
            'cupon_codigo'       => $cuponValidado,
            'descuento_cupon'    => $descuentoCupon,
            'descuento_metodo'   => $descuentoMetodo,
            'costo_envio'        => $costoEnvio,
            'total'              => $totalFinal,
            'metodo_pago'        => $metodoPago,
            'mp_submetodo'       => $metodoPago === 'mercadopago' ? $mpSubmetodo : null,
            'mp_cuotas'          => $metodoPago === 'mercadopago' ? $mpCuotas : 1,
            'estado_pago'        => $estadoPagoInicial,
            'estado_envio'       => 'preparacion',
            'tracking_paso'      => 1,
            'eta_envio'          => 'Despacho en 24hs hábiles',
            'comprobante_archivo'=> $comprobantePath,
        ]);

        foreach ($orderItems as $oi) {
            $this->pedidoModel->addPedidoItem(
                $pedidoId,
                $oi['producto_id'],
                $oi['variante_id'],
                $oi['producto_nombre'],
                $oi['talle'],
                $oi['color'],
                $oi['cantidad'],
                $oi['precio_unitario']
            );
            if (!empty($oi['variante_id'])) {
                $this->varianteModel->decrementStock((int)$oi['variante_id'], $oi['cantidad']);
            }
        }

        if ($cuponValidado) {
            $this->cuponModel->incrementUsage($cuponValidado);
        }

        require_once 'core/MailService.php';
        MailService::sendOrderConfirmation($email, $nombre, $trackingCode, $totalFinal, $orderItems, $metodoPago, $config['nombre_tienda'] ?? 'BOTINES ALTA GAMA');

        // Si Mercado Pago está en modo producción con token real, generar link Checkout Pro
        if ($isMpProd) {
            $initPoint = $this->createMercadoPagoPreference($config, $pedidoId, $trackingCode, $totalFinal, $clienteData);
            if ($initPoint) {
                jsonResponse([
                    'success'    => true,
                    'redirectUrl'=> $initPoint,
                    'orderId'    => $trackingCode,
                ]);
            }
        }

        $methodLabel = $metodoPago === 'mercadopago'
            ? "Mercado Pago ({$mpCuotas}x " . formatARS(round($totalFinal / $mpCuotas)) . ")"
            : "Transferencia Bancaria (-{$transferPct}% OFF)";

        jsonResponse([
            'success' => true,
            'order'   => [
                'id'          => $pedidoId,
                'orderId'     => $trackingCode,
                'statusText'  => $metodoPago === 'mercadopago' ? 'PAGO APROBADO' : 'PEDIDO CONFIRMADO',
                'methodLabel' => $methodLabel,
                'finalAmount' => $totalFinal,
                'buyerName'   => $nombre,
                'eta'         => 'Despacho en 24hs hábiles',
                'items'       => $orderItems,
            ],
        ]);
    }

    private function createMercadoPagoPreference(array $config, int $pedidoId, string $trackingCode, float $totalFinal, array $cliente): ?string {
        $accessToken = trim($config['mp_access_token'] ?? '');
        if ($accessToken === '') {
            return null;
        }

        $preferenceData = [
            'items' => [[
                'title'       => ($config['nombre_tienda'] ?? 'BOTINES ALTA GAMA') . ' - Pedido ' . $trackingCode,
                'quantity'    => 1,
                'unit_price'  => round($totalFinal, 2),
                'currency_id' => 'ARS',
            ]],
            'payer' => [
                'name'  => $cliente['nombre'],
                'email' => $cliente['email'],
            ],
            'back_urls' => [
                'success' => baseUrl('?c=Checkout&a=success&id=' . $pedidoId),
                'failure' => baseUrl('?c=Checkout&a=failure&id=' . $pedidoId),
                'pending' => baseUrl('?c=Checkout&a=success&id=' . $pedidoId),
            ],
            'auto_return'        => 'approved',
            'external_reference' => (string)$pedidoId,
            'notification_url'   => baseUrl('?c=Webhook&a=mercadopago'),
        ];

        $ch = curl_init('https://api.mercadopago.com/checkout/preferences');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preferenceData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($response ?: '', true);
        return $res['init_point'] ?? null;
    }

    public function success(): void {
        $id = (int)($_GET['id'] ?? 0);
        $pedido = $id > 0 ? $this->pedidoModel->getPedidoById($id) : null;
        $items  = $pedido ? $this->pedidoModel->getPedidoItems($id) : [];
        $this->view('home/success', [
            'config' => $this->configModel->getConfig(),
            'pedido' => $pedido,
            'items'  => $items,
        ], 'none');
    }

    public function failure(): void {
        $this->view('home/failure', [
            'config' => $this->configModel->getConfig(),
        ], 'none');
    }
}
