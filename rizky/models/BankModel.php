<?php
class BankModel {
    private $conn;

    public function __construct($koneksi) {
        $this->conn = $koneksi;
    }

    public function getAllBank() {
        try {
            $sql = "
                SELECT 
                    id_bank,
                    nm_bank,
                    no_rek
                FROM bank
            ";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data ?: [];
        } catch (PDOException $e) {
            error_log("Query error: " . $e->getMessage());
            return [];
        }
    }
}
?>