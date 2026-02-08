<?php
class MenuModel {
    private $conn;
    private $table_name = "menu";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY kategori_menu, nama_menu ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getByCategory($category) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE kategori_menu = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $category);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_menu = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " SET
            nama_menu=:nama, kategori_menu=:kat, kalori=:kal, protein=:prot,
            lemak=:lem, karbohidrat=:karb, gula=:gula, garam=:garam, alergen=:alergen, harga=:harga";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $nama = htmlspecialchars(strip_tags($data['nama_menu']));
        $kategori = htmlspecialchars(strip_tags($data['kategori_menu']));
        $alergen = htmlspecialchars(strip_tags($data['alergen']));

        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":kat", $kategori);
        $stmt->bindParam(":kal", $data['kalori']);
        $stmt->bindParam(":prot", $data['protein']);
        $stmt->bindParam(":lem", $data['lemak']);
        $stmt->bindParam(":karb", $data['karbohidrat']);
        $stmt->bindParam(":gula", $data['gula']);
        $stmt->bindParam(":garam", $data['garam']);
        $stmt->bindParam(":alergen", $alergen);
        $stmt->bindParam(":harga", $data['harga']);

        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET
            nama_menu=:nama, kategori_menu=:kat, kalori=:kal, protein=:prot,
            lemak=:lem, karbohidrat=:karb, gula=:gula, garam=:garam, alergen=:alergen, harga=:harga
            WHERE id_menu=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $nama = htmlspecialchars(strip_tags($data['nama_menu']));
        $kategori = htmlspecialchars(strip_tags($data['kategori_menu']));
        $alergen = htmlspecialchars(strip_tags($data['alergen']));

        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":kat", $kategori);
        $stmt->bindParam(":kal", $data['kalori']);
        $stmt->bindParam(":prot", $data['protein']);
        $stmt->bindParam(":lem", $data['lemak']);
        $stmt->bindParam(":karb", $data['karbohidrat']);
        $stmt->bindParam(":gula", $data['gula']);
        $stmt->bindParam(":garam", $data['garam']);
        $stmt->bindParam(":alergen", $alergen);
        $stmt->bindParam(":harga", $data['harga']);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_menu = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }
}
?>
