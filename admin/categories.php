<?php
declare(strict_types=1);
/**
 * Django Profile → profiles
 * В структуре проекта: categories.php (профили пользователей)
 */
require_once dirname(__DIR__) . '/config/config.php';
requireAdmin();

$db = getDb();
$search = trim($_GET['search'] ?? '');
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);
$errors = [];

$users = $db->query('SELECT id, username FROM users ORDER BY username')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'delete') {
        $stmt = $db->prepare('DELETE FROM profiles WHERE id = ?');
        $stmt->execute([(int) $_POST['id']]);
        setFlash('success', 'Профиль удалён.');
        redirect('/admin/categories.php');
    }

    $data = [
        'user_id' => (int) ($_POST['user_id'] ?? 0),
        'phone_number' => trim($_POST['phone_number'] ?? ''),
        'district' => trim($_POST['district'] ?? ''),
        'role' => $_POST['role'] ?? 'client',
    ];

    if ($data['user_id'] <= 0) {
        $errors[] = 'Выберите пользователя.';
    }
    if ($data['district'] === '') {
        $errors[] = 'Укажите район.';
    }
    if (!in_array($data['role'], ['client', 'master'], true)) {
        $errors[] = 'Некорректная роль.';
    }
    if (!validatePhone($data['phone_number'])) {
        $errors[] = 'Телефон в формате +79991234567';
    }

    if (!$errors) {
        if ($postAction === 'create') {
            $stmt = $db->prepare(
                'INSERT INTO profiles (user_id, phone_number, district, role) VALUES (?, ?, ?, ?)'
            );
            try {
                $stmt->execute([$data['user_id'], $data['phone_number'], $data['district'], $data['role']]);
                setFlash('success', 'Профиль создан.');
                redirect('/admin/categories.php');
            } catch (PDOException) {
                $errors[] = 'У пользователя уже есть профиль.';
            }
        } elseif ($postAction === 'update') {
            $stmt = $db->prepare(
                'UPDATE profiles SET user_id=?, phone_number=?, district=?, role=? WHERE id=?'
            );
            $stmt->execute([
                $data['user_id'], $data['phone_number'], $data['district'], $data['role'],
                (int) $_POST['id'],
            ]);
            setFlash('success', 'Профиль обновлён.');
            redirect('/admin/categories.php');
        }
    }
}

$item = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare('SELECT * FROM profiles WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}

$sql = 'SELECT p.*, u.username FROM profiles p JOIN users u ON u.id = p.user_id WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (u.username LIKE ? OR p.district LIKE ? OR p.phone_number LIKE ? OR p.role LIKE ?)';
    $like = "%$search%";
    $params = array_fill(0, 4, $like);
}
$sql .= ' ORDER BY p.id DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$adminTitle = 'Профили';
$adminPage = 'categories';
require dirname(__DIR__) . '/includes/admin_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Профили (profiles)</h1>
    <a href="<?= BASE_URL ?>/admin/categories.php?action=create" class="btn btn-primary">Добавить</a>
</div>

<form class="admin-search mb-3" method="get">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Поиск..." value="<?= e($search) ?>">
        <button class="btn btn-outline-secondary" type="submit">Найти</button>
    </div>
</form>

<?php if ($action === 'create' || ($action === 'edit' && $item)): ?>
    <div class="card mb-4">
        <div class="card-header"><?= $action === 'create' ? 'Новый профиль' : 'Редактирование #' . $id ?></div>
        <div class="card-body">
            <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="<?= $action === 'create' ? 'create' : 'update' ?>">
                <?php if ($item): ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Пользователь</label>
                        <select class="form-select" name="user_id" required>
                            <option value="">— выберите —</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int) $u['id'] ?>"
                                    <?= (int) ($item['user_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>>
                                    <?= e($u['username']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Телефон</label>
                        <input class="form-control" name="phone_number" value="<?= e($item['phone_number'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Район</label>
                        <input class="form-control" name="district" required value="<?= e($item['district'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Роль</label>
                        <select class="form-select" name="role">
                            <option value="client" <?= ($item['role'] ?? '') === 'client' ? 'selected' : '' ?>>Клиент</option>
                            <option value="master" <?= ($item['role'] ?? '') === 'master' ? 'selected' : '' ?>>Мастер</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" type="submit">Сохранить</button>
                    <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/categories.php">Отмена</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="admin-table-wrap">
    <table class="table table-striped table-bordered">
        <thead>
            <tr><th>ID</th><th>Пользователь</th><th>Телефон</th><th>Район</th><th>Роль</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= e($row['username']) ?></td>
                    <td><?= e($row['phone_number']) ?></td>
                    <td><?= e($row['district']) ?></td>
                    <td><?= e($row['role']) ?></td>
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
