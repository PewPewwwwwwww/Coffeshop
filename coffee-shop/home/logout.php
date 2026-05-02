<?php
session_start();
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params['path'], $params['domain'],
        $params['secure'], $params['httponly']
    );
}
if (isset($_COOKIE['user'])) {
    setcookie('user', '', time() - 3600, '/coffee-shop/');
}
session_destroy();
header('Location: /coffee-shop/home/login.php');
exit;
