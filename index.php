<?php
session_start();
include_once 'config/database.php';
include_once 'models/UserModel.php';
include_once 'helpers/CSPEngine.php';

// Simple Router
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$database = new Database();
$db = $database->getConnection();

switch($page) {
    case 'auth':
        include 'controllers/AuthController.php';
        $controller = new AuthController($db);
        if($action == 'login') $controller->login();
        elseif($action == 'register') $controller->register();
        elseif($action == 'registerAdmin') $controller->registerAdmin();
        elseif($action == 'logout') $controller->logout();
        break;
        
    case 'dashboard':
        // Check Auth
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?page=auth&action=login");
            exit;
        }
        // Prevent Admin from accessing Customer Dashboard
        if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            header("Location: index.php?page=admin");
            exit;
        }
        
        include 'controllers/OrderController.php';
        $controller = new OrderController($db);
        if($action == 'recommendation') $controller->getRecommendation();
        elseif($action == 'checkout') $controller->checkout();
        elseif($action == 'process_checkout') $controller->processCheckout();
        elseif($action == 'history') $controller->history();
        else $controller->index();
        break;

    case 'admin':
         if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') { header("Location: index.php"); exit; }
         include 'controllers/AdminController.php';
         $controller = new AdminController($db);
         if($action == 'menus') $controller->manageMenus();
         elseif($action == 'add_menu') $controller->addMenu();
         elseif($action == 'edit_menu') $controller->editMenu();
         elseif($action == 'delete_menu') $controller->deleteMenu();
         elseif($action == 'orders') $controller->manageOrders();
         elseif($action == 'update_order_status') $controller->updateOrderStatus();
         else $controller->dashboard();
         break;

    default:
        include 'views/home/landing.php';
        break;
}
?>
