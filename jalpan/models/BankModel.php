<?php
class BankModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAll() {
        $query = "SELECT * FROM bank ORDER BY id_bank DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($nm_bank, $no_rek) {
        $query = "INSERT INTO bank (nm_bank, no_rek) VALUES (:nm_bank, :no_rek)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nm_bank', $nm_bank);
        $stmt->bindParam(':no_rek', $no_rek);
        return $stmt->execute();
    }

    public function update($id, $nm_bank, $no_rek) {
        $query = "UPDATE bank SET nm_bank = :nm_bank, no_rek = :no_rek WHERE id_bank = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nm_bank', $nm_bank);
        $stmt->bindParam(':no_rek', $no_rek);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM bank WHERE id_bank = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
