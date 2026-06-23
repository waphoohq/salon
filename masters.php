<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$db = getDb();
$specialization = trim($_GET['specialization'] ?? '');

$sql = 'SELECT * FROM masters';
$params = [];
if ($specialization !== '') {
    $sql .= ' WHERE specialization = ?';
    $params[] = $specialization;
}
$sql .= ' ORDER BY name';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$masters = $stmt->fetchAll();

$specializations = $db->query(
    'SELECT DISTINCT specialization FROM masters ORDER BY specialization'
)->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Мастера — Beauty Home';
$activePage = 'masters';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Мастера</h1>

    <form class="filter-form" method="get" action="<?= BASE_URL ?>/masters.php">
        <div>
            <label for="specialization">Специализация</label>
            <select name="specialization" id="specialization">
                <option value="">Все специализации</option>
                <?php foreach ($specializations as $spec): ?>
                    <option value="<?= e($spec) ?>" <?= $specialization === $spec ? 'selected' : '' ?>>
                        <?= e($spec) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">Показать</button>
        <?php if ($specialization !== ''): ?>
            <a href="<?= BASE_URL ?>/masters.php" class="btn" style="background: var(--white); color: var(--pink); border: 1px solid var(--pink-light);">Сбросить</a>
        <?php endif; ?>
    </form>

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
            <p class="empty-message">Мастера с выбранной специализацией не найдены.</p>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
