<?php
require_once __DIR__ . '/../models/BankModel.php';

class BankController {
    private $model;

    public function __construct($conn) {
        $this->model = new BankModel($conn);
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];

        // Bisa diakses langsung dari browser
        if ($method == 'GET') {
            $data = $this->model->getAll();
            echo json_encode($data);
            return;
        }

        // POST dipakai untuk semua aksi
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
                    $nm_bank = isset($input['nm_bank']) ? $input['nm_bank'] : '';
                    $no_rek = isset($input['no_rek']) ? $input['no_rek'] : '';
                    $result = $this->model->insert($nm_bank, $no_rek);
                    echo json_encode(array('success' => $result));
                    break;

                case 'update':
                    $id = isset($input['id_bank']) ? $input['id_bank'] : '';
                    $nm_bank = isset($input['nm_bank']) ? $input['nm_bank'] : '';
                    $no_rek = isset($input['no_rek']) ? $input['no_rek'] : '';
                    $result = $this->model->update($id, $nm_bank, $no_rek);
                    echo json_encode(array('success' => $result));
                    break;

                case 'delete':
                    $id = isset($input['id_bank']) ? $input['id_bank'] : '';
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
