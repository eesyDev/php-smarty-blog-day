<?php

declare(strict_types=1);

namespace App\Core;

final class Pagination
{
    public readonly int $page;
    public readonly int $totalPages;

    public function __construct(int $totalItems, int $requestedPage, public readonly int $perPage)
    {
        $this->totalPages = max(1, (int) ceil($totalItems / $perPage));
        // Номер страницы вне диапазона приводим к ближайшей существующей.
        $this->page = min(max(1, $requestedPage), $this->totalPages);
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }
}
