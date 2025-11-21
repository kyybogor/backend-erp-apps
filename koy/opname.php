<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

require_once __DIR__ . '/../lib/koneksi.php';
require_once __DIR__ . '/controllers/opnameController.php';

$koneksi = new Koneksi();
$db = $koneksi->getKoneksi();
if (!$db instanceof PDO) {
    http_response_code(500);
    echo json_encode(['error' => 'Koneksi DB gagal']); exit;
}
$controller = new OpnameController($db);

$action = $_GET['action'] ?? '';

try {
    switch ($action) {

        case 'suggest':
            $q = isset($_GET['q']) ? (string)$_GET['q'] : '';
            $gudangParam = $_GET['gudang'] ?? null;
            $gudangId = null;
            if ($gudangParam !== null && $gudangParam !== '') {
                $tmp = filter_var($gudangParam, FILTER_VALIDATE_INT);
                if ($tmp !== false) { $gudangId = (int)$tmp; }
            }

            $data = $controller->suggest($q, $gudangId);
            echo json_encode($data);
            break;

        case 'create':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['error' => 'Method not allowed']); break;
            }
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input || !isset($input['items']) || !is_array($input['items'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Payload tidak valid']); break;
            }
            $userId = isset($input['user_id']) ? (int)$input['user_id'] : null;
            $res = $controller->create($userId, $input['items']);
            echo json_encode($res);
            break;

        default:
            http_response_code(404);
            echo json_encode(['error' => 'Not found']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
