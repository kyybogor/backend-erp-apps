<?php
require_once __DIR__ . '/../models/Customer.php';

class CustomerController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getCustomers() {
        // Buat objek model
        $customer = new Customer($this->conn);

        // Ambil semua data customer
        $data = $customer->getAllCustomers();

        // Tambahkan header untuk JSON & cegah cache
        header('Content-Type: application/json');
        header("Cache-Control: no-cache, must-revalidate");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Jika ada error dari model
        if (isset($data['error'])) {
            echo json_encode($data);
            return;
        }

        // Jika data tidak kosong
        if (!empty($data)) {
            echo json_encode($data, JSON_PRETTY_PRINT);
        } else {
            echo json_encode(["message" => "Tidak ada data customer."]);
        }
    }
}
