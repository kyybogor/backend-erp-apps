<?php
require_once __DIR__ . '/../models/LokasiModel.php';

class LokasiController {
    private $model;

    public function __construct($conn) {
        $this->model = new LokasiModel($conn);
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];
        $action = isset($_GET['action']) ? $_GET['action'] : '';

        switch ($method) {
            case 'GET':
                $data = $this->model->getAll();
                echo json_encode($data);
                break;

            case 'POST':
                // PHP 5 kompatibel: ambil data dari form biasa
                $raw = file_get_contents("php://input");
                $input = json_decode($raw, true);
                if (!$input) $input = $_POST;

                if ($action == 'edit') {
                    $id = isset($_GET['id']) ? $_GET['id'] : null;
                    if (!$id) {
                        echo json_encode(array('success' => false, 'message' => 'ID tidak ditemukan'));
                        return;
                    }
                    $lokasi = isset($input['lokasi']) ? $input['lokasi'] : '';
                    $id_gudang = isset($input['id_gudang']) ? $input['id_gudang'] : '';
                    $result = $this->model->update($id, $lokasi, $id_gudang);
                } else {
                    $lokasi = isset($input['lokasi']) ? $input['lokasi'] : '';
                    $id_gudang = isset($input['id_gudang']) ? $input['id_gudang'] : '';
                    $result = $this->model->insert($lokasi, $id_gudang);
                }

                echo json_encode(array('success' => $result));
                break;

            case 'DELETE':
                // PHP 5 style: ambil id dari query string
                $queryString = $_SERVER['QUERY_STRING'];
                parse_str($queryString, $query);
                $id = isset($query['id']) ? $query['id'] : null;

                if (!$id) {
                    echo json_encode(array('success' => false, 'message' => 'ID tidak ditemukan'));
                    return;
                }

                $result = $this->model->delete($id);
                echo json_encode(array('success' => $result));
                break;

            default:
                header('HTTP/1.1 405 Method Not Allowed');
                echo json_encode(array('message' => 'Method not allowed'));
        }
    }
}
?>
