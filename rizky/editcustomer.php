<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");

require_once "../lib/koneksi.php";
require_once "controllers/EditCustomerController.php";

$db = new Koneksi();
$conn = $db->getKoneksi();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new EditCustomerController($conn);
    $controller->updateCustomer();
} else {
    echo json_encode(["message" => "Method tidak diizinkan. Gunakan POST."]);
}
?>
