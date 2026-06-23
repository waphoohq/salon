<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$db = getDb();

$allMasters = $db->query('SELECT * FROM masters ORDER BY name')->fetchAll();

$stmt = $db->prepare('SELECT * FROM masters WHERE specialization = ? ORDER BY name');
$stmt->execute(['Маникюр']);
$mastersBySpec = $stmt->fetchAll();

$clientsByDistrict = $db->query(
    "SELECT b.*, u.username AS client_name, m.name AS master_name
     FROM bookings b
     JOIN users u ON u.id = b.client_id
     JOIN masters m ON m.id = b.master_id
     WHERE b.address LIKE '%Центральный%'
     ORDER BY b.date"
)->fetchAll();

$allServices = $db->query('SELECT * FROM services ORDER BY name')->fetchAll();

$todayBookings = $db->query(
    "SELECT b.*, u.username AS client_name, m.name AS master_name, s.name AS service_name
     FROM bookings b
     JOIN users u ON u.id = b.client_id
     JOIN masters m ON m.id = b.master_id
     JOIN services s ON s.id = b.service_id
     WHERE DATE(b.date) = CURDATE()
     ORDER BY b.date"
)->fetchAll();

$pageTitle = 'SQL-запросы — Beauty Home';
$activePage = 'queries';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Таблицы представлений</h1>

    <h2 class="section-title">1. Все доступные мастера</h2>
    <div class="data-table-wrap mb-5">
        <table class="data-table">
            <thead><tr><th>Имя</th><th>Специализация</th><th>Опыт</th></tr></thead>
            <tbody>
                <?php foreach ($allMasters as $m): ?>
                    <tr>
                        <td><?= e($m['name']) ?></td>
                        <td><?= e($m['specialization']) ?></td>
                        <td><?= (int) $m['experience'] ?> лет</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2 class="section-title">2. Мастера по специализации (Маникюр)</h2>
    <div class="data-table-wrap mb-5">
        <table class="data-table">
            <thead><tr><th>Имя</th><th>Специализация</th><th>Опыт</th></tr></thead>
            <tbody>
                <?php foreach ($mastersBySpec as $m): ?>
                    <tr>
                        <td><?= e($m['name']) ?></td>
                        <td><?= e($m['specialization']) ?></td>
                        <td><?= (int) $m['experience'] ?> лет</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2 class="section-title">3. Клиенты по району (Центральный)</h2>
    <div class="data-table-wrap mb-5">
        <table class="data-table">
            <thead><tr><th>Клиент</th><th>Мастер</th><th>Адрес</th><th>Дата</th></tr></thead>
            <tbody>
                <?php foreach ($clientsByDistrict as $b): ?>
                    <tr>
                        <td><?= e($b['client_name']) ?></td>
                        <td><?= e($b['master_name']) ?></td>
                        <td><?= e($b['address']) ?></td>
                        <td><?= e(formatDateTime($b['date'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2 class="section-title">4. Услуги и цены</h2>
    <div class="data-table-wrap mb-5">
        <table class="data-table">
            <thead><tr><th>Услуга</th><th>Цена</th></tr></thead>
            <tbody>
                <?php foreach ($allServices as $s): ?>
                    <tr>
                        <td><?= e($s['name']) ?></td>
                        <td><?= e(formatPrice($s['price'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h2 class="section-title">5. Сегодняшние записи</h2>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead><tr><th>Клиент</th><th>Мастер</th><th>Услуга</th><th>Дата</th></tr></thead>
            <tbody>
                <?php foreach ($todayBookings as $b): ?>
                    <tr>
                        <td><?= e($b['client_name']) ?></td>
                        <td><?= e($b['master_name']) ?></td>
                        <td><?= e($b['service_name']) ?></td>
                        <td><?= e(formatDateTime($b['date'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
