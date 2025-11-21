<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Content-Type: application/json; charset=UTF-8");

require_once "../lib/koneksi.php";
require_once __DIR__ . "/controllers/AddCustomerController.php";

$db = new Koneksi();
$conn = $db->getKoneksi();

if (!$conn) {
    echo json_encode(["message" => "Koneksi database gagal"]);
    exit;
}

$controller = new CustomerController($conn);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $controller->getAllCustomers();
} elseif ($method === 'POST') {
    $controller->addCustomer();
} else {
    echo json_encode(["message" => "Method tidak diizinkan"]);
}
?>
