<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Blog
{
    public static function allPublished(int $limit = 10, int $offset = 0): array
    {
        return Database::fetchAll(
            'SELECT b.*, u.name AS author_name, u.picture AS author_picture
             FROM blogs b
             LEFT JOIN users u ON b.author_id = u.id
             WHERE b.status = "published"
             ORDER BY b.published_at DESC
             LIMIT ? OFFSET ?',
            [$limit, $offset]
        );
    }

    public static function countPublished(): int
    {
        $row = Database::fetchOne('SELECT COUNT(*) AS cnt FROM blogs WHERE status = "published"');
        return (int) ($row['cnt'] ?? 0);
    }

    public static function findBySlug(string $slug): array|false
    {
        return Database::fetchOne(
            'SELECT b.*, u.name AS author_name, u.picture AS author_picture
             FROM blogs b
             LEFT JOIN users u ON b.author_id = u.id
             WHERE b.slug = ? AND b.status = "published"',
            [$slug]
        );
    }

    public static function findById(int $id): array|false
    {
        return Database::fetchOne(
            'SELECT b.*, u.name AS author_name
             FROM blogs b
             LEFT JOIN users u ON b.author_id = u.id
             WHERE b.id = ?',
            [$id]
        );
    }

    public static function all(): array
    {
        return Database::fetchAll(
            'SELECT b.*, u.name AS author_name
             FROM blogs b
             LEFT JOIN users u ON b.author_id = u.id
             ORDER BY b.created_at DESC'
        );
    }

    public static function create(array $data): int
    {
        return (int) Database::insert(
            'INSERT INTO blogs (title, slug, excerpt, content, featured_image, author_id, ai_generated, status, published_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['title'],
                $data['slug'],
                $data['excerpt'],
                $data['content'],
                $data['featured_image'] ?? null,
                $data['author_id'],
                $data['ai_generated'] ? 1 : 0,
                $data['status'],
                $data['status'] === 'published' ? date('Y-m-d H:i:s') : null,
            ]
        );
    }

    public static function update(int $id, array $data): void
    {
        $publishedAt = null;
        if ($data['status'] === 'published') {
            $existing    = self::findById($id);
            $publishedAt = $existing['published_at'] ?? date('Y-m-d H:i:s');
        }

        Database::execute(
            'UPDATE blogs SET title = ?, slug = ?, excerpt = ?, content = ?,
             featured_image = ?, status = ?, published_at = ?, updated_at = CURRENT_TIMESTAMP
             WHERE id = ?',
            [
                $data['title'],
                $data['slug'],
                $data['excerpt'],
                $data['content'],
                $data['featured_image'] ?? null,
                $data['status'],
                $publishedAt,
                $id,
            ]
        );
    }

    public static function delete(int $id): void
    {
        Database::execute('DELETE FROM blogs WHERE id = ?', [$id]);
    }

    public static function uniqueSlug(string $base): string
    {
        $slug  = $base;
        $count = 0;

        while (Database::fetchOne('SELECT id FROM blogs WHERE slug = ?', [$slug])) {
            $count++;
            $slug = $base . '-' . $count;
        }

        return $slug;
    }
}
