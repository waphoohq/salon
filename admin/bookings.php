<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/config.php';
requireAdmin();

$db = getDb();
$search = trim($_GET['search'] ?? '');
$action = $_GET['action'] ?? 'list';
$id = (int) ($_GET['id'] ?? 0);
$errors = [];

$clients = $db->query('SELECT id, username FROM users ORDER BY username')->fetchAll();
$masters = $db->query('SELECT id, name FROM masters ORDER BY name')->fetchAll();
$services = $db->query('SELECT id, name FROM services ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'delete') {
        $stmt = $db->prepare('DELETE FROM bookings WHERE id = ?');
        $stmt->execute([(int) $_POST['id']]);
        setFlash('success', 'Запись удалена.');
        redirect('/admin/bookings.php');
    }

    $data = [
        'client_id' => (int) ($_POST['client_id'] ?? 0),
        'master_id' => (int) ($_POST['master_id'] ?? 0),
        'service_id' => (int) ($_POST['service_id'] ?? 0),
        'date' => trim($_POST['date'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
        'status' => trim($_POST['status'] ?? 'pending'),
    ];

    if ($data['client_id'] <= 0 || $data['master_id'] <= 0 || $data['service_id'] <= 0) {
        $errors[] = 'Заполните все связи.';
    }
    if ($data['date'] === '' || $data['address'] === '') {
        $errors[] = 'Укажите дату и адрес.';
    }

    if (!$errors) {
        $dateValue = str_replace('T', ' ', $data['date']);
        if (strlen($dateValue) === 16) {
            $dateValue .= ':00';
        }

        if ($postAction === 'create') {
            $stmt = $db->prepare(
                'INSERT INTO bookings (client_id, master_id, service_id, date, address, status) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $data['client_id'], $data['master_id'], $data['service_id'],
                $dateValue, $data['address'], $data['status'],
            ]);
            setFlash('success', 'Запись создана.');
            redirect('/admin/bookings.php');
        } elseif ($postAction === 'update') {
            $stmt = $db->prepare(
                'UPDATE bookings SET client_id=?, master_id=?, service_id=?, date=?, address=?, status=? WHERE id=?'
            );
            $stmt->execute([
                $data['client_id'], $data['master_id'], $data['service_id'],
                $dateValue, $data['address'], $data['status'], (int) $_POST['id'],
            ]);
            setFlash('success', 'Запись обновлена.');
            redirect('/admin/bookings.php');
        }
    }
}

$item = null;
if ($action === 'edit' && $id > 0) {
    $stmt = $db->prepare('SELECT * FROM bookings WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if ($item) {
        $item['date'] = (new DateTime($item['date']))->format('Y-m-d\TH:i');
    }
}

$sql = 'SELECT b.*, u.username AS client_name, m.name AS master_name, s.name AS service_name
        FROM bookings b
        JOIN users u ON u.id = b.client_id
        JOIN masters m ON m.id = b.master_id
        JOIN services s ON s.id = b.service_id
        WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (u.username LIKE ? OR m.name LIKE ? OR s.name LIKE ? OR b.address LIKE ? OR b.status LIKE ?)';
    $like = "%$search%";
    $params = array_fill(0, 5, $like);
}
$sql .= ' ORDER BY b.created_at DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$adminTitle = 'Записи';
$adminPage = 'bookings';
require dirname(__DIR__) . '/includes/admin_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Записи (bookings)</h1>
    <a href="<?= BASE_URL ?>/admin/bookings.php?action=create" class="btn btn-primary">Добавить</a>
</div>

<form class="admin-search mb-3" method="get">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Поиск..." value="<?= e($search) ?>">
        <button class="btn btn-outline-secondary" type="submit">Найти</button>
    </div>
</form>

<?php if ($action === 'create' || ($action === 'edit' && $item)): ?>
    <div class="card mb-4">
        <div class="card-header"><?= $action === 'create' ? 'Новая запись' : 'Редактирование #' . $id ?></div>
        <div class="card-body">
            <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
            <form method="post">
                <input type="hidden" name="action" value="<?= $action === 'create' ? 'create' : 'update' ?>">
                <?php if ($item): ?><input type="hidden" name="id" value="<?= (int) $item['id'] ?>"><?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Клиент</label>
                        <select class="form-select" name="client_id" required>
                            <option value="">— выберите —</option>
                            <?php foreach ($clients as $c): ?>
                                <option value="<?= (int) $c['id'] ?>"
                                    <?= (int) ($item['client_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>>
                                    <?= e($c['username']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Мастер</label>
                        <select class="form-select" name="master_id" required>
                            <option value="">— выберите —</option>
                            <?php foreach ($masters as $m): ?>
                                <option value="<?= (int) $m['id'] ?>"
                                    <?= (int) ($item['master_id'] ?? 0) === (int) $m['id'] ? 'selected' : '' ?>>
                                    <?= e($m['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <label class="form-label">Дата и время</label>
                        <input class="form-control" type="datetime-local" name="date" required
                               value="<?= e($item['date'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Статус</label>
                        <input class="form-control" name="status" value="<?= e($item['status'] ?? 'pending') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Адрес</label>
                        <input class="form-control" name="address" required value="<?= e($item['address'] ?? '') ?>">
                    </div>
                </div>
                <div class="mt-3">
                    <button class="btn btn-success" type="submit">Сохранить</button>
                    <a class="btn btn-secondary" href="<?= BASE_URL ?>/admin/bookings.php">Отмена</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="admin-table-wrap">
    <table class="table table-striped table-bordered">
        <thead>
            <tr><th>ID</th><th>Клиент</th><th>Мастер</th><th>Услуга</th><th>Дата</th><th>Адрес</th><th>Статус</th><th></th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= e($row['client_name']) ?></td>
                    <td><?= e($row['master_name']) ?></td>
                    <td><?= e($row['service_name']) ?></td>
                    <td><?= e(formatDateTime($row['date'])) ?></td>
                    <td><?= e($row['address']) ?></td>
                    <td><?= e($row['status']) ?></td>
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
