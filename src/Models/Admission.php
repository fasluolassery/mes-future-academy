<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Admission
{
    public static function create(array $data): int
    {
        return (int) Database::insert(
            'INSERT INTO admissions (student_name, parent_name, email, phone, class_applying, message)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['student_name'],
                $data['parent_name'],
                $data['email'],
                $data['phone'],
                $data['class_applying'],
                $data['message'] ?? '',
            ]
        );
    }

    public static function all(): array
    {
        return Database::fetchAll(
            'SELECT * FROM admissions ORDER BY created_at DESC'
        );
    }

    public static function findById(int $id): array|false
    {
        return Database::fetchOne('SELECT * FROM admissions WHERE id = ?', [$id]);
    }

    public static function updateStatus(int $id, string $status): void
    {
        Database::execute(
            'UPDATE admissions SET status = ? WHERE id = ?',
            [$status, $id]
        );
    }

    public static function countByStatus(string $status): int
    {
        $row = Database::fetchOne(
            'SELECT COUNT(*) AS cnt FROM admissions WHERE status = ?',
            [$status]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    public static function createDemoSession(array $data): int
    {
        return (int) Database::insert(
            'INSERT INTO demo_sessions (name, email, phone, class_grade, preferred_date)
             VALUES (?, ?, ?, ?, ?)',
            [
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['class_grade'],
                $data['preferred_date'] ?? null,
            ]
        );
    }
}
