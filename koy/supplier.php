<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=utf-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../lib/koneksi.php';
require_once __DIR__ . '/controllers/supplierController.php';

$database = new Koneksi();
$db = $database->getKoneksi();

$controller = new SupplierController($db);
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['action']) && $_GET['action'] === 'cleanup') {
                $controller->cleanupUnusedImages();
            } else {
                $controller->index();
            }
            break;

        case 'POST':
            $data  = $_POST;
            $files = $_FILES;
            if (isset($data['_action']) && strtolower($data['_action']) === 'update') {
                $controller->update($data, $files);
            } else {
                $controller->store($data, $files);
            }
            break;

        case 'PUT':
            parse_str(file_get_contents("php://input"), $put_vars);
            $controller->update($put_vars, []);
            break;

        case 'DELETE':
            $raw = file_get_contents("php://input");
            $data = json_decode($raw, true);
            if (isset($data['id_supp'])) {
                $controller->destroy($data['id_supp']);
            } else {
                http_response_code(400);
                echo json_encode(['message' => 'id_supp tidak ditemukan']);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(["message" => "Metode tidak dikenali"]);
            break;
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["message" => "Terjadi kesalahan server", "error" => $e->getMessage()]);
}
