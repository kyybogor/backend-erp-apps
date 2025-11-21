<?php
class Customer {
    private $conn;
    private $table = "customer";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua data customer
    public function getAllCustomers() {
        try {
            $query = "SELECT id_cust, nama, no_telp, alamat, image FROM " . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            // langsung return hasil fetch (array associative)
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ?: []; // kalau kosong, tetap return array kosong
        } catch (PDOException $e) {
            return ["error" => "Gagal mengambil data: " . $e->getMessage()];
        }
    }
}
