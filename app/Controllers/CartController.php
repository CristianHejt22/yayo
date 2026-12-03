<?php
// app/Controllers/CartController.php

class CartController extends Controller {
    private $cuponModel;
    private $varianteModel;

    public function __construct() {
        $this->cuponModel    = $this->model('CuponModel');
        $this->varianteModel = $this->model('VarianteModel');
    }

    public function index(): void {
        header('Location: ?c=Home&a=index');
        exit;
    }

    public function apply_coupon(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['valid' => false, 'message' => 'Método no permitido'], 405);
        }
        $in       = json_decode(file_get_contents('php://input'), true) ?: [];
        $codigo   = trim($in['code'] ?? '');
        $subtotal = (float)($in['subtotal'] ?? 0);

        if ($codigo === '') {
            jsonResponse(['valid' => false, 'message' => 'Ingresá un código promocional.']);
        }
        jsonResponse($this->cuponModel->validateForSubtotal($codigo, $subtotal));
    }

    public function check_stock(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['ok' => false], 405);
        }
        $in = json_decode(file_get_contents('php://input'), true) ?: [];
        $varianteId = (int)($in['variante_id'] ?? 0);
        $qty = max(1, (int)($in['qty'] ?? 1));
        $v = $this->varianteModel->getVarianteById($varianteId);
        if (!$v || (int)$v['stock'] < $qty) {
            jsonResponse(['ok' => false, 'available' => $v ? (int)$v['stock'] : 0, 'message' => 'Stock insuficiente para la cantidad solicitada.']);
        }
        jsonResponse(['ok' => true, 'available' => (int)$v['stock']]);
    }
}
