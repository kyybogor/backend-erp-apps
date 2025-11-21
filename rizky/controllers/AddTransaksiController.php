<?php
require_once __DIR__ . '/../models/AddTransaksiModel.php';

class AddTransaksiController {
    private $model;

    public function __construct() {
        $this->model = new AddTransaksiModel();
    }

    public function simpanTransaksi($data) {
        if (
            !$data ||
            !isset($data['id_cust']) ||
            !isset($data['id_bank']) ||
            !isset($data['cart']) ||
            count($data['cart']) == 0
        ) {
            return ["status" => "error", "message" => "Data tidak lengkap"];
        }

        try {
            // Mulai transaksi database
            $this->model->conn->beginTransaction();

            $id_barang_keluar = $this->model->generateIdBarangKeluar();

            // Simpan header transaksi
            $insertHead = $this->model->insertBarangKeluar([
                ':id_barang_keluar' => $id_barang_keluar,
                ':id_cust' => $data['id_cust'],
                ':tgl_keluar' => date("Y-m-d"),
                ':id_bank' => $data['id_bank'],
                ':disc_persen' => $data['disc_persen'] ?? 0,
                ':disc_nominal' => $data['disc_nominal'] ?? 0,
                ':total' => $data['total'] ?? 0,
                ':id_user' => $data['id_user']
            ]);

            if (!$insertHead) {
                throw new Exception("Gagal menyimpan data head transaksi");
            }

            // Simpan detail + update stok
            $this->model->insertDetailKeluar($id_barang_keluar, $data['cart']);

            // Commit transaksi
            $this->model->conn->commit();

            return [
                "status" => "success",
                "message" => "Transaksi berhasil disimpan",
                "id_barang_keluar" => $id_barang_keluar
            ];
        } catch (Exception $e) {
            // Batalkan semua query jika ada error
            $this->model->conn->rollBack();
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }
}
?>
