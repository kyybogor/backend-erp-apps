<?php
require_once __DIR__ . '/../models/detailBarangMasuk.php';

class DetailBarangMasukController {
    private $model;

    public function __construct($db) {
        $this->model = new DetailBarangMasuk($db);
    }

    public function getByBarangMasuk($id_barang_masuk) {
        $stmt = $this->model->getByBarangMasuk($id_barang_masuk);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }
}
