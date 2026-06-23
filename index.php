<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$db = getDb();

$masters = $db->query('SELECT * FROM masters ORDER BY name LIMIT 3')->fetchAll();
$services = $db->query('SELECT * FROM services ORDER BY name LIMIT 5')->fetchAll();
$reviews = $db->query(
    'SELECT r.*, s.name AS service_name
     FROM reviews r
     JOIN services s ON s.id = r.service_id
     ORDER BY r.id DESC LIMIT 2'
)->fetchAll();

$pageTitle = 'Главная — Beauty Home';
$activePage = 'index';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <section class="hero">
        <h1 class="hero-title">Салон красоты у вас дома</h1>

        <div class="features">
            <article class="feature-card">
                <img src="<?= BASE_URL ?>/assets/img/icon-quality.png" alt="" width="50" height="50"
                     onerror="this.style.visibility='hidden'">
                <h3>Премиальное качество</h3>
                <p>Используем только стерильные инструменты и сертифицированную косметику.</p>
            </article>
            <article class="feature-card">
                <img src="<?= BASE_URL ?>/assets/img/icon-time.png" alt="" width="50" height="50"
                     onerror="this.style.visibility='hidden'">
                <h3>Экономия времени</h3>
                <p>Мастер приедет в любую точку города в назначенное время. Никаких пробок и очередей.</p>
            </article>
            <article class="feature-card">
                <img src="<?= BASE_URL ?>/assets/img/icon-comfort.png" alt="" width="50" height="50"
                     onerror="this.style.visibility='hidden'">
                <h3>Полный комфорт</h3>
                <p>Уходовые и бьюти-процедуры проходят в уютной и привычной для вас домашней обстановке.</p>
            </article>
        </div>

        <img src="<?= BASE_URL ?>/assets/img/hero.jpg" alt="Мастер салона за работой" class="hero-image"
             onerror="this.style.display='none'">

        <a href="<?= BASE_URL ?>/booking.php" class="btn btn-lg">Запись онлайн</a>
    </section>

    <h2 class="section-title">Наши мастера</h2>
    <div class="cards-grid">
        <?php if ($masters): ?>
            <?php foreach ($masters as $master): ?>
                <article class="master-card">
                    <img src="<?= e(masterImageUrl($master['image'])) ?>" alt="<?= e($master['name']) ?>" class="master-card__image">
                    <div class="master-card__body">
                        <h3 class="master-card__name"><?= e($master['name']) ?></h3>
                        <p class="master-card__spec"><?= e($master['specialization']) ?></p>
                        <p class="master-card__desc">Стаж работы: <?= e(experienceLabel((int) $master['experience'])) ?>. <?= e($master['description']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-message">Мастера скоро появятся.</p>
        <?php endif; ?>
    </div>
    <p class="section-more"><a href="<?= BASE_URL ?>/masters.php" class="btn">Все мастера</a></p>

    <h2 class="section-title">Услуги и цены</h2>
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
    <p class="section-more"><a href="<?= BASE_URL ?>/services.php" class="btn">Полный каталог</a></p>

    <h2 class="section-title">Отзывы клиентов</h2>
    <div class="reviews-grid">
        <?php if ($reviews): ?>
            <?php foreach ($reviews as $review): ?>
                <article class="review-card">
                    <p class="review-card__author"><?= e($review['name']) ?> (услуга: <?= e($review['service_name']) ?>)</p>
                    <p class="review-card__text"><?= e($review['opinon']) ?></p>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-message">Отзывов пока нет — будьте первой!</p>
        <?php endif; ?>
    </div>
    <p class="section-more"><a href="<?= BASE_URL ?>/reviews.php" class="btn">Все отзывы</a></p>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
