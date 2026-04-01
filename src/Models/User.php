<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public static function findByGoogleId(string $googleId): array|false
    {
        return Database::fetchOne(
            'SELECT * FROM users WHERE google_id = ?',
            [$googleId]
        );
    }

    public static function findByEmail(string $email): array|false
    {
        return Database::fetchOne(
            'SELECT * FROM users WHERE email = ?',
            [$email]
        );
    }

    public static function upsert(array $data): array
    {
        $existing = self::findByGoogleId($data['google_id']);

        if ($existing) {
            Database::execute(
                'UPDATE users SET name = ?, picture = ?, is_admin = ?, last_login = CURRENT_TIMESTAMP WHERE google_id = ?',
                [$data['name'], $data['picture'], $data['is_admin'] ? 1 : 0, $data['google_id']]
            );
            return self::findByGoogleId($data['google_id']);
        }

        $id = Database::insert(
            'INSERT INTO users (google_id, email, name, picture, is_admin, last_login) VALUES (?, ?, ?, ?, ?, CURRENT_TIMESTAMP)',
            [$data['google_id'], $data['email'], $data['name'], $data['picture'], $data['is_admin'] ? 1 : 0]
        );

        return Database::fetchOne('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function all(): array
    {
        return Database::fetchAll('SELECT * FROM users ORDER BY created_at DESC');
    }
}
