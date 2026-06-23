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
        $deleteId = (int) $_POST['id'];
        $stmt = $db->prepare('SELECT image FROM masters WHERE id = ?');
        $stmt->execute([$deleteId]);
        $old = $stmt->fetch();
        if ($old) {
            deleteMasterImage($old['image']);
        }
        $stmt = $db->prepare('DELETE FROM masters WHERE id = ?');
        $stmt->execute([$deleteId]);
        setFlash('success', 'Мастер удалён.');
        redirect('/admin/masters.php');
    }

    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'specialization' => trim($_POST['specialization'] ?? ''),
        'experience' => (int) ($_POST['experience'] ?? 0),
        'description' => trim($_POST['description'] ?? ''),
        'user_id' => (int) ($_POST['user_id'] ?? 0),
    ];

    if ($data['name'] === '') {
        $errors[] = 'Укажите имя мастера.';
    }
    if ($data['specialization'] === '') {
        $errors[] = 'Укажите специализацию.';
    }
    if ($data['user_id'] <= 0) {
        $errors[] = 'Выберите пользователя.';
    }

    $imageName = null;
    if (isset($_FILES['image'])) {
        $imageName = uploadMasterImage($_FILES['image']);
    }

    if (!$errors) {
        if ($postAction === 'create') {
            $stmt = $db->prepare(
                'INSERT INTO masters (name, specialization, experience, description, image, user_id)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            try {
                $stmt->execute([
                    $data['name'], $data['specialization'], $data['experience'],
                    $data['description'], $imageName ?? '', $data['user_id'],
                ]);
                setFlash('success', 'Мастер создан.');
                redirect('/admin/masters.php');
            } catch (PDOException) {
                $errors[] = 'Этот пользователь уже привязан к другому мастеру.';
                if ($imageName) {
                    deleteMasterImage($imageName);
                }
            }
        } elseif ($postAction === 'update') {
            $updateId = (int) $_POST['id'];
            if ($imageName) {
                $stmt = $db->prepare('SELECT image FROM masters WHERE id = ?');
                $stmt->execute([$updateId]);
                $old = $stmt->fetch();
                if ($old) {
                    deleteMasterImage($old['image']);
                }
                $stmt = $db->prepare(
                    'UPDATE masters SET name=?, specialization=?, experience=?, description=?, image=?, user_id=? WHERE id=?'
                );
                $stmt->execute([
                    $data['name'], $data['specialization'], $data['experience'],
                    $data['description'], $imageName, $data['user_id'], $updateId,
                ]);
            } else {
                $stmt = $db->prepare(
                    'UPDATE masters SET name=?, specialization=?, experience=?, description=?, user_id=? WHERE id=?'
                );
                $stmt->execute([
                    $data['name'], $data['specialization'], $data['experience'],
                    $data['description'], $data['user_id'], $updateId,
                ]);
            }
            setFlash('success', 'Мастер обновлён.');
            redirect('/admin/masters.php');
        }
    }
}

$item = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare('SELECT * FROM masters WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}

$userSql = 'SELECT u.id, u.username FROM users u
            LEFT JOIN masters m ON m.user_id = u.id
            WHERE m.id IS NULL';
$userParams = [];
if ($item) {
    $userSql .= ' OR u.id = ?';
    $userParams[] = $item['user_id'];
}
$userSql .= ' ORDER BY u.username';
$stmt = $db->prepare($userSql);
$stmt->execute($userParams);
$users = $stmt->fetchAll();

$sql = 'SELECT m.*, u.username FROM masters m JOIN users u ON u.id = m.user_id WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (m.name LIKE ? OR m.specialization LIKE ? OR u.username LIKE ?)';
    $like = "%$search%";
    $params = [$like, $like, $like];
}
$sql .= ' ORDER BY m.name';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$adminTitle = 'Мастера';
$adminPage = 'masters';
require dirname(__DIR__) . '/includes/admin_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Мастера (masters)</h1>
    <a href="<?= BASE_URL ?>/admin/masters.php?action=create" class="btn btn-primary">Добавить</a>
</div>

<form class="admin-search mb-3" method="get">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Поиск..." value="<?= e($search) ?>">
        <button class="btn btn-outline-secondary" type="submit">Найти</button>
    </div>
</form>

<?php if ($action === 'create' || ($action === 'edit' && $item)): ?>
    <div class="card mb-4">
        <div class="card-header"><?= $action === 'create' ? 'Новый мастер' : 'Редактирование #' . $id ?></div>
        <div class="card-body">
            <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?= $action === 'create' ? 'create' : 'update' ?>">
                <?php if ($item): ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Имя</label>
                        <input class="form-control" name="name" required value="<?= e($item['name'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Специализация</label>
                        <input class="form-control" name="specialization" required value="<?= e($item['specialization'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Стаж (лет)</label>
                        <input class="form-control" type="number" name="experience" min="0" required
                               value="<?= e((string) ($item['experience'] ?? '0')) ?>">
                    </div>
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <label class="form-label">Фото</label>
                        <input class="form-control" type="file" name="image" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Описание</label>
                        <textarea class="form-control" name="description" rows="4" required><?= e($item['description'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" type="submit">Сохранить</button>
                    <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/masters.php">Отмена</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="admin-table-wrap">
    <table class="table table-striped table-bordered">
        <thead>
            <tr><th>ID</th><th>Имя</th><th>Специализация</th><th>Опыт</th><th>User</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= e($row['name']) ?></td>
                    <td><?= e($row['specialization']) ?></td>
                    <td><?= (int) $row['experience'] ?></td>
                    <td><?= e($row['username']) ?></td>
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
