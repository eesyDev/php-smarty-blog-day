<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Database;
use App\Core\NotFoundException;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;

final class PostController extends Controller
{
    private const SIMILAR_LIMIT = 3;

    public function show(int $id): void
    {
        $pdo = Database::connection();
        $posts = new PostRepository($pdo);

        $posts->incrementViews($id);
        $post = $posts->find($id) ?? throw new NotFoundException();

        // Текст хранится как plain text, абзацы разделены пустой строкой.
        // Разбиваем здесь, чтобы в шаблоне не отключать автоэкранирование.
        $paragraphs = preg_split('/\R{2,}/', trim($post['content']));

        $this->view->render('post.tpl', [
            'post'       => $post,
            'paragraphs' => $paragraphs,
            'categories' => (new CategoryRepository($pdo))->findByPost($id),
            'similar'    => $posts->findSimilar($id, self::SIMILAR_LIMIT),
        ]);
    }
}
