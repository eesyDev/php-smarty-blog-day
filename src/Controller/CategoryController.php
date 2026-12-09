<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Database;
use App\Core\NotFoundException;
use App\Core\Pagination;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use App\Repository\PostSort;

final class CategoryController extends Controller
{
    private const PER_PAGE = 6;

    public function show(int $id): void
    {
        $pdo = Database::connection();
        $posts = new PostRepository($pdo);

        $category = (new CategoryRepository($pdo))->find($id) ?? throw new NotFoundException();

        $sort = PostSort::fromQuery($_GET['sort'] ?? null);
        $pagination = new Pagination(
            $posts->countByCategory($id),
            (int) filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT),
            self::PER_PAGE
        );

        $this->view->render('category.tpl', [
            'category'   => $category,
            'posts'      => $posts->findByCategory($id, $sort, $pagination->perPage, $pagination->offset()),
            'sort'       => $sort,
            'sorts'      => PostSort::cases(),
            'pagination' => $pagination,
        ]);
    }
}
