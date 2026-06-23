<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/config.php';
requireAdmin();

$db = getDb();
$search = trim($_GET['search'] ?? '');
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'delete') {
        $stmt = $db->prepare('DELETE FROM services WHERE id = ?');
        $stmt->execute([(int) $_POST['id']]);
        setFlash('success', 'Услуга удалена.');
        redirect('/admin/services.php');
    }

    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'price' => trim($_POST['price'] ?? ''),
    ];

    if ($data['name'] === '') {
        $errors[] = 'Укажите название услуги.';
    }
    if (!is_numeric($data['price']) || (float) $data['price'] < 0) {
        $errors[] = 'Укажите корректную цену.';
    }

    if (!$errors) {
        if ($postAction === 'create') {
            $stmt = $db->prepare('INSERT INTO services (name, price) VALUES (?, ?)');
            $stmt->execute([$data['name'], $data['price']]);
            setFlash('success', 'Услуга создана.');
            redirect('/admin/services.php');
        } elseif ($postAction === 'update') {
            $stmt = $db->prepare('UPDATE services SET name=?, price=? WHERE id=?');
            $stmt->execute([$data['name'], $data['price'], (int) $_POST['id']]);
            setFlash('success', 'Услуга обновлена.');
            redirect('/admin/services.php');
        }
    }
}

$item = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare('SELECT * FROM services WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}

$sql = 'SELECT * FROM services WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND name LIKE ?';
    $params[] = "%$search%";
}
$sql .= ' ORDER BY name';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$adminTitle = 'Услуги';
$adminPage = 'services';
require dirname(__DIR__) . '/includes/admin_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Услуги (services)</h1>
    <a href="<?= BASE_URL ?>/admin/services.php?action=create" class="btn btn-primary">Добавить</a>
</div>

<form class="admin-search mb-3" method="get">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Поиск..." value="<?= e($search) ?>">
        <button class="btn btn-outline-secondary" type="submit">Найти</button>
    </div>
</form>

<?php if ($action === 'create' || ($action === 'edit' && $item)): ?>
    <div class="card mb-4">
        <div class="card-header"><?= $action === 'create' ? 'Новая услуга' : 'Редактирование #' . $id ?></div>
        <div class="card-body">
            <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="<?= $action === 'create' ? 'create' : 'update' ?>">
                <?php if ($item): ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Название</label>
                        <input class="form-control" name="name" required value="<?= e($item['name'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Цена (₽)</label>
                        <input class="form-control" type="number" step="0.01" min="0" name="price" required
                               value="<?= e((string) ($item['price'] ?? '')) ?>">
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" type="submit">Сохранить</button>
                    <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/services.php">Отмена</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="admin-table-wrap">
    <table class="table table-striped table-bordered">
        <thead><tr><th>ID</th><th>Название</th><th>Цена</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= e($row['name']) ?></td>
                    <td><?= e(formatPrice($row['price'])) ?></td>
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
