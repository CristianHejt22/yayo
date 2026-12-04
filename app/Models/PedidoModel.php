<?php
// app/Models/PedidoModel.php

class PedidoModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getPedidos(array $filters = []): array {
        $sql = 'SELECT p.*, c.nombre AS cliente_nombre, c.email AS cliente_email, c.telefono AS cliente_telefono
                FROM pedidos p
                JOIN clientes c ON p.cliente_id = c.id
                WHERE 1=1';
        $params = [];

        if (!empty($filters['estado_pago'])) {
            $sql .= ' AND p.estado_pago = :ep';
            $params[':ep'] = $filters['estado_pago'];
        }
        if (!empty($filters['estado_envio'])) {
            $sql .= ' AND p.estado_envio = :ee';
            $params[':ee'] = $filters['estado_envio'];
        }
        if (!empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $sql .= ' AND (p.codigo_tracking LIKE :q1 OR c.nombre LIKE :q2 OR c.email LIKE :q3)';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
        }

        $sql .= ' ORDER BY p.fecha_pedido DESC, p.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getRecentPedidos(int $limit = 6): array {
        $stmt = $this->db->prepare('SELECT p.*, c.nombre AS cliente_nombre FROM pedidos p JOIN clientes c ON p.cliente_id = c.id ORDER BY p.fecha_pedido DESC LIMIT :lim');
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getPedidoById(int $id) {
        $stmt = $this->db->prepare('SELECT p.*, c.nombre AS cliente_nombre, c.email AS cliente_email, c.telefono, c.dni, c.direccion, c.codigo_postal, c.localidad
                                    FROM pedidos p
                                    JOIN clientes c ON p.cliente_id = c.id
                                    WHERE p.id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getPedidoByTracking(string $codigo) {
        $stmt = $this->db->prepare('SELECT p.*, c.nombre AS cliente_nombre
                                    FROM pedidos p
                                    JOIN clientes c ON p.cliente_id = c.id
                                    WHERE UPPER(p.codigo_tracking) = UPPER(:cod) LIMIT 1');
        $stmt->execute([':cod' => trim($codigo)]);
        return $stmt->fetch();
    }

    public function getPedidoItems(int $pedido_id): array {
        $stmt = $this->db->prepare('SELECT pi.*, pr.imagen_principal
                                    FROM pedido_items pi
                                    LEFT JOIN productos pr ON pi.producto_id = pr.id
                                    WHERE pi.pedido_id = :pid
                                    ORDER BY pi.id ASC');
        $stmt->execute([':pid' => $pedido_id]);
        return $stmt->fetchAll();
    }

    public function generateUniqueTrackingCode(): string {
        $year = date('Y');
        for ($i = 0; $i < 10; $i++) {
            $code = 'BAG-' . $year . '-' . random_int(1000, 9999);
            if (!$this->getPedidoByTracking($code)) {
                return $code;
            }
        }
        return 'BAG-' . $year . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }

    public function createPedido(array $data): int {
        $tracking = $data['codigo_tracking'] ?? $this->generateUniqueTrackingCode();
        $sql = 'INSERT INTO pedidos (codigo_tracking, cliente_id, subtotal, cupon_codigo, descuento_cupon, descuento_metodo, costo_envio, total, metodo_pago, mp_submetodo, mp_cuotas, estado_pago, estado_envio, tracking_paso, eta_envio, comprobante_archivo, datos_extra)
                VALUES (:trk, :cid, :sub, :cup, :dcup, :dmet, :env, :tot, :met, :mpsub, :mpcuo, :epago, :eenv, :paso, :eta, :comp, :extra)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':trk'   => $tracking,
            ':cid'   => (int)$data['cliente_id'],
            ':sub'   => (float)$data['subtotal'],
            ':cup'   => $data['cupon_codigo'] ?: null,
            ':dcup'  => (float)($data['descuento_cupon'] ?? 0),
            ':dmet'  => (float)($data['descuento_metodo'] ?? 0),
            ':env'   => (float)($data['costo_envio'] ?? 0),
            ':tot'   => (float)$data['total'],
            ':met'   => $data['metodo_pago'],
            ':mpsub' => $data['mp_submetodo'] ?? null,
            ':mpcuo' => max(1, (int)($data['mp_cuotas'] ?? 1)),
            ':epago' => $data['estado_pago'] ?? 'pendiente',
            ':eenv'  => $data['estado_envio'] ?? 'preparacion',
            ':paso'  => max(1, min(4, (int)($data['tracking_paso'] ?? 1))),
            ':eta'   => $data['eta_envio'] ?? 'Despacho en 24hs hábiles',
            ':comp'  => $data['comprobante_archivo'] ?? null,
            ':extra' => $data['datos_extra'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function addPedidoItem(int $pedido_id, ?int $producto_id, ?int $variante_id, string $nombre, string $talle, string $color, int $cantidad, float $precio_unitario): bool {
        $sql = 'INSERT INTO pedido_items (pedido_id, producto_id, variante_id, producto_nombre, talle, color, cantidad, precio_unitario)
                VALUES (:pid, :prid, :vid, :pnom, :tal, :col, :cant, :punit)';
        return $this->db->prepare($sql)->execute([
            ':pid'   => $pedido_id,
            ':prid'  => $producto_id,
            ':vid'   => $variante_id,
            ':pnom'  => $nombre,
            ':tal'   => $talle,
            ':col'   => $color,
            ':cant'  => $cantidad,
            ':punit' => $precio_unitario,
        ]);
    }

    public function updateEstadoPago(int $id, string $estado): bool {
        return $this->db->prepare('UPDATE pedidos SET estado_pago = :estado WHERE id = :id')->execute([':estado' => $estado, ':id' => $id]);
    }

    public function updateTrackingAndEnvio(int $id, string $estado_envio, int $paso, string $eta): bool {
        return $this->db->prepare('UPDATE pedidos SET estado_envio = :envio, tracking_paso = :paso, eta_envio = :eta WHERE id = :id')->execute([
            ':envio' => $estado_envio,
            ':paso'  => max(1, min(4, $paso)),
            ':eta'   => trim($eta),
            ':id'    => $id,
        ]);
    }
}
