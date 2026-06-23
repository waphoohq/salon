<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$errors = [];
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = authenticateUser($username, $password);
    if ($user) {
        loginUser((int) $user['id']);
        redirect('/cabinet.php');
    }
    $errors[] = 'Неверное имя пользователя или пароль.';
}

$pageTitle = 'Вход — Beauty Home';
$activePage = 'login';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="form-card">
        <h1 class="form-card__title">Вход в личный кабинет</h1>
        <?php if ($errors): ?>
            <ul class="errorlist">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post" action="<?= BASE_URL ?>/login.php">
            <p>
                <label for="username">Имя пользователя</label>
                <input type="text" id="username" name="username" value="<?= e($username) ?>" required autofocus>
            </p>
            <p>
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </p>
            <button type="submit" class="btn">Войти</button>
        </form>
        <p class="auth-links">Нет аккаунта? <a href="<?= BASE_URL ?>/register.php">Зарегистрироваться</a></p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
