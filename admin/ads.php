<?php
declare(strict_types=1);
/**
 * Django Review → reviews
 * В структуре проекта: ads.php (отзывы)
 */
require_once dirname(__DIR__) . '/config/config.php';
requireAdmin();

$db = getDb();
$search = trim($_GET['search'] ?? '');
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);
$errors = [];

$services = $db->query('SELECT id, name FROM services ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'delete') {
        $stmt = $db->prepare('DELETE FROM reviews WHERE id = ?');
        $stmt->execute([(int) $_POST['id']]);
        setFlash('success', 'Отзыв удалён.');
        redirect('/admin/ads.php');
    }

    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'service_id' => (int) ($_POST['service_id'] ?? 0),
        'opinon' => trim($_POST['opinon'] ?? ''),
    ];

    if ($data['name'] === '') {
        $errors[] = 'Укажите имя.';
    }
    if ($data['service_id'] <= 0) {
        $errors[] = 'Выберите услугу.';
    }
    if ($data['opinon'] === '') {
        $errors[] = 'Укажите текст отзыва.';
    }

    if (!$errors) {
        if ($postAction === 'create') {
            $stmt = $db->prepare('INSERT INTO reviews (name, service_id, opinon) VALUES (?, ?, ?)');
            $stmt->execute([$data['name'], $data['service_id'], $data['opinon']]);
            setFlash('success', 'Отзыв создан.');
            redirect('/admin/ads.php');
        } elseif ($postAction === 'update') {
            $stmt = $db->prepare('UPDATE reviews SET name=?, service_id=?, opinon=? WHERE id=?');
            $stmt->execute([$data['name'], $data['service_id'], $data['opinon'], (int) $_POST['id']]);
            setFlash('success', 'Отзыв обновлён.');
            redirect('/admin/ads.php');
        }
    }
}

$item = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare('SELECT * FROM reviews WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}

$sql = 'SELECT r.*, s.name AS service_name FROM reviews r JOIN services s ON s.id = r.service_id WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (r.name LIKE ? OR r.opinon LIKE ? OR s.name LIKE ?)';
    $like = "%$search%";
    $params = [$like, $like, $like];
}
$sql .= ' ORDER BY r.id DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$adminTitle = 'Отзывы';
$adminPage = 'ads';
require dirname(__DIR__) . '/includes/admin_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Отзывы (reviews)</h1>
    <a href="<?= BASE_URL ?>/admin/ads.php?action=create" class="btn btn-primary">Добавить</a>
</div>

<form class="admin-search mb-3" method="get">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Поиск..." value="<?= e($search) ?>">
        <button class="btn btn-outline-secondary" type="submit">Найти</button>
    </div>
</form>

<?php if ($action === 'create' || ($action === 'edit' && $item)): ?>
    <div class="card mb-4">
        <div class="card-header"><?= $action === 'create' ? 'Новый отзыв' : 'Редактирование #' . $id ?></div>
        <div class="card-body">
            <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="<?= $action === 'create' ? 'create' : 'update' ?>">
                <?php if ($item): ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Имя</label>
                        <input class="form-control" name="name" required value="<?= e($item['name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Услуга</label>
                        <select class="form-select" name="service_id" required>
                            <option value="">— выберите —</option>
                            <?php foreach ($services as $s): ?>
                                <option value="<?= (int) $s['id'] ?>"
                                    <?= (int) ($item['service_id'] ?? 0) === (int) $s['id'] ? 'selected' : '' ?>>
                                    <?= e($s['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Текст отзыва</label>
                        <textarea class="form-control" name="opinon" rows="4" required><?= e($item['opinon'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" type="submit">Сохранить</button>
                    <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/ads.php">Отмена</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="admin-table-wrap">
    <table class="table table-striped table-bordered">
        <thead><tr><th>ID</th><th>Имя</th><th>Услуга</th><th>Текст</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= e($row['name']) ?></td>
                    <td><?= e($row['service_name']) ?></td>
                    <td><?= e(mb_strimwidth($row['opinon'], 0, 80, '...')) ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="?action=edit&id=<?= (int) $row['id'] ?>">Изм.</a>
                        <form method="post" class="d-inline" onsubmit="return confirm('Удалить?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger">Удал.</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require dirname(__DIR__) . '/includes/admin_footer.php'; ?>
