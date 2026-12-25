<?php
/**
 * Front Controller - точка входа приложения
 */
define('DIR', __DIR__); // ИСПРАВЛЕНИЕ БАГА СКЕЛЕТА: константа DIR не была определена

require_once DIR . '/../config/app.php';
require_once DIR . '/../config/db.php';

// ИСПРАВЛЕНИЕ: автозагрузка теперь ищет классы в core, models и controllers
spl_autoload_register(function ($class) {
    $paths = [
        DIR . '/../app/core/',
        DIR . '/../app/models/',
        DIR . '/../app/controllers/',
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once DIR . '/../app/helpers/functions.php';

ErrorHandler::init();
session_start(); // сессии для "Избранного"

$router = new Router();

// === Маршруты варианта 5 (Аренда самокатов) ===
$router->add('GET',  '/scooters/list',            'Scooter', 'index');
$router->add('GET',  '/scooters/create',          'Scooter', 'create');
$router->add('POST', '/scooters/store',           'Scooter', 'store');
$router->add('GET',  '/scooters/edit/([0-9]+)',   'Scooter', 'edit');
$router->add('POST', '/scooters/update/([0-9]+)', 'Scooter', 'update');
$router->add('GET',  '/favorites/add/([0-9]+)',   'Scooter', 'addFavorite');
$router->add('GET',  '/favorites',                'Scooter', 'favorites');

$router->add('GET',  '/trips/list',               'Trip', 'index');
$router->add('GET',  '/trips/create',             'Trip', 'create');
$router->add('POST', '/trips/store',              'Trip', 'store');
$router->add('GET',  '/trips/finish/([0-9]+)',    'Trip', 'finish');

$router->add('GET',  '/debug/error',              'Home', 'boom'); // для демонстрации логов
// =================================================

$router->dispatch($_SERVER['REQUEST_URI']);