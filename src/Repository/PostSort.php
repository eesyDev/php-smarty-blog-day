<?php

declare(strict_types=1);

namespace App\Repository;

/**
 * Допустимые варианты сортировки статей.
 * ORDER BY нельзя передать через placeholder, поэтому SQL берётся
 * только из этого белого списка, а не из пользовательского ввода.
 */
enum PostSort: string
{
    case Date = 'date';
    case Views = 'views';

    public static function fromQuery(mixed $value): self
    {
        return is_string($value) ? (self::tryFrom($value) ?? self::Date) : self::Date;
    }

    public function orderBy(): string
    {
        return match ($this) {
            self::Date  => 'p.published_at DESC, p.id DESC',
            self::Views => 'p.views DESC, p.id DESC',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Date  => 'По дате',
            self::Views => 'По просмотрам',
        };
    }
}
