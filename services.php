<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$services = getDb()->query('SELECT * FROM services ORDER BY name')->fetchAll();

$pageTitle = 'Услуги и цены — Beauty Home';
$activePage = 'services';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Услуги и цены</h1>
    <div class="services-box">
        <?php if ($services): ?>
            <?php foreach ($services as $service): ?>
                <div class="service-row">
                    <span><?= e($service['name']) ?></span>
                    <span class="service-row__price"><?= e(formatPrice($service['price'])) ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-message">Услуги пока не добавлены.</p>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
