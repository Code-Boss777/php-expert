<?php
// Контроллер админки

include_once '../models/CategoriesModel.php';
include_once '../models/ProductModels.php';
include_once '../models/OrderModel.php';
include_once '../models/UserModel.php';

/**
 * Главная страница админки (Дашборд)
 */
function indexAction($smarty) {

// //временная отладка
// echo '<pre>';
// var_dump($_SESSION['user']);
// echo 'Значение is_admin';
// var_dump(isset($_SESSION['user']['is_admin']) ? $_SESSION['user']['is_admin'] : 'НЕТ Ключа');
// die('----Стоп Отладки---');
// //Конец отладки  


    // ПРОВЕРКА БЕЗОПАСНОСТИ: пускаем только админов
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        redirect('/');
        return;
    }

    // Указываем Smarty использовать шаблоны из папки admin
    $smarty->setTemplateDir(TemplateAdminPrefix);
    $smarty->assign('TemplateWebPath', TemplateAdminWebPath);

    // Передаем данные для шапки
    $smarty->assign('pageTitle', 'Управление сайтом');

    loadTemplate($smarty, 'adminHeader');
    loadTemplate($smarty, 'adminIndex');
    loadTemplate($smarty, 'adminFooter');
}

/**
 * Страница управления категориями
 */
function categoryAction($smarty) {
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        redirect('/');
        return;
    }
    
    global $db;
    $smarty->setTemplateDir(TemplateAdminPrefix);
    $smarty->assign('TemplateWebPath', TemplateAdminWebPath);
    
    // Получаем все категории
    $rsCategories = getAllCategories($db);
    
    $smarty->assign('pageTitle', 'Управление категориями');
    $smarty->assign('rsCategories', $rsCategories);
    
    loadTemplate($smarty, 'adminHeader');
    loadTemplate($smarty, 'adminCategory');
    loadTemplate($smarty, 'adminFooter');
}

/**
 * AJAX: Сохранение изменений категории
 */
function updatecategoryAction() {
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
        return;
    }
    
    global $db;
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $parentId = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
    
    if ($id > 0 && !empty($name)) {
        updateCategory($id, $name, $parentId, $db);
        echo json_encode(['success' => true, 'message' => 'Сохранено']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Неверные данные']);
    }
}

/**
 * Страница списка товаров
 */
function productsAction($smarty) {
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        redirect('/'); return;
    }
    global $db;
    $smarty->setTemplateDir(TemplateAdminPrefix);
    $smarty->assign('TemplateWebPath', TemplateAdminWebPath);

    $rsProducts = getAllProductsAdmin($db);
    

    $smarty->assign('pageTitle', 'Управление товарами');
    $smarty->assign('rsProducts', $rsProducts);

    loadTemplate($smarty, 'adminHeader');
    loadTemplate($smarty, 'adminProducts');
    loadTemplate($smarty, 'adminFooter');
}

/**
 * Страница редактирования конкретного товара
 */
function editproductAction($smarty) {
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        redirect('/'); return;
    }
    global $db;
    
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $rsProduct = getProductById($id, $db);
    
    if (!$rsProduct) {
        redirect('/admin/products/');
        return;
    }

    $smarty->setTemplateDir(TemplateAdminPrefix);
    $smarty->assign('TemplateWebPath', TemplateAdminWebPath);

    $rsCategories = getAllCategories($db); // Берем из модели категорий

    $smarty->assign('pageTitle', 'Редактирование товара');
    $smarty->assign('rsProduct', $rsProduct);
    $smarty->assign('rsCategories', $rsCategories);

    loadTemplate($smarty, 'adminHeader');
    loadTemplate($smarty, 'adminEditProduct');
    loadTemplate($smarty, 'adminFooter');
}

/**
 * AJAX: Сохранение товара
 */
function updateproductAction() {
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']); return;
    }
    global $db;
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $categoryId = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $status = isset($_POST['status']) ? intval($_POST['status']) : 0;

    if ($id > 0 && !empty($name)) {
        updateProduct($id, $name, $price, $categoryId, $description, $status, $db);
        echo json_encode(['success' => true, 'message' => 'Товар сохранен']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Неверные данные']);
    }
}

/**
 * Страница управления заказами
 */
function ordersAction($smarty) {
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        redirect('/'); return;
    }
    global $db;
    
    $smarty->setTemplateDir(TemplateAdminPrefix);
    $smarty->assign('TemplateWebPath', TemplateAdminWebPath);

    $rsOrders = getAllOrders($db);

    $smarty->assign('pageTitle', 'Управление заказами');
    $smarty->assign('rsOrders', $rsOrders);

    loadTemplate($smarty, 'adminHeader');
    loadTemplate($smarty, 'adminOrders');
    loadTemplate($smarty, 'adminFooter');
}

/**
 * AJAX: Сохранение данных заказа
 */
function updateorderAction() {
    if (!isset($_SESSION['user']['is_admin']) || $_SESSION['user']['is_admin'] != 1) {
        echo json_encode(['success' => false, 'message' => 'Доступ запрещен']); return;
    }
    global $db;
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? intval($_POST['status']) : 0;
    $datePayment = isset($_POST['date_payment']) ? trim($_POST['date_payment']) : null;

    if ($datePayment === '') {
        $datePayment = null;
    }

    if ($id > 0) {
        updateOrder($id, $status, $datePayment, $db);
        echo json_encode(['success' => true, 'message' => 'Заказ обновлен']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Неверные данные']);
    }
}