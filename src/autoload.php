<?php

declare(strict_types=1);

/**
 * Chargement simple des classes (en attendant Composer / PSR-4).
 * Une classe `Foo` est cherchee dans src/<dossier>/Foo.php.
 */
spl_autoload_register(static function (string $class): void {
    foreach (['Entity', 'Contract', 'Service', 'Support'] as $directory) {
        $file = __DIR__ . '/' . $directory . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/functions.php';
