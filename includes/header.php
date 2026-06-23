<?php
declare(strict_types=1);
/** @var string $pageTitle */
/** @var string $activePage */
$pageTitle = $pageTitle ?? APP_NAME;
$activePage = $activePage ?? '';
$user = currentUser();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="<?= BASE_URL ?>/index.php" class="logo-link" aria-label="На главную">
                <img src="<?= BASE_URL ?>/assets/img/logo.png" alt="Beauty Home" class="logo" width="50" height="50"
                     onerror="this.style.display='none'">
            </a>
            <nav class="main-nav">
                <a href="<?= BASE_URL ?>/index.php" class="<?= $activePage === 'index' ? 'active' : '' ?>">Главная</a>
                <a href="<?= BASE_URL ?>/services.php" class="<?= $activePage === 'services' ? 'active' : '' ?>">Услуги и цены</a>
                <a href="<?= BASE_URL ?>/masters.php" class="<?= $activePage === 'masters' ? 'active' : '' ?>">Мастера</a>
                <a href="<?= BASE_URL ?>/reviews.php" class="<?= $activePage === 'reviews' ? 'active' : '' ?>">Отзывы</a>
                <a href="<?= BASE_URL ?>/contacts.php" class="<?= $activePage === 'contacts' ? 'active' : '' ?>">Контакты</a>
                <?php if ($user): ?>
                    <a href="<?= BASE_URL ?>/cabinet.php" class="<?= $activePage === 'cabinet' ? 'active' : '' ?>">Личный кабинет</a>
                    <a href="<?= BASE_URL ?>/logout.php">Выйти</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" class="<?= $activePage === 'login' ? 'active' : '' ?>">Войти</a>
                    <a href="<?= BASE_URL ?>/register.php" class="<?= $activePage === 'register' ? 'active' : '' ?>">Регистрация</a>
                <?php endif; ?>
            </nav>
            <a href="<?= BASE_URL ?>/booking.php" class="btn">Запись онлайн</a>
        </div>
    </header>

    <main class="site-main">
        <?php if ($flash): ?>
            <div class="container mb-3">
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
            </div>
        <?php endif; ?>
