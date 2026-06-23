<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';
requireLogin();

$user = currentUser();
$db = getDb();
$isMaster = ($user['role'] ?? 'client') === 'master';

if ($isMaster) {
    $stmt = $db->prepare(
        'SELECT b.*, u.username AS client_name, m.name AS master_name, s.name AS service_name
         FROM bookings b
         JOIN users u ON u.id = b.client_id
         JOIN masters m ON m.id = b.master_id
         JOIN services s ON s.id = b.service_id
         WHERE m.user_id = ?
         ORDER BY b.created_at'
    );
    $stmt->execute([$user['id']]);
    $bookings = $stmt->fetchAll();
    $pageTitle = 'Кабинет мастера — Beauty Home';
} else {
    $stmt = $db->prepare(
        'SELECT b.*, m.name AS master_name, s.name AS service_name
         FROM bookings b
         JOIN masters m ON m.id = b.master_id
         JOIN services s ON s.id = b.service_id
         WHERE b.client_id = ?
         ORDER BY b.created_at'
    );
    $stmt->execute([$user['id']]);
    $bookings = $stmt->fetchAll();
    $pageTitle = 'Личный кабинет — Beauty Home';
}

$activePage = 'cabinet';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title"><?= $isMaster ? 'Записи к мастеру' : 'Мои записи' ?></h1>

    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <?php if ($isMaster): ?>
                        <th>Клиент</th>
                    <?php else: ?>
                        <th>Мастер</th>
                    <?php endif; ?>
                    <th>Услуга</th>
                    <th>Дата</th>
                    <th>Адрес</th>
                    <th>Статус</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($bookings): ?>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= e($isMaster ? $booking['client_name'] : $booking['master_name']) ?></td>
                            <td><?= e($booking['service_name']) ?></td>
                            <td><?= e(formatDateTime($booking['date'])) ?></td>
                            <td><?= e($booking['address']) ?></td>
                            <td><?= e($booking['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="empty-message">
                            <?php if ($isMaster): ?>
                                Записей пока нет.
                            <?php else: ?>
                                У вас пока нет записей. <a href="<?= BASE_URL ?>/booking.php">Записаться онлайн</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if (!$isMaster): ?>
        <p class="section-more"><a href="<?= BASE_URL ?>/booking.php" class="btn">Новая запись</a></p>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
