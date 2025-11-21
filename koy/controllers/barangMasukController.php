<?php
require_once __DIR__ . '/../models/barangMasuk.php';

class BarangMasukController {
    private $model;

    public function __construct($db) {
        $this->model = new BarangMasuk($db);
    }

    public function getAll() {
        $idGudang      = isset($_GET['id_gudang']) ? (int)$_GET['id_gudang'] : null;
        $idUserCurrent = isset($_GET['id_user_current']) ? (int)$_GET['id_user_current'] : null;

        if (!$idGudang && $idUserCurrent) {
            $gudangData = $this->model->getGudangByUserId($idUserCurrent);
            if ($gudangData) {
                if (strtoupper($gudangData['nm_gudang']) !== 'GUDANG UTAMA') {
                    $idGudang = (int)$gudangData['id_gudang'];
                }
            }
        }

        $stmt = $this->model->getAll($idGudang);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }

    public function getById($id) {
        $stmt = $this->model->getById($id);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($data);
    }
}
