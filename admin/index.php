<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/config.php';
requireAdmin();

$db = getDb();

$stats = [
    'users' => (int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'profiles' => (int) $db->query('SELECT COUNT(*) FROM profiles')->fetchColumn(),
    'masters' => (int) $db->query('SELECT COUNT(*) FROM masters')->fetchColumn(),
    'services' => (int) $db->query('SELECT COUNT(*) FROM services')->fetchColumn(),
    'bookings' => (int) $db->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'reviews' => (int) $db->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
];

$adminTitle = 'Панель управления';
$adminPage = 'index';
require dirname(__DIR__) . '/includes/admin_header.php';
?>

<h1 class="h3 mb-4">Панель управления Beauty Home</h1>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['users', 'Пользователи', '/admin/users.php'],
        ['profiles', 'Профили', '/admin/categories.php'],
        ['masters', 'Мастера', '/admin/masters.php'],
        ['services', 'Услуги', '/admin/services.php'],
        ['reviews', 'Отзывы', '/admin/ads.php'],
        ['bookings', 'Записи', '/admin/bookings.php'],
    ];
    foreach ($cards as [$key, $label, $url]):
    ?>
        <div class="col-md-4 col-lg-2">
            <div class="card card-stat h-100">
                <div class="card-body text-center">
                    <h2 class="h4"><?= $stats[$key] ?></h2>
                    <p class="mb-2"><?= e($label) ?></p>
                    <a href="<?= BASE_URL . $url ?>" class="btn btn-sm btn-outline-primary">Открыть</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">Соответствие Django → MySQL</div>
    <div class="card-body">
        <table class="table table-sm">
            <thead><tr><th>Django модель</th><th>MySQL таблица</th><th>Админ-страница</th></tr></thead>
            <tbody>
                <tr><td>auth.User</td><td>users</td><td>users.php</td></tr>
                <tr><td>Profile</td><td>profiles</td><td>categories.php</td></tr>
                <tr><td>Master</td><td>masters</td><td>masters.php</td></tr>
                <tr><td>Service</td><td>services</td><td>services.php</td></tr>
                <tr><td>Review</td><td>reviews</td><td>ads.php</td></tr>
                <tr><td>Booking</td><td>bookings</td><td>bookings.php</td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php require dirname(__DIR__) . '/includes/admin_footer.php'; ?>
