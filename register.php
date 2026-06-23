<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

$errors = [];
$form = [
    'username' => '',
    'email' => '',
    'phone_number' => '',
    'district' => '',
    'password' => '',
    'password2' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = [
        'username' => trim($_POST['username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone_number' => trim($_POST['phone_number'] ?? ''),
        'district' => trim($_POST['district'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'password2' => $_POST['password2'] ?? '',
    ];

    $result = registerUser($form);
    if ($result['success']) {
        loginUser($result['user_id']);
        setFlash('success', 'Регистрация прошла успешно!');
        redirect('/index.php');
    }
    $errors = $result['errors'];
}

$pageTitle = 'Регистрация — Beauty Home';
$activePage = 'register';
require __DIR__ . '/includes/header.php';
?>

<div class="container">
    <div class="form-card">
        <h1 class="form-card__title">Регистрация</h1>
        <?php if ($errors): ?>
            <ul class="errorlist">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post" action="<?= BASE_URL ?>/register.php">
            <p>
                <label for="username">Имя пользователя</label>
                <input type="text" id="username" name="username" value="<?= e($form['username']) ?>" required maxlength="150">
            </p>
            <p>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= e($form['email']) ?>" required>
            </p>
            <p>
                <label for="phone_number">Номер телефона</label>
                <input type="text" id="phone_number" name="phone_number" value="<?= e($form['phone_number']) ?>"
                       placeholder="+79991234567" maxlength="20">
            </p>
            <p>
                <label for="district">Район</label>
                <input type="text" id="district" name="district" value="<?= e($form['district']) ?>" required maxlength="100">
            </p>
            <p>
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required minlength="8">
            </p>
            <p>
                <label for="password2">Подтверждение пароля</label>
                <input type="password" id="password2" name="password2" required minlength="8">
            </p>
            <button type="submit" class="btn">Зарегистрироваться</button>
        </form>
        <p class="auth-links">Уже есть аккаунт? <a href="<?= BASE_URL ?>/login.php">Войти</a></p>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
