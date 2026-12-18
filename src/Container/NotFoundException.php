<?php

declare(strict_types=1);

namespace App\Container;

use RuntimeException;

final class NotFoundException extends RuntimeException
{
    public static function forId(string $id): self
    {
        return new self(sprintf('Сервис "%s" не зарегистрирован в контейнере', $id));
    }
}
