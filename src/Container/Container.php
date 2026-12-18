<?php

declare(strict_types=1);

namespace App\Container;

final class Container
{
    /** @var array<string, callable(Container): mixed> рецепты: id → функция, которая создаёт объект */
    private array $factories = [];

    /** @var array<string, mixed> уже созданные объекты: id → объект */
    private array $instances = [];

    /** Запомнить рецепт. Сам объект пока НЕ создаётся. */
    public function set(string $id, callable $factory): void
    {
        $this->factories[$id] = $factory;
        unset($this->instances[$id]);
    }

    /** Есть ли рецепт для $id */
    public function has(string $id): bool
    {
        return isset($this->factories[$id]);
    }

    /** Вернуть объект: создать при первом обращении, дальше отдавать тот же */
    public function get(string $id): mixed
    {
        if (array_key_exists($id, $this->instances)) {
            return $this->instances[$id];
        }

        if (!$this->has($id)) {
            throw NotFoundException::forId($id);
        }

        return $this->instances[$id] = ($this->factories[$id])($this);
    }
}
