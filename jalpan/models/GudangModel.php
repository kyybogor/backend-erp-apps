<?php
class GudangModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $query = "SELECT * FROM gudang ORDER BY id_gudang DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM gudang WHERE id_gudang = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($nm_gudang) {
        $query = "INSERT INTO gudang (nm_gudang) VALUES (:nm_gudang)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nm_gudang', $nm_gudang);
        return $stmt->execute();
    }

    public function update($id, $nm_gudang) {
        $query = "UPDATE gudang SET nm_gudang = :nm_gudang WHERE id_gudang = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nm_gudang', $nm_gudang);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM gudang WHERE id_gudang = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
