<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/../lib/koneksi.php';
require_once __DIR__ . '/controllers/GudangController.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

$controller = new GudangController($conn);
$controller->handleRequest();
?>
