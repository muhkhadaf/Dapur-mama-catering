<?php
include_once 'models/MenuModel.php';
include_once 'models/OrderModel.php';

class AdminController {
    private $db;
    private $menuModel;
    private $orderModel;

    public function __construct($db) {
        $this->db = $db;
        $this->menuModel = new MenuModel($db);
        $this->orderModel = new OrderModel($db);
    }

    public function dashboard() {
        // Simple Dashboard
        include 'views/admin/dashboard.php';
    }

    // --- MENU MANAGEMENT ---
    
    // --- MENU MANAGEMENT ---
    
    public function manageMenus() {
        $menus = $this->menuModel->getAll();
        include 'views/admin/menus/index.php';
    }

    public function addMenu() {
        if($_POST) {
            if($this->menuModel->create($_POST)) {
                $_SESSION['flash_title'] = 'Berhasil!';
                $_SESSION['flash_message'] = 'Menu berhasil ditambahkan.';
                $_SESSION['flash_type'] = 'success';
                header("Location: index.php?page=admin&action=menus");
            } else {
                $error = "Gagal menambah menu.";
                include 'views/admin/menus/create.php';
            }
        } else {
            include 'views/admin/menus/create.php';
        }
    }

    public function editMenu() {
        $id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Missing ID.');
        
        if($_POST) {
            if($this->menuModel->update($id, $_POST)) {
                $_SESSION['flash_title'] = 'Berhasil!';
                $_SESSION['flash_message'] = 'Menu berhasil diperbarui.';
                $_SESSION['flash_type'] = 'success';
                header("Location: index.php?page=admin&action=menus");
            } else {
                $error = "Gagal update menu.";
                $menu = $this->menuModel->getById($id);
                include 'views/admin/menus/edit.php';
            }
        } else {
            $menu = $this->menuModel->getById($id);
            include 'views/admin/menus/edit.php';
        }
    }

    public function deleteMenu() {
        $id = isset($_GET['id']) ? $_GET['id'] : die('ERROR: Missing ID.');
        $this->menuModel->delete($id);
        $_SESSION['flash_title'] = 'Terhapus!';
        $_SESSION['flash_message'] = 'Menu berhasil dihapus.';
        $_SESSION['flash_type'] = 'success';
        header("Location: index.php?page=admin&action=menus");
    }

    // --- ORDER MANAGEMENT ---

    public function manageOrders() {
        $orders = $this->orderModel->getAllOrders();
        include 'views/admin/orders/index.php';
    }

    public function updateOrderStatus() {
        $id = $_GET['id'];
        $status = $_GET['status']; // e.g. 'diproses', 'selesai'
        
        $this->orderModel->updateStatus($id, $status);
        
        $_SESSION['flash_title'] = 'Status Diperbarui!';
        $_SESSION['flash_message'] = 'Status pesanan berhasil diubah menjadi ' . $status . '.';
        $_SESSION['flash_type'] = 'success';
        header("Location: index.php?page=admin&action=orders");
    }
}
?>
