<?php

declare(strict_types=1);

namespace App;

final class Autoloader
{
    /** @var array<string, string> префикс "App\" → папка ".../src/" */
    private array $prefixes = [];

    public function addNamespace(string $prefix, string $baseDir): self
    {
        $prefix = trim($prefix, '\\') . '\\';       // "App" → "App\"
        $baseDir = rtrim($baseDir, '/') . '/';      // ".../src" → ".../src/"
        $this->prefixes[$prefix] = $baseDir;

        return $this;
    }

    public function register(): void
    {
        spl_autoload_register($this->load(...));
    }

    public function load(string $class): void
    {
        foreach ($this->prefixes as $prefix => $baseDir) {
            if (!str_starts_with($class, $prefix)) {
                continue;
            }

            $relative = substr($class, strlen($prefix));                   // "App\Http\Request" → "Http\Request"
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php'; // → ".../src/Http/Request.php"

            if (is_file($file)) {
                require $file;

                return;
            }
        }
    }
}
