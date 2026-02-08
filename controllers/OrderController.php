<?php
class OrderController {
    private $db;
    private $userModel;
    private $csp;

    public function __construct($db) {
        $this->db = $db;
        $this->userModel = new UserModel($db);
        $this->csp = new CSPEngine($db);
    }

    public function index() {
        // Just show the dashboard view which now contains the input form
        $this->userModel->id_pengguna = $_SESSION['user_id'];
        include 'views/customer/dashboard.php';
    }

    public function profile() {
        // Redundant with new flow, reroute to index
        $this->index();
    }

    public function getRecommendation() {
        if($_POST) {
            // Use data from input form
            $profile = $_POST;
            
            // Generate recommendation
            $recommendation = $this->csp->generateRecommendation($profile);
            
            // Pass profile back to view for displaycontext
            include 'views/customer/recommendation.php';
        } else {
            // If accessed directly without POST, redirect to dashboard/calculator
            header("Location: index.php?page=dashboard");
        }
    }

    public function checkout() {
        if($_POST) {
            // This is coming from Recommendation View which sends menu IDs
            if(!isset($_POST['menus'])) {
                 header("Location: index.php?page=dashboard");
                 return;
            }

            $user_id = $_SESSION['user_id'];
            $total_calories = $_POST['total_calories'];
            $menu_ids = $_POST['menus']; // Array of IDs
            
            include_once 'models/MenuModel.php';
            $menuModel = new MenuModel($this->db);
            
            // Calculate Total Price and fetch details
            $total_price = 0;
            $order_menus = [];
            
            foreach($menu_ids as $time => $id) {
                $menu = $menuModel->getById($id);
                $total_price += $menu['harga'];
                $order_menus[$time] = $menu;
            }
            
            // Show CheckoutForm
            include 'views/customer/checkout.php';
        } else {
             header("Location: index.php?page=dashboard");
        }
    }

    public function processCheckout() {
        if($_POST) {
            $user_id = $_SESSION['user_id'];
            $total_calories = $_POST['total_calories'];
            $total_price = $_POST['total_price'];
            $menus = $_POST['menus'];
            
            $address = $_POST['alamat_pengiriman'];
            $payment_method = $_POST['metode_pembayaran'];
            
            // Handle File Upload
            $proof_file = null;
            if(isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] == 0) {
                $target_dir = "assets/uploads/";
                if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
                
                $file_extension = pathinfo($_FILES["bukti_transfer"]["name"], PATHINFO_EXTENSION);
                $new_filename = "proof_" . time() . "_" . $user_id . "." . $file_extension;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($_FILES["bukti_transfer"]["tmp_name"], $target_file)) {
                    $proof_file = $new_filename;
                }
            }

            include_once 'models/OrderModel.php';
            $orderModel = new OrderModel($this->db);
            
            // Create Order Header
            $order_id = $orderModel->create($user_id, $total_calories, $total_price, $address, $payment_method, $proof_file);
            
            if($order_id) {
                // Create Order Details
                foreach($menus as $time => $menu_id) {
                    $orderModel->addDetail($order_id, $menu_id, $time);
                }
                
                // Redirect to History
                header("Location: index.php?page=dashboard&action=history&status=success");
            } else {
                echo "Gagal membuat pesanan.";
            }
        }
    }

    public function history() {
        $user_id = $_SESSION['user_id'];
        include_once 'models/OrderModel.php';
        $orderModel = new OrderModel($this->db);
        
        $orders = $orderModel->getOrdersByUserId($user_id);
        include 'views/customer/history.php';
    }
}
?>
