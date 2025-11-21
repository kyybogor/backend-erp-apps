<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

require_once '../lib/koneksi.php';
require_once './controllers/barangMasukController.php';
require_once './controllers/detailBarangMasukController.php';

$database = new Koneksi();
$db = $database->getKoneksi();

$endpoint = $_GET['endpoint'] ?? '';

switch ($endpoint) {
    case 'barang_masuk':
        $controller = new BarangMasukController($db);
        if (isset($_GET['id'])) {
            $controller->getById($_GET['id']);
        } else {
            $controller->getAll();
        }
        break;

    case 'detail_barang_masuk':
        if (!isset($_GET['id_barang_masuk'])) {
            echo json_encode(["message" => "Parameter id_barang_masuk diperlukan"]);
            exit;
        }
        $controller = new DetailBarangMasukController($db);
        $controller->getByBarangMasuk($_GET['id_barang_masuk']);
        break;

    default:
        echo json_encode(["message" => "Endpoint tidak ditemukan"]);
}
