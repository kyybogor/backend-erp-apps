<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../lib/koneksi.php';
require_once __DIR__ . '/controllers/BankController.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

$controller = new BankController($conn);
$controller->handleRequest();
?>
