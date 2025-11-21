<?php
require_once __DIR__ . '/../models/BankModel.php';

class BankController {
    private $bankModel;

    public function __construct($koneksi) {
        $this->bankModel = new BankModel($koneksi);
    }

    public function getBankList() {
        $data = $this->bankModel->getAllBank();
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
?>