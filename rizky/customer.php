<?php
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
header("Content-Type: application/json");

require_once __DIR__ . '/../lib/koneksi.php'; 
require_once __DIR__ . '/controllers/CustomerController.php';

$db = new Koneksi();
$conn = $db->getKoneksi();

$controller = new CustomerController($conn);
$controller->getCustomers();
