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

function baseUrl(string $path = ''): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
    $scheme = $https ? 'https' : 'http';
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
    return getenv('VERCEL') !== false || isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('NOW_REGION') !== false;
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
    return '
    <svg viewBox="0 0 120 120" class="' . e($sizeClass) . ' shrink-0 drop-shadow-[0_4px_14px_rgba(245,166,35,0.28)]" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M22 24 L36 32 C44 26 76 26 84 32 L98 24 L94 44 C104 54 104 72 92 84 L80 96 C72 104 48 104 40 96 L28 84 C16 72 16 54 26 44 Z" fill="#18181D" stroke="#3F3F46" stroke-width="2.2"/>
        <path d="M36 34 C48 29 72 29 84 34 L78 44 C68 40 52 40 42 44 Z" fill="#2E2E36"/>
        <path d="M34 50 L51 54 L46 59 L35 55 Z" fill="#FFB800"/>
        <path d="M86 50 L69 54 L74 59 L85 55 Z" fill="#FFB800"/>
        <circle cx="44" cy="54.5" r="2" fill="#050505"/><circle cx="76" cy="54.5" r="2" fill="#050505"/>
        <path d="M48 60 L72 60 L66 71 L54 71 Z" fill="#26262C"/><path d="M53 63 L67 63 L60 70 Z" fill="#09090B"/>
        <path d="M41 74 C48 70 72 70 79 74 L74 92 C66 98 54 98 46 92 Z" fill="#050505" stroke="#3F3F46" stroke-width="1.5"/>
        <path d="M46 74 L51 74 L48.5 85 Z" fill="#FFFFFF"/><path d="M74 74 L69 74 L71.5 85 Z" fill="#FFFFFF"/>
        <path d="M49 91 L53 91 L51 84 Z" fill="#F5A623"/><path d="M71 91 L67 91 L69 84 Z" fill="#F5A623"/>
    </svg>';
}
