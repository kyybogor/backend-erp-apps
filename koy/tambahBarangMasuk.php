<?php
require_once __DIR__ . '/controllers/tambahBarangMasukController.php';
require_once __DIR__ . '/../lib/koneksi.php';

$koneksi = new Koneksi();
$pdo = $koneksi->getKoneksi();

$controller = new TambahBarangMasukController(new TambahBarangMasukModel($pdo));

$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch ($action) {
        case 'suppliers':
            $controller->suppliers();
            break;

        case 'products':
            $controller->products();
            break;

        case 'banks':
            $controller->banks();
            break;

        case 'save':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                header('Allow: POST');
                echo json_encode(["success"=>false,"message"=>"Method not allowed"]);
                break;
            }
            $controller->save();
            break;

        default:
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(["success"=>false, "message"=>"Unknown action"]);
    }
} catch (Throwable $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(["success"=>false, "message"=>"Server error: ".$e->getMessage()]);
}
