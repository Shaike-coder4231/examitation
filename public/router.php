<?php
// Эмуляция .htaccess для встроенного сервера PHP
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path !== '/' && file_exists(__DIR__ . $path)) {
    return false; // отдаём статику (css, js) как есть
}
require __DIR__ . '/index.php';