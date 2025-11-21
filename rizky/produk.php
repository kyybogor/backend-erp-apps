<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require_once '../lib/koneksi.php';
require_once './controllers/ProdukController.php';

$database = new Koneksi();
$koneksi = $database->getKoneksi();

if (!$koneksi) {
    echo json_encode(['error' => 'Koneksi database gagal']);
    exit;
}

$controller = new ProdukController($koneksi);
$controller->getProdukList();
?>