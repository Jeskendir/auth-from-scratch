<?php

declare(strict_types=1);

use App\Container\Container;
use App\Http\Request;
use App\Http\Response;

require dirname(__DIR__) . '/src/Autoloader.php';

(new App\Autoloader())
    ->addNamespace('App', dirname(__DIR__) . '/src')
    ->register();

$container = new Container();

$request = Request::fromGlobals();

$response = Response::json([
    'method' => $request->method(),
    'path'   => $request->path(),
    'name'   => $request->query('name', 'гость'),
    'agent'  => $request->header('User-Agent'),
]);

$response->send();
