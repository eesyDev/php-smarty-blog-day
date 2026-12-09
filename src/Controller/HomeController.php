<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Database;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;

final class HomeController extends Controller
{
    private const POSTS_PER_CATEGORY = 3;

    public function index(): void
    {
        $pdo = Database::connection();
        $categories = (new CategoryRepository($pdo))->findNotEmpty();
        $postsByCategory = (new PostRepository($pdo))->findLatestGroupedByCategory(self::POSTS_PER_CATEGORY);

        foreach ($categories as &$category) {
            $category['posts'] = $postsByCategory[$category['id']] ?? [];
        }
        unset($category);

        $this->view->render('home.tpl', ['categories' => $categories]);
    }
}
