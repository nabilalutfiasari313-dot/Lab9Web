<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

$routes = [
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'home'      => __DIR__ . '/home.php',
    'profil'    => __DIR__ . '/profil.php',
    'kontak'    => __DIR__ . '/kontak.php',
    'user/list'   => __DIR__ . '/modules/user/list.php',
    'user/add'    => __DIR__ . '/modules/user/add.php',
    'user/edit'   => __DIR__ . '/modules/user/edit.php',
    'user/delete' => __DIR__ . '/modules/user/delete.php',
];

$page = $_GET['page'] ?? 'dashboard';

if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

$headerPath = file_exists(__DIR__ . '/views/header.php') ? __DIR__ . '/views/header.php' : __DIR__ . '/header.php';
$footerPath = file_exists(__DIR__ . '/views/footer.php') ? __DIR__ . '/views/footer.php' : __DIR__ . '/footer.php';

if (file_exists($headerPath)) {
    require_once $headerPath;
}
require $contentFile;
if (file_exists($footerPath)) {
    require_once $footerPath;
}