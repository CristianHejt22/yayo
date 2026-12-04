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
    if (preg_match('#^(https?://|data:|/)#i', $path)) {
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

function uploadMediaFile(array $fileInput, string $subdir, array $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif']): ?string {
    if (empty($fileInput['name']) || ($fileInput['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    if (isServerless() && !is_writable('public')) {
        return null;
    }

    $ext = strtolower(pathinfo($fileInput['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        return null;
    }

    $targetDir = 'public/assets/uploads/' . trim($subdir, '/');
    if (!is_dir($targetDir)) {
        if (!@mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
            return null;
        }
    }

    $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($fileInput['name'], PATHINFO_FILENAME));
    $safeBase = substr($safeBase ?: 'archivo', 0, 40);
    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '_' . $safeBase . '.' . $ext;
    $destPath = $targetDir . '/' . $filename;

    if (@move_uploaded_file($fileInput['tmp_name'], $destPath)) {
        return $destPath;
    }

    return null;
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
    return '<img src="public/assets/img/panther-logo.png?v=2" alt="BOTINES ALTA GAMA" class="' . e($sizeClass) . ' object-contain shrink-0 select-none drop-shadow-[0_4px_14px_rgba(245,166,35,0.28)]">';
}
