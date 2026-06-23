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

    if ($postAction === 'delete' && isset($_POST['id'])) {
        $deleteId = (int) $_POST['id'];
        if ($deleteId !== (int) currentUser()['id']) {
            $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$deleteId]);
            setFlash('success', 'Пользователь удалён.');
        } else {
            setFlash('danger', 'Нельзя удалить текущего пользователя.');
        }
        redirect('/admin/users.php' . ($search ? '?search=' . urlencode($search) : ''));
    }

    $data = [
        'username' => trim($_POST['username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'is_staff' => isset($_POST['is_staff']) ? 1 : 0,
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'password' => $_POST['password'] ?? '',
    ];

    if ($data['username'] === '') {
        $errors[] = 'Укажите имя пользователя.';
    }
    if ($data['email'] === '') {
        $errors[] = 'Укажите email.';
    }

    if (!$errors) {
        if ($postAction === 'create') {
            if ($data['password'] === '') {
                $errors[] = 'Укажите пароль.';
            } else {
                $stmt = $db->prepare(
                    'INSERT INTO users (username, email, password, is_staff, is_active) VALUES (?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $data['username'],
                    $data['email'],
                    password_hash($data['password'], PASSWORD_DEFAULT),
                    $data['is_staff'],
                    $data['is_active'],
                ]);
                setFlash('success', 'Пользователь создан.');
                redirect('/admin/users.php');
            }
        } elseif ($postAction === 'update') {
            $updateId = (int) ($_POST['id'] ?? 0);
            if ($data['password'] !== '') {
                $stmt = $db->prepare(
                    'UPDATE users SET username=?, email=?, password=?, is_staff=?, is_active=? WHERE id=?'
                );
                $stmt->execute([
                    $data['username'], $data['email'],
                    password_hash($data['password'], PASSWORD_DEFAULT),
                    $data['is_staff'], $data['is_active'], $updateId,
                ]);
            } else {
                $stmt = $db->prepare(
                    'UPDATE users SET username=?, email=?, is_staff=?, is_active=? WHERE id=?'
                );
                $stmt->execute([
                    $data['username'], $data['email'],
                    $data['is_staff'], $data['is_active'], $updateId,
                ]);
            }
            setFlash('success', 'Пользователь обновлён.');
            redirect('/admin/users.php');
        }
    }
}

$item = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}

$sql = 'SELECT * FROM users WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (username LIKE ? OR email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= ' ORDER BY id DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$adminTitle = 'Пользователи';
$adminPage = 'users';
require dirname(__DIR__) . '/includes/admin_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Пользователи (users)</h1>
    <a href="<?= BASE_URL ?>/admin/users.php?action=create" class="btn btn-primary">Добавить</a>
</div>

<form class="admin-search mb-3" method="get">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Поиск..." value="<?= e($search) ?>">
        <button class="btn btn-outline-secondary" type="submit">Найти</button>
    </div>
</form>

<?php if ($action === 'create' || ($action === 'edit' && $item)): ?>
    <div class="card mb-4">
        <div class="card-header"><?= $action === 'create' ? 'Новый пользователь' : 'Редактирование #' . $id ?></div>
        <div class="card-body">
            <?php if ($errors): ?>
                <div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="<?= $action === 'create' ? 'create' : 'update' ?>">
                <?php if ($item): ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Username</label>
                        <input class="form-control" name="username" required
                               value="<?= e($item['username'] ?? $_POST['username'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" required
                               value="<?= e($item['email'] ?? $_POST['email'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Пароль <?= $action === 'edit' ? '(оставьте пустым, чтобы не менять)' : '' ?></label>
                        <input class="form-control" type="password" name="password" <?= $action === 'create' ? 'required' : '' ?>>
                    </div>
                    <div class="col-md-6 d-flex align-items-end gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_staff" id="is_staff"
                                <?= ($item['is_staff'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_staff">Администратор</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                <?= ($item['is_active'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">Активен</label>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" type="submit">Сохранить</button>
                    <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/users.php">Отмена</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="admin-table-wrap">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Username</th><th>Email</th><th>Staff</th><th>Active</th><th>Дата</th><th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= e($row['username']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= $row['is_staff'] ? 'Да' : 'Нет' ?></td>
                    <td><?= $row['is_active'] ? 'Да' : 'Нет' ?></td>
                    <td><?= e($row['date_joined']) ?></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="?action=edit&id=<?= (int) $row['id'] ?>">Изм.</a>
                        <?php if ((int) $row['id'] !== (int) currentUser()['id']): ?>
                            <form method="post" class="d-inline" onsubmit="return confirm('Удалить?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger">Удал.</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<p class="text-muted small mt-3">
    SQL: <code>SELECT * FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY id DESC</code>
</p>

<?php require dirname(__DIR__) . '/includes/admin_footer.php'; ?>
