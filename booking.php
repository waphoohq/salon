<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

if (!isLoggedIn()) {
    $pageTitle = 'Запись онлайн — Beauty Home';
    $activePage = 'booking';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="container">
        <div class="alert">
            <p>Для записи необходимо <a href="<?= BASE_URL ?>/login.php">войти</a> в личный кабинет или
                <a href="<?= BASE_URL ?>/register.php">зарегистрироваться</a>.</p>
        </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$db = getDb();
$errors = [];
$form = [
    'service_id' => '',
    'master_id' => '',
    'date' => '',
    'address' => '',
];

$masters = $db->query('SELECT id, name, specialization FROM masters ORDER BY name')->fetchAll();
$services = $db->query('SELECT id, name, price FROM services ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['service_id'] = (int) ($_POST['service_id'] ?? 0);
    $form['master_id'] = (int) ($_POST['master_id'] ?? 0);
    $form['date'] = trim($_POST['date'] ?? '');
    $form['address'] = trim($_POST['address'] ?? '');

    if ($form['service_id'] <= 0) {
        $errors[] = 'Выберите услугу.';
    }
    if ($form['master_id'] <= 0) {
        $errors[] = 'Выберите мастера.';
    }
    if ($form['date'] === '') {
        $errors[] = 'Укажите дату и время.';
    }
    if ($form['address'] === '') {
        $errors[] = 'Укажите адрес для выезда.';
    }

    if (!$errors) {
        $stmt = $db->prepare(
            'INSERT INTO bookings (client_id, master_id, service_id, date, address, status)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $_SESSION['user_id'],
            $form['master_id'],
            $form['service_id'],
            str_replace('T', ' ', $form['date']) . ':00',
            $form['address'],
            'pending',
        ]);
        setFlash('success', 'Запись успешно создана!');
        redirect('/cabinet.php');
    }
}

$pageTitle = 'Запись онлайн — Beauty Home';
$activePage = 'booking';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="form-card">
        <h1 class="form-card__title">Экспресс-запись на выезд</h1>
        <?php if ($errors): ?>
            <ul class="errorlist">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post" action="<?= BASE_URL ?>/booking.php">
            <p>
                <label for="service_id">Выберите необходимую услугу</label>
                <select id="service_id" name="service_id" required>
                    <option value="">— выберите —</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= (int) $service['id'] ?>" <?= (int) $form['service_id'] === (int) $service['id'] ? 'selected' : '' ?>>
                            <?= e($service['name']) ?> — <?= e(formatPrice($service['price'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="master_id">Выберите бьюти-мастера</label>
                <select id="master_id" name="master_id" required>
                    <option value="">— выберите —</option>
                    <?php foreach ($masters as $master): ?>
                        <option value="<?= (int) $master['id'] ?>" <?= (int) $form['master_id'] === (int) $master['id'] ? 'selected' : '' ?>>
                            <?= e($master['name']) ?> (<?= e($master['specialization']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="date">Укажите дату и удобное время</label>
                <input type="datetime-local" id="date" name="date" value="<?= e($form['date']) ?>" required>
            </p>
            <p>
                <label for="address">Адрес для выезда мастера</label>
                <input type="text" id="address" name="address" value="<?= e($form['address']) ?>"
                       placeholder="Улица, дом, квартира" maxlength="255" required>
            </p>
            <button type="submit" class="btn">Подтвердить запись</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
