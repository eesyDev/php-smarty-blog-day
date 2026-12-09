<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final class PostRepository
{
    /** Поля для карточки статьи в списках (без тяжёлого content). */
    private const CARD_FIELDS = 'p.id, p.image, p.title, p.description, p.views, p.published_at';

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT ' . self::CARD_FIELDS . ', p.content FROM posts p WHERE p.id = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    /** Атомарный инкремент на стороне БД: без гонки при одновременных запросах. */
    public function incrementViews(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    /**
     * Похожие статьи: те, у которых больше всего общих категорий с текущей.
     * При равенстве — более свежие.
     */
    public function findSimilar(int $postId, int $limit): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT ' . self::CARD_FIELDS . ', COUNT(*) AS common_categories
             FROM post_category current_pc
             JOIN post_category pc
                  ON pc.category_id = current_pc.category_id
                 AND pc.post_id <> current_pc.post_id
             JOIN posts p ON p.id = pc.post_id
             WHERE current_pc.post_id = :post_id
             GROUP BY p.id
             ORDER BY common_categories DESC, p.published_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue('post_id', $postId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countByCategory(int $categoryId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM post_category WHERE category_id = :category_id');
        $stmt->execute(['category_id' => $categoryId]);

        return (int) $stmt->fetchColumn();
    }

    public function findByCategory(int $categoryId, PostSort $sort, int $limit, int $offset): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT ' . self::CARD_FIELDS . '
             FROM posts p
             JOIN post_category pc ON pc.post_id = p.id
             WHERE pc.category_id = :category_id
             ORDER BY ' . $sort->orderBy() . '
             LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue('category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Последние $limit статей каждой категории одним запросом.
     * ROW_NUMBER() нумерует статьи внутри каждой категории от новой к старой,
     * после чего остаются только первые $limit — без N+1 запросов.
     *
     * @return array<int, array<int, array>> category_id => список статей
     */
    public function findLatestGroupedByCategory(int $limit): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT *
             FROM (
                 SELECT ' . self::CARD_FIELDS . ', pc.category_id,
                        ROW_NUMBER() OVER (
                            PARTITION BY pc.category_id
                            ORDER BY p.published_at DESC, p.id DESC
                        ) AS position
                 FROM posts p
                 JOIN post_category pc ON pc.post_id = p.id
             ) ranked
             WHERE position <= :limit
             ORDER BY category_id, position'
        );
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $grouped = [];
        foreach ($stmt->fetchAll() as $post) {
            $grouped[$post['category_id']][] = $post;
        }

        return $grouped;
    }
}
