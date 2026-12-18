<?php

declare(strict_types=1);

namespace App;

/**
 * PSR-4 автозагрузчик: префикс пространства имён → один или несколько базовых каталогов.
 */
final class Autoloader
{
    /** @var array<string, list<string>> префикс с завершающим «\» → каталоги с завершающим «/» */
    private array $prefixes = [];

    public function addNamespace(string $prefix, string $baseDir): self
    {
        $prefix = trim($prefix, '\\') . '\\';
        $this->prefixes[$prefix][] = rtrim($baseDir, '/\\') . '/';

        // Более длинные префиксы проверяем первыми: App\Http\ должен выиграть у App\, если их зарегистрируют оба
        uksort($this->prefixes, static fn (string $a, string $b): int => strlen($b) <=> strlen($a));

        return $this;
    }

    public function register(): void
    {
        spl_autoload_register($this->load(...));
    }

    public function load(string $class): void
    {
        foreach ($this->prefixes as $prefix => $dirs) {
            if (!str_starts_with($class, $prefix)) {
                continue;
            }

            $relativePath = str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

            foreach ($dirs as $dir) {
                $file = $dir . $relativePath;
                if (is_file($file)) {
                    require $file;

                    return;
                }
            }
        }
    }
}
