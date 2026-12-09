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
