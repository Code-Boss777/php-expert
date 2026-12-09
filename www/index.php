<?php
//стартуем сессию корзины
session_start();
if (!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// 1. ПОДКЛЮЧАЕМ КОНФИГИ (поднимаемся на уровень выше)
include_once '../config/config.php';
include_once '../config/db.php';
include_once '../library/mainFunction.php';

// Передаём пользователя в Smarty (для меню)
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$smarty->assign('user', $user);

// 2. ОПРЕДЕЛЯЕМ КОНТРОЛЛЕР И ЭКШН
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) : 'Index';
$actionName = isset($_GET['action']) ? $_GET['action'] : 'index';

// 3. ЗАГРУЖАЕМ СТРАНИЦУ
loadPage($smarty, $controllerName, $actionName);

