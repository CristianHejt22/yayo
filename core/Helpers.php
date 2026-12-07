<?php
// core/Helpers.php

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function formatARS($amount): string {
    return '$' . number_format((float)$amount, 0, ',', '.');
}

function slugify(string $text): string {
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'item-' . uniqid();
}

function isHttpsRequest(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || stripos($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '', 'https') !== false
        || (($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '') === 'on')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}

function baseUrl(string $path = ''): string {
    $scheme = isHttpsRequest() ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
    if ($scriptDir === '.' || $scriptDir === '/api') {
        $scriptDir = '';
    } elseif (substr($scriptDir, -4) === '/api') {
        $scriptDir = substr($scriptDir, 0, -4);
    }
    $cleanPath = ltrim($path, '/');
    return "{$scheme}://{$host}{$scriptDir}" . ($cleanPath !== '' ? "/{$cleanPath}" : '');
}

function resolveMediaUrl(?string $path): string {
    $path = trim((string)$path);
    if ($path === '') {
        return '';
    }
    if (preg_match('#^(https?://|data:|/|\?c=)#i', $path)) {
        return $path;
    }
    if (strpos($path, 'public/') === 0) {
        return $path;
    }
    return 'public/assets/img/' . ltrim($path, '/');
}

function isServerless(): bool {
    foreach (['VERCEL', 'VERCEL_ENV', 'VERCEL_URL', 'NOW_REGION'] as $key) {
        if (getenv($key) !== false || !empty($_ENV[$key]) || !empty($_SERVER[$key])) {
            return true;
        }
    }
    return false;
}

function storeMediaBytesInDatabase(string $bytes, string $origName, string $mime = 'image/jpeg', ?string &$errorMsg = null): ?string {
    if ($bytes === '') {
        $errorMsg = 'El archivo de imagen está vacío.';
        return null;
    }
    if (strlen($bytes) > 4 * 1024 * 1024) {
        $errorMsg = 'La imagen supera los 4 MB permitidos para guardado en base de datos.';
        return null;
    }
    if (!class_exists('Database')) {
        $errorMsg = 'Servicio de base de datos no disponible para multimedia.';
        return null;
    }

    $pdo = (new Database())->tryConnect();
    if ($pdo === null) {
        $errorMsg = 'No hay conexión a la base de datos para guardar el archivo.';
        return null;
    }

    try {
        Database::ensureSchemaUpgrades($pdo);
        $safeBase = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($origName));
        $safeBase = substr($safeBase ?: 'imagen.jpg', 0, 160);

        $stmt = $pdo->prepare('INSERT INTO media_assets (nombre_archivo, mime_type, size_bytes, contenido) VALUES (:nom, :mime, :sz, :bin)');
        $stmt->bindValue(':nom', $safeBase, PDO::PARAM_STR);
        $stmt->bindValue(':mime', $mime, PDO::PARAM_STR);
        $stmt->bindValue(':sz', strlen($bytes), PDO::PARAM_INT);
        $stmt->bindValue(':bin', $bytes, PDO::PARAM_LOB);
        $stmt->execute();

        $id = (int)$pdo->lastInsertId();
        return $id > 0 ? '?c=Home&a=media&id=' . $id : null;
    } catch (Throwable $e) {
        $errorMsg = 'Error al guardar archivo en BD: ' . $e->getMessage();
        return null;
    }
}

function storeMediaInDatabase(string $tmpFile, string $origName, string $ext, ?string &$errorMsg = null): ?string {
    $bytes = @file_get_contents($tmpFile);
    if ($bytes === false || $bytes === '') {
        $errorMsg = 'No se pudo leer el archivo subido.';
        return null;
    }

    $mimeMap = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
        'avif' => 'image/avif',
        'pdf'  => 'application/pdf',
        'mp4'  => 'video/mp4',
        'webm' => 'video/webm',
        'mov'  => 'video/quicktime',
    ];
    $mime = $mimeMap[$ext] ?? 'application/octet-stream';
    if (function_exists('finfo_open')) {
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $detected = @finfo_file($finfo, $tmpFile);
            @finfo_close($finfo);
            if (is_string($detected) && $detected !== '' && $detected !== 'application/octet-stream') {
                $mime = $detected;
            }
        }
    }

    return storeMediaBytesInDatabase($bytes, $origName, $mime, $errorMsg);
}

