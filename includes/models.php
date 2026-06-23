<?php
declare(strict_types=1);

/**
 * Простые PHP-классы-модели (обёртки над PDO).
 * Соответствуют таблицам MySQL, мигрированным из Django.
 */

class UserModel
{
    public static function findByUsername(string $username): ?array
    {
        $stmt = getDb()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        return $stmt->fetch() ?: null;
    }
}

class ProfileModel
{
    public static function findByUserId(int $userId): ?array
    {
        $stmt = getDb()->prepare('SELECT * FROM profiles WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }
}

class MasterModel
{
    public static function allOrdered(): array
    {
        return getDb()->query('SELECT * FROM masters ORDER BY name')->fetchAll();
    }

    public static function filterBySpecialization(string $spec): array
    {
        $stmt = getDb()->prepare('SELECT * FROM masters WHERE specialization = ? ORDER BY name');
        $stmt->execute([$spec]);
        return $stmt->fetchAll();
    }
}

class ServiceModel
{
    public static function allOrdered(): array
    {
        return getDb()->query('SELECT * FROM services ORDER BY name')->fetchAll();
    }
}

class BookingModel
{
    public static function create(int $clientId, int $masterId, int $serviceId, string $date, string $address): bool
    {
        $stmt = getDb()->prepare(
            'INSERT INTO bookings (client_id, master_id, service_id, date, address, status) VALUES (?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([$clientId, $masterId, $serviceId, $date, $address, 'pending']);
    }
}

class ReviewModel
{
    public static function create(string $name, int $serviceId, string $opinon): bool
    {
        $stmt = getDb()->prepare('INSERT INTO reviews (name, service_id, opinon) VALUES (?, ?, ?)');
        return $stmt->execute([$name, $serviceId, $opinon]);
    }
}
