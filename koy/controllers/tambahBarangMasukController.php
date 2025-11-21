<?php
require_once __DIR__ . '/../models/tambahBarangMasuk.php';

class TambahBarangMasukController {
    private TambahBarangMasukModel $model;

    public function __construct(TambahBarangMasukModel $m) {
        $this->model = $m;
    }

    public function suppliers(): void {
        header('Content-Type: application/json');
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        echo json_encode($this->model->searchSuppliers($q));
    }

    public function products(): void {
        header('Content-Type: application/json');
        $g = isset($_GET['gudang']) ? (int)$_GET['gudang'] : 1;
        echo json_encode($this->model->listProductsByGudang($g));
    }

    public function banks(): void {
        header('Content-Type: application/json');
        echo json_encode($this->model->listBanks());
    }

    public function save(): void {
        header('Content-Type: application/json');
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        if (!$data) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Invalid JSON payload"]);
            return;
        }

        $id_supp      = isset($data['id_supp']) ? (int)$data['id_supp'] : 0;
        $id_bank      = isset($data['id_bank']) ? (int)$data['id_bank'] : null;
        $disc_persen  = isset($data['disc_persen']) ? (float)$data['disc_persen'] : 0.0;
        $disc_nominal = isset($data['disc_nominal']) ? (float)$data['disc_nominal'] : 0.0;
        $id_user      = isset($data['id_user']) ? (int)$data['id_user'] : null;
        $items        = isset($data['items']) && is_array($data['items']) ? $data['items'] : [];

        if ($id_supp <= 0) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "id_supp wajib"]);
            return;
        }

        $result = $this->model->createTransaksi([
            "id_supp"      => $id_supp,
            "id_bank"      => $id_bank,
            "disc_persen"  => $disc_persen,
            "disc_nominal" => $disc_nominal,
            "id_user"      => $id_user,
        ], $items);

        echo json_encode($result);
    }
}
