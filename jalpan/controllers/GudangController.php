<?php
require_once __DIR__ . '/../models/GudangModel.php';

class GudangController
{
    private $model;

    public function __construct($conn)
    {
        $this->model = new GudangModel($conn);
    }

    public function handleRequest()
{
    $method = $_SERVER['REQUEST_METHOD'];

    // ✅ Tambahkan dukungan GET agar bisa dibuka dari browser
    if ($method == 'GET') {
        $data = $this->model->getAll();
        echo json_encode($data);
        return;
    }

    // POST untuk semua action lain (get, insert, update, delete)
    if ($method == 'POST') {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!$input) $input = $_POST;

        $action = isset($input['action']) ? $input['action'] : 'get';

        switch ($action) {
            case 'get':
                $data = $this->model->getAll();
                echo json_encode($data);
                break;

            case 'insert':
                $nama = isset($input['nm_gudang']) ? $input['nm_gudang'] : '';
                $result = $this->model->insert($nama);
                echo json_encode(array('success' => $result));
                break;

            case 'update':
                $id = isset($input['id_gudang']) ? $input['id_gudang'] : '';
                $nama = isset($input['nm_gudang']) ? $input['nm_gudang'] : '';
                $result = $this->model->update($id, $nama);
                echo json_encode(array('success' => $result));
                break;

            case 'delete':
                $id = isset($input['id_gudang']) ? $input['id_gudang'] : '';
                $result = $this->model->delete($id);
                echo json_encode(array('success' => $result));
                break;

            default:
                echo json_encode(array('message' => 'Unknown action'));
        }
    } else {
        echo json_encode(array('message' => 'Method not allowed'));
    }
}

}
?>
