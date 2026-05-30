<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
$config = $GLOBALS['config'];

function app_name(): string
{
    global $config;
    return (string) $config['app_name'];
}

function base_url(string $path = ''): string
{
    global $config;
    $path = ltrim($path, '/');
    return $config['app_url'] . ($path !== '' ? '/' . $path : '');
}

function asset_url(string $path): string
{
    return base_url('assets/' . ltrim($path, '/'));
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . base_url($path));
    exit;
}

function current_path(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
}

function str_limit(string $text, int $limit = 140): string
{
    $text = trim(strip_tags($text));
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    return mb_substr($text, 0, $limit - 3) . '...';
}

function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text ?: '');
    $text = preg_replace('~[^-\w]+~', '', $text ?: '');
    $text = trim($text ?: '', '-');
    $text = preg_replace('~-+~', '-', $text ?: '');
    $text = strtolower($text ?: 'post');
    return $text !== '' ? $text : 'post';
}

function format_date(?string $date): string
{
    if (!$date) {
        return '-';
    }
    return date('d M Y', strtotime($date));
}

function image_url(?string $filename): string
{
    if (!$filename) {
        return asset_url('img-placeholder.svg');
    }
    return base_url('uploads/' . rawurlencode($filename));
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function upload_cover(array $file): ?string
{
    global $config;

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gambar gagal. Coba ulangi.');
    }

    if (($file['size'] ?? 0) > $config['upload_max_size']) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $target = dirname(__DIR__) . '/public/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Gagal menyimpan gambar.');
    }

    return $filename;
}

function get_categories(): array
{
    require_once __DIR__ . '/db.php';
    $stmt = db()->query('SELECT id, name, slug FROM categories ORDER BY name ASC');
    return $stmt->fetchAll();
}
