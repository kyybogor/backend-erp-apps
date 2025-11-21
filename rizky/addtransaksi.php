<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
header("Content-Type: application/json");

require_once 'controllers/AddTransaksiController.php';

$input = json_decode(file_get_contents("php://input"), true);
$controller = new AddTransaksiController();
$response = $controller->simpanTransaksi($input);

echo json_encode($response);
?>