<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function formatPrice(float | string $price): string
{
    return number_format((float) $price, 2, '.', ' ') . ' ₽';
}

function formatDateTime(string $datetime): string
{
    $dt = new DateTime($datetime);
    return $dt->format('d.m.Y H:i');
}

function experienceLabel(int $years): string
{
    $mod10 = $years % 10;
    $mod100 = $years % 100;

    if ($mod10 === 1 && $mod100 !== 11) {
        return $years . ' год';
    }
    if ($mod10 >= 2 && $mod10 <= 4 && ($mod100 < 10 || $mod100 >= 20)) {
        return $years . ' года';
    }
    return $years . ' лет';
}

function masterImageUrl(?string $image): string
{
    if ($image && file_exists(BASE_PATH . '/uploads/masters/' . $image)) {
        return UPLOAD_URL . rawurlencode($image);
    }
    return BASE_URL . '/assets/img/placeholder-master.svg';
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function validatePhone(?string $phone): bool
{
    if ($phone === null || $phone === '') {
        return true;
    }
    return (bool) preg_match('/^\+7\d{10}$/', $phone);
}

function uploadMasterImage(array $file): ?string
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed, true)) {
        return null;
    }

    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        default => 'jpg',
    };

    $filename = uniqid('master_', true) . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $filename;
    }

    return null;
}

function deleteMasterImage(?string $image): void
{
    if ($image && file_exists(UPLOAD_DIR . $image)) {
        unlink(UPLOAD_DIR . $image);
    }
}

function currentPage(): string
{
    return basename($_SERVER['PHP_SELF'], '.php');
}
