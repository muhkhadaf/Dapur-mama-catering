<?php
class UserModel {
    private $conn;
    private $table_name = "pengguna";

    public $id_pengguna;
    public $nama_lengkap;
    public $email;
    public $kata_sandi;
    public $peran;
    public $kondisi_medis;
    // ... add other profile fields as needed

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login() {
        $query = "SELECT id_pengguna, nama_lengkap, kata_sandi, peran, kondisi_medis FROM " . $this->table_name . " WHERE email = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($this->kata_sandi, $row['kata_sandi'])) {
                $this->id_pengguna = $row['id_pengguna'];
                $this->nama_lengkap = $row['nama_lengkap'];
                $this->peran = $row['peran'];
                $this->kondisi_medis = $row['kondisi_medis'];
                return true;
            }
        }
        return false;
    }

    public function register() {
        $query = "INSERT INTO " . $this->table_name . "
                SET nama_lengkap=:nama, email=:email, kata_sandi=:password, peran=:peran";

        $stmt = $this->conn->prepare($query);

        $this->kata_sandi = password_hash($this->kata_sandi, PASSWORD_DEFAULT);

        $stmt->bindParam(":nama", $this->nama_lengkap);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->kata_sandi);
        
        // Default role if not set
        if(empty($this->peran)) {
            $this->peran = 'pelanggan'; 
        }
        $stmt->bindParam(":peran", $this->peran);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function updateProfile($data) {
        $query = "UPDATE " . $this->table_name . " SET 
                  tanggal_lahir=:tgl, jenis_kelamin=:jk, berat_badan=:bb, tinggi_badan=:tb, 
                  tingkat_aktivitas=:ta, kondisi_medis=:km, alergi=:alg 
                  WHERE id_pengguna=:id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":tgl", $data['tanggal_lahir']);
        $stmt->bindParam(":jk", $data['jenis_kelamin']);
        $stmt->bindParam(":bb", $data['berat_badan']);
        $stmt->bindParam(":tb", $data['tinggi_badan']);
        $stmt->bindParam(":ta", $data['tingkat_aktivitas']);
        $stmt->bindParam(":km", $data['kondisi_medis']);
        $stmt->bindParam(":alg", $data['alergi']);
        $stmt->bindParam(":id", $this->id_pengguna);

        return $stmt->execute();
    }
    
    public function getProfile() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_pengguna = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_pengguna);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
