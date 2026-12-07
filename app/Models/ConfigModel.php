<?php
// app/Models/ConfigModel.php

class ConfigModel {
    private $db;
    private static ?array $cachedConfig = null;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getConfig(): array {
        if (self::$cachedConfig !== null) {
            return self::$cachedConfig;
        }
        $stmt = $this->db->query('SELECT * FROM tienda_config WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();
        if (!$row) {
            $this->db->exec('INSERT IGNORE INTO tienda_config (id) VALUES (1)');
            $row = $this->db->query('SELECT * FROM tienda_config WHERE id = 1 LIMIT 1')->fetch();
        }
        if (is_array($row)) {
            $needsSync = false;
            $updates = [];
            if (($row['usuario_social'] ?? '') === 'botines.altagama') {
                $row['usuario_social'] = 'botines_altagama.ok';
                $updates[] = "usuario_social = 'botines_altagama.ok'";
                $needsSync = true;
            }
            if (($row['whatsapp_numero'] ?? '') === '5491155443322') {
                $row['whatsapp_numero'] = '54923992528515';
                $updates[] = "whatsapp_numero = '54923992528515'";
                $needsSync = true;
            }
            if ($needsSync && !empty($updates)) {
                try {
                    $this->db->exec('UPDATE tienda_config SET ' . implode(', ', $updates) . ' WHERE id = 1');
                } catch (Throwable $ignored) {
                }
            }
        }
        self::$cachedConfig = $row ?: [];
        return self::$cachedConfig;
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
        $ok = $stmt->execute([
            ':nombre_tienda' => trim($data['nombre_tienda'] ?? 'BOTINES ALTA GAMA'),
            ':subtitulo_tienda' => trim($data['subtitulo_tienda'] ?? ''),
            ':usuario_social' => ltrim(trim($data['usuario_social'] ?? 'botines_altagama.ok'), '@') ?: 'botines_altagama.ok',
            ':whatsapp_numero' => preg_replace('/[^0-9]/', '', $data['whatsapp_numero'] ?? '54923992528515') ?: '54923992528515',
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
        if ($ok) {
            self::$cachedConfig = null;
        }
        return $ok;
    }

    public function updateInicioSliderConfig(array $data): bool {
        $modoRaw = trim((string)($data['hero_modo'] ?? 'hibrido'));
        $modo = in_array($modoRaw, ['hibrido', 'auto_categorias', 'manual'], true) ? $modoRaw : 'hibrido';
        $rotar = !empty($data['hero_rotar_orden']) ? 1 : 0;
        $intervalo = max(3, min(15, (int)($data['hero_intervalo_seg'] ?? 5)));
        $catsSlider = !empty($data['inicio_sliders_categoria']) ? 1 : 0;

        $sql = 'UPDATE tienda_config SET
                    hero_modo = :hero_modo,
                    hero_rotar_orden = :hero_rotar_orden,
                    hero_intervalo_seg = :hero_intervalo_seg,
                    inicio_sliders_categoria = :inicio_sliders_categoria
                WHERE id = 1';
        $params = [
            ':hero_modo'                => $modo,
            ':hero_rotar_orden'         => $rotar,
            ':hero_intervalo_seg'       => $intervalo,
            ':inicio_sliders_categoria' => $catsSlider,
        ];

        try {
            $ok = $this->db->prepare($sql)->execute($params);
        } catch (PDOException $e) {
            Database::ensureSchemaUpgrades($this->db);
            $ok = $this->db->prepare($sql)->execute($params);
        }

        if ($ok) {
            self::$cachedConfig = null;
        }
        return $ok;
    }

    public static function defaultCategoryPlaqueStyle(string $name, string $slug = '', string $tipo = 'botines'): array {
        $hay = strtolower($name . ' ' . $slug . ' ' . $tipo);
        if (strpos($hay, 'papi') !== false || strpos($hay, 'sintet') !== false || strpos($hay, 'ag/tf') !== false || strpos($hay, 'turf') !== false) {
            return ['icon' => '🏟️', 'hex' => '#10B981', 'hexEnd' => '#059669', 'label' => strtoupper($name ?: 'PAPI FÚTBOL')];
        }
        if (strpos($hay, 'futsal') !== false || strpos($hay, 'salon') !== false || strpos($hay, 'salón') !== false || strpos($hay, 'indoor') !== false || preg_match('/\bic\b/', $hay)) {
            return ['icon' => '👟', 'hex' => '#38BDF8', 'hexEnd' => '#2563EB', 'label' => strtoupper($name ?: 'FUTSAL INDOOR')];
        }
        if (strpos($hay, 'mixt') !== false || strpos($hay, 'blando') !== false || strpos($hay, 'aluminio') !== false || preg_match('/\bsg\b/', $hay)) {
            return ['icon' => '🔩', 'hex' => '#F97316', 'hexEnd' => '#DC2626', 'label' => strtoupper($name ?: 'TAPÓN MIXTO SG')];
        }
        if (strpos($hay, 'mujer') !== false || strpos($hay, 'femen') !== false || strpos($hay, 'dama') !== false) {
            return ['icon' => '✨', 'hex' => '#F472B6', 'hexEnd' => '#DB2777', 'label' => strtoupper($name ?: 'LÍNEA MUJER')];
        }
        if (strpos($hay, 'niñ') !== false || strpos($hay, 'nin') !== false || strpos($hay, 'kid') !== false || strpos($hay, 'junior') !== false) {
            return ['icon' => '⚡', 'hex' => '#06B6D4', 'hexEnd' => '#0284C7', 'label' => strtoupper($name ?: 'LÍNEA KIDS / NIÑOS')];
        }
        if (strpos($hay, 'conjunt') !== false || strpos($hay, 'buzo') !== false) {
            return ['icon' => '👕', 'hex' => '#6366F1', 'hexEnd' => '#4338CA', 'label' => strtoupper($name ?: 'CONJUNTOS & BUZOS')];
        }
        if (strpos($hay, 'short') !== false) {
            return ['icon' => '🩳', 'hex' => '#EC4899', 'hexEnd' => '#BE185D', 'label' => strtoupper($name ?: 'SHORTS TÉCNICOS')];
        }
        if (strpos($hay, 'media') !== false) {
            return ['icon' => '🧦', 'hex' => '#14B8A6', 'hexEnd' => '#0D9488', 'label' => strtoupper($name ?: 'MEDIAS PRO')];
        }
        if ($tipo === 'ropa' || strpos($hay, 'ropa') !== false || strpos($hay, 'camiset') !== false || strpos($hay, 'indument') !== false) {
            return ['icon' => '👕', 'hex' => '#A855F7', 'hexEnd' => '#7C3AED', 'label' => strtoupper($name ?: 'ROPA DEPORTIVA')];
        }
        return ['icon' => '⚽', 'hex' => '#F5A623', 'hexEnd' => '#EA580C', 'label' => strtoupper($name ?: 'CÉSPED NATURAL FG')];
    }

    private static function normalizeHexColor($hex, string $fallback): string {
        $raw = strtoupper(trim((string)$hex));
        if (preg_match('/^#[0-9A-F]{6}$/', $raw)) {
            return $raw;
        }
        return $fallback;
    }

    public function getPlaqueCategorySettings(array $categorias = []): array {
        $cfg = $this->getConfig();
        $rawJson = trim((string)($cfg['placas_categoria_colores_json'] ?? ''));
        $decoded = $rawJson !== '' ? json_decode($rawJson, true) : null;
        if (!is_array($decoded)) {
            $decoded = [];
        }

        $tintFeedPlaques = array_key_exists('tintFeedPlaques', $decoded) ? !empty($decoded['tintFeedPlaques']) : true;
        $savedItems = (isset($decoded['items']) && is_array($decoded['items'])) ? $decoded['items'] : [];

        $baseKeys = [
            'cesped' => ['key' => 'cesped', 'categoryId' => 0, 'name' => 'Césped Natural FG', 'slug' => 'cesped', 'tipo' => 'botines', 'icon' => '⚽', 'hex' => '#F5A623', 'hexEnd' => '#EA580C', 'label' => 'CÉSPED NATURAL FG'],
            'papi'   => ['key' => 'papi',   'categoryId' => 0, 'name' => 'Papi Fútbol / Sintético', 'slug' => 'papi', 'tipo' => 'botines', 'icon' => '🏟️', 'hex' => '#10B981', 'hexEnd' => '#059669', 'label' => 'PAPI FÚTBOL · SINTÉTICO'],
            'futsal' => ['key' => 'futsal', 'categoryId' => 0, 'name' => 'Futsal / Indoor', 'slug' => 'futsal', 'tipo' => 'botines', 'icon' => '👟', 'hex' => '#38BDF8', 'hexEnd' => '#2563EB', 'label' => 'FUTSAL INDOOR'],
            'mixto'  => ['key' => 'mixto',  'categoryId' => 0, 'name' => 'Tapón Mixto SG', 'slug' => 'mixto', 'tipo' => 'botines', 'icon' => '🔩', 'hex' => '#F97316', 'hexEnd' => '#DC2626', 'label' => 'TAPÓN MIXTO SG'],
            'mujer'  => ['key' => 'mujer',  'categoryId' => 0, 'name' => 'Línea Mujer', 'slug' => 'mujer', 'tipo' => 'botines', 'icon' => '✨', 'hex' => '#F472B6', 'hexEnd' => '#DB2777', 'label' => 'LÍNEA FEMENINA'],
            'ropa'   => ['key' => 'ropa',   'categoryId' => 0, 'name' => 'Ropa Deportiva', 'slug' => 'ropa', 'tipo' => 'ropa', 'icon' => '👕', 'hex' => '#A855F7', 'hexEnd' => '#7C3AED', 'label' => 'INDUMENTARIA PRO'],
            'ninos'  => ['key' => 'ninos',  'categoryId' => 0, 'name' => 'Kids / Niños', 'slug' => 'ninos', 'tipo' => 'botines', 'icon' => '⚡', 'hex' => '#06B6D4', 'hexEnd' => '#0284C7', 'label' => 'LÍNEA KIDS / NIÑOS'],
        ];

        $items = [];
        if (!empty($categorias)) {
            foreach ($categorias as $cat) {
                $cid = (int)($cat['id'] ?? 0);
                $cname = trim((string)($cat['nombre'] ?? 'Categoría'));
                $cslug = trim((string)($cat['slug'] ?? '')) ?: slugify($cname);
                $ctipo = ($cat['tipo'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines';
                $def = self::defaultCategoryPlaqueStyle($cname, $cslug, $ctipo);
                $saved = $savedItems[$cslug] ?? ($savedItems['cat-' . $cid] ?? []);
                if (!is_array($saved)) {
                    $saved = [];
                }
                $hex = self::normalizeHexColor($saved['hex'] ?? '', $def['hex']);
                $hexEnd = self::normalizeHexColor($saved['hexEnd'] ?? '', $def['hexEnd']);
                $lbl = trim((string)($saved['label'] ?? ''));
                $ico = trim((string)($saved['icon'] ?? ''));
                $items[$cslug] = [
                    'key'        => $cslug,
                    'categoryId' => $cid,
                    'name'       => $cname,
                    'slug'       => $cslug,
                    'tipo'       => $ctipo,
                    'isDb'       => true,
                    'isSaved'    => !empty($saved),
                    'icon'       => $ico !== '' ? $ico : $def['icon'],
                    'hex'        => $hex,
                    'hexEnd'     => $hexEnd,
                    'label'      => $lbl !== '' ? $lbl : $def['label'],
                ];
            }
        }

        // Mantener claves base canónicas (y cualquier ajuste guardado para ellas) como respaldo/presets rápidos
        $hasDbCats = !empty($categorias);
        foreach ($baseKeys as $bk => $defItem) {
            if (!isset($items[$bk])) {
                $saved = $savedItems[$bk] ?? [];
                if (!is_array($saved)) {
                    $saved = [];
                }
                $items[$bk] = [
                    'key'        => $bk,
                    'categoryId' => 0,
                    'name'       => $defItem['name'],
                    'slug'       => $bk,
                    'tipo'       => $defItem['tipo'],
                    'isDb'       => !$hasDbCats,
                    'isSaved'    => !empty($saved),
                    'icon'       => !empty($saved['icon']) ? trim((string)$saved['icon']) : $defItem['icon'],
                    'hex'        => self::normalizeHexColor($saved['hex'] ?? '', $defItem['hex']),
                    'hexEnd'     => self::normalizeHexColor($saved['hexEnd'] ?? '', $defItem['hexEnd']),
                    'label'      => !empty($saved['label']) ? trim((string)$saved['label']) : $defItem['label'],
                ];
            }
        }

        return [
            'feedOnly'        => true,
            'tintFeedPlaques' => $tintFeedPlaques,
            'items'           => $items,
        ];
    }

    public function savePlaqueCategorySettings(array $payload, array $categorias = []): array {
        $tintFeedPlaques = array_key_exists('tintFeedPlaques', $payload) ? !empty($payload['tintFeedPlaques']) : true;
        $rawItems = (isset($payload['items']) && is_array($payload['items'])) ? $payload['items'] : [];

        $cleanItems = [];
        foreach ($rawItems as $rawKey => $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $cleanKey = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$rawKey);
            if ($cleanKey === '') {
                continue;
            }
            $hex = self::normalizeHexColor($entry['hex'] ?? '', '');
            if ($hex === '') {
                continue;
            }
            $hexEnd = self::normalizeHexColor($entry['hexEnd'] ?? '', $hex);
            $label = mb_substr(trim((string)($entry['label'] ?? '')), 0, 60);
            $icon = mb_substr(trim((string)($entry['icon'] ?? '')), 0, 12);
            $cleanItems[$cleanKey] = [
                'hex'    => $hex,
                'hexEnd' => $hexEnd,
                'label'  => $label,
                'icon'   => $icon,
            ];
        }

        $json = json_encode([
            'feedOnly'        => true,
            'tintFeedPlaques' => $tintFeedPlaques,
            'items'           => $cleanItems,
        ], JSON_UNESCAPED_UNICODE);

        $sql = 'UPDATE tienda_config SET placas_categoria_colores_json = :json WHERE id = 1';
        try {
            $ok = $this->db->prepare($sql)->execute([':json' => $json]);
        } catch (PDOException $e) {
            Database::ensureSchemaUpgrades($this->db);
            $ok = $this->db->prepare($sql)->execute([':json' => $json]);
        }
        if ($ok) {
            self::$cachedConfig = null;
        }
        return $this->getPlaqueCategorySettings($categorias);
    }

    public function getDashboardStats(): array {
        $sql = "SELECT
            (SELECT COUNT(*) FROM productos) AS productos_total,
            (SELECT COUNT(*) FROM productos WHERE estado_publicacion = 'activo') AS productos_activos,
            (SELECT COUNT(*) FROM productos WHERE tipo = 'botines') AS botines_count,
            (SELECT COUNT(*) FROM productos WHERE tipo = 'ropa') AS ropa_count,
            (SELECT COUNT(*) FROM producto_variantes WHERE stock <= 0) AS variantes_sin_stock,
            (SELECT COUNT(*) FROM producto_variantes WHERE stock > 0 AND stock <= 5) AS variantes_stock_bajo,
            (SELECT COUNT(*) FROM categorias) AS categorias_count,
            (SELECT COUNT(*) FROM colores) AS colores_count,
            (SELECT COUNT(*) FROM tecnologias) AS tecnologias_count,
            (SELECT COUNT(*) FROM hero_slides WHERE activo = 1) AS slides_count,
            (SELECT COUNT(*) FROM reels WHERE activo = 1) AS reels_count,
            (SELECT COUNT(*) FROM anuncios WHERE activo = 1) AS anuncios_count,
            (SELECT COUNT(*) FROM faqs WHERE activo = 1) AS faqs_count,
            (SELECT COUNT(*) FROM guias_talles) AS talles_guia_count,
            (SELECT COUNT(*) FROM cupones WHERE activo = 1) AS cupones_activos,
            (SELECT COUNT(*) FROM pedidos) AS pedidos_total,
            (SELECT COUNT(*) FROM pedidos WHERE estado_pago = 'pendiente') AS pedidos_pendientes,
            (SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado_pago = 'pagado') AS ingresos_pagados,
            (SELECT COUNT(*) FROM clientes) AS clientes_total,
            (SELECT COUNT(*) FROM resenas) AS resenas_total";
        $row = $this->db->query($sql)->fetch() ?: [];
        return [
            'productos_total'     => (int)($row['productos_total'] ?? 0),
            'productos_activos'   => (int)($row['productos_activos'] ?? 0),
            'botines_count'       => (int)($row['botines_count'] ?? 0),
            'ropa_count'          => (int)($row['ropa_count'] ?? 0),
            'variantes_sin_stock' => (int)($row['variantes_sin_stock'] ?? 0),
            'variantes_stock_bajo'=> (int)($row['variantes_stock_bajo'] ?? 0),
            'categorias_count'    => (int)($row['categorias_count'] ?? 0),
            'colores_count'       => (int)($row['colores_count'] ?? 0),
            'tecnologias_count'   => (int)($row['tecnologias_count'] ?? 0),
            'slides_count'        => (int)($row['slides_count'] ?? 0),
            'reels_count'         => (int)($row['reels_count'] ?? 0),
            'anuncios_count'      => (int)($row['anuncios_count'] ?? 0),
            'faqs_count'          => (int)($row['faqs_count'] ?? 0),
            'talles_guia_count'   => (int)($row['talles_guia_count'] ?? 0),
            'cupones_activos'     => (int)($row['cupones_activos'] ?? 0),
            'pedidos_total'       => (int)($row['pedidos_total'] ?? 0),
            'pedidos_pendientes'  => (int)($row['pedidos_pendientes'] ?? 0),
            'ingresos_pagados'    => (float)($row['ingresos_pagados'] ?? 0),
            'clientes_total'      => (int)($row['clientes_total'] ?? 0),
            'resenas_total'       => (int)($row['resenas_total'] ?? 0),
        ];
    }

    /**
     * Carga solo la información de atención al cliente faltante (anuncios, guías de talles y FAQs)
     * sin alterar categorías, colores ni productos existentes.
     */
    public function seedCustomerInfo(): array {
        $cfg = $this->getConfig();
        $freeShip = number_format((float)($cfg['envio_gratis_desde'] ?? 150000), 0, ',', '.');
        $trPct    = (int)round((float)($cfg['descuento_transferencia_pct'] ?? 15));
        $cuotas   = max(1, (int)($cfg['cuotas_sin_interes'] ?? 6));
        $added    = ['anuncios' => 0, 'guias_talles' => 0, 'faqs' => 0];

        if ((int)$this->db->query('SELECT COUNT(*) FROM anuncios')->fetchColumn() === 0) {
            $anuncios = [
                ['top_bar', "Envío GRATIS superando \${$freeShip}", '🚚', 'amberGold', 1],
                ['top_bar', "{$cuotas} Cuotas Sin Interés con Mercado Pago", '💳', 'mpBlue', 2],
                ['top_bar', "{$trPct}% OFF pagando por Transferencia", '🔥', 'emeraldDeal', 3],
                ['top_bar', 'Primer cambio de talle 100% GRATIS', '🔄', 'amberBright', 4],
                ['hero_marquee', 'NUEVA LÍNEA ROPA DEPORTIVA PRO', '', 'amberBright', 1],
                ['hero_marquee', "{$trPct}% OFF PAGANDO POR TRANSFERENCIA", '', 'emeraldDeal', 2],
                ['hero_marquee', "{$cuotas} CUOTAS SIN INTERÉS MERCADO PAGO", '', 'mpBlue', 3],
                ['hero_marquee', 'ENVÍOS A TODO EL PAÍS EN 24/48HS', '', 'amberBright', 4],
            ];
            $stmtAnn = $this->db->prepare('INSERT INTO anuncios (ubicacion, texto, icono_emoji, color_punto, orden, activo) VALUES (?, ?, ?, ?, ?, 1)');
            foreach ($anuncios as $a) {
                $stmtAnn->execute($a);
                $added['anuncios']++;
            }
        }

        if ((int)$this->db->query('SELECT COUNT(*) FROM guias_talles')->fetchColumn() === 0) {
            $sizes = [
                ['botines', '38', '6.5', '39', '24.5 cm', 1],
                ['botines', '39', '7', '40', '25.0 cm', 2],
                ['botines', '40', '8', '41', '26.0 cm', 3],
                ['botines', '41', '8.5', '42', '26.5 cm', 4],
                ['botines', '42', '9.5', '43', '27.5 cm', 5],
                ['botines', '43', '10', '44', '28.0 cm', 6],
                ['botines', '44', '11', '45', '29.0 cm', 7],
                ['botines', '45', '11.5', '46', '29.5 cm', 8],
                ['ropa', 'XS', '86-91 cm', '70-75 cm', '67 cm', 1],
                ['ropa', 'S', '92-97 cm', '76-81 cm', '69 cm', 2],
                ['ropa', 'M', '98-103 cm', '82-87 cm', '71 cm', 3],
                ['ropa', 'L', '104-110 cm', '88-94 cm', '74 cm', 4],
                ['ropa', 'XL', '111-118 cm', '95-102 cm', '76 cm', 5],
                ['ropa', 'XXL', '119-126 cm', '103-110 cm', '79 cm', 6],
            ];
            $stmtGuia = $this->db->prepare('INSERT INTO guias_talles (tipo, col1, col2, col3, col4, orden) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($sizes as $s) {
                $stmtGuia->execute($s);
                $added['guias_talles']++;
            }
        }

        if ((int)$this->db->query('SELECT COUNT(*) FROM faqs')->fetchColumn() === 0) {
            $faqs = [
                ['🚚', 'Envíos a todo el país y plazos de entrega', "Despachamos en 24hs hábiles por Andreani / Correo Argentino a domicilio o sucursal. Envío GRATIS en compras desde \${$freeShip}. Tiempo estimado: 24/48hs hábiles en AMBA y 2 a 5 días hábiles al resto del país.", 1],
                ['🔄', 'Primer cambio de talle 100% GRATIS', 'Tenés 30 días desde que recibís tu compra para cambiar el talle de tus botines o indumentaria sin costo adicional. El producto debe estar sin uso, limpio y en su empaque original.', 2],
                ['💳', 'Medios de pago, cuotas y transferencia', "Podés pagar con {$trPct}% OFF vía Transferencia Bancaria directa (Alias/CVU visible al finalizar compra) o hasta {$cuotas} cuotas sin interés con Mercado Pago (tarjetas, dinero en cuenta o QR).", 3],
                ['📏', '¿Cómo elijo correctamente mi talle?', 'Apoyá una hoja contra la pared, pisala descalzo y medí desde el talón hasta el dedo más largo en centímetros. Compará esa medida en nuestra Guía de Talles Oficial. Si estás entre dos talles, elegí el mayor.', 4],
                ['🛡️', 'Garantía oficial de 90 días', 'Todos nuestros productos pasan por control de calidad previo al despacho y cuentan con 90 días de garantía ante cualquier falla de fabricación en costuras, suela o materiales.', 5],
                ['📦', '¿Cómo sigo el estado de mi envío?', 'Al confirmar tu pedido recibís el código BAG-XXXX. Podés consultarlo en "Seguir mi Pedido" desde el menú superior y también te enviamos el tracking del correo por WhatsApp/Email.', 6],
            ];
            $stmtFaq = $this->db->prepare('INSERT INTO faqs (icono, pregunta, respuesta, orden, activo) VALUES (?, ?, ?, ?, 1)');
            foreach ($faqs as $f) {
                $stmtFaq->execute($f);
                $added['faqs']++;
            }
        }

        return $added;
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

        $this->seedCustomerInfo();

        $stmtCup = $this->db->prepare('INSERT IGNORE INTO cupones (codigo, descripcion, porcentaje_descuento, monto_minimo, activo) VALUES (?, ?, ?, ?, 1)');
        $stmtCup->execute(['PANTERA10', 'Cupón oficial Botines Alta Gama (-10% extra)', 10.00, 0]);
    }
}
