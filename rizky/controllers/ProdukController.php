<?php
require_once __DIR__ . '/../models/ProdukModel.php';

class ProdukController {
    private $produkModel;

    public function __construct($koneksi) {
        $this->produkModel = new ProdukModel($koneksi);
    }

    public function getProdukList() {
        $data = $this->produkModel->getAllProduk();
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>