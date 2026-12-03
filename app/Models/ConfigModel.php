<?php
// app/Models/ConfigModel.php

class ConfigModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getConfig(): array {
        $stmt = $this->db->query('SELECT * FROM tienda_config WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();
        if (!$row) {
            $this->db->exec('INSERT IGNORE INTO tienda_config (id) VALUES (1)');
            $row = $this->db->query('SELECT * FROM tienda_config WHERE id = 1 LIMIT 1')->fetch();
        }
        return $row ?: [];
    }

    public function updateConfig(array $data): bool {
        $sql = 'UPDATE tienda_config SET
                    nombre_tienda = :nombre_tienda,
                    subtitulo_tienda = :subtitulo_tienda,
                    usuario_social = :usuario_social,
                    whatsapp_numero = :whatsapp_numero,
                    whatsapp_mensaje_default = :whatsapp_mensaje_default,
                    email_contacto = :email_contacto,
                    splash_activo = :splash_activo,
                    splash_titulo = :splash_titulo,
                    splash_subtitulo = :splash_subtitulo,
                    descuento_transferencia_pct = :descuento_transferencia_pct,
                    cuotas_sin_interes = :cuotas_sin_interes,
                    envio_gratis_desde = :envio_gratis_desde,
                    envio_costo_base = :envio_costo_base,
                    envio_costo_preferencial = :envio_costo_preferencial,
                    envio_prefijos_preferenciales = :envio_prefijos_preferenciales,
                    transferencia_alias = :transferencia_alias,
                    transferencia_cvu = :transferencia_cvu,
                    transferencia_titular = :transferencia_titular,
                    mp_activo = :mp_activo,
                    mp_modo = :mp_modo,
                    mp_public_key = :mp_public_key,
                    mp_access_token = :mp_access_token,
                    footer_texto = :footer_texto
                WHERE id = 1';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre_tienda' => trim($data['nombre_tienda'] ?? 'BOTINES ALTA GAMA'),
            ':subtitulo_tienda' => trim($data['subtitulo_tienda'] ?? ''),
            ':usuario_social' => trim($data['usuario_social'] ?? 'botines.altagama'),
            ':whatsapp_numero' => preg_replace('/[^0-9]/', '', $data['whatsapp_numero'] ?? ''),
            ':whatsapp_mensaje_default' => trim($data['whatsapp_mensaje_default'] ?? ''),
            ':email_contacto' => trim($data['email_contacto'] ?? ''),
            ':splash_activo' => !empty($data['splash_activo']) ? 1 : 0,
            ':splash_titulo' => trim($data['splash_titulo'] ?? ''),
            ':splash_subtitulo' => trim($data['splash_subtitulo'] ?? ''),
            ':descuento_transferencia_pct' => (float)($data['descuento_transferencia_pct'] ?? 15),
            ':cuotas_sin_interes' => max(1, (int)($data['cuotas_sin_interes'] ?? 6)),
            ':envio_gratis_desde' => (float)($data['envio_gratis_desde'] ?? 150000),
            ':envio_costo_base' => (float)($data['envio_costo_base'] ?? 8500),
            ':envio_costo_preferencial' => (float)($data['envio_costo_preferencial'] ?? 6500),
            ':envio_prefijos_preferenciales' => trim($data['envio_prefijos_preferenciales'] ?? '1,8'),
            ':transferencia_alias' => trim($data['transferencia_alias'] ?? ''),
            ':transferencia_cvu' => trim($data['transferencia_cvu'] ?? ''),
            ':transferencia_titular' => trim($data['transferencia_titular'] ?? ''),
            ':mp_activo' => !empty($data['mp_activo']) ? 1 : 0,
            ':mp_modo' => ($data['mp_modo'] ?? 'sandbox') === 'produccion' ? 'produccion' : 'sandbox',
            ':mp_public_key' => trim($data['mp_public_key'] ?? ''),
            ':mp_access_token' => trim($data['mp_access_token'] ?? ''),
            ':footer_texto' => trim($data['footer_texto'] ?? ''),
        ]);
    }

    public function getDashboardStats(): array {
        return [
            'productos_total'    => (int)$this->db->query('SELECT COUNT(*) FROM productos')->fetchColumn(),
            'productos_activos'  => (int)$this->db->query("SELECT COUNT(*) FROM productos WHERE estado_publicacion = 'activo'")->fetchColumn(),
            'botines_count'      => (int)$this->db->query("SELECT COUNT(*) FROM productos WHERE tipo = 'botines'")->fetchColumn(),
            'ropa_count'         => (int)$this->db->query("SELECT COUNT(*) FROM productos WHERE tipo = 'ropa'")->fetchColumn(),
            'variantes_sin_stock'=> (int)$this->db->query('SELECT COUNT(*) FROM producto_variantes WHERE stock <= 0')->fetchColumn(),
            'variantes_stock_bajo'=> (int)$this->db->query('SELECT COUNT(*) FROM producto_variantes WHERE stock > 0 AND stock <= 5')->fetchColumn(),
            'categorias_count'   => (int)$this->db->query('SELECT COUNT(*) FROM categorias')->fetchColumn(),
            'colores_count'      => (int)$this->db->query('SELECT COUNT(*) FROM colores')->fetchColumn(),
            'tecnologias_count'  => (int)$this->db->query('SELECT COUNT(*) FROM tecnologias')->fetchColumn(),
            'slides_count'       => (int)$this->db->query('SELECT COUNT(*) FROM hero_slides WHERE activo = 1')->fetchColumn(),
            'reels_count'        => (int)$this->db->query('SELECT COUNT(*) FROM reels WHERE activo = 1')->fetchColumn(),
            'anuncios_count'     => (int)$this->db->query('SELECT COUNT(*) FROM anuncios WHERE activo = 1')->fetchColumn(),
            'faqs_count'         => (int)$this->db->query('SELECT COUNT(*) FROM faqs WHERE activo = 1')->fetchColumn(),
            'talles_guia_count'  => (int)$this->db->query('SELECT COUNT(*) FROM guias_talles')->fetchColumn(),
            'cupones_activos'    => (int)$this->db->query('SELECT COUNT(*) FROM cupones WHERE activo = 1')->fetchColumn(),
            'pedidos_total'      => (int)$this->db->query('SELECT COUNT(*) FROM pedidos')->fetchColumn(),
            'pedidos_pendientes' => (int)$this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado_pago = 'pendiente'")->fetchColumn(),
            'ingresos_pagados'   => (float)$this->db->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado_pago = 'pagado'")->fetchColumn(),
            'clientes_total'     => (int)$this->db->query('SELECT COUNT(*) FROM clientes')->fetchColumn(),
            'resenas_total'      => (int)$this->db->query('SELECT COUNT(*) FROM resenas')->fetchColumn(),
        ];
    }

    /**
     * Herramienta opcional bajo demanda del administrador para cargar taxonomías,
     * guías de talles, anuncios, FAQ y cupón base (sin productos falsos).
     */
    public function seedRecommendedStructure(): void {
        $cats = [
            ['botines', 'Césped Natural FG', 'cesped-natural-fg', 'Tapones moldeados para césped natural firme', 1],
            ['botines', 'Sintético AG/TF', 'sintetico-ag-tf', 'Multi-tapón y turf para césped sintético', 2],
            ['botines', 'Futsal/Salón IC', 'futsal-salon-ic', 'Suela plana non-marking para salón y parquet', 3],
            ['botines', 'Terreno Blando SG', 'terreno-blando-sg', 'Tapones mixtos de aluminio para lluvia y barro', 4],
            ['ropa', 'Camisetas & Compresión', 'camisetas-compresion', 'Primera piel y camisetas Match Pro', 5],
            ['ropa', 'Conjuntos & Buzos', 'conjuntos-buzos', 'Conjuntos Slim Fit y buzos térmicos', 6],
            ['ropa', 'Shorts Técnicos', 'shorts-tecnicos', 'Shorts ultralivianos 2-en-1', 7],
            ['ropa', 'Medias Antideslizantes', 'medias-antideslizantes', 'Medias con grip de silicona profesional', 8],
        ];
        $stmtCat = $this->db->prepare('INSERT IGNORE INTO categorias (tipo, nombre, slug, descripcion, orden, activo) VALUES (?, ?, ?, ?, ?, 1)');
        foreach ($cats as $c) {
            $stmtCat->execute($c);
        }

        $colors = [
            ['Negro', '#111115', 1],
            ['Blanco', '#F4F4F5', 2],
            ['Dorado', '#F5A623', 3],
            ['Rojo', '#DC2626', 4],
            ['Azul', '#2563EB', 5],
            ['Verde Volt', '#84CC16', 6],
        ];
        $stmtCol = $this->db->prepare('INSERT IGNORE INTO colores (nombre, hex_color, orden, activo) VALUES (?, ?, ?, 1)');
        foreach ($colors as $c) {
            $stmtCol->execute($c);
        }

        $techs = [
            ['Velocidad Extrema', 1],
            ['Control & Precisión', 2],
            ['Cuero Premium', 3],
            ['Edición Limitada Oro', 4],
            ['Dry-Fit Pro', 5],
            ['Compresión', 6],
        ];
        $stmtTech = $this->db->prepare('INSERT IGNORE INTO tecnologias (nombre, orden, activo) VALUES (?, ?, 1)');
        foreach ($techs as $t) {
            $stmtTech->execute($t);
        }

        if ((int)$this->db->query('SELECT COUNT(*) FROM anuncios')->fetchColumn() === 0) {
            $anuncios = [
                ['top_bar', 'Envío GRATIS superando $150.000', '🚚', 'amberGold', 1],
                ['top_bar', '6 Cuotas Sin Interés con Mercado Pago', '💳', 'mpBlue', 2],
                ['top_bar', '15% OFF pagando por Transferencia', '🔥', 'emeraldDeal', 3],
                ['top_bar', 'Primer cambio de talle 100% GRATIS', '🔄', 'amberBright', 4],
                ['hero_marquee', 'NUEVA LÍNEA ROPA DEPORTIVA PRO', '', 'amberBright', 1],
                ['hero_marquee', '15% OFF PAGANDO POR TRANSFERENCIA', '', 'emeraldDeal', 2],
                ['hero_marquee', '6 CUOTAS SIN INTERÉS MERCADO PAGO', '', 'mpBlue', 3],
                ['hero_marquee', 'ENVÍOS A TODO EL PAÍS EN 24/48HS', '', 'amberBright', 4],
            ];
            $stmtAnn = $this->db->prepare('INSERT INTO anuncios (ubicacion, texto, icono_emoji, color_punto, orden, activo) VALUES (?, ?, ?, ?, ?, 1)');
            foreach ($anuncios as $a) {
                $stmtAnn->execute($a);
            }
        }

        if ((int)$this->db->query('SELECT COUNT(*) FROM guias_talles')->fetchColumn() === 0) {
            $sizes = [
                ['botines', '38', '6.5', '39', '24.5', 1],
                ['botines', '39', '7', '40', '25.0', 2],
                ['botines', '40', '8', '41', '26.0', 3],
                ['botines', '41', '8.5', '42', '26.5', 4],
                ['botines', '42', '9.5', '43', '27.5', 5],
                ['botines', '43', '10', '44', '28.0', 6],
                ['botines', '44', '11', '45', '29.0', 7],
                ['botines', '45', '11.5', '46', '29.5', 8],
                ['ropa', 'S', '92-97', '76-81', '69 cm', 1],
                ['ropa', 'M', '98-103', '82-87', '71 cm', 2],
                ['ropa', 'L', '104-110', '88-94', '74 cm', 3],
                ['ropa', 'XL', '111-118', '95-102', '76 cm', 4],
                ['ropa', 'XXL', '119-126', '103-110', '79 cm', 5],
            ];
            $stmtGuia = $this->db->prepare('INSERT INTO guias_talles (tipo, col1, col2, col3, col4, orden) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($sizes as $s) {
                $stmtGuia->execute($s);
            }
        }

        if ((int)$this->db->query('SELECT COUNT(*) FROM faqs')->fetchColumn() === 0) {
            $faqs = [
                ['🔄', 'Primer cambio de talle 100% GRATIS', 'Tenés 30 días desde que recibís tu compra para cambiar el talle de tus botines o ropa deportiva sin costo adicional.', 1],
                ['🛡️', 'Garantía de Autenticidad Alta Gama', 'Todos nuestros botines e indumentaria pasan por control de calidad oficial y cuentan con garantía de 90 días por fallas de fabricación.', 2],
                ['🚚', 'Envíos a todo el país', 'Despacho en 24hs hábiles por Andreani / Correo Argentino. Envío GRATIS superando $150.000.', 3],
            ];
            $stmtFaq = $this->db->prepare('INSERT INTO faqs (icono, pregunta, respuesta, orden, activo) VALUES (?, ?, ?, ?, 1)');
            foreach ($faqs as $f) {
                $stmtFaq->execute($f);
            }
        }

        $stmtCup = $this->db->prepare('INSERT IGNORE INTO cupones (codigo, descripcion, porcentaje_descuento, monto_minimo, activo) VALUES (?, ?, ?, ?, 1)');
        $stmtCup->execute(['PANTERA10', 'Cupón oficial Botines Alta Gama (-10% extra)', 10.00, 0]);
    }
}
