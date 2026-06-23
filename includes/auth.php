<?php
declare(strict_types=1);

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    static $user = null;
    if ($user !== null) {
        return $user;
    }

    $stmt = getDb()->prepare(
        'SELECT u.*, p.phone_number, p.district, p.role
         FROM users u
         LEFT JOIN profiles p ON p.user_id = u.id
         WHERE u.id = ? AND u.is_active = 1'
    );
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch() ?: null;

    if (!$user) {
        logoutUser();
        return null;
    }

    return $user;
}

function loginUser(int $userId): void
{
    $_SESSION['user_id'] = $userId;
}

function logoutUser(): void
{
    unset($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('warning', 'Для доступа необходимо войти в систему.');
        redirect('/login.php');
    }
}

function requireAdmin(): void
{
    requireLogin();
    $user = currentUser();
    if (!$user || !(int) $user['is_staff']) {
        setFlash('danger', 'Доступ запрещён.');
        redirect('/index.php');
    }
}

function authenticateUser(string $username, string $password): ?array
{
    $stmt = getDb()->prepare(
        'SELECT * FROM users WHERE username = ? AND is_active = 1 LIMIT 1'
    );
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }

    return null;
}

function registerUser(array $data): array
{
    $errors = [];

    if ($data['username'] === '') {
        $errors[] = 'Укажите имя пользователя.';
    }
    if ($data['email'] === '') {
        $errors[] = 'Email обязателен.';
    }
    if ($data['district'] === '') {
        $errors[] = 'Укажите район.';
    }
    if ($data['password'] === '' || $data['password2'] === '') {
        $errors[] = 'Заполните оба поля пароля.';
    } elseif ($data['password'] !== $data['password2']) {
        $errors[] = 'Пароли не совпадают.';
    } elseif (strlen($data['password']) < 8) {
        $errors[] = 'Пароль должен содержать минимум 8 символов.';
    }
    if (!validatePhone($data['phone_number'])) {
        $errors[] = 'Введите номер в формате +79991234567';
    }

    $db = getDb();

    $stmt = $db->prepare('SELECT id FROM users WHERE username = ?');
    $stmt->execute([$data['username']]);
    if ($stmt->fetch()) {
        $errors[] = 'Это имя пользователя уже занято.';
    }

    $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$data['email']]);
    if ($stmt->fetch()) {
        $errors[] = 'Этот email уже используется.';
    }

    if ($errors) {
        return ['success' => false, 'errors' => $errors];
    }

    $db->beginTransaction();
    try {
        $stmt = $db->prepare(
            'INSERT INTO users (username, email, password) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
        ]);
        $userId = (int) $db->lastInsertId();

        $stmt = $db->prepare(
            'INSERT INTO profiles (user_id, phone_number, district, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $data['phone_number'] ?? '',
            $data['district'],
            'client',
        ]);

        $db->commit();
        return ['success' => true, 'user_id' => $userId];
    } catch (Throwable $e) {
        $db->rollBack();
        return ['success' => false, 'errors' => ['Ошибка регистрации. Попробуйте позже.']];
    }
}
