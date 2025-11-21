<?php
require_once 'models/BarangKeluarModel.php';

class BarangKeluarController {
    private $model;

    public function __construct($db) {
        $this->model = new BarangKeluarModel($db);
    }

    public function index() {
        $data = $this->model->getAllBarangKeluar();
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>
