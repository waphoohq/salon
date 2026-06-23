<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$db = getDb();
$errors = [];
$form = ['name' => '', 'service_id' => '', 'opinon' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim($_POST['name'] ?? '');
    $form['service_id'] = (int) ($_POST['service_id'] ?? 0);
    $form['opinon'] = trim($_POST['opinon'] ?? '');

    if ($form['name'] === '') {
        $errors[] = 'Укажите ваше имя.';
    }
    if ($form['service_id'] <= 0) {
        $errors[] = 'Выберите услугу.';
    }
    if ($form['opinon'] === '') {
        $errors[] = 'Напишите текст отзыва.';
    }

    if (!$errors) {
        $stmt = $db->prepare('INSERT INTO reviews (name, service_id, opinon) VALUES (?, ?, ?)');
        $stmt->execute([$form['name'], $form['service_id'], $form['opinon']]);
        setFlash('success', 'Спасибо за отзыв!');
        redirect('/reviews.php');
    }
}

$reviews = $db->query(
    'SELECT r.*, s.name AS service_name
     FROM reviews r
     JOIN services s ON s.id = r.service_id
     ORDER BY r.id DESC'
)->fetchAll();

$services = $db->query('SELECT id, name FROM services ORDER BY name')->fetchAll();

$pageTitle = 'Отзывы — Beauty Home';
$activePage = 'reviews';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Отзывы наших любимых клиенток</h1>

    <div class="reviews-grid">
        <?php if ($reviews): ?>
            <?php foreach ($reviews as $review): ?>
                <article class="review-card">
                    <p class="review-card__author"><?= e($review['name']) ?> (услуга: <?= e($review['service_name']) ?>)</p>
                    <p class="review-card__text"><?= e($review['opinon']) ?></p>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-message">Отзывов пока нет.</p>
        <?php endif; ?>
    </div>

    <div class="form-card">
        <h2 class="form-card__title">Оставьте свой отзыв</h2>
        <?php if ($errors): ?>
            <ul class="errorlist">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post" action="<?= BASE_URL ?>/reviews.php">
            <p>
                <label for="name">Ваше имя</label>
                <input type="text" id="name" name="name" value="<?= e($form['name']) ?>" required maxlength="255">
            </p>
            <p>
                <label for="service_id">Услуга</label>
                <select id="service_id" name="service_id" required>
                    <option value="">— выберите —</option>
                    <?php foreach ($services as $service): ?>
                        <option value="<?= (int) $service['id'] ?>" <?= (int) $form['service_id'] === (int) $service['id'] ? 'selected' : '' ?>>
                            <?= e($service['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="opinon">Ваш текст</label>
                <textarea id="opinon" name="opinon" rows="4" required><?= e($form['opinon']) ?></textarea>
            </p>
            <button type="submit" class="btn">Оставить отзыв</button>
        </form>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
