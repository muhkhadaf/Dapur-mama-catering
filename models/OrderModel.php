<?php
class OrderModel {
    private $conn;
    private $table_name = "pemesanan";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllOrders() {
        $query = "SELECT p.*, u.nama_lengkap 
                  FROM " . $this->table_name . " p
                  JOIN pengguna u ON p.id_pengguna = u.id_pengguna
                  ORDER BY p.tanggal_pesan DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status_pemesanan = :status WHERE id_pemesanan = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // For customers
    public function create($user_id, $total_calories, $total_price, $address, $payment, $proof, $service_type = 'harian') {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET id_pengguna=:uid, tanggal_pesan=NOW(), jenis_layanan=:service, total_kalori=:cal, 
                  total_harga=:price, alamat_pengiriman=:addr, metode_pembayaran=:pay, bukti_transfer=:proof,
                  status_pemesanan='menunggu'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":uid", $user_id);
        $stmt->bindParam(":service", $service_type);
        $stmt->bindParam(":cal", $total_calories);
        $stmt->bindParam(":price", $total_price);
        $stmt->bindParam(":addr", $address);
        $stmt->bindParam(":pay", $payment);
        $stmt->bindParam(":proof", $proof);
        
        if($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }
    
    public function getOrdersByUserId($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_pengguna = ? ORDER BY tanggal_pesan DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        return $stmt;
    }
    
    public function addDetail($order_id, $menu_id, $time) {
        $query = "INSERT INTO detail_pemesanan SET id_pemesanan=:oid, id_menu=:mid, waktu_makan=:time, tanggal_sajian=CURDATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":oid", $order_id);
        $stmt->bindParam(":mid", $menu_id);
        $stmt->bindParam(":time", $time);
        return $stmt->execute();
    }
}
?>
