<?php
class CustomerModel {
    private $conn;
    private $table = "customer";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($nama, $no_telp, $alamat, $image) {
        $sql = "INSERT INTO {$this->table} (nama, no_telp, alamat, image)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nama, $no_telp, $alamat, $image]);
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY id_cust DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
