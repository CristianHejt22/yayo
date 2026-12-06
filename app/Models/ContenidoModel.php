<?php
// app/Models/ContenidoModel.php

class ContenidoModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    // ==================== HERO SLIDES ====================
    public function getSlides(bool $onlyActive = false): array {
        $sql = 'SELECT hs.*, p.nombre AS producto_nombre, p.imagen_principal AS producto_imagen, p.precio_lista AS producto_precio, p.tipo AS producto_tipo
                FROM hero_slides hs
                JOIN productos p ON hs.producto_id = p.id';
        if ($onlyActive) {
            $sql .= " WHERE hs.activo = 1 AND p.estado_publicacion = 'activo'";
        }
        $sql .= ' ORDER BY hs.orden ASC, hs.id ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function getSlideById(int $id) {
        $stmt = $this->db->prepare('SELECT * FROM hero_slides WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function createSlide(array $data): bool {
        $sql = 'INSERT INTO hero_slides (numero_orden, producto_id, etiqueta_categoria, nombre_corto_tab, badge, tecnologia_destacada, filtro_tipo, filtro_categoria, filtro_tag, orden, activo)
                VALUES (:num, :pid, :cat_lbl, :short_cat, :badge, :tech, :f_tipo, :f_cat, :f_tag, :orden, :activo)';
        return $this->db->prepare($sql)->execute([
            ':num'       => trim($data['numero_orden'] ?? '01'),
            ':pid'       => (int)$data['producto_id'],
            ':cat_lbl'   => trim($data['etiqueta_categoria'] ?? ''),
            ':short_cat' => trim($data['nombre_corto_tab'] ?? ''),
            ':badge'     => trim($data['badge'] ?? 'DESTACADO'),
            ':tech'      => trim($data['tecnologia_destacada'] ?? ''),
            ':f_tipo'    => in_array($data['filtro_tipo'] ?? 'botines', ['all', 'botines', 'ropa'], true) ? $data['filtro_tipo'] : 'botines',
            ':f_cat'     => trim($data['filtro_categoria'] ?? ''),
            ':f_tag'     => trim($data['filtro_tag'] ?? ''),
            ':orden'     => (int)($data['orden'] ?? 0),
            ':activo'    => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function updateSlide(int $id, array $data): bool {
        $sql = 'UPDATE hero_slides SET
                    numero_orden = :num,
                    producto_id = :pid,
                    etiqueta_categoria = :cat_lbl,
                    nombre_corto_tab = :short_cat,
                    badge = :badge,
                    tecnologia_destacada = :tech,
                    filtro_tipo = :f_tipo,
                    filtro_categoria = :f_cat,
                    filtro_tag = :f_tag,
                    orden = :orden,
                    activo = :activo
                WHERE id = :id';
        return $this->db->prepare($sql)->execute([
            ':num'       => trim($data['numero_orden'] ?? '01'),
            ':pid'       => (int)$data['producto_id'],
            ':cat_lbl'   => trim($data['etiqueta_categoria'] ?? ''),
            ':short_cat' => trim($data['nombre_corto_tab'] ?? ''),
            ':badge'     => trim($data['badge'] ?? 'DESTACADO'),
            ':tech'      => trim($data['tecnologia_destacada'] ?? ''),
            ':f_tipo'    => in_array($data['filtro_tipo'] ?? 'botines', ['all', 'botines', 'ropa'], true) ? $data['filtro_tipo'] : 'botines',
            ':f_cat'     => trim($data['filtro_categoria'] ?? ''),
            ':f_tag'     => trim($data['filtro_tag'] ?? ''),
            ':orden'     => (int)($data['orden'] ?? 0),
            ':activo'    => !empty($data['activo']) ? 1 : 0,
            ':id'        => $id,
        ]);
    }

    public function deleteSlide(int $id): bool {
        return $this->db->prepare('DELETE FROM hero_slides WHERE id = :id')->execute([':id' => $id]);
    }

    // ==================== REELS 9:16 ====================
    public function getReels(bool $onlyActive = false): array {
        $sql = 'SELECT r.*, p.nombre AS producto_nombre, p.precio_lista AS producto_precio,
                       (SELECT COUNT(*) FROM reel_comentarios rc WHERE rc.reel_id = r.id) AS total_comentarios
                FROM reels r
                JOIN productos p ON r.producto_id = p.id';
        if ($onlyActive) {
            $sql .= " WHERE r.activo = 1 AND p.estado_publicacion = 'activo'";
        }
        $sql .= ' ORDER BY r.orden ASC, r.id DESC';
        $reels = $this->db->query($sql)->fetchAll();

        if ($onlyActive && !empty($reels)) {
            $ids = array_column($reels, 'id');
            $ph = implode(',', array_fill(0, count($ids), '?'));
            $stmtC = $this->db->prepare("SELECT * FROM reel_comentarios WHERE reel_id IN ($ph) AND aprobado = 1 ORDER BY fecha_creacion DESC");
            $stmtC->execute($ids);
            $byReel = [];
            foreach ($stmtC->fetchAll() as $c) {
                $byReel[$c['reel_id']][] = [
                    'id' => (int)$c['id'],
                    'user' => $c['autor'],
                    'text' => $c['comentario'],
                    'time' => date('d/m H:i', strtotime($c['fecha_creacion'])),
                ];
            }
            foreach ($reels as &$r) {
                $r['comments'] = $byReel[$r['id']] ?? [];
            }
        }
        return $reels;
    }

    public function getReelById(int $id) {
        $stmt = $this->db->prepare('SELECT r.*, p.nombre AS producto_nombre FROM reels r LEFT JOIN productos p ON r.producto_id = p.id WHERE r.id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function createReel(array $data): bool {
        $sql = 'INSERT INTO reels (producto_id, categoria, duracion, vistas, likes, imagen_portada, video_url, orden, activo)
                VALUES (:pid, :cat, :dur, :vistas, :likes, :img, :video, :orden, :activo)';
        return $this->db->prepare($sql)->execute([
            ':pid'    => (int)$data['producto_id'],
            ':cat'    => trim($data['categoria'] ?? 'Pruebas en Cancha'),
            ':dur'    => trim($data['duracion'] ?? '0:15'),
            ':vistas' => max(0, (int)($data['vistas'] ?? 0)),
            ':likes'  => max(0, (int)($data['likes'] ?? 0)),
            ':img'    => trim($data['imagen_portada'] ?? ''),
            ':video'  => trim($data['video_url'] ?? ''),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function updateReel(int $id, array $data): bool {
        $sql = 'UPDATE reels SET producto_id = :pid, categoria = :cat, duracion = :dur, vistas = :vistas, likes = :likes, orden = :orden, activo = :activo';
        $params = [
            ':pid'    => (int)$data['producto_id'],
            ':cat'    => trim($data['categoria'] ?? 'Pruebas en Cancha'),
            ':dur'    => trim($data['duracion'] ?? '0:15'),
            ':vistas' => max(0, (int)($data['vistas'] ?? 0)),
            ':likes'  => max(0, (int)($data['likes'] ?? 0)),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
            ':id'     => $id,
        ];
        if (!empty($data['imagen_portada'])) {
            $sql .= ', imagen_portada = :img';
            $params[':img'] = trim($data['imagen_portada']);
        }
        if (array_key_exists('video_url', $data) && $data['video_url'] !== null) {
            $sql .= ', video_url = :video';
            $params[':video'] = trim($data['video_url']);
        }
        $sql .= ' WHERE id = :id';
        return $this->db->prepare($sql)->execute($params);
    }

    public function deleteReel(int $id): bool {
        return $this->db->prepare('DELETE FROM reels WHERE id = :id')->execute([':id' => $id]);
    }

    public function toggleReelLike(int $reel_id, int $delta): int {
        $delta = $delta >= 0 ? 1 : -1;
        $stmt = $this->db->prepare('UPDATE reels SET likes = GREATEST(0, likes + :d) WHERE id = :id');
        $stmt->execute([':d' => $delta, ':id' => $reel_id]);
        $sel = $this->db->prepare('SELECT likes FROM reels WHERE id = :id');
        $sel->execute([':id' => $reel_id]);
        return (int)$sel->fetchColumn();
    }

    public function incrementReelView(int $reel_id): int {
        $this->db->prepare('UPDATE reels SET vistas = vistas + 1 WHERE id = :id')->execute([':id' => $reel_id]);
        $sel = $this->db->prepare('SELECT vistas FROM reels WHERE id = :id');
        $sel->execute([':id' => $reel_id]);
        return (int)$sel->fetchColumn();
    }

    public function getReelComentarios(int $reel_id): array {
        $stmt = $this->db->prepare('SELECT * FROM reel_comentarios WHERE reel_id = :rid ORDER BY fecha_creacion DESC');
        $stmt->execute([':rid' => $reel_id]);
        return $stmt->fetchAll();
    }

    public function addReelComentario(int $reel_id, string $autor, string $comentario, int $aprobado = 1): bool {
        $stmt = $this->db->prepare('INSERT INTO reel_comentarios (reel_id, autor, comentario, aprobado) VALUES (:rid, :autor, :com, :apr)');
        return $stmt->execute([
            ':rid'   => $reel_id,
            ':autor' => trim($autor),
            ':com'   => trim($comentario),
            ':apr'   => $aprobado,
        ]);
    }

    public function updateReelComentario(int $id, array $data): bool {
        $stmt = $this->db->prepare('UPDATE reel_comentarios SET autor = :autor, comentario = :com, aprobado = :apr WHERE id = :id');
        return $stmt->execute([
            ':autor' => trim((string)($data['autor'] ?? '')),
            ':com'   => trim((string)($data['comentario'] ?? '')),
            ':apr'   => !empty($data['aprobado']) ? 1 : 0,
            ':id'    => $id,
        ]);
    }

    public function toggleReelComentarioAprobado(int $id): bool {
        return $this->db->prepare('UPDATE reel_comentarios SET aprobado = 1 - aprobado WHERE id = :id')->execute([':id' => $id]);
    }

    public function deleteReelComentario(int $id): bool {
        return $this->db->prepare('DELETE FROM reel_comentarios WHERE id = :id')->execute([':id' => $id]);
    }

    // ==================== ANUNCIOS & MARQUESINAS ====================
    public function getAnuncios(?string $ubicacion = null, bool $onlyActive = false): array {
        $sql = 'SELECT * FROM anuncios WHERE 1=1';
        $params = [];
        if ($ubicacion !== null) {
            $sql .= ' AND ubicacion = :ub';
            $params[':ub'] = $ubicacion;
        }
        if ($onlyActive) {
            $sql .= ' AND activo = 1';
        }
        $sql .= ' ORDER BY ubicacion ASC, orden ASC, id ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function createAnuncio(array $data): bool {
        $sql = 'INSERT INTO anuncios (ubicacion, texto, icono_emoji, color_punto, orden, activo) VALUES (:ub, :txt, :ico, :col, :ord, :act)';
        return $this->db->prepare($sql)->execute([
            ':ub'  => ($data['ubicacion'] ?? 'top_bar') === 'hero_marquee' ? 'hero_marquee' : 'top_bar',
            ':txt' => trim($data['texto']),
            ':ico' => trim($data['icono_emoji'] ?? ''),
            ':col' => in_array($data['color_punto'] ?? 'amberGold', ['amberGold', 'amberBright', 'emeraldDeal', 'mpBlue'], true) ? $data['color_punto'] : 'amberGold',
            ':ord' => (int)($data['orden'] ?? 0),
            ':act' => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function updateAnuncio(int $id, array $data): bool {
        $sql = 'UPDATE anuncios SET ubicacion = :ub, texto = :txt, icono_emoji = :ico, color_punto = :col, orden = :ord, activo = :act WHERE id = :id';
        return $this->db->prepare($sql)->execute([
            ':ub'  => ($data['ubicacion'] ?? 'top_bar') === 'hero_marquee' ? 'hero_marquee' : 'top_bar',
            ':txt' => trim($data['texto']),
            ':ico' => trim($data['icono_emoji'] ?? ''),
            ':col' => in_array($data['color_punto'] ?? 'amberGold', ['amberGold', 'amberBright', 'emeraldDeal', 'mpBlue'], true) ? $data['color_punto'] : 'amberGold',
            ':ord' => (int)($data['orden'] ?? 0),
            ':act' => !empty($data['activo']) ? 1 : 0,
            ':id'  => $id,
        ]);
    }

    public function deleteAnuncio(int $id): bool {
        return $this->db->prepare('DELETE FROM anuncios WHERE id = :id')->execute([':id' => $id]);
    }

    // ==================== FAQS & GUÍAS DE TALLES ====================
    public function getFaqs(bool $onlyActive = false): array {
        $sql = 'SELECT * FROM faqs' . ($onlyActive ? ' WHERE activo = 1' : '') . ' ORDER BY orden ASC, id ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function createFaq(array $data): bool {
        return $this->db->prepare('INSERT INTO faqs (icono, pregunta, respuesta, orden, activo) VALUES (:ico, :preg, :resp, :ord, :act)')->execute([
            ':ico'  => trim($data['icono'] ?? '✨'),
            ':preg' => trim($data['pregunta']),
            ':resp' => trim($data['respuesta']),
            ':ord'  => (int)($data['orden'] ?? 0),
            ':act'  => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function updateFaq(int $id, array $data): bool {
        return $this->db->prepare('UPDATE faqs SET icono = :ico, pregunta = :preg, respuesta = :resp, orden = :ord, activo = :act WHERE id = :id')->execute([
            ':ico'  => trim($data['icono'] ?? '✨'),
            ':preg' => trim($data['pregunta']),
            ':resp' => trim($data['respuesta']),
            ':ord'  => (int)($data['orden'] ?? 0),
            ':act'  => !empty($data['activo']) ? 1 : 0,
            ':id'   => $id,
        ]);
    }

    public function deleteFaq(int $id): bool {
        return $this->db->prepare('DELETE FROM faqs WHERE id = :id')->execute([':id' => $id]);
    }

    public function getGuiasTalles(?string $tipo = null): array {
        $sql = 'SELECT * FROM guias_talles WHERE 1=1';
        $params = [];
        if ($tipo !== null && in_array($tipo, ['botines', 'ropa'], true)) {
            $sql .= ' AND tipo = :tipo';
            $params[':tipo'] = $tipo;
        }
        $sql .= ' ORDER BY tipo ASC, orden ASC, id ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function createGuiaTalle(array $data): bool {
        $tipo = ($data['tipo'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines';
        $ord = (int)($data['orden'] ?? 0);
        if ($ord <= 0) {
            $maxStmt = $this->db->prepare('SELECT COALESCE(MAX(orden), 0) FROM guias_talles WHERE tipo = :t');
            $maxStmt->execute([':t' => $tipo]);
            $ord = ((int)$maxStmt->fetchColumn()) + 1;
        }
        return $this->db->prepare('INSERT INTO guias_talles (tipo, col1, col2, col3, col4, orden) VALUES (:t, :c1, :c2, :c3, :c4, :ord)')->execute([
            ':t'   => $tipo,
            ':c1'  => trim($data['col1']),
            ':c2'  => trim($data['col2']),
            ':c3'  => trim($data['col3']),
            ':c4'  => trim($data['col4']),
            ':ord' => $ord,
        ]);
    }

    public function updateGuiaTalle(int $id, array $data): bool {
        return $this->db->prepare('UPDATE guias_talles SET tipo = :t, col1 = :c1, col2 = :c2, col3 = :c3, col4 = :c4, orden = :ord WHERE id = :id')->execute([
            ':t'   => ($data['tipo'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines',
            ':c1'  => trim((string)($data['col1'] ?? '')),
            ':c2'  => trim((string)($data['col2'] ?? '')),
            ':c3'  => trim((string)($data['col3'] ?? '')),
            ':c4'  => trim((string)($data['col4'] ?? '')),
            ':ord' => (int)($data['orden'] ?? 0),
            ':id'  => $id,
        ]);
    }

    public function deleteGuiaTalle(int $id): bool {
        return $this->db->prepare('DELETE FROM guias_talles WHERE id = :id')->execute([':id' => $id]);
    }

    // ==================== RESEÑAS ====================
    public function getResenas(): array {
        return $this->db->query('SELECT r.*, p.nombre AS producto_nombre FROM resenas r JOIN productos p ON r.producto_id = p.id ORDER BY r.fecha_creacion DESC')->fetchAll();
    }

    public function addResena(int $producto_id, string $autor, int $estrellas, string $comentario, int $aprobado = 1): bool {
        $stmt = $this->db->prepare('INSERT INTO resenas (producto_id, autor, estrellas, comentario, aprobado) VALUES (:pid, :autor, :est, :com, :apr)');
        return $stmt->execute([
            ':pid'   => $producto_id,
            ':autor' => trim($autor),
            ':est'   => max(1, min(5, $estrellas)),
            ':com'   => trim($comentario),
            ':apr'   => $aprobado,
        ]);
    }

    public function updateResena(int $id, array $data): bool {
        $stmt = $this->db->prepare('UPDATE resenas SET autor = :autor, estrellas = :est, comentario = :com, aprobado = :apr WHERE id = :id');
        return $stmt->execute([
            ':autor' => trim((string)($data['autor'] ?? '')),
            ':est'   => max(1, min(5, (int)($data['estrellas'] ?? 5))),
            ':com'   => trim((string)($data['comentario'] ?? '')),
            ':apr'   => !empty($data['aprobado']) ? 1 : 0,
            ':id'    => $id,
        ]);
    }

    public function toggleResenaAprobado(int $id): bool {
        return $this->db->prepare('UPDATE resenas SET aprobado = 1 - aprobado WHERE id = :id')->execute([':id' => $id]);
    }

    public function deleteResena(int $id): bool {
        return $this->db->prepare('DELETE FROM resenas WHERE id = :id')->execute([':id' => $id]);
    }
}
