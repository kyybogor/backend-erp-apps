<?php
require_once __DIR__ . '/../lib/koneksi.php';
require_once __DIR__ . '/controllers/DeleteCustomerController.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

$id_cust = $_GET['id_cust'] ?? $_POST['id_cust'] ?? null;

header('Content-Type: application/json');

if (!$id_cust) {
    echo json_encode(["success" => false, "message" => "Parameter id_cust wajib diisi."]);
    exit;
}

$controller = new DeleteCustomerController($conn);
$controller->deleteCustomer($id_cust);
?>
