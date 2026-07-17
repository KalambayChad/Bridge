<?php

declare(strict_types=1);
session_start();

spl_autoload_register(function (string $class): void {
    foreach ([
        __DIR__ . '/../app/core/' . $class . '.php',
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/' . $class . '.php',
    ] as $path) {
        if (is_file($path)) {
            require_once $path;
            return;
        }
    }
});

(new Router())->dispatch();
