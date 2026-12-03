<?php
// core/MailService.php

class MailService {
    public static function sendOrderConfirmation(
        string $emailTo,
        string $nombreCliente,
        string $trackingCode,
        float $total,
        array $items,
        string $metodoPago = 'transferencia',
        string $tiendaNombre = 'BOTINES ALTA GAMA'
    ): bool {
        $subject = "Confirmación de Pedido {$trackingCode} - {$tiendaNombre}";

        $itemsHtml = '';
        foreach ($items as $item) {
            $titulo = e($item['titulo'] ?? ($item['producto_nombre'] . ' (' . $item['talle'] . '/' . $item['color'] . ')'));
            $cant = (int)$item['cantidad'];
            $precio = number_format((float)$item['precio_unitario'], 0, ',', '.');
            $itemsHtml .= "<li style='padding:10px 0; border-bottom:1px solid #26262C; color:#E4E4E7;'>
                <strong style='color:#FFFFFF;'>{$titulo}</strong><br>
                <span style='font-size:12px; color:#A1A1AA;'>Cantidad: {$cant} · Precio lista unit.: \${$precio}</span>
            </li>";
        }

        $totalFmt = number_format($total, 0, ',', '.');
        $metodoFmt = strtoupper(e($metodoPago));

        $message = "
        <html>
        <head><title>Confirmación de Pedido</title></head>
        <body style='font-family: Inter, Arial, sans-serif; background-color: #050505; color: #FFFFFF; padding: 24px;'>
            <div style='background-color: #18181D; border: 1px solid #26262C; padding: 24px; border-radius: 16px; max-width: 600px; margin: 0 auto;'>
                <p style='color: #F5A623; font-size: 11px; letter-spacing: 3px; text-transform: uppercase; margin: 0 0 8px 0;'>{$tiendaNombre}</p>
                <h2 style='color: #10B981; margin: 0 0 12px 0;'>¡Gracias por tu compra, " . e($nombreCliente) . "!</h2>
                <p style='color: #D4D4D8; font-size: 14px;'>Tu código de seguimiento es <strong style='color: #FFB800;'>{$trackingCode}</strong> · Pago: <strong>{$metodoFmt}</strong>.</p>
                <h3 style='color: #F5A623; font-size: 14px; text-transform: uppercase; margin-top: 20px;'>Resumen de productos</h3>
                <ul style='list-style-type: none; padding: 0; margin: 0;'>{$itemsHtml}</ul>
                <h3 style='text-align: right; margin-top: 20px; color: #FFB800; font-size: 20px;'>Total: \${$totalFmt}</h3>
                <p style='margin-top: 28px; font-size: 11px; color: #71717A;'>Correo generado automáticamente por {$tiendaNombre}.</p>
            </div>
        </body>
        </html>";

        $logContent = "=========================================================\n";
        $logContent .= "TO: {$emailTo}\n";
        $logContent .= "SUBJECT: {$subject}\n";
        $logContent .= "TRACKING: {$trackingCode}\n";
        $logContent .= "DATE: " . date('Y-m-d H:i:s') . "\n";
        $logContent .= "BODY:\n" . trim(strip_tags(str_replace(['<br>', '</li>', '</h3>', '</p>'], "\n", $message))) . "\n";
        $logContent .= "=========================================================\n\n";

        $logPath = 'emails_sent_log.txt';
        if (@file_put_contents($logPath, $logContent, FILE_APPEND) === false) {
            @file_put_contents(sys_get_temp_dir() . '/emails_sent_log.txt', $logContent, FILE_APPEND);
        }

        return true;
    }
}
