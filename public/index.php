<?php
require __DIR__ . '/../vendor/autoload.php';

spl_autoload_register(function ($class) {
    foreach (['controllers', 'models'] as $dir) {
        $file = __DIR__ . "/../app/$dir/$class.php";
        if (is_file($file)) { require $file; return; }
    }
});

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::set('config', require __DIR__ . '/../app/config/config.php');
require __DIR__ . '/../app/config/routes.php';
Flight::start();
