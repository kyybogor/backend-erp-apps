<?php
require_once __DIR__ . '/../models/DeleteCustomer.php';

class DeleteCustomerController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function deleteCustomer($id_cust) {
        $customer = new DeleteCustomer($this->conn);
        $result = $customer->deleteById($id_cust);

        header('Content-Type: application/json');

        if ($result) {
            echo json_encode(["message" => "Customer berhasil dihapus dan gambar dihapus dari server."]);
        } else {
            echo json_encode(["message" => "Gagal menghapus customer atau data tidak ditemukan."]);
        }
    }
}
?>
