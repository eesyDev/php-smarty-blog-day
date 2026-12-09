<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

abstract class Controller
{
    public function __construct(protected readonly View $view)
    {
    }
}
