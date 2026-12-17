<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/Autoloader.php';

(new App\Autoloader())
    ->addNamespace('App', dirname(__DIR__) . '/src')
    ->register();

echo (new App\Hello())->greet();
