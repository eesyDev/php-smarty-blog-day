<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class CategoryRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, description FROM categories WHERE id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function findByPost(int $postId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT c.id, c.name
             FROM categories c
             JOIN post_category pc ON pc.category_id = c.id
             WHERE pc.post_id = :post_id
             ORDER BY c.name'
        );
        $stmt->execute(['post_id' => $postId]);

        return $stmt->fetchAll();
    }

    /** Категории, в которых есть хотя бы одна статья. */
    public function findNotEmpty(): array
    {
        return $this->pdo->query(
            'SELECT c.id, c.name, c.description
             FROM categories c
             WHERE EXISTS (SELECT 1 FROM post_category pc WHERE pc.category_id = c.id)
             ORDER BY c.name'
        )->fetchAll();
    }
}
