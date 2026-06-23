<?php
declare(strict_types=1);
/** @var string $adminTitle */
/** @var string $adminPage */
$adminTitle = $adminTitle ?? 'Админ-панель';
$adminPage = $adminPage ?? '';
$user = currentUser();
$flash = getFlash();

$adminNav = [
    'index' => ['label' => 'Главная', 'url' => '/admin/index.php'],
    'users' => ['label' => 'Пользователи', 'url' => '/admin/users.php'],
    'categories' => ['label' => 'Профили', 'url' => '/admin/categories.php'],
    'masters' => ['label' => 'Мастера', 'url' => '/admin/masters.php'],
    'services' => ['label' => 'Услуги', 'url' => '/admin/services.php'],
    'ads' => ['label' => 'Отзывы', 'url' => '/admin/ads.php'],
    'bookings' => ['label' => 'Записи', 'url' => '/admin/bookings.php'],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminTitle) ?> — <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= BASE_URL ?>/admin/index.php"><?= e(APP_NAME) ?> Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto">
                <?php foreach ($adminNav as $key => $navItem): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $adminPage === $key ? 'active' : '' ?>"
                           href="<?= BASE_URL . $navItem['url'] ?>"><?= e($navItem['label']) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <span class="navbar-text me-3"><?= e($user['username'] ?? '') ?></span>
            <a class="btn btn-outline-light btn-sm me-2" href="<?= BASE_URL ?>/index.php">На сайт</a>
            <a class="btn btn-outline-light btn-sm" href="<?= BASE_URL ?>/logout.php">Выйти</a>
        </div>
    </div>
</nav>
<div class="container-fluid py-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
            <?= e($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
