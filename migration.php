<?php
include 'config/database.php';
$database = new Database();
$db = $database->getConnection();

try {
    // Add harga to menu
    $sql = "ALTER TABLE menu ADD COLUMN harga DECIMAL(10,2) NOT NULL DEFAULT 15000";
    $db->exec($sql);
    echo "Added 'harga' to 'menu' table.\n";
} catch(PDOException $e) {
    echo "Error adding 'harga': " . $e->getMessage() . "\n";
}

try {
    // Add columns to pemesanan
    $sql = "ALTER TABLE pemesanan 
            ADD COLUMN alamat_pengiriman TEXT, 
            ADD COLUMN metode_pembayaran VARCHAR(50), 
            ADD COLUMN bukti_transfer VARCHAR(255), 
            ADD COLUMN total_harga DECIMAL(12,2)";
    $db->exec($sql);
    echo "Added columns to 'pemesanan' table.\n";
} catch(PDOException $e) {
    echo "Error adding columns to 'pemesanan': " . $e->getMessage() . "\n";
}
?>
