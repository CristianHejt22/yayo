<?php
// app/Controllers/WebhookController.php

class WebhookController extends Controller {
    private $pedidoModel;
    private $configModel;

    public function __construct() {
        $this->pedidoModel = $this->model('PedidoModel');
        $this->configModel = $this->model('ConfigModel');
    }

    public function mercadopago(): void {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        $logMsg = date('Y-m-d H:i:s') . ' | GET: ' . json_encode($_GET) . ' | BODY: ' . $input . "\n";
        if (@file_put_contents('mp_webhook_log.txt', $logMsg, FILE_APPEND) === false) {
            @file_put_contents(sys_get_temp_dir() . '/mp_webhook_log.txt', $logMsg, FILE_APPEND);
        }

        $topic = $_GET['topic'] ?? ($_GET['type'] ?? ($data['type'] ?? ''));
        $paymentId = $_GET['id'] ?? ($_GET['data_id'] ?? ($data['data']['id'] ?? null));

        if ($topic === 'payment' && $paymentId) {
            $config = $this->configModel->getConfig();
            $accessToken = trim($config['mp_access_token'] ?? '');

            if ($accessToken !== '') {
                $ch = curl_init('https://api.mercadopago.com/v1/payments/' . urlencode((string)$paymentId));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
                $response = curl_exec($ch);
                curl_close($ch);

                $paymentInfo = json_decode($response, true);
                if (!empty($paymentInfo['status']) && !empty($paymentInfo['external_reference'])) {
                    $status = $paymentInfo['status'];
                    $pedidoId = (int)$paymentInfo['external_reference'];

                    if ($status === 'approved') {
                        $this->pedidoModel->updateEstadoPago($pedidoId, 'pagado');
                    } elseif ($status === 'rejected') {
                        $this->pedidoModel->updateEstadoPago($pedidoId, 'rechazado');
                    } elseif ($status === 'cancelled') {
                        $this->pedidoModel->updateEstadoPago($pedidoId, 'cancelado');
                    }
                }
            }
        }

        http_response_code(200);
        echo 'OK';
    }
}
