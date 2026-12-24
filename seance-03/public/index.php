<?php
require __DIR__ . '/../src/config.php';
require RACINE . '/src/db.php';
require RACINE . '/src/helpers.php';
require RACINE . '/src/router.php';
require RACINE . '/src/actions.php';

$routes = require RACINE . '/src/routes.php';

register_shutdown_function(function (): void {
    $ligne = date('Y-m-d H:i:s') . ' ' . $_SERVER['REQUEST_METHOD'] . ' ' . chemin_courant() . ' ' . http_response_code() . "\n";
    file_put_contents(RACINE . '/data/acces.log', $ligne, FILE_APPEND | LOCK_EX);
});

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);