function uploadMediaFile(
    array $fileInput,
    string $subdir,
    array $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'],
    ?string &$errorMsg = null
): ?string {
    $errCode = (int)($fileInput['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($errCode === UPLOAD_ERR_NO_FILE || empty($fileInput['name'])) {
        return null;
    }

    if ($errCode !== UPLOAD_ERR_OK) {
        $errorMsg = ($errCode === UPLOAD_ERR_INI_SIZE || $errCode === UPLOAD_ERR_FORM_SIZE)
            ? 'El archivo supera el tamaño máximo permitido por PHP (' . ini_get('upload_max_filesize') . ').'
            : 'Error al subir archivo (código ' . $errCode . ').';
        return null;
    }

    if (empty($fileInput['tmp_name']) || !is_uploaded_file($fileInput['tmp_name'])) {
        $errorMsg = 'Archivo temporal inválido.';
        return null;
    }

    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        $errorMsg = 'Formato no permitido (.' . $ext . '). Usá: ' . implode(', ', $allowedExts) . '.';
        return null;
    }

    $size = (int)($fileInput['size'] ?? 0);
    if ($size <= 0 || $size > 8 * 1024 * 1024) {
        $errorMsg = 'El archivo debe pesar menos de 8 MB.';
        return null;
    }

    // En Vercel (filesystem solo lectura) guardar directo en BD media_assets
    if (isServerless() && !is_writable('public')) {
        return storeMediaInDatabase($fileInput['tmp_name'], $fileInput['name'], $ext, $errorMsg);
    }

    $targetDir = 'public/assets/uploads/' . trim($subdir, '/');
    if (is_dir($targetDir) || (@mkdir($targetDir, 0775, true) || is_dir($targetDir))) {
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($fileInput['name'], PATHINFO_FILENAME));
        $safeBase = substr($safeBase ?: 'archivo', 0, 40);
        $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '_' . $safeBase . '.' . $ext;
        $destPath = $targetDir . '/' . $filename;

        if (@move_uploaded_file($fileInput['tmp_name'], $destPath)) {
            return $destPath;
        }
    }

    // Fallback automático a BD si el disco local no permitió escritura
    return storeMediaInDatabase($fileInput['tmp_name'], $fileInput['name'], $ext, $errorMsg);
}

function setFlash(string $type, string $message): void {
    $_SESSION['admin_flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash(): ?array {
    if (empty($_SESSION['admin_flash'])) {
        return null;
    }
    $flash = $_SESSION['admin_flash'];
    unset($_SESSION['admin_flash']);
    return $flash;
}

function formatCompactViews($views): string {
    $n = (int)$views;
    if ($n >= 1000000) {
        return number_format($n / 1000000, 1, '.', '') . 'M';
    }
    if ($n >= 1000) {
        return number_format($n / 1000, 1, '.', '') . 'k';
    }
    return (string)$n;
}

function jsonResponse(array $payload, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function getPantherLogoSvg(string $sizeClass = 'w-10 h-10'): string {
    return '<span class="' . e($sizeClass) . ' inline-flex items-center justify-center rounded-full p-1 bg-[radial-gradient(circle_at_50%_40%,#FFFDF5_0%,#E2E8F0_64%,#94A3B8_100%)] ring-1 ring-amberGold/80 shadow-[0_0_14px_rgba(245,166,35,0.40)] shrink-0 overflow-hidden"><img src="public/assets/img/panther-logo.png?v=3" alt="BOTINES ALTA GAMA" class="w-full h-full object-contain select-none drop-shadow-[0_2px_4px_rgba(0,0,0,0.28)]"></span>';
}
